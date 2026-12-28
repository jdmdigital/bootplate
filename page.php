<?php
/**
 * One page. The other layouts are in page-templates/.
 */

get_header();

while ( have_posts() ) :
	the_post();

	get_template_part( 'parts/hero' );
	?>

	<div class="container py-12">
		<div class="row justify-content-center">
			<div class="lg:col-8 reading-column">
				<div class="prose"><?php the_content(); ?></div>
				<?php
				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
				?>
			</div>
		</div>
	</div>

	<?php
endwhile;

get_footer();
