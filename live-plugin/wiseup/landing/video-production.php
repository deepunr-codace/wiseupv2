<?php
/**
 * Video Production & Photography ("WiseUp: Video Production" in the page Template dropdown). Built from the owner's brief
 * Downloads/WiseUp Studio – Video Production & Photography.docx (2026-12-02): headings and the "points to include" lists are
 * the doc's; the paragraphs are written from its writer instructions (word counts and keywords as asked). Films and frames
 * come from the WiseUp portfolio (wiseup.in/studio/portfolio/); the hero showreel (assets/landing/img/vp-reel.mp4) is a
 * 30 second cut of 12 of those films. Kept though not in the doc: AI Overview, Other services, contact tiles.
 * Styles: event-branding.css + digital-marketing.css + service-system.css + video-production.css (.vp-*).
 */
defined( 'ABSPATH' ) || exit;

$wu_src   = 'video-production';
$wu_title = apply_filters( 'wiseup_landing_title', 'Video Production Company in Calicut, Kerala | WiseUp Studio' );
$wu_desc  = apply_filters( 'wiseup_landing_description', 'WiseUp Studio is a video production company and photography studio in Calicut, Kerala: commercial films, TV and theatre ads, corporate videos, product shoots and corporate and event photography.' );
$wu_seo   = defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' );
if ( ! $wu_seo ) {
	add_filter( 'pre_get_document_title', function () use ( $wu_title ) { return $wu_title; } );
	add_action( 'wp_head', function () use ( $wu_title, $wu_desc ) {
		$url = get_permalink();
		echo '<meta name="description" content="' . esc_attr( $wu_desc ) . '">' . "\n";
		echo '<link rel="canonical" href="' . esc_url( $url ) . '">' . "\n";
		echo '<meta property="og:type" content="website">' . "\n";
		echo '<meta property="og:title" content="' . esc_attr( $wu_title ) . '">' . "\n";
		echo '<meta property="og:description" content="' . esc_attr( $wu_desc ) . '">' . "\n";
		echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
	}, 2 );
}
wiseup_landing_isolate();
add_action( 'wp_head', function () {
	echo "<script>(function(){if(matchMedia('(prefers-reduced-motion: reduce)').matches)return;var d=document.documentElement;d.classList.add('wu-motion');setTimeout(function(){if(!window.__wuEvMotion)d.classList.remove('wu-motion');},3000);})();</script>\n";
}, 1 );
add_action( 'wp_head', function () {
	foreach ( array( 'event-branding.css', 'digital-marketing.css', 'service-system.css', 'video-production.css' ) as $css ) {
		echo '<link rel="stylesheet" href="' . esc_url( WISEUP_URL . 'assets/css/' . $css . '?ver=' . filemtime( WISEUP_DIR . 'assets/css/' . $css ) ) . "\">\n";
	}
}, 8 );

$wu_wa    = 'https://wa.me/916282434503?text=' . rawurlencode( 'Hi WiseUp, I would like to discuss a video or photography project.' );
$wu_arrow = '<svg class="ico" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg>';
$wu_ne    = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg>';
$wu_btn   = function ( $label, $look = 'teal', $attrs = '' ) use ( $wu_arrow ) {
	$tag = false !== strpos( $attrs, 'href=' ) ? 'a' : 'button';
	return '<' . $tag . ( 'button' === $tag ? ' type="button"' : '' ) . ' class="b b--' . $look . '" ' . $attrs . '><span class="b__label">' . esc_html( $label ) . '</span><span class="b__ico">' . $wu_arrow . $wu_arrow . '</span></' . $tag . '>';
};
$wu_lead    = 'data-lead-open data-lead-source="' . esc_attr( $wu_src ) . '"';
$wu_eyebrow = function ( $t ) { return '<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>' . esc_html( $t ) . '</p>'; };
$wu_h       = function ( $a, $b ) { return '<span class="sh__a">' . esc_html( $a ) . '</span> <span class="sh__b">' . esc_html( $b ) . '</span>'; };
$wu_wa_svg   = '<svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.47 14.38c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.16-.17.2-.35.22-.64.08-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.6.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.22 3.08c.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.08 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.13-.27-.2-.57-.35zM12.04 2C6.5 2 2 6.5 2 12.04c0 1.77.46 3.5 1.34 5.02L2 22l5.07-1.33a10 10 0 0 0 4.97 1.27C17.58 21.94 22 17.5 22 12.04 22 6.5 17.58 2 12.04 2z"/></svg>';
$wu_call_svg = '<svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1C10.61 21 3 13.39 3 4c0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/></svg>';
$wu_pin_svg  = '<svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 0 1 0-5 2.5 2.5 0 0 1 0 5z"/></svg>';
$wu_play     = '<span class="vp-play" aria-hidden="true"><svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.5v13l11-6.5z"/></svg></span>';
$wu_zoom     = '<span class="vp-play vp-play--zoom" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="6"/><path d="m20 20-4.5-4.5M11 8.5v5M8.5 11h5"/></svg></span>';

// Films and frames from the WiseUp portfolio: key => [ poster path, video path (empty = photo), title, label, shape ].
$wu_up = 'https://wiseup.in/wp-content/uploads/';
$wu_m  = array(
	'eallisto'  => array( 'video-thumbs/28e20c49933785539d7bbec1c6196b51.jpg', '2026/08/Eallisto-brand-film.mp4', 'Eallisto Energies', 'Brand film', 'w', WISEUP_URL . 'assets/landing/img/vp-post-eallisto.webp' ),
	'eallisto2' => array( 'video-thumbs/7e7eab07883d5ae3449885d5611dbc40.jpg', '2026/08/Eallisto-coperate.mp4', 'Eallisto Energies', 'Corporate film', 'w' ),
	'codeace'   => array( 'video-thumbs/fba3c7ac113ee1ff920b5107f601924a.jpg', 'video-web/39f4181908a50e58140a856b6c1cc095.mp4', 'CodeAce', 'Corporate film', 'w', WISEUP_URL . 'assets/landing/img/vp-post-codeace.webp' ),
	'sathya1'   => array( 'video-thumbs/7459b0bedb4113009e68082254dc346a.jpg', 'video-web/967f61550e8b7d9cea0a6a0be66c0a45.mp4', 'Sathya', 'Commercial film', 'w', WISEUP_URL . 'assets/landing/img/vp-post-sathya.webp' ),
	'sathya2'   => array( 'video-thumbs/672cd6656411fb18093001bb81566758.jpg', 'video-web/43b6a9684fdbdb8806335bc3a83b9e35.mp4', 'Sathya', 'Commercial film', 'w' ),
	'sathya3'   => array( 'video-thumbs/cc4cddadd834a2d5970c9d31d9a7897c.jpg', 'video-web/907fdc086de795fe276a478d493d8190.mp4', 'Sathya', 'Commercial film', 'w' ),
	'sathya4'   => array( 'video-thumbs/69732f7f6205864a7f1daa7afb50ab4c.jpg', 'video-web/5f26cf2e1f18c94e10c5dbc73454ac29.mp4', 'Sathya', 'Commercial film', 'w' ),
	'sathya5'   => array( 'video-thumbs/5764950c2439203ac31c863ccb1d0778.jpg', 'video-web/ba171e9511c223a0149e9c5cc0d58f9e.mp4', 'Sathya', 'Commercial film', 't' ),
	'onam'      => array( 'video-thumbs/7b6878deb67d0c9c3ecc25daedefa1eb.jpg', 'video-web/a120e7110524cdaf885a647da8aaa01d.mp4', 'Sathya Onam', 'Campaign video', 't' ),
	'campaign'  => array( 'video-thumbs/28522ebef891b507848c78089a639503.jpg', 'video-web/ef1c68bad71da472d966a79e288ea6b5.mp4', 'Campaign', 'Digital advertisement', 't' ),
	'whatif'    => array( 'video-thumbs/e33ed80a4725d6edf470ee50aa427137.jpg', 'video-web/a511d22094b6aa8c5663257e701aea09.mp4', 'What if', 'Digital advertisement', 't' ),
	'rattan'    => array( 'video-thumbs/72f4425855a9f233547301b04e19d6cd.jpg', 'video-web/5725f4bcbd730aea82a36d787edb91a9.mp4', 'Rattan chair', 'Product shoot', 't' ),
	'elanza'    => array( 'video-thumbs/b6b2a8dd9f4be0e24a2ef094a9e518b6.jpg', 'video-web/eaa6ad63dc9cb50a1953052984b85edc.mp4', 'Elanza dining set', 'Product shoot', 't' ),
);
// Photographs: key => [ url, title, label, shape ].
$wu_ph = array(
	'rattan'    => array( $wu_up . 'video-thumbs/72f4425855a9f233547301b04e19d6cd.jpg', 'Rattan chair', 'Product photography', 't' ),
	'elanza'    => array( $wu_up . 'video-thumbs/b6b2a8dd9f4be0e24a2ef094a9e518b6.jpg', 'Elanza dining set', 'Product photography', 't' ),
	'gloveda'   => array( WISEUP_URL . 'assets/landing/img/case-gloveda.webp', 'Gloveda', 'Product photography', 'w' ),
	'onam'      => array( $wu_up . 'video-thumbs/7b6878deb67d0c9c3ecc25daedefa1eb.jpg', 'Sathya Onam', 'Advertising photoshoot', 't' ),
	'team'      => array( WISEUP_URL . 'assets/reach/reach-team.webp', 'Team portrait', 'Corporate photography', 'w' ),
	'award'     => array( WISEUP_URL . 'assets/reach/reach-award.webp', 'Award moment', 'Corporate photography', 'w' ),
	'partner'   => array( WISEUP_URL . 'assets/reach/reach-knowledge-partner.webp', 'Knowledge partner', 'Event photography', 'w' ),
	'trophy'    => array( WISEUP_URL . 'assets/reach/reach-trophy.webp', 'Award night', 'Event photography', 'w' ),
	'creator'   => array( WISEUP_URL . 'assets/reach/reach-creator-collective.webp', 'Creator Collective, Kochi', 'Event photography', 'w' ),
	'conf'      => array( WISEUP_URL . 'assets/reach/reach-conference.webp', 'Conference', 'Event photography', 'w' ),
	'bangkok'   => array( WISEUP_URL . 'assets/reach/reach-bangkok.webp', 'Affiliate World Asia, Bangkok', 'Event photography', 't' ),
);

// A film tile (opens the player) and a photo tile (opens the viewer).
$wu_vt = function ( $k, $cls = '' ) use ( $wu_m, $wu_up, $wu_play ) {
	$v = $wu_m[ $k ];
	$wu_po = isset( $v[5] ) ? $v[5] : $wu_up . $v[0]; // a clean poster frame (no burnt-in title) when one exists
	return '<button type="button" class="vp-t vp-t--' . $v[4] . ( $cls ? ' ' . $cls : '' ) . '" data-vp-v="' . esc_url( $wu_up . $v[1] ) . '" data-vp-p="' . esc_url( $wu_po ) . '" aria-label="' . esc_attr( 'Play: ' . $v[2] . ', ' . strtolower( $v[3] ) ) . '">'
		. '<img src="' . esc_url( $wu_po ) . '" alt="' . esc_attr( $v[2] . ' ' . strtolower( $v[3] ) . ' by WiseUp Studio' ) . '" loading="lazy" decoding="async">' . $wu_play
		. '<span class="vp-t__cap"><b>' . esc_html( $v[2] ) . '</b><small>' . esc_html( $v[3] ) . '</small></span></button>';
};
$wu_pt = function ( $k, $cls = '' ) use ( $wu_ph, $wu_zoom ) {
	$p = $wu_ph[ $k ];
	return '<button type="button" class="vp-t vp-t--' . $p[3] . ( $cls ? ' ' . $cls : '' ) . '" data-vp-i="' . esc_url( $p[0] ) . '" aria-label="' . esc_attr( 'Open photo: ' . $p[1] ) . '">'
		. '<img src="' . esc_url( $p[0] ) . '" alt="' . esc_attr( $p[1] . ', ' . strtolower( $p[2] ) . ' by WiseUp Studio' ) . '" loading="lazy" decoding="async">' . $wu_zoom
		. '<span class="vp-t__cap"><b>' . esc_html( $p[1] ) . '</b><small>' . esc_html( $p[2] ) . '</small></span></button>';
};
$wu_list = function ( $items, $desc = false ) {
	if ( ! $items ) return '';
	$o = '<ul class="vp-pts' . ( $desc ? ' vp-pts--d' : '' ) . '" role="list">';
	foreach ( $items as $i ) {
		if ( $desc && false !== strpos( $i, ': ' ) ) { $p = explode( ': ', $i, 2 ); $o .= '<li><span><strong>' . esc_html( $p[0] ) . ':</strong> ' . esc_html( $p[1] ) . '</span></li>'; }
		else $o .= '<li>' . esc_html( $i ) . '</li>';
	}
	return $o . '</ul>';
};

// "Made to Move Audiences" (doc 3): [ title, text, points, media html ].
$wu_ads = array(
	array( 'TV Commercials', 'Television commercials bring brand messages to a broad audience through compelling storytelling and visual presentation. WiseUp Studio develops advertising films that combine creative concepts, professional production and clear brand communication.', array( 'Television advertisements', 'Brand campaign films', 'Product advertisements' ), $wu_vt( 'sathya2' ) . $wu_vt( 'sathya3' ), 'Production capabilities include:', 'From the initial concept to the final commercial, each production is developed to communicate the intended message through engaging visuals.' ),
	array( 'Theatre Ads', 'The big screen creates an opportunity for brands to make a strong visual impression. WiseUp Studio produces cinema advertising films for theatre audiences, presenting products, services and brand campaigns through high-impact visuals and creative storytelling.', array( 'Cinema advertising films', 'Big-screen brand promotions', 'Product and service advertisements' ), '<button type="button" class="vp-t vp-t--w" data-vp-v="' . esc_url( WISEUP_URL . 'assets/landing/img/mb-screen-kollam.mp4' ) . '" data-vp-p="' . esc_url( WISEUP_URL . 'assets/landing/img/mb-screen-kollam.webp' ) . '" aria-label="Play: Kollam, theatre teaser"><img src="' . esc_url( WISEUP_URL . 'assets/landing/img/mb-screen-kollam.webp' ) . '" alt="Kollam theatre teaser by WiseUp Studio" loading="lazy" decoding="async">' . $wu_play . '<span class="vp-t__cap"><b>Kollam</b><small>Theatre teaser</small></span></button>', 'Production includes:', '' ),
	array( 'Digital Ads', 'Digital advertising demands visuals that capture attention quickly and communicate effectively across different platforms. As a creative video production agency, WiseUp Studio develops promotional videos and short-form advertisements suited to digital campaigns.', array( 'Social media video advertisements', 'Digital campaign videos', 'Promotional videos', 'Short-form advertising content' ), $wu_vt( 'campaign' ) . $wu_vt( 'whatif' ) . $wu_vt( 'sathya5' ), 'Digital video production includes:', 'Each video is planned around the campaign concept, platform requirements and intended audience.' ),
	array( 'Advertising Photoshoots', 'Advertising photography transforms campaign concepts into visuals that communicate brand messages. WiseUp Studio develops creative photoshoots for product promotions, brand campaigns and commercial advertising, producing images suited to digital platforms and traditional marketing materials.', array(  ), $wu_pt( 'onam' ) . $wu_pt( 'elanza' ), '', 'The process combines creative direction, styling, composition and professional execution to create campaign-ready photographs.' ),
	array( 'Product Shoots', 'Product shoots bring attention to the details that make a product distinctive. WiseUp Studio creates commercial photographs and videos that highlight product features, presentation and design. From styling and lighting to the final visual output, every shoot is planned to suit its intended advertising or promotional purpose.', array( 'Commercial product photography', 'Product videos', 'Product styling and presentation' ), $wu_vt( 'rattan' ) . $wu_vt( 'elanza' ), 'Capabilities include:', '' ),
);

// "Through Our Lens" (doc 6): filters and categories are the doc's. [ filter category, label shown, kind (v film / p photo), key ].
$wu_cats = array( 'All Work', 'Video Commercials', 'Product Shoots', 'Corporate Films', 'Product Photography', 'Corporate Photography', 'Event Photography' );
$wu_tile = function ( $kind, $key, $label ) use ( $wu_m, $wu_ph, $wu_up, $wu_play, $wu_zoom ) {
	if ( 'v' === $kind ) {
		$v  = $wu_m[ $key ];
		$po = isset( $v[5] ) ? $v[5] : $wu_up . $v[0];
		return '<button type="button" class="vp-t vp-t--t" data-vp-v="' . esc_url( $wu_up . $v[1] ) . '" data-vp-p="' . esc_url( $po ) . '" aria-label="' . esc_attr( 'Play: ' . $v[2] . ', ' . $label ) . '"><img src="' . esc_url( $po ) . '" alt="' . esc_attr( $v[2] . ' ' . strtolower( $label ) . ' by WiseUp Studio' ) . '" loading="lazy" decoding="async">' . $wu_play . '<span class="vp-t__cap"><b>' . esc_html( $v[2] ) . '</b><small>' . esc_html( $label ) . '</small></span></button>';
	}
	$p = $wu_ph[ $key ];
	return '<button type="button" class="vp-t vp-t--t" data-vp-i="' . esc_url( $p[0] ) . '" aria-label="' . esc_attr( 'Open photo: ' . $p[1] ) . '"><img src="' . esc_url( $p[0] ) . '" alt="' . esc_attr( $p[1] . ', ' . strtolower( $label ) . ' by WiseUp Studio' ) . '" loading="lazy" decoding="async">' . $wu_zoom . '<span class="vp-t__cap"><b>' . esc_html( $p[1] ) . '</b><small>' . esc_html( $label ) . '</small></span></button>';
};
$wu_pf = array(
	array( 'Video Commercials', 'Commercial Film', 'v', 'sathya1' ),
	array( 'Product Photography', 'Product Photography', 'p', 'rattan' ),
	array( 'Corporate Photography', 'Corporate Photography', 'p', 'team' ),
	array( 'Video Commercials', 'Digital Advertisement', 'v', 'campaign' ),
	array( 'Product Shoots', 'Product Shoot', 'v', 'rattan' ),
	array( 'Event Photography', 'Event Photography', 'p', 'partner' ),
	array( 'Corporate Films', 'Corporate Film', 'v', 'codeace' ),
	array( 'Product Photography', 'Product Photography', 'p', 'elanza' ),
	array( 'Video Commercials', 'Commercial Film', 'v', 'sathya3' ),
	array( 'Corporate Photography', 'Corporate Photography', 'p', 'award' ),
	array( 'Corporate Films', 'Corporate Film', 'v', 'eallisto' ),
	array( 'Event Photography', 'Event Photography', 'p', 'trophy' ),
);
$wu_work = array();
foreach ( $wu_pf as $wu_w ) $wu_work[] = array( $wu_w[0], $wu_tile( $wu_w[2], $wu_w[3], $wu_w[1] ) );

$wu_addr = wiseup_opt( 'contact_address' );
$wu_map  = wiseup_opt( 'contact_map' );
$wu_rl   = WISEUP_URL . 'assets/landing/img/vp-reel';

// Structured data for crawlers (2026-12-04): the studio's services exactly as the page lists them, as a schema.org Service with an offer catalogue.
add_action( 'wp_head', function () use ( $wu_title ) {
	$offers = array(
		array( 'Corporate Video Production', 'Professional videos introducing businesses, their people, services and capabilities.' ),
		array( 'Brand Films and Documentaries', 'Story-driven productions that communicate brand values, identity and experiences.' ),
		array( 'Promotional Videos', 'Engaging visual content highlighting products, services and business offerings.' ),
		array( 'Product Videos', 'Detailed product presentations showcasing features, functionality and design.' ),
		array( 'Social Media and Advertising Videos', 'Platform-ready video content created for brand promotions and marketing campaigns.' ),
		array( 'Product Photography', 'Detailed product visuals for catalogues, websites and advertising.' ),
		array( 'Corporate Photography', 'Professional portraits, team photographs and workplace visuals.' ),
		array( 'Event Photography', 'Coverage of conferences, launches, business gatherings and brand events.' ),
		array( 'Creative Photography', 'Concept-driven images that bring brand ideas and visual campaigns to life.' ),
		array( 'Advertising Photography', 'Campaign-focused photographs for promotions, marketing materials and brand communication.' ),
		array( 'E-commerce Product Photography', 'Clean, detailed images designed for online stores, catalogues and product listings.' ),
		array( 'Lifestyle Product Photography', 'Products captured in carefully styled settings that communicate their use and appeal.' ),
		array( 'Creative Product Photography', 'Concept-led visuals that give products a distinctive presentation.' ),
		array( '360 Product Photography', 'Rotational product imagery that allows viewers to examine products from multiple angles.' ),
		array( 'Commercial Product Photoshoots', 'Professional shoots for advertising, brand campaigns and promotional materials.' ),
		array( 'TV Commercials', 'Television commercials bring brand messages to a broad audience through compelling storytelling and visual presentation. WiseUp Studio develops advertising films that combine creative concepts, professional production and clear brand communication.' ),
		array( 'Theatre Ads', 'The big screen creates an opportunity for brands to make a strong visual impression. WiseUp Studio produces cinema advertising films for theatre audiences, presenting products, services and brand campaigns through high-impact visuals and creative storytelling.' ),
		array( 'Digital Ads', 'Digital advertising demands visuals that capture attention quickly and communicate effectively across different platforms. As a creative video production agency, WiseUp Studio develops promotional videos and short-form advertisements suited to digital campaigns.' ),
		array( 'Advertising Photoshoots', 'Advertising photography transforms campaign concepts into visuals that communicate brand messages. WiseUp Studio develops creative photoshoots for product promotions, brand campaigns and commercial advertising, producing images suited to digital platforms and traditional marketing materials.' ),
		array( 'Product Shoots', 'Product shoots bring attention to the details that make a product distinctive. WiseUp Studio creates commercial photographs and videos that highlight product features, presentation and design. From styling and lighting to the final visual output, every shoot is planned to suit its intended advertising or promotional purpose.' )
	);
	$items = array();
	foreach ( $offers as $o ) $items[] = array( '@type' => 'Offer', 'itemOffered' => array( '@type' => 'Service', 'name' => $o[0], 'description' => $o[1] ) );
	$data = array(
		'@context'        => 'https://schema.org',
		'@type'           => 'Service',
		'name'            => 'Video Production & Photography',
		'serviceType'     => 'Video production company and photography studio',
		'url'             => get_permalink(),
		'description'     => 'WiseUp Studio is a creative video production company in Calicut, Kerala: commercial films, corporate videos, product shoots and professional photography.',
		'areaServed'      => array( '@type' => 'AdministrativeArea', 'name' => 'Kerala, India' ),
		'provider'        => array(
			'@type'     => 'ProfessionalService',
			'name'      => 'WiseUp Studio',
			'url'       => home_url( '/' ),
			'telephone' => '+91 62824 34503',
			'address'   => array( '@type' => 'PostalAddress', 'streetAddress' => 'Third Floor, Sahya Building, Govt. Cyberpark, Nellikkode', 'addressLocality' => 'Kozhikode', 'addressRegion' => 'Kerala', 'postalCode' => '673016', 'addressCountry' => 'IN' ),
			'parentOrganization' => array( '@type' => 'Organization', 'name' => 'CodeAce IT Solutions' ),
		),
		'hasOfferCatalog' => array( '@type' => 'OfferCatalog', 'name' => 'Video production and photography services', 'itemListElement' => $items ),
	);
	echo '<script type="application/ld+json">' . str_replace( '</', '<\\/', wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) ) . "</script>\n";
}, 3 );

wiseup_landing_open( 'wu-landing wu-ev-page wu-dm-page wu-vp-page' );
?>
<div class="wiseup-home wiseup-in-theme wu-ev wu-dm wu-vp">
<main id="main">

	<!-- 1. Hero: the studio showreel plays behind the copy -->
	<section class="ev-hero dm-hero vp-hero" data-css-intro>
		<div class="vp-hbg" aria-hidden="true">
			<picture>
				<source media="(max-width: 767px)" srcset="<?php echo esc_url( WISEUP_URL . 'assets/landing/img/vp-hero-gear-m.webp' ); ?>">
				<img src="<?php echo esc_url( WISEUP_URL . 'assets/landing/img/vp-hero-gear-1400.webp' ); ?>" srcset="<?php echo esc_url( WISEUP_URL . 'assets/landing/img/vp-hero-gear-800.webp' ); ?> 800w, <?php echo esc_url( WISEUP_URL . 'assets/landing/img/vp-hero-gear-1400.webp' ); ?> 1400w, <?php echo esc_url( WISEUP_URL . 'assets/landing/img/vp-hero-gear-2172.webp' ); ?> 2172w" sizes="100vw" width="2172" height="724" alt="" fetchpriority="high" decoding="async">
			</picture>
		</div>
		<div class="wrap ev-hero__grid">
			<div class="ev-hero__copy">
				<h1 class="eyebrow dm-hero__pill"><span class="eyebrow__dot" aria-hidden="true"></span>Video Production &amp; Photography</h1>
				<h2 class="ev-hero__h"><span class="sh__a">Every Frame Tells a Story.</span> <span class="sh__b">Make Yours Unforgettable.</span></h2>
				<p class="ev-hero__p">WiseUp Studio is a creative video production company bringing brand stories to life through compelling visuals. From commercial films and corporate videos to product shoots and professional photography, every project combines creative direction, thoughtful storytelling and visual execution to create content that connects brands with their audiences.</p>
				<div class="ev-btns">
					<?php echo $wu_btn( 'Discuss Your Project', 'teal', $wu_lead ); // phpcs:ignore ?>
					<?php echo $wu_btn( 'Watch the Showreel', 'night', 'data-vp-v="' . esc_url( $wu_rl . '.mp4' ) . '" data-vp-p="' . esc_url( $wu_rl . '.webp' ) . '"' ); // phpcs:ignore ?>
				</div>
			</div>
		</div>
	</section>

<?php wiseup_ai_overview( array(
	'q'      => 'What does WiseUp Studio do?',
	'a'      => '<b>WiseUp Studio</b> is a video production company and photography studio in Calicut, Kerala. It plans, shoots and edits <b>commercial films, corporate videos, product shoots and photography</b> for brands, businesses and advertising campaigns.',
	'points' => array(
		array( 'Video', 'Corporate videos, brand films and documentaries, promotional, product, social media and advertising videos.' ),
		array( 'Commercials', 'TV commercials, theatre ads, digital ads, advertising photoshoots and product shoots.' ),
		array( 'Photography', 'Product, corporate, event, creative and advertising photography, including 360 product photography.' ),
		array( 'Where', 'Based in Kozhikode (Calicut), working with businesses across Kerala.' ),
	),
	'links'  => array( array( 'Video & photo', '#vp-lens' ), array( 'Commercials', '#vp-ads' ), array( 'Products', '#vp-products' ), array( 'Portfolio', '#vp-work' ) ),
) ); ?>

	<!-- 2. Ideas take shape behind the lens -->
	<section class="sec ev-sec vp-s vp-bg vp-s--lens" id="vp-lens" aria-labelledby="vp-lens-h" style="--vp-bg:url('<?php echo esc_url( WISEUP_URL . 'assets/studio/explainer-training.webp' ); ?>')">
		<div class="wrap">
			<div class="ev-head">
				<div class="sh">
					<?php echo $wu_eyebrow( 'What we create' ); // phpcs:ignore ?>
					<h2 class="sh__h" id="vp-lens-h"><?php echo $wu_h( 'Ideas Take Shape', 'Behind the Lens' ); // phpcs:ignore ?></h2>
				</div>
				<div class="ev-intro"><p>From the first creative concept to the final frame, WiseUp Studio develops visual content that gives brands a distinctive presence. Combining creative direction, production expertise and technical execution, the studio creates engaging visuals for businesses, products and advertising campaigns.</p></div>
			</div>

			<div class="vp-ch">
				<div class="vp-ch__md vp-ch__md--3 vp-film"><?php echo $wu_vt( 'eallisto' ) . $wu_vt( 'sathya1' ) . $wu_vt( 'codeace' ); // phpcs:ignore ?></div>
				<div class="vp-ch__tx">
					<div class="vp-ch__hd"><span class="vp-n" aria-hidden="true">01</span><h3 class="vp-h3">Video Production</h3></div>
					<div class="vp-ch__bd">
						<p>From concept development and scripting to shooting, editing and final delivery, WiseUp Studio handles every stage of video creation. The videography services cover brand films, promotional content and commercial productions, with each project shaped around its communication goals.<span class="vp-p2">As a creative video production studio, the team specialises in:</span></p>
						<?php echo $wu_list( array( 'Corporate Video Production: Professional videos introducing businesses, their people, services and capabilities.', 'Brand Films and Documentaries: Story-driven productions that communicate brand values, identity and experiences.', 'Promotional Videos: Engaging visual content highlighting products, services and business offerings.', 'Product Videos: Detailed product presentations showcasing features, functionality and design.', 'Social Media and Advertising Videos: Platform-ready video content created for brand promotions and marketing campaigns.' ), true ); // phpcs:ignore ?>
					</div>
				</div>
			</div>

			<div class="vp-ch">
				<div class="vp-ch__md vp-ch__md--4 vp-sheet"><?php echo $wu_pt( 'rattan' ) . $wu_pt( 'partner' ) . $wu_pt( 'onam' ) . $wu_pt( 'trophy' ); // phpcs:ignore ?></div>
				<div class="vp-ch__tx">
					<div class="vp-ch__hd"><span class="vp-n" aria-hidden="true">02</span><h3 class="vp-h3">Photography</h3></div>
					<div class="vp-ch__bd">
						<p>Strong visuals help brands communicate their identity, showcase products and create memorable impressions. WiseUp Studio delivers photography services for commercial, corporate and promotional requirements, combining creative concepts with thoughtful composition to produce purposeful visual content.<span class="vp-p2">The studio develops tailored photography solutions for different industries and brand requirements, including:</span></p>
						<?php echo $wu_list( array( 'Product Photography: Detailed product visuals for catalogues, websites and advertising.', 'Corporate Photography: Professional portraits, team photographs and workplace visuals.', 'Event Photography: Coverage of conferences, launches, business gatherings and brand events.', 'Creative Photography: Concept-driven images that bring brand ideas and visual campaigns to life.', 'Advertising Photography: Campaign-focused photographs for promotions, marketing materials and brand communication.' ), true ); // phpcs:ignore ?>
						<p class="vp-after">With integrated photography and videography services, brands can maintain a consistent visual direction across different media.<span class="vp-p2"><?php echo $wu_btn( 'wiseup studio', 'night', 'href="https://wiseup.in/wiseup-studio/"' ); // phpcs:ignore ?></span></p>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- 3. Made to move audiences -->
	<section class="sec ev-sec vp-s vp-bg vp-s--screen" id="vp-ads" aria-labelledby="vp-ads-h" style="--vp-bg:url('<?php echo esc_url( WISEUP_URL . 'assets/studio/tvc.webp' ); ?>')">
		<div class="wrap">
			<div class="ev-head">
				<div class="sh">
					<?php echo $wu_eyebrow( 'Commercials' ); // phpcs:ignore ?>
					<h2 class="sh__h" id="vp-ads-h"><?php echo $wu_h( 'Made to Move', 'Audiences' ); // phpcs:ignore ?></h2>
				</div>
				<div class="ev-intro"><p>Advertising is more than presenting a product or service; it is about creating a visual message that stays with the audience. WiseUp Studio produces commercials and promotional content for television, theatres and digital platforms, alongside advertising photoshoots and product campaigns.</p></div>
			</div>
			<div class="vp-tabs" data-vp-tabs>
				<div class="vp-tabs__nav" role="tablist" aria-label="Commercial production">
					<?php foreach ( $wu_ads as $wu_i => $a ) : ?>
					<button type="button" role="tab" id="vp-tab-<?php echo (int) $wu_i; ?>" aria-controls="vp-pan-<?php echo (int) $wu_i; ?>" aria-selected="<?php echo 0 === $wu_i ? 'true' : 'false'; ?>"<?php echo 0 === $wu_i ? '' : ' tabindex="-1"'; ?>><span class="vp-n" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $wu_i + 1 ) ); ?></span><?php echo esc_html( $a[0] ); ?></button>
					<?php endforeach; ?>
				</div>
				<?php foreach ( $wu_ads as $wu_i => $a ) : ?>
				<div class="vp-pan" role="tabpanel" id="vp-pan-<?php echo (int) $wu_i; ?>" aria-labelledby="vp-tab-<?php echo (int) $wu_i; ?>"<?php echo 0 === $wu_i ? '' : ' hidden'; ?>>
					<div class="vp-pan__tx">
						<h3 class="vp-h3"><?php echo esc_html( $a[0] ); ?></h3>
						<p><?php echo esc_html( $a[1] ); ?><?php if ( $a[4] ) : ?><span class="vp-p2"><?php echo esc_html( $a[4] ); ?></span><?php endif; ?></p>
						<?php echo $wu_list( $a[2] ); // phpcs:ignore ?>
						<?php if ( $a[5] ) : ?><p><?php echo esc_html( $a[5] ); ?></p><?php endif; ?>
					</div>
					<div class="vp-pan__md"><?php echo $a[3]; // phpcs:ignore ?></div>
				</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- 4. Products deserve the spotlight -->
	<section class="sec ev-sec vp-s vp-bg vp-s--studio" id="vp-products" aria-labelledby="vp-products-h" style="--vp-bg:url('<?php echo esc_url( WISEUP_URL . 'assets/studio/product-shoots.webp' ); ?>')">
		<div class="wrap">
			<div class="ev-head">
				<div class="sh">
					<?php echo $wu_eyebrow( 'Product photography' ); // phpcs:ignore ?>
					<h2 class="sh__h" id="vp-products-h"><?php echo $wu_h( 'Products Deserve', 'the Spotlight' ); // phpcs:ignore ?></h2>
				</div>
				<div class="ev-intro"><p>Every product has details worth capturing. WiseUp Studio creates professional product photography with careful attention to lighting, styling, composition and presentation. From e-commerce listings to lifestyle campaigns, the studio develops product visuals that highlight design, texture and functionality.</p></div>
			</div>
			<div class="vp-ch">
				<div class="vp-ch__md vp-ch__md--prod vp-podium"><span class="vp-360" aria-hidden="true"><svg viewBox="0 0 120 120"><defs><path id="vp360p" d="M60 60m-46 0a46 46 0 1 1 92 0a46 46 0 1 1-92 0"/></defs><text><textPath href="#vp360p" textLength="285">360 PRODUCT PHOTOGRAPHY · 360 PRODUCT PHOTOGRAPHY ·</textPath></text></svg><b>360°</b></span><?php echo $wu_pt( 'rattan' ) . $wu_pt( 'gloveda' ) . $wu_pt( 'elanza' ); // phpcs:ignore ?></div>
				<div class="vp-ch__tx">
					<div class="vp-ch__hd"><span class="vp-n" aria-hidden="true">360°</span><h3 class="vp-h3">Product Photoshoots</h3></div>
					<div class="vp-ch__bd">
						<p>The product photography services cover a range of commercial requirements, helping brands present their products consistently across online stores, advertising campaigns and promotional materials. As a creative product photography agency, the studio works with different product categories and visual styles.<span class="vp-p2">Specialised product photography includes:</span></p>
						<?php echo $wu_list( array( 'E-commerce Product Photography: Clean, detailed images designed for online stores, catalogues and product listings.', 'Lifestyle Product Photography: Products captured in carefully styled settings that communicate their use and appeal.', 'Creative Product Photography: Concept-led visuals that give products a distinctive presentation.', '360 Product Photography: Rotational product imagery that allows viewers to examine products from multiple angles.', 'Commercial Product Photoshoots: Professional shoots for advertising, brand campaigns and promotional materials.' ), true ); // phpcs:ignore ?>
						<p class="vp-after">Businesses looking for product photography in Calicut can work with WiseUp Studio on tailored shoots, from individual product images to complete campaign collections. Each product photoshoot in Calicut is planned around the product category, brand identity and intended application.</p>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- 5. Capturing people, places and moments -->
	<section class="sec ev-sec vp-s vp-bg vp-s--people" id="vp-people" aria-labelledby="vp-people-h" style="--vp-bg:url('<?php echo esc_url( WISEUP_URL . 'assets/studio/event-coverage.webp' ); ?>')">
		<div class="wrap">
			<div class="ev-head">
				<div class="sh">
					<?php echo $wu_eyebrow( 'Corporate & events' ); // phpcs:ignore ?>
					<h2 class="sh__h" id="vp-people-h"><?php echo $wu_h( 'Capturing People,', 'Places and Moments' ); // phpcs:ignore ?></h2>
				</div>
				<div class="ev-intro"><p>Behind every business are people, workplaces and experiences that shape its identity. WiseUp Studio creates professional corporate photography and event visuals that capture these elements, helping organisations present their teams, professional environments and important occasions through authentic imagery.</p></div>
			</div>
			<div class="vp-duo">
				<div class="vp-duo__col">
					<div class="vp-duo__md"><?php echo $wu_pt( 'team' ) . $wu_pt( 'award' ); // phpcs:ignore ?></div>
					<div class="vp-ch__hd"><span class="vp-n" aria-hidden="true">01</span><h3 class="vp-h3">Corporate Photography</h3></div>
					<p>Professional photographs give businesses a consistent visual identity across websites, company profiles, presentations and marketing materials. WiseUp Studio creates corporate photos that highlight the people, workspaces and professional culture behind a brand.<span class="vp-p2">Corporate photography coverage includes:</span></p>
					<?php echo $wu_list( array( 'Corporate portraits', 'Executive portraits', 'Professional headshots', 'Team photography', 'Office and workplace photography', 'Corporate event photography' ) ); // phpcs:ignore ?>
					<p>From individual executive portraits to complete workplace shoots, each session is planned to reflect the organisation's professional image and communication needs.</p>
				</div>
				<div class="vp-duo__col">
					<div class="vp-duo__md"><?php echo $wu_pt( 'trophy' ) . $wu_pt( 'creator' ); // phpcs:ignore ?></div>
					<div class="vp-ch__hd"><span class="vp-n" aria-hidden="true">02</span><h3 class="vp-h3">Event Photography</h3></div>
					<p>Important business occasions deserve to be captured with attention to detail. WiseUp Studio provides event photography coverage for corporate gatherings, conferences, launches and brand activations, documenting the people, activities and moments that make each occasion memorable.<span class="vp-p2">Event photography coverage includes:</span></p>
					<?php echo $wu_list( array( 'Corporate events', 'Conferences', 'Product launches', 'Brand activations', 'Business gatherings' ) ); // phpcs:ignore ?>
					<p>The studio also handles corporate event photography, capturing key moments, audience interactions, event highlights and brand experiences for future promotions and communication.</p>
				</div>
			</div>
		</div>
	</section>

	<!-- 6. Through our lens (portfolio with filters) -->
	<section class="sec ev-sec vp-s vp-bg vp-s--reel" id="vp-work" aria-labelledby="vp-work-h" style="--vp-bg:url('<?php echo esc_url( WISEUP_URL . 'assets/studio/corporate.webp' ); ?>')">
		<div class="wrap">
			<div class="ev-head">
				<div class="sh">
					<?php echo $wu_eyebrow( 'Portfolio' ); // phpcs:ignore ?>
					<h2 class="sh__h" id="vp-work-h"><?php echo $wu_h( 'Through', 'Our Lens' ); // phpcs:ignore ?></h2>
				</div>
				<div class="ev-intro"><p>Every project brings a different idea, product or brand story into focus. The WiseUp Studio portfolio brings together selected video productions, commercial shoots and photography projects, showcasing the creative direction and production work behind each visual.</p></div>
			</div>
			<div class="vp-filter" role="group" aria-label="Portfolio filters">
				<?php foreach ( $wu_cats as $wu_ci => $wu_c ) : ?><button type="button" data-vp-f="<?php echo 0 === $wu_ci ? '*' : esc_attr( $wu_c ); ?>" aria-pressed="<?php echo 0 === $wu_ci ? 'true' : 'false'; ?>"><?php echo esc_html( $wu_c ); ?></button><?php endforeach; ?>
			</div>
			<ul class="vp-grid" data-vp-grid>
				<?php foreach ( $wu_work as $w ) : ?><li data-cat="<?php echo esc_attr( $w[0] ); ?>"><?php echo $w[1]; // phpcs:ignore ?></li><?php endforeach; ?>
			</ul>
			<p class="vp-more"><?php echo $wu_btn( 'See the Full Portfolio', 'night', 'href="' . esc_url( home_url( '/studio/portfolio/' ) ) . '"' ); // phpcs:ignore ?></p>
		</div>
	</section>

	<?php wiseup_other_services( 'wiseup-video-production' ); ?>

	<!-- 7. The next frame could be yours -->
	<section class="sec ev-sec vp-s vp-s--slate" id="enquire" aria-labelledby="vp-end-h">
		<div class="wrap">
			<div class="ev-final vp-slate"><div class="vp-slate__bar" aria-hidden="true"></div>
				<div class="ev-final__copy">
					<?php echo $wu_eyebrow( 'Get started' ); // phpcs:ignore ?>
					<h2 class="sh__h" id="vp-end-h"><?php echo $wu_h( 'The Next Frame', 'Could Be Yours' ); // phpcs:ignore ?></h2>
					<p class="ev-final__p">Have a brand story to tell or a product to put in the spotlight? Connect with WiseUp Studio for creative video production and photography that brings ideas to life.</p>
					<div class="vp-final__btn"><?php echo $wu_btn( 'Start a Project', 'teal', $wu_lead ); // phpcs:ignore ?></div>
				</div>
				<div class="ev-contact">
					<a class="ev-ct ev-ct--wa" href="<?php echo esc_url( $wu_wa ); ?>" target="_blank" rel="noopener">
						<span class="ev-ct__i"><?php echo $wu_wa_svg; // phpcs:ignore ?></span>
						<span class="ev-ct__t"><small>WhatsApp</small>+91 62824 34503</span>
						<span class="ev-ct__go" aria-hidden="true"><?php echo $wu_ne; // phpcs:ignore ?></span>
					</a>
					<a class="ev-ct" href="tel:+916282434503">
						<span class="ev-ct__i"><?php echo $wu_call_svg; // phpcs:ignore ?></span>
						<span class="ev-ct__t"><small>Call</small>+91 62824 34503</span>
						<span class="ev-ct__go" aria-hidden="true"><?php echo $wu_ne; // phpcs:ignore ?></span>
					</a>
					<a class="ev-ct vp-ct-wide" href="<?php echo esc_url( $wu_map ); ?>" target="_blank" rel="noopener">
						<span class="ev-ct__i"><?php echo $wu_pin_svg; // phpcs:ignore ?></span>
						<span class="ev-ct__t"><small>Visit WiseUp</small><?php echo esc_html( $wu_addr ); ?></span>
						<span class="ev-ct__go" aria-hidden="true"><?php echo $wu_ne; // phpcs:ignore ?></span>
					</a>
				</div>
			</div>
		</div>
	</section>
</main>

<dialog class="vp-lb" data-vp-lb aria-label="Media viewer">
	<button type="button" class="vp-lb__x" data-vp-close aria-label="Close"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18"/></svg></button>
	<div class="vp-lb__in"></div>
</dialog>
</div>
<script>
(function () {
	var rm = matchMedia('(prefers-reduced-motion: reduce)').matches;
	/* hover preview: on a mouse, hovering a film tile plays that film silently inside the tile; leaving pauses it */
	(function () {
		if (rm || !matchMedia('(hover: hover) and (pointer: fine)').matches) return;
		[].slice.call(document.querySelectorAll('.vp-t[data-vp-v]')).forEach(function (t) {
			var v = null, timer = 0;
			t.addEventListener('pointerenter', function () {
				clearTimeout(timer);
				timer = setTimeout(function () {
					if (!v) {
						v = document.createElement('video');
						v.className = 'vp-t__hv'; v.muted = true; v.loop = true; v.playsInline = true; v.preload = 'auto';
						v.setAttribute('aria-hidden', 'true'); v.src = t.getAttribute('data-vp-v');
						v.addEventListener('playing', function () { t.classList.add('is-hv'); });
						t.insertBefore(v, t.firstChild.nextSibling);
					}
					var p = v.play(); if (p && p.catch) p.catch(function () {});
				}, 120);
			});
			t.addEventListener('pointerleave', function () {
				clearTimeout(timer);
				t.classList.remove('is-hv');
				if (v) v.pause();
			});
		});
	})();
	/* parallax on the full-bleed section photos: the photo layer moves at about a third of the scroll speed */
	(function () {
		if (rm) return;
		var bgs = [].slice.call(document.querySelectorAll('section.vp-bg')), on = [], ticking = false;
		if (!bgs.length) return;
		function run() {
			ticking = false;
			var vh = innerHeight;
			on.forEach(function (el) {
				var r = el.getBoundingClientRect();
				var p = (r.top + r.height / 2 - vh / 2) / (vh + r.height); /* -0.5 .. 0.5 while on screen */
				var y = p * -0.16 * (vh + r.height), m = r.height * 0.16; y = Math.max(-m, Math.min(m, y)); el.style.setProperty('--vp-py', y.toFixed(1) + 'px');
			});
		}
		function kick() { if (!ticking) { ticking = true; requestAnimationFrame(run); } }
		var io = new IntersectionObserver(function (es) {
			es.forEach(function (e) { var i = on.indexOf(e.target); if (e.isIntersecting && i < 0) on.push(e.target); if (!e.isIntersecting && i > -1) on.splice(i, 1); });
			kick();
		}, { rootMargin: '20% 0px' });
		bgs.forEach(function (el) { el.classList.add('is-px'); io.observe(el); });
		addEventListener('scroll', kick, { passive: true });
		addEventListener('resize', kick);
	})();
	// hero showreel: muted loop behind the copy, loaded after the page, paused off screen
	var reel = document.querySelector('[data-vp-reel]');
	if (reel && !rm && !(navigator.connection && navigator.connection.saveData)) {
		addEventListener('load', function () {
			reel.src = reel.getAttribute('data-vp-reel');
			reel.addEventListener('playing', function () { reel.classList.add('is-on'); }, { once: true });
			new IntersectionObserver(function (en) { if (en[0].isIntersecting) { var p = reel.play(); if (p && p.catch) p.catch(function () {}); } else reel.pause(); }).observe(reel);
		});
	}
	// chapter figures fill in as they scroll into view
	if ('IntersectionObserver' in window) { var hio = new IntersectionObserver(function (es) { es.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('is-in'); hio.unobserve(e.target); } }); }, { rootMargin: '0px 0px -20% 0px' }); document.querySelectorAll('.wu-vp .vp-ch__hd').forEach(function (h) { hio.observe(h); }); } else document.querySelectorAll('.wu-vp .vp-ch__hd').forEach(function (h) { h.classList.add('is-in'); });
	// one viewer for films and photographs
	var lb = document.querySelector('[data-vp-lb]'), box = lb.querySelector('.vp-lb__in'), last;
	function close() { box.innerHTML = ''; if (lb.open) lb.close(); document.documentElement.classList.remove('vp-lb-open'); if (last) last.focus(); }
	// film tiles play inline, inside the tile itself; one at a time
	var playing = null;
	function stopInline(focus) {
		if (!playing) return;
		var box2 = playing.box, tile = playing.tile, v = box2.querySelector('video');
		if (v) { v.pause(); v.removeAttribute('src'); v.load(); }
		box2.parentNode.replaceChild(tile, box2);
		playing = null;
		if (focus) tile.focus();
	}
	function playInline(t) {
		stopInline(false);
		var hv = t.querySelector('.vp-t__hv'); if (hv) hv.pause();
		t.classList.remove('is-hv');
		var d = document.createElement('div');
		d.className = t.className + ' vp-t--playing';
		d.innerHTML = '<video controls autoplay playsinline src="' + t.getAttribute('data-vp-v') + '" poster="' + t.getAttribute('data-vp-p') + '"></video><button type="button" class="vp-inline__x" aria-label="Close video"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18"/></svg></button>';
		t.parentNode.replaceChild(d, t);
		playing = { box: d, tile: t };
		d.querySelector('.vp-inline__x').addEventListener('click', function (ev) { ev.stopPropagation(); stopInline(true); });
		var v = d.querySelector('video'), p = v.play(); if (p && p.catch) p.catch(function () {});
		v.focus();
	}
	document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && playing && !lb.open) stopInline(true); });
	document.addEventListener('click', function (e) {
		var t = e.target.closest('[data-vp-v],[data-vp-i]');
		if (!t) return;
		e.preventDefault(); last = t;
		if (t.hasAttribute('data-vp-v') && t.classList.contains('vp-t')) { playInline(t); return; }
		stopInline(false);
		if (t.hasAttribute('data-vp-v')) box.innerHTML = '<video controls autoplay playsinline src="' + t.getAttribute('data-vp-v') + '" poster="' + t.getAttribute('data-vp-p') + '"></video>';
		else { var im = t.querySelector('img'); box.innerHTML = '<img src="' + t.getAttribute('data-vp-i') + '" alt="' + (im ? im.alt.replace(/"/g, '&quot;') : '') + '">'; }
		document.documentElement.classList.add('vp-lb-open');
		lb.showModal();
	});
	lb.addEventListener('click', function (e) { if (e.target === lb || e.target.closest('[data-vp-close]')) close(); });
	lb.addEventListener('cancel', function (e) { e.preventDefault(); close(); });
	// commercials tabs
	document.querySelectorAll('[data-vp-tabs]').forEach(function (w) {
		var tabs = [].slice.call(w.querySelectorAll('[role=tab]'));
		function show(i, f) {
			stopInline(false);
			tabs.forEach(function (t, k) { var on = k === i; t.setAttribute('aria-selected', on); t.tabIndex = on ? 0 : -1; document.getElementById(t.getAttribute('aria-controls')).hidden = !on; });
			if (f) tabs[i].focus();
		}
		tabs.forEach(function (t, i) {
			t.addEventListener('click', function () { show(i); });
			t.addEventListener('keydown', function (e) {
				var k = { ArrowRight: 1, ArrowLeft: -1 }[e.key];
				if (k) { e.preventDefault(); show((i + k + tabs.length) % tabs.length, true); }
				if (e.key === 'Home') { e.preventDefault(); show(0, true); }
				if (e.key === 'End') { e.preventDefault(); show(tabs.length - 1, true); }
			});
		});
	});
	// portfolio filters
	var grid = document.querySelector('[data-vp-grid]');
	document.querySelectorAll('[data-vp-f]').forEach(function (b, _, all) {
		b.addEventListener('click', function () {
			var f = b.getAttribute('data-vp-f');
			[].forEach.call(all, function (x) { x.setAttribute('aria-pressed', x === b); });
			grid.classList.toggle('is-filtered', f !== '*');
			[].forEach.call(grid.children, function (li) { li.hidden = f !== '*' && li.getAttribute('data-cat') !== f; });
		});
	});
})();
</script>
<?php
$wu_lead_source = $wu_src;
include WISEUP_DIR . 'landing/lead-popup.php';
foreach ( array( 'vendor/gsap.min.js', 'vendor/ScrollTrigger.min.js', 'vendor/SplitText.min.js', 'vendor/lenis.min.js', 'event-branding.js' ) as $wu_js ) {
	echo '<script src="' . esc_url( WISEUP_URL . 'assets/js/' . $wu_js . '?ver=' . filemtime( WISEUP_DIR . 'assets/js/' . $wu_js ) ) . '"></script>' . "\n";
}
wiseup_landing_close( $wu_src );
