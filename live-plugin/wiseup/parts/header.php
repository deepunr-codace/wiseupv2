<?php
/**
 * WiseUp header. Mirrors wiseup-site/src/components/Header.astro (same markup and classes, so the site's CSS and JS
 * apply unchanged); keep the two in sync. Variables: $wu_slug (home, about, contact, podcast).
 */
defined( 'ABSPATH' ) || exit;

$wu_page    = wiseup_manifest_page( $wu_slug );
$wu_podcast = 'podcast' === $wu_slug;
$wu_home    = 'home' === $wu_slug;
$wu_links   = wiseup_links( 'wiseup-header' );
// The button: the setting, else this page's own target from the build (a site path or an on-page #anchor).
$wu_cta     = $wu_page && $wu_page['cta'] ? $wu_page['cta'] : '/#contact';
$wu_cta     = 0 === strpos( $wu_cta, '/' ) ? home_url( $wu_cta ) : $wu_cta;
$wu_cta     = wiseup_opt( 'cta_url' ) ? wiseup_opt( 'cta_url' ) : $wu_cta;
$wu_cta     = apply_filters( 'wiseup_header_cta', $wu_cta, $wu_slug );
// /podcast's button reads "Get featured" (Header.astro's ctaLabel), other pages use the setting.
$wu_cta_lbl = $wu_podcast ? __( 'Get featured', 'wiseup' ) : wiseup_opt( 'cta_label' );
$wu_sub     = $wu_podcast && wiseup_opt( 'podcast_subscribe' );
$wu_target  = function ( $link ) { return $link['external'] ? ' target="_blank" rel="noopener"' : ''; };
// Active page (owner, 2026-11-25: green LED on the current page's dot). Compares URL paths only, so it also works on
// wiseup.local for links written as https://wiseup.in/...; "/" never matches, child paths count (/services/x → Services).
$wu_here    = trailingslashit( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '/', PHP_URL_PATH ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
$wu_is_cur  = function ( $url ) use ( $wu_here ) {
	$p = (string) wp_parse_url( (string) $url, PHP_URL_PATH );
	if ( '' === $p || '/' === $p || '#' === $url ) { return false; }
	$p = trailingslashit( $p );
	return 0 === strpos( $wu_here, $p );
};
$wu_cur_any = function ( $l ) use ( $wu_is_cur ) {
	if ( $wu_is_cur( $l['url'] ?? '' ) ) { return true; }
	foreach ( (array) ( $l['children'] ?? array() ) as $c ) { if ( $wu_is_cur( $c['url'] ?? '' ) ) { return true; } }
	return false;
};?>
<a class="skip" href="#main"><?php esc_html_e( 'Skip to content', 'wiseup' ); ?></a>
<header class="hd" data-head>
	<?php if ( $wu_podcast ) : ?>
		<a class="hd__logo hd__logo--podcast" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'WiseUp home', 'wiseup' ); ?>"><img src="<?php echo esc_url( wiseup_logo_url( true ) ); ?>" alt="<?php esc_attr_e( 'WiseUp Podcast', 'wiseup' ); ?>" width="404" height="174" decoding="async"></a>
	<?php else : ?>
		<a class="hd__logo<?php echo 'about' === $wu_slug ? ' hd__logo--dark' : ''; ?>" href="<?php echo $wu_home ? '#top' : esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo $wu_home ? esc_attr__( 'WiseUp, back to top', 'wiseup' ) : esc_attr__( 'WiseUp home', 'wiseup' ); ?>"><img src="<?php echo esc_url( wiseup_logo_url( false ) ); ?>" alt="WiseUp Branding logo" width="315" height="114" decoding="async"></a>
	<?php endif; ?>

	<nav class="hd__nav" aria-label="<?php esc_attr_e( 'WiseUp sites', 'wiseup' ); ?>">
		<?php foreach ( $wu_links as $l ) : ?>
			<?php if ( 'Services' === $l['label'] ) : // Services mega menu (owner, 2026-11-03) ?>
				<div class="hd__item hd__item--mega"><a class="hd__link hd__link--parent<?php echo $wu_is_cur( home_url( '/services/' ) ) ? ' is-current' : ''; ?>" href="<?php echo esc_url( home_url( '/services/' ) ); ?>" aria-haspopup="true"><span class="hd__dot" aria-hidden="true"></span>Services<svg class="hd__chev" width="10" height="10" viewBox="0 0 10 10" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m2 3.5 3 3 3-3"/></svg></a><div class="hd__mega"><div class="mega"><div class="mega__cols"><section class="mega__grp" style="--d:0"><a class="mega__head" href="https://wiseup.in/services/digital-marketing-agency-in-kerala/"><span class="mega__ico"><svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zm6.93 6h-2.95a15.65 15.65 0 0 0-1.38-3.56A8.03 8.03 0 0 1 18.92 8zM12 4.04c.83 1.2 1.48 2.53 1.91 3.96h-3.82c.43-1.43 1.08-2.76 1.91-3.96zM4.26 14C4.1 13.36 4 12.69 4 12s.1-1.36.26-2h3.38c-.08.66-.14 1.32-.14 2 0 .68.06 1.34.14 2H4.26zm.82 2h2.95c.32 1.25.78 2.45 1.38 3.56A7.987 7.987 0 0 1 5.08 16zm2.95-8H5.08a7.987 7.987 0 0 1 4.33-3.56A15.65 15.65 0 0 0 8.03 8zM12 19.96c-.83-1.2-1.48-2.53-1.91-3.96h3.82c-.43 1.43-1.08 2.76-1.91 3.96zM14.34 14H9.66c-.09-.66-.16-1.32-.16-2 0-.68.07-1.35.16-2h4.68c.09.65.16 1.32.16 2 0 .68-.07 1.34-.16 2zm.25 5.56c.6-1.11 1.06-2.31 1.38-3.56h2.95a8.03 8.03 0 0 1-4.33 3.56zM16.36 14c.08-.66.14-1.32.14-2 0-.68-.06-1.34-.14-2h3.38c.16.64.26 1.31.26 2s-.1 1.36-.26 2h-3.38z"/></svg></span><span class="mega__txt"><b>Digital Marketing</b></span><span class="mega__arrow" aria-hidden="true"><svg viewBox="0 0 24 24" width="16" height="16"><path d="M6.5 17.5 16 8M9 7h8.5v8.5" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a><ul class="mega__sub"><li><a href="#">Content Marketing</a></li><li><a href="#">Digital Branding</a></li><li><a href="#">Website Development</a></li><li><a href="#">Digital PR</a></li><li><a href="#">AI Automation &amp; CRM</a></li></ul></section><section class="mega__grp" style="--d:0"><a class="mega__head" href="https://wiseup.in/services/social-media-marketing-agency-in-kerala/"><span class="mega__ico"><svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21 6h-2v9H6v2c0 .55.45 1 1 1h11l4 4V7c0-.55-.45-1-1-1zm-4 6V3c0-.55-.45-1-1-1H3c-.55 0-1 .45-1 1v14l4-4h10c.55 0 1-.45 1-1z"/></svg></span><span class="mega__txt"><b>Social Media Marketing</b></span><span class="mega__arrow" aria-hidden="true"><svg viewBox="0 0 24 24" width="16" height="16"><path d="M6.5 17.5 16 8M9 7h8.5v8.5" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a><ul class="mega__sub"><li><a href="https://wiseup.in/services/social-media-marketing-agency-in-kerala/">Influencer Marketing</a></li><li><a href="https://wiseup.in/services/social-media-marketing-agency-in-kerala/">PR (Public Relations)</a></li><li><a href="https://wiseup.in/services/social-media-marketing-agency-in-kerala/">Engagement</a></li><li><a href="https://wiseup.in/services/social-media-marketing-agency-in-kerala/">Crisis Management</a></li><li><a href="https://wiseup.in/services/social-media-marketing-agency-in-kerala/">Sponsorship</a></li></ul></section><section class="mega__grp" style="--d:1"><a class="mega__head" href="https://wiseup.in/services/seo-company-in-kerala/"><span class="mega__ico"><svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M15.5 14h-.79l-.28-.27A6.471 6.471 0 0 0 16 9.5 6.5 6.5 0 1 0 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/></svg></span><span class="mega__txt"><b>SEO (Search Engine Optimization)</b></span><span class="mega__arrow" aria-hidden="true"><svg viewBox="0 0 24 24" width="16" height="16"><path d="M6.5 17.5 16 8M9 7h8.5v8.5" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a></section><section class="mega__grp" style="--d:2"><a class="mega__head" href="https://wiseup.in/services/performance-marketing-agency-in-kerala/"><span class="mega__ico"><svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M11.71 17.99A5.993 5.993 0 0 1 6 12c0-3.31 2.69-6 6-6 3.22 0 5.84 2.53 5.99 5.71l-2.1-.63a3.999 3.999 0 1 0-4.81 4.81l.63 2.1zM22 12c0 .3-.01.6-.04.9l-1.97-.59c.01-.1.01-.21.01-.31 0-4.42-3.58-8-8-8s-8 3.58-8 8 3.58 8 8 8c.1 0 .21 0 .31-.01l.59 1.97c-.3.03-.6.04-.9.04-5.52 0-10-4.48-10-10S6.48 2 12 2s10 4.48 10 10zm-3.77 4.26L22 15l-10-3 3 10 1.26-3.77 4.27 4.27 1.98-1.98-4.28-4.26z"/></svg></span><span class="mega__txt"><b>Performance Marketing (PPC)</b></span><span class="mega__arrow" aria-hidden="true"><svg viewBox="0 0 24 24" width="16" height="16"><path d="M6.5 17.5 16 8M9 7h8.5v8.5" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a><ul class="mega__sub"><li><a href="#">Google Ads</a></li><li><a href="#">Meta Ads</a></li></ul></section><section class="mega__grp" style="--d:3"><a class="mega__head" href="#"><span class="mega__ico"><svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17 10.5V7c0-.55-.45-1-1-1H4c-.55 0-1 .45-1 1v10c0 .55.45 1 1 1h12c.55 0 1-.45 1-1v-3.5l4 4v-11l-4 4z"/></svg></span><span class="mega__txt"><b>Video Production &amp; Photography</b></span><span class="mega__arrow" aria-hidden="true"><svg viewBox="0 0 24 24" width="16" height="16"><path d="M6.5 17.5 16 8M9 7h8.5v8.5" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a><ul class="mega__sub"><li><a href="#">Video Commercial</a><ul class="mega__third"><li><a href="#">Corporate Films</a></li><li><a href="#">Presentation (PPT)</a></li><li><a href="#">Concept Videos</a></li><li><a href="#">CGI Videos</a></li><li><a href="#">AI Videos</a></li></ul></li></ul></section><section class="mega__grp" style="--d:4"><a class="mega__head" href="https://wiseup.in/services/branding-agency-in-kerala/"><span class="mega__ico"><svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2C6.49 2 2 6.49 2 12s4.49 10 10 10a2.5 2.5 0 0 0 2.5-2.5c0-.61-.23-1.2-.64-1.67a.528.528 0 0 1-.13-.33c0-.28.22-.5.5-.5H16c3.31 0 6-2.69 6-6 0-4.96-4.49-9-10-9zm5.5 11c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zm-3-4c-.83 0-1.5-.67-1.5-1.5S13.67 6 14.5 6s1.5.67 1.5 1.5S15.33 9 14.5 9zM5 11.5c0-.83.67-1.5 1.5-1.5s1.5.67 1.5 1.5S7.33 13 6.5 13 5 12.33 5 11.5zm6-4c0 .83-.67 1.5-1.5 1.5S8 8.33 8 7.5 8.67 6 9.5 6s1.5.67 1.5 1.5z"/></svg></span><span class="mega__txt"><b>Brand Solutions</b></span><span class="mega__arrow" aria-hidden="true"><svg viewBox="0 0 24 24" width="16" height="16"><path d="M6.5 17.5 16 8M9 7h8.5v8.5" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a><ul class="mega__sub"><li><a href="#">Strategy &amp; Branding</a><ul class="mega__third"><li><a href="#">Logo Design</a></li><li><a href="#">Corporate Identity</a></li><li><a href="#">Consultancy</a></li></ul></li><li><a href="#">Product Packaging</a></li><li><a href="#">Signage</a></li><li><a href="#">Print Production</a><ul class="mega__third"><li><a href="#">Print Management</a></li></ul></li></ul></section><section class="mega__grp" style="--d:5"><a class="mega__head" href="#"><span class="mega__ico"><svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18 11v2h4v-2h-4zm-2 6.61c.96.71 2.21 1.65 3.2 2.39.4-.53.8-1.07 1.2-1.6-.99-.74-2.24-1.68-3.2-2.4-.4.54-.8 1.08-1.2 1.61zM20.4 5.6c-.4-.53-.8-1.07-1.2-1.6-.99.74-2.24 1.68-3.2 2.4.4.53.8 1.07 1.2 1.6.96-.72 2.21-1.65 3.2-2.4zM4 9c-1.1 0-2 .9-2 2v2c0 1.1.9 2 2 2h1v4h2v-4h1l5 3V6L8 9H4zm11.5 3c0-1.33-.58-2.53-1.5-3.35v6.69c.92-.81 1.5-2.01 1.5-3.34z"/></svg></span><span class="mega__txt"><b>Strategic Campaigns</b></span><span class="mega__arrow" aria-hidden="true"><svg viewBox="0 0 24 24" width="16" height="16"><path d="M6.5 17.5 16 8M9 7h8.5v8.5" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a><ul class="mega__sub"><li><a href="#">OOH Campaigns</a></li><li><a href="#">Print Campaigns</a></li><li><a href="#">Digital Campaigns</a></li><li><a href="#">Video Campaigns</a></li><li><a href="#">Radio Campaigns</a></li></ul></section><section class="mega__grp" style="--d:6"><a class="mega__head" href="#"><span class="mega__ico"><svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21 8c-1.45 0-2.26 1.44-1.93 2.51l-3.55 3.56c-.3-.09-.74-.09-1.04 0l-2.55-2.55C12.27 10.45 11.46 9 10 9c-1.45 0-2.27 1.44-1.93 2.52l-4.56 4.55C2.44 15.74 1 16.55 1 18c0 1.1.9 2 2 2 1.45 0 2.26-1.44 1.93-2.51l4.55-4.56c.3.09.74.09 1.04 0l2.55 2.55C12.73 16.55 13.54 18 15 18c1.45 0 2.27-1.44 1.93-2.52l3.56-3.55c1.07.33 2.51-.48 2.51-1.93 0-1.1-.9-2-2-2z"/><path d="m15 9 .94-2.07L18 6l-2.06-.93L15 3l-.92 2.07L12 6l2.08.93zM3.5 11 4 9l2-.5L4 8l-.5-2L3 8l-2 .5L3 9z"/></svg></span><span class="mega__txt"><b>Strategic Planning</b></span><span class="mega__arrow" aria-hidden="true"><svg viewBox="0 0 24 24" width="16" height="16"><path d="M6.5 17.5 16 8M9 7h8.5v8.5" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a><ul class="mega__sub"><li><a href="#">Market Research</a></li><li><a href="#">Promotional Plans</a></li></ul></section><section class="mega__grp" style="--d:7"><a class="mega__head" href="https://wiseup.in/services/media-buying-agency/"><span class="mega__ico"><svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="m22 3-1.67 1.67L18.67 3 17 4.67 15.33 3l-1.66 1.67L12 3l-1.67 1.67L8.67 3 7 4.67 5.33 3 3.67 4.67 2 3v16c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V3zM11 19H4v-6h7v6zm9 0h-7v-2h7v2zm0-4h-7v-2h7v2zm0-4H4V8h16v3z"/></svg></span><span class="mega__txt"><b>Media &amp; Release</b></span><span class="mega__arrow" aria-hidden="true"><svg viewBox="0 0 24 24" width="16" height="16"><path d="M6.5 17.5 16 8M9 7h8.5v8.5" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a><ul class="mega__sub"><li><a href="#">Media Buying</a><ul class="mega__third"><li><a href="#">Media Planning</a></li><li><a href="#">Media Monitoring</a></li></ul></li><li><a href="#">Print Media Release</a></li></ul></section><section class="mega__grp" style="--d:8"><a class="mega__head" href="https://wiseup.in/services/event-branding-agency-in-kerala/"><span class="mega__ico"><svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="m2 22 14-5-9-9zm12.53-9.47 5.59-5.59a1.25 1.25 0 0 1 1.77 0l.59.59 1.06-1.06-.59-.59a2.758 2.758 0 0 0-3.89 0l-5.59 5.59 1.06 1.06zm-4.47-5.65-.59.59 1.06 1.06.59-.59a2.758 2.758 0 0 0 0-3.89l-.59-.59-1.06 1.07.59.59c.48.48.48 1.28 0 1.76zm7 5-1.59 1.59 1.06 1.06 1.59-1.59a1.25 1.25 0 0 1 1.77 0l1.61 1.61 1.06-1.06-1.61-1.61a2.758 2.758 0 0 0-3.89 0zm-2-6-3.59 3.59 1.06 1.06 3.59-3.59a2.758 2.758 0 0 0 0-3.89l-1.59-1.59-1.06 1.06 1.59 1.59c.48.49.48 1.29 0 1.77z"/></svg></span><span class="mega__txt"><b>Event Branding</b></span><span class="mega__arrow" aria-hidden="true"><svg viewBox="0 0 24 24" width="16" height="16"><path d="M6.5 17.5 16 8M9 7h8.5v8.5" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a></section><section class="mega__grp" style="--d:9"><a class="mega__head" href="#"><span class="mega__ico"><svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M9.4 16.6 4.8 12l4.6-4.6L8 6l-6 6 6 6 1.4-1.4zm5.2 0 4.6-4.6-4.6-4.6L16 6l6 6-6 6-1.4-1.4z"/></svg></span><span class="mega__txt"><b>Web Solutions</b></span><span class="mega__arrow" aria-hidden="true"><svg viewBox="0 0 24 24" width="16" height="16"><path d="M6.5 17.5 16 8M9 7h8.5v8.5" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a><ul class="mega__sub"><li><a href="#">ERP Solutions</a></li></ul></section><section class="mega__grp mega__grp--all" style="--d:10"><a class="mega__head" href="<?php echo esc_url( home_url( '/services/' ) ); ?>"><span class="mega__ico"><svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M4 8h4V4H4v4zm6 12h4v-4h-4v4zm-6 0h4v-4H4v4zm0-6h4v-4H4v4zm6 0h4v-4h-4v4zm6-10v4h4V4h-4zm-6 4h4V4h-4v4zm6 6h4v-4h-4v4zm0 6h4v-4h-4v4z"/></svg></span><span class="mega__txt"><b>View all services</b></span><span class="mega__arrow" aria-hidden="true"><svg viewBox="0 0 24 24" width="16" height="16"><path d="M6.5 17.5 16 8M9 7h8.5v8.5" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a></section></div><aside class="mega__feat"><span class="mega__kick">Our services</span><p class="mega__h"><span class="mega__360">360°</span> Marketing Services</p><p class="mega__p">See the plan before you see a price.</p><button class="mega__plan" type="button" data-lead-open data-lead-source="header-mega">Get our plan</button></aside></div></div></div>
			<?php elseif ( ! empty( $l['children'] ) ) : ?>
				<div class="hd__item">
					<button class="hd__link hd__link--parent<?php echo $wu_cur_any( $l ) ? ' is-current' : ''; ?>" type="button" aria-haspopup="true"><span class="hd__dot" aria-hidden="true"></span><?php echo esc_html( $l['label'] ); ?><svg class="hd__chev" width="10" height="10" viewBox="0 0 10 10" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m2 3.5 3 3 3-3"/></svg></button>
					<div class="hd__drop">
						<?php foreach ( $l['children'] as $c ) : ?>
							<a href="<?php echo esc_url( $c['url'] ); ?>"<?php echo $wu_target( $c ); // phpcs:ignore -- static attributes ?>><?php echo esc_html( $c['label'] ); ?></a>
						<?php endforeach; ?>
					</div>
				</div>
			<?php else : ?>
				<?php $wu_c = $wu_is_cur( $l['url'] ); ?><a class="hd__link<?php echo $wu_c ? ' is-current' : ''; ?>" href="<?php echo esc_url( $l['url'] ); ?>"<?php echo $wu_c ? ' aria-current="page"' : ''; ?><?php echo $wu_target( $l ); // phpcs:ignore -- static attributes ?>><span class="hd__dot" aria-hidden="true"></span><?php echo esc_html( $l['label'] ); ?></a>
			<?php endif; ?>
		<?php endforeach; ?>
	</nav>

	<div class="hd__actions">
		<a class="hd__call" href="<?php echo esc_url( home_url( wiseup_opt( 'contact_page' ) ) ); ?>" aria-label="<?php esc_attr_e( 'Contact us', 'wiseup' ); ?>"><?php echo wiseup_icon( 'call' ); // phpcs:ignore -- static SVG ?></a>
		<?php if ( wiseup_opt( 'theme_toggle' ) ) : ?>
			<button class="hd__theme" type="button" data-theme-toggle aria-label="<?php esc_attr_e( 'Switch to light mode', 'wiseup' ); ?>" aria-pressed="false"><span class="hd__theme-ico"><?php echo wiseup_icon( 'moon' ) . wiseup_icon( 'sun' ); // phpcs:ignore -- static SVG ?></span></button>
		<?php endif; ?>

		<?php if ( $wu_sub ) : ?>
			<a class="hd__sub" href="<?php echo esc_url( wiseup_opt( 'subscribe_url' ) ); ?>" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'Subscribe to WiseUp Podcast on YouTube', 'wiseup' ); ?>">
				<?php echo str_replace( '<svg ', '<svg class="hd__sub-yt" ', wiseup_icon( 'yt-logo' ) ); // phpcs:ignore -- static SVG ?>
				<span class="hd__sub-label"><?php esc_html_e( 'Subscribe', 'wiseup' ); ?></span>
			</a>
		<?php endif; ?>

			<?php if ( ! $wu_podcast ) : ?><a class="hd__cta" href="<?php echo esc_url( $wu_cta ); ?>"><span class="hd__cta-glow" aria-hidden="true"></span><span class="hd__cta-border" aria-hidden="true"></span><span class="hd__cta-shine" aria-hidden="true"></span><span class="hd__cta-inner"><span class="hd__cta-label"><?php echo esc_html( $wu_cta_lbl ); ?></span></span></a><?php endif; ?>

		<button class="hd__menu" type="button" aria-expanded="false" aria-controls="menu" data-menu-btn><svg class="ico hd__burger" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true" focusable="false"><path d="M4 8h16"/><path d="M4 16h16"/></svg><span><?php esc_html_e( 'Menu', 'wiseup' ); ?></span></button>
	</div>
	<div class="menu" id="menu" hidden data-menu>
		<?php
		// phone menu: Services opens the same list as the desktop mega menu
		$wu_mob_svc = array(
			array( 'Digital Marketing', 'https://wiseup.in/services/digital-marketing-agency-in-kerala/' ),
			array( 'Social Media Marketing', 'https://wiseup.in/services/social-media-marketing-agency-in-kerala/' ),
			array( 'SEO (Search Engine Optimization)', 'https://wiseup.in/services/seo-company-in-kerala/' ),
			array( 'Performance Marketing (PPC)', 'https://wiseup.in/services/performance-marketing-agency-in-kerala/' ),
			array( 'Video Production & Photography', '#' ),
			array( 'Brand Solutions', 'https://wiseup.in/services/branding-agency-in-kerala/' ),
			array( 'Strategic Campaigns', '#' ),
			array( 'Strategic Planning', '#' ),
			array( 'Media & Release', 'https://wiseup.in/services/media-buying-agency/' ),
			array( 'Event Branding', 'https://wiseup.in/services/event-branding-agency-in-kerala/' ),
			array( 'Web Solutions', '#' ),
			array( 'View all services', home_url( '/services/' ) ),
		);
		?>
		<?php foreach ( $wu_links as $l ) : ?>
			<?php if ( 'Services' === $l['label'] ) : ?>
				<details class="menu__group menu__group--svc">
					<summary><span class="hd__dot" aria-hidden="true"></span><?php echo esc_html( $l['label'] ); ?><svg class="hd__chev" width="12" height="12" viewBox="0 0 10 10" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m2 3.5 3 3 3-3"/></svg></summary>
					<?php foreach ( $wu_mob_svc as $sv ) : ?>
						<a class="menu__sub" href="<?php echo esc_url( $sv[1] ); ?>" data-menu-link><?php echo esc_html( $sv[0] ); ?></a>
					<?php endforeach; ?>
				</details>
			<?php elseif ( ! empty( $l['children'] ) ) : ?>
				<details class="menu__group">
					<summary><span class="hd__dot" aria-hidden="true"></span><?php echo esc_html( $l['label'] ); ?><svg class="hd__chev" width="12" height="12" viewBox="0 0 10 10" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m2 3.5 3 3 3-3"/></svg></summary>
					<?php foreach ( $l['children'] as $c ) : ?>
						<a class="menu__sub" href="<?php echo esc_url( $c['url'] ); ?>"<?php echo $wu_target( $c ); // phpcs:ignore -- static attributes ?> data-menu-link><?php echo esc_html( $c['label'] ); ?></a>
					<?php endforeach; ?>
				</details>
			<?php else : ?>
				<?php $wu_c = $wu_is_cur( $l['url'] ); ?><a<?php echo $wu_c ? ' class="is-current" aria-current="page"' : ''; ?> href="<?php echo esc_url( $l['url'] ); ?>"<?php echo $wu_target( $l ); // phpcs:ignore -- static attributes ?> data-menu-link><span class="hd__dot" aria-hidden="true"></span><?php echo esc_html( $l['label'] ); ?></a>
			<?php endif; ?>
		<?php endforeach; ?>
		<a class="menu__call" href="<?php echo esc_url( home_url( wiseup_opt( 'contact_page' ) ) ); ?>" data-menu-link><?php echo wiseup_icon( 'call' ); // phpcs:ignore -- static SVG ?><?php esc_html_e( 'Contact Us', 'wiseup' ); ?></a>
		<?php if ( ! $wu_podcast ) : ?><a class="b b--teal b--block" href="<?php echo esc_url( $wu_cta ); ?>" data-menu-link="true"><span class="b__label"><?php echo esc_html( $wu_cta_lbl ); ?></span><span class="b__ico"><?php echo wiseup_icon( 'arrow' ) . wiseup_icon( 'arrow' ); // phpcs:ignore -- static SVG ?></span></a><?php endif; ?>
	</div>
</header>
<script>(function(){var m=document.getElementById('menu');if(!m||!window.MutationObserver)return;var r=document.documentElement,f=function(){r.classList.toggle('wu-menu-open',!m.hidden)};new MutationObserver(f).observe(m,{attributes:true,attributeFilter:['hidden']});})();</script>

