<?php
/** Beranda berita sesuai referensi Sakral Media. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$headlines = function_exists( 'sakral_media_core_get_headline_posts' ) ? sakral_media_core_get_headline_posts( 1 ) : array();
$hero      = $headlines ? $headlines[0] : null;
$popular   = function_exists( 'sakral_media_core_get_popular_posts' ) ? sakral_media_core_get_popular_posts( 5 ) : array();
$latest    = function_exists( 'sakral_media_core_get_latest_posts' ) ? sakral_media_core_get_latest_posts( 8, $hero ? array( $hero->ID ) : array() ) : array();
$blocks    = function_exists( 'sakral_media_core_get_category_blocks' ) ? sakral_media_core_get_category_blocks( 4 ) : array();
get_header();
?>
<main id="main" class="sm-news-home">
	<?php if ( $hero ) : ?>
		<section class="sm-news-lead" aria-label="<?php esc_attr_e( 'Sorotan berita', 'sakral-media' ); ?>">
			<article class="sm-news-hero">
				<a class="sm-news-hero-image" href="<?php echo esc_url( get_permalink( $hero ) ); ?>" aria-label="<?php echo esc_attr( get_the_title( $hero ) ); ?>">
					<?php sakral_media_render_post_thumb( $hero->ID, 'large' ); ?>
				</a>
				<span class="sm-news-label"><?php echo '1' === sakral_media_get_meta( $hero->ID, '_sakral_media_is_headline' ) ? esc_html__( 'Headline', 'sakral-media' ) : esc_html__( 'Terbaru', 'sakral-media' ); ?></span>
				<h1><a href="<?php echo esc_url( get_permalink( $hero ) ); ?>"><?php echo esc_html( get_the_title( $hero ) ); ?></a></h1>
				<p><?php echo esc_html( sakral_media_get_short_excerpt( $hero, 24 ) ); ?></p>
				<div class="sm-news-meta"><?php
					$category = sakral_media_get_primary_category( $hero->ID );
					if ( $category ) { echo esc_html( $category->name ) . ' · '; }
				?><time datetime="<?php echo esc_attr( get_the_date( DATE_W3C, $hero ) ); ?>"><?php echo esc_html( get_the_date( 'j F Y', $hero ) ); ?></time></div>
			</article>
			<?php if ( $popular || is_active_sidebar( 'sakral-iklan-beranda' ) ) : ?>
				<aside class="sm-news-popular">
					<?php if ( $popular ) : ?>
					<h2><?php esc_html_e( 'Terpopuler', 'sakral-media' ); ?></h2>
					<ol>
						<?php foreach ( $popular as $item ) : ?>
							<li><a href="<?php echo esc_url( get_permalink( $item ) ); ?>"><?php echo esc_html( get_the_title( $item ) ); ?></a></li>
						<?php endforeach; ?>
					</ol>
					<?php endif; ?>
					<div class="sm-news-ad">
						<div><?php esc_html_e( 'Ruang iklan', 'sakral-media' ); ?></div>
						<?php if ( is_active_sidebar( 'sakral-iklan-beranda' ) ) : ?>
							<div class="sm-ad-widgets"><?php dynamic_sidebar( 'sakral-iklan-beranda' ); ?></div>
						<?php else : ?>
							<div class="sm-news-ad-slot">300 × 250</div>
						<?php endif; ?>
					</div>
				</aside>
			<?php endif; ?>
		</section>
	<?php else : ?>
		<section class="sm-news-empty"><h1><?php esc_html_e( 'Belum ada berita', 'sakral-media' ); ?></h1><p><?php esc_html_e( 'Berita terbaru akan tampil di sini setelah diterbitkan.', 'sakral-media' ); ?></p></section>
	<?php endif; ?>

	<?php if ( $latest ) : ?>
		<section class="sm-news-latest">
			<h2><?php esc_html_e( 'Berita terbaru', 'sakral-media' ); ?></h2>
			<div class="sm-news-grid">
				<?php foreach ( $latest as $item ) : ?>
					<?php if ( $hero && $item->ID === $hero->ID ) { continue; } ?>
					<?php get_template_part( 'template-parts/news-card', null, array( 'post' => $item ) ); ?>
				<?php endforeach; ?>
			</div>
		</section>
	<?php endif; ?>

	<?php foreach ( $blocks as $block ) : ?>
		<?php
		if ( empty( $block['posts'] ) ) {
			continue;
		}
		$category_url = get_category_link( $block['category']->term_id );
		?>
		<section class="sm-news-latest sm-news-channel">
			<div class="sm-news-section-heading">
				<h2><?php echo esc_html( $block['category']->name ); ?></h2>
				<?php if ( ! is_wp_error( $category_url ) ) : ?>
					<a href="<?php echo esc_url( $category_url ); ?>"><?php esc_html_e( 'Lihat semua', 'sakral-media' ); ?></a>
				<?php endif; ?>
			</div>
			<div class="sm-news-grid">
				<?php foreach ( $block['posts'] as $item ) { get_template_part( 'template-parts/news-card', null, array( 'post' => $item ) ); } ?>
			</div>
		</section>
	<?php endforeach; ?>
</main>
<?php get_footer(); ?>
