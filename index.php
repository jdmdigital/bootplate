<?php
/**
 * Every list of posts: the blog, categories, tags, dates, authors, and search.
 *
 * WordPress falls back to index.php when it can't find a more specific template.
 * Want categories to look different? Copy this file to category.php and edit it.
 * That's the "template hierarchy": https://developer.wordpress.org/themes/basics/template-hierarchy/
 */

if ( is_search() ) {
	/* translators: %s: what the visitor searched for. */
	$title = sprintf( __( 'Results for “%s”', 'bootplate' ), get_search_query( false ) );
} elseif ( is_archive() ) {
	$title = wp_strip_all_tags( get_the_archive_title() );
} elseif ( is_home() && ! is_front_page() ) {
	$title = single_post_title( '', false );
} else {
	$title = get_bloginfo( 'name' );
}

$lead = is_archive() ? get_the_archive_description() : '';
if ( is_home() && is_front_page() ) {
	$lead = get_bloginfo( 'description' );
}

get_header();
get_template_part( 'parts/hero', null, array( 'title' => $title, 'lead' => $lead ) );
?>

<div class="container py-12">
	<?php if ( have_posts() ) : ?>

		<div class="row row-cols-1 md:row-cols-2 lg:row-cols-3 g-7">
			<?php
			// This is "the Loop". It runs once for each post.
			while ( have_posts() ) :
				the_post();
				?>
				<div class="col"><?php get_template_part( 'parts/card' ); ?></div>
			<?php endwhile; ?>
		</div>

		<?php bootplate_pagination(); ?>

	<?php else : ?>

		<p><?php esc_html_e( 'Nothing here. Try a search?', 'bootplate' ); ?></p>
		<?php get_search_form(); ?>

	<?php endif; ?>
</div>

<?php
get_footer();
