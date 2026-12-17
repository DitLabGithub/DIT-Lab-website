<?php
/**
 * "Bijlage (optioneel)" upload for the detail pages form
 * (article, agenda and vacature pages).
 *
 * WPForms Lite has no file upload field, so this file adds one:
 * 1. Shows an upload field above the "Verzenden" button.
 * 2. Checks the file (max 5 MB, only PDF, Word, JPG or PNG).
 * 3. Adds the file to the email that goes to info@ditlab.nl.
 * 4. Deletes the file from the server right after the email is sent.
 *
 * Only the detail pages form gets the upload, not the contact page form.
 */

// The ID of the "Detail pages form" (WordPress > WPForms > All Forms).
define( 'DITLAB_DETAIL_FORM_ID', 136 );

// Max file size in MB.
define( 'DITLAB_BIJLAGE_MAX_MB', 5 );

/**
 * File types people are allowed to send.
 */
function ditlab_bijlage_allowed_types() {
	return array(
		'pdf'      => 'application/pdf',
		'doc'      => 'application/msword',
		'docx'     => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
		'jpg|jpeg' => 'image/jpeg',
		'png'      => 'image/png',
	);
}

/**
 * Is this the detail pages form?
 */
function ditlab_is_detail_form( $form_data ) {
	return isset( $form_data['id'] ) && (int) $form_data['id'] === DITLAB_DETAIL_FORM_ID;
}

/**
 * 1a. Let the form send files.
 */
add_filter( 'wpforms_frontend_form_atts', function ( $form_atts, $form_data ) {
	if ( ditlab_is_detail_form( $form_data ) ) {
		$form_atts['atts']['enctype'] = 'multipart/form-data';
	}
	return $form_atts;
}, 10, 2 );

/**
 * 1b. Show the upload field above the "Verzenden" button.
 * It looks like the other fields. After picking a file, the file name is shown.
 */
add_action( 'wpforms_display_submit_before', function ( $form_data ) {
	if ( ! ditlab_is_detail_form( $form_data ) ) {
		return;
	}
	?>
	<div class="wpforms-field ditlab-bijlage">
		<label class="ditlab-bijlage__box">
			<input
				type="file"
				name="ditlab_bijlage"
				class="ditlab-bijlage__input"
				accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
				onchange="var t=this.nextElementSibling; t.dataset.empty=t.dataset.empty||t.textContent; t.textContent=this.files.length?this.files[0].name:t.dataset.empty;"
			>
			<span class="ditlab-bijlage__text">Bijlage (optioneel)</span>
		</label>
	</div>
	<?php
} );

/**
 * Show an error message at the top of the form and stop sending.
 */
function ditlab_form_error( $form_id, $message ) {
	$process = method_exists( wpforms(), 'get' ) ? wpforms()->get( 'process' ) : wpforms()->obj( 'process' );
	if ( $process ) {
		$process->errors[ $form_id ]['header'] = $message;
	}
}

/**
 * 2. Check the file when the form is sent.
 * If it's OK, move it to a temporary folder so it can go with the email.
 */
add_action( 'wpforms_process', function ( $fields, $entry, $form_data ) {
	if ( ! ditlab_is_detail_form( $form_data ) ) {
		return;
	}

	// No file chosen: that's fine, it's optional.
	if ( empty( $_FILES['ditlab_bijlage'] ) || UPLOAD_ERR_NO_FILE === $_FILES['ditlab_bijlage']['error'] ) {
		return;
	}

	$file    = $_FILES['ditlab_bijlage'];
	$form_id = $form_data['id'];

	if ( UPLOAD_ERR_OK !== $file['error'] || ! is_uploaded_file( $file['tmp_name'] ) ) {
		ditlab_form_error( $form_id, 'Het uploaden van de bijlage is mislukt. Probeer het opnieuw.' );
		return;
	}

	if ( $file['size'] > DITLAB_BIJLAGE_MAX_MB * 1024 * 1024 ) {
		ditlab_form_error( $form_id, 'De bijlage is te groot (maximaal ' . DITLAB_BIJLAGE_MAX_MB . ' MB).' );
		return;
	}

	// Checks the real file type, not just the name.
	$check = wp_check_filetype_and_ext( $file['tmp_name'], $file['name'], ditlab_bijlage_allowed_types() );
	if ( empty( $check['ext'] ) ) {
		ditlab_form_error( $form_id, 'Dit bestandstype is niet toegestaan. Gebruik PDF, Word, JPG of PNG.' );
		return;
	}

	// Temporary folder outside the website, with a random name.
	$dir = trailingslashit( get_temp_dir() ) . 'ditlab-' . wp_generate_password( 12, false );
	$path = $dir . '/' . sanitize_file_name( $file['name'] );

	if ( ! wp_mkdir_p( $dir ) || ! move_uploaded_file( $file['tmp_name'], $path ) ) {
		ditlab_form_error( $form_id, 'Het uploaden van de bijlage is mislukt. Probeer het opnieuw.' );
		return;
	}

	$GLOBALS['ditlab_bijlage_path'] = $path;
}, 10, 3 );

/**
 * 3. Add the file to the email.
 * Note: keep "Optimize Email Sending" OFF in WPForms > Settings > Email,
 * otherwise the email is sent later and the file is already gone.
 */
add_filter( 'wp_mail', function ( $args ) {
	if ( empty( $GLOBALS['ditlab_bijlage_path'] ) || ! file_exists( $GLOBALS['ditlab_bijlage_path'] ) ) {
		return $args;
	}

	$attachments = $args['attachments'];
	if ( ! is_array( $attachments ) ) {
		$attachments = $attachments ? explode( "\n", str_replace( "\r\n", "\n", $attachments ) ) : array();
	}
	$attachments[]       = $GLOBALS['ditlab_bijlage_path'];
	$args['attachments'] = $attachments;

	return $args;
} );

/**
 * 4. Delete the file when WordPress is done with this request.
 */
add_action( 'shutdown', function () {
	if ( empty( $GLOBALS['ditlab_bijlage_path'] ) ) {
		return;
	}
	$path = $GLOBALS['ditlab_bijlage_path'];
	if ( file_exists( $path ) ) {
		wp_delete_file( $path );
	}
	@rmdir( dirname( $path ) );
} );

/**
 * Dutch / English texts for the detail pages form.
 * TranslatePress can't translate these well (button, thank you message),
 * so we pick the language here. To change a text, edit it below.
 */
function ditlab_is_english() {
	global $TRP_LANGUAGE; // set by TranslatePress, for example "en_US"
	$lang = ! empty( $TRP_LANGUAGE ) ? $TRP_LANGUAGE : get_locale();
	return 0 === strpos( $lang, 'en' );
}

// Button text ("notranslate" = TranslatePress leaves the button alone)
add_filter( 'wpforms_frontend_form_data', function ( $form_data ) {
	if ( ditlab_is_detail_form( $form_data ) ) {
		$form_data['settings']['submit_text']            = ditlab_is_english() ? 'Send' : 'Verzenden';
		$form_data['settings']['submit_text_processing'] = ditlab_is_english() ? 'Sending...' : 'Bezig met verzenden...';
		$form_data['settings']['submit_class']           = 'notranslate';
	}
	return $form_data;
} );

// Thank you message
add_filter( 'wpforms_frontend_confirmation_message', function ( $message, $form_data ) {
	if ( ditlab_is_detail_form( $form_data ) ) {
		return ditlab_is_english()
			? 'Thanks for your message! We will get back to you within 5 working days.'
			: 'Bedankt voor je bericht! We nemen binnen 5 werkdagen contact met je op.';
	}
	return $message;
}, 10, 2 );