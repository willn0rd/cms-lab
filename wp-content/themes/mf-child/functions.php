<?php
add_action( 'wp_enqueue_scripts', 'mf_child_enqueue_styles' );
function mf_child_enqueue_styles() {
	wp_enqueue_style(
		'mf-child-style',
		get_stylesheet_uri(),
		array( 'twenty-twenty-one-style' ),
		wp_get_theme()->get( 'Version' )
	);
}

// 1. Akcja: rejestracja domeny tekstowej motywu (i18n)
add_action( 'after_setup_theme', 'mf_child_setup' );
function mf_child_setup() {
	load_child_theme_textdomain( 'mf-child', get_stylesheet_directory() . '/languages' );
}

// 2. Filtr: skrócenie automatycznej zajawki wpisu do 10 słów
add_filter( 'excerpt_length', 'mf_excerpt_length', 20 );
function mf_excerpt_length( $length ) {
	return 10;
}

// 3. Filtr: dopisanie notki pod treścią pojedynczego wpisu blogowego
add_filter( 'the_content', 'mf_add_note' );
function mf_add_note( $content ) {
	// Warunek gwarantuje, że notka pojawi się tylko w głównej treści wpisu (nie w widżetach ani na liście wpisów)
	if ( is_single() && in_the_loop() && is_main_query() ) {
		$note     = esc_html__( 'Masz pytania? Napisz do nas lub umów serwis!', 'mf-child' );
		$content .= '<p class="mf-note" style="margin-top: 1.5rem; padding: 1rem; border-top: 2px solid var(--mf-accent, #1e3a5f); font-weight: 600;">' . $note . '</p>';
	}
	return $content; // Filtr ZAWSZE musi zwrócić zmodyfikowaną wartość!
}

// 4. Akcja: rejestracja własnych stylów bloków w edytorze - G4
add_action( 'init', 'mf_register_block_styles' );
function mf_register_block_styles() {
	// Styl "Z cieniem" dla bloku Przycisk (core/button)
	register_block_style(
		'core/button',
		array(
			'name'         => 'mf-cien',
			'label'        => __( 'Z cieniem', 'mf-child' ),
			'inline_style' => '.wp-block-button.is-style-mf-cien .wp-block-button__link {
				box-shadow: 0 4px 0 var(--mf-accent, #1e3a5f);
				transition: transform 0.15s ease;
			}',
		)
	);

	// Styl "Karta" dla bloku Grupa (core/group)
	register_block_style(
		'core/group',
		array(
			'name'         => 'mf-karta',
			'label'        => __( 'Karta', 'mf-child' ),
			'inline_style' => '.wp-block-group.is-style-mf-karta {
				padding: 1.5rem;
				border: 2px solid var(--mf-accent, #1e3a5f);
				border-radius: 12px;
				background-color: #ffffff;
				color: #1a1a1a;
			}',
		)
	);
}

// 5. Akcja: rejestracja własnego bloku dynamicznego (Zadania B1-B3)
add_action( 'init', 'mf_register_dynamic_blocks' );
function mf_register_dynamic_blocks() {
	register_block_type( get_stylesheet_directory() . '/blocks/info-firmy' );
}