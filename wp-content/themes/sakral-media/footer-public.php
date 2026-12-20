<?php
/** Footer publik dan tautan media sosial Sakral Media. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Ambil tautan akun dari menu media sosial WordPress. */
function sakral_media_social_links() {
	$locations = get_nav_menu_locations();
	$items     = empty( $locations['media-sosial'] ) ? array() : wp_get_nav_menu_items( $locations['media-sosial'] );
	$domains   = array(
		'facebook'  => array( 'facebook.com', 'fb.com' ),
		'instagram' => array( 'instagram.com' ),
		'youtube'   => array( 'youtube.com', 'youtu.be' ),
		'tiktok'    => array( 'tiktok.com' ),
		'whatsapp'  => array( 'whatsapp.com', 'wa.me' ),
	);
	$links = array();
	foreach ( $items ? $items : array() as $item ) {
		$parts = wp_parse_url( $item->url );
		if ( empty( $parts['host'] ) || empty( $parts['scheme'] ) || ! in_array( strtolower( $parts['scheme'] ), array( 'http', 'https' ), true ) ) {
			continue;
		}
		$host = strtolower( $parts['host'] );
		foreach ( $domains as $name => $hosts ) {
			foreach ( $hosts as $domain ) {
				if ( $host === $domain || substr( $host, -strlen( '.' . $domain ) ) === '.' . $domain ) {
					$links[ $name ] = esc_url_raw( $item->url, array( 'https', 'http' ) );
					break 2;
				}
			}
		}
	}
	return $links;
}

/** Tampilkan footer dengan menu bawaan WordPress. */
function sakral_media_public_footer() {
	$links   = sakral_media_social_links();
	$names   = array( 'facebook' => 'Facebook', 'instagram' => 'Instagram', 'youtube' => 'YouTube', 'tiktok' => 'TikTok', 'whatsapp' => 'WhatsApp' );
	$contact = apply_filters( 'sakral_media_footer_contact', array( 'email' => '', 'whatsapp' => '6289669146508', 'address' => 'Muara Bungo, Jambi' ) );
	$about   = get_page_by_path( 'tentang-kami' );
	$info_location = has_nav_menu( 'footer-info' ) ? 'footer-info' : ( has_nav_menu( 'footer' ) ? 'footer' : '' );
	$locations = get_nav_menu_locations();
	$info_items = $info_location && ! empty( $locations[ $info_location ] ) ? wp_get_nav_menu_items( $locations[ $info_location ] ) : array();
	$about_in_menu = false;
	foreach ( $info_items ? $info_items : array() as $item ) {
		if ( $about && ( ( 'post_type' === $item->type && (int) $item->object_id === (int) $about->ID ) || untrailingslashit( $item->url ) === untrailingslashit( get_permalink( $about ) ) ) ) {
			$about_in_menu = true;
		}
	}
	?>
	<div class="sm-footer">
		<div class="sm-footer-main">
			<section class="sm-footer-brand">
				<a class="sm-footer-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">Sakral<span> Media</span></a>
				<p><?php esc_html_e( 'Kabar terbaru dari Muara Bungo dan sekitarnya, ditulis jelas dan diperiksa sebelum terbit.', 'sakral-media' ); ?></p>
				<ul class="sm-footer-social" aria-label="<?php esc_attr_e( 'Media sosial', 'sakral-media' ); ?>">
					<?php foreach ( $names as $name => $label ) : ?>
						<li>
							<?php if ( ! empty( $links[ $name ] ) ) : ?>
								<a href="<?php echo esc_url( $links[ $name ] ); ?>" aria-label="<?php echo esc_attr( $label ); ?>" title="<?php echo esc_attr( $label ); ?>" target="_blank" rel="noopener noreferrer"><?php sakral_media_social_icon( $name ); ?></a>
							<?php else : ?>
								<span class="sm-social-unavailable" title="<?php echo esc_attr( $label ); ?>"><?php sakral_media_social_icon( $name ); ?><span class="screen-reader-text"><?php echo esc_html( $label ); ?></span></span>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>
			</section>
			<nav aria-label="<?php esc_attr_e( 'Kategori berita', 'sakral-media' ); ?>">
				<h2><?php esc_html_e( 'Kategori', 'sakral-media' ); ?></h2>
				<?php if ( has_nav_menu( 'footer-kategori' ) ) : ?>
					<?php wp_nav_menu( array( 'theme_location' => 'footer-kategori', 'container' => false, 'menu_class' => 'sm-footer-links', 'depth' => 1, 'fallback_cb' => false ) ); ?>
				<?php else : ?>
					<ul class="sm-footer-links">
						<?php foreach ( array( 'daerah', 'pemerintahan', 'hukum', 'ekonomi', 'pendidikan', 'olahraga', 'budaya' ) as $slug ) : ?>
							<?php $term = get_term_by( 'slug', $slug, 'category' ); ?>
							<?php if ( $term ) : ?>
								<?php $url = get_category_link( $term->term_id ); ?>
								<?php if ( ! is_wp_error( $url ) ) : ?><li><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $term->name ); ?></a></li><?php endif; ?>
							<?php endif; ?>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</nav>
			<nav aria-label="<?php esc_attr_e( 'Informasi', 'sakral-media' ); ?>">
				<h2><?php esc_html_e( 'Informasi', 'sakral-media' ); ?></h2>
				<?php if ( $info_location ) : ?>
					<?php wp_nav_menu( array( 'theme_location' => $info_location, 'container' => false, 'menu_class' => 'sm-footer-links', 'depth' => 1, 'fallback_cb' => false ) ); ?>
					<?php if ( $about && 'publish' === $about->post_status && ! $about_in_menu ) : ?>
						<ul class="sm-footer-links"><li><a href="<?php echo esc_url( get_permalink( $about ) ); ?>"><?php esc_html_e( 'Tentang Kami', 'sakral-media' ); ?></a></li></ul>
					<?php endif; ?>
				<?php else : ?>
					<ul class="sm-footer-links">
						<?php foreach ( array( 'tentang-kami' => 'Tentang Kami', 'redaksi' => 'Redaksi', 'kontak' => 'Kontak', 'pedoman-media-siber' => 'Pedoman Media Siber' ) as $slug => $label ) : ?>
							<?php $page = get_page_by_path( $slug ); ?>
							<?php if ( $page && 'publish' === $page->post_status && ( ! function_exists( 'sakral_media_core_is_legacy_panel' ) || ! sakral_media_core_is_legacy_panel( $page->ID ) ) ) : ?>
								<li><a href="<?php echo esc_url( get_permalink( $page ) ); ?>"><?php echo esc_html( $label ); ?></a></li>
							<?php endif; ?>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</nav>
			<section class="sm-footer-contact">
				<h2><?php esc_html_e( 'Hubungi redaksi', 'sakral-media' ); ?></h2>
				<ul class="sm-footer-links">
					<?php if ( ! empty( $contact['email'] ) && is_email( $contact['email'] ) ) : ?>
						<li><b>Email</b><a href="<?php echo esc_url( 'mailto:' . sanitize_email( $contact['email'] ) ); ?>"><?php echo esc_html( $contact['email'] ); ?></a></li>
					<?php endif; ?>
					<?php $whatsapp = preg_replace( '/\D+/', '', $contact['whatsapp'] ?? '' ); ?>
					<?php if ( $whatsapp ) : ?>
						<li><b>WhatsApp</b><a href="<?php echo esc_url( 'https://wa.me/' . $whatsapp ); ?>"><?php echo esc_html( preg_replace( '/^62(\d{3})(\d{4})(\d{4})$/', '+62 $1-$2-$3', '+' === substr( $whatsapp, 0, 1 ) ? substr( $whatsapp, 1 ) : $whatsapp ) ?: '+' . $whatsapp ); ?></a></li>
					<?php elseif ( ! empty( $links['whatsapp'] ) ) : ?>
						<li><b>WhatsApp</b><a href="<?php echo esc_url( $links['whatsapp'] ); ?>"><?php esc_html_e( 'Hubungi via WhatsApp', 'sakral-media' ); ?></a></li>
					<?php endif; ?>
					<?php if ( ! empty( $contact['address'] ) ) : ?>
						<li><b><?php esc_html_e( 'Alamat', 'sakral-media' ); ?></b><span><?php echo esc_html( $contact['address'] ); ?></span></li>
					<?php endif; ?>
				</ul>
				<?php if ( ! empty( $contact['email'] ) && is_email( $contact['email'] ) ) : ?>
					<p class="sm-footer-note"><?php esc_html_e( 'Punya koreksi atau hak jawab atas sebuah berita? Kirim ke email redaksi.', 'sakral-media' ); ?></p>
				<?php endif; ?>
			</section>
		</div>
		<div class="sm-footer-bar">
			<div class="sm-footer-bar-inner">
				<span>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> Sakral Media. <?php esc_html_e( 'Seluruh hak cipta dilindungi.', 'sakral-media' ); ?></span>
				<?php if ( has_nav_menu( 'footer-legal' ) ) : ?>
					<?php wp_nav_menu( array( 'theme_location' => 'footer-legal', 'container' => false, 'menu_class' => 'sm-footer-legal', 'depth' => 1, 'fallback_cb' => false ) ); ?>
				<?php elseif ( get_privacy_policy_url() ) : ?>
					<a href="<?php echo esc_url( get_privacy_policy_url() ); ?>"><?php esc_html_e( 'Kebijakan Privasi', 'sakral-media' ); ?></a>
				<?php endif; ?>
				<a class="sm-footer-top" href="#top"><?php esc_html_e( 'Kembali ke atas', 'sakral-media' ); ?> &uarr;</a>
			</div>
		</div>
	</div>
	<?php
}
add_action( 'generate_footer', 'sakral_media_public_footer', 10 );
