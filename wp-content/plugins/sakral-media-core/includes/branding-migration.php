<?php
/** Migrasi nama internal lama sambil mempertahankan data berita. */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Daftar pasangan nama meta lama dan baru. */
function sakral_media_core_meta_map() {
	return array(
		'_sakral_media_photo_source' => '_bungotoday_photo_source',
		'_sakral_media_correction'   => '_bungotoday_correction',
		'_sakral_media_is_headline'  => '_bungotoday_is_headline',
		'_sakral_media_views'        => '_bungotoday_views',
	);
}

/** Baca meta lama selama migrasi bertahap belum selesai. */
function sakral_media_core_get_meta( $post_id, $key ) {
	$map = sakral_media_core_meta_map();
	if ( isset( $map[ $key ] ) && ! metadata_exists( 'post', $post_id, $key ) ) {
		return get_post_meta( $post_id, $map[ $key ], true );
	}
	return get_post_meta( $post_id, $key, true );
}

/** Salin nilai lama tanpa menimpa nilai baru yang sudah ada. */
function sakral_media_core_migrate_post_meta( $post_id ) {
	foreach ( sakral_media_core_meta_map() as $new_key => $old_key ) {
		if ( ! metadata_exists( 'post', $post_id, $old_key ) ) {
			continue;
		}
		if ( ! metadata_exists( 'post', $post_id, $new_key ) ) {
			add_post_meta( $post_id, $new_key, get_post_meta( $post_id, $old_key, true ), true );
		}
		if ( metadata_exists( 'post', $post_id, $new_key ) ) {
			delete_post_meta( $post_id, $old_key );
		}
	}
}
add_action( 'save_post', 'sakral_media_core_migrate_post_meta', 1 );

/** Pindahkan maksimal 100 artikel per permintaan. */
function sakral_media_core_migrate_branding() {
	if ( get_option( 'sakral_media_branding_migrated' ) ) {
		return;
	}

	global $wpdb;
	$map          = sakral_media_core_meta_map();
	$old_keys     = array_values( $map );
	$placeholders = implode( ', ', array_fill( 0, count( $old_keys ), '%s' ) );
	$ids          = $wpdb->get_col(
		$wpdb->prepare(
			"SELECT DISTINCT post_id FROM {$wpdb->postmeta} WHERE meta_key IN ($placeholders) LIMIT 100",
			$old_keys
		)
	);

	foreach ( $ids as $post_id ) {
		sakral_media_core_migrate_post_meta( $post_id );
	}

	if ( ! $ids && ! $wpdb->last_error ) {
		$name = get_option( 'blogname' );
		if ( in_array( strtolower( trim( $name ) ), array( 'bungotoday', 'bungo today', 'bungotoday.test' ), true ) ) {
			update_option( 'blogname', 'Sakral Media' );
		}
		update_option( 'sakral_media_branding_migrated', '1', false );
	}
}
add_action( 'init', 'sakral_media_core_migrate_branding', 5 );

/** Siapkan kanal yang digunakan navigasi publik. */
function sakral_media_core_prepare_channels() {
	if ( get_option( 'sakral_media_channels_ready' ) ) {
		return;
	}
	$channels = array(
		'daerah' => 'Daerah', 'pemerintahan' => 'Pemerintahan', 'hukum' => 'Hukum',
		'ekonomi' => 'Ekonomi', 'pendidikan' => 'Pendidikan', 'olahraga' => 'Olahraga', 'budaya' => 'Budaya',
	);
	$ready = true;
	foreach ( $channels as $slug => $name ) {
		if ( ! get_term_by( 'slug', $slug, 'category' ) ) {
			$result = wp_insert_term( $name, 'category', array( 'slug' => $slug ) );
			if ( is_wp_error( $result ) ) {
				$ready = false;
			}
		}
	}
	if ( $ready ) {
		update_option( 'sakral_media_channels_ready', '1', false );
	}
}
add_action( 'init', 'sakral_media_core_prepare_channels', 10 );
