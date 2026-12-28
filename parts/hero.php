<?php
/**
 * The colored band with the title.
 *
 * On a post or page it uses that page's title, excerpt, and featured image.
 * Other templates pass their own:
 *   get_template_part( 'parts/hero', null, array( 'title' => 'Hello', 'lead' => 'World' ) );
 */

$title = $args['title'] ?? get_the_title();
$lead  = $args['lead'] ?? ( is_singular() && has_excerpt() ? get_the_excerpt() : '' );
$image = is_singular() ? get_the_post_thumbnail_url( null, 'full' ) : '';

// Darken the photo so white text stays readable on top of it.
$style = $image ? 'background-image: linear-gradient(rgb(0 0 0 / .6), rgb(0 0 0 / .6)), url(' . esc_url( $image ) . ')' : '';
?>
<header class="hero text-center"<?php echo $style ? ' style="' . esc_attr( $style ) . '"' : ''; ?>>
	<div class="container">
		<h1 class="fs-5xl"><?php echo wp_kses_post( $title ); ?></h1>
		<?php if ( $lead ) : ?>
			<div class="fs-lg"><?php echo wp_kses_post( $lead ); ?></div>
		<?php endif; ?>
	</div>
</header>
