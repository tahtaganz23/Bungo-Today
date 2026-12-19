<?php
/** Front end login and editorial workspace. */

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

/** Render the editorial login form. */
function sakral_media_core_login_shortcode() {
	if ( is_user_logged_in() ) {
		return '<p>' . esc_html__( 'Anda sudah masuk.', 'sakral-media-core' ) . ' <a href="' . esc_url( wp_logout_url( get_permalink() ) ) . '">' . esc_html__( 'Keluar', 'sakral-media-core' ) . '</a></p>';
	}
	$message = isset( $_GET['login'] ) && 'failed' === sanitize_key( wp_unslash( $_GET['login'] ) )
		? '<p class="sm-login-error" role="alert">' . esc_html__( 'Nama pengguna atau kata sandi salah. Silakan coba lagi.', 'sakral-media-core' ) . '</p>'
		: '';
	$action = esc_url( admin_url( 'admin-post.php' ) );
	ob_start();
	?>
	<div class="sm-auth-card">
		<h2><?php esc_html_e( 'Login Redaksi', 'sakral-media-core' ); ?></h2>
		<?php echo wp_kses_post( $message ); ?>
		<form method="post" action="<?php echo $action; ?>">
			<input type="hidden" name="action" value="sakral_media_editor_login">
			<?php wp_nonce_field( 'sakral_media_editor_login', 'sm_login_nonce' ); ?>
			<label><?php esc_html_e( 'Nama pengguna atau email', 'sakral-media-core' ); ?><input name="log" type="text" autocomplete="username" required></label>
			<label><?php esc_html_e( 'Kata sandi', 'sakral-media-core' ); ?><input name="pwd" type="password" autocomplete="current-password" required></label>
			<button class="sm-button" type="submit"><?php esc_html_e( 'Masuk', 'sakral-media-core' ); ?></button>
		</form>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'sakral_media_login', 'sakral_media_core_login_shortcode' );

/** Authenticate using WordPress and redirect back with a generic failure message. */
function sakral_media_core_handle_editor_login() {
	check_admin_referer( 'sakral_media_editor_login', 'sm_login_nonce' );
	$username = isset( $_POST['log'] ) ? sanitize_text_field( wp_unslash( $_POST['log'] ) ) : '';
	$password = isset( $_POST['pwd'] ) ? (string) wp_unslash( $_POST['pwd'] ) : '';
	$redirect = wp_get_referer();
	if ( ! $redirect ) {
		$redirect = home_url( '/' );
	}
	$user = wp_signon( array( 'user_login' => $username, 'user_password' => $password, 'remember' => false ), is_ssl() );
	if ( is_wp_error( $user ) || ! ( user_can( $user, 'edit_posts' ) || user_can( $user, 'edit_others_posts' ) ) ) {
		wp_safe_redirect( add_query_arg( 'login', 'failed', $redirect ) );
		exit;
	}
	wp_safe_redirect( home_url( '/ruang-redaksi/' ) );
	exit;
}
add_action( 'admin_post_nopriv_sakral_media_editor_login', 'sakral_media_core_handle_editor_login' );

/** Create an editorial post from the front-end workspace. */
function sakral_media_core_create_editorial_post() {
	if ( ! is_user_logged_in() || ! current_user_can( 'edit_posts' ) ) {
		wp_die( esc_html__( 'Anda tidak memiliki izin untuk mengirim berita.', 'sakral-media-core' ), '', array( 'response' => 403 ) );
	}
	check_admin_referer( 'sakral_media_create_post', 'sm_post_nonce' );
	$title   = isset( $_POST['sm_title'] ) ? sanitize_text_field( wp_unslash( $_POST['sm_title'] ) ) : '';
	$content = isset( $_POST['sm_content'] ) ? wp_kses_post( wp_unslash( $_POST['sm_content'] ) ) : '';
	if ( '' === $title || '' === trim( wp_strip_all_tags( $content ) ) ) {
		wp_safe_redirect( add_query_arg( 'submission', 'invalid', wp_get_referer() ?: home_url( '/ruang-redaksi/' ) ) );
		exit;
	}
	$post_id = wp_insert_post( array( 'post_title' => $title, 'post_content' => $content, 'post_status' => 'pending', 'post_type' => 'post', 'post_author' => get_current_user_id() ), true );
	if ( is_wp_error( $post_id ) ) {
		wp_safe_redirect( add_query_arg( 'submission', 'failed', wp_get_referer() ?: home_url( '/ruang-redaksi/' ) ) );
		exit;
	}
	wp_safe_redirect( add_query_arg( 'submission', 'sent', wp_get_referer() ?: home_url( '/ruang-redaksi/' ) ) );
	exit;
}
add_action( 'admin_post_sakral_media_create_post', 'sakral_media_core_create_editorial_post' );

/** Save edits and editorial status changes from the front-end workspace. */
function sakral_media_core_update_editorial_post() {
	$post_id = isset( $_POST['sm_post_id'] ) ? absint( $_POST['sm_post_id'] ) : 0;
	if ( ! $post_id || ! current_user_can( 'edit_post', $post_id ) || ! current_user_can( 'edit_posts' ) ) {
		wp_die( esc_html__( 'Anda tidak memiliki izin untuk mengubah berita ini.', 'sakral-media-core' ), '', array( 'response' => 403 ) );
	}
	check_admin_referer( 'sakral_media_update_post_' . $post_id, 'sm_update_nonce' );
	$post = get_post( $post_id );
	if ( ! $post || 'post' !== $post->post_type ) {
		wp_die( esc_html__( 'Berita tidak ditemukan.', 'sakral-media-core' ), '', array( 'response' => 404 ) );
	}
	$title   = isset( $_POST['sm_title'] ) ? sanitize_text_field( wp_unslash( $_POST['sm_title'] ) ) : '';
	$content = isset( $_POST['sm_content'] ) ? wp_kses_post( wp_unslash( $_POST['sm_content'] ) ) : '';
	$status  = isset( $_POST['sm_status'] ) ? sanitize_key( wp_unslash( $_POST['sm_status'] ) ) : 'pending';
	$is_editor = current_user_can( 'edit_others_posts' );
	$allowed = $is_editor ? array( 'draft', 'pending', 'publish', 'future' ) : array( 'draft', 'pending' );
	if ( ! in_array( $status, $allowed, true ) || '' === $title || '' === trim( wp_strip_all_tags( $content ) ) ) {
		wp_safe_redirect( add_query_arg( 'submission', 'invalid', wp_get_referer() ?: home_url( '/ruang-redaksi/' ) ) );
		exit;
	}
	if ( in_array( $status, array( 'publish', 'future' ), true ) && ! current_user_can( 'publish_posts' ) ) {
		wp_die( esc_html__( 'Anda tidak memiliki izin menerbitkan berita.', 'sakral-media-core' ), '', array( 'response' => 403 ) );
	}
	$update = array( 'ID' => $post_id, 'post_title' => $title, 'post_content' => $content, 'post_status' => $status );
	if ( 'future' === $status ) {
		$local_date = isset( $_POST['sm_date'] ) ? sanitize_text_field( wp_unslash( $_POST['sm_date'] ) ) : '';
		$timestamp = $local_date ? strtotime( $local_date ) : false;
		if ( ! $timestamp || $timestamp <= time() ) {
			wp_safe_redirect( add_query_arg( 'submission', 'invalid', wp_get_referer() ?: home_url( '/ruang-redaksi/' ) ) );
			exit;
		}
		$update['post_date'] = wp_date( 'Y-m-d H:i:s', $timestamp );
	}
	$result = wp_update_post( $update, true );
	wp_safe_redirect( add_query_arg( 'submission', is_wp_error( $result ) ? 'failed' : 'sent', home_url( '/ruang-redaksi/' ) ) );
	exit;
}
add_action( 'admin_post_sakral_media_update_post', 'sakral_media_core_update_editorial_post' );

/** Display the role-aware editorial workspace. */
function sakral_media_core_workspace_shortcode() {
	if ( ! is_user_logged_in() || ! current_user_can( 'edit_posts' ) ) {
		return '<p>' . esc_html__( 'Silakan login sebagai anggota redaksi untuk membuka halaman ini.', 'sakral-media-core' ) . ' <a href="' . esc_url( home_url( '/login-redaksi/' ) ) . '">' . esc_html__( 'Login redaksi', 'sakral-media-core' ) . '</a></p>';
	}
	$is_editor = current_user_can( 'edit_others_posts' );
	$posts     = get_posts( array( 'post_type' => 'post', 'post_status' => $is_editor ? array( 'draft', 'pending', 'future', 'publish' ) : array( 'draft', 'pending' ), 'author' => $is_editor ? 0 : get_current_user_id(), 'numberposts' => 20, 'orderby' => 'modified', 'order' => 'DESC' ) );
	$edit_id   = isset( $_GET['edit_id'] ) ? absint( $_GET['edit_id'] ) : 0;
	$edit_post = $edit_id ? get_post( $edit_id ) : null;
	if ( $edit_post && ( 'post' !== $edit_post->post_type || ! current_user_can( 'edit_post', $edit_id ) ) ) {
		$edit_post = null;
	}
	ob_start();
	?>
	<div class="sm-workspace">
		<header class="sm-workspace-header"><div><p class="sm-eyebrow"><?php esc_html_e( 'SAKRAL MEDIA', 'sakral-media-core' ); ?></p><h1><?php echo esc_html( $is_editor ? __( 'Ruang Editor', 'sakral-media-core' ) : __( 'Ruang Reporter', 'sakral-media-core' ) ); ?></h1></div><a class="sm-logout" href="<?php echo esc_url( wp_logout_url( home_url( '/' ) ) ); ?>"><?php esc_html_e( 'Keluar', 'sakral-media-core' ); ?></a></header>
		<?php if ( ! $is_editor ) : ?>
		<section class="sm-workspace-card"><h2><?php esc_html_e( 'Kirim berita untuk ditinjau', 'sakral-media-core' ); ?></h2><form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"><input type="hidden" name="action" value="sakral_media_create_post"><?php wp_nonce_field( 'sakral_media_create_post', 'sm_post_nonce' ); ?><label><?php esc_html_e( 'Judul berita', 'sakral-media-core' ); ?><input name="sm_title" maxlength="200" required></label><label><?php esc_html_e( 'Isi berita', 'sakral-media-core' ); ?><textarea name="sm_content" rows="8" required></textarea></label><button class="sm-button" type="submit"><?php esc_html_e( 'Kirim untuk ditinjau', 'sakral-media-core' ); ?></button></form></section>
		<?php endif; ?>
		<?php if ( $edit_post ) : ?>
		<section class="sm-workspace-card"><h2><?php esc_html_e( 'Sunting berita', 'sakral-media-core' ); ?></h2><form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"><input type="hidden" name="action" value="sakral_media_update_post"><input type="hidden" name="sm_post_id" value="<?php echo esc_attr( $edit_post->ID ); ?>"><?php wp_nonce_field( 'sakral_media_update_post_' . $edit_post->ID, 'sm_update_nonce' ); ?><label><?php esc_html_e( 'Judul berita', 'sakral-media-core' ); ?><input name="sm_title" maxlength="200" value="<?php echo esc_attr( $edit_post->post_title ); ?>" required></label><label><?php esc_html_e( 'Isi berita', 'sakral-media-core' ); ?><textarea name="sm_content" rows="8" required><?php echo esc_textarea( $edit_post->post_content ); ?></textarea></label><?php if ( $is_editor ) : ?><label><?php esc_html_e( 'Status', 'sakral-media-core' ); ?><select name="sm_status"><option value="pending" <?php selected( $edit_post->post_status, 'pending' ); ?>><?php esc_html_e( 'Menunggu tinjauan', 'sakral-media-core' ); ?></option><option value="draft" <?php selected( $edit_post->post_status, 'draft' ); ?>><?php esc_html_e( 'Draft', 'sakral-media-core' ); ?></option><option value="publish" <?php selected( $edit_post->post_status, 'publish' ); ?>><?php esc_html_e( 'Terbitkan sekarang', 'sakral-media-core' ); ?></option><option value="future" <?php selected( $edit_post->post_status, 'future' ); ?>><?php esc_html_e( 'Jadwalkan', 'sakral-media-core' ); ?></option></select></label><label><?php esc_html_e( 'Tanggal jadwal', 'sakral-media-core' ); ?><input name="sm_date" type="datetime-local"></label><?php endif; ?><button class="sm-button" type="submit"><?php esc_html_e( 'Simpan perubahan', 'sakral-media-core' ); ?></button></form></section>
		<?php endif; ?>
		<section class="sm-workspace-card"><h2><?php esc_html_e( 'Daftar berita', 'sakral-media-core' ); ?></h2><?php if ( empty( $posts ) ) : ?><p><?php esc_html_e( 'Belum ada berita.', 'sakral-media-core' ); ?></p><?php else : ?><div class="sm-table-wrap"><table class="sm-post-table"><thead><tr><th><?php esc_html_e( 'Judul', 'sakral-media-core' ); ?></th><th><?php esc_html_e( 'Status', 'sakral-media-core' ); ?></th><th><?php esc_html_e( 'Diperbarui', 'sakral-media-core' ); ?></th><th><?php esc_html_e( 'Tindakan', 'sakral-media-core' ); ?></th></tr></thead><tbody><?php foreach ( $posts as $post ) : ?><tr><td><?php echo esc_html( get_the_title( $post ) ?: __( '(Tanpa judul)', 'sakral-media-core' ) ); ?></td><td><?php echo esc_html( get_post_status_object( $post->post_status )->label ); ?></td><td><?php echo esc_html( get_the_modified_date( 'j M Y H:i', $post ) ); ?></td><td><a href="<?php echo esc_url( add_query_arg( 'edit_id', $post->ID, get_permalink() ) ); ?>"><?php esc_html_e( 'Sunting / tinjau', 'sakral-media-core' ); ?></a></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?></section>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'sakral_media_workspace', 'sakral_media_core_workspace_shortcode' );
