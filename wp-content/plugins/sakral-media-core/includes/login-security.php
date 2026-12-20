<?php
/** Pembatasan percobaan login WordPress. */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Build a non-reversible login throttle key. */
function sakral_media_core_login_key( $username ) {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	return 'sakral_login_' . hash_hmac( 'sha256', strtolower( sanitize_user( $username ) ) . '|' . $ip, wp_salt( 'auth' ) );
}

/** Reject logins after five failures in fifteen minutes. */
function sakral_media_core_throttle_authentication( $user, $username, $password ) {
	if ( '' !== $username && (int) get_transient( sakral_media_core_login_key( $username ) ) >= 5 ) {
		return new WP_Error( 'sakral_login_limited', __( 'Login sementara dibatasi. Coba lagi 15 menit kemudian.', 'sakral-media-core' ) );
	}
	return $user;
}
add_filter( 'authenticate', 'sakral_media_core_throttle_authentication', 30, 3 );

/** Count failed WordPress authentication attempts. */
function sakral_media_core_record_failed_login( $username ) {
	$key   = sakral_media_core_login_key( $username );
	$count = (int) get_transient( $key );
	set_transient( $key, $count + 1, 15 * MINUTE_IN_SECONDS );
}
add_action( 'wp_login_failed', 'sakral_media_core_record_failed_login' );

/** Clear the throttle after successful login. */
function sakral_media_core_clear_login_failures( $user_login, $user ) {
	delete_transient( sakral_media_core_login_key( $user_login ) );
}
add_action( 'wp_login', 'sakral_media_core_clear_login_failures', 10, 2 );
