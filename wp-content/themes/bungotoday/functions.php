<?php
/**
 * Fungsi tema anak BungoToday (GeneratePress child theme).
 *
 * GeneratePress otomatis memuat style.css tema anak setelah stylesheet induk.
 *
 * @package BungoToday
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Mendaftarkan lokasi menu tambahan dan dukungan tema anak.
 */
function bungotoday_theme_setup() {
	register_nav_menus(
		array(
			'footer' => __( 'Menu Footer', 'bungotoday' ),
		)
	);
}
add_action( 'after_setup_theme', 'bungotoday_theme_setup' );

/**
 * Mengatur default tata letak dan palet global GeneratePress untuk BungoToday.
 *
 * @param array $defaults Pengaturan bawaan GeneratePress.
 * @return array
 */
function bungotoday_option_defaults( $defaults ) {
	$defaults['hide_tagline']           = false;
	$defaults['container_width']        = '1200';
	$defaults['nav_position_setting']   = 'nav-below-header';
	$defaults['nav_search_modal']       = true;
	$defaults['back_to_top']            = 'enable';
	$defaults['content_layout_setting'] = 'separate-containers';

	$defaults['global_colors'] = array(
		array(
			'name'  => __( 'Contrast', 'bungotoday' ),
			'slug'  => 'contrast',
			'color' => '#111827',
		),
		array(
			'name'  => __( 'Contrast 2', 'bungotoday' ),
			'slug'  => 'contrast-2',
			'color' => '#4b5563',
		),
		array(
			'name'  => __( 'Contrast 3', 'bungotoday' ),
			'slug'  => 'contrast-3',
			'color' => '#9ca3af',
		),
		array(
			'name'  => __( 'Base', 'bungotoday' ),
			'slug'  => 'base',
			'color' => '#e5e7eb',
		),
		array(
			'name'  => __( 'Base 2', 'bungotoday' ),
			'slug'  => 'base-2',
			'color' => '#f8fafc',
		),
		array(
			'name'  => __( 'Base 3', 'bungotoday' ),
			'slug'  => 'base-3',
			'color' => '#ffffff',
		),
		array(
			'name'  => __( 'Accent', 'bungotoday' ),
			'slug'  => 'accent',
			'color' => '#b91c1c',
		),
	);

	return $defaults;
}
add_filter( 'generate_option_defaults', 'bungotoday_option_defaults' );

/**
 * Mengatur warna tema merah editorial pada komponen GeneratePress.
 *
 * @param array $defaults Pengaturan warna bawaan GeneratePress.
 * @return array
 */
function bungotoday_color_defaults( $defaults ) {
	$defaults['header_background_color']             = '#ffffff';
	$defaults['site_title_color']                    = '#111827';
	$defaults['site_tagline_color']                  = '#4b5563';
	$defaults['navigation_background_color']         = '#b91c1c';
	$defaults['navigation_text_color']               = '#ffffff';
	$defaults['navigation_background_hover_color']   = '#991b1b';
	$defaults['navigation_text_hover_color']         = '#ffffff';
	$defaults['navigation_background_current_color'] = '#991b1b';
	$defaults['navigation_text_current_color']       = '#ffffff';
	$defaults['subnavigation_background_color']      = '#ffffff';
	$defaults['subnavigation_text_color']            = '#111827';
	$defaults['subnavigation_background_hover_color'] = '#fef2f2';
	$defaults['subnavigation_text_hover_color']      = '#b91c1c';
	$defaults['footer_background_color']             = '#0f172a';
	$defaults['footer_text_color']                   = '#cbd5e1';
	$defaults['footer_link_color']                   = '#ffffff';
	$defaults['footer_link_hover_color']             = '#fca5a5';
	$defaults['form_button_background_color']        = '#b91c1c';
	$defaults['form_button_background_color_hover']  = '#991b1b';
	$defaults['back_to_top_background_color']        = '#b91c1c';
	$defaults['back_to_top_background_color_hover']  = '#991b1b';

	return $defaults;
}
add_filter( 'generate_color_option_defaults', 'bungotoday_color_defaults' );

/**
 * Menampilkan bilah info tanggal dan wilayah di atas header.
 */
function bungotoday_render_top_strip() {
	?>
	<div class="bt-topbar">
		<div class="grid-container bt-topbar-inner">
			<span class="bt-topbar-location">
				<span class="bt-topbar-dot" aria-hidden="true"></span>
				<?php echo esc_html__( 'Muara Bungo, Jambi', 'bungotoday' ); ?>
			</span>
			<span class="bt-topbar-date"><?php echo esc_html( date_i18n( 'l, j F Y' ) ); ?></span>
		</div>
	</div>
	<?php
}
add_action( 'generate_before_header', 'bungotoday_render_top_strip' );

/**
 * Menampilkan kotak pencarian ringkas di sisi kanan header untuk layar desktop.
 */
function bungotoday_render_header_search() {
	?>
	<div class="bt-header-search">
		<form role="search" method="get" class="bt-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<label class="screen-reader-text" for="bt-header-search-input">
				<?php esc_html_e( 'Cari berita', 'bungotoday' ); ?>
			</label>
			<input
				id="bt-header-search-input"
				type="search"
				class="bt-search-input"
				name="s"
				value="<?php echo esc_attr( get_search_query() ); ?>"
				placeholder="<?php esc_attr_e( 'Cari berita Muara Bungo...', 'bungotoday' ); ?>"
			/>
			<button type="submit" class="bt-search-submit">
				<?php esc_html_e( 'Cari', 'bungotoday' ); ?>
			</button>
		</form>
	</div>
	<?php
}
add_action( 'generate_after_header_content', 'bungotoday_render_header_search' );

/**
 * Menampilkan bagian footer redaksi 3 kolom sebelum baris hak cipta.
 */
function bungotoday_render_footer_columns() {
	$categories = get_categories(
		array(
			'orderby'    => 'term_id',
			'order'      => 'ASC',
			'hide_empty' => false,
			'number'     => 7,
		)
	);
	?>
	<section class="bt-footer-main" aria-label="<?php esc_attr_e( 'Informasi Portal Berita', 'bungotoday' ); ?>">
		<div class="grid-container bt-footer-grid">
			<div class="bt-footer-brand">
				<a class="bt-footer-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<span class="bt-footer-logo-mark" aria-hidden="true"></span>
					<span><?php echo esc_html( get_bloginfo( 'name' ) ); ?></span>
				</a>
				<p class="bt-footer-desc">
					<?php esc_html_e( 'Portal berita daerah Muara Bungo, Jambi. Menyajikan informasi cepat, akurat, dan tepercaya untuk warga.', 'bungotoday' ); ?>
				</p>
			</div>

			<div class="bt-footer-col">
				<h2 class="bt-footer-heading"><?php esc_html_e( 'Kanal Berita', 'bungotoday' ); ?></h2>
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
				<h2 class="bt-footer-heading"><?php esc_html_e( 'Redaksi & Informasi', 'bungotoday' ); ?></h2>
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
						<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Beranda', 'bungotoday' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/?s=' ) ); ?>"><?php esc_html_e( 'Pencarian Berita', 'bungotoday' ); ?></a></li>
					</ul>
					<?php
				}
				?>
			</div>
		</div>
	</section>
	<?php
}
add_action( 'generate_footer', 'bungotoday_render_footer_columns', 5 );

/**
 * Mengatur teks hak cipta footer BungoToday.
 *
 * @return string
 */
function bungotoday_copyright() {
	return sprintf(
		'<span class="copyright">&copy; %1$s %2$s</span> &middot; %3$s',
		esc_html( wp_date( 'Y' ) ),
		esc_html( get_bloginfo( 'name' ) ),
		esc_html__( 'Muara Bungo, Jambi', 'bungotoday' )
	);
}
add_filter( 'generate_copyright', 'bungotoday_copyright' );

/**
 * Menggunakan tata letak lebar penuh di beranda agar grid Berita Terbaru dan Terpopuler rapi.
 *
 * @param string $layout Tata letak sidebar GeneratePress.
 * @return string
 */
function bungotoday_home_sidebar_layout( $layout ) {
	if ( is_home() ) {
		return 'no-sidebar';
	}
	return $layout;
}
add_filter( 'generate_sidebar_layout', 'bungotoday_home_sidebar_layout' );

/**
 * Menggunakan tata letak lebar penuh pada halaman statis.
 *
 * @param string $layout Tata letak sidebar GeneratePress.
 * @return string
 */
function bungotoday_page_sidebar_layout( $layout ) {
	if ( is_page() ) {
		return 'no-sidebar';
	}

	return $layout;
}
add_filter( 'generate_sidebar_layout', 'bungotoday_page_sidebar_layout' );

/**
 * Mengurutkan arsip kategori, tag, dan hasil pencarian terbaru lebih dahulu.
 *
 * @param WP_Query $query Query WordPress saat ini.
 */
function bungotoday_order_public_listing_queries( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}

	if ( $query->is_category() || $query->is_tag() || $query->is_search() ) {
		$query->set( 'orderby', 'date' );
		$query->set( 'order', 'DESC' );
	}
}
add_action( 'pre_get_posts', 'bungotoday_order_public_listing_queries' );

/**
 * Mengambil kategori utama dari suatu artikel.
 *
 * @param int $post_id ID artikel.
 * @return WP_Term|null
 */
function bungotoday_get_primary_category( $post_id ) {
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
function bungotoday_render_post_thumb( $post_id, $size = 'medium_large' ) {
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
		<span>BT</span>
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
function bungotoday_get_short_excerpt( $post, $word_limit = 20 ) {
	$raw = has_excerpt( $post ) ? $post->post_excerpt : $post->post_content;
	return wp_trim_words( wp_strip_all_tags( strip_shortcodes( $raw ) ), $word_limit, '&hellip;' );
}
