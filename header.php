<?php
/**
 * The top of every page: <head>, then the navbar.
 * Templates load it with get_header().
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); // WordPress and plugins add their CSS and scripts here. Always keep it. ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="visually-hidden-focusable" href="#content"><?php esc_html_e( 'Skip to content', 'bootplate' ); ?></a>

<?php // Want a light navbar? Remove data-bs-theme="dark". ?>
<nav class="navbar lg:navbar-expand" data-bs-theme="dark" aria-label="<?php esc_attr_e( 'Main', 'bootplate' ); ?>">
	<div class="container">

		<?php if ( has_custom_logo() ) : ?>
			<?php the_custom_logo(); ?>
		<?php else : ?>
			<a class="navbar-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>
		<?php endif; ?>

		<button class="btn-icon navbar-toggler" type="button" data-bs-toggle="drawer" data-bs-target="#main-menu" aria-controls="main-menu" aria-label="<?php esc_attr_e( 'Open menu', 'bootplate' ); ?>">
			<span class="navbar-toggler-icon" aria-hidden="true"></span>
		</button>

		<?php // A drawer on small screens, a row of links on large ones. ?>
		<dialog class="drawer drawer-end" id="main-menu" aria-labelledby="main-menu-title">
			<div class="drawer-header">
				<h2 class="drawer-title fs-lg" id="main-menu-title"><?php esc_html_e( 'Menu', 'bootplate' ); ?></h2>
				<button type="button" class="btn-close" data-bs-dismiss="drawer" aria-label="<?php esc_attr_e( 'Close', 'bootplate' ); ?>"></button>
			</div>
			<div class="drawer-body">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'nav navbar-nav lg:ms-auto',
						'depth'          => 2,
						'fallback_cb'    => false, // No menu yet? Print nothing.
						'walker'         => new Bootplate_Menu_Walker(),
					)
				);
				?>
			</div>
		</dialog>

	</div>
</nav>

<main id="content">
