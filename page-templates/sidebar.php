<?php
/**
 * Template Name: Sidebar
 *
 * Fill the sidebar at Appearance > Widgets.
 * Want it on the left? Add the class "order-first" to the <aside>.
 */

get_header();

while ( have_posts() ) :
	the_post();

	get_template_part( 'parts/hero' );
	?>

	<div class="container py-12">
		<div class="row g-12">
			<div class="lg:col-8">
				<div class="prose"><?php the_content(); ?></div>
			</div>
			<aside class="lg:col-4">
				<?php dynamic_sidebar( 'sidebar' ); ?>
			</aside>
		</div>
	</div>

	<?php
endwhile;

get_footer();
