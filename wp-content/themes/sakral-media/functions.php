<?php
/**
 * Fungsi tema anak Sakral Media (GeneratePress child theme).
 *
 * GeneratePress otomatis memuat style.css tema anak setelah stylesheet induk.
 *
 * @package Sakral Media
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_stylesheet_directory() . '/social-icons.php';

/**
 * Mendaftarkan lokasi menu tambahan dan dukungan tema anak.
 */
function sakral_media_theme_setup() {
	register_nav_menus(
		array(
			'footer'          => __( 'Menu Footer', 'sakral-media' ),
			'footer-kategori' => __( 'Footer: Kategori', 'sakral-media' ),
			'footer-info'     => __( 'Footer: Informasi', 'sakral-media' ),
			'footer-legal'    => __( 'Footer: Baris bawah', 'sakral-media' ),
			'media-sosial'    => __( 'Media sosial', 'sakral-media' ),
		)
	);
}
add_action( 'after_setup_theme', 'sakral_media_theme_setup' );

/** Area widget iklan pada beranda. */
function sakral_media_register_ad_widget() {
	register_sidebar(
		array(
			'name'          => __( 'Iklan Beranda', 'sakral-media' ),
			'id'            => 'sakral-iklan-beranda',
			'description'   => __( 'Banner iklan di samping berita Terpopuler pada beranda.', 'sakral-media' ),
			'before_widget' => '<div class="sm-ad-widget">',
			'after_widget'  => '</div>',
			'before_title'  => '<h3 class="sm-ad-widget-title">',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', 'sakral_media_register_ad_widget' );

/** Baca meta artikel, termasuk data lama yang belum dimigrasikan. */
function sakral_media_get_meta( $post_id, $key ) {
	return function_exists( 'sakral_media_core_get_meta' )
		? sakral_media_core_get_meta( $post_id, $key )
		: get_post_meta( $post_id, $key, true );
}

/** Muat gaya publik Sakral Media setelah gaya tema. */
function sakral_media_enqueue_public_style() {
	$file = get_stylesheet_directory() . '/assets/public.css';
	wp_enqueue_style( 'sakral-media-public', get_stylesheet_directory_uri() . '/assets/public.css', array(), (string) filemtime( $file ) );
	$script = get_stylesheet_directory() . '/assets/public-nav.js';
	wp_enqueue_script( 'sakral-media-public-nav', get_stylesheet_directory_uri() . '/assets/public-nav.js', array(), (string) filemtime( $script ), true );
}
add_action( 'wp_enqueue_scripts', 'sakral_media_enqueue_public_style', 100 );

/** Gunakan footer publik sederhana sesuai referensi. */
function sakral_media_setup_public_footer() {
	remove_action( 'generate_footer', 'sakral_media_render_footer_columns', 5 );
	remove_action( 'generate_footer', 'generate_construct_footer_widgets', 5 );
	remove_action( 'generate_footer', 'generate_construct_footer', 10 );
}
add_action( 'after_setup_theme', 'sakral_media_setup_public_footer', 20 );

require_once get_stylesheet_directory() . '/footer-public.php';

/**
 * Mengatur default tata letak dan palet global GeneratePress untuk Sakral Media.
 *
 * @param array $defaults Pengaturan bawaan GeneratePress.
 * @return array
 */
function sakral_media_option_defaults( $defaults ) {
	$defaults['hide_tagline']           = false;
	$defaults['container_width']        = '1200';
	$defaults['nav_position_setting']   = 'nav-below-header';
	$defaults['nav_search_modal']       = true;
	$defaults['back_to_top']            = 'enable';
	$defaults['content_layout_setting'] = 'separate-containers';

	$defaults['global_colors'] = array(
		array(
			'name'  => __( 'Contrast', 'sakral-media' ),
			'slug'  => 'contrast',
			'color' => '#1a1a1a',
		),
		array(
			'name'  => __( 'Contrast 2', 'sakral-media' ),
			'slug'  => 'contrast-2',
			'color' => '#535e5d',
		),
		array(
			'name'  => __( 'Contrast 3', 'sakral-media' ),
			'slug'  => 'contrast-3',
			'color' => '#a9b2b1',
		),
		array(
			'name'  => __( 'Base', 'sakral-media' ),
			'slug'  => 'base',
			'color' => '#cbd1d0',
		),
		array(
			'name'  => __( 'Base 2', 'sakral-media' ),
			'slug'  => 'base-2',
			'color' => '#f2f2f2',
		),
		array(
			'name'  => __( 'Base 3', 'sakral-media' ),
			'slug'  => 'base-3',
			'color' => '#ffffff',
		),
		array(
			'name'  => __( 'Accent', 'sakral-media' ),
			'slug'  => 'accent',
			'color' => '#d82c2c',
		),
	);

	return $defaults;
}
add_filter( 'generate_option_defaults', 'sakral_media_option_defaults' );

/**
 * Mengatur warna tema merah editorial pada komponen GeneratePress.
 *
 * @param array $defaults Pengaturan warna bawaan GeneratePress.
 * @return array
 */
function sakral_media_color_defaults( $defaults ) {
	$defaults['header_background_color']             = '#1a1a1a';
	$defaults['site_title_color']                    = '#ffffff';
	$defaults['site_tagline_color']                  = '#d0d7d6';
	$defaults['navigation_background_color']         = '#ffffff';
	$defaults['navigation_text_color']               = '#1a1a1a';
	$defaults['navigation_background_hover_color']   = '#f2f2f2';
	$defaults['navigation_text_hover_color']         = '#0033a0';
	$defaults['navigation_background_current_color'] = '#f2f2f2';
	$defaults['navigation_text_current_color']       = '#0033a0';
	$defaults['subnavigation_background_color']      = '#ffffff';
	$defaults['subnavigation_text_color']            = '#111827';
	$defaults['subnavigation_background_hover_color'] = '#fef2f2';
	$defaults['subnavigation_text_hover_color']      = '#b91c1c';
	$defaults['footer_background_color']             = '#1a1a1a';
	$defaults['footer_text_color']                   = '#d0d7d6';
	$defaults['footer_link_color']                   = '#ffffff';
	$defaults['footer_link_hover_color']             = '#fca5a5';
	$defaults['form_button_background_color']        = '#b91c1c';
	$defaults['form_button_background_color_hover']  = '#991b1b';
	$defaults['back_to_top_background_color']        = '#b91c1c';
	$defaults['back_to_top_background_color_hover']  = '#991b1b';

	return $defaults;
}
add_filter( 'generate_color_option_defaults', 'sakral_media_color_defaults' );

/**
 * Menampilkan bilah info tanggal dan wilayah di atas header.
 */
function sakral_media_render_top_strip() {
	?>
	<div class="bt-topbar">
		<div class="grid-container bt-topbar-inner">
			<span class="bt-topbar-location">
				<span class="bt-topbar-dot" aria-hidden="true"></span>
				<?php echo esc_html__( 'Muara Bungo, Jambi', 'sakral-media' ); ?>
			</span>
			<span class="bt-topbar-date"><?php echo esc_html( date_i18n( 'l, j F Y' ) ); ?></span>
		</div>
	</div>
	<?php
}
add_action( 'generate_before_header', 'sakral_media_render_top_strip' );

/**
 * Menampilkan kotak pencarian ringkas di sisi kanan header untuk layar desktop.
 */
function sakral_media_render_header_search() {
	?>
	<div class="bt-header-search">
		<form role="search" method="get" class="bt-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<label class="screen-reader-text" for="bt-header-search-input">
				<?php esc_html_e( 'Cari berita', 'sakral-media' ); ?>
			</label>
			<input
				id="bt-header-search-input"
				type="search"
				class="bt-search-input"
				name="s"
				value="<?php echo esc_attr( get_search_query() ); ?>"
				placeholder="<?php esc_attr_e( 'Cari berita Muara Bungo...', 'sakral-media' ); ?>"
			/>
			<button type="submit" class="bt-search-submit">
				<?php esc_html_e( 'Cari', 'sakral-media' ); ?>
			</button>
		</form>
	</div>
	<?php
}
add_action( 'generate_after_header_content', 'sakral_media_render_header_search' );

/**
 * Menampilkan bagian footer redaksi 3 kolom sebelum baris hak cipta.
 */
function sakral_media_render_footer_columns() {
	$categories = get_categories(
		array(
			'orderby'    => 'term_id',
			'order'      => 'ASC',
			'hide_empty' => false,
			'number'     => 7,
		)
	);
	?>
	<section class="bt-footer-main" aria-label="<?php esc_attr_e( 'Informasi Portal Berita', 'sakral-media' ); ?>">
		<div class="grid-container bt-footer-grid">
			<div class="bt-footer-brand">
				<a class="bt-footer-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<span class="bt-footer-logo-mark" aria-hidden="true"></span>
					<span><?php echo esc_html( get_bloginfo( 'name' ) ); ?></span>
				</a>
				<p class="bt-footer-desc">
					<?php esc_html_e( 'Portal berita daerah Muara Bungo, Jambi. Menyajikan informasi cepat, akurat, dan tepercaya untuk warga.', 'sakral-media' ); ?>
				</p>
			</div>

			<div class="bt-footer-col">
				<h2 class="bt-footer-heading"><?php esc_html_e( 'Kanal Berita', 'sakral-media' ); ?></h2>
				<?php if ( ! empty( $categories ) ) : ?>
					<ul class="bt-footer-links bt-footer-links--two-col">
						<?php foreach ( $categories as $category ) : ?>
							<li>
								<a href="<?php echo esc_url( get_category_link( $category->term_id ) ); ?>">
									<?php echo esc_html( $category->name ); ?>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>

			<div class="bt-footer-col">
				<h2 class="bt-footer-heading"><?php esc_html_e( 'Redaksi & Informasi', 'sakral-media' ); ?></h2>
				<?php
				if ( has_nav_menu( 'footer' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'footer',
							'container'      => false,
							'menu_class'     => 'bt-footer-links',
							'depth'          => 1,
						)
					);
				} else {
					?>
					<ul class="bt-footer-links">
						<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Beranda', 'sakral-media' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/?s=' ) ); ?>"><?php esc_html_e( 'Pencarian Berita', 'sakral-media' ); ?></a></li>
					</ul>
					<?php
				}
				?>
			</div>
		</div>
	</section>
	<?php
}
add_action( 'generate_footer', 'sakral_media_render_footer_columns', 5 );

/**
 * Mengatur teks hak cipta footer Sakral Media.
 *
 * @return string
 */
function sakral_media_copyright() {
	return sprintf(
		'<span class="copyright">&copy; %1$s %2$s</span> &middot; %3$s',
		esc_html( wp_date( 'Y' ) ),
		esc_html( get_bloginfo( 'name' ) ),
		esc_html__( 'Muara Bungo, Jambi', 'sakral-media' )
	);
}
add_filter( 'generate_copyright', 'sakral_media_copyright' );

/**
 * Menggunakan tata letak lebar penuh di beranda agar grid Berita Terbaru dan Terpopuler rapi.
 *
 * @param string $layout Tata letak sidebar GeneratePress.
 * @return string
 */
function sakral_media_home_sidebar_layout( $layout ) {
	if ( is_home() ) {
		return 'no-sidebar';
	}
	return $layout;
}
add_filter( 'generate_sidebar_layout', 'sakral_media_home_sidebar_layout' );

/**
 * Menggunakan tata letak lebar penuh pada halaman statis.
 *
 * @param string $layout Tata letak sidebar GeneratePress.
 * @return string
 */
function sakral_media_page_sidebar_layout( $layout ) {
	if ( is_page() ) {
		return 'no-sidebar';
	}

	return $layout;
}
add_filter( 'generate_sidebar_layout', 'sakral_media_page_sidebar_layout' );

/**
 * Mengurutkan arsip kategori, tag, dan hasil pencarian terbaru lebih dahulu.
 *
 * @param WP_Query $query Query WordPress saat ini.
 */
function sakral_media_order_public_listing_queries( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}

	if ( $query->is_category() || $query->is_tag() || $query->is_search() ) {
		$query->set( 'orderby', 'date' );
		$query->set( 'order', 'DESC' );
	}
}
add_action( 'pre_get_posts', 'sakral_media_order_public_listing_queries' );

/**
 * Mengambil kategori utama dari suatu artikel.
 *
 * @param int $post_id ID artikel.
 * @return WP_Term|null
 */
function sakral_media_get_primary_category( $post_id ) {
	$categories = get_the_category( $post_id );
	if ( empty( $categories ) || is_wp_error( $categories ) ) {
		return null;
	}
	return $categories[0];
}

/**
 * Menampilkan gambar unggulan artikel atau placeholder rapi jika belum ada gambar.
 *
 * @param int    $post_id ID artikel.
 * @param string $size    Ukuran gambar WordPress.
 */
function sakral_media_render_post_thumb( $post_id, $size = 'medium_large' ) {
	if ( has_post_thumbnail( $post_id ) ) {
		echo get_the_post_thumbnail(
			$post_id,
			$size,
			array(
				'class'   => 'bt-card-img',
				'loading' => 'lazy',
			)
		);
		return;
	}
	?>
	<span class="bt-thumb-placeholder" aria-hidden="true">
		<span>SM</span>
	</span>
	<?php
}

/**
 * Mengambil ringkasan singkat artikel yang aman ditampilkan di kartu beranda.
 *
 * @param WP_Post $post       Objek artikel.
 * @param int     $word_limit Batas jumlah kata.
 * @return string
 */
function sakral_media_get_short_excerpt( $post, $word_limit = 20 ) {
	$raw = has_excerpt( $post ) ? $post->post_excerpt : $post->post_content;
	return wp_trim_words( wp_strip_all_tags( strip_shortcodes( $raw ) ), $word_limit, '&hellip;' );
}
