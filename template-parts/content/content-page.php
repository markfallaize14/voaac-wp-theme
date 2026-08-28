<?php
/**
 * Template part for displaying page content in page.php
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package voaac
 */

?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<section>
		<?php the_content(); ?>
	</section>
</article>