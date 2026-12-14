<?php
/**
 * Form shown at the bottom of article, agenda and vacature pages.
 * It uses the same styling as the contact page (.contact-card in src/input.css).
 * To change the fields or where the emails go:
 * WordPress > WPForms > All Forms (no code needed).
 */
$form_id = 136;

if ( function_exists( 'wpforms_display' ) ) : ?>
	<div class="contact-card">
		<?php wpforms_display( $form_id, false, false ); ?>
	</div>
<?php endif; ?>