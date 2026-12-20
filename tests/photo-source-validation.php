<?php
/** Uji regresi mandiri untuk validasi sumber foto. Jalankan dengan PHP CLI. */
if ( 'cli' !== PHP_SAPI ) {
	exit;
}

define( 'ABSPATH', __DIR__ );
define( 'REST_REQUEST', true );
define( 'MINUTE_IN_SECONDS', 60 );

class WP_Error {
	public function __construct( public $code, public $message, public $data = array() ) {}
}
class Test_Request {
	public function __construct( private $params ) {}
	public function get_param( $key ) { return $this->params[ $key ] ?? null; }
}
function add_action( ...$args ) {}
function add_filter( ...$args ) {}
function register_post_meta( $type, $key, $args ) { $GLOBALS['registered_meta'] = $args; }
function absint( $v ) { return abs( (int) $v ); }
function __( $v, $domain = '' ) { return $v; }
function is_wp_error( $v ) { return $v instanceof WP_Error; }
function sanitize_text_field( $v ) { return trim( strip_tags( (string) $v ) ); }
function current_user_can( $cap, ...$args ) { return $GLOBALS['authorized'] ?? true; }
function get_post_thumbnail_id( $id ) { return $GLOBALS['thumbnails'][ $id ] ?? 0; }
function get_post_type( $id ) { return in_array( $id, array( 10, 11 ), true ) ? 'attachment' : 'post'; }
function get_post_mime_type( $id ) { return 'image/jpeg'; }
function parse_blocks( $content ) { return array(); }
function get_post_meta( $id, $key, $single ) { return $GLOBALS['meta'][ $id ][ $key ] ?? ''; }
function metadata_exists( $type, $id, $key ) { return array_key_exists( $key, $GLOBALS['meta'][ $id ] ?? array() ); }
function wp_unslash( $v ) { return $v; }
function wp_verify_nonce( $v, $action ) { return 'valid' === $v; }
function get_current_user_id() { return 1; }
function set_transient( ...$args ) { $GLOBALS['error_notice'] = $args[1]; }

require dirname( __DIR__ ) . '/wp-content/plugins/sakral-media-core/includes/branding-migration.php';
require dirname( __DIR__ ) . '/wp-content/plugins/sakral-media-core/includes/media.php';

function expect_test( $condition, $message ) {
	if ( ! $condition ) {
		fwrite( STDERR, "GAGAL: $message\n" );
		exit( 1 );
	}
}

sakral_media_core_register_photo_source_meta();
expect_test( ! empty( $registered_meta['show_in_rest'] ), 'meta tersedia melalui REST' );
$thumbnails = array( 5 => 10 );
$meta = array( 10 => array( '_wp_attachment_image_alt' => 'Jalan di Muara Bungo' ) );
$post = (object) array( 'ID' => 5, 'post_status' => 'publish', 'post_content' => 'Berita' );
$request = new Test_Request( array( 'id' => 5, 'meta' => array( '_sakral_media_photo_source' => ' Dokumentasi Redaksi ' ) ) );
expect_test( $post === sakral_media_core_validate_rest_article_media( $post, $request ), 'sumber baru diterima' );
$data = array( 'post_type' => 'post', 'post_status' => 'publish', 'post_content' => 'Berita' );
expect_test( 'publish' === sakral_media_core_require_article_image_metadata( $data, array( 'ID' => 5 ) )['post_status'], 'penyimpanan REST tidak diturunkan ke draf' );
expect_test( null === sakral_media_core_rest_media_context(), 'konteks sudah dibersihkan' );
$new_post = (object) array( 'post_status' => 'future', 'post_content' => 'Berita' );
$new_request = new Test_Request( array( 'featured_media' => 10, 'meta' => array( '_sakral_media_photo_source' => 'Foto Redaksi' ) ) );
expect_test( $new_post === sakral_media_core_validate_rest_article_media( $new_post, $new_request ), 'artikel REST baru menerima sumber dan gambar' );
$future = array_merge( $data, array( 'post_status' => 'future' ) );
expect_test( 'future' === sakral_media_core_require_article_image_metadata( $future, array() )['post_status'], 'jadwal REST menerima gambar baru' );

$missing = sakral_media_core_validate_rest_article_media( $post, new Test_Request( array( 'id' => 5 ) ) );
expect_test( is_wp_error( $missing ) && 400 === $missing->data['status'], 'sumber kosong ditolak' );
$authorized = false;
$denied = sakral_media_core_validate_rest_article_media( $post, $request );
expect_test( is_wp_error( $denied ) && 403 === $denied->data['status'], 'perubahan tanpa izin ditolak' );
$authorized = true;
unset( $meta[10]['_wp_attachment_image_alt'] );
$alt = sakral_media_core_validate_rest_article_media( $post, $request );
expect_test( is_wp_error( $alt ) && str_contains( $alt->message, 'alternatif' ), 'teks alternatif tetap wajib' );
$meta[10]['_wp_attachment_image_alt'] = 'Jalan';
$meta[5]['_sakral_media_photo_source'] = 'Sumber tersimpan';
expect_test( $post === sakral_media_core_validate_rest_article_media( $post, new Test_Request( array( 'id' => 5 ) ) ), 'sumber tersimpan diterima' );
sakral_media_core_rest_media_context( null, true );
$meta[5] = array();
$_POST = array( 'sakral_media_photo_source' => 'Dokumentasi', 'sakral_media_photo_source_nonce' => 'valid' );
expect_test( 'publish' === sakral_media_core_require_article_image_metadata( $data, array( 'ID' => 5 ) )['post_status'], 'editor klasik menerima nonce valid' );
$_POST['sakral_media_photo_source_nonce'] = 'invalid';
expect_test( 'draft' === sakral_media_core_require_article_image_metadata( $data, array( 'ID' => 5 ) )['post_status'], 'nonce tidak valid ditolak' );
$_POST = array();
$thumbnails = array();
expect_test( $post === sakral_media_core_validate_rest_article_media( $post, new Test_Request( array( 'id' => 5 ) ) ), 'artikel tanpa foto tetap dapat terbit' );
echo "Semua uji validasi sumber foto lolos.\n";
