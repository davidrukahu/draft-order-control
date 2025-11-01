/**
 * Admin JavaScript for Draft Order Control.
 */
(function($) {
	'use strict';

	$(document).ready(function() {
		// Master toggle handler - sync all condition toggles.
		$('#master_toggle').on('change', function() {
			var isChecked = $(this).is(':checked');
			// Update all condition toggles to match master toggle.
			$('#condition_store_api_checkout_enabled, #condition_rest_api_v4_error_enabled, #condition_rest_api_v3_error_enabled, #condition_admin_manual_enabled').prop('checked', isChecked);
		});
	});

})(jQuery);
