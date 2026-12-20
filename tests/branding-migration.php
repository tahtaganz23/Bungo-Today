<?php
/** Uji pemindahan meta tanpa menimpa nilai baru. */
if ( 'cli' !== PHP_SAPI ) {
	exit;
}
define( 'ABSPATH', __DIR__ );
function add_action( ...$args ) {}
function metadata_exists( $type, $id, $key ) { return array_key_exists( $key, $GLOBALS['data'][ $id ] ?? array() ); }
function get_post_meta( $id, $key, $single ) { return $GLOBALS['data'][ $id ][ $key ] ?? ''; }
function add_post_meta( $id, $key, $value, $unique ) { $GLOBALS['data'][ $id ][ $key ] = $value; }
function delete_post_meta( $id, $key ) { unset( $GLOBALS['data'][ $id ][ $key ] ); }
require dirname( __DIR__ ) . '/wp-content/plugins/sakral-media-core/includes/branding-migration.php';

$data = array(
	1 => array( '_bungotoday_photo_source' => 'Dokumentasi', '_bungotoday_views' => '12' ),
	2 => array( '_bungotoday_correction' => 'Lama', '_sakral_media_correction' => 'Baru' ),
);
if ( 'Dokumentasi' !== sakral_media_core_get_meta( 1, '_sakral_media_photo_source' ) ) {
	fwrite( STDERR, "Pembacaan meta lama gagal.\n" );
	exit( 1 );
}
sakral_media_core_migrate_post_meta( 1 );
sakral_media_core_migrate_post_meta( 2 );
sakral_media_core_migrate_post_meta( 1 );
if ( '12' !== $data[1]['_sakral_media_views'] || isset( $data[1]['_bungotoday_photo_source'] ) ||
	'Baru' !== $data[2]['_sakral_media_correction'] || isset( $data[2]['_bungotoday_correction'] ) ) {
	fwrite( STDERR, "Migrasi meta gagal.\n" );
	exit( 1 );
}
echo "Uji migrasi nama lolos.\n";
