<?php
/**
 * Blog detail page, classic blog layout (owner, 2026-11-05: "need blog like layout not normal page").
 * Homepage design system (black, Inter, lime, eyebrow pill, dark #111113 cards).
 *
 * Main column: category pill, title, author photo + name · date · N min read, featured image, the block editor content.
 * Sidebar (sticky on desktop, below the article on phones): "Recent blogs" (5 newest other posts with thumbnail,
 * title, date) with a "View all" link, and "Categories" with post counts.
 *
 * The content is rendered with WordPress's own block styles (core block library, editor presets, per-block layout CSS)
 * even though wiseup_landing_isolate() removes theme styles; assets/css/blog-single.css restyles the blocks.
 * Earlier versions: scratchpad plugin-archive/blog-single.php.before-*.
 */
defined( 'ABSPATH' ) || exit;

wiseup_landing_isolate();
add_action( 'wp_head', function () {
	echo '<link rel="stylesheet" href="' . esc_url( includes_url( 'css/dist/block-library/style.min.css' ) . '?ver=' . get_bloginfo( 'version' ) ) . "\">\n";
	if ( function_exists( 'wp_get_global_stylesheet' ) ) {
		echo '<style id="wu-block-presets">' . wp_get_global_stylesheet( array( 'variables', 'presets' ) ) . "</style>\n"; // phpcs:ignore -- core-generated CSS
	}
	echo '<link rel="stylesheet" href="' . esc_url( WISEUP_URL . 'assets/css/blog-single.css?ver=' . filemtime( WISEUP_DIR . 'assets/css/blog-single.css' ) ) . "\">\n";
}, 8 );
add_action( 'wp_footer', function () {
	if ( ! function_exists( 'wp_style_engine_get_stylesheet_from_context' ) ) return;
	$css = wp_style_engine_get_stylesheet_from_context( 'block-supports', array( 'optimize' => true ) );
	if ( $css ) echo '<style id="wu-block-supports">' . $css . "</style>\n"; // phpcs:ignore -- core-generated CSS
}, 2 );
wiseup_landing_open( 'wu-landing wu-post-page' );

the_post();
$wu_id     = get_the_ID();
$wu_topic  = wiseup_post_topic();
$wu_mins   = wiseup_read_minutes();
$wu_recent = new WP_Query( array( 'post_type' => 'post', 'post_status' => 'publish', 'post__not_in' => array( $wu_id ), 'posts_per_page' => 5, 'ignore_sticky_posts' => true ) );
$wu_cats   = get_categories( array( 'hide_empty' => true, 'exclude' => array( (int) get_option( 'default_category' ) ) ) );
$wu_ap     = function_exists( 'wiseup_author_profile' ) ? wiseup_author_profile( (int) get_the_author_meta( 'ID' ) ) : array();
$wu_aurl   = $wu_ap ? $wu_ap['url'] : get_author_posts_url( (int) get_the_author_meta( 'ID' ) );
$wu_ov     = function_exists( 'wiseup_post_overview' ) ? wiseup_post_overview( $wu_id ) : null;
$wu_side   = $wu_ov || $wu_recent->have_posts() || $wu_cats;
$wu_arrow  = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13.5 6.5 19 12l-5.5 5.5"/></svg>';
?>
<div class="wiseup-home wiseup-in-theme wu-post">
<main id="main" class="bp-wrap wrap<?php echo $wu_side ? '' : ' bp-wrap--full'; ?>">
	<article class="bp" itemscope itemtype="https://schema.org/BlogPosting">
		<header class="bp-head">
			<a class="eyebrow bp-eyebrow" href="<?php echo esc_url( $wu_topic ? $wu_topic[1] : home_url( '/blog/' ) ); ?>"><span class="eyebrow__dot" aria-hidden="true"></span><?php echo esc_html( $wu_topic ? $wu_topic[0] : __( 'Blog', 'wiseup' ) ); ?></a>
			<h1 class="bp-title" itemprop="headline"><?php the_title(); ?></h1>
			<div class="bp-by">
				<a class="bp-by__ph" href="<?php echo esc_url( $wu_aurl ); ?>" tabindex="-1" aria-hidden="true"><?php echo get_avatar( (int) get_the_author_meta( 'ID' ), 88, '', '', array( 'class' => 'bp-by__img' ) ); ?></a>
				<span class="bp-by__txt">
					<span class="bp-by__name" itemprop="author"><a href="<?php echo esc_url( $wu_aurl ); ?>" rel="author"><?php echo esc_html( $wu_ap ? $wu_ap['name'] : get_the_author() ); ?></a><?php if ( ! empty( $wu_ap['role'] ) ) : ?><span class="bp-by__role"><?php echo esc_html( $wu_ap['role'] ); ?></span><?php endif; ?></span>
					<span class="bp-by__meta"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>" itemprop="datePublished"><?php echo esc_html( get_the_date() ); ?></time> · <?php echo esc_html( sprintf( _n( '%d min read', '%d mins read', $wu_mins, 'wiseup' ), $wu_mins ) ); ?></span>
				</span>
			</div>
		</header>

		<?php if ( has_post_thumbnail() ) : ?>
		<figure class="bp-cover">
			<?php the_post_thumbnail( 'full', array( 'class' => 'bp-cover__img', 'sizes' => '(max-width: 1023px) 94vw, 860px', 'loading' => 'eager', 'fetchpriority' => 'high', 'itemprop' => 'image' ) ); ?>
		</figure>
		<?php endif; ?>


		<div class="bp-content entry-content" itemprop="articleBody"><?php the_content(); ?></div>

		<?php if ( $wu_ap || get_the_author_meta( 'description' ) ) :
			$wu_an    = $wu_ap ? $wu_ap['name'] : get_the_author();
			$wu_intro = $wu_ap && ! empty( $wu_ap['intro'] ) ? $wu_ap['intro'] : get_the_author_meta( 'description' );
		?>
		<?php
			$wu_ast = $wu_ap && ! empty( $wu_ap['stats'] ) ? array_slice( wiseup_author_pairs( $wu_ap['stats'], '|' ), 0, 2 ) : array();
			$wu_apc = (int) count_user_posts( (int) get_the_author_meta( 'ID' ), 'post', true );
		?>
		<aside class="bp-author" aria-label="<?php esc_attr_e( 'About the author', 'wiseup' ); ?>">
			<a class="bp-author__ph" href="<?php echo esc_url( $wu_aurl ); ?>" tabindex="-1" aria-hidden="true"><?php if ( ! empty( $wu_ap['photo_full'] ) ) : ?><img class="bp-author__img" src="<?php echo esc_url( $wu_ap['photo_full'] ); ?>" width="853" height="1280" alt="" loading="lazy" decoding="async"><?php else : echo get_avatar( (int) get_the_author_meta( 'ID' ), 480, '', '', array( 'class' => 'bp-author__img', 'loading' => 'lazy' ) ); endif; ?><?php if ( ! empty( $wu_ap['badge'] ) ) : ?><span class="bp-author__host"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><rect x="9" y="3" width="6" height="11" rx="3"/><path d="M5 11a7 7 0 0 0 14 0M12 18v3"/></svg><?php echo esc_html( $wu_ap['badge'] ); ?></span><?php endif; ?></a>
			<div class="bp-author__body">
				<div class="bp-author__top">
					<div>
						<p class="bp-author__by"><?php esc_html_e( 'Written by', 'wiseup' ); ?></p>
						<p class="bp-author__name"><a href="<?php echo esc_url( $wu_aurl ); ?>" rel="author"><?php echo esc_html( $wu_an ); ?></a></p>
						<?php if ( ! empty( $wu_ap['role'] ) ) : ?><p class="bp-author__role"><?php echo esc_html( $wu_ap['role'] ); ?></p><?php endif; ?>
					</div>
					<?php if ( ! empty( $wu_ap['linkedin'] ) ) : ?><a class="bp-author__in" href="<?php echo esc_url( $wu_ap['linkedin'] ); ?>" target="_blank" rel="noopener me" aria-label="<?php echo esc_attr( sprintf( __( '%s on LinkedIn', 'wiseup' ), $wu_an ) ); ?>"><svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M20.45 20.45h-3.56v-5.57c0-1.33-.02-3.04-1.85-3.04-1.85 0-2.14 1.45-2.14 2.94v5.67H9.35V9h3.41v1.56h.05c.48-.9 1.64-1.85 3.37-1.85 3.6 0 4.27 2.37 4.27 5.46v6.28ZM5.34 7.43a2.06 2.06 0 1 1 0-4.13 2.06 2.06 0 0 1 0 4.13ZM7.12 20.45H3.56V9h3.56v11.45Z"/></svg></a><?php endif; ?>
				</div>
				<?php if ( $wu_intro ) : ?><p class="bp-author__intro"><?php echo esc_html( wp_trim_words( $wu_intro, 28 ) ); ?></p><?php endif; ?>
				<div class="bp-author__foot">
					<a class="b b--teal b--small" href="<?php echo esc_url( $wu_aurl ); ?>"><span class="b__label"><?php esc_html_e( 'View profile', 'wiseup' ); ?></span><span class="b__ico"><svg class="ico" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8.5 7H17v8.5"/></svg><svg class="ico" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8.5 7H17v8.5"/></svg></span></a>
				</div>
			</div>
		</aside>
		<?php endif; ?>
	</article>

	<?php if ( $wu_side ) : ?>
	<aside class="bp-side" aria-label="<?php esc_attr_e( 'Blog sidebar', 'wiseup' ); ?>">
		<?php if ( $wu_ov ) : ?>
		<section class="bp-aio bp-widget" aria-labelledby="bp-aio-k">
			<p class="bp-aio__k" id="bp-aio-k"><?php esc_html_e( 'AI Overview', 'wiseup' ); ?></p>
			<?php if ( $wu_ov['title'] ) : ?><p class="bp-aio__q"><?php echo esc_html( $wu_ov['title'] ); ?></p><?php endif; ?>
			<?php if ( $wu_ov['summary'] ) : ?><p class="bp-aio__s"><?php echo esc_html( $wu_ov['summary'] ); ?></p><?php endif; ?>
			<?php if ( $wu_ov['points'] ) : ?><ol class="bp-aio__pts"><?php foreach ( $wu_ov['points'] as $wu_i => $wu_pt ) echo '<li><span>' . esc_html( sprintf( '%02d', $wu_i + 1 ) ) . '</span>' . esc_html( $wu_pt ) . '</li>'; ?></ol><?php endif; ?>
		</section>
		<?php endif; ?>
		<?php if ( $wu_recent->have_posts() ) : ?>
		<section class="bp-widget" aria-labelledby="bp-recent-h">
			<div class="bp-widget__head">
				<h2 id="bp-recent-h"><?php esc_html_e( 'Recent blogs', 'wiseup' ); ?></h2>
				<a class="bp-widget__all" href="<?php echo esc_url( home_url( '/blog/' ) ); ?>"><?php esc_html_e( 'View all', 'wiseup' ); ?> <?php echo $wu_arrow; // phpcs:ignore -- static SVG ?></a>
			</div>
			<ul class="bp-recent">
				<?php while ( $wu_recent->have_posts() ) : $wu_recent->the_post(); ?>
				<li><a class="bp-recent__a" href="<?php the_permalink(); ?>">
					<span class="bp-recent__img"><?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'thumbnail', array( 'loading' => 'lazy', 'alt' => '' ) ); } else { echo '<span aria-hidden="true">' . esc_html( mb_strtoupper( mb_substr( wp_strip_all_tags( get_the_title() ), 0, 1 ) ) ) . '</span>'; } ?></span>
					<span class="bp-recent__txt"><span class="bp-recent__t"><?php the_title(); ?></span><span class="bp-recent__d"><?php echo esc_html( get_the_date() ); ?></span></span>
				</a></li>
				<?php endwhile; wp_reset_postdata(); ?>
			</ul>
		</section>
		<?php endif; ?>

		<?php if ( $wu_cats ) : ?>
		<section class="bp-widget" aria-labelledby="bp-cats-h">
			<div class="bp-widget__head"><h2 id="bp-cats-h"><?php esc_html_e( 'Categories', 'wiseup' ); ?></h2></div>
			<ul class="bp-cats">
				<?php foreach ( $wu_cats as $c ) : ?>
				<li><a href="<?php echo esc_url( add_query_arg( 'topic', $c->slug, home_url( '/blog/' ) ) ); ?>"<?php echo ( $wu_topic && $wu_topic[0] === $c->name ) ? ' aria-current="true"' : ''; ?>><span><?php echo esc_html( $c->name ); ?></span><span class="bp-cats__n"><?php echo (int) $c->count; ?></span></a></li>
				<?php endforeach; ?>
			</ul>
		</section>
		<?php endif; ?>
	</aside>
	<?php endif; ?>
</main>
</div>
<?php
$wu_lead_source = 'blog';
include WISEUP_DIR . 'landing/lead-popup.php';
wiseup_landing_close( 'blog' );
