<?php
/**
 * BSM Page 1: Party Wall & Surveys Register
 * File: views/bsm/page-history.php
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
$base_url = isset( $base_url ) ? (string) $base_url : admin_url( 'admin.php?page=vpdl&view=bsm' );
$is_admin = current_user_can( 'manage_options' ) || current_user_can( 'vpdl_manage_settings' );

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$bsm_history = $wpdb->get_results(
	"SELECT i.*, c.name AS customer_name, c.phone AS customer_phone, c.site_address, c.postcode, c.email AS customer_email
	 FROM {$t_inq} i
	 LEFT JOIN {$t_cust} c ON i.customer_id = c.id
	 WHERE i.service_category LIKE '%Building Survey%'
	 ORDER BY i.id DESC
	 LIMIT 100"
);
// phpcs:enable

$bsm_history = is_array( $bsm_history ) ? $bsm_history : array();
$today_ymd   = current_time( 'Y-m-d' );
?>

<style>
	.vpdl-bsm-history-root {
		border-top: 3px solid #D71920 !important;
	}
	.vpdl-bsm-history-root .vpdl-bsm-btn-new {
		background: #D71920 !important;
		border-color: #D71920 !important;
		color: #ffffff !important;
		padding: 8px 14px;
		text-decoration: none;
	}
	.vpdl-bsm-history-root .vpdl-bsm-btn-new:hover {
		background: #B01218 !important;
		border-color: #B01218 !important;
	}
	.vpdl-bsm-history-root .vpdl-bsm-table thead th {
		background: #0B0B0D !important;
		color: #ffffff !important;
	}
	.vpdl-bsm-history-root .vpdl-pill-scope {
		background: rgba(92, 77, 140, 0.12) !important;
		color: #5C4D8C !important;
		border: 1px solid rgba(92, 77, 140, 0.28);
	}
	.vpdl-bsm-history-root .vpdl-pill-status {
		background: rgba(84, 130, 185, 0.14) !important;
		color: #5482B9 !important;
		border: 1px solid rgba(84, 130, 185, 0.30);
	}
	.vpdl-bsm-history-root .vpdl-btn-delete {
		color: #D71920 !important;
		border-color: rgba(215, 25, 32, 0.28) !important;
	}
	.vpdl-bsm-history-root .vpdl-btn-delete:hover {
		background: #D71920 !important;
		color: #ffffff !important;
	}
</style>

<div class="vpdl-bsm-card vpdl-bsm-card-pad vpdl-bsm-history-root" id="vpdlBsmHistoryCard">
	<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; flex-wrap: wrap; gap: 10px;">
		<div>
			<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 2px;">
				<?php esc_html_e( 'STATUTORY REGISTER & NOTICES', 'vpdl-management' ); ?>
			</div>
			<h3 style="margin: 0; font-size: 15.5px; font-weight: 800; color: var(--vpdl-text-main);">
				<?php esc_html_e( 'Party Wall & Building Surveys Register', 'vpdl-management' ); ?> (<span id="vpdlBsmCaseCount"><?php echo esc_html( (string) count( $bsm_history ) ); ?></span>)
			</h3>
		</div>

		<div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;" class="vpdl-no-print">
			<input
				type="text"
				id="vpdlBsmHistorySearch"
				placeholder="<?php esc_attr_e( 'Filter owner, postcode, SoC, status...', 'vpdl-management' ); ?>"
				class="vpdl-bsm-input"
				style="min-width: 220px; height: 36px; font-size: 12.5px;"
			>
			<a href="<?php echo esc_url( add_query_arg( 'sub', 'assign', $base_url ) ); ?>" class="vpdl-bsm-action-btn vpdl-bsm-btn-new">
				<?php echo vpdl_get_svg( 'plus', '', 14 ); ?>
				<span><?php esc_html_e( 'New Survey Booking', 'vpdl-management' ); ?></span>
			</a>
		</div>
	</div>

	<div class="vpdl-bsm-table-wrap">
		<table class="vpdl-bsm-table" id="vpdlBsmHistoryTable">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Building Owner / Site', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Service Scope', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Adjoining Owner & SoC', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( '14-Day Notice / Audit', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Status', 'vpdl-management' ); ?></th>
					<th class="vpdl-no-print" style="text-align: right;"><?php esc_html_e( 'Actions', 'vpdl-management' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php if ( ! empty( $bsm_history ) ) : ?>
					<?php
					foreach ( $bsm_history as $case ) :
						$case_id   = absint( $case->id ?? 0 );
						$row_notes = (string) ( $case->notes ?? '' );

						preg_match( '/\[Adjoining Owner:\s*(.*?)\]/', $row_notes, $a_matches );
						$tbl_adjoining = ! empty( $a_matches[1] ) ? $a_matches[1] : __( 'Adjoining Owner', 'vpdl-management' );

						preg_match( '/\[SoC Reference:\s*(.*?)\]/', $row_notes, $s_matches );
						$tbl_soc = $s_matches[1] ?? '';

						$followup_raw = (string) ( $case->next_followup_date ?? '' );
						$followup_ymd = '' !== $followup_raw ? substr( $followup_raw, 0, 10 ) : '';
						$is_overdue   = ( '' !== $followup_ymd && $followup_ymd < $today_ymd && 'Won' !== (string) $case->status );
						$owner_name   = ! empty( $case->customer_name ) ? (string) $case->customer_name : __( 'Unknown Client', 'vpdl-management' );
						?>
						<tr class="vpdl-bsm-row" style="break-inside: avoid;">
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
								<span class="vpdl-bsm-pill vpdl-pill-scope">
									<?php echo esc_html( (string) $case->service_category ); ?>
								</span>
							</td>
							<td style="font-size: 12px;">
								<div style="color: var(--vpdl-text-main); font-weight: 700;"><?php echo esc_html( $tbl_adjoining ); ?></div>
								<?php if ( ! empty( $tbl_soc ) ) : ?>
									<div style="font-family: monospace; color: #5C4D8C; margin-top: 2px;">
										<?php
										printf(
											/* translators: %s: Schedule of Condition reference */
											esc_html__( 'SoC: %s', 'vpdl-management' ),
											esc_html( $tbl_soc )
										);
										?>
									</div>
								<?php endif; ?>
							</td>
							<td style="font-family: monospace; color: <?php echo $is_overdue ? '#D71920' : '#0B0B0D'; ?>; font-weight: <?php echo $is_overdue ? '800' : '600'; ?>; font-size: 12px;">
								<?php echo esc_html( '' !== $followup_ymd ? $followup_ymd : '—' ); ?>
							</td>
							<td>
								<span class="vpdl-bsm-pill vpdl-pill-status">
									<?php echo esc_html( (string) $case->status ); ?>
								</span>
							</td>
							<td class="vpdl-no-print" style="text-align: right; white-space: nowrap;">
								<a href="<?php echo esc_url( add_query_arg( array( 'sub' => 'view', 'inquiry_id' => $case_id ), $base_url ) ); ?>" class="vpdl-bsm-action-btn vpdl-btn-view" style="text-decoration: none;">
									<?php echo vpdl_get_svg( 'eye', '', 13 ); ?>
									<span><?php esc_html_e( 'View', 'vpdl-management' ); ?></span>
								</a>
								<a href="<?php echo esc_url( add_query_arg( array( 'sub' => 'edit', 'inquiry_id' => $case_id ), $base_url ) ); ?>" class="vpdl-bsm-action-btn vpdl-btn-edit" style="text-decoration: none;">
									<?php echo vpdl_get_svg( 'edit', '', 13 ); ?>
									<span><?php esc_html_e( 'Edit', 'vpdl-management' ); ?></span>
								</a>
								<?php if ( $is_admin ) : ?>
									<a href="<?php echo esc_url( add_query_arg( array( 'sub' => 'delete', 'type' => 'case', 'inquiry_id' => $case_id ), $base_url ) ); ?>" class="vpdl-bsm-action-btn vpdl-btn-delete" style="text-decoration: none;">
										<?php echo vpdl_get_svg( 'trash', '', 13 ); ?>
										<span><?php esc_html_e( 'Delete', 'vpdl-management' ); ?></span>
									</a>
								<?php endif; ?>
							</td>
						</tr>
					<?php endforeach; ?>
				<?php else : ?>
					<tr>
						<td colspan="6" style="text-align: center; color: var(--vpdl-text-muted); padding: 40px 0;">
							<?php esc_html_e( 'No active Building Survey or Party Wall cases registered.', 'vpdl-management' ); ?>
						</td>
					</tr>
				<?php endif; ?>
			</tbody>
		</table>
	</div>
</div>

<script>
(function() {
	var searchInput = document.getElementById('vpdlBsmHistorySearch');
	var table = document.getElementById('vpdlBsmHistoryTable');
	var countEl = document.getElementById('vpdlBsmCaseCount');
	if (!searchInput || !table) return;

	searchInput.addEventListener('input', function() {
		var query = (this.value || '').toLowerCase().trim();
		var rows = table.querySelectorAll('tbody tr.vpdl-bsm-row');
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