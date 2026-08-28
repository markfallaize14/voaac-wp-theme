<?php

add_action('wpcf7_before_send_mail', 'cf7_airship');

function cf7_airship($contact_data)
{
    $submission = WPCF7_Submission::get_instance();

    if(!$submission)
        return;

    $airship_cf7_id = get_field('theme_options_airship_cf7_id', 'option');

    $airship_cf7_ids = explode(',', $airship_cf7_id);

    if(!in_array($contact_data->id, $airship_cf7_ids)) 
    {
        error_log('Got CF7 submission, not sending to Airship, CF7 IDs do not match. CF7 ID is '.$contact_data->id. ', and match array is '.var_export($airship_cf7_ids, true));
        return;
    }

    $airship_account_id = get_field('theme_options_airship_account_id', 'option');
    $airship_access_token = get_field('theme_options_airship_access_token', 'option');

    if(!$airship_account_id || !$airship_access_token)
    {
        error_log('Cannot send to Airship, need Account ID and Access Token.');
        return;
    }

    $posted_data = $submission->get_posted_data();

    $airship_unit_id = '';
    $airship_group_id = '';

    if(!isset($posted_data['venue'][0]))
    {
        error_log('No CF7 field titled venue, cannot grab a unit ID, cannot send form data to Airship.');
        return;
    }

    $venue = get_page_by_title($posted_data['venue'][0], 'OBJECT', 'venues');
    if(!$venue)
    {
        error_log('Cannot find venue post from venue title provided; '.$posted_data['venue'][0].'. Cannot send data to Airship.');
        return;
    }

    $airship_unit_id = get_post_meta($venue->ID, 'airship_unit_id', true);
    if($airship_unit_id == '')
    {
        error_log('No Airship Unit ID, so cannot send data to Airship.');
        return;
    }

    $airship_group_id = get_post_meta($venue->ID, 'airship_group_id', true);
    if($airship_group_id == '')
    {
        error_log('No Airship Group ID, so cannot send data to Airship.');
        return;
    }    

    $airship_data = [
        'account_id' => $airship_account_id,
        'source_name' => 'Web Sign Ups',
        'first_name' => $posted_data['first_name'] ? $posted_data['first_name'] : '',
        'last_name' => $posted_data['last_name'] ? $posted_data['last_name'] : '',
        'email' => $posted_data['email'] ? $posted_data['email'] : '',
        'dob' => $posted_data['date_of_birth'] ? $posted_data['date_of_birth'] : '',
        'mobile_number' => $posted_data['mobile_phone'] ? $posted_data['mobile_phone'] : '',
        'allow_email' => true, //Consent should be implied through on form messaging
		'units' => [
			[
				'id' => $airship_unit_id,
				'groups' => [
					[
						'id' => $airship_group_id
					]
				]
			]
		],        
    ];

    if(isset($posted_data['anniversary_date']) && $posted_data['anniversary_date'] != '')
    {
		$airship_data['udfs'] = [
			[
				'id' => '4200',
				'data' => $posted_data['anniversary_date']
			]
		];
    }

    $airship_data = json_encode($airship_data);

    $curl = curl_init();

	curl_setopt_array($curl, array(
		CURLOPT_URL => "https://api.airship.co.uk/v1/contact",
		CURLOPT_RETURNTRANSFER => 1,
		CURLOPT_POST => 1,
		CURLOPT_POSTFIELDS => $airship_data,
		CURLOPT_HTTPHEADER => array(
			'Content-Type: application/json', 
			"Authorization: Bearer $airship_access_token"),
	));

	$response = curl_exec($curl);
	$err = curl_error($curl);

	curl_close($curl);

	if($err)
		error_log($err);
	else
    {
		$response = json_decode($response);
    }
}

//Validate filter on all "mobile_phone" text inputs in CF7. Airship needs a specific prefix to accept it.
add_filter( 'wpcf7_validate_text*', 'custom_phone_validation_filter', 20, 2 );
add_filter( 'wpcf7_validate_text', 'custom_phone_validation_filter', 20, 2 );

function custom_phone_validation_filter( $result, $tag ) {
    if ( 'mobile_phone' == $tag->name ) {
        $re = '/^(4471|4472|4473|4474|4475|4476|4477|4478|4479|071|072|073|074|075|076|077|078|079)/';

        if (!preg_match($re, $_POST['mobile_phone'], $matches)) {
            $result->invalidate($tag, "This is not a valid mobile phone number (must begin with either 4471, 4472, 4473, 4474, 4475, 4476, 4477, 4478, 4479, 071, 072, 073, 074, 075, 076, 077, 078 or 079).");
        }
    }

    return $result;
}
