<?php
/**
 * Template beranda portal berita Sakral Media (F01 & A05).
 *
 * Menampilkan Headline pilihan Editor, Berita Terbaru, Terpopuler, dan Blok Per Kategori.
 *
 * @package Sakral Media
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$headlines = function_exists( 'sakral_media_core_get_headline_posts' )
	? sakral_media_core_get_headline_posts( 4 )
	: array();

$headline_ids = wp_list_pluck( $headlines, 'ID' );

$latest_posts = function_exists( 'sakral_media_core_get_latest_posts' )
	? sakral_media_core_get_latest_posts( 6, $headline_ids )
	: array();

$popular_posts = function_exists( 'sakral_media_core_get_popular_posts' )
	? sakral_media_core_get_popular_posts( 5 )
	: array();

$category_blocks = function_exists( 'sakral_media_core_get_category_blocks' )
	? sakral_media_core_get_category_blocks( 4 )
	: array();

get_header();
?>

<div <?php generate_do_attr( 'content' ); ?>>
	<main <?php generate_do_attr( 'main' ); ?>>
		<?php do_action( 'generate_before_main_content' ); ?>

		<div class="bt-home">
			<?php if ( empty( $headlines ) && empty( $latest_posts ) ) : ?>
				<section class="bt-empty-state">
					<h1><?php esc_html_e( 'Belum ada berita yang diterbitkan', 'sakral-media' ); ?></h1>
					<p><?php esc_html_e( 'Redaksi sedang menyiapkan berita terbaru dari Muara Bungo. Silakan kembali sebentar lagi.', 'sakral-media' ); ?></p>
				</section>
			<?php else : ?>

				<?php if ( ! empty( $headlines ) ) : ?>
					<?php
					$hero_post       = $headlines[0];
					$hero_cat        = sakral_media_get_primary_category( $hero_post->ID );
					$hero_author     = get_the_author_meta( 'display_name', $hero_post->post_author );
					$side_headlines  = array_slice( $headlines, 1 );
					$is_editor_pick  = '1' === get_post_meta( $hero_post->ID, '_bungotoday_is_headline', true );
					?>
					<section class="bt-section bt-headline-section" aria-label="<?php esc_attr_e( 'Berita Headline', 'sakral-media' ); ?>">
						<div class="bt-headline-grid <?php echo empty( $side_headlines ) ? 'bt-headline-grid--single' : ''; ?>">
							<article class="bt-hero-card">
								<a class="bt-hero-media" href="<?php echo esc_url( get_permalink( $hero_post ) ); ?>">
									<?php sakral_media_render_post_thumb( $hero_post->ID, 'large' ); ?>
								</a>
								<div class="bt-hero-body">
									<div class="bt-badge-row">
										<span class="bt-badge bt-badge--red">
											<?php echo $is_editor_pick ? esc_html__( 'Headline Utama', 'sakral-media' ) : esc_html__( 'Sorotan', 'sakral-media' ); ?>
										</span>
										<?php if ( $hero_cat ) : ?>
											<a class="bt-cat-link" href="<?php echo esc_url( get_category_link( $hero_cat->term_id ) ); ?>">
												<?php echo esc_html( $hero_cat->name ); ?>
											</a>
										<?php endif; ?>
									</div>
									<h2 class="bt-hero-title">
										<a href="<?php echo esc_url( get_permalink( $hero_post ) ); ?>">
											<?php echo esc_html( get_the_title( $hero_post ) ); ?>
										</a>
									</h2>
									<p class="bt-hero-excerpt">
										<?php echo esc_html( sakral_media_get_short_excerpt( $hero_post, 24 ) ); ?>
									</p>
									<div class="bt-meta">
										<span><?php echo esc_html( $hero_author ); ?></span>
										<span aria-hidden="true">&middot;</span>
										<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C, $hero_post ) ); ?>">
											<?php echo esc_html( get_the_date( 'j M Y', $hero_post ) ); ?>
										</time>
									</div>
								</div>
							</article>

							<?php if ( ! empty( $side_headlines ) ) : ?>
								<div class="bt-hero-side">
									<div class="bt-section-header">
										<h2 class="bt-section-title"><?php esc_html_e( 'Headline Lainnya', 'sakral-media' ); ?></h2>
									</div>
									<div class="bt-side-list">
										<?php foreach ( $side_headlines as $item ) : ?>
											<?php $item_cat = sakral_media_get_primary_category( $item->ID ); ?>
											<article class="bt-side-item">
												<a class="bt-side-thumb" href="<?php echo esc_url( get_permalink( $item ) ); ?>">
													<?php sakral_media_render_post_thumb( $item->ID, 'thumbnail' ); ?>
												</a>
												<div class="bt-side-content">
													<?php if ( $item_cat ) : ?>
														<a class="bt-cat-link" href="<?php echo esc_url( get_category_link( $item_cat->term_id ) ); ?>">
															<?php echo esc_html( $item_cat->name ); ?>
														</a>
													<?php endif; ?>
													<h3 class="bt-side-title">
														<a href="<?php echo esc_url( get_permalink( $item ) ); ?>">
															<?php echo esc_html( get_the_title( $item ) ); ?>
														</a>
													</h3>
													<div class="bt-meta">
														<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C, $item ) ); ?>">
															<?php echo esc_html( get_the_date( 'j M Y', $item ) ); ?>
														</time>
													</div>
												</div>
											</article>
										<?php endforeach; ?>
									</div>
								</div>
							<?php endif; ?>
						</div>
					</section>
				<?php endif; ?>

				<section class="bt-section bt-main-grid" aria-label="<?php esc_attr_e( 'Berita Terbaru dan Terpopuler', 'sakral-media' ); ?>">
					<div class="bt-latest-section">
						<div class="bt-section-header">
							<h2 class="bt-section-title"><?php esc_html_e( 'Berita Terbaru', 'sakral-media' ); ?></h2>
						</div>

						<?php if ( empty( $latest_posts ) ) : ?>
							<p class="bt-muted-note"><?php esc_html_e( 'Belum ada berita terbaru lainnya.', 'sakral-media' ); ?></p>
						<?php else : ?>
							<div class="bt-cards-grid">
								<?php foreach ( $latest_posts as $item ) : ?>
									<?php
									$item_cat    = sakral_media_get_primary_category( $item->ID );
									$item_author = get_the_author_meta( 'display_name', $item->post_author );
									?>
									<article class="bt-news-card">
										<a class="bt-news-media" href="<?php echo esc_url( get_permalink( $item ) ); ?>">
											<?php sakral_media_render_post_thumb( $item->ID, 'medium_large' ); ?>
										</a>
										<div class="bt-news-body">
											<?php if ( $item_cat ) : ?>
												<a class="bt-cat-link" href="<?php echo esc_url( get_category_link( $item_cat->term_id ) ); ?>">
													<?php echo esc_html( $item_cat->name ); ?>
												</a>
											<?php endif; ?>
											<h3 class="bt-news-title">
												<a href="<?php echo esc_url( get_permalink( $item ) ); ?>">
													<?php echo esc_html( get_the_title( $item ) ); ?>
												</a>
											</h3>
											<p class="bt-news-excerpt">
												<?php echo esc_html( sakral_media_get_short_excerpt( $item, 16 ) ); ?>
											</p>
											<div class="bt-meta">
												<span><?php echo esc_html( $item_author ); ?></span>
												<span aria-hidden="true">&middot;</span>
												<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C, $item ) ); ?>">
													<?php echo esc_html( get_the_date( 'j M Y', $item ) ); ?>
												</time>
											</div>
										</div>
									</article>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
					</div>

					<aside class="bt-popular-section" aria-label="<?php esc_attr_e( 'Berita Terpopuler', 'sakral-media' ); ?>">
						<div class="bt-popular-box">
							<div class="bt-section-header">
								<h2 class="bt-section-title"><?php esc_html_e( 'Terpopuler', 'sakral-media' ); ?></h2>
							</div>

							<?php if ( empty( $popular_posts ) ) : ?>
								<p class="bt-muted-note"><?php esc_html_e( 'Belum ada berita populer.', 'sakral-media' ); ?></p>
							<?php else : ?>
								<ol class="bt-popular-list">
									<?php foreach ( $popular_posts as $index => $item ) : ?>
										<?php
										$item_cat = sakral_media_get_primary_category( $item->ID );
										$views    = (int) get_post_meta( $item->ID, '_bungotoday_views', true );
										?>
										<li class="bt-popular-item">
											<span class="bt-popular-rank" aria-hidden="true">
												<?php echo esc_html( str_pad( (string) ( $index + 1 ), 2, '0', STR_PAD_LEFT ) ); ?>
											</span>
											<div class="bt-popular-content">
												<h3 class="bt-popular-title">
													<a href="<?php echo esc_url( get_permalink( $item ) ); ?>">
														<?php echo esc_html( get_the_title( $item ) ); ?>
													</a>
												</h3>
												<div class="bt-meta">
													<?php if ( $item_cat ) : ?>
														<span><?php echo esc_html( $item_cat->name ); ?></span>
														<span aria-hidden="true">&middot;</span>
													<?php endif; ?>
													<?php if ( $views > 0 ) : ?>
														<span>
															<?php
															printf(
																/* translators: %s: jumlah pembaca */
																esc_html__( '%s dibaca', 'sakral-media' ),
																esc_html( number_format_i18n( $views ) )
															);
															?>
														</span>
													<?php else : ?>
														<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C, $item ) ); ?>">
															<?php echo esc_html( get_the_date( 'j M Y', $item ) ); ?>
														</time>
													<?php endif; ?>
												</div>
											</div>
										</li>
									<?php endforeach; ?>
								</ol>
							<?php endif; ?>
						</div>
					</aside>
				</section>

				<?php if ( ! empty( $category_blocks ) ) : ?>
					<section class="bt-section bt-categories-section" aria-label="<?php esc_attr_e( 'Berita Per Kategori', 'sakral-media' ); ?>">
						<div class="bt-cat-grid">
							<?php foreach ( $category_blocks as $block ) : ?>
								<?php
								$cat       = $block['category'];
								$cat_posts = $block['posts'];
								?>
								<div class="bt-cat-block">
									<div class="bt-section-header bt-section-header--between">
										<h2 class="bt-section-title">
											<a href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>">
												<?php echo esc_html( $cat->name ); ?>
											</a>
										</h2>
										<a class="bt-more-link" href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>">
											<?php esc_html_e( 'Lihat semua', 'sakral-media' ); ?> &rarr;
										</a>
									</div>

									<?php if ( empty( $cat_posts ) ) : ?>
										<p class="bt-muted-note"><?php esc_html_e( 'Belum ada berita di kanal ini.', 'sakral-media' ); ?></p>
									<?php else : ?>
										<?php
										$lead_post = $cat_posts[0];
										$rest_list = array_slice( $cat_posts, 1 );
										?>
										<article class="bt-cat-lead">
											<a class="bt-cat-lead-media" href="<?php echo esc_url( get_permalink( $lead_post ) ); ?>">
												<?php sakral_media_render_post_thumb( $lead_post->ID, 'medium' ); ?>
											</a>
											<div class="bt-cat-lead-body">
												<h3 class="bt-cat-lead-title">
													<a href="<?php echo esc_url( get_permalink( $lead_post ) ); ?>">
														<?php echo esc_html( get_the_title( $lead_post ) ); ?>
													</a>
												</h3>
												<div class="bt-meta">
													<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C, $lead_post ) ); ?>">
														<?php echo esc_html( get_the_date( 'j M Y', $lead_post ) ); ?>
													</time>
												</div>
											</div>
										</article>

										<?php if ( ! empty( $rest_list ) ) : ?>
											<ul class="bt-cat-list">
												<?php foreach ( $rest_list as $sub_post ) : ?>
													<li>
														<a href="<?php echo esc_url( get_permalink( $sub_post ) ); ?>">
															<?php echo esc_html( get_the_title( $sub_post ) ); ?>
														</a>
													</li>
												<?php endforeach; ?>
											</ul>
										<?php endif; ?>
									<?php endif; ?>
								</div>
							<?php endforeach; ?>
						</div>
					</section>
				<?php endif; ?>

			<?php endif; ?>
		</div>

		<?php do_action( 'generate_after_main_content' ); ?>
	</main>
</div>

<?php
do_action( 'generate_after_primary_content_area' );
get_footer();
