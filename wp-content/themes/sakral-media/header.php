<?php
/** Header publik Sakral Media. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?> <?php generate_do_microdata( 'body' ); ?>>
<?php wp_body_open(); ?>
<a class="screen-reader-text" href="#main"><?php esc_html_e( 'Lewati ke konten', 'sakral-media' ); ?></a>
<header id="top" class="sm-public-header">
	<div class="sm-public-header-inner">
		<a class="sm-public-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">Sakral<span> Media</span></a>
		<span class="sm-public-date"><?php echo esc_html( wp_date( 'l, j F Y' ) . ' · Muara Bungo, Jambi' ); ?></span>
		<form class="sm-public-search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<label class="screen-reader-text" for="sm-public-search"><?php esc_html_e( 'Cari berita', 'sakral-media' ); ?></label>
			<input id="sm-public-search" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Cari berita', 'sakral-media' ); ?>">
			<button type="submit" aria-label="<?php esc_attr_e( 'Cari berita', 'sakral-media' ); ?>">
				<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
					<circle cx="10.5" cy="10.5" r="6.5"/><path d="m15.5 15.5 5 5"/>
				</svg>
			</button>
		</form>
	</div>
</header>
<nav class="sm-public-nav" aria-label="<?php esc_attr_e( 'Kanal berita', 'sakral-media' ); ?>">
	<button class="sm-menu-toggle" type="button" aria-expanded="false" aria-controls="sm-public-menu" hidden>
		<span class="sm-menu-icon" aria-hidden="true"><span></span><span></span><span></span></span>
		<?php esc_html_e( 'Menu', 'sakral-media' ); ?>
	</button>
	<div class="sm-public-nav-inner" id="sm-public-menu">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" <?php if ( is_front_page() || is_home() ) { echo 'aria-current="page"'; } ?>><?php esc_html_e( 'Beranda', 'sakral-media' ); ?></a>
		<?php
		$channels = array( 'daerah' => 'Daerah', 'pemerintahan' => 'Pemerintahan', 'hukum' => 'Hukum', 'ekonomi' => 'Ekonomi', 'pendidikan' => 'Pendidikan', 'olahraga' => 'Olahraga', 'budaya' => 'Budaya' );
		foreach ( $channels as $slug => $label ) :
			$term = get_term_by( 'slug', $slug, 'category' );
			$link = $term ? get_category_link( $term->term_id ) : add_query_arg( 'category_name', $slug, home_url( '/' ) );
			if ( is_wp_error( $link ) ) {
				continue;
			}
			?>
			<a href="<?php echo esc_url( $link ); ?>" <?php if ( is_category( $slug ) ) { echo 'aria-current="page"'; } ?>><?php echo esc_html( $label ); ?></a>
		<?php endforeach; ?>
		<?php $about_page = get_page_by_path( 'tentang-kami' ); ?>
		<details class="sm-nav-information <?php echo is_page( 'tentang-kami' ) || is_post_type_archive( 'sakral_member' ) || is_singular( 'sakral_member' ) ? 'is-current' : ''; ?>">
			<summary><?php esc_html_e( 'Informasi', 'sakral-media' ); ?> <span aria-hidden="true">▾</span></summary>
			<div class="sm-nav-dropdown">
				<a href="<?php echo esc_url( $about_page ? get_permalink( $about_page ) : home_url( '/tentang-kami/' ) ); ?>" <?php if ( is_page( 'tentang-kami' ) ) { echo 'aria-current="page"'; } ?>><?php esc_html_e( 'Tentang Kami', 'sakral-media' ); ?></a>
				<a href="<?php echo esc_url( get_post_type_archive_link( 'sakral_member' ) ?: home_url( '/tim-redaksi/' ) ); ?>" <?php if ( is_post_type_archive( 'sakral_member' ) || is_singular( 'sakral_member' ) ) { echo 'aria-current="page"'; } ?>><?php esc_html_e( 'Tim Redaksi', 'sakral-media' ); ?></a>
			</div>
		</details>
	</div>
</nav>
<div <?php generate_do_attr( 'page' ); ?>>
	<?php do_action( 'generate_inside_site_container' ); ?>
	<div <?php generate_do_attr( 'site-content' ); ?>>
		<?php do_action( 'generate_inside_container' ); ?>
