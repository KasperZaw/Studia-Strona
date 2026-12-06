<?php
/**
 * Funkcje motywu potomnego MF Child.
 *
 * Wszystkie funkcje mają prefiks mf_, aby nie kolidowały z rodzicem i wtyczkami.
 *
 * @package mf-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---------- G1. Arkusz potomka ładowany po arkuszu rodzica ---------- */
add_action( 'wp_enqueue_scripts', 'mf_child_enqueue_styles' );
function mf_child_enqueue_styles() {
	wp_enqueue_style(
		'mf-child-style',
		get_stylesheet_uri(),
		array( 'twenty-twenty-one-style' ),
		wp_get_theme()->get( 'Version' )
	);
}

/* ---------- G3. Tłumaczenia motywu i style w edytorze ---------- */
add_action( 'after_setup_theme', 'mf_child_setup', 11 );
function mf_child_setup() {
	load_child_theme_textdomain( 'mf-child', get_stylesheet_directory() . '/languages' );
	// Ten sam arkusz w edytorze, aby podgląd stylów bloków zgadzał się z frontem.
	add_editor_style( 'style.css' );
}

/* ---------- G3. Filtr: krótsze zajawki ---------- */
add_filter( 'excerpt_length', 'mf_excerpt_length', 20 );
function mf_excerpt_length( $length ) {
	return 25; // Słów w zajawce; domyślnie WordPress wyświetla 55.
}

/* ---------- G3. Filtr: notka pod treścią pojedynczego wpisu ---------- */
add_filter( 'the_content', 'mf_add_note' );
function mf_add_note( $content ) {
	// Tylko główna treść pojedynczego wpisu, nie widżety ani listy.
	if ( is_single() && in_the_loop() && is_main_query() ) {
		$note     = esc_html__( 'Masz pytania o naszą kawę? Napisz do nas.', 'mf-child' );
		$link     = esc_url( home_url( '/kontakt/' ) );
		$label    = esc_html__( 'Przejdź do kontaktu', 'mf-child' );
		$content .= '<p class="mf-note">' . $note . ' <a href="' . $link . '">' . $label . '</a></p>';
	}
	return $content; // Filtr ZAWSZE zwraca wartość.
}

/* ---------- G4. Własne style bloków (panel „Style” w edytorze) ---------- */
add_action( 'init', 'mf_register_block_styles' );
function mf_register_block_styles() {
	register_block_style(
		'core/button',
		array(
			'name'         => 'mf-cien',
			'label'        => __( 'Z cieniem', 'mf-child' ),
			// Dodatkowa klasa .wp-element-button daje specyficzność 0,7,0 – wyższą niż reguła przycisku rodzica (0,6,0).
			'inline_style' => '.wp-block-button.is-style-mf-cien .wp-block-button__link.wp-element-button:not(:hover):not(:active):not(.has-background) {'
				. ' background-color: var(--mf-accent, #8a4520); color: #fbf7f1; }'
				. '.wp-block-button.is-style-mf-cien .wp-block-button__link {'
				. ' box-shadow: 0 5px 0 var(--mf-espresso, #2a1c14); }'
				. '.wp-block-button.is-style-mf-cien .wp-block-button__link:hover {'
				. ' transform: translateY(3px); box-shadow: 0 2px 0 var(--mf-espresso, #2a1c14); }',
		)
	);

	register_block_style(
		'core/group',
		array(
			'name'         => 'mf-karta',
			'label'        => __( 'Karta', 'mf-child' ),
			'inline_style' => '.wp-block-group.is-style-mf-karta {'
				. ' padding: 1.5rem 1.75rem; border: 2px solid var(--mf-accent, #8a4520);'
				. ' border-radius: 16px; background-color: var(--mf-latte, #f1e6d6);'
				. ' color: var(--mf-espresso, #2a1c14); }',
		)
	);
}

/* ---------- B1. Blok dynamiczny „Informacja o firmie” ---------- */
add_action( 'init', 'mf_register_blocks' );
function mf_register_blocks() {
	register_block_type( get_stylesheet_directory() . '/blocks/info-firmy' );
}

/*
 * Wzorce z katalogu patterns/ (te same slugi co w motywie Ziarno: ziarno/hero, ziarno/cta…),
 * dzięki czemu strona główna z MP1 wyświetla się także w motywie potomnym.
 */
add_action( 'init', 'mf_register_pattern_category' );
function mf_register_pattern_category() {
	register_block_pattern_category( 'ziarno', array( 'label' => __( 'Ziarno', 'mf-child' ) ) );
}
