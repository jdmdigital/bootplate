<?php
/**
 * One blog post.
 */

get_header();

while ( have_posts() ) :
	the_post();

	get_template_part( 'parts/hero' );
	?>

	<article id="post-<?php the_ID(); ?>" <?php post_class( 'container py-12' ); ?>>
		<div class="row justify-content-center">
			<div class="lg:col-8 reading-column">

				<p class="fg-2">
					<?php echo esc_html( get_the_date() ); ?> &middot;
					<?php the_author_posts_link(); ?> &middot;
					<?php the_category( ', ' ); ?>
				</p>

				<div class="prose"><?php the_content(); ?></div>

				<?php
				wp_link_pages(); // Only prints for posts split up with page breaks.
				the_tags( '<p class="mt-9 fg-2">', ', ', '</p>' );
				?>

				<nav class="d-flex flex-wrap justify-content-between gap-5 mt-12" aria-label="<?php esc_attr_e( 'Posts', 'bootplate' ); ?>">
					<span><?php previous_post_link( '&larr; %link' ); ?></span>
					<span><?php next_post_link( '%link &rarr;' ); ?></span>
				</nav>

				<?php
				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
				?>

			</div>
		</div>
	</article>

	<?php
endwhile;

get_footer();
