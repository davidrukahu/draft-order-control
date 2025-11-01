<?php
/**
 * Settings page view.
 *
 * @package WCDraftOrderControl
 */

defined( 'ABSPATH' ) || exit;

?>

<div class="wrap">
	<h1><?php echo esc_html__( 'Draft Order Control', 'draft-order-control' ); ?></h1>

	<?php settings_errors( 'wcdoc_settings' ); ?>

	<form method="post" action="">
		<?php wp_nonce_field( 'wcdoc_settings', 'wcdoc_settings_nonce' ); ?>

		<div class="wcdoc-settings-container">
			<!-- Master Toggle -->
			<div class="wcdoc-section">
				<h2><?php echo esc_html__( 'Master Control', 'draft-order-control' ); ?></h2>
				<p class="description">
					<?php echo esc_html__( 'Enable or disable all draft order control features at once.', 'draft-order-control' ); ?>
				</p>
				<table class="form-table">
					<tbody>
						<tr>
							<th scope="row">
								<label for="master_toggle">
									<?php echo esc_html__( 'Enable Draft Order Control', 'draft-order-control' ); ?>
								</label>
							</th>
							<td>
								<label class="wcdoc-toggle">
									<input
										type="checkbox"
										name="master_toggle"
										id="master_toggle"
										value="1"
										<?php checked( $settings['master_toggle'], true ); ?>
									/>
									<span class="wcdoc-toggle-slider"></span>
								</label>
								<p class="description">
									<?php echo esc_html__( 'When enabled/disabled, all condition toggles below will be synchronized to match. When disabled, all conditions are ignored and WooCommerce will use default draft order behavior.', 'draft-order-control' ); ?>
								</p>
							</td>
						</tr>
					</tbody>
				</table>
			</div>

			<!-- Condition Settings -->
			<div class="wcdoc-section">
				<h2><?php echo esc_html__( 'Condition Settings', 'draft-order-control' ); ?></h2>
				<p class="description">
					<?php echo esc_html__( 'Configure each draft order creation condition individually.', 'draft-order-control' ); ?>
				</p>

				<!-- Store API Checkout -->
				<div class="wcdoc-condition-card">
					<h3><?php echo esc_html__( 'Store API Checkout (Block Checkout)', 'draft-order-control' ); ?></h3>
					<p class="description">
						<?php echo esc_html__( 'When enabled, prevents draft orders from being created during block-based checkout. Orders will be created with "pending" status instead (draft orders cannot be completely prevented here as the checkout flow requires an order object).', 'draft-order-control' ); ?>
					</p>
					<table class="form-table">
						<tbody>
							<tr>
								<th scope="row">
									<label for="condition_store_api_checkout_enabled">
										<?php echo esc_html__( 'Prevent Draft Orders', 'draft-order-control' ); ?>
									</label>
								</th>
								<td>
									<label class="wcdoc-toggle">
										<input
											type="checkbox"
											name="conditions[store_api_checkout][enabled]"
											id="condition_store_api_checkout_enabled"
											value="1"
											<?php checked( $settings['conditions']['store_api_checkout']['enabled'], true ); ?>
										/>
										<span class="wcdoc-toggle-slider"></span>
									</label>
								</td>
							</tr>
						</tbody>
					</table>
				</div>

				<!-- REST API v4 Error -->
				<div class="wcdoc-condition-card">
					<h3><?php echo esc_html__( 'REST API v4 Error Recovery', 'draft-order-control' ); ?></h3>
					<p class="description">
						<?php echo esc_html__( 'When enabled, prevents draft orders from being created when REST API v4 order creation fails. Draft orders will be deleted immediately after creation.', 'draft-order-control' ); ?>
					</p>
					<table class="form-table">
						<tbody>
							<tr>
								<th scope="row">
									<label for="condition_rest_api_v4_error_enabled">
										<?php echo esc_html__( 'Prevent Draft Orders', 'draft-order-control' ); ?>
									</label>
								</th>
								<td>
									<label class="wcdoc-toggle">
										<input
											type="checkbox"
											name="conditions[rest_api_v4_error][enabled]"
											id="condition_rest_api_v4_error_enabled"
											value="1"
											<?php checked( $settings['conditions']['rest_api_v4_error']['enabled'], true ); ?>
										/>
										<span class="wcdoc-toggle-slider"></span>
									</label>
								</td>
							</tr>
						</tbody>
					</table>
				</div>

				<!-- REST API v3 Error -->
				<div class="wcdoc-condition-card">
					<h3><?php echo esc_html__( 'REST API v3 Error Recovery', 'draft-order-control' ); ?></h3>
					<p class="description">
						<?php echo esc_html__( 'When enabled, prevents draft orders from being created when REST API v3 order creation fails. Draft orders will be deleted immediately after creation.', 'draft-order-control' ); ?>
					</p>
					<table class="form-table">
						<tbody>
							<tr>
								<th scope="row">
									<label for="condition_rest_api_v3_error_enabled">
										<?php echo esc_html__( 'Prevent Draft Orders', 'draft-order-control' ); ?>
									</label>
								</th>
								<td>
									<label class="wcdoc-toggle">
										<input
											type="checkbox"
											name="conditions[rest_api_v3_error][enabled]"
											id="condition_rest_api_v3_error_enabled"
											value="1"
											<?php checked( $settings['conditions']['rest_api_v3_error']['enabled'], true ); ?>
										/>
										<span class="wcdoc-toggle-slider"></span>
									</label>
								</td>
							</tr>
						</tbody>
					</table>
				</div>

				<!-- Admin Manual Order -->
				<div class="wcdoc-condition-card">
					<h3><?php echo esc_html__( 'Admin Manual Order Creation', 'draft-order-control' ); ?></h3>
					<p class="description">
						<?php echo esc_html__( 'When enabled, prevents draft orders from being created when admins manually create new orders. Draft orders will be deleted immediately after creation.', 'draft-order-control' ); ?>
					</p>
					<table class="form-table">
						<tbody>
							<tr>
								<th scope="row">
									<label for="condition_admin_manual_enabled">
										<?php echo esc_html__( 'Prevent Draft Orders', 'draft-order-control' ); ?>
									</label>
								</th>
								<td>
									<label class="wcdoc-toggle">
										<input
											type="checkbox"
											name="conditions[admin_manual][enabled]"
											id="condition_admin_manual_enabled"
											value="1"
											<?php checked( $settings['conditions']['admin_manual']['enabled'], true ); ?>
										/>
										<span class="wcdoc-toggle-slider"></span>
									</label>
								</td>
							</tr>
						</tbody>
					</table>
				</div>
			</div>

		</div>

		<p class="submit">
			<button type="submit" name="wcdoc_save_settings" class="button button-primary">
				<?php echo esc_html__( 'Save Changes', 'draft-order-control' ); ?>
			</button>
		</p>
	</form>
</div>
