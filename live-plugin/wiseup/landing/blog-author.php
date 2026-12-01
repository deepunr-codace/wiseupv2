<?php
/**
 * Author page, /author/<slug>/ (includes/authors.php). Concept "In focus" (2026-12-01, /awwwards pass after the
 * owner asked for an award-level design): Chethana works in Creative & Media and her name means awareness, so the
 * page behaves like a camera pulling focus. The portrait racks into focus on arrival behind her name (set huge,
 * inverted where it crosses the photo), the bio reads one paragraph in focus at a time, the expertise list racks
 * focus to the line under the pointer, and the rest of the page settles sharp. Real copy only (owner's doc).
 * Styles: assets/css/blog.css (.wu-fx). Earlier versions: scratchpad blog-author.php.before-* / .centered.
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
$wu_pod   = ! empty( $wu_p['badge'] ) && false !== stripos( $wu_p['badge'], 'podcast' );
$paged    = max( 1, (int) get_query_var( 'paged' ) );
$wu_count = (int) $wp_query->found_posts;
$wu_podx  = '';
foreach ( $wu_det as $d ) if ( 0 === stripos( $d[0], 'Podcast Experience' ) ) $wu_podx = $d[1];
$wu_svg   = function ( $d, $s = 16 ) { return '<svg class="ico" width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $d . '</svg>'; };
$wu_arr   = $wu_svg( '<path d="M7 17 17 7M8.5 7H17v8.5"/>' );
$wu_btn   = function ( $href, $label, $look, $ext = false, $i = '' ) use ( $wu_arr ) {
	$i = $i ? $i : $wu_arr;
	return '<a class="b b--' . $look . '" href="' . esc_url( $href ) . '"' . ( $ext ? ' target="_blank" rel="noopener me"' : '' ) . '><span class="b__label">' . esc_html( $label ) . '</span><span class="b__ico">' . $i . $i . '</span></a>';
};
$wu_L = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 6l-6 6 6 6"/></svg>';
$wu_R = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 6l6 6-6 6"/></svg>';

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
<main id="main" class="wu-blog wu-fx" data-fx>
	<section class="fx-hero fx-hero--cut" aria-labelledby="fx-name" data-fx-hero>
		<div class="fx-cut">
			<p class="fx-cut__name" aria-hidden="true"><?php $wu_fn = strtok( $wu_name, ' ' ); $wu_ch = preg_split( '//u', $wu_fn, -1, PREG_SPLIT_NO_EMPTY ); $wu_c = ( count( $wu_ch ) - 1 ) / 2; foreach ( $wu_ch as $i => $c ) echo '<span style="--k:' . esc_attr( round( $i - $wu_c, 2 ) ) . '">' . esc_html( $c ) . '</span>'; ?></p>
			<?php if ( ! empty( $wu_p['photo_cut'] ) ) : ?><img class="fx-cut__img" src="<?php echo esc_url( $wu_p['photo_cut'] ); ?>" width="853" height="1139" alt="<?php echo esc_attr( $wu_name . ( ! empty( $wu_p['role'] ) ? ', ' . $wu_p['role'] . ' at WiseUp' : '' ) ); ?>" fetchpriority="high" decoding="async">
			<?php else : ?><img class="fx-cut__img" src="<?php echo esc_url( $wu_img ); ?>" width="853" height="1280" alt="<?php echo esc_attr( $wu_name ); ?>" fetchpriority="high" decoding="async"><?php endif; ?>
			<h1 id="fx-name" class="fx-cut__title">
				<?php $wu_np = preg_split( '/\s+/', trim( $wu_name ) ); $wu_nl = count( $wu_np ) > 1 ? array_pop( $wu_np ) : ''; ?>
				<span class="fx-cut__l"><span class="fx-name__in"><span class="fx-n1"><?php echo esc_html( implode( ' ', $wu_np ) ); ?></span><?php if ( $wu_nl ) : ?> <span class="fx-n2"><?php echo esc_html( $wu_nl ); ?></span><?php endif; ?></span></span>
				<?php if ( ! empty( $wu_p['role'] ) ) : ?><span class="fx-cut__r"><span class="fx-cut__role"><span style="white-space:nowrap"><?php echo esc_html( $wu_p['role'] ); ?></span><?php if ( ! empty( $wu_p['badge'] ) ) : ?><i aria-hidden="true">|</i><?php echo esc_html( $wu_p['badge'] ); ?><?php endif; ?></span></span><?php endif; ?>
			</h1>
		</div>
	</section>
	<?php if ( $wu_intro ) : ?>
	<section class="fx-sec fx-introsec" aria-label="<?php esc_attr_e( 'Introduction', 'wiseup' ); ?>">
		<div class="wrap fx-introsec__in">
			<?php $wu_sent = preg_split( '/(?<=\.)\s+/', trim( $wu_intro ) ); ?>
			<p class="fx-intro fx-intro--big"><?php foreach ( $wu_sent as $i => $se ) echo '<span class="fx-s' . ( 0 === $i ? ' is-first' : '' ) . '">' . esc_html( $se ) . '</span> '; ?></p>
		</div>
	</section>
	<?php endif; ?>

	<?php if ( $wu_bio ) : ?>
	<section class="fx-sec fx-about" aria-labelledby="fx-about-h">
		<div class="wrap fx-about__grid">
			<div class="fx-about__side">
				<h2 id="fx-about-h" class="fx-h"><span><?php esc_html_e( 'About', 'wiseup' ); ?></span> <span><?php echo esc_html( $wu_name ); ?></span></h2>
				<p class="fx-count" aria-hidden="true"><b data-fx-n>01</b> / <?php echo esc_html( sprintf( '%02d', count( $wu_bio ) ) ); ?></p>
			</div>
			<div class="fx-story">
				<?php foreach ( $wu_bio as $i => $b ) echo '<p data-fx-p="' . (int) $i . '"' . ( 0 === $i ? ' class="is-on"' : '' ) . '>' . esc_html( $b ) . '</p>'; ?>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<?php if ( $wu_exp ) : ?>
	<section class="fx-sec fx-exp" aria-labelledby="fx-exp-h">
		<div class="wrap">
			<h2 id="fx-exp-h" class="fx-h"><span><?php esc_html_e( 'Areas of', 'wiseup' ); ?></span> <span><?php esc_html_e( 'Expertise', 'wiseup' ); ?></span></h2>
			<?php
			$wu_ei = function ( $t ) {
				$t = strtolower( $t );
				if ( false !== strpos( $t, 'podcast' ) ) $d = '<rect x="9" y="3" width="6" height="11" rx="3"/><path d="M5 11a7 7 0 0 0 14 0M12 18v3"/>';
				elseif ( false !== strpos( $t, 'video' ) ) $d = '<rect x="3" y="6" width="13" height="12" rx="2"/><path d="m16 10 5-3v10l-5-3"/>';
				elseif ( false !== strpos( $t, 'personal' ) ) $d = '<circle cx="12" cy="8" r="4"/><path d="M4 21c1.5-4 4.5-6 8-6s6.5 2 8 6"/>';
				elseif ( false !== strpos( $t, 'content' ) ) $d = '<path d="M4 20h4L19 9l-4-4L4 16v4Z"/><path d="m13.5 6.5 4 4"/>';
				elseif ( false !== strpos( $t, 'digital' ) ) $d = '<path d="M3 17 9 11l4 4 8-8"/><path d="M15 7h6v6"/>';
				elseif ( false !== strpos( $t, 'team' ) || false !== strpos( $t, 'project' ) ) $d = '<circle cx="9" cy="8" r="3"/><circle cx="17" cy="9" r="2.5"/><path d="M3 19c.8-3 3.2-5 6-5s5.2 2 6 5M15 14.5c2.6-.6 5 1 6 4"/>';
				else $d = '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1.5"/>';
				return '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $d . '</svg>';
			};
			?>
			<ul class="fx-xg">
				<?php foreach ( $wu_exp as $i => $e ) : $wu_pp = preg_split( '/\s*&\s*/', $e, 2 ); ?><li class="fx-xc"><span class="fx-xc__i"><?php echo $wu_ei( $e ); // phpcs:ignore ?></span><span class="fx-xc__n"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span><span class="fx-xc__t"><?php echo esc_html( $wu_pp[0] ); ?><?php if ( ! empty( $wu_pp[1] ) ) : ?> <em>&amp; <?php echo esc_html( $wu_pp[1] ); ?></em><?php endif; ?></span></li><?php endforeach; ?>
			</ul>
		</div>
	</section>
	<?php endif; ?>

	<?php if ( $wu_det ) : ?>
	<section class="fx-sec fx-det" aria-labelledby="fx-det-h">
		<div class="wrap fx-det__grid">
			<div>
				<h2 id="fx-det-h" class="fx-h"><span><?php esc_html_e( 'Professional', 'wiseup' ); ?></span> <span><?php esc_html_e( 'Details', 'wiseup' ); ?></span></h2>
				<?php if ( $wu_pod ) : ?>
				<div class="fx-pod">
					<p class="fx-pod__k"><?php echo esc_html( $wu_p['badge'] ); ?></p>
					<p class="fx-pod__t">WiseUp Podcast</p>
					<?php if ( $wu_podx ) : ?><p class="fx-pod__p"><?php echo esc_html( $wu_podx ); ?></p><?php endif; ?>
					<?php echo $wu_btn( 'https://www.youtube.com/@WiseUpPodcast_', __( 'Watch on YouTube', 'wiseup' ), 'teal', true ); // phpcs:ignore ?>
				</div>
				<?php endif; ?>
			</div>
			<dl class="fx-dl">
				<?php foreach ( $wu_det as $d ) : ?><div><dt><?php echo esc_html( $d[0] ); ?></dt><dd><?php echo esc_html( $d[1] ); ?></dd></div><?php endforeach; ?>
				<?php if ( ! empty( $wu_p['linkedin'] ) ) : ?><div><dt><?php echo esc_html( sprintf( __( 'Connect with %s', 'wiseup' ), $wu_name ) ); ?></dt><dd><a href="<?php echo esc_url( $wu_p['linkedin'] ); ?>" target="_blank" rel="noopener me"><?php esc_html_e( 'LinkedIn Profile', 'wiseup' ); ?><?php echo $wu_arr; // phpcs:ignore ?></a></dd></div><?php endif; ?>
			</dl>
		</div>
	</section>
	<?php endif; ?>

	<section class="fx-sec fx-posts" id="fx-articles" aria-labelledby="fx-art-h">
		<div class="wrap">
			<div class="fx-posts__head">
				<h2 id="fx-art-h" class="fx-h"><span><?php esc_html_e( 'Articles by', 'wiseup' ); ?></span> <span><?php echo esc_html( $wu_name ); ?></span></h2>
				<?php echo $wu_btn( home_url( '/blog/' ), __( 'All blogs', 'wiseup' ), 'night' ); // phpcs:ignore ?>
			</div>
			<?php if ( have_posts() ) : ?>
				<div class="bl-grid"><?php while ( have_posts() ) : the_post(); wiseup_blog_card( false ); endwhile; ?></div>
				<?php
				$links = paginate_links( array( 'current' => $paged, 'total' => (int) $wp_query->max_num_pages, 'prev_text' => $wu_L, 'next_text' => $wu_R, 'type' => 'list' ) );
				if ( $links ) echo '<nav class="bl-pager" aria-label="' . esc_attr__( 'Pagination', 'wiseup' ) . '">' . $links . '</nav>'; // phpcs:ignore -- core markup
				?>
			<?php else : ?>
				<p class="bl-empty"><?php esc_html_e( 'No articles here yet. Please check back soon.', 'wiseup' ); ?></p>
			<?php endif; ?>
		</div>
	</section>
</main>
</div>
<script>
(function(){
	var root=document.querySelector('[data-fx]'); if(!root) return;
	var still=matchMedia('(prefers-reduced-motion: reduce)').matches;
	document.documentElement.classList.add('fx-js'); if(still) document.documentElement.classList.add('fx-still');
	/* hero: racks into focus on arrival, then focus moves off the name as the page scrolls */
	var hero=root.querySelector('[data-fx-hero]'), img=hero.querySelector('.fx-photo img, .fx-cut__img');
	function arrive(){ requestAnimationFrame(function(){ hero.classList.add('is-sharp'); }); }
	if(img.complete) arrive(); else { img.addEventListener('load',arrive); img.addEventListener('error',arrive); }
	/* about: one paragraph in focus at a time */
	var ps=[].slice.call(root.querySelectorAll('[data-fx-p]')), n=root.querySelector('[data-fx-n]');
	if(ps.length && 'IntersectionObserver' in window && !still){
		root.classList.add('fx-reading');
		var io=new IntersectionObserver(function(es){es.forEach(function(e){ if(!e.isIntersecting) return; var k=+e.target.getAttribute('data-fx-p'); ps.forEach(function(p,j){p.classList.toggle('is-on',j===k);p.classList.toggle('is-read',j<k);}); if(n) n.textContent=String(k+1).padStart(2,'0'); });},{rootMargin:'-42% 0px -52% 0px'});
		ps.forEach(function(p){io.observe(p);});
	}
	/* expertise: focus racks from line to line on its own, and to the line under the pointer */
	var list=root.querySelector('[data-fx-list]');
	if(list && !still && 'IntersectionObserver' in window){
		var lis=[].slice.call(list.children), cur=0, hov=false, timer=0;
		function on(k){ cur=k; lis.forEach(function(li,j){li.classList.toggle('is-on',j===k);}); }
		function step(){ if(!hov) on((cur+1)%lis.length); }
		lis.forEach(function(li,j){ li.addEventListener('pointerenter',function(){hov=true;on(j);}); });
		list.addEventListener('pointerleave',function(){hov=false;});
		new IntersectionObserver(function(es){ var v=es[0].isIntersecting; list.classList.toggle('is-live',v); clearInterval(timer); if(v){ on(cur); timer=setInterval(step,2200); } },{threshold:.25}).observe(list);
	}
	/* hero scroll: the name drifts out of focus as the portrait leaves (one rAF-batched handler) */
	if(!still){
		/* hero scroll, eased: the target follows the scroll, the shown value glides toward it (no stepping) */
		var cut=hero.classList.contains('fx-hero--cut'), tgt=0, cur=0, run=0;
		function read(){ var r=hero.getBoundingClientRect(), span=cut?Math.max(1,r.height-innerHeight):r.height*.7; tgt=Math.min(1,Math.max(0,-r.top/span)); }
		function tick(){ cur+=(tgt-cur)*.12; if(Math.abs(tgt-cur)<.0005) cur=tgt; hero.style.setProperty('--fx-p',cur.toFixed(4)); hero.classList.toggle('is-front',cur>.1); run=cur!==tgt?requestAnimationFrame(tick):0; }
		addEventListener('scroll',function(){ read(); if(!run) run=requestAnimationFrame(tick); },{passive:true});
		addEventListener('resize',function(){ read(); if(!run) run=requestAnimationFrame(tick); });
		read(); cur=tgt; tick();
	}
})();
</script>
<?php
wiseup_landing_close();
