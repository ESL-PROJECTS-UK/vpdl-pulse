<?php
/**
 * Schemes Page 1: Construction Scheme & Area Calculator Builder
 * File: views/schemes/page-builder.php
 *
 * @package VPDLManagement
 * @version 1.3.3
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$can_quote = current_user_can( 'vpdl_create_quotes' ) || current_user_can( 'vpdl_access_terminal' ) || current_user_can( 'manage_options' ) || current_user_can( 'vpdl_manage_settings' );
if ( ! $can_quote ) {
	wp_die( esc_html__( 'Access Denied: Insufficient privileges to build construction scheme quotations.', 'vpdl-management' ), 403 );
}

global $wpdb;

$t_cust    = isset( $t_cust ) ? (string) $t_cust : $wpdb->prefix . 'vpdl_customers';
$t_schemes = isset( $t_schemes ) ? (string) $t_schemes : $wpdb->prefix . 'vpdl_schemes';
$currency  = isset( $currency ) ? (string) $currency : (string) get_option( 'vpdl_currency', '£' );
$vat_rate  = isset( $vat_rate ) ? (float) $vat_rate : (float) get_option( 'vpdl_vat_rate', 20 );
$base_url  = isset( $base_url ) ? (string) $base_url : admin_url( 'admin.php?page=vpdl&view=schemes' );

$customers = array();
$schemes   = array();

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$cust_table_exists = $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $t_cust ) );
if ( $cust_table_exists === $t_cust ) {
	$cust_cols = $wpdb->get_col( "SHOW COLUMNS FROM {$t_cust}" );
	$cust_cols = is_array( $cust_cols ) ? $cust_cols : array();

	$select_fields = array( 'id' );
	if ( in_array( 'name', $cust_cols, true ) ) {
		$select_fields[] = 'name';
	} elseif ( in_array( 'customer_name', $cust_cols, true ) ) {
		$select_fields[] = 'customer_name AS name';
	}

	if ( in_array( 'company', $cust_cols, true ) ) {
		$select_fields[] = 'company';
	} elseif ( in_array( 'council_name', $cust_cols, true ) ) {
		$select_fields[] = 'council_name AS company';
	}

	$order_by  = in_array( 'name', $cust_cols, true ) ? 'name ASC' : ( in_array( 'customer_name', $cust_cols, true ) ? 'customer_name ASC' : 'id ASC' );
	$customers = $wpdb->get_results( 'SELECT ' . implode( ', ', $select_fields ) . " FROM {$t_cust} ORDER BY {$order_by}" );
}

$schemes_table_exists = $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $t_schemes ) );
if ( $schemes_table_exists === $t_schemes ) {
	$schemes = $wpdb->get_results( "SELECT * FROM {$t_schemes} ORDER BY id ASC" );
}
// phpcs:enable

$customers = is_array( $customers ) ? $customers : array();
$schemes   = is_array( $schemes ) ? $schemes : array();

$default_schemes = array(
	(object) array(
		'id'          => 1,
		'code'        => 'Scheme 01',
		'title'       => 'Basic Construction Shell',
		'description' => 'Basic construction skeleton, shell conversion, internal plasterboard ready for decorative trades.',
		'rate_sqm'    => 2250.00,
	),
	(object) array(
		'id'          => 2,
		'code'        => 'Scheme 02',
		'title'       => 'Serviced & Plastered Shell',
		'description' => 'Fully plastered and serviced shell that meets all planning, building regulations, and mortgage specs.',
		'rate_sqm'    => 2500.00,
	),
	(object) array(
		'id'          => 3,
		'code'        => 'Scheme 03',
		'title'       => 'Turnkey Full-Finish Build',
		'description' => 'Turnkey full-finish solution including 1st/2nd fix electrics, gas heating, bathrooms, and high-spec flooring.',
		'rate_sqm'    => 3500.00,
	),
);

$display_schemes = ! empty( $schemes ) ? $schemes : $default_schemes;
?>

<style>
	.vpdl-sch-builder-grid {
		display: grid;
		grid-template-columns: minmax(0, 1.35fr) minmax(0, 1fr);
		gap: 20px;
		align-items: start;
	}
	@media (max-width: 960px) {
		.vpdl-sch-builder-grid {
			grid-template-columns: minmax(0, 1fr);
		}
	}
	.vpdl-sch-form-card {
		border-top: 4px solid #D71920 !important;
	}
	.vpdl-sch-tier-card {
		background: #ffffff;
		border: 1px solid var(--vpdl-border-color);
		border-left: 4px solid #5C4D8C;
		border-radius: 10px;
		padding: 16px 18px;
		cursor: pointer;
	}
	.vpdl-sch-tier-card.is-selected {
		border-color: #5482B9 !important;
		border-left: 4px solid #D71920 !important;
		background: rgba(84, 130, 185, 0.05) !important;
	}
	.vpdl-sch-btn-generate {
		height: 42px;
		padding: 0 22px;
		font-weight: 700;
		border-radius: 8px;
		background: #D71920 !important;
		border: 1px solid #D71920 !important;
		color: #ffffff !important;
		cursor: pointer;
		display: inline-flex;
		align-items: center;
		gap: 8px;
	}
	.vpdl-sch-btn-generate:hover {
		background: #B01218 !important;
		border-color: #B01218 !important;
	}
</style>

<div class="vpdl-sch-builder-grid" id="vpdlSchemeBuilderRoot">
	<div class="vpdl-sch-card vpdl-sch-form-card">
		<div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 14px; margin-bottom: 20px; gap: 12px; flex-wrap: wrap;">
			<div>
				<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 3px;">
					<?php esc_html_e( 'CONSTRUCTION AREA ESTIMATOR', 'vpdl-management' ); ?>
				</div>
				<h3 style="margin: 0; font-size: 16px; font-weight: 800; color: var(--vpdl-text-main); display: flex; align-items: center; gap: 8px;">
					<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'plus', '', 16 ) : ''; ?>
					<span><?php esc_html_e( 'Build Area-Based Scheme Quotation', 'vpdl-management' ); ?></span>
				</h3>
			</div>
		</div>

		<form method="POST" action="<?php echo esc_url( admin_url( 'admin.php?page=vpdl' ) ); ?>" id="vpdlSchemeQuoteForm">
			<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
			<input type="hidden" name="vpdl_action" value="create_scheme_quotation">
			<input type="hidden" name="return_view" value="schemes">

			<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 16px; margin-bottom: 18px;">
				<div>
					<label for="vpdl_sch_customer_id" style="display: block; font-size: 12.5px; font-weight: 700; margin-bottom: 6px; color: #0B0B0D;">
						<?php esc_html_e( 'Select Client', 'vpdl-management' ); ?> <span style="color: #D71920;">*</span>
					</label>
					<select name="customer_id" id="vpdl_sch_customer_id" required class="vpdl-sch-select" style="width: 100%; padding: 9px 12px; color: #0B0B0D;">
						<option value=""><?php esc_html_e( '-- Choose Client --', 'vpdl-management' ); ?></option>
						<?php foreach ( $customers as $cust ) : ?>
							<?php
							$c_id      = isset( $cust->id ) ? absint( $cust->id ) : 0;
							$c_name    = ! empty( $cust->name ) ? (string) $cust->name : ( '#' . $c_id );
							$c_company = ! empty( $cust->company ) ? (string) $cust->company : '';
							?>
							<option value="<?php echo esc_attr( (string) $c_id ); ?>">
								<?php
								echo esc_html( $c_name );
								if ( '' !== $c_company ) {
									echo ' (' . esc_html( $c_company ) . ')';
								}
								?>
							</option>
						<?php endforeach; ?>
					</select>
				</div>

				<div>
					<label for="vpdl_sch_floor_area" style="display: block; font-size: 12.5px; font-weight: 700; margin-bottom: 6px; color: #0B0B0D;">
						<?php esc_html_e( 'Floor Area (sq.m)', 'vpdl-management' ); ?> <span style="color: #D71920;">*</span>
					</label>
					<input
						type="number"
						step="0.01"
						min="0"
						name="floor_area"
						id="vpdl_sch_floor_area"
						value="0.00"
						required
						class="vpdl-sch-input"
						style="width: 100%; padding: 9px 12px; font-family: monospace; font-weight: 800; color: #0B0B0D;"
					>
				</div>
			</div>

			<div style="margin-bottom: 18px;">
				<label for="vpdl_sch_scheme_id" style="display: block; font-size: 12.5px; font-weight: 700; margin-bottom: 6px; color: #0B0B0D;">
					<?php esc_html_e( 'Select Construction Scheme', 'vpdl-management' ); ?>
				</label>
				<select name="scheme_id" id="vpdl_sch_scheme_id" class="vpdl-sch-select" style="width: 100%; padding: 9px 12px; font-weight: 700; color: #0B0B0D;">
					<option value="0" data-rate="0"><?php esc_html_e( '-- Select Construction Scheme Tier --', 'vpdl-management' ); ?></option>
					<?php foreach ( $display_schemes as $sch ) : ?>
						<?php
						$s_id    = isset( $sch->id ) ? absint( $sch->id ) : 0;
						$s_code  = ! empty( $sch->code ) ? (string) $sch->code : 'Scheme';
						$s_title = ! empty( $sch->title ) ? (string) $sch->title : '';
						$s_rate  = isset( $sch->rate_sqm ) ? (float) $sch->rate_sqm : 0.0;
						?>
						<option value="<?php echo esc_attr( (string) $s_id ); ?>" data-rate="<?php echo esc_attr( (string) $s_rate ); ?>">
							<?php echo esc_html( $s_code . ' — ' . $s_title . ' (' . $currency . number_format( $s_rate, 2 ) . '/sq.m)' ); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</div>

			<div style="font-size: 11.5px; color: #5C4D8C; font-weight: 700; margin-bottom: 14px;">
				<?php esc_html_e( 'Note: No separate VAT is charged to clients; VAT allowance below is included strictly to help clients budget the total price.', 'vpdl-management' ); ?>
			</div>

			<div style="border-top: 1px solid var(--vpdl-border-color); padding-top: 16px; margin-bottom: 20px; line-height: 1.9;">
				<div style="display: flex; justify-content: space-between; align-items: center; font-size: 13.5px;">
					<span style="font-weight: 700; color: #0B0B0D;"><?php esc_html_e( 'Subtotal (Ex. VAT):', 'vpdl-management' ); ?></span>
					<strong id="vpdlSchSubtotalText" style="font-family: monospace; font-weight: 800; color: #5482B9;"><?php echo esc_html( $currency . '0.00' ); ?></strong>
				</div>
				<div style="display: flex; justify-content: space-between; align-items: center; font-size: 13.5px;">
					<span style="font-weight: 700; color: #0B0B0D;">
						<?php
						printf(
							/* translators: %s: VAT budget rate percentage */
							esc_html__( 'VAT Budget Allowance (%s%%):', 'vpdl-management' ),
							esc_html( rtrim( rtrim( number_format( $vat_rate, 2 ), '0' ), '.' ) )
						);
						?>
					</span>
					<strong id="vpdlSchVatText" style="font-family: monospace; font-weight: 800; color: #5C4D8C;"><?php echo esc_html( $currency . '0.00' ); ?></strong>
				</div>
				<div style="display: flex; justify-content: space-between; align-items: center; font-size: 15px; border-top: 1px solid var(--vpdl-border-color); margin-top: 8px; padding-top: 8px;">
					<span style="font-weight: 800; color: #0B0B0D;"><?php esc_html_e( 'Total Budget Estimate:', 'vpdl-management' ); ?></span>
					<strong id="vpdlSchGrandTotalText" style="font-family: monospace; font-weight: 900; color: #5482B9;"><?php echo esc_html( $currency . '0.00' ); ?></strong>
				</div>
			</div>

			<div class="vpdl-no-print" style="display: flex; justify-content: flex-end; gap: 10px; flex-wrap: wrap;">
				<button type="submit" class="vpdl-sch-btn-generate">
					<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'check', '', 15 ) : ''; ?>
					<span><?php esc_html_e( 'Generate Scheme Quotation', 'vpdl-management' ); ?></span>
				</button>
			</div>
		</form>
	</div>

	<div style="display: flex; flex-direction: column; gap: 14px;" id="vpdlSchemeTierCards">
		<?php foreach ( $display_schemes as $sch ) : ?>
			<?php
			$s_id    = isset( $sch->id ) ? absint( $sch->id ) : 0;
			$s_code  = ! empty( $sch->code ) ? (string) $sch->code : 'Scheme';
			$s_title = ! empty( $sch->title ) ? (string) $sch->title : '';
			$s_desc  = ! empty( $sch->description ) ? (string) $sch->description : '';
			$s_rate  = isset( $sch->rate_sqm ) ? (float) $sch->rate_sqm : 0.0;
			?>
			<div class="vpdl-sch-tier-card" data-scheme-id="<?php echo esc_attr( (string) $s_id ); ?>" data-rate="<?php echo esc_attr( (string) $s_rate ); ?>" role="button" tabindex="0">
				<div style="display: flex; justify-content: space-between; align-items: center; gap: 10px; margin-bottom: 8px; flex-wrap: wrap;">
					<span style="display: inline-block; padding: 3px 10px; border-radius: 6px; font-size: 12px; font-weight: 800; background: rgba(92, 77, 140, 0.12); color: #5C4D8C;">
						<?php echo esc_html( $s_code ); ?>
					</span>
					<span style="font-family: monospace; font-size: 14.5px; font-weight: 900; color: #5482B9; background: rgba(250, 204, 21, 0.25); padding: 2px 8px; border-radius: 4px;">
						<?php echo esc_html( $currency . number_format( $s_rate, 2 ) . ' / sq.m' ); ?>
					</span>
				</div>
				<div style="font-size: 14.5px; font-weight: 800; color: #0B0B0D; margin-bottom: 4px;">
					<?php echo esc_html( $s_title ); ?>
				</div>
				<p style="margin: 0; font-size: 12px; color: var(--vpdl-text-muted); line-height: 1.5;">
					<?php echo esc_html( $s_desc ); ?>
				</p>
			</div>
		<?php endforeach; ?>
	</div>
</div>

<script>
(function() {
	var areaInput = document.getElementById('vpdl_sch_floor_area');
	var schemeSelect = document.getElementById('vpdl_sch_scheme_id');
	var subtotalEl = document.getElementById('vpdlSchSubtotalText');
	var vatEl = document.getElementById('vpdlSchVatText');
	var grandEl = document.getElementById('vpdlSchGrandTotalText');
	var tierCards = document.querySelectorAll('#vpdlSchemeTierCards .vpdl-sch-tier-card');

	var currencySym = <?php echo wp_json_encode( $currency ); ?>;
	var vatPercent = <?php echo wp_json_encode( $vat_rate ); ?>;

	function formatMoney(num) {
		var val = Number.isFinite(num) ? num : 0;
		return currencySym + val.toLocaleString('en-GB', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
	}

	function highlightSelectedCard() {
		var activeId = schemeSelect ? String(schemeSelect.value || '0') : '0';
		tierCards.forEach(function(card) {
			var cid = String(card.getAttribute('data-scheme-id') || '');
			card.classList.toggle('is-selected', activeId !== '0' && cid === activeId);
		});
	}

	function recalculate() {
		var area = areaInput ? parseFloat(areaInput.value) : 0;
		if (!Number.isFinite(area) || area < 0) area = 0;

		var rate = 0;
		if (schemeSelect && schemeSelect.selectedIndex >= 0) {
			var opt = schemeSelect.options[schemeSelect.selectedIndex];
			rate = opt ? parseFloat(opt.getAttribute('data-rate') || '0') : 0;
		}
		if (!Number.isFinite(rate) || rate < 0) rate = 0;

		var subtotal = area * rate;
		var vatAmt = subtotal * (vatPercent / 100);
		var grandTotal = subtotal + vatAmt;

		if (subtotalEl) subtotalEl.textContent = formatMoney(subtotal);
		if (vatEl) vatEl.textContent = formatMoney(vatAmt);
		if (grandEl) grandEl.textContent = formatMoney(grandTotal);

		highlightSelectedCard();
	}

	if (areaInput) {
		areaInput.addEventListener('input', recalculate);
		areaInput.addEventListener('change', recalculate);
	}

	if (schemeSelect) {
		schemeSelect.addEventListener('change', recalculate);
	}

	tierCards.forEach(function(card) {
		function selectCard() {
			var sid = card.getAttribute('data-scheme-id') || '0';
			if (schemeSelect) {
				schemeSelect.value = sid;
				recalculate();
			}
		}
		card.addEventListener('click', selectCard);
		card.addEventListener('keydown', function(e) {
			if (e.key === 'Enter' || e.key === ' ') {
				e.preventDefault();
				selectCard();
			}
		});
	});

	recalculate();
})();
</script>