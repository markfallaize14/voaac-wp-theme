<?php

function acf_add_block__newsletter() {

    if( function_exists('acf_register_block_type') ) {
        acf_register_block_type(array(
            'name'              => 'newsletter',
            'title'             => __('Newsletter Signup'),
            'description'       => __('Output a full width newsletter signup block.'),
            'render_template'   => get_theme_file_path().'/template-parts/blocks/newsletter.php',
            'category'          => 'voaac',
            'keywords'          => array('newsletter', 'signup'),
			'example'         	=> array(
				'attributes' => array(
					'data' => [
						'_is_preview' => 'true',
						'_preview_url' => get_template_directory_uri().'/assets/images/blocks/newsletter.jpg',
					],
				),
			),
        ));
    }
}
add_action('acf/init', 'acf_add_block__newsletter');

function acf_add_field_group__newsletter() {
	
	acf_add_local_field_group(array(
		'key' => 'group_newsletter',
		'title' => 'Newsletter Signup',
		'fields' => array (
			array (
				'key' => 'field_newsletter_background_image',
				'label' => 'Hero Background Image',
				'name' => 'newsletter_background_image',
				'type' => 'image',
            ),
			array (
				'key' => 'field_newsletter_alignment',
				'label' => 'Alignment',
				'name' => 'newsletter_alignment',
				'type' => 'select',
				'choices' => array(
					'cta-align-left' => 'Left',
					'cta-align-center' => 'Center',
					'cta-align-right' => 'Right'
				),
                'default_value' => 'cta-align-center',
            ),
			array (
				'key' => 'field_newsletter_style',
				'label' => 'Style',
				'name' => 'newsletter_style',
				'type' => 'select',
				'choices' => array(
					'cta-style-transparent-dark' => 'Transparent Background / Dark Text',
					'cta-style-transparent-light' => 'Transparent Background / Light Text'
				),
                'default_value' => 'cta-style-transparent-light',
            ),
			array (
				'key' => 'field_newsletter_heading',
				'label' => 'Heading',
				'name' => 'newsletter_heading',
				'type' => 'text',
				'default_value' => 'Don&#39;t Miss a Thing',
            ),
			array (
				'key' => 'field_newsletter_text',
				'label' => 'Text',
				'name' => 'newsletter_text',
				'type' => 'textarea',
				'default_value' => 'Join our mailing list to receive offers and news',
            ),
			array (
				'key' => 'field_newsletter_link',
				'label' => 'Link',
				'name' => 'newsletter_link',
				'type' => 'text',
				'default_value' => '/',
            ),
			array (
				'key' => 'field_newsletter_link_text',
				'label' => 'Link Text',
				'name' => 'newsletter_link_text',
				'type' => 'text',
				'default_value' => 'Sign Up',
            ),
			array (
				'key' => 'field_newsletter_link_target',
				'label' => 'Link Target',
				'name' => 'newsletter_link_target',
				'type' => 'radio',
				'choices' => array(
					'_self' => 'Same Window / Tab',
					'_blank' => 'New Window / Tab'
				),
				'default_value' => '_self',
            )
		),
		'location' => array (
			array (
				array (
					'param' => 'block',
					'operator' => '==',
					'value' => 'acf/newsletter',
				),
			),
		),
	));
	
}
add_action('acf/init', 'acf_add_field_group__newsletter');