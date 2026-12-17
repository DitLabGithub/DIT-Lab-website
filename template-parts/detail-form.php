<?php
/**
 * Contact block at the bottom of article, agenda and vacature pages:
 * the headings, the "Reactie binnen 5 werkdagen" line and the form.
 *
 * - Change the fields or where the emails go: WordPress > WPForms > All Forms ("Detail pages form").
 * - The "Bijlage" (attachment) field is added in inc/detail-form-upload.php.
 * - The look is in src/input.css (search for ".detail-form").
 */
?>
<section class="detail-form max-w-2xl mx-auto px-6 py-16">
	<h2 class="text-3xl font-bold text-ditlab-teal">Heb je vragen of wil je meer weten?</h2>
	<h3 class="text-3xl font-bold text-ditlab-teal mb-3">Neem gerust contact op</h3>
	<p class="text-black mb-6">Reactie binnen 5 werkdagen</p>

	<?php
	if ( function_exists( 'wpforms_display' ) ) {
		wpforms_display( DITLAB_DETAIL_FORM_ID, false, false ); // false, false = hide the form title and description
	}
	?>
</section>
