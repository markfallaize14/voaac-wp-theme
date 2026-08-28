<?php
/**
 * Template part for displaying posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package voaac
 */

?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<section>
		<div class="section-content">
			<div class="container">
				<div class="row">
					<div class="col-sm-12 col-md-6">
						<div class="entry-thumbnail">
							<a href="<?php the_permalink(); ?>" class="featured-image" alt="<?php the_title_attribute(); ?>">
								<?php if ( has_post_thumbnail()) : ?>
									<img src="<?php the_post_thumbnail_url('medium') ?>" loading="lazy">
								<?php else : ?>
									<img src="<?php echo get_template_directory_uri(); ?>/assets/images/default-featured-image.jpg" loading="lazy" />
								<?php endif; ?>
							</a>
						</div>
					</div>

					<div class="col-sm-12 col-md-6">
						<div class="entry-header">
							<?php
							if ( is_singular() ) :
								the_title( '<h1 class="entry-title">', '</h1>' );
							else :
								the_title( '<h2 class="entry-title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h2>' );
							endif;

							if ( 'post' === get_post_type() ) :
								?>
								<div class="entry-meta">
									<span class="entry-date"><?php echo get_the_date(); ?></span>
								</div>
							<?php endif; ?>
						</div>

						<div class="entry-content">
							<?php the_excerpt(); ?>
							<a href="<?php the_permalink(); ?>" class="btn btn-primary read-more" alt="<?php the_title_attribute(); ?>">
								Read more
							</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
</article>