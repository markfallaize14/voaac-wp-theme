<?php
/**
 * Template part for displaying venues custom post type
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package voaac
 */

get_header();

$page = get_queried_object();
$title = is_archive() ? $page->label : $page->labels->name;
$venues_page = get_page_by_title('venues');
$post_status = $venues_page->post_status;

if ($venues_page !== null && $post_status == 'publish') {

	$blocks = parse_blocks($venues_page->post_content);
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
                <div class="row">
                    <div class="col-12 use-location">
                        <button id="useCurrentLocation" class="btn btn-primary"><i class="fa-solid fa-location-crosshairs"></i> Find My Nearest</button>
                    </div>
                </div>
                <div class="row venue-geolocation-list no-geolocation"></div>
                <div class="row venue-list">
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
