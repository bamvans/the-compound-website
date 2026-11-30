<?php
/**
 * Illustrated stand-in for the hero photo: the black house, the Norfolk pine,
 * coastal bush and the sea — shown until a hero image is uploaded.
 *
 * @package The_Compound
 */

$tiers = '';
$x     = 790;
for ( $i = 0; $i < 13; $i++ ) {
	$y      = 700 - $i * 40;
	$half   = 175 - $i * 12;
	$tiers .= sprintf(
		'<path d="M%1$d %2$d Q%3$d %4$d %5$d %6$d Q%7$d %8$d %1$d %9$d Q%10$d %8$d %11$d %6$d Q%12$d %4$d %1$d %2$d Z"/>',
		$x,
		$y,
		$x - $half * 0.4,
		$y + 2,
		$x - $half,
		$y + 24,
		$x - $half * 0.5,
		$y + 14,
		$y + 16,
		$x + $half * 0.5,
		$x + $half,
		$x + $half * 0.4
	);
}
?>
<svg class="hero-art" viewBox="0 0 1600 1000" preserveAspectRatio="xMidYMid slice" aria-hidden="true" focusable="false">
	<defs>
		<linearGradient id="ha-sky" x1="0" y1="0" x2="0" y2="1">
			<stop offset="0" stop-color="#8f999b"/>
			<stop offset="1" stop-color="#d3d5cf"/>
		</linearGradient>
		<linearGradient id="ha-sea" x1="0" y1="0" x2="0" y2="1">
			<stop offset="0" stop-color="#71878c"/>
			<stop offset="1" stop-color="#2c3b3f"/>
		</linearGradient>
		<linearGradient id="ha-glass" x1="0" y1="0" x2="0" y2="1">
			<stop offset="0" stop-color="#e2c38f" stop-opacity=".9"/>
			<stop offset="1" stop-color="#a8865a" stop-opacity=".7"/>
		</linearGradient>
		<pattern id="ha-slats" width="14" height="10" patternUnits="userSpaceOnUse">
			<rect width="14" height="10" fill="#151617"/>
			<rect width="2" height="10" fill="#1d1f20"/>
		</pattern>
		<pattern id="ha-waves" width="40" height="9" patternUnits="userSpaceOnUse">
			<path d="M0 8h40" stroke="#ffffff" stroke-opacity=".08" stroke-width="1"/>
		</pattern>
	</defs>

	<rect width="1600" height="560" fill="url(#ha-sky)"/>
	<rect y="560" width="1600" height="440" fill="url(#ha-sea)"/>
	<rect y="560" width="1600" height="440" fill="url(#ha-waves)"/>
	<path d="M0 560 C120 540 240 536 360 548 L520 560Z" fill="#5d6b64" opacity=".7"/>

	<!-- The house -->
	<g>
		<rect x="960" y="300" width="700" height="80" fill="#101112"/>
		<rect x="990" y="380" width="670" height="380" fill="url(#ha-slats)"/>
		<rect x="960" y="372" width="700" height="10" fill="#0c0d0e"/>
		<rect x="1040" y="420" width="190" height="130" fill="url(#ha-glass)"/>
		<rect x="1260" y="420" width="120" height="130" fill="url(#ha-glass)" opacity=".75"/>
		<rect x="1040" y="590" width="340" height="120" fill="#0f1011"/>
		<rect x="1060" y="606" width="110" height="88" fill="url(#ha-glass)" opacity=".55"/>
		<rect x="990" y="262" width="640" height="38" fill="none" stroke="#c9cdc8" stroke-opacity=".35" stroke-width="2"/>
		<rect x="900" y="752" width="760" height="16" fill="#6b5540"/>
		<rect x="900" y="768" width="760" height="10" fill="#3e3226"/>
	</g>

	<!-- Norfolk pine -->
	<g fill="#1c271b">
		<rect x="786" y="150" width="8" height="660" fill="#1a1c18"/>
		<?php echo $tiers; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</g>

	<!-- Coastal bush -->
	<path d="M0 820 C60 760 140 790 190 750 C240 712 300 760 360 740 C430 716 470 770 540 760 C620 748 660 800 740 790 C820 780 860 812 920 800 L1600 820 L1600 1000 L0 1000Z" fill="#2a3826"/>
	<path d="M0 880 C80 840 160 868 240 840 C320 812 380 860 470 850 C560 840 620 880 720 868 C820 856 900 890 1000 872 C1100 856 1180 890 1280 878 C1380 866 1480 896 1600 880 L1600 1000 L0 1000Z" fill="#1d281b"/>
	<path d="M0 940 C120 912 260 936 400 920 C560 902 700 940 860 930 C1020 920 1160 948 1320 936 C1440 928 1520 944 1600 938 L1600 1000 L0 1000Z" fill="#141c13"/>
</svg>
