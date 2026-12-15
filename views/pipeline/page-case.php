<?php
/**
 * Pipeline Page 4: Individual Case Audit Dossier
 * File: views/pipeline/page-case.php
 *
 * @package VPDLManagement
 * @version 1.3.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! current_user_can( 'vpdl_access_terminal' ) && ! current_user_can( 'manage_options' ) ) {
	wp_die( esc_html__( 'Unauthorized access.', 'vpdl-management' ), 403 );
}

global $wpdb;

$t_cust   = isset( $t_cust ) ? $t_cust : $wpdb->prefix . 'vpdl_customers';
$t_quotes = isset( $t_quotes ) ? $t_quotes : $wpdb->prefix . 'vpdl_quotations';
$t_inv    = isset( $t_inv ) ? $t_inv : $wpdb->prefix . 'vpdl_invoices';
$t_inq    = isset( $t_inq ) ? $t_inq : $wpdb->prefix . 'vpdl_inquiries';

$currency      = isset( $currency ) ? (string) $currency : (string) get_option( 'vpdl_currency', '£' );
$business_name = isset( $business_name ) ? (string) $business_name : (string) get_option( 'vpdl_business_name', 'VOLUME PLANNING AND DEVELOPMENTS LIMITED' );
$reg_no        = isset( $reg_no ) ? (string) $reg_no : (string) get_option( 'vpdl_reg_no', '08456916' );
$vat_number    = isset( $vat_number ) ? (string) $vat_number : (string) get_option( 'vpdl_vat_number', '' );
$b_address     = isset( $b_address ) ? (string) $b_address : (string) get_option( 'vpdl_address', 'London, England' );
$b_phone       = isset( $b_phone ) ? (string) $b_phone : (string) get_option( 'vpdl_phone', '+44 3333 445 807' );
$base_url      = isset( $base_url ) ? (string) $base_url : admin_url( 'admin.php?page=vpdl&view=pipeline' );
$logo_url      = function_exists( 'vpdl_get_company_logo_url' ) ? vpdl_get_company_logo_url() : '';
$is_admin      = current_user_can( 'manage_options' );
$can_manage    = $is_admin || current_user_can( 'vpdl_manage_customers' );

$customer_id = isset( $_GET['customer_id'] ) ? absint( $_GET['customer_id'] ) : 0;

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$case_row = $customer_id > 0 ? $wpdb->get_row(
	$wpdb->prepare(
		"SELECT c.id AS customer_id, c.name, c.phone, c.email, c.postcode, c.site_address, c.council_name, c.client_type,
				q.quote_number, q.grand_total AS quote_total, q.status AS quote_status, q.total_sqm,
				i.invoice_number, i.grand_total AS invoice_total, i.payment_status,
				inq.id AS inquiry_id, inq.service_category, inq.status AS inq_status, inq.notes AS inquiry_notes
		 FROM {$t_cust} c
		 LEFT JOIN {$t_quotes} q ON q.id = (
			 SELECT MAX(q2.id) FROM {$t_quotes} q2 WHERE q2.customer_id = c.id
		 )
		 LEFT JOIN {$t_inv} i ON i.id = (
			 SELECT MAX(i2.id) FROM {$t_inv} i2 WHERE i2.customer_id = c.id AND i2.payment_status != 'Cancelled'
		 )
		 LEFT JOIN {$t_inq} inq ON inq.id = (
			 SELECT MAX(inq2.id) FROM {$t_inq} inq2 WHERE inq2.customer_id = c.id
		 )
		 WHERE c.id = %d",
		$customer_id
	)
) : null;
// phpcs:enable

if ( ! $case_row ) :
	?>
	<div class="vpdl-pipe-panel" style="padding: 36px; text-align: center; border-top: 4px solid #D71920;">
		<p style="color: var(--vpdl-text-muted); margin-bottom: 16px;"><?php esc_html_e( 'Requested project case file was not found.', 'vpdl-management' ); ?></p>
		<a href="<?php echo esc_url( $base_url ); ?>" class="vpdl-btn-action" style="text-decoration: none; display: inline-flex;">
			<?php echo vpdl_get_svg( 'arrow_left', '', 14 ); ?>
			<span><?php esc_html_e( 'Back to Pipeline', 'vpdl-management' ); ?></span>
		</a>
	</div>
	<?php
	return;
endif;

$client_name = ! empty( $case_row->name ) ? (string) $case_row->name : __( 'Unknown Client', 'vpdl-management' );
$dept_label  = ! empty( $case_row->service_category ) ? strtoupper( (string) $case_row->service_category ) : 'PDM';

if ( 'Paid' === $case_row->payment_status ) {
	$stage_label = __( 'Stage 05 • Settled - Remittance Reconciled', 'vpdl-management' );
} elseif ( ! empty( $case_row->invoice_number ) ) {
	$stage_label = __( 'Stage 04 • Step 8 - Final VAT Invoice Due', 'vpdl-management' );
} elseif ( in_array( (string) $case_row->quote_status, array( 'Converted', 'Invoiced' ), true ) ) {
	$stage_label = __( 'Stage 04 • Step 6/7 - Sign-off & Handover', 'vpdl-management' );
} elseif ( 'In Progress' === $case_row->inq_status ) {
	$stage_label = __( 'Stage 03 • Step 4/5 - Dev & Client Review', 'vpdl-management' );
} elseif ( ! empty( $case_row->quote_number ) && 'Rejected' !== $case_row->quote_status ) {
	$stage_label = ( 'Draft' === $case_row->quote_status )
		? __( 'Stage 02 • Step 2 - Draft Proposal Prepared', 'vpdl-management' )
		: __( 'Stage 02 • Step 2/3 - Quoted & Deposit Out', 'vpdl-management' );
} elseif ( 'Rejected' === $case_row->quote_status ) {
	$stage_label = __( 'Stage 01 • Proposal Rejected / Re-scoping', 'vpdl-management' );
} else {
	$stage_label = __( 'Stage 01 • Step 1 - Client Enquiry Logged', 'vpdl-management' );
}

$quote_num_txt = ! empty( $case_row->quote_number ) ? (string) $case_row->quote_number : __( 'Not Issued', 'vpdl-management' );
$quote_amt_txt = ! empty( $case_row->quote_total ) ? $currency . number_format( (float) $case_row->quote_total, 2 ) : '—';
$inv_num_txt   = ! empty( $case_row->invoice_number ) ? (string) $case_row->invoice_number : __( 'Not Invoiced', 'vpdl-management' );
$final_amt_num = (float) ( $case_row->invoice_total ?: $case_row->quote_total );
$final_amt_txt = $currency . ' ' . number_format( $final_amt_num, 2 );
$edit_url      = add_query_arg(
	array(
		'sub'         => 'edit',
		'customer_id' => absint( $case_row->customer_id ),
		'inquiry_id'  => absint( $case_row->inquiry_id ?? 0 ),
	),
	$base_url
);
?>

<style>
	@media print {
		.vpdl-case-dossier-card {
			max-width: 100% !important;
			width: 100% !important;
			border: none !important;
			padding: 0 !important;
			margin: 0 !important;
		}
	}
</style>

<div class="vpdl-pipe-panel vpdl-case-dossier-card" id="vpdlCaseDossierCard" style="padding: 26px; max-width: 860px; margin: 0 auto; border-top: 4px solid #D71920;">
	<div style="display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #D71920; padding-bottom: 16px; margin-bottom: 22px; gap: 14px; flex-wrap: wrap;">
		<div style="display: flex; align-items: center; gap: 16px; flex-wrap: wrap;">
			<?php if ( '' !== $logo_url ) : ?>
				<div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 6px 12px;">
					<img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php echo esc_attr( $business_name ); ?>" style="max-height: 44px; width: auto; display: block;">
				</div>
			<?php endif; ?>
			<div>
				<h2 style="margin: 0; font-size: 17px; font-weight: 800; color: var(--vpdl-text-main);"><?php echo esc_html( $business_name ); ?></h2>
				<div style="font-size: 12px; color: var(--vpdl-text-muted); margin-top: 4px;">
					<?php esc_html_e( 'CRN:', 'vpdl-management' ); ?> <strong><?php echo esc_html( $reg_no ); ?></strong>
					<?php if ( ! empty( $vat_number ) ) : ?>| <?php esc_html_e( 'VAT:', 'vpdl-management' ); ?> <strong><?php echo esc_html( $vat_number ); ?></strong><?php endif; ?>
				</div>
				<div style="font-size: 11.5px; color: var(--vpdl-text-muted); margin-top: 2px;">
					<?php echo esc_html( $b_address ); ?> | <?php esc_html_e( 'Tel:', 'vpdl-management' ); ?> <?php echo esc_html( $b_phone ); ?>
				</div>
			</div>
		</div>

		<div style="display: flex; gap: 8px; flex-wrap: wrap;" class="vpdl-no-print">
			<?php if ( $can_manage ) : ?>
				<a href="<?php echo esc_url( $edit_url ); ?>" class="vpdl-btn-action" style="text-decoration: none; background: #0B0B0D; color: #ffffff; border-color: #0B0B0D;">
					<?php echo vpdl_get_svg( 'edit', '', 14 ); ?>
					<span><?php esc_html_e( 'Edit Stage', 'vpdl-management' ); ?></span>
				</a>
			<?php endif; ?>
			<a href="<?php echo esc_url( $base_url ); ?>" class="vpdl-btn-action" style="text-decoration: none;">
				<?php echo vpdl_get_svg( 'arrow_left', '', 14 ); ?>
				<span><?php esc_html_e( 'Back to Pipeline', 'vpdl-management' ); ?></span>
			</a>
		</div>
	</div>

	<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px; margin-bottom: 20px;">
		<div style="padding: 16px; border-radius: 10px; border: 1px solid var(--vpdl-border-color); border-top: 3px solid #5C4D8C; background: var(--vpdl-card-bg);">
			<div style="font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px; color: #5C4D8C; margin-bottom: 8px;">
				<?php esc_html_e( 'Client & Contact', 'vpdl-management' ); ?>
			</div>
			<div style="font-size: 15px; font-weight: 800; color: var(--vpdl-text-main);"><?php echo esc_html( $client_name ); ?></div>
			<div style="font-size: 12.5px; font-family: monospace; margin-top: 4px;"><?php echo esc_html( (string) $case_row->phone ); ?></div>
			<div style="font-size: 12px; color: var(--vpdl-text-muted); margin-top: 2px;"><?php echo esc_html( (string) $case_row->email ); ?></div>
		</div>

		<div style="padding: 16px; border-radius: 10px; border: 1px solid var(--vpdl-border-color); border-top: 3px solid #5482B9; background: var(--vpdl-card-bg);">
			<div style="font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px; color: #5482B9; margin-bottom: 8px;">
				<?php esc_html_e( 'Project Site & Authority', 'vpdl-management' ); ?>
			</div>
			<div style="font-size: 13px; font-weight: 600; color: var(--vpdl-text-main);"><?php echo nl2br( esc_html( (string) $case_row->site_address ) ); ?></div>
			<div style="font-size: 12px; margin-top: 6px;">
				<?php esc_html_e( 'Postcode:', 'vpdl-management' ); ?> <strong style="font-family: monospace;"><?php echo esc_html( (string) $case_row->postcode ); ?></strong>
			</div>
			<div style="font-size: 12px; color: var(--vpdl-text-muted); margin-top: 2px;"><?php echo esc_html( (string) $case_row->council_name ); ?></div>
		</div>
	</div>

	<div style="border: 1px solid var(--vpdl-border-color); border-radius: 10px; overflow: hidden; margin-bottom: 18px;">
		<table class="vpdl-pipe-table" style="width: 100%;">
			<tbody>
				<tr>
					<td style="font-weight: 700; color: var(--vpdl-text-muted);"><?php esc_html_e( 'Engineering Service Head:', 'vpdl-management' ); ?></td>
					<td style="font-weight: 700; text-align: right; color: #5C4D8C;"><?php echo esc_html( $dept_label ); ?></td>
				</tr>
				<tr>
					<td style="font-weight: 700; color: var(--vpdl-text-muted);"><?php esc_html_e( 'Quotation Proposal Ref:', 'vpdl-management' ); ?></td>
					<td style="font-family: monospace; font-weight: 700; text-align: right;"><?php echo esc_html( $quote_num_txt ); ?></td>
				</tr>
				<tr>
					<td style="font-weight: 700; color: var(--vpdl-text-muted);"><?php esc_html_e( 'Quoted Amount (Gross):', 'vpdl-management' ); ?></td>
					<td style="font-family: monospace; font-weight: 700; text-align: right;"><?php echo esc_html( $quote_amt_txt ); ?></td>
				</tr>
				<tr>
					<td style="font-weight: 700; color: var(--vpdl-text-muted);"><?php esc_html_e( 'Official VAT Invoice Ref:', 'vpdl-management' ); ?></td>
					<td style="font-family: monospace; font-weight: 700; text-align: right;"><?php echo esc_html( $inv_num_txt ); ?></td>
				</tr>
				<tr>
					<td style="font-weight: 800; color: var(--vpdl-text-main);"><?php esc_html_e( 'Final Gross Billed (Inc. VAT):', 'vpdl-management' ); ?></td>
					<td style="font-family: monospace; font-weight: 800; color: #5482B9; font-size: 15px; text-align: right;"><?php echo esc_html( $final_amt_txt ); ?></td>
				</tr>
				<tr>
					<td style="font-weight: 700; color: var(--vpdl-text-muted);"><?php esc_html_e( 'Current Lifecycle Stage:', 'vpdl-management' ); ?></td>
					<td style="font-weight: 700; color: #D71920; text-align: right;"><?php echo esc_html( $stage_label ); ?></td>
				</tr>
			</tbody>
		</table>
	</div>

	<?php if ( ! empty( $case_row->inquiry_notes ) ) : ?>
		<div style="padding: 14px 16px; border-radius: 10px; border: 1px solid var(--vpdl-border-color); border-left: 3px solid #5C4D8C; margin-bottom: 18px;">
			<div style="font-size: 11px; font-weight: 800; text-transform: uppercase; color: #5C4D8C; margin-bottom: 6px;">
				<?php esc_html_e( 'Technical Scope & Case Notes', 'vpdl-management' ); ?>
			</div>
			<div style="font-size: 12.5px; color: var(--vpdl-text-main); line-height: 1.5;">
				<?php echo nl2br( esc_html( (string) $case_row->inquiry_notes ) ); ?>
			</div>
		</div>
	<?php endif; ?>

	<div style="padding: 12px 14px; border-radius: 8px; background: rgba(92, 77, 140, 0.06); border-left: 3px solid #5C4D8C; font-size: 11.5px; color: var(--vpdl-text-muted); margin-bottom: 20px;">
		<?php
		printf(
			/* translators: %s: business name */
			esc_html__( 'This individual audit dossier is certified under the Practice Management Operating Framework of %s. All calculations and building specifications comply with UK Building Regulations.', 'vpdl-management' ),
			esc_html( $business_name )
		);
		?>
	</div>

	<div style="display: flex; justify-content: flex-end; gap: 10px;" class="vpdl-no-print">
		<a href="<?php echo esc_url( $base_url ); ?>" class="vpdl-btn-action" style="text-decoration: none; display: inline-flex;">
			<?php echo vpdl_get_svg( 'arrow_left', '', 14 ); ?>
			<span><?php esc_html_e( 'Back to Pipeline', 'vpdl-management' ); ?></span>
		</a>
		<button type="button" data-action="print-window" class="vpdl-btn-action" style="background: #D71920; color: #ffffff; border: none; cursor: pointer;">
			<?php echo vpdl_get_svg( 'printer', '', 15 ); ?>
			<span><?php esc_html_e( 'Print Dossier / Save PDF', 'vpdl-management' ); ?></span>
		</button>
	</div>
</div>