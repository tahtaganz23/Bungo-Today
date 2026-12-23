<?php
/** Kartu berita untuk beranda dan blok kategori. */
if ( ! defined( 'ABSPATH' ) || empty( $args['post'] ) ) {
	return;
}
$item     = $args['post'];
$category = sakral_media_get_primary_category( $item->ID );
$author   = get_the_author_meta( 'display_name', $item->post_author );
?>
<article class="sm-news-card">
	<div class="sm-news-card-image" aria-hidden="true"><?php sakral_media_render_post_thumb( $item->ID, 'medium_large' ); ?></div>
	<div class="sm-news-card-body">
		<?php if ( $category ) : ?>
			<?php $category_url = get_category_link( $category->term_id ); ?>
			<?php if ( ! is_wp_error( $category_url ) ) : ?>
				<a class="sm-news-category" href="<?php echo esc_url( $category_url ); ?>"><?php echo esc_html( $category->name ); ?></a>
			<?php endif; ?>
		<?php endif; ?>
		<h3><a class="sm-news-card-link" href="<?php echo esc_url( get_permalink( $item ) ); ?>"><?php echo esc_html( get_the_title( $item ) ); ?></a></h3>
		<?php $excerpt = sakral_media_get_short_excerpt( $item, 22 ); ?>
		<?php if ( trim( $excerpt ) ) : ?>
			<p class="sm-news-card-excerpt"><?php echo esc_html( $excerpt ); ?></p>
		<?php endif; ?>
		<div class="sm-news-meta">
			<?php if ( $author ) : ?><span><?php echo esc_html( $author ); ?></span><span aria-hidden="true"> · </span><?php endif; ?>
			<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C, $item ) ); ?>"><?php echo esc_html( get_the_date( 'j F Y', $item ) ); ?></time>
		</div>
	</div>
</article>
