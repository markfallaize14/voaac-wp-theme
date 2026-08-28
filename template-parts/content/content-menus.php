<?php
/**
 * Template part for displaying page content in page.php
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package voaac
 */

$post_id = get_the_ID();

if ( has_post_thumbnail()) :
	$thumbnail = get_the_post_thumbnail_url();
else :
	$thumbnail = get_template_directory_uri() .'/assets/images/default-featured-image.jpg';
endif;

$venue = get_field('field__menu__choose_venues', $post_id);
$venue_title = $venue[0]->post_title;

?>

<div class="col-sm-12 col-md-6">
	<div id="post-<?php echo $post_id; ?>" class="entry-content-wrapper menu">
		<div class="entry-thumbnail" style="background-image: url('<?php echo $thumbnail; ?>');">
			<a href="<?php the_permalink(); ?>" class="image-link" alt="<?php the_title_attribute(); ?>"></a>
		</div>
		<div class="entry-header">
			<span class="entry-title">
				<a href="<?php echo esc_url(get_permalink()); ?>" rel="bookmark">
					<h4><?php echo the_title(); ?></h4>
					<span><?php echo $venue_title; ?></span>
				</a>
			</span>
		</div>
	</div>
	<a href="<?php the_permalink(); ?>" alt="<?php the_title_attribute(); ?>"></a>
</div>