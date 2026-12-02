<?php
/**
 * Author page, /author/<slug>/ (includes/authors.php). Layout after the owner's reference (2026-12-02, KPG author page):
 * a short hero band with the name, then a two-column grid: profile card (photo, role, intro, button), About card and
 * a "Latest articles" list on the left, an "At a glance" card (Professional Details) and Areas of Expertise on the right.
 * Copy: owner's doc "Author page for chethana - wiseup". Styles: assets/css/blog.css (.wu-ak).
 * Earlier versions: scratchpad blog-author.php.before-kpg (simple), .before-simple (creative).
 */
defined( 'ABSPATH' ) || exit;

global $wp_query;
$wu_user  = get_queried_object();
$wu_p     = $wu_user instanceof WP_User ? wiseup_author_profile( $wu_user ) : array();
$wu_name  = $wu_p ? $wu_p['name'] : ( $wu_user instanceof WP_User ? $wu_user->display_name : '' );
$wu_bio   = $wu_p && ! empty( $wu_p['bio'] ) ? array_values( array_filter( array_map( 'trim', preg_split( '/\R\s*\R/', $wu_p['bio'] ) ), 'strlen' ) ) : array();
$wu_exp   = $wu_p && ! empty( $wu_p['expertise'] ) ? wiseup_author_lines( $wu_p['expertise'] ) : array();
$wu_det   = $wu_p && ! empty( $wu_p['details'] ) ? wiseup_author_pairs( $wu_p['details'] ) : array();
$wu_intro = $wu_p && ! empty( $wu_p['intro'] ) ? $wu_p['intro'] : ( $wu_user instanceof WP_User ? $wu_user->description : '' );
$wu_img   = ! empty( $wu_p['photo_full'] ) ? $wu_p['photo_full'] : ( ! empty( $wu_p['photo_url'] ) ? $wu_p['photo_url'] : get_avatar_url( $wu_user->ID, array( 'size' => 600 ) ) );
$paged    = max( 1, (int) get_query_var( 'paged' ) );
$wu_L = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 6l-6 6 6 6"/></svg>';
$wu_R = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 6l6 6-6 6"/></svg>';
$wu_tick = '<span class="ak-tick" aria-hidden="true"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span>';

add_filter( 'document_title_parts', function ( $t ) use ( $wu_name, $wu_p ) {
	$t['title'] = $wu_name . ( ! empty( $wu_p['role'] ) ? ', ' . $wu_p['role'] : '' );
	return $t;
} );
if ( ! defined( 'WPSEO_VERSION' ) && $wu_intro ) {
	add_action( 'wp_head', function () use ( $wu_intro ) { echo '<meta name="description" content="' . esc_attr( wp_trim_words( $wu_intro, 30, '' ) ) . "\">\n"; }, 7 );
}

wiseup_landing_open( 'wu-blog-page wu-author-page' );
?>
<div class="wiseup-home wiseup-in-theme">
<main id="main" class="wu-blog wu-ak">
	<section class="ak-hero">
		<div class="wrap"><h1><?php echo esc_html( $wu_name ); ?></h1></div>
	</section>

	<div class="wrap ak-grid">
		<div class="ak-main">
			<section class="ak-card ak-prof">
				<?php if ( ! empty( $wu_p['linkedin'] ) ) : ?><a class="ak-li" href="<?php echo esc_url( $wu_p['linkedin'] ); ?>" target="_blank" rel="noopener me" aria-label="<?php echo esc_attr( sprintf( __( '%s on LinkedIn', 'wiseup' ), $wu_name ) ); ?>"><svg width="20" height="20" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" fill="#fff"/><path fill="#0a66c2" d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg></a><?php endif; ?>
				<img class="ak-photo" src="<?php echo esc_url( $wu_img ); ?>" width="853" height="1280" alt="<?php echo esc_attr( $wu_name . ( ! empty( $wu_p['role'] ) ? ', ' . $wu_p['role'] . ' at WiseUp' : '' ) ); ?>" fetchpriority="high" decoding="async">
				<div>
					<?php if ( ! empty( $wu_p['role'] ) ) : ?><p class="ak-role"><?php echo esc_html( $wu_p['role'] ); ?></p><?php endif; ?>
					<?php if ( ! empty( $wu_p['badge'] ) ) : ?><p class="ak-badge"><?php echo esc_html( $wu_p['badge'] ); ?></p><?php endif; ?>
					<?php if ( $wu_intro ) : ?><p class="ak-intro"><?php echo esc_html( $wu_intro ); ?></p><?php endif; ?>
					
				</div>
			</section>

			<?php if ( $wu_bio ) : ?>
			<section class="ak-card">
				<h2 class="ak-h"><?php echo esc_html( sprintf( __( 'About %s', 'wiseup' ), $wu_name ) ); ?></h2>
				<div class="ak-text"><?php foreach ( $wu_bio as $b ) echo '<p>' . esc_html( $b ) . '</p>'; ?></div>
			</section>
			<?php endif; ?>

			<section class="ak-card" id="articles">
				<h2 class="ak-h"><?php esc_html_e( 'Latest articles', 'wiseup' ); ?></h2>
				<?php if ( have_posts() ) : ?>
					<ul class="ak-posts">
						<?php while ( have_posts() ) : the_post(); ?>
						<li>
							<a class="ak-post" href="<?php the_permalink(); ?>">
								<span class="ak-post__img"><?php if ( has_post_thumbnail() ) the_post_thumbnail( 'thumbnail', array( 'loading' => 'lazy', 'alt' => '' ) ); ?></span>
								<span><span class="ak-post__t"><?php the_title(); ?></span><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></span>
							</a>
						</li>
						<?php endwhile; ?>
					</ul>
					<?php
					$links = paginate_links( array( 'current' => $paged, 'total' => (int) $wp_query->max_num_pages, 'prev_text' => $wu_L, 'next_text' => $wu_R, 'type' => 'list' ) );
					if ( $links ) echo '<nav class="bl-pager" aria-label="' . esc_attr__( 'Pagination', 'wiseup' ) . '">' . $links . '</nav>'; // phpcs:ignore -- core markup
					?>
				<?php else : ?>
					<p class="bl-empty"><?php esc_html_e( 'No articles here yet. Please check back soon.', 'wiseup' ); ?></p>
				<?php endif; ?>
			</section>
		</div>

		<aside class="ak-side">
			<?php if ( $wu_det ) : ?>
			<section class="ak-card">
				<h2 class="ak-h"><?php esc_html_e( 'At a glance', 'wiseup' ); ?></h2>
				<ul class="ak-glance">
					<?php foreach ( $wu_det as $d ) : ?><li><?php echo $wu_tick; // phpcs:ignore ?><span><b><?php echo esc_html( $d[0] ); ?>:</b> <?php echo esc_html( $d[1] ); ?></span></li><?php endforeach; ?>
				</ul>
			</section>
			<?php endif; ?>
			<?php if ( $wu_exp ) : ?>
			<section class="ak-card">
				<h2 class="ak-h"><?php esc_html_e( 'Areas of Expertise', 'wiseup' ); ?></h2>
				<ul class="ak-glance ak-glance--tight">
					<?php foreach ( $wu_exp as $e ) : ?><li><?php echo $wu_tick; // phpcs:ignore ?><span><?php echo esc_html( $e ); ?></span></li><?php endforeach; ?>
				</ul>
			</section>
			<?php endif; ?>
		</aside>
	</div>
</main>
</div>
<?php
wiseup_landing_close();
