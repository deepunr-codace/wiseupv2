<?php
/**
 * Blog authors: a profile per WordPress user (photo, role, badge, intro, bio, expertise, details, LinkedIn),
 * edited on Users → Profile ("WiseUp author profile"), shown on the author page (/author/<slug>/,
 * landing/blog-author.php) and as the author card on every post (landing/blog-single.php).
 *
 * Built-in profile: Chethana K (owner's doc "Author page for chethana - wiseup", 2026-12-01). It applies to any
 * user whose username / slug / display name starts with "chethana"; anything filled in on the user's profile
 * screen wins over it, field by field.
 */
defined( 'ABSPATH' ) || exit;

/** Profile fields: key => [ label, type, help ]. Stored as user meta wu_author_<key>. */
function wiseup_author_fields() {
	return array(
		'photo'     => array( __( 'Photo', 'wiseup' ), 'media', __( 'Square-ish portrait. Used on the author page, the author card and as the avatar.', 'wiseup' ) ),
		'role'      => array( __( 'Role', 'wiseup' ), 'text', __( 'e.g. Manager – Creative & Media', 'wiseup' ) ),
		'badge'     => array( __( 'Badge', 'wiseup' ), 'text', __( 'A short second title shown as a pill, e.g. Business Podcast Host', 'wiseup' ) ),
		'intro'     => array( __( 'Short intro', 'wiseup' ), 'textarea', __( 'One paragraph, shown at the top of the author page and on the author card.', 'wiseup' ) ),
		'bio'       => array( __( 'About (long bio)', 'wiseup' ), 'textarea-l', __( 'Paragraphs, separated by an empty line.', 'wiseup' ) ),
		'expertise' => array( __( 'Areas of expertise', 'wiseup' ), 'textarea', __( 'One per line.', 'wiseup' ) ),
		'details'   => array( __( 'Professional details', 'wiseup' ), 'textarea', __( 'One per line as Label: value, e.g. Location: Kozhikode, Kerala, India', 'wiseup' ) ),
		'stats'     => array( __( 'Highlights', 'wiseup' ), 'textarea', __( 'Up to 3, one per line as figure | label, e.g. 7+ | Years in digital marketing', 'wiseup' ) ),
		'palette'   => array( __( 'Colour palette', 'wiseup' ), 'textarea', __( 'For the author page "brand book": up to 6, one per line as #hex | name, e.g. #067794 | Stage teal', 'wiseup' ) ),
		'linkedin'  => array( __( 'LinkedIn URL', 'wiseup' ), 'url', '' ),
	);
}

/** The built-in profiles, by name prefix. */
function wiseup_author_defaults( $user ) {
	$keys = strtolower( $user->user_login . ' ' . $user->user_nicename . ' ' . $user->display_name );
	if ( false === strpos( ' ' . $keys, ' chethana' ) ) return array();
	return array(
		'photo_url'  => WISEUP_URL . 'assets/authors/chethana-900.webp',
		'photo_srcset' => WISEUP_URL . 'assets/authors/chethana-600.webp 600w, ' . WISEUP_URL . 'assets/authors/chethana-900.webp 900w',
		'avatar_url' => WISEUP_URL . 'assets/authors/chethana-sq-320.webp',
		'name'       => 'Chethana K',
		'role'       => 'Manager – Creative & Media',
		'badge'      => 'Business Podcast Host',
		'intro'      => 'Chethana K is the Manager – Creative & Media at CodeAce and WiseUp, bringing over seven years of experience in the digital marketing and creative industry. She works across brand strategy, creative communication, content development and digital marketing, contributing to how businesses build their brands and connect with audiences. She is also the host of the WiseUp Podcast, where she has interviewed more than 30 entrepreneurs, business leaders and industry professionals.',
		'bio'        => "Chethana K is a creative and marketing professional with over seven years of experience in the digital marketing and creative industry. As Manager – Creative & Media at CodeAce and WiseUp, she plays an active role in developing creative strategies, managing content initiatives, and shaping brand communication. Her work brings together creative thinking, marketing knowledge and practical execution to help businesses strengthen their brand presence and communicate effectively with their audiences.\n\n"
			. "Her professional experience spans brand building, digital marketing campaigns, content strategy, video production, social media marketing and creative project management. Working with multidisciplinary teams and businesses across different industries has given her a practical understanding of brand positioning, audience engagement and the role of creative communication in business growth. She focuses on connecting creative ideas with marketing objectives to develop communication that is relevant to both brands and their audiences.\n\n"
			. "Beyond her responsibilities in creative and marketing management, Chethana is the host of the WiseUp Podcast, a platform for conversations with entrepreneurs, business leaders and industry professionals. Through more than 30 interviews, she has explored diverse business journeys, entrepreneurial experiences, leadership perspectives, marketing strategies and industry developments. These conversations provide an opportunity to understand the experiences, decisions and ideas that shape businesses across different sectors.\n\n"
			. "Podcast hosting has also strengthened her engagement with the wider business community, bringing different professional perspectives into conversations about entrepreneurship, branding, leadership and industry changes. Her approach focuses on meaningful discussions that bring practical experiences and insights to business owners, aspiring entrepreneurs and marketing professionals.\n\n"
			. "Chethana's professional interests include brand strategy, digital communication, personal branding, content creation and the evolving creative industry. She is particularly interested in how businesses develop a distinct identity, establish an online presence and use content and digital platforms to build meaningful connections with their audiences.\n\n"
			. "Through her contributions to WiseUp, Chethana shares practical insights and perspectives on branding, digital marketing, personal branding, entrepreneurship, content strategy and creative communication. Her articles draw on her professional experience and exposure to different business perspectives, covering ideas and approaches that help businesses understand the changing marketing landscape.\n\n"
			. 'Looking ahead, Chethana continues to focus on the intersection of creativity, communication and marketing. Through her work at CodeAce and WiseUp, along with her podcast conversations and professional contributions, she aims to bring fresh perspectives to brand building and digital communication while contributing to discussions shaping the creative and marketing industry.',
		'expertise'  => "Brand Strategy & Brand Communication\nDigital Marketing & Social Media Strategy\nContent Strategy & Creative Direction\nPersonal Branding & Online Presence\nVideo Marketing & Content Production\nPodcast Hosting & Business Conversations\nCreative Project & Team Management",
		'details'    => "Current Role: Manager – Creative & Media, CodeAce / WiseUp\nPodcast: Host, WiseUp Podcast\nPodcast Experience: Conversations with 30+ entrepreneurs and industry professionals\nIndustry Experience: 7+ Years\nLocation: Kozhikode, Kerala, India",
		'stats'      => "7+ | Years in digital marketing and creative\n30+ | Podcast conversations with business leaders",
		'linkedin'   => 'https://www.linkedin.com/in/chethanak/',
		// sampled from her portrait (backdrop, blazer, shirt, watch) + the WiseUp lime
		'palette'    => "#067794 | Stage teal
#15202b | Night backdrop
#111518 | Blazer black
#abb7b5 | Silk sage
#b49f8d | Rose gold
#beda52 | WiseUp lime",
		'photo_color' => WISEUP_URL . 'assets/authors/chethana-900.webp',
		'photo_full'  => WISEUP_URL . 'assets/authors/chethana-full.webp',
		'photo_cut'   => WISEUP_URL . 'assets/authors/chethana-cut-853.webp', // background removed (rembg), 853x1139, for the author page hero // the original 853x1280, for the author page hero
	);
}

/** The merged profile for a user (array), or an empty array when the user has nothing set. */
function wiseup_author_profile( $user = null ) {
	static $cache = array();
	$user = $user ? ( is_object( $user ) ? $user : get_userdata( (int) $user ) ) : get_userdata( (int) get_the_author_meta( 'ID' ) );
	if ( ! $user ) return array();
	if ( isset( $cache[ $user->ID ] ) ) return $cache[ $user->ID ];
	$p = wiseup_author_defaults( $user );
	foreach ( array_keys( wiseup_author_fields() ) as $k ) {
		$v = trim( (string) get_user_meta( $user->ID, 'wu_author_' . $k, true ) );
		if ( '' === $v ) continue;
		if ( 'photo' === $k ) {
			$big = wp_get_attachment_image_url( (int) $v, 'large' );
			if ( $big ) {
				$p['photo_url']    = $big;
				$p['photo_srcset'] = (string) wp_get_attachment_image_srcset( (int) $v, 'large' );
				$p['avatar_url']   = wp_get_attachment_image_url( (int) $v, 'medium' );
			}
			continue;
		}
		$p[ $k ] = $v;
	}
	if ( $p ) {
		if ( empty( $p['name'] ) || $user->display_name !== $user->user_login ) $p['name'] = $user->display_name;
		if ( empty( $p['intro'] ) && $user->description ) $p['intro'] = $user->description;
		$p['url'] = get_author_posts_url( $user->ID );
	}
	return $cache[ $user->ID ] = $p;
}

/** Lines of a multi-line field. */
function wiseup_author_lines( $s ) {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\R/', (string) $s ) ), 'strlen' ) );
}

/** "Label: value" lines → [ [label, value], ... ]; "figure | label" lines with $sep = '|'. */
function wiseup_author_pairs( $s, $sep = ':' ) {
	$out = array();
	foreach ( wiseup_author_lines( $s ) as $l ) {
		$i = strpos( $l, $sep );
		$out[] = false === $i ? array( '', $l ) : array( trim( substr( $l, 0, $i ) ), trim( substr( $l, $i + 1 ) ) );
	}
	return $out;
}

/** The profile photo as the avatar everywhere (byline, comments, admin). */
add_filter( 'pre_get_avatar_data', function ( $args, $id ) {
	$uid = 0;
	if ( is_numeric( $id ) ) $uid = (int) $id;
	elseif ( $id instanceof WP_User ) $uid = $id->ID;
	elseif ( $id instanceof WP_Post ) $uid = (int) $id->post_author;
	elseif ( is_string( $id ) && is_email( $id ) ) { $u = get_user_by( 'email', $id ); $uid = $u ? $u->ID : 0; }
	if ( ! $uid ) return $args;
	$p = wiseup_author_profile( $uid );
	if ( ! empty( $p['avatar_url'] ) ) { $args['url'] = $p['avatar_url']; $args['found_avatar'] = true; }
	return $args;
}, 10, 2 );

/* ---------- author page routing ---------- */
add_action( 'pre_get_posts', function ( $q ) {
	if ( is_admin() || ! $q->is_main_query() || ! $q->is_author() ) return;
	$q->set( 'post_type', 'post' );
	$q->set( 'posts_per_page', 9 );
} );
add_filter( 'template_include', function ( $t ) {
	return is_author() && apply_filters( 'wiseup_author_page', true ) ? WISEUP_DIR . 'landing/blog-author.php' : $t;
}, 100 );

/** Yoast's Person schema gets the profile's role, bio and LinkedIn. */
add_filter( 'wpseo_schema_person', function ( $data ) {
	$uid = is_author() ? (int) get_queried_object_id() : ( is_singular( 'post' ) ? (int) get_post_field( 'post_author', get_queried_object_id() ) : 0 );
	$p   = $uid ? wiseup_author_profile( $uid ) : array();
	if ( ! $p ) return $data;
	if ( ! empty( $p['role'] ) ) $data['jobTitle'] = $p['role'];
	if ( ! empty( $p['intro'] ) && empty( $data['description'] ) ) $data['description'] = $p['intro'];
	if ( ! empty( $p['linkedin'] ) ) $data['sameAs'] = array_values( array_unique( array_merge( (array) ( $data['sameAs'] ?? array() ), array( $p['linkedin'] ) ) ) );
	if ( ! empty( $p['photo_url'] ) ) $data['image'] = array( '@type' => 'ImageObject', 'url' => $p['photo_url'] );
	$data['worksFor'] = array( '@type' => 'Organization', 'name' => 'WiseUp', 'url' => home_url( '/' ) );
	return $data;
} );

/* ---------- profile fields on Users → Profile ---------- */
function wiseup_author_profile_box( $user ) {
	if ( ! current_user_can( 'edit_user', $user->ID ) ) return;
	wp_enqueue_media();
	$def = wiseup_author_defaults( $user );
	wp_nonce_field( 'wu_author_save', 'wu_author_nonce' );
	echo '<h2>' . esc_html__( 'WiseUp author profile', 'wiseup' ) . '</h2><p class="description">' . esc_html__( 'Shown on your author page and on the author card under your posts. Empty fields use the built-in profile when there is one.', 'wiseup' ) . '</p><table class="form-table" role="presentation">';
	foreach ( wiseup_author_fields() as $k => $f ) {
		$v = get_user_meta( $user->ID, 'wu_author_' . $k, true );
		$ph = isset( $def[ $k ] ) ? $def[ $k ] : '';
		echo '<tr><th><label for="wu_author_' . esc_attr( $k ) . '">' . esc_html( $f[0] ) . '</label></th><td>';
		if ( 'media' === $f[1] ) {
			$src = $v ? wp_get_attachment_image_url( (int) $v, 'thumbnail' ) : ( isset( $def['avatar_url'] ) ? $def['avatar_url'] : '' );
			echo '<div class="wu-au-media"><img src="' . esc_url( $src ) . '" alt="" style="width:96px;height:96px;object-fit:cover;border-radius:50%;' . ( $src ? '' : 'display:none;' ) . '"> '
				. '<input type="hidden" name="wu_author_photo" id="wu_author_photo" value="' . esc_attr( $v ) . '"> '
				. '<button type="button" class="button wu-au-pick">' . esc_html__( 'Choose photo', 'wiseup' ) . '</button> '
				. '<button type="button" class="button-link wu-au-clear">' . esc_html__( 'Remove', 'wiseup' ) . '</button></div>';
		} elseif ( 0 === strpos( $f[1], 'textarea' ) ) {
			echo '<textarea class="large-text" rows="' . ( 'textarea-l' === $f[1] ? 12 : 4 ) . '" name="wu_author_' . esc_attr( $k ) . '" id="wu_author_' . esc_attr( $k ) . '" placeholder="' . esc_attr( wp_trim_words( $ph, 24 ) ) . '">' . esc_textarea( $v ) . '</textarea>';
		} else {
			echo '<input class="regular-text" type="' . ( 'url' === $f[1] ? 'url' : 'text' ) . '" name="wu_author_' . esc_attr( $k ) . '" id="wu_author_' . esc_attr( $k ) . '" value="' . esc_attr( $v ) . '" placeholder="' . esc_attr( $ph ) . '">';
		}
		if ( $f[2] ) echo '<p class="description">' . esc_html( $f[2] ) . '</p>';
		echo '</td></tr>';
	}
	echo '</table>';
	?>
	<script>jQuery(function($){var fr;$(document).on('click','.wu-au-pick',function(e){e.preventDefault();var box=$(this).closest('.wu-au-media');fr=wp.media({title:'Author photo',library:{type:'image'},multiple:false});fr.on('select',function(){var a=fr.state().get('selection').first().toJSON();box.find('input').val(a.id);box.find('img').attr('src',(a.sizes&&a.sizes.thumbnail?a.sizes.thumbnail.url:a.url)).show();});fr.open();});$(document).on('click','.wu-au-clear',function(e){e.preventDefault();var box=$(this).closest('.wu-au-media');box.find('input').val('');box.find('img').hide();});});</script>
	<?php
}
add_action( 'show_user_profile', 'wiseup_author_profile_box' );
add_action( 'edit_user_profile', 'wiseup_author_profile_box' );

function wiseup_author_profile_save( $uid ) {
	if ( ! current_user_can( 'edit_user', $uid ) || empty( $_POST['wu_author_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['wu_author_nonce'] ), 'wu_author_save' ) ) return;
	foreach ( wiseup_author_fields() as $k => $f ) {
		$raw = isset( $_POST[ 'wu_author_' . $k ] ) ? wp_unslash( $_POST[ 'wu_author_' . $k ] ) : '';
		if ( 'media' === $f[1] ) $v = absint( $raw ) ?: '';
		elseif ( 'url' === $f[1] ) $v = esc_url_raw( trim( $raw ) );
		elseif ( 0 === strpos( $f[1], 'textarea' ) ) $v = sanitize_textarea_field( $raw );
		else $v = sanitize_text_field( $raw );
		if ( '' === $v ) delete_user_meta( $uid, 'wu_author_' . $k );
		else update_user_meta( $uid, 'wu_author_' . $k, $v );
	}
}
add_action( 'personal_options_update', 'wiseup_author_profile_save' );
add_action( 'edit_user_profile_update', 'wiseup_author_profile_save' );
