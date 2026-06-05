<?php
/**
 * The template for displaying comments
 *
 * This is the template that displays the area of the page that contains both the current comments
 * and the comment form.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package HQ_Studios
 */

/*
 * If the current post is protected by a password and
 * the visitor has not yet entered the password we will
 * return early without loading the comments.
 */
if ( post_password_required() ) {
	return;
}
?>

<div id="comments" class="comments-area">

	<?php if ( have_comments() ) : ?>
		<h2 class="comments-title">
			<?php
			$hq_comment_count = get_comments_number();
			if ( '1' === $hq_comment_count ) {
				printf(
					/* translators: 1: title. */
					esc_html__( 'One thought on &ldquo;%1$s&rdquo;', 'hqstudios' ),
					'<span>' . esc_html( get_the_title() ) . '</span>'
				);
			} else {
				printf(
					/* translators: 1: comment count number, 2: title. */
					esc_html( _nx( '%1$s thought on &ldquo;%2$s&rdquo;', '%1$s thoughts on &ldquo;%2$s&rdquo;', $hq_comment_count, 'comments title', 'hqstudios' ) ),
					number_format_i18n( $hq_comment_count ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					'<span>' . esc_html( get_the_title() ) . '</span>'
				);
			}
			?>
		</h2>

		<?php the_comments_navigation(); ?>

		<ol class="comment-list">
			<?php
			wp_list_comments(
				array(
					'style'      => 'ol',
					'short_ping' => true,
					'avatar_size'=> 60,
				)
			);
			?>
		</ol>

		<?php
		the_comments_navigation();

		// If comments are closed and there are comments, let's leave a little note, shall we?
		if ( ! comments_open() ) :
			?>
			<p class="no-comments" style="font-size: 1.4rem; color: var(--text-secondary); text-align: center; margin-top: 4rem;"><?php esc_html_e( 'Comments are closed.', 'hqstudios' ); ?></p>
			<?php
		endif;

	endif; // Check for have_comments().

	// Build custom styling array for comments form fields matching our styles
	$commenter = wp_get_current_commenter();
	$req       = get_option( 'require_name_email' );
	$aria_req  = ( $req ? " aria-required='true'" : '' );

	$fields = array(
		'author' => '<div class="form-row"><div class="form-group">' .
					'<label class="form-label">' . esc_html__( 'Name', 'hqstudios' ) . ( $req ? ' <span class="required">*</span>' : '' ) . '</label>' .
					'<input id="author" name="author" type="text" class="form-input" value="' . esc_attr( $commenter['comment_author'] ) . '" size="30"' . $aria_req . ' placeholder="' . esc_attr__( 'Your name', 'hqstudios' ) . '" />' .
					'</div>',
		'email'  => '<div class="form-group">' .
					'<label class="form-label">' . esc_html__( 'Email', 'hqstudios' ) . ( $req ? ' <span class="required">*</span>' : '' ) . '</label>' .
					'<input id="email" name="email" type="email" class="form-input" value="' . esc_attr( $commenter['comment_author_email'] ) . '" size="30"' . $aria_req . ' placeholder="' . esc_attr__( 'your@email.com', 'hqstudios' ) . '" />' .
					'</div></div>',
		'url'    => '<div class="form-row"><div class="form-group full">' .
					'<label class="form-label">' . esc_html__( 'Website', 'hqstudios' ) . '</label>' .
					'<input id="url" name="url" type="url" class="form-input" value="' . esc_attr( $commenter['comment_author_url'] ) . '" size="30" placeholder="' . esc_attr__( 'Website URL', 'hqstudios' ) . '" />' .
					'</div></div>',
	);

	comment_form(
		array(
			'fields'               => $fields,
			'comment_field'        => '<div class="form-row"><div class="form-group full">' .
									  '<label class="form-label">' . esc_html__( 'Comment', 'hqstudios' ) . ' <span class="required">*</span></label>' .
									  '<textarea id="comment" name="comment" class="form-textarea" cols="45" rows="8" aria-required="true" placeholder="' . esc_attr__( 'Write your comment here...', 'hqstudios' ) . '"></textarea>' .
									  '</div></div>',
			'class_submit'         => 'btn-primary',
			'submit_button'        => '<div class="form-submit"><button name="%1$s" type="submit" id="%2$s" class="%3$s"><span class="btn-arrow"><svg width="21" height="21" viewBox="0 0 21 21" fill="none"><path d="M4.667 4.667L16.333 16.333M16.333 16.333V4.667M16.333 16.333H4.667" stroke="currentColor" stroke-width="2"/></svg></span><span class="btn-text">%4$s</span></button></div>',
			'submit_field'         => '%2$s',
			'comment_notes_before' => '<p class="comment-notes" style="margin-bottom: 2rem;">' . esc_html__( 'Your email address will not be published. Required fields are marked *', 'hqstudios' ) . '</p>',
			'title_reply'          => esc_html__( 'Leave a Reply', 'hqstudios' ),
			'title_reply_to'       => esc_html__( 'Leave a Reply to %s', 'hqstudios' ),
			'cancel_reply_link'    => esc_html__( 'Cancel Reply', 'hqstudios' ),
			'label_submit'         => esc_html__( 'Post Comment', 'hqstudios' ),
		)
	);
	?>

</div><!-- #comments -->
