<?php
/**
 * Template Name: Full width
 *
 * That line above is all it takes to make a page template. Pick it in the editor,
 * under Page > Template. Copy this file and change the name to make your own.
 */

get_header();

while ( have_posts() ) :
	the_post();

	get_template_part( 'parts/hero' );
	?>

	<div class="container py-12">
		<div class="prose"><?php the_content(); ?></div>
	</div>

	<?php
endwhile;

get_footer();
