<?php
/**
 * Comments and the comment form. Loaded by comments_template().
 */

// Don't give away the comments on a password-protected post.
if ( post_password_required() ) {
	return;
}

$required = get_option( 'require_name_email' ) ? ' required' : '';
$visitor  = wp_get_current_commenter();
?>
<section id="comments" class="mt-12">

	<?php if ( have_comments() ) : ?>
		<h2 class="fs-2xl"><?php comments_number(); ?></h2>
		<ol class="comment-list">
			<?php wp_list_comments( array( 'style' => 'ol', 'avatar_size' => 40 ) ); ?>
		</ol>
		<?php the_comments_pagination(); ?>
	<?php endif; ?>

	<?php
	comment_form(
		array(
			'title_reply_before' => '<h2 id="reply-title" class="fs-2xl">',
			'title_reply_after'  => '</h2>',
			'class_submit'       => 'btn-solid theme-primary',
			'comment_field'      => '<p><label class="form-label" for="comment">' . esc_html__( 'Comment', 'bootplate' ) . '</label>
				<textarea class="form-control" id="comment" name="comment" rows="5" required></textarea></p>',
			'fields'             => array(
				'author' => '<p><label class="form-label" for="author">' . esc_html__( 'Name', 'bootplate' ) . '</label>
					<input class="form-control" id="author" name="author" autocomplete="name" value="' . esc_attr( $visitor['comment_author'] ) . '"' . $required . '></p>',
				'email'  => '<p><label class="form-label" for="email">' . esc_html__( 'Email', 'bootplate' ) . '</label>
					<input class="form-control" id="email" name="email" type="email" autocomplete="email" value="' . esc_attr( $visitor['comment_author_email'] ) . '"' . $required . '></p>',
			),
		)
	);
	?>

</section>
