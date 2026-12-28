<?php
/**
 * The bottom of every page. Templates load it with get_footer().
 */
?>
</main>

<footer class="bg-1 border-top py-12">
	<div class="container">

		<?php if ( is_active_sidebar( 'footer' ) ) : ?>
			<div class="row"><?php dynamic_sidebar( 'footer' ); ?></div>
		<?php endif; ?>

		<div class="d-flex flex-wrap gap-7 justify-content-between fg-2">
			<span>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?></span>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer',
					'container'      => false,
					'menu_class'     => 'list-unstyled d-flex flex-wrap gap-7 mb-0',
					'depth'          => 1,
					'fallback_cb'    => false,
				)
			);
			?>
		</div>

	</div>
</footer>

<?php wp_footer(); // Plugins and the admin bar load here. Always keep it. ?>
</body>
</html>
