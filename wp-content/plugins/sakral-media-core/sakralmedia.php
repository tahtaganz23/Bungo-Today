<?php
/**
 * Plugin Name:       Sakral Media Core
 * Description:       Logika bisnis dan fitur editorial untuk portal berita Sakral Media.
 * Version:           0.1.0
 * Author:            Sakral Media
 * Requires PHP:      8.3
 * Text Domain:       sakral-media-core
 *
 * @package Sakral Media_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SAKRAL_MEDIA_CORE_VERSION', '0.1.0' );

/**
 * Mengatur hak akses role editorial Sakral Media.
 *
 * Reporter (contributor) diizinkan mengunggah media (upload_files),
 * tetapi tetap tidak memiliki izin untuk menerbitkan berita.
 */
function sakral_media_core_configure_roles() {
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

	update_option( 'sakral_media_core_roles_version', SAKRAL_MEDIA_CORE_VERSION );
}
register_activation_hook( __FILE__, 'sakral_media_core_configure_roles' );

/**
 * Memastikan konfigurasi role sudah diterapkan saat plugin aktif.
 */
function sakral_media_core_maybe_configure_roles() {
	if ( get_option( 'sakral_media_core_roles_version' ) !== SAKRAL_MEDIA_CORE_VERSION ) {
		sakral_media_core_configure_roles();
	}
}
add_action( 'init', 'sakral_media_core_maybe_configure_roles' );

require_once plugin_dir_path( __FILE__ ) . 'includes/media.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/branding-migration.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/login-security.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/legacy-navigation.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/about-page.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/team.php';

/**
 * Mendaftarkan meta box pilihan Headline Beranda khusus Editor dan Admin.
 */
function sakral_media_core_register_headline_metabox() {
	if ( ! current_user_can( 'edit_others_posts' ) ) {
		return;
	}

	add_meta_box(
		'sakral_media_headline_box',
		__( 'Headline Beranda', 'sakral-media-core' ),
		'sakral_media_core_render_headline_metabox',
		'post',
		'side',
		'high'
	);
}
add_action( 'add_meta_boxes', 'sakral_media_core_register_headline_metabox' );

/**
 * Mendaftarkan meta box sumber foto untuk artikel.
 */
function sakral_media_core_register_photo_source_metabox() {
	if ( ! current_user_can( 'edit_posts' ) ) {
		return;
	}

	add_meta_box(
		'sakral_media_photo_source_box',
		__( 'Sumber Foto', 'sakral-media-core' ),
		'sakral_media_core_render_photo_source_metabox',
		'post',
		'side',
		'default'
	);
}
add_action( 'add_meta_boxes', 'sakral_media_core_register_photo_source_metabox' );

/**
 * Menampilkan field sumber foto.
 *
 * @param WP_Post $post Objek artikel saat ini.
 */
function sakral_media_core_render_photo_source_metabox( $post ) {
	wp_nonce_field( 'sakral_media_photo_source_save', 'sakral_media_photo_source_nonce' );
	$photo_source = sakral_media_core_get_meta( $post->ID, '_sakral_media_photo_source' );
	?>
	<label for="sakral_media_photo_source">
		<?php esc_html_e( 'Cantumkan pemilik atau asal foto.', 'sakral-media-core' ); ?>
	</label>
	<input
		type="text"
		id="sakral_media_photo_source"
		name="sakral_media_photo_source"
		class="widefat"
		value="<?php echo esc_attr( $photo_source ); ?>"
		maxlength="255"
	/>
	<?php
}

/**
 * Menyimpan sumber foto dengan pemeriksaan nonce dan hak akses.
 *
 * @param int $post_id ID artikel yang disimpan.
 */
function sakral_media_core_save_photo_source_metabox( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( wp_is_post_revision( $post_id ) ) {
		return;
	}
	if ( ! isset( $_POST['sakral_media_photo_source_nonce'] ) ) {
		return;
	}

	$nonce = sanitize_text_field( wp_unslash( $_POST['sakral_media_photo_source_nonce'] ) );
	if ( ! wp_verify_nonce( $nonce, 'sakral_media_photo_source_save' ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$photo_source = isset( $_POST['sakral_media_photo_source'] )
		? sanitize_text_field( wp_unslash( $_POST['sakral_media_photo_source'] ) )
		: '';

	if ( '' === $photo_source ) {
		delete_post_meta( $post_id, '_sakral_media_photo_source' );
		return;
	}

	update_post_meta( $post_id, '_sakral_media_photo_source', $photo_source );
}
add_action( 'save_post_post', 'sakral_media_core_save_photo_source_metabox' );

/**
 * Mendaftarkan meta box catatan ralat khusus Editor dan Admin.
 */
function sakral_media_core_register_correction_metabox() {
	if ( ! current_user_can( 'edit_others_posts' ) ) {
		return;
	}

	add_meta_box(
		'sakral_media_correction_box',
		__( 'Catatan Ralat', 'sakral-media-core' ),
		'sakral_media_core_render_correction_metabox',
		'post',
		'normal',
		'default'
	);
}
add_action( 'add_meta_boxes', 'sakral_media_core_register_correction_metabox' );

/**
 * Menampilkan field catatan ralat.
 *
 * @param WP_Post $post Artikel yang sedang disunting.
 */
function sakral_media_core_render_correction_metabox( $post ) {
	wp_nonce_field( 'sakral_media_correction_save', 'sakral_media_correction_nonce' );
	$correction = sakral_media_core_get_meta( $post->ID, '_sakral_media_correction' );
	?>
	<label for="sakral_media_correction">
		<?php esc_html_e( 'Catatan ini akan ditampilkan kepada pembaca pada halaman artikel.', 'sakral-media-core' ); ?>
	</label>
	<textarea
		id="sakral_media_correction"
		name="sakral_media_correction"
		class="widefat"
		rows="5"
		maxlength="2000"
	><?php echo esc_textarea( $correction ); ?></textarea>
	<?php
}

/**
 * Menyimpan catatan ralat dengan pemeriksaan nonce dan hak akses Editor/Admin.
 *
 * @param int $post_id ID artikel yang disimpan.
 */
function sakral_media_core_save_correction_metabox( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( wp_is_post_revision( $post_id ) || ! isset( $_POST['sakral_media_correction_nonce'] ) ) {
		return;
	}

	$nonce = sanitize_text_field( wp_unslash( $_POST['sakral_media_correction_nonce'] ) );
	if ( ! wp_verify_nonce( $nonce, 'sakral_media_correction_save' ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_others_posts' ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$correction = isset( $_POST['sakral_media_correction'] )
		? sanitize_textarea_field( wp_unslash( $_POST['sakral_media_correction'] ) )
		: '';
	if ( '' === trim( $correction ) ) {
		delete_post_meta( $post_id, '_sakral_media_correction' );
		return;
	}

	update_post_meta( $post_id, '_sakral_media_correction', $correction );
}
add_action( 'save_post_post', 'sakral_media_core_save_correction_metabox' );

/**
 * Menampilkan isi meta box Headline Beranda.
 *
 * @param WP_Post $post Objek artikel saat ini.
 */
function sakral_media_core_render_headline_metabox( $post ) {
	wp_nonce_field( 'sakral_media_headline_save', 'sakral_media_headline_nonce' );
	$is_headline = '1' === sakral_media_core_get_meta( $post->ID, '_sakral_media_is_headline' );
	?>
	<label for="sakral_media_is_headline">
		<input
			type="checkbox"
			id="sakral_media_is_headline"
			name="sakral_media_is_headline"
			value="1"
			<?php checked( $is_headline ); ?>
		/>
		<?php esc_html_e( 'Tampilkan sebagai Headline Beranda', 'sakral-media-core' ); ?>
	</label>
	<p class="description">
		<?php esc_html_e( 'Hanya Editor atau Admin yang dapat memilih berita headline.', 'sakral-media-core' ); ?>
	</p>
	<?php
}

/**
 * Menyimpan pilihan Headline Beranda dengan pemeriksaan nonce dan hak akses Editor.
 *
 * @param int $post_id ID artikel yang disimpan.
 */
function sakral_media_core_save_headline_metabox( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( wp_is_post_revision( $post_id ) ) {
		return;
	}
	if ( ! isset( $_POST['sakral_media_headline_nonce'] ) ) {
		return;
	}

	$nonce = sanitize_text_field( wp_unslash( $_POST['sakral_media_headline_nonce'] ) );
	if ( ! wp_verify_nonce( $nonce, 'sakral_media_headline_save' ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_others_posts' ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$is_headline = isset( $_POST['sakral_media_is_headline'] )
		? sanitize_text_field( wp_unslash( $_POST['sakral_media_is_headline'] ) )
		: '';

	if ( '1' === $is_headline ) {
		update_post_meta( $post_id, '_sakral_media_is_headline', '1' );
	} else {
		delete_post_meta( $post_id, '_sakral_media_is_headline' );
	}
}
add_action( 'save_post_post', 'sakral_media_core_save_headline_metabox' );

/**
 * Menambahkan kolom status Headline di daftar artikel admin.
 *
 * @param array $columns Kolom daftar post.
 * @return array
 */
function sakral_media_core_add_headline_column( $columns ) {
	$columns['sakral_media_headline'] = __( 'Headline', 'sakral-media-core' );
	return $columns;
}
add_filter( 'manage_post_posts_columns', 'sakral_media_core_add_headline_column' );

/**
 * Mengisi nilai kolom status Headline di daftar artikel admin.
 *
 * @param string $column  Nama kolom.
 * @param int    $post_id ID artikel.
 */
function sakral_media_core_render_headline_column( $column, $post_id ) {
	if ( 'sakral_media_headline' !== $column ) {
		return;
	}
	if ( '1' === sakral_media_core_get_meta( $post_id, '_sakral_media_is_headline' ) ) {
		echo '<span style="display:inline-block;padding:2px 8px;border-radius:999px;background:#fef2f2;color:#b91c1c;font-weight:600;font-size:12px;">' . esc_html__( 'Headline', 'sakral-media-core' ) . '</span>';
	} else {
		echo '&mdash;';
	}
}
add_action( 'manage_post_posts_custom_column', 'sakral_media_core_render_headline_column', 10, 2 );

/**
 * Mencatat jumlah baca artikel tunggal untuk daftar berita Terpopuler.
 */
function sakral_media_core_track_post_view() {
	if ( is_admin() || ! is_singular( 'post' ) || is_preview() ) {
		return;
	}

	// Jangan biarkan situs lain menaikkan hit dengan menyematkan atau memicu URL artikel.
	$fetch_site = isset( $_SERVER['HTTP_SEC_FETCH_SITE'] )
		? sanitize_key( wp_unslash( $_SERVER['HTTP_SEC_FETCH_SITE'] ) )
		: '';
	if ( 'cross-site' === $fetch_site ) {
		return;
	}

	$post_id = get_queried_object_id();
	if ( $post_id <= 0 ) {
		return;
	}

	$remote_addr = isset( $_SERVER['REMOTE_ADDR'] )
		? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) )
		: '';
	if ( ! filter_var( $remote_addr, FILTER_VALIDATE_IP ) ) {
		return;
	}
	$user_agent = isset( $_SERVER['HTTP_USER_AGENT'] )
		? sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) )
		: '';
	$viewer_hash  = hash_hmac( 'sha256', $remote_addr . '|' . $user_agent, wp_salt( 'auth' ) );
	$transient_key = 'sakral_media_view_' . $post_id . '_' . substr( $viewer_hash, 0, 32 );
	if ( get_transient( $transient_key ) ) {
		return;
	}
	set_transient( $transient_key, 1, 30 * MINUTE_IN_SECONDS );

	$views = (int) sakral_media_core_get_meta( $post_id, '_sakral_media_views' );
	update_post_meta( $post_id, '_sakral_media_views', $views + 1 );
}
add_action( 'template_redirect', 'sakral_media_core_track_post_view' );

/**
 * Menjalankan query berita terbit dengan argumen standar.
 *
 * @param array $args Argumen WP_Query tambahan.
 * @return WP_Post[]
 */
function sakral_media_core_query_posts( $args ) {
	$defaults = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	);
	$query = new WP_Query( wp_parse_args( $args, $defaults ) );
	return $query->posts;
}

/**
 * Mengisi sisa daftar berita hingga jumlah target dari berita terbaru.
 *
 * @param WP_Post[] $posts        Daftar berita awal.
 * @param int       $target_count Jumlah maksimal berita.
 * @return WP_Post[]
 */
function sakral_media_core_fill_with_latest( $posts, $target_count ) {
	$remaining = (int) $target_count - count( $posts );
	if ( $remaining <= 0 ) {
		return array_slice( $posts, 0, $target_count );
	}

	$exclude_ids = wp_list_pluck( $posts, 'ID' );
	$fallback    = sakral_media_core_query_posts(
		array(
			'posts_per_page' => $remaining,
			'post__not_in'   => $exclude_ids,
			'orderby'        => 'date',
			'order'          => 'DESC',
		)
	);

	return array_merge( $posts, $fallback );
}

/**
 * Mengambil berita headline pilihan Editor (otomatis dilengkapi berita terbaru).
 *
 * @param int $limit Jumlah headline yang diambil.
 * @return WP_Post[]
 */
function sakral_media_core_get_headline_posts( $limit = 4 ) {
	$legacy = sakral_media_core_meta_map();
	$headlines = sakral_media_core_query_posts(
		array(
			'posts_per_page' => $limit,
			'meta_query'     => array(
				'relation' => 'OR',
				array( 'key' => '_sakral_media_is_headline', 'value' => '1' ),
				array( 'key' => $legacy['_sakral_media_is_headline'], 'value' => '1' ),
			),
			'orderby'        => 'date',
			'order'          => 'DESC',
		)
	);

	return sakral_media_core_fill_with_latest( $headlines, $limit );
}

/**
 * Mengambil berita terbaru untuk beranda.
 *
 * @param int   $limit       Jumlah berita.
 * @param int[] $exclude_ids ID berita yang sudah tampil di headline.
 * @return WP_Post[]
 */
function sakral_media_core_get_latest_posts( $limit = 6, $exclude_ids = array() ) {
	$posts = sakral_media_core_query_posts(
		array(
			'posts_per_page' => $limit,
			'post__not_in'   => array_map( 'absint', $exclude_ids ),
			'orderby'        => 'date',
			'order'          => 'DESC',
		)
	);

	// Jika berita masih sedikit, izinkan mengisi dari berita yang tersedia agar beranda tidak kosong.
	if ( empty( $posts ) && ! empty( $exclude_ids ) ) {
		return sakral_media_core_query_posts(
			array(
				'posts_per_page' => $limit,
				'orderby'        => 'date',
				'order'          => 'DESC',
			)
		);
	}

	return $posts;
}

/**
 * Mengambil daftar berita terpopuler berdasarkan jumlah baca.
 *
 * @param int $limit Jumlah berita terpopuler.
 * @return WP_Post[]
 */
function sakral_media_core_get_popular_posts( $limit = 5 ) {
	$legacy = sakral_media_core_meta_map();
	$popular = sakral_media_core_query_posts(
		array(
			'posts_per_page' => $limit,
			'meta_query'     => array(
				'relation'     => 'OR',
				'views_new'    => array( 'key' => '_sakral_media_views', 'compare' => 'EXISTS', 'type' => 'NUMERIC' ),
				'views_legacy' => array( 'key' => $legacy['_sakral_media_views'], 'compare' => 'EXISTS', 'type' => 'NUMERIC' ),
			),
			'orderby'        => array(
				'views_new'      => 'DESC',
				'views_legacy'   => 'DESC',
				'date'           => 'DESC',
			),
		)
	);

	return sakral_media_core_fill_with_latest( $popular, $limit );
}

/**
 * Mengambil blok berita per kategori sesuai daftar kanal PRD.
 *
 * @param int $posts_per_cat Jumlah berita per kategori.
 * @return array[] Daftar array berisi 'category' (WP_Term) dan 'posts' (WP_Post[]).
 */
function sakral_media_core_get_category_blocks( $posts_per_cat = 4 ) {
	$slugs  = array( 'daerah', 'pemerintahan', 'ekonomi', 'hukum', 'pendidikan', 'olahraga', 'budaya' );
	$blocks = array();

	foreach ( $slugs as $slug ) {
		$term = get_term_by( 'slug', $slug, 'category' );
		if ( ! ( $term instanceof WP_Term ) ) {
			continue;
		}

		$posts = sakral_media_core_query_posts(
			array(
				'posts_per_page' => $posts_per_cat,
				'cat'            => $term->term_id,
				'orderby'        => 'date',
				'order'          => 'DESC',
			)
		);

		$blocks[] = array(
			'category' => $term,
			'posts'    => $posts,
		);
	}

	return $blocks;
}
