<?php
/**
 * Title: Opinie klientów
 * Slug: mojafirma/opinie
 * Categories: testimonials
 * Description: Trzy cytaty klientów w kolumnach na ciemnozielonym tle.
 *
 * @package mojafirma
 */

$mojafirma_opinie = array(
	array(
		'quote'  => __( 'Najlepsza Etiopia, jaką piłam w domu. Paczka przyszła dwa dni po wypaleniu.', 'mojafirma' ),
		'author' => __( 'Anna, Kraków', 'mojafirma' ),
	),
	array(
		'quote'  => __( 'Warsztaty z przelewów otworzyły mi oczy. Wreszcie wiem, jak dobrać mielenie.', 'mojafirma' ),
		'author' => __( 'Michał, Warszawa', 'mojafirma' ),
	),
	array(
		'quote'  => __( 'Kawa dla naszego biura zawsze na czas, a zespół pyta o kolejne odmiany.', 'mojafirma' ),
		'author' => __( 'Ola, kierowniczka biura', 'mojafirma' ),
	),
);
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}},"elements":{"heading":{"color":{"text":"var:preset|color|base"}}}},"backgroundColor":"accent-3","textColor":"base","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-base-color has-accent-3-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--40)">
<!-- wp:heading {"textAlign":"center","fontSize":"x-large"} -->
<h2 class="wp-block-heading has-text-align-center has-x-large-font-size"><?php esc_html_e( 'Co mówią klienci', 'mojafirma' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:columns {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"},"blockGap":{"left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns alignwide" style="margin-top:var(--wp--preset--spacing--50)">
<?php foreach ( $mojafirma_opinie as $mojafirma_opinia ) : ?>
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:quote {"style":{"border":{"left":{"color":"var:preset|color|base","width":"4px","style":"solid"}}}} -->
<blockquote class="wp-block-quote" style="border-left-color:var(--wp--preset--color--base);border-left-width:4px;border-left-style:solid">
<!-- wp:paragraph -->
<p><?php echo esc_html( $mojafirma_opinia['quote'] ); ?></p>
<!-- /wp:paragraph -->
<cite><?php echo esc_html( $mojafirma_opinia['author'] ); ?></cite></blockquote>
<!-- /wp:quote -->
</div>
<!-- /wp:column -->
<?php endforeach; ?>
</div>
<!-- /wp:columns -->
<!-- wp:paragraph {"align":"center","fontSize":"small"} -->
<p class="has-text-align-center has-small-font-size"><?php esc_html_e( 'Opinie są fikcyjne i zostały wygenerowane przez AI na potrzeby projektu studenckiego.', 'mojafirma' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
