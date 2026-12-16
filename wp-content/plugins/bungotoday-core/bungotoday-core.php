<?php
/**
 * Plugin Name:       BungoToday Core
 * Description:       Logika bisnis dan fitur editorial untuk portal berita BungoToday.
 * Version:           0.1.0
 * Author:            BungoToday
 * Requires PHP:      8.3
 * Text Domain:       bungotoday-core
 *
 * @package BungoToday_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BUNGOTODAY_CORE_VERSION', '0.1.0' );

/**
 * Mengatur hak akses role editorial BungoToday.
 *
 * Reporter (contributor) diizinkan mengunggah media (upload_files),
 * tetapi tetap tidak memiliki izin untuk menerbitkan berita.
 */
function bungotoday_core_configure_roles() {
	$contributor = get_role( 'contributor' );
	if ( $contributor instanceof WP_Role ) {
		if ( ! $contributor->has_cap( 'upload_files' ) ) {
			$contributor->add_cap( 'upload_files' );
		}
		if ( $contributor->has_cap( 'publish_posts' ) ) {
			$contributor->remove_cap( 'publish_posts' );
		}
		if ( $contributor->has_cap( 'edit_published_posts' ) ) {
			$contributor->remove_cap( 'edit_published_posts' );
		}
	}

	update_option( 'bungotoday_core_roles_version', BUNGOTODAY_CORE_VERSION );
}
register_activation_hook( __FILE__, 'bungotoday_core_configure_roles' );

/**
 * Memastikan konfigurasi role sudah diterapkan saat plugin aktif.
 */
function bungotoday_core_maybe_configure_roles() {
	if ( get_option( 'bungotoday_core_roles_version' ) !== BUNGOTODAY_CORE_VERSION ) {
		bungotoday_core_configure_roles();
	}
}
add_action( 'init', 'bungotoday_core_maybe_configure_roles' );
