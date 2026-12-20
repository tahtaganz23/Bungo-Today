<?php
/**
 * Pengelolaan gambar untuk berita Sakral Media.
 *
 * @package Sakral Media_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Mengompres gambar raster yang didukung setelah WordPress menerimanya.
 * File GIF dan format lain dibiarkan apa adanya.
 *
 * @param array $upload Informasi file hasil unggah.
 * @return array
 */
function sakral_media_core_compress_uploaded_image( $upload ) {
	if ( ! empty( $upload['error'] ) || empty( $upload['file'] ) || ! is_file( $upload['file'] ) ) {
		return $upload;
	}

	$mime = wp_check_filetype( $upload['file'] )['type'];
	if ( ! in_array( $mime, array( 'image/jpeg', 'image/png', 'image/webp' ), true ) ) {
		return $upload;
	}

	$original_size = filesize( $upload['file'] );
	$editor        = wp_get_image_editor( $upload['file'] );
	if ( is_wp_error( $editor ) || ! method_exists( $editor, 'set_quality' ) ) {
		return $upload;
	}

	$editor->set_quality( 82 );
	$temp_file = wp_tempnam( 'sakral_media-image-' );
	if ( ! $temp_file ) {
		return $upload;
	}

	$result = $editor->save( $temp_file, $mime );
	if ( ! is_wp_error( $result ) && ! empty( $result['path'] ) && is_file( $result['path'] ) ) {
		$compressed_size = filesize( $result['path'] );
		if ( false !== $compressed_size && false !== $original_size && $compressed_size < $original_size ) {
			// Copy keeps the existing upload path stable on Windows and Unix.
			copy( $result['path'], $upload['file'] ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
		}
		if ( $result['path'] !== $temp_file && is_file( $result['path'] ) ) {
			wp_delete_file( $result['path'] );
		}
	}

	wp_delete_file( $temp_file );
	return $upload;
}
add_filter( 'wp_handle_upload', 'sakral_media_core_compress_uploaded_image', 10, 1 );

/**
 * Menetapkan kualitas untuk ukuran gambar turunan yang dibuat WordPress.
 *
 * @param int    $quality Kualitas bawaan.
 * @param string $mime_type Jenis MIME gambar.
 * @return int
 */
function sakral_media_core_image_output_quality( $quality, $mime_type ) {
	if ( in_array( $mime_type, array( 'image/jpeg', 'image/png', 'image/webp' ), true ) ) {
		return 82;
	}
	return $quality;
}
add_filter( 'wp_editor_set_quality', 'sakral_media_core_image_output_quality', 10, 2 );

/** Daftarkan sumber foto agar editor blok dapat menyimpannya melalui REST. */
function sakral_media_core_register_photo_source_meta() {
	register_post_meta(
		'post',
		'_sakral_media_photo_source',
		array(
			'type'              => 'string',
			'single'            => true,
			'default'           => '',
			'show_in_rest'      => array( 'schema' => array( 'type' => 'string', 'maxLength' => 255 ) ),
			'sanitize_callback' => 'sanitize_text_field',
			'auth_callback'     => static function ( $allowed, $meta_key, $post_id ) {
				return current_user_can( 'edit_post', $post_id );
			},
		)
	);
}
add_action( 'init', 'sakral_media_core_register_photo_source_meta' );

/** Muat sinkronisasi hanya pada editor blok artikel. */
function sakral_media_core_enqueue_photo_source_editor() {
	$screen = get_current_screen();
	if ( ! $screen || 'post' !== $screen->post_type || ! $screen->is_block_editor() || ! current_user_can( 'edit_posts' ) ) {
		return;
	}

	$file = dirname( __DIR__ ) . '/assets/editor-photo-source.js';
	wp_enqueue_script(
		'sakral-media-photo-source',
		plugins_url( 'assets/editor-photo-source.js', dirname( __DIR__ ) . '/sakralmedia.php' ),
		array( 'wp-data', 'wp-dom-ready', 'wp-edit-post' ),
		(string) filemtime( $file ),
		true
	);
}
add_action( 'enqueue_block_editor_assets', 'sakral_media_core_enqueue_photo_source_editor' );

/** Simpan hasil validasi REST selama penyimpanan artikel pada permintaan ini. */
function sakral_media_core_rest_media_context( $context = null, $reset = false ) {
	static $stored = null;
	if ( $reset || null !== $context ) {
		$stored = $context;
	}
	return $stored;
}

/** Bersihkan konteks setelah setiap permintaan REST, termasuk permintaan batch. */
function sakral_media_core_clear_rest_media_context( $response ) {
	sakral_media_core_rest_media_context( null, true );
	return $response;
}
add_filter( 'rest_request_after_callbacks', 'sakral_media_core_clear_rest_media_context' );

/**
 * Mengumpulkan ID lampiran gambar yang digunakan di gambar unggulan dan isi artikel.
 *
 * @param int    $post_id ID artikel.
 * @param string $content Isi artikel.
 * @return int[]
 */
function sakral_media_core_get_used_image_ids( $post_id, $content, $extra_image_ids = array(), $thumbnail_override = null ) {
	$image_ids = array();
	$thumbnail = null === $thumbnail_override ? ( $post_id ? get_post_thumbnail_id( $post_id ) : 0 ) : absint( $thumbnail_override );
	if ( $thumbnail ) {
		$image_ids[] = (int) $thumbnail;
	}
	$image_ids = array_merge( $image_ids, array_map( 'absint', $extra_image_ids ) );

	if ( function_exists( 'parse_blocks' ) ) {
		$collect_block_images = static function ( $blocks ) use ( &$collect_block_images, &$image_ids ) {
			foreach ( $blocks as $block ) {
				if ( 'core/image' === $block['blockName'] && ! empty( $block['attrs']['id'] ) ) {
					$image_ids[] = (int) $block['attrs']['id'];
				}
				if ( ! empty( $block['innerBlocks'] ) ) {
					$collect_block_images( $block['innerBlocks'] );
				}
			}
		};
		$collect_block_images( parse_blocks( $content ) );
	}

	if ( preg_match_all( '/\bwp-image-(\d+)\b/', $content, $matches ) ) {
		$image_ids = array_merge( $image_ids, array_map( 'intval', $matches[1] ) );
	}

	$image_ids = array_unique( array_filter( $image_ids ) );
	foreach ( $image_ids as $key => $image_id ) {
		if ( 'attachment' !== get_post_type( $image_id ) || 0 !== strpos( (string) get_post_mime_type( $image_id ), 'image/' ) ) {
			unset( $image_ids[ $key ] );
		}
	}

	return array_values( $image_ids );
}

/**
 * Menghasilkan alasan artikel belum memenuhi kelengkapan foto.
 *
 * @param int    $post_id ID artikel.
 * @param string $content Isi artikel.
 * @return string
 */
function sakral_media_core_get_media_validation_error( $post_id, $content, $source_override = null, $extra_image_ids = array(), $thumbnail_override = null ) {
	$image_ids = sakral_media_core_get_used_image_ids( $post_id, $content, $extra_image_ids, $thumbnail_override );
	if ( empty( $image_ids ) ) {
		return '';
	}

	$photo_source = null === $source_override ? sakral_media_core_get_meta( $post_id, '_sakral_media_photo_source' ) : $source_override;
	if ( '' === trim( (string) $photo_source ) ) {
		return __( 'Isi sumber foto artikel sebelum menerbitkannya.', 'sakral-media-core' );
	}

	foreach ( $image_ids as $image_id ) {
		$alt_text = get_post_meta( $image_id, '_wp_attachment_image_alt', true );
		if ( '' === trim( (string) $alt_text ) ) {
			return __( 'Isi teks alternatif untuk setiap gambar yang digunakan sebelum menerbitkan artikel.', 'sakral-media-core' );
		}
	}

	return '';
}

/**
 * Menahan artikel klasik agar tidak terbit saat metadata foto belum lengkap.
 *
 * @param array $data Data artikel yang akan disimpan.
 * @param array $postarr Data artikel mentah.
 * @return array
 */
function sakral_media_core_require_article_image_metadata( $data, $postarr ) {
	if ( 'post' !== $data['post_type'] || ! in_array( $data['post_status'], array( 'publish', 'future' ), true ) ) {
		return $data;
	}

	$post_id = isset( $postarr['ID'] ) ? absint( $postarr['ID'] ) : 0;
	$source = null;
	if ( isset( $_POST['sakral_media_photo_source'], $_POST['sakral_media_photo_source_nonce'] )
		&& current_user_can( 'edit_post', $post_id )
		&& wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sakral_media_photo_source_nonce'] ) ), 'sakral_media_photo_source_save' ) ) {
		$source = sanitize_text_field( wp_unslash( $_POST['sakral_media_photo_source'] ) );
	}
	$thumbnail = null;
	if ( isset( $_POST['_thumbnail_id'], $_POST['_wpnonce'] ) && current_user_can( 'edit_post', $post_id )
		&& wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_wpnonce'] ) ), 'update-post_' . $post_id ) ) {
		$thumbnail = absint( wp_unslash( $_POST['_thumbnail_id'] ) );
	}
	// REST menyimpan meta setelah wp_insert_post_data. Gunakan nilai yang sudah
	// diperiksa oleh validator REST untuk artikel yang sama.
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		$context = sakral_media_core_rest_media_context();
		if ( $context && $context['post_id'] === $post_id ) {
			$source    = $context['source'];
			$thumbnail = $context['thumbnail'];
			sakral_media_core_rest_media_context( null, true );
		}
	}
	$error = sakral_media_core_get_media_validation_error( $post_id, $data['post_content'], $source, array(), $thumbnail );
	if ( '' !== $error ) {
		$data['post_status'] = 'draft';
		set_transient( 'sakral_media_core_media_error_' . get_current_user_id(), $error, MINUTE_IN_SECONDS );
	}
	return $data;
}
add_filter( 'wp_insert_post_data', 'sakral_media_core_require_article_image_metadata', 10, 2 );

/**
 * Memvalidasi penerbitan melalui REST API, termasuk editor blok.
 *
 * @param WP_Post|WP_Error|null $prepared_post Post yang akan disimpan.
 * @param WP_REST_Request       $request Permintaan REST.
 * @return WP_Post|WP_Error|null
 */
function sakral_media_core_validate_rest_article_media( $prepared_post, $request ) {
	sakral_media_core_rest_media_context( null, true );
	if ( is_wp_error( $prepared_post ) || ! is_object( $prepared_post ) || ! isset( $prepared_post->post_status ) || ! in_array( $prepared_post->post_status, array( 'publish', 'future' ), true ) ) {
		return $prepared_post;
	}

	$featured_media_param = $request->get_param( 'featured_media' );
	$featured_media       = null === $featured_media_param ? null : absint( $featured_media_param );
	$post_id = isset( $prepared_post->ID ) ? absint( $prepared_post->ID ) : absint( $request->get_param( 'id' ) );
	$meta    = $request->get_param( 'meta' );
	$source  = null;
	if ( is_array( $meta ) && array_key_exists( '_sakral_media_photo_source', $meta ) ) {
		$can_edit = $post_id ? current_user_can( 'edit_post_meta', $post_id, '_sakral_media_photo_source' ) : current_user_can( 'edit_posts' );
		if ( ! $can_edit || ! is_string( $meta['_sakral_media_photo_source'] ) ) {
			return new WP_Error( 'sakral_media_invalid_photo_source', __( 'Sumber foto tidak dapat disimpan.', 'sakral-media-core' ), array( 'status' => 403 ) );
		}
		$source = sanitize_text_field( $meta['_sakral_media_photo_source'] );
	}
	$error = sakral_media_core_get_media_validation_error(
		$post_id,
		isset( $prepared_post->post_content ) ? $prepared_post->post_content : ( $post_id ? get_post_field( 'post_content', $post_id ) : '' ),
		$source,
		array(),
		$featured_media
	);
	if ( '' !== $error ) {
		return new WP_Error( 'sakral_media_incomplete_article_media', $error, array( 'status' => 400 ) );
	}
	sakral_media_core_rest_media_context(
		array(
			'post_id'   => $post_id,
			'source'    => $source,
			'thumbnail' => $featured_media,
		)
	);
	return $prepared_post;
}
add_filter( 'rest_pre_insert_post', 'sakral_media_core_validate_rest_article_media', 10, 2 );

/**
 * Menampilkan pesan validasi pada dashboard setelah penyimpanan klasik.
 */
function sakral_media_core_media_validation_admin_notice() {
	$user_id = get_current_user_id();
	$error   = get_transient( 'sakral_media_core_media_error_' . $user_id );
	if ( empty( $error ) ) {
		return;
	}
	delete_transient( 'sakral_media_core_media_error_' . $user_id );
	?>
	<div class="notice notice-error"><p><?php echo esc_html( $error ); ?></p></div>
	<?php
}
add_action( 'admin_notices', 'sakral_media_core_media_validation_admin_notice' );
