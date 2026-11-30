/**
 * The Compound — small progressive enhancements. No dependencies.
 */
( function () {
	'use strict';

	var doc = document.documentElement;
	doc.classList.add( 'js' );

	// Mobile menu.
	var toggle = document.querySelector( '.nav-toggle' );
	var nav = document.getElementById( 'site-nav' );
	function setOpen( open ) {
		document.body.classList.toggle( 'nav-open', open );
		if ( toggle ) {
			toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		}
	}
	if ( toggle && nav ) {
		toggle.addEventListener( 'click', function () {
			setOpen( ! document.body.classList.contains( 'nav-open' ) );
		} );
		nav.addEventListener( 'click', function ( e ) {
			if ( e.target.closest( 'a' ) ) {
				setOpen( false );
			}
		} );
		document.addEventListener( 'keydown', function ( e ) {
			if ( 'Escape' === e.key && document.body.classList.contains( 'nav-open' ) ) {
				setOpen( false );
				toggle.focus();
			}
		} );
	}

	// Solid header once you scroll past the top of the hero.
	var header = document.querySelector( '.site-header' );
	if ( header ) {
		var onScroll = function () {
			header.classList.toggle( 'is-scrolled', window.scrollY > 40 );
		};
		onScroll();
		window.addEventListener( 'scroll', onScroll, { passive: true } );
	}

	// Reveal-on-scroll.
	var items = document.querySelectorAll( '.reveal' );
	if ( ! ( 'IntersectionObserver' in window ) ) {
		items.forEach( function ( el ) {
			el.classList.add( 'is-visible' );
		} );
		return;
	}
	var io = new IntersectionObserver(
		function ( entries ) {
			entries.forEach( function ( entry ) {
				if ( entry.isIntersecting ) {
					entry.target.classList.add( 'is-visible' );
					io.unobserve( entry.target );
				}
			} );
		},
		{ rootMargin: '0px 0px -8% 0px', threshold: 0.08 }
	);
	items.forEach( function ( el, i ) {
		el.style.transitionDelay = ( i % 3 ) * 90 + 'ms';
		io.observe( el );
	} );
} )();
