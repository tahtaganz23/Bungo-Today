<?php
/** Halaman informasi publik Sakral Media. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Siapkan halaman yang dapat disunting melalui WordPress. */
function sakral_media_core_prepare_about_page() {
	if ( get_option( 'sakral_media_about_ready' ) ) {
		return;
	}
	$page = get_page_by_path( 'tentang-kami' );
	if ( ! $page ) {
		$page_id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_name'    => 'tentang-kami',
				'post_title'   => 'Tentang Kami',
				'post_content' => '<p>Sakral Media adalah media berita lokal yang berfokus pada informasi untuk masyarakat Muara Bungo, Jambi, dan sekitarnya.</p>' .
					'<h2>Fokus pemberitaan</h2><p>Kami menyajikan berita daerah, pemerintahan, hukum, ekonomi, pendidikan, olahraga, dan budaya. Kami ingin membantu pembaca memahami peristiwa yang dekat dengan kehidupan sehari-hari.</p>' .
					'<h2>Komitmen kami</h2><p>Kami mengutamakan informasi yang jelas, akurat, dan berimbang. Koreksi atas pemberitaan akan ditinjau untuk menjaga kepercayaan pembaca.</p>',
			),
			true
		);
		if ( is_wp_error( $page_id ) || ! $page_id ) {
			return;
		}
	}
	update_option( 'sakral_media_about_ready', '1', false );
}
add_action( 'init', 'sakral_media_core_prepare_about_page', 20 );
