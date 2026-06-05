<?php
/**
 * Template part for displaying a single blog post card
 *
 * @package HQ_Studios
 */

// Block direct access
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$loop_index = get_query_var( 'hq_loop_index', 1 );
$img_class = 'blog-card-img-' . ( ( ( $loop_index - 1 ) % 3 ) + 1 );

$has_thumbnail = has_post_thumbnail();
$thumbnail_url = $has_thumbnail ? get_the_post_thumbnail_url( get_the_ID(), 'large' ) : '';
?>

<div class="blog-card" onclick="window.location.href='<?php the_permalink(); ?>'">
	<div class="blog-card-img <?php echo esc_attr( $img_class ); ?>">
		<div class="blog-card-img-inner" <?php if ( $has_thumbnail ) : ?>style="background-image: url('<?php echo esc_url( $thumbnail_url ); ?>'); background-size: cover; background-position: center;"<?php endif; ?>></div>
		
		<?php
		$categories = get_the_category();
		if ( ! empty( $categories ) ) :
			?>
			<div class="blog-card-tags">
				<?php 
				$count = 0;
				foreach ( $categories as $category ) {
					if ( $count >= 2 ) break;
					echo '<span class="blog-card-tag">' . esc_html( $category->name ) . '</span>';
					$count++;
				}
				?>
			</div>
		<?php endif; ?>
	</div>
	<div class="blog-card-body">
		<h3 class="blog-card-title"><?php the_title(); ?></h3>
		<p class="blog-card-date"><?php echo esc_html( get_the_date() ); ?></p>
	</div>
</div>
