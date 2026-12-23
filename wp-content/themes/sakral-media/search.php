<?php
/**
 * Template hasil pencarian Sakral Media (F04).
 *
 * @package Sakral Media
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$search_query = get_search_query( false );

get_header();
?>

<div <?php generate_do_attr( 'content' ); ?>>
	<main <?php generate_do_attr( 'main' ); ?>>
		<?php do_action( 'generate_before_main_content' ); ?>

		<div class="bt-listing bt-search-results">
			<header class="bt-listing-header">
				<h1 class="bt-listing-title">
					<?php
					printf(
						/* translators: %s: kata kunci pencarian */
						esc_html__( 'Hasil pencarian untuk: %s', 'sakral-media' ),
						esc_html( $search_query )
					);
					?>
				</h1>
				<form role="search" method="get" class="bt-search-form bt-listing-search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
					<label class="screen-reader-text" for="bt-listing-search-input"><?php esc_html_e( 'Cari berita', 'sakral-media' ); ?></label>
					<input id="bt-listing-search-input" type="search" class="bt-search-input" name="s" value="<?php echo esc_attr( $search_query ); ?>" placeholder="<?php esc_attr_e( 'Masukkan kata kunci', 'sakral-media' ); ?>">
					<button type="submit" class="bt-search-submit"><?php esc_html_e( 'Cari', 'sakral-media' ); ?></button>
				</form>
			</header>

			<?php if ( have_posts() ) : ?>
				<div class="sm-news-grid">
					<?php while ( have_posts() ) : the_post(); ?>
						<?php get_template_part( 'template-parts/news-card', null, array( 'post' => get_post() ) ); ?>
					<?php endwhile; ?>
				</div>

				<div class="bt-listing-pagination">
					<?php
					the_posts_pagination(
						array(
							'mid_size'           => 1,
							'end_size'           => 1,
							'prev_text'          => esc_html__( 'Sebelumnya', 'sakral-media' ),
							'next_text'          => esc_html__( 'Berikutnya', 'sakral-media' ),
							'screen_reader_text' => esc_html__( 'Navigasi halaman pencarian', 'sakral-media' ),
						)
					);
					?>
				</div>
			<?php else : ?>
				<section class="bt-empty-state bt-search-empty">
					<h2><?php esc_html_e( 'Berita tidak ditemukan', 'sakral-media' ); ?></h2>
					<p><?php esc_html_e( 'Coba kata kunci lain untuk menemukan berita yang Anda cari.', 'sakral-media' ); ?></p>
				</section>
			<?php endif; ?>
		</div>

		<?php do_action( 'generate_after_main_content' ); ?>
	</main>
</div>

<?php
do_action( 'generate_after_primary_content_area' );
get_footer();
