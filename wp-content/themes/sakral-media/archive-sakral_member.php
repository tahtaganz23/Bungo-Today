<?php
/** Direktori anggota redaksi Sakral Media. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
?>
<main id="main" class="sm-team-page">
	<header class="sm-team-heading">
		<p class="sm-team-eyebrow"><?php esc_html_e( 'Sakral Media', 'sakral-media' ); ?></p>
		<h1><?php esc_html_e( 'Tim Redaksi', 'sakral-media' ); ?></h1>
		<p><?php esc_html_e( 'Kenali orang-orang di balik pemberitaan lokal Sakral Media.', 'sakral-media' ); ?></p>
	</header>
	<?php if ( have_posts() ) : ?>
		<div class="sm-team-grid">
			<?php while ( have_posts() ) : the_post(); ?>
				<?php
				$role = get_post_meta( get_the_ID(), '_sakral_media_member_role', true );
				$photo = has_post_thumbnail() ? get_the_post_thumbnail_url( get_the_ID(), 'medium_large' ) : get_post_meta( get_the_ID(), '_sakral_media_member_photo_url', true );
				?>
				<article <?php post_class( 'sm-team-card' ); ?>>
					<?php if ( $photo ) : ?><a class="sm-team-card-photo" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true"><img src="<?php echo esc_url( $photo ); ?>" alt="" loading="lazy"></a><?php endif; ?>
					<div class="sm-team-card-body">
						<?php if ( $role ) : ?><p class="sm-team-role"><?php echo esc_html( $role ); ?></p><?php endif; ?>
						<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<p><?php echo esc_html( sakral_media_get_short_excerpt( get_post(), 26 ) ); ?></p>
					</div>
				</article>
			<?php endwhile; ?>
		</div>
	<?php else : ?>
		<p><?php esc_html_e( 'Profil anggota redaksi belum tersedia.', 'sakral-media' ); ?></p>
	<?php endif; ?>
</main>
<?php get_footer(); ?>
