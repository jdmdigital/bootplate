<?php
/**
 * Fills a brand-new WordPress with sample content for the live demo.
 *
 * Only demo/blueprint.json runs this. The theme never loads it, and you can
 * delete the whole demo folder from your own copy.
 */

defined( 'ABSPATH' ) || exit;

// Never touch a site that already has content of its own.
if ( wp_count_posts()->publish > 1 ) {
	return;
}

wp_set_current_user( 1 );

$add = function ( $type, $title, $html, $extra = array() ) {
	return wp_insert_post(
		wp_slash(
			array(
				'post_type'    => $type,
				'post_title'   => $title,
				'post_content' => $html,
				'post_status'  => 'publish',
			) + $extra
		)
	);
};

$file = function ( $name ) {
	return file_get_contents( __DIR__ . "/$name.html" );
};

// Clear out what WordPress installs with.
wp_delete_post( 1, true );
wp_delete_post( 2, true );

// Pages.
$home       = $add( 'page', 'Bootplate', $file( 'home' ), array( 'post_excerpt' => 'A dead-simple Bootstrap 6 starter theme for WordPress.' ) );
$components = $add( 'page', 'Components', $file( 'components' ), array( 'post_excerpt' => 'Bootstrap 6 markup, pasted straight into the editor.' ) );
$blog       = $add( 'page', 'Blog', '' );
$text       = '<!-- wp:paragraph --><p>This page uses the <strong>%s</strong> template. Pick one in the editor, under Page &gt; Template.</p><!-- /wp:paragraph -->';
$default    = $add( 'page', 'Default layout', sprintf( $text, 'default' ) );
$full       = $add( 'page', 'Full width', sprintf( $text, 'Full width' ), array( 'page_template' => 'page-templates/full-width.php' ) );
$sidebar    = $add( 'page', 'Sidebar', sprintf( $text, 'Sidebar' ), array( 'page_template' => 'page-templates/sidebar.php' ) );

// Posts.
$post = $add( 'post', 'Everything the editor can throw at it', $file( 'post' ) );
$add( 'post', 'Your CSS always wins', '<!-- wp:paragraph --><p>Bootstrap 6 keeps its CSS in cascade layers. The theme\'s style.css isn\'t in one, so any rule you write there beats Bootstrap without !important.</p><!-- /wp:paragraph -->' );
$add( 'post', 'Dark mode is built in', '<!-- wp:paragraph --><p>Bootstrap 6 follows the visitor\'s light or dark setting. To pick one for everybody, add data-bs-theme="light" or data-bs-theme="dark" to the html tag in header.php.</p><!-- /wp:paragraph -->' );

wp_insert_comment(
	array(
		'comment_post_ID'  => $post,
		'comment_author'   => 'A happy visitor',
		'comment_content'  => 'Comments work too.',
		'comment_approved' => 1,
	)
);

// The menu, with one dropdown.
$menu = wp_create_nav_menu( 'Main' );
$link = function ( $page, $parent = 0, $title = '' ) use ( $menu ) {
	return wp_update_nav_menu_item(
		$menu,
		0,
		array(
			'menu-item-object-id' => $page,
			'menu-item-object'    => 'page',
			'menu-item-type'      => 'post_type',
			'menu-item-status'    => 'publish',
			'menu-item-parent-id' => $parent,
			'menu-item-title'     => $title,
		)
	);
};
$link( $home, 0, 'Home' );
$link( $components );
$layouts = wp_update_nav_menu_item( $menu, 0, array( 'menu-item-title' => 'Layouts', 'menu-item-url' => '#', 'menu-item-status' => 'publish' ) );
$link( $default, $layouts );
$link( $full, $layouts );
$link( $sidebar, $layouts );
$link( $blog );
set_theme_mod( 'nav_menu_locations', array( 'primary' => $menu ) );

// Widgets.
update_option( 'widget_search', array( 2 => array( 'title' => 'Search' ), '_multiwidget' => 1 ) );
update_option( 'widget_recent-posts', array( 2 => array( 'title' => 'Recent posts', 'number' => 5 ), '_multiwidget' => 1 ) );
update_option( 'widget_nav_menu', array( 2 => array( 'title' => 'Menu', 'nav_menu' => $menu ), '_multiwidget' => 1 ) );
wp_set_sidebars_widgets( array( 'sidebar' => array( 'search-2', 'recent-posts-2', 'nav_menu-2' ), 'footer' => array() ) );

// Settings.
update_option( 'blogname', 'Bootplate' );
update_option( 'blogdescription', 'Bootstrap 6 for WordPress, kept simple.' );
update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $home );
update_option( 'page_for_posts', $blog );
