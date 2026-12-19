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
				<div class="bt-cards-grid">
					<?php
					while ( have_posts() ) :
						the_post();

						$post_id   = get_the_ID();
						$item_cat  = sakral_media_get_primary_category( $post_id );
						$author    = get_the_author_meta( 'display_name', get_post_field( 'post_author', $post_id ) );
						?>
						<article <?php post_class( 'bt-news-card' ); ?>>
							<a class="bt-news-media" href="<?php echo esc_url( get_permalink() ); ?>">
								<?php sakral_media_render_post_thumb( $post_id, 'medium_large' ); ?>
							</a>
							<div class="bt-news-body">
								<?php if ( $item_cat ) : ?>
									<a class="bt-cat-link" href="<?php echo esc_url( get_category_link( $item_cat->term_id ) ); ?>">
										<?php echo esc_html( $item_cat->name ); ?>
									</a>
								<?php endif; ?>
								<h2 class="bt-news-title">
									<a href="<?php echo esc_url( get_permalink() ); ?>">
										<?php echo esc_html( get_the_title() ); ?>
									</a>
								</h2>
								<p class="bt-news-excerpt">
									<?php echo wp_kses_post( sakral_media_get_short_excerpt( get_post(), 16 ) ); ?>
								</p>
								<div class="bt-meta">
									<span><?php echo esc_html( $author ); ?></span>
									<span aria-hidden="true">&middot;</span>
									<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>">
										<?php echo esc_html( get_the_date( 'j M Y' ) ); ?>
									</time>
								</div>
							</div>
						</article>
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
