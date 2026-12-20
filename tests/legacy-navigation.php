<?php
/** Uji mandiri untuk pengenalan halaman panel lama. */
if ( 'cli' !== PHP_SAPI ) {
	exit;
}

define( 'ABSPATH', __DIR__ );
function add_action( ...$args ) {}
function add_filter( ...$args ) {}
function get_post( $id ) { return $GLOBALS['pages'][ $id ] ?? null; }
function get_posts( $args ) { return array( 1, 2, 3 ); }

require dirname( __DIR__ ) . '/wp-content/plugins/sakral-media-core/includes/legacy-navigation.php';

$pages = array(
	1 => (object) array( 'post_type' => 'page', 'post_content' => '[sakral_media_login]' ),
	2 => (object) array( 'post_type' => 'page', 'post_content' => '[sakral_media_workspace /]' ),
	3 => (object) array( 'post_type' => 'page', 'post_content' => 'Halaman biasa' ),
	4 => (object) array( 'post_type' => 'post', 'post_content' => '[sakral_media_login]' ),
);

if ( ! sakral_media_core_is_legacy_panel( 1 ) || ! sakral_media_core_is_legacy_panel( 2 ) ||
	sakral_media_core_is_legacy_panel( 3 ) || sakral_media_core_is_legacy_panel( 4 ) ||
	array( 1, 2 ) !== sakral_media_core_exclude_legacy_pages( array() ) ) {
	fwrite( STDERR, "Uji navigasi lama gagal.\n" );
	exit( 1 );
}

$items = array(
	(object) array( 'type' => 'post_type', 'object' => 'page', 'object_id' => 1 ),
	(object) array( 'type' => 'post_type', 'object' => 'page', 'object_id' => 3 ),
);
if ( 1 !== count( sakral_media_core_hide_legacy_panel_menu( $items ) ) ) {
	fwrite( STDERR, "Uji menu gagal.\n" );
	exit( 1 );
}
echo "Uji navigasi lama lolos.\n";
