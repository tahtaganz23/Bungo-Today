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
				$page_content  = get_post_field( 'post_content', get_the_ID() );
				$is_login      = has_shortcode( $page_content, 'sakral_media_login' );
				$is_workspace  = has_shortcode( $page_content, 'sakral_media_workspace' );
				$can_workspace = $is_workspace && is_user_logged_in() && current_user_can( 'edit_posts' );
				?>
				<article <?php post_class( $is_login || $is_workspace ? 'bt-page bt-page--editorial' : 'bt-page' ); ?>>
					<?php if ( $can_workspace ) : ?>
						<div class="sm-portal-shell">
							<aside class="sm-portal-sidebar">
								<a class="sm-portal-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">Sakral <span>Media</span></a>
								<nav aria-label="<?php esc_attr_e( 'Navigasi redaksi', 'sakral-media' ); ?>">
									<p class="sm-portal-nav-label"><?php esc_html_e( 'Redaksi', 'sakral-media' ); ?></p>
									<a href="<?php echo esc_url( get_permalink() ); ?>" aria-current="page"><?php esc_html_e( 'Ruang Redaksi', 'sakral-media' ); ?></a>
									<?php if ( current_user_can( 'edit_posts' ) ) : ?>
										<a href="<?php echo esc_url( admin_url( 'edit.php' ) ); ?>"><?php esc_html_e( 'Semua berita', 'sakral-media' ); ?></a>
									<?php endif; ?>
									<?php if ( current_user_can( 'upload_files' ) ) : ?>
										<a href="<?php echo esc_url( admin_url( 'upload.php' ) ); ?>"><?php esc_html_e( 'Media', 'sakral-media' ); ?></a>
									<?php endif; ?>
									<?php if ( current_user_can( 'list_users' ) || current_user_can( 'manage_options' ) ) : ?>
										<p class="sm-portal-nav-label"><?php esc_html_e( 'Sistem', 'sakral-media' ); ?></p>
										<?php if ( current_user_can( 'list_users' ) ) : ?>
											<a href="<?php echo esc_url( admin_url( 'users.php' ) ); ?>"><?php esc_html_e( 'Pengguna', 'sakral-media' ); ?></a>
										<?php endif; ?>
										<?php if ( current_user_can( 'manage_options' ) ) : ?>
											<a href="<?php echo esc_url( admin_url( 'options-general.php' ) ); ?>"><?php esc_html_e( 'Pengaturan', 'sakral-media' ); ?></a>
										<?php endif; ?>
									<?php endif; ?>
								</nav>
							</aside>
							<div class="sm-portal-main">
					<?php elseif ( $is_login ) : ?>
						<div class="sm-login-layout">
							<p class="sm-eyebrow">Sakral Media</p>
							<h1><?php esc_html_e( 'Login Redaksi', 'sakral-media' ); ?></h1>
					<?php elseif ( $is_workspace ) : ?>
						<h1 class="bt-page-title"><?php esc_html_e( 'Ruang Redaksi', 'sakral-media' ); ?></h1>
					<?php else : ?>
						<header class="bt-page-header">
							<h1 class="bt-page-title"><?php echo esc_html( get_the_title() ); ?></h1>
						</header>
					<?php endif; ?>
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
					<?php if ( $can_workspace ) : ?>
							</div>
						</div>
					<?php elseif ( $is_login ) : ?>
							<?php if ( is_user_logged_in() && current_user_can( 'edit_posts' ) ) : ?>
								<a class="sm-login-workspace-link" href="<?php echo esc_url( home_url( '/ruang-redaksi/' ) ); ?>"><?php esc_html_e( 'Buka Ruang Redaksi', 'sakral-media' ); ?> &rarr;</a>
							<?php endif; ?>
						</div>
					<?php endif; ?>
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
