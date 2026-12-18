<?php
/**
 * Zhantall: tema hijo de Hostinger AI Theme.
 */

/*
 * El tema padre arma sus rutas con get_stylesheet_directory(). Este archivo se
 * carga antes que el functions.php del padre, así que definimos aquí las
 * constantes apuntando a la carpeta del padre para que todo siga funcionando.
 */
if ( ! defined( 'HOSTINGER_AI_WEBSITES_THEME_PATH' ) ) {
	define( 'HOSTINGER_AI_WEBSITES_THEME_PATH', get_template_directory() );
}
if ( ! defined( 'HOSTINGER_AI_WEBSITES_ASSETS_URL' ) ) {
	define( 'HOSTINGER_AI_WEBSITES_ASSETS_URL', get_template_directory_uri() . '/assets' );
}

/*
 * El padre encola su CSS y JS con get_stylesheet_directory_uri(), que en un tema
 * hijo apunta al hijo. Corregimos la ruta para que carguen desde el padre.
 */
add_action( 'wp_enqueue_scripts', function () {
	$parent = get_template_directory_uri();

	$styles = wp_styles();
	if ( isset( $styles->registered['hostinger-ai-style'] ) ) {
		$styles->registered['hostinger-ai-style']->src = $parent . '/assets/css/style.min.css';
	}

	$scripts = wp_scripts();
	if ( isset( $scripts->registered['hostinger-ai-scripts'] ) ) {
		$scripts->registered['hostinger-ai-scripts']->src = $parent . '/assets/js/front-scripts.min.js';
	}

	$version = wp_get_theme()->get( 'Version' );
	wp_enqueue_style( 'zhantall-style', get_stylesheet_uri(), array( 'hostinger-ai-style' ), $version );
	wp_enqueue_script( 'zhantall-script', get_theme_file_uri( 'assets/js/zhantall.js' ), array(), $version, true );
}, 20 );

add_action( 'init', function () {
	register_block_pattern_category( 'zhantall', array( 'label' => 'Zhantall' ) );
} );
