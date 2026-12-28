<?php
/**
 *             ///
 *            (o 0)
 * ======o00o-(_)-o00o======
 * Bootplate
 * https://github.com/jdmdigital/bootplate
 * Made with love by @jdmdigital
 * =========================
 *
 * WordPress runs this file on every page load, before any template.
 * It's where a theme switches features on and loads its CSS and JavaScript.
 */

defined( 'ABSPATH' ) || exit;

require get_template_directory() . '/inc/class-bootplate-menu-walker.php';


/**
 * 1. Tell WordPress what this theme supports.
 */
function bootplate_setup() {
	add_theme_support( 'title-tag' );            // WordPress writes the <title> tag.
	add_theme_support( 'post-thumbnails' );      // Featured images.
	add_theme_support( 'custom-logo' );          // Appearance > Customize > Site Identity.
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'align-wide' );           // Wide and full-width blocks.
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'html5', array( 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );

	// Pages get an Excerpt box, like posts have. It becomes the line under the title.
	add_post_type_support( 'page', 'excerpt' );

	// Make the editor look like the front of the site.
	add_theme_support( 'editor-styles' );
	add_editor_style( array( 'assets/bootstrap/bootstrap.min.css', 'style.css' ) );

	// Fill these in at Appearance > Menus.
	register_nav_menus(
		array(
			'primary' => __( 'Main menu', 'bootplate' ),
			'footer'  => __( 'Footer menu', 'bootplate' ),
		)
	);
}
add_action( 'after_setup_theme', 'bootplate_setup' );


/**
 * 2. Load the CSS and JavaScript.
 */
function bootplate_assets() {
	$theme   = get_template_directory_uri();
	$version = wp_get_theme( get_template() )->get( 'Version' );

	wp_enqueue_style( 'bootstrap', "$theme/assets/bootstrap/bootstrap.min.css", array(), '6.0.0-alpha.2' );
	wp_enqueue_style( 'bootplate', "$theme/style.css", array( 'bootstrap' ), $version );

	// Using a child theme? Its style.css loads last, so it wins.
	if ( is_child_theme() ) {
		wp_enqueue_style( 'bootplate-child', get_stylesheet_uri(), array( 'bootplate' ), wp_get_theme()->get( 'Version' ) );
	}

	// Bootstrap 6 ships as a JavaScript module, so it needs this and not wp_enqueue_script().
	wp_enqueue_script_module( 'bootstrap', "$theme/assets/bootstrap/bootstrap.bundle.min.js", array(), '6.0.0-alpha.2' );

	// WordPress' own script for replying to a comment.
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'bootplate_assets' );


/**
 * 3. Add the widget areas. Fill them in at Appearance > Widgets.
 */
function bootplate_widgets() {
	$areas = array(
		'sidebar' => __( 'Sidebar', 'bootplate' ),
		'footer'  => __( 'Footer', 'bootplate' ),
	);

	foreach ( $areas as $id => $name ) {
		register_sidebar(
			array(
				'id'            => $id,
				'name'          => $name,
				// Footer widgets sit side by side. Sidebar widgets stack.
				'before_widget' => '<div id="%1$s" class="widget %2$s' . ( 'footer' === $id ? ' md:col' : '' ) . '">',
				'after_widget'  => '</div>',
				'before_title'  => '<h2 class="fs-lg">',
				'after_title'   => '</h2>',
			)
		);
	}
}
add_action( 'widgets_init', 'bootplate_widgets' );


/**
 * 4. Keep WordPress and Bootstrap from fighting over two class names.
 *
 * WordPress puts "menu" and "menu-item" on every menu it prints. In Bootstrap 6
 * those are the dropdown component, and a .menu stays hidden until it's opened.
 */
function bootplate_menu_args( $args ) {
	if ( 'menu' === $args['menu_class'] ) {
		$args['menu_class'] = 'list-unstyled';
	}
	return $args;
}
add_filter( 'wp_nav_menu_args', 'bootplate_menu_args' );

function bootplate_menu_item_classes( $classes ) {
	return array_diff( $classes, array( 'menu-item' ) );
}
add_filter( 'nav_menu_css_class', 'bootplate_menu_item_classes' );


/**
 * 5. Page numbers, using Bootstrap's pagination. Called from index.php.
 */
function bootplate_pagination() {
	$links = paginate_links( array( 'type' => 'array' ) );

	if ( ! $links ) {
		return;
	}

	echo '<nav class="mt-12" aria-label="' . esc_attr__( 'Pages', 'bootplate' ) . '"><ul class="pagination justify-content-center">';
	foreach ( $links as $link ) {
		$link = str_replace( 'page-numbers current', 'page-link active', $link );
		$link = str_replace( 'page-numbers', 'page-link', $link );
		echo '<li class="page-item">' . wp_kses_post( $link ) . '</li>';
	}
	echo '</ul></nav>';
}


/* 6. Your code. Go for it. */
