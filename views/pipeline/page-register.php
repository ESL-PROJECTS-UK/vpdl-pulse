<?php
/**
 * Pipeline Page 1: Practice Project Lifecycle Register
 * File: views/pipeline/page-register.php
 *
 * @package VPDLManagement
 * @version 1.3.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $wpdb;

$t_cust   = $wpdb->prefix . 'vpdl_customers';
$t_quotes = $wpdb->prefix . 'vpdl_quotations';
$t_inv    = $wpdb->prefix . 'vpdl_invoices';
$t_inq    = $wpdb->prefix . 'vpdl_inquiries';

$currency   = isset( $currency ) ? (string) $currency : (string) get_option( 'vpdl_currency', '£' );
$base_url   = isset( $base_url ) ? (string) $base_url : admin_url( 'admin.php?page=vpdl&view=pipeline' );
$is_admin   = current_user_can( 'manage_options' );
$can_manage = $is_admin || current_user_can( 'vpdl_manage_customers' );
$can_quote  = $is_admin || current_user_can( 'vpdl_create_quotes' );

$count_inq  = isset( $count_inq ) ? (int) $count_inq : 0;
$count_quot = isset( $count_quot ) ? (int) $count_quot : 0;
$count_prog = isset( $count_prog ) ? (int) $count_prog : 0;
$count_due  = isset( $count_due ) ? (int) $count_due : 0;
$count_paid = isset( $count_paid ) ? (int) $count_paid : 0;
$conv_rate  = isset( $conv_rate ) ? $conv_rate : 0;

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$active_projects = $wpdb->get_results(
	"SELECT c.id AS customer_id, c.name, c.phone, c.email, c.postcode, c.site_address, c.council_name, c.client_type,
			q.quote_number, q.grand_total AS quote_total, q.status AS quote_status, q.total_sqm,
			i.invoice_number, i.grand_total AS invoice_total, i.payment_status,
			inq.id AS inquiry_id, inq.service_category, inq.status AS inq_status, inq.notes AS inquiry_notes
	 FROM {$t_cust} c
	 LEFT JOIN (
		 SELECT q1.* FROM {$t_quotes} q1
		 INNER JOIN ( SELECT customer_id, MAX(id) AS max_id FROM {$t_quotes} GROUP BY customer_id ) qm
		 ON q1.id = qm.max_id
	 ) q ON q.customer_id = c.id
	 LEFT JOIN (
		 SELECT i1.* FROM {$t_inv} i1
		 INNER JOIN ( SELECT customer_id, MAX(id) AS max_id FROM {$t_inv} WHERE payment_status != 'Cancelled' GROUP BY customer_id ) im
		 ON i1.id = im.max_id
	 ) i ON i.customer_id = c.id
	 LEFT JOIN (
		 SELECT inq1.* FROM {$t_inq} inq1
		 INNER JOIN ( SELECT customer_id, MAX(id) AS max_id FROM {$t_inq} GROUP BY customer_id ) inqm
		 ON inq1.id = inqm.max_id
	 ) inq ON inq.customer_id = c.id
	 ORDER BY c.id DESC
	 LIMIT 100"
);
// phpcs:enable
?>

<style>
	.vpdl-stage-grid .vpdl-card-stage-1 { border-top: 3px solid #5482B9; }
	.vpdl-stage-grid .vpdl-card-stage-2 { border-top: 3px solid #5C4D8C; }
	.vpdl-stage-grid .vpdl-card-stage-3 { border-top: 3px solid #0B0B0D; }
	.vpdl-stage-grid .vpdl-card-stage-4 { border-top: 3px solid #D71920; }
	.vpdl-stage-grid .vpdl-card-stage-5 { border-top: 3px solid #5482B9; }
	.vpdl-stage-grid .vpdl-count-due { color: #D71920 !important; }
	.vpdl-stage-grid .vpdl-count-paid { color: #5482B9 !important; }
	.vpdl-stage-stream-bar .vpdl-stream-active { color: #D71920 !important; }
</style>

<!-- 5 Core Interactive Stage Filter Cards -->
<div class="vpdl-stage-grid vpdl-no-print" id="vpdlPipelineStageGrid">
	<div class="vpdl-pipe-panel vpdl-stage-card vpdl-card-stage-1" data-action="select-stage" data-stage="stage-1">
		<div class="vpdl-stage-card-header">
			<span class="vpdl-stage-tag vpdl-tag-1"><?php esc_html_e( 'Stage 01: Enquiry', 'vpdl-management' ); ?></span>
			<span class="vpdl-stage-step"><?php esc_html_e( 'Step 1', 'vpdl-management' ); ?></span>
		</div>
		<div class="vpdl-stage-count"><?php echo esc_html( (string) $count_inq ); ?></div>
		<div class="vpdl-stage-desc"><?php esc_html_e( 'Inbound Discovery', 'vpdl-management' ); ?></div>
		<div class="vpdl-stage-subtext"><?php esc_html_e( '1. Client Submits Requirements', 'vpdl-management' ); ?></div>
	</div>

	<div class="vpdl-pipe-panel vpdl-stage-card vpdl-card-stage-2" data-action="select-stage" data-stage="stage-2">
		<div class="vpdl-stage-card-header">
			<span class="vpdl-stage-tag vpdl-tag-2"><?php esc_html_e( 'Stage 02: Proposed', 'vpdl-management' ); ?></span>
			<span class="vpdl-stage-step"><?php esc_html_e( 'Steps 2 & 3', 'vpdl-management' ); ?></span>
		</div>
		<div class="vpdl-stage-count"><?php echo esc_html( (string) $count_quot ); ?></div>
		<div class="vpdl-stage-desc"><?php esc_html_e( 'Quotation & Deposit', 'vpdl-management' ); ?></div>
		<div class="vpdl-stage-subtext"><?php esc_html_e( '2. Quote Review • 3. Deposit Acceptance', 'vpdl-management' ); ?></div>
	</div>

	<div class="vpdl-pipe-panel vpdl-stage-card vpdl-card-stage-3" data-action="select-stage" data-stage="stage-3">
		<div class="vpdl-stage-card-header">
			<span class="vpdl-stage-tag vpdl-tag-3"><?php esc_html_e( 'Stage 03: Executing', 'vpdl-management' ); ?></span>
			<span class="vpdl-stage-step"><?php esc_html_e( 'Steps 4 & 5', 'vpdl-management' ); ?></span>
		</div>
		<div class="vpdl-stage-count"><?php echo esc_html( (string) $count_prog ); ?></div>
		<div class="vpdl-stage-desc"><?php esc_html_e( 'Design & Technical Review', 'vpdl-management' ); ?></div>
		<div class="vpdl-stage-subtext"><?php esc_html_e( '4. Build Specs • 5. Client Review', 'vpdl-management' ); ?></div>
	</div>

	<div class="vpdl-pipe-panel vpdl-stage-card vpdl-card-stage-4" data-action="select-stage" data-stage="stage-4">
		<div class="vpdl-stage-card-header">
			<span class="vpdl-stage-tag vpdl-tag-4"><?php esc_html_e( 'Stage 04: Invoiced', 'vpdl-management' ); ?></span>
			<span class="vpdl-stage-step"><?php esc_html_e( 'Steps 6, 7 & 8', 'vpdl-management' ); ?></span>
		</div>
		<div class="vpdl-stage-count vpdl-count-due"><?php echo esc_html( (string) $count_due ); ?></div>
		<div class="vpdl-stage-desc"><?php esc_html_e( 'Approval & Final Bill', 'vpdl-management' ); ?></div>
		<div class="vpdl-stage-subtext"><?php esc_html_e( '6. Sign-off • 7. Handover • 8. VAT Invoice', 'vpdl-management' ); ?></div>
	</div>

	<div class="vpdl-pipe-panel vpdl-stage-card vpdl-card-stage-5" data-action="select-stage" data-stage="stage-5">
		<div class="vpdl-stage-card-header">
			<span class="vpdl-stage-tag vpdl-tag-5"><?php esc_html_e( 'Stage 05: Settled', 'vpdl-management' ); ?></span>
			<span class="vpdl-stage-step"><?php esc_html_e( 'Complete', 'vpdl-management' ); ?></span>
		</div>
		<div class="vpdl-stage-count vpdl-count-paid"><?php echo esc_html( (string) $count_paid ); ?></div>
		<div class="vpdl-stage-desc"><?php esc_html_e( 'BACS Reconciled', 'vpdl-management' ); ?></div>
		<div class="vpdl-stage-subtext"><?php esc_html_e( 'Full Payment Settled & Reconciled', 'vpdl-management' ); ?></div>
	</div>
</div>

<!-- Active Stage Filter State Bar -->
<div id="vpdlStageAnalyticsBar" class="vpdl-pipe-panel vpdl-stage-stream-bar vpdl-no-print">
	<div style="display: flex; align-items: center; gap: 10px;">
		<span class="vpdl-stream-label"><?php esc_html_e( 'Active Stream:', 'vpdl-management' ); ?></span>
		<strong id="vpdlCurrentFilterLabel" class="vpdl-stream-active"><?php esc_html_e( 'All Stages & Sub-steps', 'vpdl-management' ); ?></strong>
	</div>
	<div class="vpdl-stream-stats">
		<div><?php esc_html_e( 'Filtered Records:', 'vpdl-management' ); ?> <strong id="vpdlFilteredCount" style="font-family: monospace;"><?php echo esc_html( (string) count( $active_projects ) ); ?></strong></div>
		<div><?php esc_html_e( 'Stream Conversion:', 'vpdl-management' ); ?> <strong style="font-family: monospace; color: #5482B9;"><?php echo esc_html( (string) $conv_rate ); ?>%</strong></div>
		<button type="button" data-action="reset-filter" class="vpdl-btn-link"><?php esc_html_e( 'Reset Filters', 'vpdl-management' ); ?></button>
	</div>
</div>

<!-- Main Table Panel -->
<div class="vpdl-pipe-panel vpdl-pipe-table-panel">
	<div class="vpdl-no-print vpdl-pipe-filter-row">
		<h3 class="vpdl-pipe-table-title"><?php esc_html_e( 'Practice Project Lifecycle Register', 'vpdl-management' ); ?></h3>

		<div class="vpdl-filter-controls">
			<input type="text" id="vpdlPipelineSearch" placeholder="<?php esc_attr_e( 'Search client, postcode, invoice...', 'vpdl-management' ); ?>" class="vpdl-input-search">
			<select id="vpdlStageSelect" class="vpdl-select-stage">
				<option value="all"><?php esc_html_e( 'All Stages & Sub-steps', 'vpdl-management' ); ?></option>
				<option value="stage-1"><?php esc_html_e( 'Stage 01: Client Enquiry Logged', 'vpdl-management' ); ?></option>
				<option value="stage-2"><?php esc_html_e( 'Stage 02: Quotation / Deposit Acceptance', 'vpdl-management' ); ?></option>
				<option value="stage-3"><?php esc_html_e( 'Stage 03: Build Specs / Client Review', 'vpdl-management' ); ?></option>
				<option value="stage-4"><?php esc_html_e( 'Stage 04: Approval / Handover / Invoice', 'vpdl-management' ); ?></option>
				<option value="stage-5"><?php esc_html_e( 'Stage 05: Remittance Settled & Reconciled', 'vpdl-management' ); ?></option>
			</select>
		</div>
	</div>

	<div class="vpdl-pipe-table-wrapper">
		<table class="vpdl-pipe-table" id="vpdlPipelineTable">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Client Entity & Site', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Discipline', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Quotation Record', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'VAT Invoice', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Gross Billing', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Lifecycle Stage', 'vpdl-management' ); ?></th>
					<th class="vpdl-no-print vpdl-th-right"><?php esc_html_e( 'Actions', 'vpdl-management' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php if ( ! empty( $active_projects ) ) : ?>
					<?php
					foreach ( $active_projects as $p ) :
						$p_name = ! empty( $p->name ) ? (string) $p->name : __( 'Unknown Client', 'vpdl-management' );

						if ( 'Paid' === $p->payment_status ) {
							$filter_group = 'stage-5';
							$badge_class  = 'vpdl-badge-s5';
						} elseif ( ! empty( $p->invoice_number ) ) {
							$filter_group = 'stage-4';
							$badge_class  = 'vpdl-badge-s4';
						} elseif ( in_array( (string) $p->quote_status, array( 'Converted', 'Invoiced' ), true ) ) {
							$filter_group = 'stage-4';
							$badge_class  = 'vpdl-badge-s2';
						} elseif ( 'In Progress' === $p->inq_status ) {
							$filter_group = 'stage-3';
							$badge_class  = 'vpdl-badge-s3';
						} elseif ( ! empty( $p->quote_number ) && 'Rejected' !== $p->quote_status ) {
							$filter_group = 'stage-2';
							$badge_class  = 'vpdl-badge-s2';
						} else {
							$filter_group = 'stage-1';
							$badge_class  = 'vpdl-badge-s1';
						}

						$step_badge  = __( 'Stage 01 • Step 1', 'vpdl-management' );
						$step_detail = __( 'Client Enquiry Logged', 'vpdl-management' );
						if ( 'stage-5' === $filter_group ) {
							$step_badge  = __( 'Stage 05 • Settled', 'vpdl-management' );
							$step_detail = __( 'Remittance Reconciled', 'vpdl-management' );
						} elseif ( 'stage-4' === $filter_group && ! empty( $p->invoice_number ) ) {
							$step_badge  = __( 'Stage 04 • Step 8', 'vpdl-management' );
							$step_detail = __( 'Final VAT Invoice Due', 'vpdl-management' );
						} elseif ( 'stage-4' === $filter_group ) {
							$step_badge  = __( 'Stage 04 • Step 6/7', 'vpdl-management' );
							$step_detail = __( 'Sign-off & Handover', 'vpdl-management' );
						} elseif ( 'stage-3' === $filter_group ) {
							$step_badge  = __( 'Stage 03 • Step 4/5', 'vpdl-management' );
							$step_detail = __( 'Dev & Client Review', 'vpdl-management' );
						} elseif ( 'stage-2' === $filter_group ) {
							$step_badge  = __( 'Stage 02 • Step 2/3', 'vpdl-management' );
							$step_detail = ( 'Draft' === $p->quote_status )
								? __( 'Draft Proposal Prepared', 'vpdl-management' )
								: __( 'Quoted & Deposit Out', 'vpdl-management' );
						} elseif ( 'Rejected' === $p->quote_status ) {
							$step_detail = __( 'Proposal Rejected / Re-scoping', 'vpdl-management' );
						}

						$dept_label = ! empty( $p->service_category ) ? strtoupper( (string) $p->service_category ) : 'PDM';
						$clean_num  = ! empty( $p->phone ) && function_exists( 'vpdl_normalize_whatsapp_phone' )
							? vpdl_normalize_whatsapp_phone( (string) $p->phone )
							: preg_replace( '/[^0-9]/', '', (string) $p->phone );
						$wa_message = sprintf( 'Hello %s, following up regarding your %s project (%s) with VPDL.', $p_name, $dept_label, $step_detail );
						$wa_link    = 'https://wa.me/' . $clean_num . '?text=' . rawurlencode( $wa_message );
						$case_url   = add_query_arg( array( 'sub' => 'case', 'customer_id' => absint( $p->customer_id ) ), $base_url );
						$edit_url   = add_query_arg( array( 'sub' => 'edit', 'customer_id' => absint( $p->customer_id ), 'inquiry_id' => absint( $p->inquiry_id ?? 0 ) ), $base_url );
						$del_url    = add_query_arg( array( 'sub' => 'delete', 'customer_id' => absint( $p->customer_id ), 'inquiry_id' => absint( $p->inquiry_id ?? 0 ) ), $base_url );
						?>
						<tr class="vpdl-pipe-row" data-stage="<?php echo esc_attr( $filter_group ); ?>" style="break-inside: avoid;">
							<td>
								<div class="vpdl-entity-name"><?php echo esc_html( $p_name ); ?></div>
								<div class="vpdl-entity-meta">
									<span class="vpdl-meta-phone"><?php echo esc_html( (string) $p->phone ); ?></span>
									<?php if ( ! empty( $p->postcode ) ) : ?>
										<span>•</span>
										<span class="vpdl-meta-postcode"><?php echo esc_html( $p->postcode ); ?></span>
									<?php endif; ?>
								</div>
							</td>
							<td>
								<span class="vpdl-dept-badge"><?php echo esc_html( $dept_label ); ?></span>
							</td>
							<td class="vpdl-mono-cell">
								<?php if ( ! empty( $p->quote_number ) ) : ?>
									<div class="vpdl-mono-title"><?php echo esc_html( $p->quote_number ); ?></div>
									<div class="vpdl-mono-sub"><?php echo esc_html( (string) $p->quote_status ); ?></div>
								<?php else : ?>
									<span class="vpdl-mono-sub">—</span>
								<?php endif; ?>
							</td>
							<td class="vpdl-mono-cell">
								<?php if ( ! empty( $p->invoice_number ) ) : ?>
									<div class="vpdl-mono-inv-title"><?php echo esc_html( $p->invoice_number ); ?></div>
									<div class="<?php echo 'Paid' === $p->payment_status ? 'vpdl-status-paid' : 'vpdl-status-unpaid'; ?> vpdl-mono-sub">
										<?php echo esc_html( (string) $p->payment_status ); ?>
									</div>
								<?php else : ?>
									<span class="vpdl-mono-sub">—</span>
								<?php endif; ?>
							</td>
							<td class="vpdl-gross-amount">
								<?php
								$bill_amt = (float) ( $p->invoice_total ?: $p->quote_total );
								echo esc_html( $currency . ' ' . number_format( $bill_amt, 2 ) );
								?>
							</td>
							<td>
								<div class="vpdl-lifecycle-cell">
									<span class="vpdl-badge <?php echo esc_attr( $badge_class ); ?>">
										<?php echo esc_html( $step_badge ); ?>
									</span>
									<span class="vpdl-stage-detail-lbl">
										<?php echo esc_html( $step_detail ); ?>
									</span>
								</div>
							</td>
							<td class="vpdl-actions-cell vpdl-no-print">
								<a href="<?php echo esc_url( $case_url ); ?>" class="vpdl-btn-action" style="text-decoration: none;">
									<?php echo vpdl_get_svg( 'file_text', '', 14 ); ?>
									<span><?php esc_html_e( 'Case File', 'vpdl-management' ); ?></span>
								</a>

								<?php if ( $can_manage ) : ?>
									<a href="<?php echo esc_url( $edit_url ); ?>" class="vpdl-btn-action" style="text-decoration: none;">
										<?php echo vpdl_get_svg( 'edit', '', 13 ); ?>
										<span><?php esc_html_e( 'Edit', 'vpdl-management' ); ?></span>
									</a>
								<?php endif; ?>

								<?php if ( $is_admin && ! empty( $p->inquiry_id ) ) : ?>
									<a href="<?php echo esc_url( $del_url ); ?>" class="vpdl-btn-action" style="text-decoration: none; color: #D71920; border-color: rgba(215, 25, 32, 0.25);">
										<?php echo vpdl_get_svg( 'trash', '', 13 ); ?>
									</a>
								<?php endif; ?>

								<?php if ( ! empty( $clean_num ) ) : ?>
									<a href="<?php echo esc_url( $wa_link ); ?>" target="_blank" rel="noopener noreferrer" class="vpdl-btn-action vpdl-btn-wa">
										<?php echo vpdl_get_svg( 'whatsapp', '', 14 ); ?>
									</a>
								<?php endif; ?>

								<?php if ( empty( $p->quote_number ) && $can_quote ) : ?>
									<a href="<?php echo esc_url( admin_url( 'admin.php?page=vpdl&view=schemes&tab=builder&customer_id=' . absint( $p->customer_id ) ) ); ?>" class="vpdl-btn-action vpdl-btn-quote">
										<span><?php esc_html_e( 'Quote', 'vpdl-management' ); ?></span>
										<?php echo vpdl_get_svg( 'arrow_right', '', 12 ); ?>
									</a>
								<?php elseif ( empty( $p->invoice_number ) ) : ?>
									<a href="<?php echo esc_url( admin_url( 'admin.php?page=vpdl&view=invoices&tab=create' ) ); ?>" class="vpdl-btn-action vpdl-btn-invoice">
										<span><?php esc_html_e( 'Invoice', 'vpdl-management' ); ?></span>
										<?php echo vpdl_get_svg( 'arrow_right', '', 12 ); ?>
									</a>
								<?php elseif ( 'Unpaid' === $p->payment_status ) : ?>
									<a href="<?php echo esc_url( admin_url( 'admin.php?page=vpdl&view=invoices' ) ); ?>" class="vpdl-btn-action vpdl-btn-settle">
										<span><?php esc_html_e( 'Settle', 'vpdl-management' ); ?></span>
										<?php echo vpdl_get_svg( 'arrow_right', '', 12 ); ?>
									</a>
								<?php else : ?>
									<span class="vpdl-badge vpdl-badge-s5">
										<?php echo vpdl_get_svg( 'check', '', 12 ); ?>
										<span><?php esc_html_e( 'Settled', 'vpdl-management' ); ?></span>
									</span>
								<?php endif; ?>
							</td>
						</tr>
					<?php endforeach; ?>
				<?php else : ?>
					<tr>
						<td colspan="7" class="vpdl-empty-state">
							<strong><?php esc_html_e( 'No active projects found in the practice pipeline.', 'vpdl-management' ); ?></strong>
						</td>
					</tr>
				<?php endif; ?>
			</tbody>
		</table>
	</div>
</div>