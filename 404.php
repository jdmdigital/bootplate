<?php
/**
 * Page not found.
 */

get_header();
get_template_part( 'parts/hero', null, array( 'title' => __( 'Page not found', 'bootplate' ) ) );
?>

<div class="container py-12">
	<p><?php esc_html_e( 'That page moved or never existed. Try a search?', 'bootplate' ); ?></p>
	<?php get_search_form(); ?>
</div>

<?php
get_footer();
