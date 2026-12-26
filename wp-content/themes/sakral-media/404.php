<?php
/** Halaman berita tidak ditemukan. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
?>
<main id="main" class="sm-not-found">
	<div class="sm-not-found-code" aria-hidden="true">404</div>
	<p class="sm-team-eyebrow"><?php esc_html_e( 'Halaman tidak ditemukan', 'sakral-media' ); ?></p>
	<h1><?php esc_html_e( 'Berita yang Anda cari tidak tersedia.', 'sakral-media' ); ?></h1>
	<p class="sm-not-found-description"><?php esc_html_e( 'Tautannya mungkin berubah atau beritanya sudah dipindahkan. Coba cari berita lain atau kembali ke beranda.', 'sakral-media' ); ?></p>
	<form class="sm-not-found-search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
		<label for="sm-not-found-query"><?php esc_html_e( 'Cari berita di Sakral Media', 'sakral-media' ); ?></label>
		<div>
			<input id="sm-not-found-query" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Masukkan kata kunci berita', 'sakral-media' ); ?>">
			<button type="submit"><?php esc_html_e( 'Cari', 'sakral-media' ); ?></button>
		</div>
	</form>
	<a class="sm-not-found-home" href="<?php echo esc_url( home_url( '/' ) ); ?>">&larr; <?php esc_html_e( 'Kembali ke Beranda', 'sakral-media' ); ?></a>
</main>
<?php get_footer(); ?>
