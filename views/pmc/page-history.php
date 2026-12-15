<?php
/**
 * PMC Page 1: Project Management Consultancy Cases Ledger
 * File: views/pmc/page-history.php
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

$t_inq    = isset( $t_inq ) ? $t_inq : $wpdb->prefix . 'vpdl_inquiries';
$t_cust   = isset( $t_cust ) ? $t_cust : $wpdb->prefix . 'vpdl_customers';
$base_url = isset( $base_url ) ? (string) $base_url : admin_url( 'admin.php?page=vpdl&view=pmc' );
$is_admin = isset( $is_admin ) ? (bool) $is_admin : ( current_user_can( 'manage_options' ) || current_user_can( 'vpdl_manage_settings' ) );

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$pmc_history = $wpdb->get_results(
	"SELECT i.*, c.name AS customer_name, c.phone AS customer_phone, c.site_address, c.postcode, c.email AS customer_email
	 FROM {$t_inq} i
	 LEFT JOIN {$t_cust} c ON i.customer_id = c.id
	 WHERE i.service_category LIKE '%Project Management%'
	 ORDER BY i.id DESC
	 LIMIT 100"
);
// phpcs:enable

$pmc_history = is_array( $pmc_history ) ? $pmc_history : array();
$today_ymd   = current_time( 'Y-m-d' );
?>

<style>
	.vpdl-pmc-history-root {
		border-top: 3px solid #D71920 !important;
	}
	.vpdl-pmc-history-root .vpdl-pmc-btn-new {
		background: #D71920 !important;
		border-color: #D71920 !important;
		color: #ffffff !important;
		padding: 8px 14px;
		text-decoration: none;
	}
	.vpdl-pmc-history-root .vpdl-pmc-btn-new:hover {
		background: #B01218 !important;
		border-color: #B01218 !important;
	}
	.vpdl-pmc-history-root .vpdl-pmc-table thead th {
		background: #0B0B0D !important;
		color: #ffffff !important;
	}
	.vpdl-pmc-history-root .vpdl-pill-scope {
		background: rgba(92, 77, 140, 0.12) !important;
		color: #5C4D8C !important;
		border: 1px solid rgba(92, 77, 140, 0.28);
	}
	.vpdl-pmc-history-root .vpdl-pill-status {
		background: rgba(84, 130, 185, 0.14) !important;
		color: #5482B9 !important;
		border: 1px solid rgba(84, 130, 185, 0.30);
	}
	.vpdl-pmc-history-root .vpdl-btn-delete {
		color: #D71920 !important;
		border-color: rgba(215, 25, 32, 0.28) !important;
	}
	.vpdl-pmc-history-root .vpdl-btn-delete:hover {
		background: #D71920 !important;
		color: #ffffff !important;
	}
</style>

<div class="vpdl-pmc-card vpdl-pmc-card-pad vpdl-pmc-history-root" id="vpdlPmcHistoryCard">
	<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; flex-wrap: wrap; gap: 10px;">
		<div>
			<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 2px;">
				<?php esc_html_e( 'CONTRACT ADMINISTRATION & MILESTONE REGISTER', 'vpdl-management' ); ?>
			</div>
			<h3 style="margin: 0; font-size: 15.5px; font-weight: 800; color: var(--vpdl-text-main);">
				<?php esc_html_e( 'Project Management Consultancy Cases Ledger', 'vpdl-management' ); ?> (<span id="vpdlPmcCaseCount"><?php echo esc_html( (string) count( $pmc_history ) ); ?></span>)
			</h3>
		</div>

		<div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;" class="vpdl-no-print">
			<input
				type="text"
				id="vpdlPmcHistorySearch"
				placeholder="<?php esc_attr_e( 'Filter client, postcode, builder, status...', 'vpdl-management' ); ?>"
				class="vpdl-pmc-input"
				style="min-width: 220px; height: 36px; font-size: 12.5px;"
			>
			<a href="<?php echo esc_url( add_query_arg( 'sub', 'assign', $base_url ) ); ?>" class="vpdl-pmc-action-btn vpdl-pmc-btn-new">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'plus', '', 14 ) : ''; ?>
				<span><?php esc_html_e( 'New PMC Assignment', 'vpdl-management' ); ?></span>
			</a>
		</div>
	</div>

	<div class="vpdl-pmc-table-wrap">
		<table class="vpdl-pmc-table" id="vpdlPmcHistoryTable">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Client / Location', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Consultancy Scope', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Builder & Contract', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Milestone Date', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Status', 'vpdl-management' ); ?></th>
					<th class="vpdl-no-print" style="text-align: right;"><?php esc_html_e( 'Actions', 'vpdl-management' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php if ( ! empty( $pmc_history ) ) : ?>
					<?php
					foreach ( $pmc_history as $case ) :
						$case_id   = absint( $case->id ?? 0 );
						$row_notes = (string) ( $case->notes ?? '' );

						preg_match( '/\[Contractor\/Builder:\s*(.*?)\]/', $row_notes, $b_matches );
						$tbl_builder = ! empty( $b_matches[1] ) ? $b_matches[1] : __( 'Direct Contractor', 'vpdl-management' );

						preg_match( '/\[Contract Type:\s*(.*?)\]/', $row_notes, $c_matches );
						$tbl_contract = ! empty( $c_matches[1] ) ? $c_matches[1] : __( 'Standard', 'vpdl-management' );

						$followup_raw = (string) ( $case->next_followup_date ?? '' );
						$followup_ymd = '' !== $followup_raw ? substr( $followup_raw, 0, 10 ) : '';
						$is_overdue   = ( '' !== $followup_ymd && $followup_ymd < $today_ymd && 'Won' !== (string) $case->status );
						$owner_name   = ! empty( $case->customer_name ) ? (string) $case->customer_name : __( 'Unknown Client', 'vpdl-management' );
						?>
						<tr class="vpdl-pmc-row" style="break-inside: avoid;">
							<td>
								<strong style="color: var(--vpdl-text-main); font-size: 13.5px;"><?php echo esc_html( $owner_name ); ?></strong>
								<div style="font-size: 11.5px; color: var(--vpdl-text-muted); margin-top: 2px;">
									<?php echo esc_html( wp_trim_words( ! empty( $case->site_address ) ? (string) $case->site_address : (string) ( $case->customer_phone ?? '' ), 4 ) ); ?>
									<?php if ( ! empty( $case->postcode ) ) : ?>
										&bull; <span style="font-family: monospace; color: #5482B9; font-weight: 700;"><?php echo esc_html( (string) $case->postcode ); ?></span>
									<?php endif; ?>
								</div>
							</td>
							<td>
								<span class="vpdl-pmc-pill vpdl-pill-scope">
									<?php echo esc_html( (string) $case->service_category ); ?>
								</span>
							</td>
							<td style="font-size: 12px;">
								<div style="color: var(--vpdl-text-main); font-weight: 700;"><?php echo esc_html( (string) $tbl_builder ); ?></div>
								<div style="font-size: 11px; color: #5C4D8C; font-weight: 600; margin-top: 2px;"><?php echo esc_html( (string) $tbl_contract ); ?></div>
							</td>
							<td style="font-family: monospace; color: <?php echo $is_overdue ? '#D71920' : '#0B0B0D'; ?>; font-weight: <?php echo $is_overdue ? '800' : '600'; ?>; font-size: 12px;">
								<?php echo esc_html( '' !== $followup_ymd ? $followup_ymd : '—' ); ?>
							</td>
							<td>
								<span class="vpdl-pmc-pill vpdl-pill-status">
									<?php echo esc_html( (string) $case->status ); ?>
								</span>
							</td>
							<td class="vpdl-no-print" style="text-align: right; white-space: nowrap;">
								<a href="<?php echo esc_url( add_query_arg( array( 'sub' => 'view', 'inquiry_id' => $case_id ), $base_url ) ); ?>" class="vpdl-pmc-action-btn vpdl-btn-view" style="text-decoration: none;">
									<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'eye', '', 13 ) : ''; ?>
									<span><?php esc_html_e( 'View', 'vpdl-management' ); ?></span>
								</a>
								<a href="<?php echo esc_url( add_query_arg( array( 'sub' => 'edit', 'inquiry_id' => $case_id ), $base_url ) ); ?>" class="vpdl-pmc-action-btn vpdl-btn-edit" style="text-decoration: none;">
									<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'edit', '', 13 ) : ''; ?>
									<span><?php esc_html_e( 'Edit', 'vpdl-management' ); ?></span>
								</a>
								<?php if ( $is_admin ) : ?>
									<a href="<?php echo esc_url( add_query_arg( array( 'sub' => 'delete', 'type' => 'case', 'inquiry_id' => $case_id ), $base_url ) ); ?>" class="vpdl-pmc-action-btn vpdl-btn-delete" style="text-decoration: none;">
										<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'trash', '', 13 ) : ''; ?>
										<span><?php esc_html_e( 'Delete', 'vpdl-management' ); ?></span>
									</a>
								<?php endif; ?>
							</td>
						</tr>
					<?php endforeach; ?>
				<?php else : ?>
					<tr>
						<td colspan="6" style="text-align: center; color: var(--vpdl-text-muted); padding: 40px 0;">
							<?php esc_html_e( 'No active Project Management Consultancy cases registered.', 'vpdl-management' ); ?>
						</td>
					</tr>
				<?php endif; ?>
			</tbody>
		</table>
	</div>
</div>

<script>
(function() {
	var searchInput = document.getElementById('vpdlPmcHistorySearch');
	var table = document.getElementById('vpdlPmcHistoryTable');
	var countEl = document.getElementById('vpdlPmcCaseCount');
	if (!searchInput || !table) return;

	searchInput.addEventListener('input', function() {
		var query = (this.value || '').toLowerCase().trim();
		var rows = table.querySelectorAll('tbody tr.vpdl-pmc-row');
		var visible = 0;
		rows.forEach(function(row) {
			var text = (row.textContent || '').toLowerCase();
			var match = query === '' || text.indexOf(query) !== -1;
			row.style.display = match ? '' : 'none';
			if (match) visible++;
		});
		if (countEl) countEl.textContent = String(visible);
	});
})();
</script>