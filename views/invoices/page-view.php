<?php
/**
 * Invoices Page 3: Individual VAT Invoice Dossier & Print-Ready A4 Layout
 * File: views/invoices/page-view.php
 *
 * @package VPDLManagement
 * @version 1.3.3
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! current_user_can( 'vpdl_manage_invoices' ) && ! current_user_can( 'manage_options' ) ) {
	wp_die( esc_html__( 'Unauthorized access.', 'vpdl-management' ), 403 );
}

global $wpdb;

$t_inv      = isset( $t_inv ) ? $t_inv : $wpdb->prefix . 'vpdl_invoices';
$t_cust     = isset( $t_cust ) ? $t_cust : $wpdb->prefix . 'vpdl_customers';
$t_receipts = isset( $t_receipts ) ? $t_receipts : $wpdb->prefix . 'vpdl_receipts';
$currency   = isset( $currency ) ? (string) $currency : (string) get_option( 'vpdl_currency', '£' );
$base_url   = isset( $base_url ) ? (string) $base_url : admin_url( 'admin.php?page=vpdl&view=invoices' );

$vat_number    = isset( $vat_number ) ? (string) $vat_number : (string) get_option( 'vpdl_vat_number', '' );
$reg_no        = isset( $reg_no ) ? (string) $reg_no : (string) get_option( 'vpdl_reg_no', '08456916' );
$business_name = isset( $business_name ) ? (string) $business_name : (string) get_option( 'vpdl_business_name', 'VOLUME PLANNING AND DEVELOPMENTS LIMITED' );
$b_address     = isset( $b_address ) ? (string) $b_address : (string) get_option( 'vpdl_address', 'VPDL - Welsh ICE Ty Merlin, Caerphilly Business Park, Van Rd, Caerphilly CF83 3GS' );
$b_phone       = isset( $b_phone ) ? (string) $b_phone : (string) get_option( 'vpdl_phone', '+447806990035' );
$b_email       = isset( $b_email ) ? (string) $b_email : (string) get_option( 'vpdl_email', 'vpdl.uk@gmail.com' );

$bank_name     = isset( $bank_name ) ? (string) $bank_name : (string) get_option( 'vpdl_bank_name', 'National Westminster Bank Plc' );
$bank_acc_name = isset( $bank_acc_name ) ? (string) $bank_acc_name : (string) get_option( 'vpdl_bank_account_name', $business_name );
$bank_acc_no   = isset( $bank_acc_no ) ? (string) $bank_acc_no : (string) get_option( 'vpdl_bank_account_no', '10214623' );
$bank_sort_cd  = isset( $bank_sort_cd ) ? (string) $bank_sort_cd : (string) get_option( 'vpdl_bank_sort_code', '60-20-12' );
$bank_iban     = isset( $bank_iban ) ? (string) $bank_iban : (string) get_option( 'vpdl_bank_iban', '' );
$bank_swift    = isset( $bank_swift ) ? (string) $bank_swift : (string) get_option( 'vpdl_bank_swift', '' );
$payment_url   = (string) get_option( 'vpdl_payment_link', 'https://paymentrequest.natwestpayit.com/reusable-links/ba12c937-8e11-4b63-824c-52943fb0fd0e' );
$vat_note      = (string) get_option( 'vpdl_vat_budget_note', 'No separate VAT is charged to the client; VAT allowance is added strictly so the client can budget the total price.' );

$invoice_id = isset( $_GET['invoice_id'] ) ? absint( $_GET['invoice_id'] ) : 0;

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$inv_row = $invoice_id > 0 ? $wpdb->get_row(
	$wpdb->prepare(
		"SELECT i.*, c.name AS customer_name, c.phone AS customer_phone, c.email AS customer_email, c.site_address, c.postcode,
				r.receipt_number, r.access_token AS receipt_token
		 FROM {$t_inv} i
		 LEFT JOIN {$t_cust} c ON i.customer_id = c.id
		 LEFT JOIN {$t_receipts} r ON r.invoice_id = i.id
		 WHERE i.id = %d",
		$invoice_id
	)
) : null;
// phpcs:enable

$list_url = add_query_arg( 'sub', 'list', $base_url );

if ( ! $inv_row ) :
	?>
	<div class="vpdl-inv-card vpdl-inv-table-wrap" style="text-align: center; padding: 32px; border-top: 4px solid #D71920;">
		<p style="color: var(--vpdl-text-muted); margin-bottom: 16px;"><?php esc_html_e( 'Requested invoice record was not found.', 'vpdl-management' ); ?></p>
		<a href="<?php echo esc_url( $list_url ); ?>" class="vpdl-inv-btn-view" style="background: #D71920; border-color: #D71920; color: #ffffff; text-decoration: none; display: inline-flex; padding: 8px 16px;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'arrow_left', '', 14 ) : ''; ?>
			<span><?php esc_html_e( 'Back to Invoices', 'vpdl-management' ); ?></span>
		</a>
	</div>
	<?php
	return;
endif;

$logo_url = ! empty( $logo_url ) ? (string) $logo_url : ( function_exists( 'vpdl_get_company_logo_url' ) ? vpdl_get_company_logo_url() : 'https://pulse.vpdl.co.uk/wp-content/uploads/2026/12/logo.png' );
if ( empty( $logo_url ) ) {
	$logo_url = 'https://pulse.vpdl.co.uk/wp-content/uploads/2026/12/logo.png';
}

$company_tag = (string) get_option( 'vpdl_company_tag', 'VPDL Offers Project Management, Civil and Structural Engineering, Planning and Survey Services' );
$items       = json_decode( (string) ( $inv_row->items_json ?? '[]' ), true );
$items       = is_array( $items ) ? $items : array();
$client_name = ! empty( $inv_row->customer_name ) ? (string) $inv_row->customer_name : __( 'Unknown Client', 'vpdl-management' );
$issue_date  = ! empty( $inv_row->created_at ) ? substr( (string) $inv_row->created_at, 0, 10 ) : current_time( 'Y-m-d' );
$pay_status  = ! empty( $inv_row->payment_status ) ? (string) $inv_row->payment_status : 'Unpaid';
$is_paid     = ( 'paid' === strtolower( $pay_status ) );

$public_url  = ! empty( $inv_row->access_token ) ? home_url( '?vpdl_view=invoice&token=' . rawurlencode( (string) $inv_row->access_token ) ) : '';
$receipt_url = ! empty( $inv_row->receipt_token ) ? home_url( '?vpdl_view=receipt&token=' . rawurlencode( (string) $inv_row->receipt_token ) ) : '';
$edit_url    = add_query_arg( array( 'sub' => 'edit', 'invoice_id' => absint( $inv_row->id ) ), $base_url );
?>

<style>
	.vpdl-inv-doc-actionbar {
		max-width: 920px;
		margin: 0 auto 16px auto;
		display: flex;
		align-items: center;
		justify-content: space-between;
		flex-wrap: wrap;
		gap: 10px;
	}
	.vpdl-inv-doc-sheet {
		max-width: 920px;
		margin: 0 auto;
		background: var(--vpdl-card-bg);
		border: 1px solid var(--vpdl-border-color);
		border-top: 4px solid #D71920;
		border-radius: 14px;
		padding: 36px 40px;
		box-shadow: var(--vpdl-shadow-sm);
		color: var(--vpdl-text-main);
		box-sizing: border-box;
	}
	.vpdl-inv-top-banner {
		display: flex;
		justify-content: space-between;
		align-items: flex-start;
		gap: 20px;
		padding-bottom: 22px;
		border-bottom: 2px solid #D71920;
		margin-bottom: 24px;
	}
	.vpdl-inv-brand-col {
		display: flex;
		align-items: flex-start;
		gap: 14px;
		flex: 1 1 56%;
		min-width: 0;
	}
	.vpdl-inv-logo {
		max-height: 58px;
		max-width: 135px;
		width: auto;
		object-fit: contain;
		display: block;
		flex-shrink: 0;
	}
	.vpdl-inv-biz-title {
		font-size: 15.5px;
		font-weight: 800;
		letter-spacing: 0.2px;
		color: var(--vpdl-text-main);
		margin: 0 0 4px 0;
		line-height: 1.3;
	}
	.vpdl-inv-biz-tag {
		font-size: 11px;
		color: #5C4D8C;
		font-weight: 700;
		margin-bottom: 6px;
		line-height: 1.4;
	}
	.vpdl-inv-biz-meta {
		font-size: 10.5px;
		color: var(--vpdl-text-muted);
		line-height: 1.55;
	}
	.vpdl-inv-title-col {
		text-align: right;
		flex: 0 0 auto;
		min-width: 215px;
	}
	.vpdl-inv-type-label {
		font-size: 22px;
		font-weight: 900;
		letter-spacing: 0.8px;
		color: #D71920;
		text-transform: uppercase;
		margin: 0 0 8px 0;
		line-height: 1.1;
	}
	.vpdl-inv-ref-table {
		margin-left: auto;
		border-collapse: collapse;
		font-size: 11.5px;
	}
	.vpdl-inv-ref-table td {
		padding: 3px 0 3px 10px;
		white-space: nowrap;
	}
	.vpdl-inv-ref-table td:first-child {
		color: var(--vpdl-text-muted);
		font-weight: 600;
		text-align: right;
	}
	.vpdl-inv-ref-table td:last-child {
		font-weight: 700;
		font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
		text-align: right;
	}
	.vpdl-inv-info-grid {
		display: grid;
		grid-template-columns: 1fr 1fr;
		gap: 18px;
		margin-bottom: 24px;
	}
	.vpdl-inv-info-box {
		border: 1px solid var(--vpdl-border-color);
		border-left: 3px solid #5C4D8C;
		border-radius: 10px;
		padding: 15px 18px;
		background: rgba(92, 77, 140, 0.03);
	}
	.vpdl-inv-box-heading {
		font-size: 10px;
		font-weight: 800;
		text-transform: uppercase;
		letter-spacing: 0.7px;
		color: #5C4D8C;
		margin-bottom: 8px;
		border-bottom: 1px solid var(--vpdl-border-color);
		padding-bottom: 5px;
	}
	.vpdl-inv-client-name {
		font-size: 14.5px;
		font-weight: 800;
		margin-bottom: 5px;
		line-height: 1.35;
	}
	.vpdl-inv-box-line {
		font-size: 12px;
		color: var(--vpdl-text-muted);
		line-height: 1.6;
	}
	.vpdl-inv-line-table {
		width: 100%;
		border-collapse: collapse;
		margin-bottom: 24px;
		font-size: 12.5px;
	}
	.vpdl-inv-line-table thead th {
		background: #0B0B0D;
		color: #ffffff;
		font-size: 10.5px;
		font-weight: 700;
		text-transform: uppercase;
		letter-spacing: 0.5px;
		padding: 10px 12px;
	}
	.vpdl-inv-line-table thead th:first-child { border-top-left-radius: 6px; }
	.vpdl-inv-line-table thead th:last-child { border-top-right-radius: 6px; }
	.vpdl-inv-line-table tbody td {
		padding: 11px 12px;
		border-bottom: 1px solid var(--vpdl-border-color);
		vertical-align: top;
	}
	.vpdl-inv-line-table tbody tr:nth-child(even) {
		background: rgba(148, 163, 184, 0.04);
	}
	.vpdl-inv-summary-wrap {
		display: flex;
		justify-content: space-between;
		align-items: flex-start;
		gap: 20px;
		margin-bottom: 20px;
	}
	.vpdl-inv-note-box {
		flex: 1 1 auto;
		font-size: 11.5px;
		color: var(--vpdl-text-muted);
		line-height: 1.6;
		padding: 13px 15px;
		border-radius: 8px;
		border: 1px dashed var(--vpdl-border-color);
	}
	.vpdl-inv-totals-card {
		flex: 0 0 285px;
		border: 1px solid var(--vpdl-border-color);
		border-radius: 8px;
		overflow: hidden;
	}
	.vpdl-inv-tot-row {
		display: flex;
		justify-content: space-between;
		padding: 9px 14px;
		font-size: 12.5px;
		border-bottom: 1px solid var(--vpdl-border-color);
	}
	.vpdl-inv-tot-row span:last-child {
		font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
		font-weight: 700;
	}
	.vpdl-inv-tot-grand {
		display: flex;
		justify-content: space-between;
		align-items: center;
		padding: 12px 14px;
		background: <?php echo $is_paid ? '#5482B9' : '#0B0B0D'; ?>;
		color: #ffffff;
		font-size: 14px;
		font-weight: 800;
	}
	.vpdl-inv-tot-grand span:last-child {
		font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
		font-size: 15px;
	}
	.vpdl-inv-print-btn {
		height: 36px;
		padding: 0 16px;
		font-size: 12.5px;
		font-weight: 700;
		background: #D71920;
		color: #ffffff;
		border: 1px solid #D71920;
		border-radius: 8px;
		cursor: pointer;
		display: inline-flex;
		align-items: center;
		gap: 6px;
	}
	.vpdl-inv-print-btn:hover {
		background: #B01218;
		border-color: #B01218;
	}

	@media print {
		@page {
			size: A4 portrait;
			margin: 14mm 14mm 14mm 14mm;
		}
		* {
			-webkit-print-color-adjust: exact !important;
			print-color-adjust: exact !important;
		}
		.vpdl-inv-doc-sheet {
			max-width: 100% !important;
			width: 100% !important;
			border: none !important;
			border-top: 4px solid #D71920 !important;
			border-radius: 0 !important;
			box-shadow: none !important;
			padding: 4mm 6mm !important;
			margin: 0 !important;
			background: #ffffff !important;
			color: #0B0B0D !important;
		}
		.vpdl-inv-biz-title, .vpdl-inv-client-name {
			color: #0B0B0D !important;
		}
		.vpdl-inv-biz-meta, .vpdl-inv-box-line, .vpdl-inv-note-box {
			color: #475569 !important;
		}
		.vpdl-inv-info-box {
			background: #f8fafc !important;
			border: 1px solid #cbd5e1 !important;
			border-left: 3px solid #5C4D8C !important;
			break-inside: avoid;
		}
		.vpdl-inv-line-table thead th {
			background: #0B0B0D !important;
			color: #ffffff !important;
		}
		.vpdl-inv-line-table tbody td {
			border-bottom: 1px solid #e2e8f0 !important;
		}
		.vpdl-inv-summary-wrap {
			break-inside: avoid;
		}
		.vpdl-inv-totals-card {
			flex: 0 0 255px !important;
			border: 1px solid #cbd5e1 !important;
		}
	}
</style>

<!-- Screen Action Bar (Hidden in Print/PDF) -->
<div class="vpdl-inv-doc-actionbar vpdl-no-print">
	<a href="<?php echo esc_url( $list_url ); ?>" class="vpdl-inv-btn-view" style="text-decoration: none; padding: 8px 14px;">
		<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'arrow_left', '', 14 ) : ''; ?>
		<span><?php esc_html_e( 'Back to Invoices', 'vpdl-management' ); ?></span>
	</a>

	<div style="display: flex; gap: 8px; flex-wrap: wrap;">
		<?php if ( ! empty( $receipt_url ) ) : ?>
			<a href="<?php echo esc_url( $receipt_url ); ?>" target="_blank" rel="noopener noreferrer" class="vpdl-inv-btn-view" style="text-decoration: none; padding: 8px 14px; color: #5482B9; border-color: rgba(84, 130, 185, 0.30);">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'receipt', '', 14 ) : ''; ?>
				<span><?php esc_html_e( 'View Paid Receipt', 'vpdl-management' ); ?></span>
			</a>
		<?php endif; ?>

		<a href="<?php echo esc_url( $edit_url ); ?>" class="vpdl-inv-btn-view" style="text-decoration: none; padding: 8px 14px;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'edit', '', 14 ) : ''; ?>
			<span><?php esc_html_e( 'Edit / Settle', 'vpdl-management' ); ?></span>
		</a>

		<button type="button" data-action="print-window" onclick="window.print()" class="vpdl-inv-print-btn">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'printer', '', 14 ) : ''; ?>
			<span><?php esc_html_e( 'Print / Save PDF', 'vpdl-management' ); ?></span>
		</button>
	</div>
</div>

<!-- Print-Ready A4 VAT Invoice Sheet -->
<div class="vpdl-inv-doc-sheet" id="vpdlInvoiceA4Sheet">
	<!-- Document Header -->
	<div class="vpdl-inv-top-banner">
		<div class="vpdl-inv-brand-col">
			<?php if ( ! empty( $logo_url ) ) : ?>
				<img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php echo esc_attr( $business_name ); ?>" class="vpdl-inv-logo">
			<?php endif; ?>
			<div>
				<h2 class="vpdl-inv-biz-title"><?php echo esc_html( $business_name ); ?></h2>
				<?php if ( ! empty( $company_tag ) ) : ?>
					<div class="vpdl-inv-biz-tag"><?php echo esc_html( $company_tag ); ?></div>
				<?php endif; ?>
				<div class="vpdl-inv-biz-meta">
					<?php if ( ! empty( $b_address ) ) : ?>
						<div><?php echo esc_html( $b_address ); ?></div>
					<?php endif; ?>
					<div>
						<?php if ( ! empty( $b_phone ) ) : ?>
							<span><?php esc_html_e( 'Tel/WhatsApp:', 'vpdl-management' ); ?> <?php echo esc_html( $b_phone ); ?></span>
						<?php endif; ?>
						<?php if ( ! empty( $b_email ) ) : ?>
							<?php echo ! empty( $b_phone ) ? ' &bull; ' : ''; ?>
							<span><?php echo esc_html( $b_email ); ?></span>
						<?php endif; ?>
					</div>
					<div>
						<?php if ( ! empty( $reg_no ) ) : ?>
							<span><?php esc_html_e( 'Company Registered in England and Wales No.', 'vpdl-management' ); ?> <strong><?php echo esc_html( $reg_no ); ?></strong></span>
						<?php endif; ?>
						<?php if ( ! empty( $vat_number ) ) : ?>
							<?php echo ! empty( $reg_no ) ? ' &bull; ' : ''; ?>
							<span><?php esc_html_e( 'VAT No:', 'vpdl-management' ); ?> <strong><?php echo esc_html( $vat_number ); ?></strong></span>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</div>

		<div class="vpdl-inv-title-col">
			<div class="vpdl-inv-type-label"><?php esc_html_e( 'Invoice', 'vpdl-management' ); ?></div>
			<table class="vpdl-inv-ref-table">
				<tr>
					<td><?php esc_html_e( 'Invoice Ref:', 'vpdl-management' ); ?></td>
					<td style="color: #5C4D8C;"><?php echo esc_html( (string) $inv_row->invoice_number ); ?></td>
				</tr>
				<tr>
					<td><?php esc_html_e( 'Date of Issue:', 'vpdl-management' ); ?></td>
					<td><?php echo esc_html( $issue_date ); ?></td>
				</tr>
				<tr>
					<td><?php esc_html_e( 'Status:', 'vpdl-management' ); ?></td>
					<td style="color: <?php echo $is_paid ? '#5482B9' : '#D71920'; ?>;">
						<?php echo esc_html( strtoupper( $pay_status ) ); ?>
					</td>
				</tr>
				<?php if ( ! empty( $inv_row->receipt_number ) ) : ?>
					<tr>
						<td><?php esc_html_e( 'Receipt Ref:', 'vpdl-management' ); ?></td>
						<td style="color: #5482B9;"><?php echo esc_html( (string) $inv_row->receipt_number ); ?></td>
					</tr>
				<?php endif; ?>
			</table>
		</div>
	</div>

	<!-- Client & BACS Remittance Boxes -->
	<div class="vpdl-inv-info-grid">
		<div class="vpdl-inv-info-box">
			<div class="vpdl-inv-box-heading"><?php esc_html_e( 'Billed To (Client)', 'vpdl-management' ); ?></div>
			<div class="vpdl-inv-client-name"><?php echo esc_html( $client_name ); ?></div>
			<div class="vpdl-inv-box-line">
				<?php if ( ! empty( $inv_row->site_address ) ) : ?>
					<div><?php echo esc_html( (string) $inv_row->site_address ); ?><?php echo ! empty( $inv_row->postcode ) ? ', ' . esc_html( (string) $inv_row->postcode ) : ''; ?></div>
				<?php elseif ( ! empty( $inv_row->postcode ) ) : ?>
					<div><strong><?php esc_html_e( 'Postcode:', 'vpdl-management' ); ?></strong> <?php echo esc_html( (string) $inv_row->postcode ); ?></div>
				<?php endif; ?>
				<?php if ( ! empty( $inv_row->customer_phone ) ) : ?>
					<div><strong><?php esc_html_e( 'Phone:', 'vpdl-management' ); ?></strong> <?php echo esc_html( (string) $inv_row->customer_phone ); ?></div>
				<?php endif; ?>
				<?php if ( ! empty( $inv_row->customer_email ) ) : ?>
					<div><strong><?php esc_html_e( 'Email:', 'vpdl-management' ); ?></strong> <?php echo esc_html( (string) $inv_row->customer_email ); ?></div>
				<?php endif; ?>
			</div>
		</div>

		<div class="vpdl-inv-info-box">
			<div class="vpdl-inv-box-heading"><?php esc_html_e( 'Please Remit To (Bank Details)', 'vpdl-management' ); ?></div>
			<div class="vpdl-inv-client-name"><?php echo esc_html( $bank_acc_name ); ?></div>
			<div class="vpdl-inv-box-line">
				<div><strong><?php esc_html_e( 'Name of the Bank:', 'vpdl-management' ); ?></strong> <?php echo esc_html( $bank_name ); ?></div>
				<div>
					<strong><?php esc_html_e( 'Account No:', 'vpdl-management' ); ?></strong> <span style="font-family: monospace;"><?php echo esc_html( $bank_acc_no ); ?></span>
					&bull; <strong><?php esc_html_e( 'Sort Code:', 'vpdl-management' ); ?></strong> <span style="font-family: monospace;"><?php echo esc_html( $bank_sort_cd ); ?></span>
				</div>
				<?php if ( ! empty( $bank_iban ) || ! empty( $bank_swift ) ) : ?>
					<div>
						<?php if ( ! empty( $bank_iban ) ) : ?>
							<strong><?php esc_html_e( 'IBAN:', 'vpdl-management' ); ?></strong> <span style="font-family: monospace;"><?php echo esc_html( $bank_iban ); ?></span>
						<?php endif; ?>
						<?php if ( ! empty( $bank_swift ) ) : ?>
							<?php echo ! empty( $bank_iban ) ? ' &bull; ' : ''; ?>
							<strong><?php esc_html_e( 'BIC/SWIFT:', 'vpdl-management' ); ?></strong> <span style="font-family: monospace;"><?php echo esc_html( $bank_swift ); ?></span>
						<?php endif; ?>
					</div>
				<?php endif; ?>
				<div><strong><?php esc_html_e( 'Payment Ref:', 'vpdl-management' ); ?></strong> <span style="font-family: monospace; color: #D71920; font-weight: 700;"><?php echo esc_html( (string) $inv_row->invoice_number ); ?></span></div>
				<?php if ( ! empty( $payment_url ) ) : ?>
					<div><strong><?php esc_html_e( 'Payment Link:', 'vpdl-management' ); ?></strong> <a href="<?php echo esc_url( $payment_url ); ?>" target="_blank" rel="noopener noreferrer" style="color: #5482B9; font-weight: 700;"><?php esc_html_e( 'CLICK HERE', 'vpdl-management' ); ?></a></div>
				<?php endif; ?>
			</div>
		</div>
	</div>

	<!-- Line Items Table -->
	<div style="overflow-x: auto;">
		<table class="vpdl-inv-line-table">
			<thead>
				<tr>
					<th style="width: 38px; text-align: center;">#</th>
					<th style="text-align: left;"><?php esc_html_e( 'Service / Deliverables Description', 'vpdl-management' ); ?></th>
					<th style="width: 60px; text-align: center;"><?php esc_html_e( 'Qty', 'vpdl-management' ); ?></th>
					<th style="width: 110px; text-align: right;"><?php esc_html_e( 'Unit Fee', 'vpdl-management' ); ?></th>
					<th style="width: 118px; text-align: right;"><?php esc_html_e( 'Net Amount', 'vpdl-management' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php if ( ! empty( $items ) ) : ?>
					<?php
					$line_no = 1;
					foreach ( $items as $it ) :
						$desc = (string) ( $it['description'] ?? ( $it['desc'] ?? __( 'Consultancy Service Item', 'vpdl-management' ) ) );
						$qty  = (float) ( $it['quantity'] ?? ( $it['qty'] ?? 1 ) );
						$up   = (float) ( $it['unit_price'] ?? ( $it['price'] ?? 0 ) );
						$tot  = isset( $it['total'] ) ? (float) $it['total'] : ( $qty * $up );
						?>
						<tr style="break-inside: avoid;">
							<td style="text-align: center; color: var(--vpdl-text-muted); font-weight: 600;"><?php echo esc_html( (string) $line_no++ ); ?></td>
							<td style="font-weight: 700;"><?php echo esc_html( $desc ); ?></td>
							<td style="text-align: center; font-family: monospace;"><?php echo esc_html( (string) $qty ); ?></td>
							<td style="text-align: right; font-family: monospace;"><?php echo esc_html( $currency . number_format( $up, 2 ) ); ?></td>
							<td style="text-align: right; font-family: monospace; font-weight: 700;"><?php echo esc_html( $currency . number_format( $tot, 2 ) ); ?></td>
						</tr>
					<?php endforeach; ?>
				<?php else : ?>
					<tr>
						<td colspan="5" style="padding: 18px; text-align: center; color: var(--vpdl-text-muted);">
							<?php esc_html_e( 'Architectural, Structural & Civil Engineering Consultancy Services.', 'vpdl-management' ); ?>
						</td>
					</tr>
				<?php endif; ?>
			</tbody>
		</table>
	</div>

	<!-- Remittance Note & Totals -->
	<div class="vpdl-inv-summary-wrap">
		<div class="vpdl-inv-note-box">
			<div style="font-weight: 800; text-transform: uppercase; font-size: 10.5px; letter-spacing: 0.5px; margin-bottom: 4px; color: #5C4D8C;">
				<?php esc_html_e( 'Remittance & Client Budget VAT Note', 'vpdl-management' ); ?>
			</div>
			<div style="color: #D71920; font-weight: 700; margin-bottom: 6px;"><?php echo esc_html( $vat_note ); ?></div>
			<div>
				<?php
				printf(
					/* translators: %s: invoice reference number */
					esc_html__( 'Please quote Invoice Reference %s on all BACS / bank transfers. Payment is due upon receipt unless otherwise agreed in writing.', 'vpdl-management' ),
					'<strong style="color: #D71920;">' . esc_html( (string) $inv_row->invoice_number ) . '</strong>'
				);
				?>
			</div>
		</div>

		<div class="vpdl-inv-totals-card">
			<div class="vpdl-inv-tot-row">
				<span><?php esc_html_e( 'Net Subtotal:', 'vpdl-management' ); ?></span>
				<span><?php echo esc_html( $currency . number_format( (float) $inv_row->subtotal, 2 ) ); ?></span>
			</div>
			<div class="vpdl-inv-tot-row">
				<span><?php esc_html_e( 'VAT (Budget Estimate):', 'vpdl-management' ); ?></span>
				<span style="color: #5C4D8C;"><?php echo esc_html( $currency . number_format( (float) $inv_row->vat_amount, 2 ) ); ?></span>
			</div>
			<div class="vpdl-inv-tot-grand">
				<span><?php esc_html_e( 'Total Budget Estimate:', 'vpdl-management' ); ?></span>
				<span><?php echo esc_html( $currency . number_format( (float) $inv_row->grand_total, 2 ) ); ?></span>
			</div>
		</div>
	</div>

	<!-- Public Invoice Link (Hidden in Print/PDF) -->
	<?php if ( ! empty( $public_url ) ) : ?>
		<div class="vpdl-no-print" style="padding: 12px 14px; border-radius: 8px; background: rgba(92, 77, 140, 0.05); border: 1px solid rgba(92, 77, 140, 0.22); border-left: 3px solid #5C4D8C; font-size: 12px;">
			<strong style="color: #5C4D8C;"><?php esc_html_e( 'Client Public Invoice Link:', 'vpdl-management' ); ?></strong>
			<a href="<?php echo esc_url( $public_url ); ?>" target="_blank" rel="noopener noreferrer" style="font-family: monospace; color: #5482B9; font-weight: 700; word-break: break-all;"><?php echo esc_html( $public_url ); ?></a>
		</div>
	<?php endif; ?>

</div>