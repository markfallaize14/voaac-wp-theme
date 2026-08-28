<?php
/**
 * Template part for displaying events custom post type
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package voaac
 */

get_header();

$page = get_queried_object();
$title = is_archive() ? $page->label : $page->labels->name;
$events_page = get_page_by_title('events');
$post_status = $events_page->post_status;

if ($events_page !== null && $post_status == 'publish') {

	$blocks = parse_blocks($events_page->post_content);
	$content = '';

	foreach ($blocks as $block) {
		$content .= render_block( $block );
	}

	echo $content;

} else {
	?>
    <section>
        <div class="section-content">
            <div class="container">
                <div class="row">
                    <div class="col-sm-12 post-title">
                        <h1 class="font002 page-title"><?php echo $title; ?></h1>
                    </div>
                </div>
            </div> 
        </div>
    </section>
    <section>
        <div class="section-content">
            <div class="container">
                <div class="row event-list">
                    <?php 
                    /* Start the Loop */
                    while (have_posts()):
                        the_post();

                        get_template_part('template-parts/content/content', get_post_type());
                    endwhile; ?>
                </div>
            </div>
        </div>
    </section>
	<?php
}

get_footer();
