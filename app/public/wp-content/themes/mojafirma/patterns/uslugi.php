<?php
/**
 * Title: Usługi
 * Slug: mojafirma/uslugi
 * Categories: services
 * Description: Nagłówek sekcji i trzy karty usług ze zdjęciem, tytułem i opisem.
 *
 * @package mojafirma
 */

$mojafirma_uslugi = array(
	array(
		'img'   => 'palarnia.jpg',
		'alt'   => __( 'Piec do palenia kawy w palarni', 'mojafirma' ),
		'title' => __( 'Kawa ziarnista', 'mojafirma' ),
		'text'  => __( 'Single origin i mieszanki palone co tydzień, w paczkach 250 g i 1 kg.', 'mojafirma' ),
	),
	array(
		'img'   => 'barista.jpg',
		'alt'   => __( 'Barista przygotowuje kawę przelewową', 'mojafirma' ),
		'title' => __( 'Warsztaty baristyczne', 'mojafirma' ),
		'text'  => __( 'Kameralne zajęcia z parzenia kawy alternatywnymi metodami i espresso.', 'mojafirma' ),
	),
	array(
		'img'   => 'latte.jpg',
		'alt'   => __( 'Filiżanka latte z wzorem z mlecznej pianki', 'mojafirma' ),
		'title' => __( 'Kawa dla firm', 'mojafirma' ),
		'text'  => __( 'Regularne dostawy kawy do biur i kawiarni wraz z doradztwem w doborze sprzętu.', 'mojafirma' ),
	),
);
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--40)">
<!-- wp:heading {"textAlign":"center","fontSize":"x-large"} -->
<h2 class="wp-block-heading has-text-align-center has-x-large-font-size"><?php esc_html_e( 'Czym się zajmujemy', 'mojafirma' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:columns {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"},"blockGap":{"left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns alignwide" style="margin-top:var(--wp--preset--spacing--50)">
<?php foreach ( $mojafirma_uslugi as $mojafirma_usluga ) : ?>
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"className":"ziarno-card","style":{"spacing":{"padding":{"bottom":"var:preset|spacing|40"}}},"backgroundColor":"accent-2","layout":{"type":"constrained"}} -->
<div class="wp-block-group ziarno-card has-accent-2-background-color has-background" style="padding-bottom:var(--wp--preset--spacing--40)">
<!-- wp:image {"aspectRatio":"3/2","scale":"cover","sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/' . $mojafirma_usluga['img'] ) ); ?>" alt="<?php echo esc_attr( $mojafirma_usluga['alt'] ); ?>" style="aspect-ratio:3/2;object-fit:cover"/></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3,"style":{"spacing":{"padding":{"left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size" style="padding-right:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><?php echo esc_html( $mojafirma_usluga['title'] ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"style":{"spacing":{"padding":{"left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}}} -->
<p style="padding-right:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><?php echo esc_html( $mojafirma_usluga['text'] ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
<?php endforeach; ?>
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
