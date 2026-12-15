<?php
/**
 * Purchase Orders Page 2: Issue New Purchase Order Form
 * File: views/purchase-orders/page-add.php
 *
 * @package VPDLManagement
 * @version 1.3.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! current_user_can( 'vpdl_manage_po' ) && ! current_user_can( 'manage_options' ) ) {
	wp_die( esc_html__( 'Forbidden: Insufficient privileges.', 'vpdl-management' ), 403 );
}

global $wpdb;

$t_supp             = isset( $t_supp ) ? $t_supp : $wpdb->prefix . 'vpdl_suppliers';
$currency           = isset( $currency ) ? (string) $currency : (string) get_option( 'vpdl_currency', '£' );
$vat_rate           = isset( $vat_rate ) ? (float) $vat_rate : (float) get_option( 'vpdl_vat_rate', 20.00 );
$base_url           = isset( $base_url ) ? (string) $base_url : admin_url( 'admin.php?page=vpdl&view=purchase-orders' );
$preset_supplier_id = isset( $preset_supplier_id ) ? absint( $preset_supplier_id ) : ( isset( $_GET['supplier_id'] ) ? absint( $_GET['supplier_id'] ) : 0 );

// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$suppliers = $wpdb->get_results( "SELECT id, company_name, category, phone, email FROM {$t_supp} WHERE status = 'Active' ORDER BY company_name ASC" );
?>

<style>
	.vpdl-po-add-root {
		border-top: 4px solid #D71920 !important;
	}
	.vpdl-po-add-root .vpdl-po-req {
		color: #D71920 !important;
	}
	.vpdl-po-add-root .vpdl-po-items-header {
		background: #0B0B0D !important;
		color: #ffffff !important;
		border-radius: 6px;
		padding: 8px 10px;
	}
	.vpdl-po-add-root .vpdl-po-items-header > div {
		color: #ffffff !important;
	}
	.vpdl-po-add-root .vpdl-btn-add-item {
		border-color: #5482B9 !important;
		color: #5482B9 !important;
		background: rgba(84, 130, 185, 0.08) !important;
		cursor: pointer;
	}
	.vpdl-po-add-root .vpdl-btn-add-item:hover {
		background: #5482B9 !important;
		color: #ffffff !important;
	}
	.vpdl-po-add-root .vpdl-btn-remove-row {
		color: #D71920 !important;
		border-color: rgba(215, 25, 32, 0.28) !important;
		cursor: pointer;
	}
	.vpdl-po-add-root .vpdl-btn-remove-row:hover {
		background: #D71920 !important;
		color: #ffffff !important;
	}
	.vpdl-po-add-root .vpdl-po-summary-box {
		border-top: 3px solid #5C4D8C !important;
	}
	.vpdl-po-add-root .vpdl-po-summary-grand {
		color: #D71920 !important;
		border-top: 2px solid #D71920 !important;
	}
	.vpdl-po-add-root .vpdl-po-btn-submit {
		background: #D71920 !important;
		border-color: #D71920 !important;
		color: #ffffff !important;
		cursor: pointer;
	}
	.vpdl-po-add-root .vpdl-po-btn-submit:hover {
		background: #B01218 !important;
		border-color: #B01218 !important;
	}
</style>

<div class="vpdl-po-card vpdl-po-form-card vpdl-po-add-root" id="vpdlPoAddCard">
	<div class="vpdl-po-form-header" style="display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; flex-wrap: wrap;">
		<div>
			<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 4px;">
				<?php esc_html_e( 'PROCUREMENT & SUPPLY DISPATCH', 'vpdl-management' ); ?>
			</div>
			<h3 class="vpdl-po-form-title">
				<?php echo vpdl_get_svg( 'plus', '', 18 ); ?>
				<span><?php esc_html_e( 'New Purchase Order Requisition', 'vpdl-management' ); ?></span>
			</h3>
			<p class="vpdl-po-form-subtitle">
				<?php esc_html_e( 'Requisition materials, structural components, or sub-contracted technical services.', 'vpdl-management' ); ?>
			</p>
		</div>
		<a href="<?php echo esc_url( add_query_arg( 'sub', 'list', $base_url ) ); ?>" class="vpdl-po-btn-discard" style="text-decoration: none;">
			<?php echo vpdl_get_svg( 'arrow_left', '', 14 ); ?>
			<span><?php esc_html_e( 'Back to Orders', 'vpdl-management' ); ?></span>
		</a>
	</div>

	<form method="POST" action="<?php echo esc_url( admin_url( 'admin.php?page=vpdl' ) ); ?>" id="vpdlPoCreateForm">
		<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
		<input type="hidden" name="vpdl_action" value="create_purchase_order">

		<!-- Row 1: Supplier, Project, and Delivery Date -->
		<div class="vpdl-po-grid-3">
			<div>
				<label for="vpdl_po_supplier_id"><?php esc_html_e( 'Supplier / Vendor', 'vpdl-management' ); ?> <span class="vpdl-po-req">*</span></label>
				<select name="supplier_id" id="vpdl_po_supplier_id" required class="vpdl-po-select">
					<option value=""><?php esc_html_e( '-- Choose Supplier --', 'vpdl-management' ); ?></option>
					<?php if ( is_array( $suppliers ) ) : ?>
						<?php foreach ( $suppliers as $supp ) : ?>
							<option value="<?php echo esc_attr( (string) $supp->id ); ?>" <?php selected( $preset_supplier_id, (int) $supp->id ); ?>>
								<?php echo esc_html( (string) $supp->company_name . ' (' . (string) $supp->category . ')' ); ?>
							</option>
						<?php endforeach; ?>
					<?php endif; ?>
				</select>
				<?php if ( empty( $suppliers ) ) : ?>
					<div style="font-size: 11.5px; margin-top: 6px; color: #D71920;">
						<?php esc_html_e( 'No active suppliers found.', 'vpdl-management' ); ?>
						<a href="<?php echo esc_url( admin_url( 'admin.php?page=vpdl&view=suppliers&sub=add' ) ); ?>" style="color: #5482B9; font-weight: 700;"><?php esc_html_e( 'Register a supplier first', 'vpdl-management' ); ?></a>
					</div>
				<?php endif; ?>
			</div>

			<div>
				<label for="vpdl_po_related_project"><?php esc_html_e( 'Related Project / Site', 'vpdl-management' ); ?> <span class="vpdl-po-req">*</span></label>
				<input type="text" name="related_project" id="vpdl_po_related_project" required class="vpdl-po-input" placeholder="<?php esc_attr_e( 'e.g. 9-11 Chelford Extension', 'vpdl-management' ); ?>">
			</div>

			<div>
				<label for="vpdl_po_expected_delivery"><?php esc_html_e( 'Expected Delivery Date', 'vpdl-management' ); ?> <span class="vpdl-po-req">*</span></label>
				<input type="date" name="expected_delivery" id="vpdl_po_expected_delivery" value="<?php echo esc_attr( current_time( 'Y-m-d' ) ); ?>" required class="vpdl-po-input">
			</div>
		</div>

		<!-- Row 2: Status -->
		<div class="vpdl-po-form-group" style="max-width: 300px;">
			<label for="vpdl_po_status"><?php esc_html_e( 'Initial PO Status', 'vpdl-management' ); ?></label>
			<select name="status" id="vpdl_po_status" class="vpdl-po-select">
				<option value="Pending"><?php esc_html_e( 'Pending Confirmation', 'vpdl-management' ); ?></option>
				<option value="Received"><?php esc_html_e( 'Received & Checked', 'vpdl-management' ); ?></option>
				<option value="Overdue"><?php esc_html_e( 'Overdue Milestone', 'vpdl-management' ); ?></option>
			</select>
		</div>

		<!-- Line Items Section -->
		<div class="vpdl-po-items-section">
			<label><?php esc_html_e( 'Procurement Line Items & Materials', 'vpdl-management' ); ?></label>

			<div class="vpdl-po-items-header">
				<div><?php esc_html_e( 'Item Description', 'vpdl-management' ); ?></div>
				<div><?php esc_html_e( 'Qty', 'vpdl-management' ); ?></div>
				<div>
					<?php
					printf(
						/* translators: %s: currency symbol */
						esc_html__( 'Unit Price (%s)', 'vpdl-management' ),
						esc_html( $currency )
					);
					?>
				</div>
				<div style="text-align: right;"><?php esc_html_e( 'Line Total', 'vpdl-management' ); ?></div>
				<div></div>
			</div>

			<div id="vpdlPoItemsContainer" class="vpdl-po-items-container">
				<div class="vpdl-po-item-row" data-index="0">
					<input type="text" name="items[0][description]" placeholder="<?php esc_attr_e( 'e.g. 203x133x25 UB Universal Steel Beam (6m length)', 'vpdl-management' ); ?>" required class="vpdl-po-input">
					<input type="number" step="1" min="1" name="items[0][quantity]" value="1" required class="vpdl-po-input vpdl-calc-qty">
					<input type="number" step="0.01" min="0" name="items[0][unit_price]" value="0.00" required class="vpdl-po-input vpdl-calc-price">
					<div class="vpdl-po-item-total" style="font-family: monospace; font-weight: 700; color: #0B0B0D;"><?php echo esc_html( $currency ); ?>0.00</div>
					<input type="hidden" name="items[0][total]" class="vpdl-hidden-line-total" value="0.00">
					<button type="button" class="vpdl-btn-remove-row" data-action="remove-row" title="<?php esc_attr_e( 'Remove Row', 'vpdl-management' ); ?>">&times;</button>
				</div>
			</div>

			<button type="button" id="vpdlBtnAddPoRow" class="vpdl-btn-add-item">
				<?php echo vpdl_get_svg( 'plus', '', 14 ); ?>
				<span><?php esc_html_e( 'Add Another Item', 'vpdl-management' ); ?></span>
			</button>
		</div>

		<!-- Totals & Notes -->
		<div class="vpdl-po-totals-grid">
			<div>
				<label for="vpdl_po_notes"><?php esc_html_e( 'Requisition Notes & Delivery Instructions', 'vpdl-management' ); ?></label>
				<textarea name="notes" id="vpdl_po_notes" rows="4" class="vpdl-po-textarea" placeholder="<?php esc_attr_e( 'Site access gates, offloading hoist instructions, site contact...', 'vpdl-management' ); ?>"></textarea>
			</div>

			<div class="vpdl-po-summary-box">
				<div class="vpdl-po-summary-row">
					<span><?php esc_html_e( 'Subtotal Ex. VAT:', 'vpdl-management' ); ?></span>
					<strong id="poDisplaySubtotal" style="font-family: monospace;"><?php echo esc_html( $currency ); ?>0.00</strong>
				</div>
				<div class="vpdl-po-summary-row">
					<span>
						<?php
						printf(
							/* translators: %s: VAT percentage */
							esc_html__( 'VAT (%s%%):', 'vpdl-management' ),
							esc_html( (string) $vat_rate )
						);
						?>
					</span>
					<strong id="poDisplayVat" style="font-family: monospace;"><?php echo esc_html( $currency ); ?>0.00</strong>
				</div>
				<div class="vpdl-po-summary-grand">
					<span><?php esc_html_e( 'Grand Total:', 'vpdl-management' ); ?></span>
					<strong id="poDisplayGrand" style="font-family: monospace;"><?php echo esc_html( $currency ); ?>0.00</strong>
				</div>
				<input type="hidden" name="subtotal" id="poInputSubtotal" value="0.00">
			</div>
		</div>

		<div class="vpdl-po-submit-row">
			<a href="<?php echo esc_url( add_query_arg( 'sub', 'list', $base_url ) ); ?>" class="vpdl-po-btn-discard" style="text-decoration: none;">
				<?php esc_html_e( 'Discard', 'vpdl-management' ); ?>
			</a>
			<button type="submit" class="vpdl-po-btn-submit">
				<?php echo vpdl_get_svg( 'check', '', 16 ); ?>
				<span><?php esc_html_e( 'Issue Purchase Order', 'vpdl-management' ); ?></span>
			</button>
		</div>
	</form>
</div>