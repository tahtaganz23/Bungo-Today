<?php
/** Uji pemilihan tautan media sosial footer. */
if ( 'cli' !== PHP_SAPI ) {
	exit;
}
define( 'ABSPATH', __DIR__ );
function add_action( ...$args ) {}
function get_nav_menu_locations() { return array( 'media-sosial' => 1 ); }
function wp_get_nav_menu_items( $id ) {
	return array_map( static function ( $url ) { return (object) array( 'url' => $url ); }, array(
		'https://www.facebook.com/sakralmedia',
		'https://instagram.com/sakralmedia',
		'https://youtube.com/@sakralmedia',
		'https://tiktok.com/@sakralmedia',
		'https://wa.me/628123456789',
		'https://x.com/sakralmedia',
		'https://facebook.com.example.org/fake',
		'javascript:alert(1)',
	) );
}
function wp_parse_url( $url ) { return parse_url( $url ); }
function esc_url_raw( $url, $protocols ) { return $url; }
require dirname( __DIR__ ) . '/wp-content/themes/sakral-media/footer-public.php';
$links = sakral_media_social_links();
if ( array_keys( $links ) !== array( 'facebook', 'instagram', 'youtube', 'tiktok', 'whatsapp' ) ||
	'https://www.facebook.com/sakralmedia' !== $links['facebook'] ) {
	fwrite( STDERR, "Uji tautan sosial gagal.\n" );
	exit( 1 );
}
echo "Uji tautan sosial lolos.\n";
