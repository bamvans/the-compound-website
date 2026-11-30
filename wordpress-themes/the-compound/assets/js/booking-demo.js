/**
 * The Compound — booking & member-area DEMO (preview only).
 * Sample timetable and prices; nothing is sent anywhere, no payment is taken.
 * Bookings are kept in this browser's localStorage so they show in the demo
 * member area.
 */
( function () {
	'use strict';

	var STORE = 'compoundDemoBookings';
	var DAYS = [ 'Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat' ];
	var MONTHS = [ 'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec' ];

	// Sample timetable: day index -> classes.
	var TIMETABLE = {
		1: [ [ '06:00', 'Boxing Fundamentals', 'Head coach', 14, 3 ], [ '12:15', 'Strength & Conditioning', 'Strength coach', 12, 7 ], [ '17:30', 'Pad Work', 'Head coach', 14, 0 ] ],
		2: [ [ '06:00', 'Strength & Conditioning', 'Strength coach', 12, 5 ], [ '17:30', 'Boxing Fundamentals', 'Head coach', 14, 9 ] ],
		3: [ [ '06:00', 'Pad Work', 'Head coach', 14, 6 ], [ '12:15', 'Mobility & Recovery', 'Mobility coach', 10, 4 ], [ '17:30', 'Sparring (experienced)', 'Head coach', 10, 2 ] ],
		4: [ [ '06:00', 'Boxing Fundamentals', 'Head coach', 14, 8 ], [ '17:30', 'Strength & Conditioning', 'Strength coach', 12, 1 ] ],
		5: [ [ '06:00', 'HIIT on the bags', 'Head coach', 16, 10 ], [ '16:30', 'Open Gym Social', 'All coaches', 30, 18 ] ],
		6: [ [ '08:00', 'Saturday Sweat', 'Head coach', 20, 6 ], [ '10:00', 'Sparring (experienced)', 'Head coach', 10, 4 ] ],
		0: [ [ '09:00', 'Mobility & Recovery', 'Mobility coach', 10, 7 ] ]
	};
	var DROP_IN = 120;
	var COACHES = [
		[ 'Head coach', 'Boxing · pad work · fight prep', 450 ],
		[ 'Strength coach', 'Lifting · conditioning · programming', 420 ],
		[ 'Mobility coach', 'Mobility · recovery · rehab-friendly', 380 ]
	];
	var PT_TIMES = [ '06:00', '07:00', '09:00', '11:00', '13:00', '15:00', '16:00', '18:00' ];
	var STUDIO_RATE = 350;
	var PLANS = [
		[ 'Open gym', 550, [ 'Unlimited open gym', 'Café member discount', 'Book 2 classes a week' ] ],
		[ 'Unlimited classes', 850, [ 'Every class on the timetable', 'Unlimited open gym', 'Café member discount' ], true ],
		[ 'Fight team', 1100, [ 'Everything in Unlimited', 'Sparring & fight prep', 'Monthly 1:1 with head coach' ] ]
	];

	function rand( seed ) { var x = Math.sin( seed ) * 10000; return x - Math.floor( x ); }
	function esc( s ) { return String( s ).replace( /[&<>"']/g, function ( c ) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[ c ]; } ); }
	function money( n ) { return 'R' + n.toLocaleString( 'en-ZA' ); }
	function dayLabel( d ) { return DAYS[ d.getDay() ] + ' ' + d.getDate() + ' ' + MONTHS[ d.getMonth() ]; }
	function nextDays( n ) { var out = [], t = new Date(); t.setHours( 0, 0, 0, 0 ); for ( var i = 0; i < n; i++ ) { var d = new Date( t ); d.setDate( t.getDate() + i ); out.push( d ); } return out; }
	function load() { try { return JSON.parse( localStorage.getItem( STORE ) || '[]' ); } catch ( e ) { return []; } }
	function save( list ) { try { localStorage.setItem( STORE, JSON.stringify( list ) ); } catch ( e ) {} }

	function dayChips( days, active, attr ) {
		return '<div class="chips" role="tablist">' + days.map( function ( d, i ) {
			return '<button type="button" class="chip' + ( i === active ? ' is-active' : '' ) + '" ' + attr + '="' + i + '" aria-pressed="' + ( i === active ) + '">' +
				'<span>' + ( i === 0 ? 'Today' : DAYS[ d.getDay() ] ) + '</span><strong>' + d.getDate() + '</strong></button>';
		} ).join( '' ) + '</div>';
	}

	/* ---------- Classes ---------- */
	function renderClasses( el, dayIndex ) {
		var days = nextDays( 7 ), d = days[ dayIndex ], list = TIMETABLE[ d.getDay() ] || [];
		el.innerHTML = dayChips( days, dayIndex, 'data-day' ) +
			'<ul class="slots">' + ( list.length ? list.map( function ( c, i ) {
				var full = c[ 4 ] === 0;
				return '<li class="slot' + ( full ? ' is-full' : '' ) + '">' +
					'<span class="slot__time">' + c[ 0 ] + '</span>' +
					'<span class="slot__main"><strong>' + esc( c[ 1 ] ) + '</strong><small>' + esc( c[ 2 ] ) + ' · ' + ( full ? 'Full — join waitlist' : c[ 4 ] + ' of ' + c[ 3 ] + ' spots left' ) + '</small></span>' +
					'<span class="slot__price">' + money( DROP_IN ) + '<small>free for members</small></span>' +
					'<button type="button" class="btn btn--sm ' + ( full ? 'btn--ghost' : 'btn--red' ) + '" data-book-class="' + i + '">' + ( full ? 'Waitlist' : 'Book' ) + '</button>' +
					'</li>';
			} ).join( '' ) : '<li class="slot slot--empty">No classes — open gym all day.</li>' ) + '</ul>';
		el.onclick = function ( e ) {
			var chip = e.target.closest( '[data-day]' );
			if ( chip ) { renderClasses( el, +chip.getAttribute( 'data-day' ) ); return; }
			var b = e.target.closest( '[data-book-class]' );
			if ( b ) {
				var c = list[ +b.getAttribute( 'data-book-class' ) ];
				openCheckout( { kind: 'Class', title: c[ 1 ], when: dayLabel( d ) + ' · ' + c[ 0 ], who: c[ 2 ], price: DROP_IN, member: true, waitlist: c[ 4 ] === 0 } );
			}
		};
	}

	/* ---------- Personal training ---------- */
	function renderTraining( el, coach, dayIndex ) {
		var days = nextDays( 10 ).slice( 1 );
		el.innerHTML = '<div class="coaches">' + COACHES.map( function ( c, i ) {
			return '<button type="button" class="coach' + ( i === coach ? ' is-active' : '' ) + '" data-coach="' + i + '" aria-pressed="' + ( i === coach ) + '">' +
				'<span class="coach__avatar" aria-hidden="true">' + c[ 0 ].charAt( 0 ) + '</span><strong>' + esc( c[ 0 ] ) + '</strong><small>' + esc( c[ 1 ] ) + '</small><span class="coach__price">' + money( c[ 2 ] ) + ' / hour</span></button>';
		} ).join( '' ) + '</div>' +
			'<p class="book-step">Pick a day and time</p>' + dayChips( days, dayIndex, 'data-pt-day' ) +
			'<div class="times">' + PT_TIMES.map( function ( t, i ) {
				var taken = rand( dayIndex * 31 + coach * 7 + i ) < 0.35;
				return '<button type="button" class="time"' + ( taken ? ' disabled' : '' ) + ' data-pt-time="' + t + '">' + t + '</button>';
			} ).join( '' ) + '</div>';
		el.onclick = function ( e ) {
			var c = e.target.closest( '[data-coach]' ), dd = e.target.closest( '[data-pt-day]' ), t = e.target.closest( '[data-pt-time]' );
			if ( c ) { renderTraining( el, +c.getAttribute( 'data-coach' ), dayIndex ); }
			else if ( dd ) { renderTraining( el, coach, +dd.getAttribute( 'data-pt-day' ) ); }
			else if ( t && ! t.disabled ) {
				openCheckout( { kind: 'Personal training', title: '1:1 with ' + COACHES[ coach ][ 0 ].toLowerCase(), when: dayLabel( days[ dayIndex ] ) + ' · ' + t.getAttribute( 'data-pt-time' ), who: COACHES[ coach ][ 0 ], price: COACHES[ coach ][ 2 ] } );
			}
		};
	}

	/* ---------- Studio hire ---------- */
	function renderStudio( el, dayIndex, start, hours ) {
		var days = nextDays( 10 ).slice( 1 ), total = hours * STUDIO_RATE;
		var starts = [ '08:00', '09:00', '10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00' ];
		el.innerHTML = '<div class="studio-book">' +
			'<div><p class="book-step">1. Day</p>' + dayChips( days, dayIndex, 'data-st-day' ) +
			'<p class="book-step">2. Start time</p><div class="times">' + starts.map( function ( s ) {
				return '<button type="button" class="time' + ( s === start ? ' is-active' : '' ) + '" data-st-start="' + s + '" aria-pressed="' + ( s === start ) + '">' + s + '</button>';
			} ).join( '' ) + '</div>' +
			'<p class="book-step">3. How long?</p><div class="stepper"><button type="button" data-st-hours="-1" aria-label="Fewer hours">−</button><output>' + hours + ' hour' + ( hours > 1 ? 's' : '' ) + '</output><button type="button" data-st-hours="1" aria-label="More hours">+</button></div></div>' +
			'<aside class="studio-book__sum"><p class="tag">Studio hire</p><p class="studio-book__total">' + money( total ) + '</p><p>' + hours + ' × ' + money( STUDIO_RATE ) + ' / hour<br>Backdrops, lights &amp; changing room included.</p>' +
			'<button type="button" class="btn btn--red btn--block" data-st-book>Book the studio</button></aside></div>';
		el.onclick = function ( e ) {
			var dd = e.target.closest( '[data-st-day]' ), s = e.target.closest( '[data-st-start]' ), h = e.target.closest( '[data-st-hours]' );
			if ( dd ) { renderStudio( el, +dd.getAttribute( 'data-st-day' ), start, hours ); }
			else if ( s ) { renderStudio( el, dayIndex, s.getAttribute( 'data-st-start' ), hours ); }
			else if ( h ) { renderStudio( el, dayIndex, start, Math.min( 8, Math.max( 1, hours + +h.getAttribute( 'data-st-hours' ) ) ) ); }
			else if ( e.target.closest( '[data-st-book]' ) ) {
				openCheckout( { kind: 'Studio hire', title: hours + ' hour' + ( hours > 1 ? 's' : '' ) + ' in the studio', when: dayLabel( days[ dayIndex ] ) + ' · from ' + start, price: total } );
			}
		};
	}

	/* ---------- Memberships ---------- */
	function renderMemberships( el ) {
		el.innerHTML = '<div class="plans__grid">' + PLANS.map( function ( p, i ) {
			return '<article class="plan' + ( p[ 3 ] ? ' plan--featured' : '' ) + '">' + ( p[ 3 ] ? '<span class="plan__badge">Most popular</span>' : '' ) +
				'<h3 class="plan__title">' + esc( p[ 0 ] ) + '</h3><p class="plan__amount">' + money( p[ 1 ] ) + '<small> / month</small></p>' +
				'<ul class="plan__list">' + p[ 2 ].map( function ( f ) { return '<li>' + esc( f ) + '</li>'; } ).join( '' ) + '</ul>' +
				'<button type="button" class="btn ' + ( p[ 3 ] ? 'btn--red' : 'btn--dark' ) + ' btn--block" data-plan="' + i + '">Join</button></article>';
		} ).join( '' ) + '</div><p class="book-fine">Billed monthly by debit order or card. No joining fee. Cancel any time with 30 days’ notice.</p>';
		el.onclick = function ( e ) {
			var b = e.target.closest( '[data-plan]' );
			if ( b ) { var p = PLANS[ +b.getAttribute( 'data-plan' ) ]; openCheckout( { kind: 'Membership', title: p[ 0 ], when: 'Starts today · renews monthly', price: p[ 1 ], monthly: true } ); }
		};
	}

	/* ---------- Checkout (demo) ---------- */
	var modal = document.getElementById( 'checkout' ), body = modal ? modal.querySelector( '.checkout__body' ) : null, lastFocus = null;

	function openCheckout( item ) {
		if ( ! modal ) { return; }
		lastFocus = document.activeElement;
		var free = item.member && ! item.waitlist;
		body.innerHTML = '<p class="tag">' + esc( item.kind ) + '</p><h2 class="checkout__title" id="checkout-title">' + esc( item.title ) + '</h2>' +
			'<p class="checkout__when">' + esc( item.when ) + ( item.who ? ' · ' + esc( item.who ) : '' ) + '</p>' +
			'<p class="checkout__who">Booking as <strong>Sam (sample member)</strong></p>' +
			( item.waitlist ? '<p class="checkout__info">This class is full. Join the waitlist and we’ll email you if a spot opens.</p>' :
				'<fieldset class="pay"><legend>How would you like to pay?</legend>' +
				( item.member ? '<label class="pay__opt"><input type="radio" name="pay" value="member" checked><span><strong>Use my membership</strong><small>Free — included in Unlimited classes</small></span></label>' : '' ) +
				'<label class="pay__opt"><input type="radio" name="pay" value="payfast"' + ( item.member ? '' : ' checked' ) + '><span><strong>PayFast</strong><small>Card, Instant EFT, SnapScan, Zapper</small></span></label>' +
				'<label class="pay__opt"><input type="radio" name="pay" value="yoco"><span><strong>Yoco</strong><small>Card · Apple Pay · Google Pay</small></span></label>' +
				'<label class="pay__opt"><input type="radio" name="pay" value="desk"><span><strong>Pay at the gym</strong><small>Card or cash at reception</small></span></label></fieldset>' ) +
			'<div class="checkout__total"><span>Total' + ( item.monthly ? ' today' : '' ) + '</span><strong data-total>' + ( free || item.waitlist ? 'R0' : money( item.price ) ) + '</strong></div>' +
			'<button type="button" class="btn btn--red btn--block" data-confirm>' + ( item.waitlist ? 'Join waitlist' : ( free ? 'Confirm booking' : 'Pay ' + money( item.price ) + ' securely' ) ) + '</button>' +
			'<p class="checkout__fine">Preview only — you won’t be charged and no details are sent.</p>';
		modal.hidden = false;
		document.body.classList.add( 'checkout-open' );
		var first = body.querySelector( 'input, [data-confirm]' ); if ( first ) { first.focus(); }

		body.onchange = function ( e ) {
			if ( e.target.name !== 'pay' ) { return; }
			var useMember = e.target.value === 'member', desk = e.target.value === 'desk';
			body.querySelector( '[data-total]' ).textContent = useMember ? 'R0' : money( item.price );
			body.querySelector( '[data-confirm]' ).textContent = useMember ? 'Confirm booking' : ( desk ? 'Reserve — pay at the gym' : 'Pay ' + money( item.price ) + ' securely' );
		};
		body.querySelector( '[data-confirm]' ).onclick = function () {
			var sel = body.querySelector( 'input[name=pay]:checked' ), method = sel ? sel.value : 'waitlist';
			var gateway = method === 'payfast' ? 'PayFast' : ( method === 'yoco' ? 'Yoco' : '' );
			if ( gateway ) {
				body.innerHTML = '<div class="checkout__progress"><span class="spinner" aria-hidden="true"></span><p>Taking you to <strong>' + gateway + '</strong> to pay securely…</p><small>(Preview: skipping the payment step)</small></div>';
				setTimeout( done, 1400 );
			} else { done(); }
			function done() {
				var ref = 'TC-' + Math.floor( 100000 + Math.random() * 900000 );
				if ( ! item.monthly ) { var list = load(); list.unshift( { when: item.when, title: item.title } ); save( list.slice( 0, 6 ) ); }
				var account = modal.getAttribute( 'data-account' );
				body.innerHTML = '<div class="checkout__done"><span class="checkout__tick" aria-hidden="true">✓</span>' +
					'<h2 class="checkout__title" id="checkout-title">' + ( method === 'waitlist' ? 'You’re on the waitlist' : ( item.monthly ? 'Welcome to The Compound!' : 'You’re booked!' ) ) + '</h2>' +
					'<p>' + esc( item.title ) + '<br>' + esc( item.when ) + '</p><p class="checkout__ref">Reference <strong>' + ref + '</strong></p>' +
					'<p class="checkout__info">A confirmation email and calendar invite would be sent now.' + ( gateway ? ' Paid via ' + gateway + '.' : '' ) + '</p>' +
					( account ? '<a class="btn btn--dark btn--block" href="' + esc( account ) + '">View in my account</a>' : '' ) +
					'<button type="button" class="link-arrow" data-close>Done</button><p class="checkout__fine">Preview only — no payment was taken.</p></div>';
				var b = body.querySelector( '.btn, [data-close]' ); if ( b ) { b.focus(); }
			}
		};
	}

	function closeCheckout() {
		if ( ! modal || modal.hidden ) { return; }
		modal.hidden = true;
		document.body.classList.remove( 'checkout-open' );
		if ( lastFocus ) { lastFocus.focus(); }
	}
	if ( modal ) {
		modal.addEventListener( 'click', function ( e ) { if ( e.target.closest( '[data-close]' ) ) { closeCheckout(); } } );
		document.addEventListener( 'keydown', function ( e ) { if ( e.key === 'Escape' ) { closeCheckout(); } } );
	}

	/* ---------- Boot ---------- */
	document.querySelectorAll( '[data-demo]' ).forEach( function ( el ) {
		var kind = el.getAttribute( 'data-demo' );
		if ( kind === 'classes' ) { renderClasses( el, 0 ); }
		if ( kind === 'training' ) { renderTraining( el, 0, 0 ); }
		if ( kind === 'studio' ) { renderStudio( el, 0, '10:00', 2 ); }
		if ( kind === 'memberships' ) { renderMemberships( el ); }
	} );

	/* ---------- Member area demo ---------- */
	var listEl = document.querySelector( '[data-demo-bookings]' );
	if ( listEl ) {
		load().forEach( function ( b ) {
			var li = document.createElement( 'li' );
			li.innerHTML = '<span class="member__when">' + esc( b.when ) + '</span><span>' + esc( b.title ) + ' <span class="tag">New</span></span><button type="button" class="member__cancel" data-demo-cancel>Cancel</button>';
			listEl.insertBefore( li, listEl.firstChild );
		} );
		listEl.addEventListener( 'click', function ( e ) {
			var c = e.target.closest( '[data-demo-cancel]' );
			if ( c ) { var li = c.closest( 'li' ); li.classList.add( 'is-cancelled' ); c.replaceWith( Object.assign( document.createElement( 'span' ), { className: 'member__cancelled', textContent: 'Cancelled' } ) ); }
		} );
	}
	var toast = document.querySelector( '.demo-toast' ), toastTimer;
	document.addEventListener( 'click', function ( e ) {
		var t = e.target.closest( '[data-demo-toast]' );
		if ( t && toast ) { toast.textContent = t.getAttribute( 'data-demo-toast' ); toast.hidden = false; clearTimeout( toastTimer ); toastTimer = setTimeout( function () { toast.hidden = true; }, 4000 ); }
	} );
} )();
