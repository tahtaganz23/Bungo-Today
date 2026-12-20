<?php
/** Arahkan halaman panel lama ke dashboard WordPress. */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Kenali halaman yang sebelumnya memakai panel redaksi.
 *
 * @param int $post_id ID halaman.
 * @return bool
 */
function sakral_media_core_is_legacy_panel( $post_id ) {
	$post = get_post( $post_id );
	return $post && 'page' === $post->post_type &&
		(bool) preg_match( '~(?<!\[)\[(?:sakral_media_login|sakral_media_workspace)(?=[\s/\]])~', $post->post_content );
}

/** Gunakan halaman login dan dashboard bawaan WordPress. */
function sakral_media_core_redirect_legacy_panel() {
	if ( ! is_page() || ! sakral_media_core_is_legacy_panel( get_queried_object_id() ) ) {
		return;
	}

	$dashboard = admin_url();
	wp_safe_redirect( is_user_logged_in() ? $dashboard : wp_login_url( $dashboard ) );
	exit;
}
add_action( 'template_redirect', 'sakral_media_core_redirect_legacy_panel' );

/**
 * Sembunyikan tautan halaman panel lama dari menu situs.
 *
 * @param array $items Item menu WordPress.
 * @return array
 */
function sakral_media_core_hide_legacy_panel_menu( $items ) {
	foreach ( $items as $key => $item ) {
		if ( 'post_type' === $item->type && 'page' === $item->object &&
			sakral_media_core_is_legacy_panel( (int) $item->object_id ) ) {
			unset( $items[ $key ] );
		}
	}
	return $items;
}
add_filter( 'wp_nav_menu_objects', 'sakral_media_core_hide_legacy_panel_menu' );

/** Sembunyikan juga halaman lama saat WordPress menampilkan daftar halaman. */
function sakral_media_core_exclude_legacy_pages( $excluded ) {
	$pages = get_posts(
		array(
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			's'              => 'sakral_media_',
			'fields'         => 'ids',
		)
	);
	foreach ( $pages as $page_id ) {
		if ( sakral_media_core_is_legacy_panel( $page_id ) ) {
			$excluded[] = (int) $page_id;
		}
	}
	return $excluded;
}
add_filter( 'wp_list_pages_excludes', 'sakral_media_core_exclude_legacy_pages' );
