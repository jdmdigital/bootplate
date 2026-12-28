<?php
/**
 * The search box. Print it anywhere with get_search_form().
 */
?>
<form class="input-group" role="search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<input class="form-control" type="search" name="s" value="<?php echo get_search_query(); ?>" placeholder="<?php esc_attr_e( 'Search', 'bootplate' ); ?>" aria-label="<?php esc_attr_e( 'Search', 'bootplate' ); ?>">
	<button class="btn-solid theme-primary" type="submit"><?php esc_html_e( 'Search', 'bootplate' ); ?></button>
</form>
