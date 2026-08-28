<?php
/**
 * Template part for displaying a message that posts cannot be found
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package voaac
 */

get_header();

$error_page = get_page_by_title('404');
$post_status = $error_page->post_status;

if ($error_page !== null && $post_status == 'publish') {

	$blocks = parse_blocks($error_page->post_content);
	$content = '';

	foreach ($blocks as $block) {
		$content .= render_block( $block );
	}

	echo $content;

} else {
	?>
	<section class="default-404">
		<div class="section-content">
			<div class="container">
				<div class="row">
					<div class="col-sm-12">
						<h1><?php esc_html_e('404', 'voaac'); ?></h1>
						<p><?php esc_html_e('Sorry but the page you are looking for cannot be found.', 'voaac'); ?></p>
					</div>
				</div>
			</div>
		</div>
	</section>
	<?php
}

get_footer();
