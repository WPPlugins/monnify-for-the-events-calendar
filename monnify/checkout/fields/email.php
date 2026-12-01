<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
/**
 * Tickets Commerce: Checkout - Email Address field
 */

$mnfy_tec_field_classes = [
	'tribe-common-b2',
	'tribe-tickets__commerce-checkout-purchaser-info-form-field',
	'tribe-tickets__commerce-checkout-purchaser-info-form-field-email',
	'tribe-common-form-control-text__input',
	'tribe-tickets__form-field-input',
];

$mnfy_tec_email_address = '';
if ( is_user_logged_in() ) {
	$mnfy_tec_user_data = get_userdata( get_current_user_id() );
	if ( isset( $mnfy_tec_user_data->user_email ) ) {
		$mnfy_tec_email_address = $mnfy_tec_user_data->user_email;
	}
}
?>
<div class="tribe-tickets__commerce-checkout-purchaser-info-field tribe-tickets__form-field tribe-tickets__form-field--email">
	<div class="tribe-tickets__form-field-input-wrapper">
		<input
			type="email"
			id="tec-tc-purchaser-email"
			name="purchaser-email"
			autocomplete="off"
			<?php tribe_classes( $mnfy_tec_field_classes ); ?>
			required
			value="<?php echo esc_attr( $mnfy_tec_email_address ); ?>"
		/>
	</div>
</div>
