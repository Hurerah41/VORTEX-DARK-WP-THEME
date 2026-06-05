<?php
/**
 * Custom template tags for this theme
 *
 * @package HQ_Studios
 */

if ( ! function_exists( 'hq_posted_on' ) ) :
	/**
	 * Prints HTML with meta information for the current post-date/time.
	 */
	function hq_posted_on() {
		$time_string = '<time class="entry-date published updated" datetime="%1$s">%2$s</time>';
		if ( get_the_time( 'U' ) !== get_the_modified_time( 'U' ) ) {
			$time_string = '<time class="entry-date published" datetime="%1$s">%2$s</time>';
		}

		$time_string = sprintf(
			$time_string,
			esc_attr( get_the_date( DATE_W3C ) ),
			esc_html( get_the_date() )
		);

		$posted_on = sprintf(
			/* translators: %s: post date. */
			esc_html_x( '%s', 'post date', 'hqstudios' ),
			$time_string
		);

		echo '<span class="posted-on">' . $posted_on . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
endif;

if ( ! function_exists( 'hq_posted_by' ) ) :
	/**
	 * Prints HTML with meta information for the current author.
	 */
	function hq_posted_by() {
		$byline = sprintf(
			/* translators: %s: post author. */
			esc_html_x( 'by %s', 'post author', 'hqstudios' ),
			'<span class="author vcard"><a class="url fn n" href="' . esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ) . '">' . esc_html( get_the_author() ) . '</a></span>'
		);

		echo '<span class="byline"> ' . $byline . ' </span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
endif;

if ( ! function_exists( 'hq_reading_time' ) ) :
	/**
	 * Calculates reading time of post content.
	 */
	function hq_reading_time() {
		$content = get_post_field( 'post_content', get_the_ID() );
		$word_count = str_word_count( strip_tags( $content ) );
		$readingtime = ceil( $word_count / 200 );

		if ( $readingtime == 1 ) {
			$timer = esc_html__( ' min read', 'hqstudios' );
		} else {
			$timer = esc_html__( ' mins read', 'hqstudios' );
		}
		
		return $readingtime . $timer;
	}
endif;

if ( ! function_exists( 'hq_pagination' ) ) :
	/**
	 * Displays standard navigation with page numbers.
	 */
	function hq_pagination() {
		the_posts_pagination(
			array(
				'mid_size'  => 2,
				'prev_text' => sprintf(
					'<svg viewBox="0 0 21 21" fill="none" style="width: 1.6rem; height: 1.6rem; transform: rotate(-90deg);"><path d="M10.281 2.885V17.885" stroke="currentColor" stroke-width="2"/><path d="M2.781 10.385L10.281 17.885L17.781 10.385" stroke="currentColor" stroke-width="2"/></svg><span class="screen-reader-text">%s</span>',
					esc_html__( 'Previous page', 'hqstudios' )
				),
				'next_text' => sprintf(
					'<svg viewBox="0 0 21 21" fill="none" style="width: 1.6rem; height: 1.6rem; transform: rotate(90deg);"><path d="M10.281 2.885V17.885" stroke="currentColor" stroke-width="2"/><path d="M2.781 10.385L10.281 17.885L17.781 10.385" stroke="currentColor" stroke-width="2"/></svg><span class="screen-reader-text">%s</span>',
					esc_html__( 'Next page', 'hqstudios' )
				),
				'class'     => 'pagination',
			)
		);
	}
endif;

if ( ! function_exists( 'hq_get_gradient_class' ) ) :
	/**
	 * Maps an index to one of our three core brand gradients: purple, green, cyan
	 */
	function hq_get_gradient_class( $index ) {
		$gradients = array( 'is-purple', 'is-green', 'is-cyan' );
		return $gradients[ $index % count( $gradients ) ];
	}
endif;
