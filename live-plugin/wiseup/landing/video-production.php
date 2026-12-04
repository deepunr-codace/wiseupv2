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
	'ai1'       => array( 'video-thumbs/85aa5946cb849c47bfc8070f0251ecb2.jpg', 'video-web/68d05c87f9cfafd0423a6be7d14a32c0.mp4', 'AI video', 'AI video', 'w' ),
	'ai3'       => array( 'video-thumbs/733890920b53c674e5e20718153d62bf.jpg', 'video-web/872b26fe7ebc68084a454c4a167cf865.mp4', 'AI video', 'AI video', 'w' ),
	'ai4'       => array( 'video-thumbs/ea6ff84a1b8a5e0bb53a178db218177a.jpg', 'video-web/e59d5867c755e6a76eba4260497b7b6b.mp4', 'AI video', 'AI video', 'w' ),
	'ai5'       => array( 'video-thumbs/b31a0825b41a4edea795f007b03f7057.jpg', 'video-web/5ebbfa617a75977b2442da1030487bd6.mp4', 'AI video', 'AI video', 'w' ),
	'concept1'  => array( 'video-thumbs/00b93e7e5656872d7607140085ee9f4b.jpg', 'video-web/331cd9d5262300e0c4c9ef885ecc8952.mp4', 'Concept video', 'Concept video', 'w' ),
	'ai'        => array( 'video-thumbs/132c9f3bd3fcce923465a37019efebce.jpg', 'video-web/81b249d83ab5dc424f119ee08cf48c0f.mp4', 'AI video', 'AI video', 'w' ),
	'concept2'  => array( 'video-thumbs/0e09d8bb403696ce0b6b9cd05a761a81.jpg', 'video-web/eb2354b95c41a29202271d3f74a15636.mp4', 'Concept video', 'Concept video', 'w' ),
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
	'elv_a'     => array( WISEUP_URL . 'assets/landing/img/vp-elevexa-a.webp', 'Elevexa 2025, CodeAce', 'Corporate photography', 't' ),
	'elv_b'     => array( WISEUP_URL . 'assets/landing/img/vp-elevexa-b.webp', 'Elevexa 2025, CodeAce', 'Corporate photography', 't' ),
	'elv_c'     => array( WISEUP_URL . 'assets/landing/img/vp-elevexa-c.webp', 'Elevexa 2025, CodeAce', 'Event photography', 't' ),
	'bootland'  => array( WISEUP_URL . 'assets/landing/img/ev-hb-bootland-1400.webp', 'Bootland Footwear & Lifestyle Retail Expo', 'Event photography', 'w' ),
	'st_product' => array( WISEUP_URL . 'assets/studio/product-shoots.webp', 'Product Shoots & Films', 'WiseUp Studio', 'w' ),
	'st_reels' => array( WISEUP_URL . 'assets/studio/reels.webp', 'Reels & Short-Form', 'WiseUp Studio', 'w' ),
	'st_tvc' => array( WISEUP_URL . 'assets/studio/tvc.webp', 'TVCs & Ad Films', 'WiseUp Studio', 'w' ),
	'st_corp' => array( WISEUP_URL . 'assets/studio/corporate.webp', 'Corporate Videos', 'WiseUp Studio', 'w' ),
	'st_pod' => array( WISEUP_URL . 'assets/studio/podcasts.webp', 'Podcasts & Interviews', 'WiseUp Studio', 'w' ),
	'st_event' => array( WISEUP_URL . 'assets/studio/event-coverage.webp', 'Event & Live Coverage', 'WiseUp Studio', 'w' ),
	'st_brand' => array( WISEUP_URL . 'assets/studio/brand-documentaries.webp', 'Brand Documentaries', 'WiseUp Studio', 'w' ),
	'st_expl' => array( WISEUP_URL . 'assets/studio/explainer-training.webp', 'Explainer & Training Videos', 'WiseUp Studio', 'w' ),
	'st_ugc' => array( WISEUP_URL . 'assets/studio/ugc-unboxing.webp', 'UGC & Unboxing Content', 'WiseUp Studio', 'w' ),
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
		if ( $desc && false !== strpos( $i, ': ' ) ) { $p = explode( ': ', $i, 2 ); $o .= '<li><strong>' . esc_html( $p[0] ) . ':</strong><span>' . esc_html( $p[1] ) . '</span></li>'; }
		else $o .= '<li>' . esc_html( $i ) . '</li>';
	}
	return $o . '</ul>';
};

// Index list (2026-12-04): each service in the list drives the picture beside it. $keys: 'v:film key' or 'p:photo key'.
$wu_idx = function ( $items, $keys ) use ( $wu_m, $wu_ph, $wu_up ) {
	$o = '<ul class="vp-pts vp-pts--d vp-idx" role="list" data-vp-idx>';
	$stage = '';
	foreach ( $items as $n => $i ) {
		list( $kind, $k ) = explode( ':', $keys[ $n ] );
		if ( 'v' === $kind ) { $v = $wu_m[ $k ]; $po = isset( $v[5] ) ? $v[5] : $wu_up . $v[0]; $vd = $wu_up . $v[1]; $nm = $v[2]; }
		else { $po = $wu_ph[ $k ][0]; $vd = ''; $nm = $wu_ph[ $k ][1]; }
		if ( 0 === $n ) {
			$stage = $vd
				? '<div class="vp-idx__stage" aria-hidden="true"><video class="vp-idx__m" muted loop playsinline preload="none" poster="' . esc_url( $po ) . '" data-src="' . esc_url( $vd ) . '"></video></div>'
				: '<div class="vp-idx__stage vp-idx__stage--ph" aria-hidden="true"><img class="vp-idx__m" src="' . esc_url( $po ) . '" alt="" loading="lazy" decoding="async"></div>';
		}
		$p  = explode( ': ', $i, 2 );
		$o .= '<li tabindex="0"' . ( 0 === $n ? ' class="is-on"' : '' ) . ' data-p="' . esc_url( $po ) . '" data-v="' . esc_url( $vd ) . '"><strong>' . esc_html( $p[0] ) . '<i class="vp-c" aria-hidden="true">:</i></strong><span>' . esc_html( $p[1] ) . '</span></li>';
	}
	return $o . '</ul>' . $stage;
};

// "Made to Move Audiences" (doc 3): [ title, text, points, media html ].
$wu_ads = array(
	array( 'TV Commercials', 'Television commercials bring brand messages to a broad audience through compelling storytelling and visual presentation. WiseUp Studio develops advertising films that combine creative concepts, professional production and clear brand communication.', array( 'Television advertisements', 'Brand campaign films', 'Product advertisements' ), $wu_vt( 'sathya2' ) . $wu_vt( 'sathya3' ), 'Production capabilities include:', 'From the initial concept to the final commercial, each production is developed to communicate the intended message through engaging visuals.' ),
	array( 'Theatre Ads', 'The big screen creates an opportunity for brands to make a strong visual impression. WiseUp Studio produces cinema advertising films for theatre audiences, presenting products, services and brand campaigns through high-impact visuals and creative storytelling.', array( 'Cinema advertising films', 'Big-screen brand promotions', 'Product and service advertisements' ), '<button type="button" class="vp-t vp-t--w" data-vp-v="' . esc_url( WISEUP_URL . 'assets/landing/img/mb-screen-kollam.mp4' ) . '" data-vp-p="' . esc_url( WISEUP_URL . 'assets/landing/img/mb-screen-kollam.webp' ) . '" aria-label="Play: Kollam, theatre teaser"><img src="' . esc_url( WISEUP_URL . 'assets/landing/img/mb-screen-kollam.webp' ) . '" alt="Kollam theatre teaser by WiseUp Studio" loading="lazy" decoding="async">' . $wu_play . '<span class="vp-t__cap"><b>Kollam</b><small>Theatre teaser</small></span></button>', 'Production includes:', '' ),
	array( 'Digital Ads', 'Digital advertising demands visuals that capture attention quickly and communicate effectively across different platforms. As a creative video production agency, WiseUp Studio develops promotional videos and short-form advertisements suited to digital campaigns.', array( 'Social media video advertisements', 'Digital campaign videos', 'Promotional videos', 'Short-form advertising content' ), $wu_vt( 'ai1' ) . $wu_vt( 'ai' ) . $wu_vt( 'ai3' ), 'Digital video production includes:', 'Each video is planned around the campaign concept, platform requirements and intended audience.' ),
	array( 'Advertising Photoshoots', 'Advertising photography transforms campaign concepts into visuals that communicate brand messages. WiseUp Studio develops creative photoshoots for product promotions, brand campaigns and commercial advertising, producing images suited to digital platforms and traditional marketing materials.', array(  ), $wu_pt( 'st_brand' ) . $wu_pt( 'st_event' ), '', 'The process combines creative direction, styling, composition and professional execution to create campaign-ready photographs.' ),
	array( 'Product Shoots', 'Product shoots bring attention to the details that make a product distinctive. WiseUp Studio creates commercial photographs and videos that highlight product features, presentation and design. From styling and lighting to the final visual output, every shoot is planned to suit its intended advertising or promotional purpose.', array( 'Commercial product photography', 'Product videos', 'Product styling and presentation' ), $wu_pt( 'st_product' ) . $wu_pt( 'gloveda' ), 'Capabilities include:', '' ),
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
	array( 'Video Commercials', 'Digital Advertisement', 'v', 'ai1' ),
	array( 'Product Photography', 'Product Photography', 'p', 'gloveda' ),
	array( 'Corporate Photography', 'Corporate Photography', 'p', 'st_corp' ),
	array( 'Video Commercials', 'Digital Advertisement', 'v', 'ai' ),
	array( 'Product Shoots', 'Product Shoot', 'p', 'st_ugc' ),
	array( 'Event Photography', 'Event Photography', 'p', 'partner' ),
	array( 'Corporate Films', 'Corporate Film', 'v', 'codeace' ),
	array( 'Video Commercials', 'Digital Advertisement', 'v', 'ai3' ),
	array( 'Product Photography', 'Product Photography', 'p', 'st_product' ),
	array( 'Corporate Photography', 'Corporate Photography', 'p', 'award' ),
	array( 'Corporate Films', 'Corporate Film', 'v', 'eallisto' ),
	array( 'Video Commercials', 'Digital Advertisement', 'v', 'ai4' ),
	array( 'Video Commercials', 'Commercial Film', 'v', 'sathya3' ),
	array( 'Event Photography', 'Event Photography', 'p', 'trophy' ),
	array( 'Event Photography', 'Event Photography', 'p', 'st_event' ),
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

	<!-- 2. Ideas take shape behind the lens (layout follows the owner's mock-up, 2026-12-04) -->
	<?php
	$wu_ic = function ( $d, $cls = '' ) { return '<svg class="vpx-ic' . ( $cls ? ' ' . $cls : '' ) . '" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="' . esc_attr( $d ) . '"/></svg>'; };
	$wu_cols = function ( $its, $cls = '' ) use ( $wu_ic ) {
		$o = '<ul class="vpx-cols' . ( $cls ? ' ' . $cls : '' ) . '" role="list">';
		foreach ( $its as $it ) $o .= '<li>' . $wu_ic( $it[2] ) . '<strong>' . esc_html( $it[0] ) . '<i class="vp-c" aria-hidden="true">:</i></strong><span>' . esc_html( $it[1] ) . '</span></li>';
		return $o . '</ul>';
	};
	$wu_arrows = function ( $label ) {
		$a = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>';
		return '<div class="vpx-arrows"><button type="button" class="vpx-prev" data-vpx-dir="-1" aria-label="Previous ' . esc_attr( $label ) . '"><span style="display:inline-flex;transform:scaleX(-1)">' . $a . '</span></button><button type="button" class="vpx-next" data-vpx-dir="1" aria-label="Next ' . esc_attr( $label ) . '">' . $a . '</button></div>';
	};
	$wu_vid_items = array(
				array( 'Corporate Video Production', 'Professional videos introducing businesses, their people, services and capabilities.', 'M12 7V3H2v18h20V7H12zM6 19H4v-2h2v2zm0-4H4v-2h2v2zm0-4H4V9h2v2zm0-4H4V5h2v2zm4 12H8v-2h2v2zm0-4H8v-2h2v2zm0-4H8V9h2v2zm0-4H8V5h2v2zm10 12h-8v-2h2v-2h-2v-2h2v-2h-2V9h8v10zm-2-8h-2v2h2v-2zm0 4h-2v2h2v-2z' ),
				array( 'Brand Films and Documentaries', 'Story-driven productions that communicate brand values, identity and experiences.', 'M18 4l2 4h-3l-2-4h-2l2 4h-3l-2-4H8l2 4H7L5 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V4h-4z' ),
				array( 'Promotional Videos', 'Engaging visual content highlighting products, services and business offerings.', 'M18 11v2h4v-2h-4zm-2 6.61c.96.71 2.21 1.65 3.2 2.39.4-.53.8-1.07 1.2-1.6-.99-.74-2.24-1.68-3.2-2.4-.4.54-.8 1.08-1.2 1.61zM20.4 5.6c-.4-.53-.8-1.07-1.2-1.6-.99.74-2.24 1.68-3.2 2.4.4.53.8 1.07 1.2 1.6.96-.72 2.21-1.65 3.2-2.4zM4 9c-1.1 0-2 .9-2 2v2c0 1.1.9 2 2 2h1v4h2v-4h1l5 3V6L8 9H4zm11.5 3c0-1.33-.58-2.53-1.5-3.35v6.69c.92-.81 1.5-2.01 1.5-3.34z' ),
				array( 'Product Videos', 'Detailed product presentations showcasing features, functionality and design.', 'M20 2H4c-1 0-2 .9-2 2v3.01c0 .72.43 1.34 1 1.69V20c0 1.1 1.1 2 2 2h14c.9 0 2-.9 2-2V8.7c.57-.35 1-.97 1-1.69V4c0-1.1-1-2-2-2zm-5 12H9v-2h6v2zm5-7H4V4h16v3z' ),
				array( 'Social Media and Advertising Videos', 'Platform-ready video content created for brand promotions and marketing campaigns.', 'M21 3H3c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h5v2h8v-2h5c1.1 0 1.99-.9 1.99-2L23 5c0-1.1-.9-2-2-2zm0 14H3V5h18v12zm-5-6l-7 4V7z' ) );
	$wu_pho_items = array(
				array( 'Product Photography', 'Detailed product visuals for catalogues, websites and advertising.', 'M18 6h-2c0-2.21-1.79-4-4-4S8 3.79 8 6H6c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V8c0-1.1-.9-2-2-2zm-8 4c0 .55-.45 1-1 1s-1-.45-1-1V8h2v2zm2-6c1.1 0 2 .9 2 2h-4c0-1.1.9-2 2-2zm4 6c0 .55-.45 1-1 1s-1-.45-1-1V8h2v2z' ),
				array( 'Corporate Photography', 'Professional portraits, team photographs and workplace visuals.', 'M12 12.75c1.63 0 3.07.39 4.24.9 1.08.48 1.76 1.56 1.76 2.73V18H6v-1.61c0-1.18.68-2.26 1.76-2.73 1.17-.52 2.61-.91 4.24-.91zM4 13c1.1 0 2-.9 2-2 0-1.1-.9-2-2-2s-2 .9-2 2c0 1.1.9 2 2 2zm1.13 1.1c-.37-.06-.74-.1-1.13-.1-.99 0-1.93.21-2.78.58C.48 14.9 0 15.62 0 16.43V18h4.5v-1.61c0-.83.23-1.61.63-2.29zM20 13c1.1 0 2-.9 2-2 0-1.1-.9-2-2-2s-2 .9-2 2c0 1.1.9 2 2 2zm4 3.43c0-.81-.48-1.53-1.22-1.85-.85-.37-1.79-.58-2.78-.58-.39 0-.76.04-1.13.1.4.68.63 1.46.63 2.29V18H24v-1.57zM12 6c1.66 0 3 1.34 3 3 0 1.66-1.34 3-3 3s-3-1.34-3-3c0-1.66 1.34-3 3-3z' ),
				array( 'Event Photography', 'Coverage of conferences, launches, business gatherings and brand events.', 'M17 12h-5v5h5v-5zM16 1v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2h-1V1h-2zm3 18H5V8h14v11z' ),
				array( 'Creative Photography', 'Concept-driven images that bring brand ideas and visual campaigns to life.', 'M12 3c-4.97 0-9 4.03-9 9s4.03 9 9 9c.83 0 1.5-.67 1.5-1.5 0-.39-.15-.74-.39-1.01-.23-.26-.38-.61-.38-.99 0-.83.67-1.5 1.5-1.5H16c2.76 0 5-2.24 5-5 0-4.42-4.03-8-9-8zm-5.5 9c-.83 0-1.5-.67-1.5-1.5S5.67 9 6.5 9 8 9.67 8 10.5 7.33 12 6.5 12zm3-4C8.67 8 8 7.33 8 6.5S8.67 5 9.5 5s1.5.67 1.5 1.5S10.33 8 9.5 8zm5 0c-.83 0-1.5-.67-1.5-1.5S13.67 5 14.5 5s1.5.67 1.5 1.5S15.33 8 14.5 8zm3 4c-.83 0-1.5-.67-1.5-1.5S16.67 9 17.5 9s1.5.67 1.5 1.5-.67 1.5-1.5 1.5z' ),
				array( 'Advertising Photography', 'Campaign-focused photographs for promotions, marketing materials and brand communication.', 'M22 16V4c0-1.1-.9-2-2-2H8c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2zm-11-4l2.03 2.71L16 11l4 5H8l3-4zM2 6v14c0 1.1.9 2 2 2h14v-2H4V6H2z' ) );
	?>
	<section class="sec ev-sec vp-s vp-s--lens" id="vp-lens" aria-labelledby="vp-lens-h">
		<div class="wrap">
			<div class="ev-head">
				<div class="sh">
					<?php echo $wu_eyebrow( 'WiseUp Studio' ); // phpcs:ignore ?>
					<h2 class="sh__h" id="vp-lens-h"><?php echo $wu_h( 'Ideas Take Shape', 'Behind the Lens' ); // phpcs:ignore ?></h2>
				</div>
				<div class="ev-intro"><p>From the first creative concept to the final frame, WiseUp Studio develops visual content that gives brands a distinctive presence. Combining creative direction, production expertise and technical execution, the studio creates engaging visuals for businesses, products and advertising campaigns.</p></div>
			</div>

			<figure class="vpx-banner"><img src="<?php echo esc_url( WISEUP_URL . 'assets/studio/explainer-training.webp' ); ?>" alt="A film camera on set during a WiseUp Studio shoot" width="1600" height="700" loading="lazy" decoding="async"></figure>

			<div class="vpx-ch">
				<div class="vpx-ch__hd">
					<h3 class="vpx-h3"><?php echo $wu_ic( 'M17 10.5V7c0-.55-.45-1-1-1H4c-.55 0-1 .45-1 1v10c0 .55.45 1 1 1h12c.55 0 1-.45 1-1v-3.5l4 4v-11l-4 4z', 'vpx-ic--lg' ); // phpcs:ignore ?>Video Production</h3>
					<p>From concept development and scripting to shooting, editing and final delivery, WiseUp Studio handles every stage of video creation. The videography services cover brand films, promotional content and commercial productions, with each project shaped around its communication goals.</p>
				</div>
				<h4 class="vpx-lead">As a creative video production studio, the team specialises in:</h4>
				<?php echo $wu_cols( $wu_vid_items ); // phpcs:ignore ?>
				<div class="vpx-row">
					<h4 class="vpx-h4">Portfolio</h4>
					<?php echo $wu_arrows( 'video projects' ); // phpcs:ignore ?>
				</div>
				<ul class="vpx-track vpx-track--v" role="list" data-vpx-track>
					<?php foreach ( array( 'ai4', 'eallisto', 'sathya1', 'codeace', 'ai', 'eallisto2', 'sathya2', 'sathya3', 'sathya4', 'ai5' ) as $wu_k ) : ?><li><?php echo $wu_vt( $wu_k ); // phpcs:ignore ?></li><?php endforeach; ?>
				</ul>
			</div>

			<div class="vpx-ch">
				<div class="vpx-ch__hd">
					<h3 class="vpx-h3"><?php echo $wu_ic( 'M12 15.2a3.2 3.2 0 1 0 0-6.4 3.2 3.2 0 0 0 0 6.4zM9 2L7.17 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2h-3.17L15 2H9zm3 15c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5z', 'vpx-ic--lg' ); // phpcs:ignore ?>Photography</h3>
					<p>Strong visuals help brands communicate their identity, showcase products and create memorable impressions. WiseUp Studio delivers photography services for commercial, corporate and promotional requirements, combining creative concepts with thoughtful composition to produce purposeful visual content.</p>
				</div>
				<h4 class="vpx-lead">The studio develops tailored photography solutions for different industries and brand requirements, including:</h4>
				<?php echo $wu_cols( $wu_pho_items ); // phpcs:ignore ?>
				<div class="vpx-row">
					<h4 class="vpx-h4">Photography Gallery</h4>
					<?php echo $wu_arrows( 'photographs' ); // phpcs:ignore ?>
				</div>
				<ul class="vpx-track vpx-track--p" role="list" data-vpx-track>
					<?php foreach ( array( 'st_product', 'st_reels', 'st_tvc', 'st_corp', 'st_pod', 'st_event', 'st_brand', 'st_expl', 'st_ugc' ) as $wu_k ) : ?><li><?php echo $wu_pt( $wu_k ); // phpcs:ignore ?></li><?php endforeach; ?>
				</ul>
				<div class="vpx-end">
					<p>With integrated photography and videography services, brands can maintain a consistent visual direction across different media.</p>
					<?php echo $wu_btn( 'wiseup studio', 'night', 'href="https://wiseup.in/wiseup-studio/"' ); // phpcs:ignore ?>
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
						<p>The product photography services cover a range of commercial requirements, helping brands present their products consistently across online stores, advertising campaigns and promotional materials. As a creative product photography agency, the studio works with different product categories and visual styles.</p>
						<h4 class="vpx-lead">Specialised product photography includes:</h4>
						<?php $wu_pi = array( 'M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zM1 2v2h2l3.6 7.59-1.35 2.45c-.16.28-.25.61-.25.96 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25l.03-.12.9-1.63h7.45c.75 0 1.41-.41 1.75-1.03l3.58-6.49c.08-.14.12-.31.12-.48 0-.55-.45-1-1-1H5.21l-.94-2H1zm16 16c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2z', 'M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z', 'M12 3c-4.97 0-9 4.03-9 9s4.03 9 9 9c.83 0 1.5-.67 1.5-1.5 0-.39-.15-.74-.39-1.01-.23-.26-.38-.61-.38-.99 0-.83.67-1.5 1.5-1.5H16c2.76 0 5-2.24 5-5 0-4.42-4.03-8-9-8zm-5.5 9c-.83 0-1.5-.67-1.5-1.5S5.67 9 6.5 9 8 9.67 8 10.5 7.33 12 6.5 12zm3-4C8.67 8 8 7.33 8 6.5S8.67 5 9.5 5s1.5.67 1.5 1.5S10.33 8 9.5 8zm5 0c-.83 0-1.5-.67-1.5-1.5S13.67 5 14.5 5s1.5.67 1.5 1.5S15.33 8 14.5 8zm3 4c-.83 0-1.5-.67-1.5-1.5S16.67 9 17.5 9s1.5.67 1.5 1.5-.67 1.5-1.5 1.5z', 'M12 7C6.48 7 2 9.24 2 12c0 2.24 2.94 4.13 7 4.77V20l4-4-4-4v2.73c-3.15-.56-5-1.9-5-2.73 0-1.06 3.04-3 8-3s8 1.94 8 3c0 .73-1.46 1.89-4 2.53v2.05c3.53-.77 6-2.53 6-4.58 0-2.76-4.48-5-10-5z', 'M12 15.2a3.2 3.2 0 1 0 0-6.4 3.2 3.2 0 0 0 0 6.4zM9 2L7.17 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2h-3.17L15 2H9zm3 15c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5z' ); $wu_pr = array( 'E-commerce Product Photography: Clean, detailed images designed for online stores, catalogues and product listings.', 'Lifestyle Product Photography: Products captured in carefully styled settings that communicate their use and appeal.', 'Creative Product Photography: Concept-led visuals that give products a distinctive presentation.', '360 Product Photography: Rotational product imagery that allows viewers to examine products from multiple angles.', 'Commercial Product Photoshoots: Professional shoots for advertising, brand campaigns and promotional materials.' ); $wu_prod = array(); foreach ( $wu_pr as $wu_n => $wu_s ) { $wu_q = explode( ': ', $wu_s, 2 ); $wu_prod[] = array( $wu_q[0], $wu_q[1], $wu_pi[ $wu_n ] ); } echo $wu_cols( $wu_prod ); // phpcs:ignore ?>
						<p class="vp-after">Businesses looking for product photography in Calicut can work with WiseUp Studio on tailored shoots, from individual product images to complete campaign collections.<span class="vp-p2">Each product photoshoot in Calicut is planned around the product category, brand identity and intended application.</span></p>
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
			<div class="vpe" data-vpe>
				<div class="vpe__stage">
					<div class="vpe__set is-on" data-set="0"><?php echo $wu_pt( 'partner' ) . $wu_pt( 'award' ); // phpcs:ignore ?></div>
					<div class="vpe__set" data-set="1"><?php echo $wu_pt( 'trophy' ) . $wu_pt( 'creator' ); // phpcs:ignore ?></div>
				</div>
				<div class="vpe__col">
				<article class="vpe__blk" data-set="0">
					<div class="vpe__mob"><?php echo $wu_pt( 'partner' ) . $wu_pt( 'award' ); // phpcs:ignore ?></div>
					<h3 class="vpx-h3 vpe__h">Corporate Photography</h3>
					<p class="vpe__p">Professional photographs give businesses a consistent visual identity across websites, company profiles, presentations and marketing materials. WiseUp Studio creates corporate photos that highlight the people, workspaces and professional culture behind a brand.</p>
					<h4 class="vpx-lead vpe__lead">Corporate photography coverage includes:</h4>
					<ul class="vpe__items" role="list"><li>Corporate portraits</li><li>Executive portraits</li><li>Professional headshots</li><li>Team photography</li><li>Office and workplace photography</li><li>Corporate event photography</li></ul>
					<p class="vpe__after">From individual executive portraits to complete workplace shoots, each session is planned to reflect the organisation's professional image and communication needs.</p>
				</article>
				<article class="vpe__blk" data-set="1">
					<div class="vpe__mob"><?php echo $wu_pt( 'trophy' ) . $wu_pt( 'creator' ); // phpcs:ignore ?></div>
					<h3 class="vpx-h3 vpe__h">Event Photography</h3>
					<p class="vpe__p">Important business occasions deserve to be captured with attention to detail. WiseUp Studio provides event photography coverage for corporate gatherings, conferences, launches and brand activations, documenting the people, activities and moments that make each occasion memorable.</p>
					<h4 class="vpx-lead vpe__lead">Event photography coverage includes:</h4>
					<ul class="vpe__items" role="list"><li>Corporate events</li><li>Conferences</li><li>Product launches</li><li>Brand activations</li><li>Business gatherings</li></ul>
					<p class="vpe__after">The studio also handles corporate event photography, capturing key moments, audience interactions, event highlights and brand experiences for future promotions and communication.</p>
				</article>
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
	// index lists: the service you point at changes the picture beside it
	(function () {
		var sd = !!(navigator.connection && navigator.connection.saveData);
		document.querySelectorAll('[data-vp-idx]').forEach(function (ul) {
			var stage = ul.nextElementSibling, m = stage && stage.querySelector('.vp-idx__m'), items = [].slice.call(ul.children), vis = false, timer = 0, vid = m && m.tagName === 'VIDEO' ? m : null, loaded = false;
			if (!m) return;
			function play() { if (!vid || rm || sd || !vis) return; if (!loaded) { vid.src = vid.getAttribute('data-src'); loaded = true; } var p = vid.play(); if (p && p.catch) p.catch(function () {}); }
			function on(li) {
				if (li.classList.contains('is-on')) return;
				items.forEach(function (x) { x.classList.toggle('is-on', x === li); });
				stage.classList.add('is-swap');
				clearTimeout(timer);
				timer = setTimeout(function () {
					if (vid) { vid.pause(); vid.poster = li.getAttribute('data-p'); loaded = false; vid.setAttribute('data-src', li.getAttribute('data-v')); vid.removeAttribute('src'); vid.load(); play(); }
					else m.src = li.getAttribute('data-p');
					stage.classList.remove('is-swap');
				}, 180);
			}
			items.forEach(function (li) {
				li.addEventListener('mouseenter', function () { on(li); });
				li.addEventListener('focus', function () { on(li); });
				li.addEventListener('click', function () { on(li); });
			});
			if (vid && 'IntersectionObserver' in window) new IntersectionObserver(function (es) { vis = es[0].isIntersecting; if (vis) play(); else vid.pause(); }, { threshold: .3 }).observe(stage);
		});
	})();
	// Capturing People: the photographs beside the text follow whichever block is in the middle of the screen
	document.querySelectorAll('[data-vpe]').forEach(function (w) {
		var sets = [].slice.call(w.querySelectorAll('.vpe__set')), blks = [].slice.call(w.querySelectorAll('.vpe__blk'));
		function pick(i) { sets.forEach(function (s, k) { s.classList.toggle('is-on', k === i); }); }
		if (!('IntersectionObserver' in window)) return;
		var io = new IntersectionObserver(function (es) { es.forEach(function (e) { if (e.isIntersecting) pick(blks.indexOf(e.target)); }); }, { rootMargin: '-42% 0px -42% 0px' });
		blks.forEach(function (b) { io.observe(b); });
	});
	// banner parallax: the photo moves inside its frame at about a quarter of the scroll speed
	(function () {
		var bn = document.querySelector('.vpx-banner'), im = bn && bn.querySelector('img'), on = false, tk = false;
		if (!im || rm) return;
		function run() { tk = false; var r = bn.getBoundingClientRect(), p = (r.top + r.height / 2 - innerHeight / 2) / (innerHeight + r.height); im.style.setProperty('--vpx-py', (-p * 0.28 * r.height).toFixed(1) + 'px'); }
		function kick() { if (on && !tk) { tk = true; requestAnimationFrame(run); } }
		if ('IntersectionObserver' in window) new IntersectionObserver(function (es) { on = es[0].isIntersecting; if (on) kick(); }, { rootMargin: '15% 0px' }).observe(bn);
		addEventListener('scroll', kick, { passive: true }); addEventListener('resize', kick);
	})();
	// carousels in "Ideas Take Shape": arrows scroll the row by about one item
	document.querySelectorAll('[data-vpx-track]').forEach(function (tr) {
		var ch = tr.closest('.vpx-ch'), prev = ch.querySelector('.vpx-prev'), next = ch.querySelector('.vpx-next');
		function step() { var li = tr.children[0]; return li ? li.getBoundingClientRect().width + 16 : tr.clientWidth * .8; }
		function upd() { prev.disabled = tr.scrollLeft < 4; next.disabled = tr.scrollLeft + tr.clientWidth > tr.scrollWidth - 4; }
		prev.addEventListener('click', function () { tr.scrollBy({ left: -step(), behavior: rm ? 'auto' : 'smooth' }); });
		next.addEventListener('click', function () { tr.scrollBy({ left: step(), behavior: rm ? 'auto' : 'smooth' }); });
		tr.addEventListener('scroll', upd, { passive: true }); addEventListener('resize', upd); upd();
	});
	// seam: one moment as a film and as a photograph
	(function () {
		var sd = !!(navigator.connection && navigator.connection.saveData);
		document.querySelectorAll('[data-vp-seam]').forEach(function (w) {
			var st = w.querySelector('.vp-seam__stage'), rg = w.querySelector('.vp-seam__range'), vid = w.querySelector('video'), img = w.querySelector('.vp-seam__still img'), bt = [].slice.call(w.querySelectorAll('.vp-seam__scenes button')), vis = false, loaded = false;
			function play() { if (rm || sd || !vis) return; if (!loaded) { vid.src = vid.getAttribute('data-src'); loaded = true; } var p = vid.play(); if (p && p.catch) p.catch(function () {}); }
			function touch() { st.classList.add('is-touched'); }
			rg.addEventListener('input', function () { touch(); st.style.setProperty('--seam', rg.value + '%'); });
			rg.addEventListener('pointerdown', touch);
			bt.forEach(function (b) {
				b.addEventListener('click', function () {
					bt.forEach(function (x) { x.setAttribute('aria-pressed', x === b); });
					vid.pause(); vid.poster = b.getAttribute('data-p'); vid.setAttribute('data-src', b.getAttribute('data-v')); vid.setAttribute('aria-label', b.getAttribute('data-n') + ' by WiseUp Studio');
					img.src = b.getAttribute('data-p'); img.alt = b.getAttribute('data-n').split(',')[0] + ', photograph by WiseUp Studio';
					loaded = false; vid.removeAttribute('src'); vid.load(); play();
				});
			});
			if ('IntersectionObserver' in window) new IntersectionObserver(function (es) { vis = es[0].isIntersecting; if (vis) play(); else vid.pause(); }, { threshold: .25 }).observe(st);
		});
	})();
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
