<?php
/**
 * Template artikel tunggal Sakral Media (F02 & F05).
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

				$post_id       = get_the_ID();
				$post          = get_post( $post_id );
				$categories    = get_the_category( $post_id );
				$author        = get_the_author_meta( 'display_name', $post->post_author );
				$photo_source  = sakral_media_get_meta( $post_id, '_sakral_media_photo_source' );
				$correction    = sakral_media_get_meta( $post_id, '_sakral_media_correction' );
				$thumbnail_id  = get_post_thumbnail_id( $post_id );
				$image_caption = $thumbnail_id ? wp_get_attachment_caption( $thumbnail_id ) : '';
				$permalink     = get_permalink( $post );
				$title         = wp_strip_all_tags( get_the_title( $post ) );
				$share_text    = $title . ' ' . $permalink;
				$updated       = get_the_modified_time( 'U', $post ) !== get_the_time( 'U', $post );
				$related_posts = array();

				if ( ! empty( $categories ) ) {
					$related_posts = get_posts(
						array(
							'category__in'   => wp_list_pluck( $categories, 'term_id' ),
							'exclude'        => array( $post_id ),
							'numberposts'    => 2,
							'orderby'        => 'date',
							'order'          => 'DESC',
							'post_status' => 'publish',
						)
					);
				}
				if ( count( $related_posts ) < 2 ) {
					$exclude = array_merge( array( $post_id ), wp_list_pluck( $related_posts, 'ID' ) );
					$related_posts = array_merge(
						$related_posts,
						get_posts(
							array(
								'numberposts' => 2 - count( $related_posts ),
								'exclude'     => $exclude,
								'post_status' => 'publish',
								'orderby'     => 'date',
								'order'       => 'DESC',
							)
						)
					);
				}
				?>
				<article <?php post_class( 'bt-article' ); ?>>
					<header class="bt-article-header">
						<?php if ( ! empty( $categories ) ) : ?>
							<div class="bt-article-categories">
								<?php foreach ( $categories as $category ) : ?>
									<a class="bt-cat-link" href="<?php echo esc_url( get_category_link( $category->term_id ) ); ?>">
										<?php echo esc_html( $category->name ); ?>
									</a>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>

						<h1 class="bt-article-title"><?php echo esc_html( get_the_title( $post ) ); ?></h1>

						<div class="bt-article-meta">
							<span>
								<?php
								printf(
									/* translators: %s: nama penulis */
									esc_html__( 'Oleh %s', 'sakral-media' ),
									esc_html( $author )
								);
								?>
							</span>
							<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C, $post ) ); ?>">
								<?php
								printf(
									/* translators: %s: tanggal terbit */
									esc_html__( 'Terbit %s', 'sakral-media' ),
									esc_html( get_the_date( 'j F Y', $post ) )
								);
								?>
							</time>
							<?php if ( $updated ) : ?>
								<time datetime="<?php echo esc_attr( get_the_modified_date( DATE_W3C, $post ) ); ?>">
									<?php
									printf(
										/* translators: %s: tanggal pembaruan */
										esc_html__( 'Diperbarui %s', 'sakral-media' ),
										esc_html( get_the_modified_date( 'j F Y', $post ) )
									);
									?>
								</time>
							<?php endif; ?>
						</div>
					</header>

					<?php if ( '' !== trim( (string) $correction ) ) : ?>
						<aside class="bt-article-correction" aria-labelledby="bt-article-correction-title">
							<h2 id="bt-article-correction-title"><?php esc_html_e( 'Ralat', 'sakral-media' ); ?></h2>
							<p><?php echo nl2br( esc_html( $correction ) ); ?></p>
						</aside>
					<?php endif; ?>

					<?php if ( has_post_thumbnail( $post_id ) ) : ?>
						<figure class="bt-article-figure">
							<?php
							echo get_the_post_thumbnail(
								$post_id,
								'large',
								array(
									'class'   => 'bt-article-image',
									'loading' => 'eager',
								)
							);
							?>
							<?php if ( $image_caption || $photo_source ) : ?>
								<figcaption class="bt-article-caption">
									<?php if ( $image_caption ) : ?>
										<span><?php echo esc_html( $image_caption ); ?></span>
									<?php endif; ?>
									<?php if ( $photo_source ) : ?>
										<span>
											<?php
											printf(
												/* translators: %s: sumber foto */
												esc_html__( 'Sumber foto: %s', 'sakral-media' ),
												esc_html( $photo_source )
											);
											?>
										</span>
									<?php endif; ?>
								</figcaption>
							<?php endif; ?>
						</figure>
					<?php endif; ?>

					<div class="bt-article-content">
						<?php the_content(); ?>
					</div>

					<?php
					$tags = get_the_tags( $post_id );
					if ( $tags && ! is_wp_error( $tags ) ) :
						?>
						<nav class="bt-article-tags" aria-label="<?php esc_attr_e( 'Topik berita', 'sakral-media' ); ?>">
							<?php foreach ( $tags as $tag ) : ?>
								<?php $tag_link = get_tag_link( $tag->term_id ); ?>
								<?php if ( ! is_wp_error( $tag_link ) ) : ?>
									<a href="<?php echo esc_url( $tag_link ); ?>"><?php echo esc_html( $tag->name ); ?></a>
								<?php endif; ?>
							<?php endforeach; ?>
						</nav>
					<?php endif; ?>

					<section class="bt-share" aria-labelledby="bt-share-heading">
						<h2 id="bt-share-heading"><?php esc_html_e( 'Bagikan berita ini', 'sakral-media' ); ?></h2>
						<div class="bt-share-actions">
							<a
								class="bt-share-button"
								href="<?php echo esc_url( 'https://wa.me/?text=' . rawurlencode( $share_text ) ); ?>"
								target="_blank"
								rel="noopener noreferrer"
							><?php sakral_media_social_icon( 'whatsapp' ); ?> <?php esc_html_e( 'WhatsApp', 'sakral-media' ); ?></a>
							<a
								class="bt-share-button"
								href="<?php echo esc_url( 'https://www.facebook.com/sharer/sharer.php?u=' . rawurlencode( $permalink ) ); ?>"
								target="_blank"
								rel="noopener noreferrer"
							><?php sakral_media_social_icon( 'facebook' ); ?> <?php esc_html_e( 'Facebook', 'sakral-media' ); ?></a>
							<button
								class="bt-share-button bt-share-copy"
								type="button"
								data-copy-url="<?php echo esc_attr( $permalink ); ?>"
								hidden
							><?php esc_html_e( 'Salin tautan', 'sakral-media' ); ?></button>
						</div>
						<p class="bt-share-status" aria-live="polite"></p>
					</section>

					<section class="bt-related" aria-labelledby="bt-related-heading">
						<h2 id="bt-related-heading"><?php esc_html_e( 'Berita terkait', 'sakral-media' ); ?></h2>
						<?php if ( empty( $related_posts ) ) : ?>
							<p class="bt-muted-note"><?php esc_html_e( 'Belum ada berita terkait.', 'sakral-media' ); ?></p>
						<?php else : ?>
							<div class="bt-related-grid">
								<?php foreach ( $related_posts as $related_post ) : ?>
									<article class="bt-related-item">
										<a class="bt-related-thumb" href="<?php echo esc_url( get_permalink( $related_post ) ); ?>" aria-label="<?php echo esc_attr( get_the_title( $related_post ) ); ?>">
											<?php sakral_media_render_post_thumb( $related_post->ID, 'medium' ); ?>
										</a>
										<h3>
											<a href="<?php echo esc_url( get_permalink( $related_post ) ); ?>">
												<?php echo esc_html( get_the_title( $related_post ) ); ?>
											</a>
										</h3>
										<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C, $related_post ) ); ?>">
											<?php echo esc_html( get_the_date( 'j M Y', $related_post ) ); ?>
										</time>
									</article>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
					</section>
				</article>
				<?php
			endwhile;
			?>
		<?php else : ?>
			<section class="bt-empty-state">
				<h1><?php esc_html_e( 'Artikel tidak ditemukan', 'sakral-media' ); ?></h1>
				<p><?php esc_html_e( 'Berita ini mungkin sudah dipindahkan atau tidak tersedia.', 'sakral-media' ); ?></p>
			</section>
		<?php endif; ?>

		<?php do_action( 'generate_after_main_content' ); ?>
	</main>
</div>

<script>
(function () {
	const button = document.querySelector('.bt-share-copy');
	const status = document.querySelector('.bt-share-status');

	if (!button || !status) {
		return;
	}

	button.hidden = false;
	button.addEventListener('click', function () {
		if (
			!navigator.clipboard ||
			typeof navigator.clipboard.writeText !== 'function' ||
			!window.isSecureContext
		) {
			window.prompt(
				<?php echo wp_json_encode( __( 'Salin tautan artikel berikut:', 'sakral-media' ) ); ?>,
				button.dataset.copyUrl
			);
			status.textContent = <?php echo wp_json_encode( __( 'Silakan salin tautan dari kotak yang ditampilkan.', 'sakral-media' ) ); ?>;
			return;
		}

		navigator.clipboard.writeText(button.dataset.copyUrl).then(function () {
			status.textContent = <?php echo wp_json_encode( __( 'Tautan berhasil disalin.', 'sakral-media' ) ); ?>;
		}).catch(function () {
			window.prompt(
				<?php echo wp_json_encode( __( 'Salin tautan artikel berikut:', 'sakral-media' ) ); ?>,
				button.dataset.copyUrl
			);
			status.textContent = <?php echo wp_json_encode( __( 'Silakan salin tautan dari kotak yang ditampilkan.', 'sakral-media' ) ); ?>;
		});
	});
})();
</script>

<?php
do_action( 'generate_after_primary_content_area' );
get_footer();
