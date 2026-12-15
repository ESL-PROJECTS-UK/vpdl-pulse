<?php
/**
 * Schemes Page 2: Quotations Registry Table
 * File: views/schemes/page-registry.php
 *
 * @package VPDLManagement
 * @version 1.3.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! current_user_can( 'vpdl_create_quotes' ) && ! current_user_can( 'manage_options' ) ) {
	wp_die( esc_html__( 'Unauthorized access.', 'vpdl-management' ), 403 );
}

global $wpdb;

$t_quotes = isset( $t_quotes ) ? $t_quotes : $wpdb->prefix . 'vpdl_quotations';
$t_cust   = isset( $t_cust ) ? $t_cust : $wpdb->prefix . 'vpdl_customers';
$currency = isset( $currency ) ? (string) $currency : (string) get_option( 'vpdl_currency', '£' );
$base_url = isset( $base_url ) ? (string) $base_url : admin_url( 'admin.php?page=vpdl&view=schemes' );
$is_admin = isset( $is_admin ) ? (bool) $is_admin : ( current_user_can( 'manage_options' ) || current_user_can( 'vpdl_manage_settings' ) );

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$quotes = $wpdb->get_results(
	"SELECT q.*, c.name AS customer_name, c.phone AS customer_phone, c.postcode AS customer_postcode
	 FROM {$t_quotes} q
	 LEFT JOIN {$t_cust} c ON q.customer_id = c.id
	 ORDER BY q.id DESC
	 LIMIT 100"
);
// phpcs:enable

$quotes = is_array( $quotes ) ? $quotes : array();
?>

<style>
	.vpdl-schemes-registry-root {
		border-top: 3px solid #D71920 !important;
	}
	.vpdl-schemes-registry-root .vpdl-schemes-btn-new {
		background: #D71920 !important;
		border-color: #D71920 !important;
		color: #ffffff !important;
		text-decoration: none;
		padding: 8px 14px;
	}
	.vpdl-schemes-registry-root .vpdl-schemes-btn-new:hover {
		background: #B01218 !important;
		border-color: #B01218 !important;
	}
	.vpdl-schemes-registry-root .vpdl-schemes-table thead th {
		background: #0B0B0D !important;
		color: #ffffff !important;
	}
	.vpdl-schemes-registry-root .vpdl-quote-num-cell {
		font-family: monospace;
		font-weight: 800;
		color: #5C4D8C !important;
		white-space: nowrap;
	}
	.vpdl-schemes-registry-root .vpdl-quote-gross-cell {
		font-family: monospace;
		font-weight: 800;
		color: #5482B9 !important;
		white-space: nowrap;
	}
	.vpdl-schemes-registry-root .vpdl-btn-del-quote {
		text-decoration: none;
		color: #D71920 !important;
		border-color: rgba(215, 25, 32, 0.28) !important;
	}
	.vpdl-schemes-registry-root .vpdl-btn-del-quote:hover {
		background: #D71920 !important;
		color: #ffffff !important;
	}
</style>

<div class="vpdl-schemes-card vpdl-schemes-table-wrap vpdl-schemes-registry-root" id="vpdlSchemesRegistryCard">
	<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; gap: 12px; flex-wrap: wrap;">
		<div>
			<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 2px;">
				<?php esc_html_e( 'AREA ESTIMATION & PROPOSAL LEDGER', 'vpdl-management' ); ?>
			</div>
			<h3 style="margin: 0; font-size: 15.5px; font-weight: 800; color: var(--vpdl-text-main);">
				<?php esc_html_e( 'Generated Scheme & Area Quotations', 'vpdl-management' ); ?> (<span id="vpdlSchemesQuoteCount"><?php echo esc_html( (string) count( $quotes ) ); ?></span>)
			</h3>
		</div>

		<div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;" class="vpdl-no-print">
			<input
				type="text"
				id="vpdlSchemesRegistrySearch"
				placeholder="<?php esc_attr_e( 'Filter quote ref, client, postcode, status...', 'vpdl-management' ); ?>"
				class="vpdl-schemes-input"
				style="min-width: 220px; height: 36px; font-size: 12.5px;"
			>
			<a href="<?php echo esc_url( add_query_arg( 'sub', 'builder', $base_url ) ); ?>" class="vpdl-schemes-btn-view vpdl-schemes-btn-new">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'plus', '', 14 ) : ''; ?>
				<span><?php esc_html_e( 'New Scheme Quote', 'vpdl-management' ); ?></span>
			</a>
		</div>
	</div>

	<div class="vpdl-schemes-responsive-table">
		<table class="vpdl-schemes-table" id="vpdlSchemesRegistryTable">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Quote Number', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Client', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Area (sq.m)', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Gross Total', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Status', 'vpdl-management' ); ?></th>
					<th class="vpdl-th-right vpdl-no-print"><?php esc_html_e( 'Actions', 'vpdl-management' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php if ( empty( $quotes ) ) : ?>
					<tr>
						<td colspan="6" class="vpdl-schemes-empty-state">
							<?php esc_html_e( 'No quotations generated yet. Use the Scheme & Area Calculator to create your first proposal.', 'vpdl-management' ); ?>
						</td>
					</tr>
				<?php else : ?>
					<?php
					foreach ( $quotes as $q ) :
						$st_val      = ! empty( $q->status ) ? (string) $q->status : 'Draft';
						$client_name = ! empty( $q->customer_name ) ? (string) $q->customer_name : __( 'Unknown Client', 'vpdl-management' );
						$public_url  = ! empty( $q->access_token ) ? home_url( '?vpdl_view=quote&token=' . rawurlencode( (string) $q->access_token ) ) : '';
						$edit_url    = add_query_arg( array( 'sub' => 'edit', 'quote_id' => absint( $q->id ) ), $base_url );
						$del_url     = add_query_arg( array( 'sub' => 'delete', 'quote_id' => absint( $q->id ) ), $base_url );
						?>
						<tr class="vpdl-schemes-row" style="break-inside: avoid;">
							<td class="vpdl-quote-num-cell"><?php echo esc_html( (string) $q->quote_number ); ?></td>
							<td>
								<strong class="vpdl-quote-client-title"><?php echo esc_html( $client_name ); ?></strong>
								<div style="font-size: 11.5px; color: var(--vpdl-text-muted);">
									<?php echo esc_html( (string) ( $q->customer_phone ?? '' ) ); ?>
									<?php if ( ! empty( $q->customer_postcode ) ) : ?>
										&bull; <span style="font-family: monospace; color: #5482B9; font-weight: 700;"><?php echo esc_html( (string) $q->customer_postcode ); ?></span>
									<?php endif; ?>
								</div>
							</td>
							<td class="vpdl-quote-sqm-cell" style="font-family: monospace; color: #0B0B0D; font-weight: 700;"><?php echo esc_html( number_format( (float) ( $q->total_sqm ?? 0 ), 2 ) ); ?></td>
							<td class="vpdl-quote-gross-cell"><?php echo esc_html( $currency . ' ' . number_format( (float) ( $q->grand_total ?? 0 ), 2 ) ); ?></td>
							<td><span class="vpdl-schemes-pill vpdl-pill-status"><?php echo esc_html( $st_val ); ?></span></td>
							<td class="vpdl-schemes-actions-cell vpdl-no-print">
								<?php if ( ! empty( $public_url ) ) : ?>
									<a href="<?php echo esc_url( $public_url ); ?>" target="_blank" rel="noopener noreferrer" class="vpdl-schemes-btn-view" style="text-decoration: none;">
										<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'eye', '', 13 ) : ''; ?>
										<span><?php esc_html_e( 'Public View', 'vpdl-management' ); ?></span>
									</a>
								<?php endif; ?>

								<a href="<?php echo esc_url( $edit_url ); ?>" class="vpdl-schemes-btn-view" style="text-decoration: none;">
									<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'edit', '', 13 ) : ''; ?>
									<span><?php esc_html_e( 'Edit', 'vpdl-management' ); ?></span>
								</a>

								<?php if ( $is_admin ) : ?>
									<a href="<?php echo esc_url( $del_url ); ?>" class="vpdl-schemes-btn-view vpdl-btn-del-quote">
										<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'trash', '', 13 ) : ''; ?>
										<span><?php esc_html_e( 'Delete', 'vpdl-management' ); ?></span>
									</a>
								<?php endif; ?>
							</td>
						</tr>
					<?php endforeach; ?>
				<?php endif; ?>
			</tbody>
		</table>
	</div>
</div>

<script>
(function() {
	var searchInput = document.getElementById('vpdlSchemesRegistrySearch');
	var table = document.getElementById('vpdlSchemesRegistryTable');
	var countEl = document.getElementById('vpdlSchemesQuoteCount');
	if (!searchInput || !table) return;

	searchInput.addEventListener('input', function() {
		var query = (this.value || '').toLowerCase().trim();
		var rows = table.querySelectorAll('tbody tr.vpdl-schemes-row');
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