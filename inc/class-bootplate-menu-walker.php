<?php
/**
 * Turns a WordPress menu into a Bootstrap 6 navbar menu. Used in header.php.
 *
 * WordPress prints menus as nested <ul> lists. Bootstrap wants .nav-link on the
 * top level and a .menu full of .menu-item links for each dropdown. A "walker"
 * is how WordPress lets a theme write that HTML itself.
 *
 * You shouldn't need to touch this one.
 */

defined( 'ABSPATH' ) || exit;

class Bootplate_Menu_Walker extends Walker_Nav_Menu {

	/** The top-level item whose dropdown is being printed. */
	private $parent;

	public function start_lvl( &$output, $depth = 0, $args = null ) {
		$output .= '<div class="menu">';

		// The parent only opens the dropdown, so its own page is the first link inside.
		if ( ! in_array( $this->parent->url, array( '', '#' ), true ) ) {
			$output .= $this->link( $this->parent, 'menu-item', $this->parent->current );
		}
	}

	public function end_lvl( &$output, $depth = 0, $args = null ) {
		$output .= '</div>';
	}

	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		if ( $depth > 0 ) {
			$output .= $this->link( $item, 'menu-item', $item->current );
			return;
		}

		$output .= '<li class="nav-item">';
		$active  = $item->current || $item->current_item_ancestor;

		if ( $this->has_children ) {
			$this->parent = $item;
			$output      .= sprintf(
				'<button type="button" class="%s" data-bs-toggle="menu" aria-expanded="false">%s <span aria-hidden="true">&#9662;</span></button>',
				esc_attr( $this->classes( $item, 'nav-link', $active ) ),
				$this->title( $item )
			);
		} else {
			$output .= $this->link( $item, 'nav-link', $active );
		}
	}

	public function end_el( &$output, $item, $depth = 0, $args = null ) {
		if ( 0 === $depth ) {
			$output .= '</li>';
		}
	}

	private function link( $item, $class, $active ) {
		return sprintf(
			'<a class="%s" href="%s"%s%s%s>%s</a>',
			esc_attr( $this->classes( $item, $class, $active ) ),
			esc_url( $item->url ),
			$item->target ? ' target="' . esc_attr( $item->target ) . '"' : '',
			$item->xfn ? ' rel="' . esc_attr( $item->xfn ) . '"' : '',
			$item->current ? ' aria-current="page"' : '',
			$this->title( $item )
		);
	}

	private function title( $item ) {
		return wp_kses_post( apply_filters( 'the_title', $item->title, $item->ID ) );
	}

	/** Bootstrap's class, plus any typed into the "CSS Classes" box at Appearance > Menus. */
	private function classes( $item, $class, $active ) {
		$own = preg_grep( '/^(menu-item|current[-_]|page[-_]item)/', array_filter( (array) $item->classes ), PREG_GREP_INVERT );
		return implode( ' ', array_merge( array( $class ), $active ? array( 'active' ) : array(), $own ) );
	}
}
