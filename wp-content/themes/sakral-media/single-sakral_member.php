<?php
/** Profil publik anggota tim redaksi. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
?>
<main id="main" class="sm-team-page sm-team-profile">
	<?php while ( have_posts() ) : the_post(); ?>
		<?php
		$member_id = get_the_ID();
		$role      = get_post_meta( $member_id, '_sakral_media_member_role', true );
		$location  = get_post_meta( $member_id, '_sakral_media_member_location', true );
		$whatsapp  = preg_replace( '/\D+/', '', get_post_meta( $member_id, '_sakral_media_member_whatsapp', true ) );
		$photo     = has_post_thumbnail() ? get_the_post_thumbnail_url( $member_id, 'large' ) : get_post_meta( $member_id, '_sakral_media_member_photo_url', true );
		?>
		<article class="sm-team-profile-card">
			<div class="sm-team-profile-photo">
				<?php if ( $photo ) : ?><img src="<?php echo esc_url( $photo ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" fetchpriority="high"><?php else : ?><span aria-hidden="true"><?php echo esc_html( mb_substr( get_the_title(), 0, 1 ) ); ?></span><?php endif; ?>
			</div>
			<div class="sm-team-profile-content">
				<p class="sm-team-eyebrow"><?php esc_html_e( 'Profil Tim Redaksi', 'sakral-media' ); ?></p>
				<h1><?php the_title(); ?></h1>
				<?php if ( $role ) : ?><p class="sm-team-role"><?php echo esc_html( $role ); ?></p><?php endif; ?>
				<div class="sm-team-description"><?php the_content(); ?></div>
				<dl class="sm-team-details">
					<?php if ( $location ) : ?><div><dt><?php esc_html_e( 'Alamat', 'sakral-media' ); ?></dt><dd><?php echo esc_html( $location ); ?></dd></div><?php endif; ?>
					<?php if ( $whatsapp ) : ?><div><dt><?php esc_html_e( 'WhatsApp', 'sakral-media' ); ?></dt><dd><a href="<?php echo esc_url( 'https://wa.me/' . $whatsapp ); ?>">+<?php echo esc_html( $whatsapp ); ?></a></dd></div><?php endif; ?>
				</dl>
				<a class="sm-team-back" href="<?php echo esc_url( get_post_type_archive_link( 'sakral_member' ) ); ?>">&larr; <?php esc_html_e( 'Lihat seluruh tim redaksi', 'sakral-media' ); ?></a>
			</div>
		</article>
	<?php endwhile; ?>
</main>
<?php get_footer(); ?>
