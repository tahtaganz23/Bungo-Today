<?php
/**
 * Template halaman statis Sakral Media (F06).
 *
 * @package Sakral Media
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<div <?php generate_do_attr( 'content' ); ?>>
	<main <?php generate_do_attr( 'main' ); ?>>
		<?php do_action( 'generate_before_main_content' ); ?>

		<?php if ( have_posts() ) : ?>
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article <?php post_class( 'bt-page' ); ?>>
					<header class="bt-page-header">
						<h1 class="bt-page-title"><?php echo esc_html( get_the_title() ); ?></h1>
					</header>
					<div class="bt-page-content">
						<?php
						the_content();
						wp_link_pages(
							array(
								'before' => '<nav class="bt-page-pagination" aria-label="' . esc_attr__( 'Navigasi halaman', 'sakral-media' ) . '">',
								'after'  => '</nav>',
							)
						);
						?>
					</div>
				</article>
				<?php
			endwhile;
			?>
		<?php else : ?>
			<section class="bt-empty-state">
				<h1><?php esc_html_e( 'Halaman tidak ditemukan', 'sakral-media' ); ?></h1>
				<p><?php esc_html_e( 'Halaman yang Anda cari tidak tersedia.', 'sakral-media' ); ?></p>
			</section>
		<?php endif; ?>

		<?php do_action( 'generate_after_main_content' ); ?>
	</main>
</div>

<?php
do_action( 'generate_after_primary_content_area' );
get_footer();
