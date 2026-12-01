<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
/**
 * Tickets Commerce: Checkout - First name field
 */
$mnfy_tec_first_name = '';
if ( is_user_logged_in() ) {
	$mnfy_tec_user_data = get_userdata( get_current_user_id() );
	if ( isset( $mnfy_tec_user_data->first_name ) ) {
		$mnfy_tec_first_name = $mnfy_tec_user_data->first_name;
	}
}

$mnfy_tec_field_classes = [
	'tribe-tickets__commerce-checkout-purchaser-info-form-field',
	'tribe-tickets__commerce-checkout-purchaser-info-form-field-name',
	'tribe-common-form-control-text__input',
	'tribe-tickets__form-field-input',
];
?>
<div class="tribe-tickets__commerce-checkout-purchaser-info-field tribe-tickets__form-field tribe-tickets__form-field--text">
	<input
		type="text"
		id="tec-tc-purchaser-name"
		name="purchaser-name"
		autocomplete="off"
		<?php tribe_classes( $mnfy_tec_field_classes ); ?>
		placeholder="<?php esc_attr_e( 'Name', 'monnify-for-the-events-calendar' ); ?>"
		required
		value="<?php echo esc_attr( $mnfy_tec_first_name ); ?>"
	/>
</div>
