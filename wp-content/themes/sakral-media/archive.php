<?php
/**
 * Template arsip kategori dan tag Sakral Media (F03).
 *
 * @package Sakral Media
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$archive_title       = wp_strip_all_tags( get_the_archive_title() );
$archive_description = get_the_archive_description();

get_header();
?>

<div <?php generate_do_attr( 'content' ); ?>>
	<main <?php generate_do_attr( 'main' ); ?>>
		<?php do_action( 'generate_before_main_content' ); ?>

		<div class="bt-listing">
			<header class="bt-listing-header">
				<h1 class="bt-listing-title"><?php echo esc_html( $archive_title ); ?></h1>
				<?php if ( $archive_description ) : ?>
					<div class="bt-listing-description">
						<?php echo wp_kses_post( $archive_description ); ?>
					</div>
				<?php endif; ?>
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
							'screen_reader_text' => esc_html__( 'Navigasi halaman arsip', 'sakral-media' ),
						)
					);
					?>
				</div>
			<?php else : ?>
				<section class="bt-empty-state">
					<h2><?php esc_html_e( 'Belum ada berita di kanal ini', 'sakral-media' ); ?></h2>
					<p><?php esc_html_e( 'Silakan kembali lagi nanti untuk membaca berita terbaru.', 'sakral-media' ); ?></p>
				</section>
			<?php endif; ?>
		</div>

		<?php do_action( 'generate_after_main_content' ); ?>
	</main>
</div>

<?php
do_action( 'generate_after_primary_content_area' );
get_footer();
