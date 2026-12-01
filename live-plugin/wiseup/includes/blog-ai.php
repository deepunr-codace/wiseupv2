<?php
/**
 * Blog posts: an "AI Overview" box in the post editor (owner, 2026-12-01: "add option to ai overview/summary section
 * in blog detail page, this should be a field when writers writing the blog"). Writers fill a short summary and the
 * key points; the detail page (landing/blog-single.php) shows them above the article and adds the summary to the
 * BlogPosting JSON-LD as "abstract". Empty = nothing is shown.
 * Post meta: _wu_aio_title, _wu_aio_summary, _wu_aio_points (one per line).
 */
defined( 'ABSPATH' ) || exit;

/** The post's overview: [ 'title' => , 'summary' => , 'points' => [] ] or null when empty. */
function wiseup_post_overview( $post_id = 0 ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$sum     = trim( (string) get_post_meta( $post_id, '_wu_aio_summary', true ) );
	$pts     = array_values( array_filter( array_map( 'trim', preg_split( '/\R/', (string) get_post_meta( $post_id, '_wu_aio_points', true ) ) ), 'strlen' ) );
	if ( '' === $sum && ! $pts ) return null;
	$t = trim( (string) get_post_meta( $post_id, '_wu_aio_title', true ) );
	return array( 'title' => $t, 'summary' => $sum, 'points' => array_slice( $pts, 0, 8 ) );
}

add_action( 'add_meta_boxes_post', function () {
	add_meta_box( 'wu-aio', __( 'AI Overview (summary at the top of the post)', 'wiseup' ), 'wiseup_post_overview_box', 'post', 'normal', 'high' );
} );

function wiseup_post_overview_box( $post ) {
	wp_nonce_field( 'wu_aio_save', 'wu_aio_nonce' );
	$t = get_post_meta( $post->ID, '_wu_aio_title', true );
	$s = get_post_meta( $post->ID, '_wu_aio_summary', true );
	$p = get_post_meta( $post->ID, '_wu_aio_points', true );
	?>
	<p class="description" style="margin-top:0"><?php esc_html_e( 'Shown in a highlighted "AI Overview" panel above the article. Leave the summary and key points empty to hide it.', 'wiseup' ); ?></p>
	<p><label for="wu_aio_title"><strong><?php esc_html_e( 'Question / heading (optional)', 'wiseup' ); ?></strong></label><br>
	<input type="text" class="widefat" id="wu_aio_title" name="wu_aio_title" value="<?php echo esc_attr( $t ); ?>" placeholder="<?php esc_attr_e( 'e.g. What is personal branding and why does it matter?', 'wiseup' ); ?>"></p>
	<p><label for="wu_aio_summary"><strong><?php esc_html_e( 'Summary', 'wiseup' ); ?></strong></label><br>
	<textarea class="widefat" rows="4" id="wu_aio_summary" name="wu_aio_summary" placeholder="<?php esc_attr_e( '2-3 sentences answering what the article covers.', 'wiseup' ); ?>"><?php echo esc_textarea( $s ); ?></textarea></p>
	<p><label for="wu_aio_points"><strong><?php esc_html_e( 'Key points', 'wiseup' ); ?></strong></label><br>
	<textarea class="widefat" rows="5" id="wu_aio_points" name="wu_aio_points" placeholder="<?php esc_attr_e( 'One point per line (up to 8).', 'wiseup' ); ?>"><?php echo esc_textarea( $p ); ?></textarea></p>
	<?php
}

add_action( 'save_post_post', function ( $id ) {
	if ( empty( $_POST['wu_aio_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['wu_aio_nonce'] ), 'wu_aio_save' ) ) return;
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $id ) ) return;
	$f = array(
		'_wu_aio_title'   => sanitize_text_field( wp_unslash( $_POST['wu_aio_title'] ?? '' ) ),
		'_wu_aio_summary' => sanitize_textarea_field( wp_unslash( $_POST['wu_aio_summary'] ?? '' ) ),
		'_wu_aio_points'  => sanitize_textarea_field( wp_unslash( $_POST['wu_aio_points'] ?? '' ) ),
	);
	foreach ( $f as $k => $v ) {
		if ( '' === trim( $v ) ) delete_post_meta( $id, $k );
		else update_post_meta( $id, $k, $v );
	}
} );

/* the summary in the post's JSON-LD (our own BlogPosting, and Yoast's Article piece) */
add_filter( 'wpseo_schema_article', function ( $data ) {
	$o = is_singular( 'post' ) ? wiseup_post_overview( get_queried_object_id() ) : null;
	if ( $o && $o['summary'] ) $data['abstract'] = $o['summary'];
	return $data;
} );
