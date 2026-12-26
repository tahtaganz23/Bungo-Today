<?php
/** Profil tim redaksi untuk halaman publik dan dashboard WordPress. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Daftarkan profil anggota sebagai tipe konten WordPress. */
function sakral_media_core_register_team_post_type() {
	register_post_type(
		'sakral_member',
		array(
			'labels' => array(
				'name'          => __( 'Tim Redaksi', 'sakral-media-core' ),
				'singular_name' => __( 'Anggota Redaksi', 'sakral-media-core' ),
				'add_new_item'  => __( 'Tambah Anggota Redaksi', 'sakral-media-core' ),
				'edit_item'     => __( 'Edit Anggota Redaksi', 'sakral-media-core' ),
				'featured_image' => __( 'Foto Profil', 'sakral-media-core' ),
			),
			'public'       => true,
			'show_in_rest' => true,
			'has_archive'  => 'tim-redaksi',
			'rewrite'      => array( 'slug' => 'tim-redaksi', 'with_front' => false ),
			'menu_icon'    => 'dashicons-groups',
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
		)
	);
}
add_action( 'init', 'sakral_media_core_register_team_post_type', 6 );

/** Tambahkan kolom profil pada editor anggota. */
function sakral_media_core_add_team_profile_metabox() {
	add_meta_box(
		'sakral-media-member-profile',
		__( 'Informasi Anggota Redaksi', 'sakral-media-core' ),
		'sakral_media_core_render_team_profile_metabox',
		'sakral_member',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes_sakral_member', 'sakral_media_core_add_team_profile_metabox' );

/** Tampilkan kolom profil dengan perlindungan nonce dan izin edit. */
function sakral_media_core_render_team_profile_metabox( $post ) {
	wp_nonce_field( 'sakral_media_save_team_profile', 'sakral_media_team_profile_nonce' );
	$role     = get_post_meta( $post->ID, '_sakral_media_member_role', true );
	$location = get_post_meta( $post->ID, '_sakral_media_member_location', true );
	$whatsapp = get_post_meta( $post->ID, '_sakral_media_member_whatsapp', true );
	?>
	<p><label for="sakral-media-member-role"><strong><?php esc_html_e( 'Jabatan', 'sakral-media-core' ); ?></strong></label><br>
	<input class="widefat" id="sakral-media-member-role" name="sakral_media_member_role" type="text" value="<?php echo esc_attr( $role ); ?>" placeholder="<?php esc_attr_e( 'Contoh: Kepala Tim Redaksi', 'sakral-media-core' ); ?>"></p>
	<p><label for="sakral-media-member-location"><strong><?php esc_html_e( 'Alamat atau wilayah', 'sakral-media-core' ); ?></strong></label><br>
	<input class="widefat" id="sakral-media-member-location" name="sakral_media_member_location" type="text" value="<?php echo esc_attr( $location ); ?>" placeholder="<?php esc_attr_e( 'Kota atau alamat kerja', 'sakral-media-core' ); ?>"></p>
	<p><label for="sakral-media-member-whatsapp"><strong><?php esc_html_e( 'Nomor WhatsApp', 'sakral-media-core' ); ?></strong></label><br>
	<input class="widefat" id="sakral-media-member-whatsapp" name="sakral_media_member_whatsapp" type="tel" value="<?php echo esc_attr( $whatsapp ); ?>" placeholder="+62"></p>
	<p class="description"><?php esc_html_e( 'Pilih foto melalui panel Foto Profil di editor WordPress.', 'sakral-media-core' ); ?></p>
	<?php
}

/** Simpan detail anggota yang sudah disanitasi. */
function sakral_media_core_save_team_profile( $post_id ) {
	if ( ! isset( $_POST['sakral_media_team_profile_nonce'] ) ||
		! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sakral_media_team_profile_nonce'] ) ), 'sakral_media_save_team_profile' ) ||
		( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) ||
		! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$fields = array(
		'_sakral_media_member_role'     => isset( $_POST['sakral_media_member_role'] ) ? sanitize_text_field( wp_unslash( $_POST['sakral_media_member_role'] ) ) : '',
		'_sakral_media_member_location' => isset( $_POST['sakral_media_member_location'] ) ? sanitize_text_field( wp_unslash( $_POST['sakral_media_member_location'] ) ) : '',
		'_sakral_media_member_whatsapp' => isset( $_POST['sakral_media_member_whatsapp'] ) ? sanitize_text_field( wp_unslash( $_POST['sakral_media_member_whatsapp'] ) ) : '',
	);
	foreach ( $fields as $key => $value ) {
		if ( '' === $value ) {
			delete_post_meta( $post_id, $key );
		} else {
			update_post_meta( $post_id, $key, $value );
		}
	}
}
add_action( 'save_post_sakral_member', 'sakral_media_core_save_team_profile' );

/** Buat profil awal Siva sekali, dan pertahankan profil yang sudah ada. */
function sakral_media_core_seed_team_lead() {
	if ( get_option( 'sakral_media_team_lead_ready' ) ) {
		return;
	}
	$existing = get_posts(
		array(
			'post_type'      => 'sakral_member',
			'name'           => 'siva',
			'post_status'    => array( 'publish', 'draft', 'pending', 'private' ),
			'posts_per_page' => 1,
		)
	);
	if ( empty( $existing ) ) {
		$post_id = wp_insert_post(
			array(
				'post_type'    => 'sakral_member',
				'post_status'  => 'publish',
				'post_name'    => 'siva',
				'post_title'   => 'Siva',
				'post_content' => '<p>Siva memimpin tim redaksi Sakral Media dan mengoordinasikan pemberitaan lokal untuk masyarakat Muara Bungo dan sekitarnya.</p>',
				'meta_input'   => array(
					'_sakral_media_member_role'     => 'Kepala Tim Redaksi',
					'_sakral_media_member_location' => 'Muara Bungo, Jambi',
					'_sakral_media_member_whatsapp' => '+62 896-6914-6508',
					'_sakral_media_member_photo_url' => get_stylesheet_directory_uri() . '/assets/editorial-siva.png',
				),
			),
			true
		);
		if ( is_wp_error( $post_id ) ) {
			return;
		}
	}
	update_option( 'sakral_media_team_lead_ready', '1', false );
	if ( ! get_option( 'sakral_media_team_rewrite_ready' ) ) {
		flush_rewrite_rules( false );
		update_option( 'sakral_media_team_rewrite_ready', '1', false );
	}
}
add_action( 'init', 'sakral_media_core_seed_team_lead', 25 );
