<?php
/**
 * One post in a list. index.php prints one of these for each post.
 */
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'card h-100' ); ?>>
	<?php the_post_thumbnail( 'medium_large', array( 'class' => 'card-img-top img-fluid' ) ); ?>
	<div class="card-body">
		<h2 class="fs-xl">
			<?php // .stretched-link makes the whole card clickable. ?>
			<a class="stretched-link fg-body text-decoration-none" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h2>
		<p class="fg-2 fs-sm"><?php echo esc_html( get_the_date() ); ?></p>
		<?php the_excerpt(); ?>
	</div>
</article>
