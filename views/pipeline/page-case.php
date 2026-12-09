<?php
/**
 * Pipeline Page 4: Individual Case Audit Dossier
 * File: views/pipeline/page-case.php
 *
 * @package VPDLManagement
 * @version 1.1.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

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
	<div class="vpdl-pipe-panel" style="padding: 36px; text-align: center;">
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
$edit_url      = add_query_arg( array( 'sub' => 'edit', 'customer_id' => absint( $case_row->customer_id ), 'inquiry_id' => absint( $case_row->inquiry_id ?? 0 ) ), $base_url );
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

<div class="vpdl-pipe-panel vpdl-case-dossier-card" style="padding: 24px; max-width: 860px; margin: 0 auto;">
	<div style="display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 16px; margin-bottom: 22px; gap: 12px; flex-wrap: wrap;">
		<div>
			<h2 style="margin: 0; font-size: 18px; font-weight: 800; color: var(--vpdl-text-main);"><?php echo esc_html( $business_name ); ?></h2>
			<div style="font-size: 12px; color: var(--vpdl-text-muted); margin-top: 4px;">
				<?php esc_html_e( 'CRN:', 'vpdl-management' ); ?> <strong><?php echo esc_html( $reg_no ); ?></strong>
				<?php if ( ! empty( $vat_number ) ) : ?>| <?php esc_html_e( 'VAT:', 'vpdl-management' ); ?> <strong><?php echo esc_html( $vat_number ); ?></strong><?php endif; ?>
			</div>
			<div style="font-size: 11.5px; color: var(--vpdl-text-muted); margin-top: 2px;">
				<?php echo esc_html( $b_address ); ?> | <?php esc_html_e( 'Tel:', 'vpdl-management' ); ?> <?php echo esc_html( $b_phone ); ?>
			</div>
		</div>

		<div style="display: flex; gap: 8px; flex-wrap: wrap;" class="vpdl-no-print">
			<a href="<?php echo esc_url( $edit_url ); ?>" class="vpdl-btn-action" style="text-decoration: none;">
				<?php echo vpdl_get_svg( 'edit', '', 14 ); ?>
				<span><?php esc_html_e( 'Edit Stage', 'vpdl-management' ); ?></span>
			</a>
			<a href="<?php echo esc_url( $base_url ); ?>" class="vpdl-btn-action" style="text-decoration: none;">
				<?php echo vpdl_get_svg( 'arrow_left', '', 14 ); ?>
				<span><?php esc_html_e( 'Back to Pipeline', 'vpdl-management' ); ?></span>
			</a>
		</div>
	</div>

	<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px; margin-bottom: 20px;">
		<div style="padding: 16px; border-radius: 10px; border: 1px solid var(--vpdl-border-color); background: rgba(2, 132, 199, 0.02);">
			<div style="font-size: 11px; font-weight: 800; text-transform: uppercase; color: var(--vpdl-text-muted); margin-bottom: 8px;">
				<?php esc_html_e( 'Client & Contact', 'vpdl-management' ); ?>
			</div>
			<div style="font-size: 15px; font-weight: 800; color: var(--vpdl-text-main);"><?php echo esc_html( $client_name ); ?></div>
			<div style="font-size: 12.5px; font-family: monospace; margin-top: 4px;"><?php echo esc_html( (string) $case_row->phone ); ?></div>
			<div style="font-size: 12px; color: var(--vpdl-text-muted); margin-top: 2px;"><?php echo esc_html( (string) $case_row->email ); ?></div>
		</div>

		<div style="padding: 16px; border-radius: 10px; border: 1px solid var(--vpdl-border-color); background: rgba(2, 132, 199, 0.02);">
			<div style="font-size: 11px; font-weight: 800; text-transform: uppercase; color: var(--vpdl-text-muted); margin-bottom: 8px;">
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
					<td style="font-weight: 700; text-align: right;"><?php echo esc_html( $dept_label ); ?></td>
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
					<td style="font-family: monospace; font-weight: 800; color: #10b981; font-size: 15px; text-align: right;"><?php echo esc_html( $final_amt_txt ); ?></td>
				</tr>
				<tr>
					<td style="font-weight: 700; color: var(--vpdl-text-muted);"><?php esc_html_e( 'Current Lifecycle Stage:', 'vpdl-management' ); ?></td>
					<td style="font-weight: 700; color: var(--vpdl-accent); text-align: right;"><?php echo esc_html( $stage_label ); ?></td>
				</tr>
			</tbody>
		</table>
	</div>

	<?php if ( ! empty( $case_row->inquiry_notes ) ) : ?>
		<div style="padding: 14px 16px; border-radius: 10px; border: 1px solid var(--vpdl-border-color); margin-bottom: 18px;">
			<div style="font-size: 11px; font-weight: 800; text-transform: uppercase; color: var(--vpdl-text-muted); margin-bottom: 6px;">
				<?php esc_html_e( 'Technical Scope & Case Notes', 'vpdl-management' ); ?>
			</div>
			<div style="font-size: 12.5px; color: var(--vpdl-text-main); line-height: 1.5;">
				<?php echo nl2br( esc_html( (string) $case_row->inquiry_notes ) ); ?>
			</div>
		</div>
	<?php endif; ?>

	<div style="padding: 12px 14px; border-radius: 8px; background: rgba(2, 132, 199, 0.05); font-size: 11.5px; color: var(--vpdl-text-muted); margin-bottom: 20px;">
		<?php printf( esc_html__( 'This individual audit dossier is certified under the Practice Management Operating Framework of %s. All calculations and building specifications comply with UK Building Regulations.', 'vpdl-management' ), esc_html( $business_name ) ); ?>
	</div>

	<div style="display: flex; justify-content: flex-end; gap: 10px;" class="vpdl-no-print">
		<a href="<?php echo esc_url( $base_url ); ?>" class="vpdl-btn-action" style="text-decoration: none; display: inline-flex;">
			<?php echo vpdl_get_svg( 'arrow_left', '', 14 ); ?>
			<span><?php esc_html_e( 'Back to Pipeline', 'vpdl-management' ); ?></span>
		</a>
		<button type="button" data-action="print-window" class="vpdl-btn-action" style="background: var(--vpdl-accent); color: #ffffff; border: none;">
			<?php echo vpdl_get_svg( 'printer', '', 15 ); ?>
			<span><?php esc_html_e( 'Print Dossier / Save PDF', 'vpdl-management' ); ?></span>
		</button>
	</div>
</div>