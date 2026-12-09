<?php
/**
 * Customers Page 3: Detailed Client Dossier View
 * File: views/customers/page-view.php
 *
 * @package VPDLManagement
 * @version 1.1.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$target_id       = isset( $_GET['customer_id'] ) ? absint( $_GET['customer_id'] ) : 0;
$single_customer = null;
$cust_inquiries  = array();
$cust_quotes     = array();
$cust_invoices   = array();
$cust_metrics    = null;
$is_theme_client = false;
$theme_permalink = '';

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
if ( $target_id > 0 ) {
	$single_customer = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$t_cust} WHERE id = %d", $target_id ) );
	if ( $single_customer ) {
		$cust_inquiries = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM {$t_inq} WHERE customer_id = %d ORDER BY id DESC", $target_id ) );
		$cust_quotes    = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM {$t_quotes} WHERE customer_id = %d ORDER BY id DESC", $target_id ) );
		$cust_invoices  = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM {$t_inv} WHERE customer_id = %d ORDER BY id DESC", $target_id ) );
		$cust_metrics   = $wpdb->get_row(
			$wpdb->prepare(
				"SELECT 
                    COALESCE(SUM(grand_total), 0.00) AS total_billed,
                    COALESCE(SUM(CASE WHEN payment_status = 'Paid' THEN grand_total ELSE 0 END), 0.00) AS total_paid,
                    COALESCE(SUM(CASE WHEN payment_status = 'Unpaid' THEN grand_total ELSE 0 END), 0.00) AS total_unpaid
                   FROM {$t_inv} 
                   WHERE customer_id = %d AND payment_status != 'Cancelled'",
				$target_id
			)
		);
	} elseif ( function_exists( 'vpdl_fetch_data_from_theme' ) ) {
		// Fallback: check if this ID matches a client record coming from planning.vpdl.co.uk
		$theme_payload = vpdl_fetch_data_from_theme( '', false, 100 );
		if ( ! is_wp_error( $theme_payload ) && is_array( $theme_payload ) ) {
			$candidates = array();
			foreach ( array( 'clients', 'users', 'leads' ) as $bucket ) {
				if ( ! empty( $theme_payload[ $bucket ] ) && is_array( $theme_payload[ $bucket ] ) ) {
					foreach ( $theme_payload[ $bucket ] as $entry ) {
						if ( is_array( $entry ) ) {
							$candidates[] = $entry;
						}
					}
				}
			}
			if ( ! empty( $theme_payload['items'] ) && is_array( $theme_payload['items'] ) ) {
				foreach ( $theme_payload['items'] as $item ) {
					if ( ! is_array( $item ) ) {
						continue;
					}
					$meta      = isset( $item['meta'] ) && is_array( $item['meta'] ) ? $item['meta'] : array();
					$item_type = isset( $item['type'] ) ? sanitize_key( (string) $item['type'] ) : '';
					if ( in_array( $item_type, array( 'client', 'clients', 'lead', 'leads', 'customer', 'customers' ), true ) || isset( $meta['client_name'] ) || isset( $meta['customer_name'] ) ) {
						$candidates[] = array(
							'id'           => $item['id'] ?? 0,
							'name'         => $meta['client_name'] ?? ( $meta['customer_name'] ?? ( $item['title'] ?? '' ) ),
							'email'        => $meta['client_email'] ?? ( $meta['email'] ?? '' ),
							'phone'        => $meta['client_phone'] ?? ( $meta['phone'] ?? '' ),
							'postcode'     => $meta['postcode'] ?? '',
							'council_name' => $meta['council_name'] ?? ( $meta['council'] ?? '' ),
							'site_address' => $meta['site_address'] ?? ( $meta['address'] ?? '' ),
							'client_type'  => $meta['client_type'] ?? __( 'Theme Client', 'vpdl-management' ),
							'permalink'    => $item['permalink'] ?? '',
						);
					}
				}
			}

			foreach ( $candidates as $cand ) {
				if ( (int) ( $cand['id'] ?? 0 ) === $target_id ) {
					$single_customer = (object) array(
						'id'           => (int) $cand['id'],
						'name'         => (string) ( $cand['name'] ?? $cand['display_name'] ?? '' ),
						'client_type'  => (string) ( $cand['client_type'] ?? __( 'Theme Client', 'vpdl-management' ) ),
						'phone'        => (string) ( $cand['phone'] ?? '' ),
						'email'        => (string) ( $cand['email'] ?? $cand['user_email'] ?? '' ),
						'postcode'     => (string) ( $cand['postcode'] ?? '' ),
						'council_name' => (string) ( $cand['council_name'] ?? '' ),
						'site_address' => (string) ( $cand['site_address'] ?? '' ),
					);
					$is_theme_client = true;
					$theme_permalink = (string) ( $cand['permalink'] ?? '' );
					break;
				}
			}
		}
	}
}
// phpcs:enable

if ( ! $single_customer ) :
	?>
	<div class="vpdl-cust-card vpdl-cust-table-wrap" style="text-align: center;">
		<p style="color: var(--vpdl-text-muted); margin-bottom: 16px;"><?php esc_html_e( 'Requested client record was not found.', 'vpdl-management' ); ?></p>
		<a href="<?php echo esc_url( add_query_arg( 'sub', 'list', $base_url ) ); ?>" class="vpdl-cust-action-btn" style="background: var(--vpdl-accent); color: #ffffff; padding: 8px 16px;">
			<?php echo vpdl_get_svg( 'arrow_left', '', 14 ); ?>
			<span><?php esc_html_e( 'Back to Directory', 'vpdl-management' ); ?></span>
		</a>
	</div>
	<?php
	return;
endif;

$c_name     = ! empty( $single_customer->name ) ? (string) $single_customer->name : __( 'Unnamed Client', 'vpdl-management' );
$c_type     = ! empty( $single_customer->client_type ) ? (string) $single_customer->client_type : __( 'Homeowner', 'vpdl-management' );
$c_phone    = (string) ( $single_customer->phone ?? '' );
$c_email    = (string) ( $single_customer->email ?? '' );
$c_postcode = (string) ( $single_customer->postcode ?? '' );
$c_council  = (string) ( $single_customer->council_name ?? '' );
$c_address  = (string) ( $single_customer->site_address ?? '' );
$clean_num  = preg_replace( '/[^0-9]/', '', $c_phone );
?>

<div class="vpdl-cust-card vpdl-cust-table-wrap">
	<div class="vpdl-dossier-topbar">
		<div class="vpdl-dossier-header-left">
			<div class="vpdl-dossier-main-icon">
				<?php echo vpdl_get_svg( 'customers', '', 24 ); ?>
			</div>
			<div>
				<h2 class="vpdl-dossier-name"><?php echo esc_html( $c_name ); ?></h2>
				<div class="vpdl-dossier-meta">
					<span><?php echo esc_html( $c_type ); ?></span>
					<?php if ( $is_theme_client ) : ?>
						<span class="vpdl-cust-pill"><?php esc_html_e( 'From Theme', 'vpdl-management' ); ?></span>
					<?php endif; ?>
					<span style="font-family: monospace; font-weight: 700; color: var(--vpdl-accent);">#VPDL-CUST-<?php echo esc_html( (string) $single_customer->id ); ?></span>
					<?php if ( ! empty( $c_council ) ) : ?>
						<span><?php esc_html_e( 'LPA:', 'vpdl-management' ); ?> <strong><?php echo esc_html( $c_council ); ?></strong></span>
					<?php endif; ?>
				</div>
			</div>
		</div>

		<div class="vpdl-dossier-actions">
			<?php if ( ! $is_theme_client ) : ?>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=vpdl&view=schemes&tab=builder&customer_id=' . absint( $single_customer->id ) ) ); ?>" class="vpdl-cust-action-btn vpdl-btn-view">
					<?php echo vpdl_get_svg( 'plus', '', 14 ); ?>
					<span><?php esc_html_e( 'New Quotation', 'vpdl-management' ); ?></span>
				</a>
			<?php elseif ( ! empty( $theme_permalink ) ) : ?>
				<a href="<?php echo esc_url( $theme_permalink ); ?>" target="_blank" rel="noopener noreferrer" class="vpdl-cust-action-btn vpdl-btn-view">
					<?php echo vpdl_get_svg( 'eye', '', 14 ); ?>
					<span><?php esc_html_e( 'View on Theme', 'vpdl-management' ); ?></span>
				</a>
			<?php endif; ?>
			<?php if ( ! empty( $clean_num ) ) : ?>
				<a href="https://wa.me/<?php echo esc_attr( $clean_num ); ?>" target="_blank" rel="noopener noreferrer" class="vpdl-cust-action-btn" style="background: rgba(16, 185, 129, 0.1); color: #10b981; border-color: rgba(16, 185, 129, 0.2); padding: 8px 14px;">
					<?php echo vpdl_get_svg( 'whatsapp', '', 14 ); ?>
					<span><?php esc_html_e( 'WhatsApp Direct', 'vpdl-management' ); ?></span>
				</a>
			<?php endif; ?>
			<?php if ( ! $is_theme_client ) : ?>
				<a href="<?php echo esc_url( add_query_arg( array( 'sub' => 'edit', 'customer_id' => $single_customer->id ), $base_url ) ); ?>" class="vpdl-cust-action-btn vpdl-btn-edit">
					<?php echo vpdl_get_svg( 'edit', '', 14 ); ?>
					<span><?php esc_html_e( 'Edit Profile', 'vpdl-management' ); ?></span>
				</a>
			<?php endif; ?>
			<a href="<?php echo esc_url( add_query_arg( 'sub', 'list', $base_url ) ); ?>" class="vpdl-cust-action-btn" style="background: var(--vpdl-accent); color: #ffffff; padding: 8px 16px;">
				<?php echo vpdl_get_svg( 'arrow_left', '', 14 ); ?>
				<span><?php esc_html_e( 'Back to Directory', 'vpdl-management' ); ?></span>
			</a>
		</div>
	</div>

	<!-- Metric Cards -->
	<div class="vpdl-dossier-metrics-grid">
		<div class="vpdl-cust-card vpdl-dossier-metric-box">
			<div class="vpdl-dossier-metric-lbl"><?php esc_html_e( 'Primary Contact', 'vpdl-management' ); ?></div>
			<div class="vpdl-dossier-metric-val vpdl-dossier-val-phone"><?php echo esc_html( $c_phone ?: '—' ); ?></div>
			<div class="vpdl-dossier-sub-detail"><?php echo esc_html( ! empty( $c_email ) ? $c_email : __( 'No email on file', 'vpdl-management' ) ); ?></div>
		</div>

		<div class="vpdl-cust-card vpdl-dossier-metric-box">
			<div class="vpdl-dossier-metric-lbl"><?php esc_html_e( 'Total Billed (Gross)', 'vpdl-management' ); ?></div>
			<div class="vpdl-dossier-metric-val vpdl-dossier-val-gross">
				<?php echo esc_html( $currency . ' ' . number_format( (float) ( $cust_metrics->total_billed ?? 0 ), 2 ) ); ?>
			</div>
			<div class="vpdl-dossier-sub-detail">
				<?php esc_html_e( 'Paid:', 'vpdl-management' ); ?> <strong style="color: #10b981; font-family: monospace;"><?php echo esc_html( $currency . ' ' . number_format( (float) ( $cust_metrics->total_paid ?? 0 ), 2 ) ); ?></strong>
			</div>
		</div>

		<div class="vpdl-cust-card vpdl-dossier-metric-box">
			<div class="vpdl-dossier-metric-lbl"><?php esc_html_e( 'Outstanding Balance', 'vpdl-management' ); ?></div>
			<div class="vpdl-dossier-metric-val" style="color: #f59e0b; font-family: monospace;">
				<?php echo esc_html( $currency . ' ' . number_format( (float) ( $cust_metrics->total_unpaid ?? 0 ), 2 ) ); ?>
			</div>
			<div class="vpdl-dossier-sub-detail">
				<?php printf( esc_html__( 'Inquiries: %d • Quotes: %d', 'vpdl-management' ), absint( count( $cust_inquiries ) ), absint( count( $cust_quotes ) ) ); ?>
			</div>
		</div>

		<div class="vpdl-cust-card vpdl-dossier-metric-box">
			<div class="vpdl-dossier-metric-lbl"><?php esc_html_e( 'Property Site & Postcode', 'vpdl-management' ); ?></div>
			<div class="vpdl-dossier-metric-val vpdl-dossier-val-addr">
				<?php echo esc_html( ! empty( $c_address ) ? $c_address : __( 'Standard Site', 'vpdl-management' ) ); ?>
				<?php if ( ! empty( $c_postcode ) ) : ?>
					<div style="font-family: monospace; color: var(--vpdl-accent); margin-top: 2px;"><?php echo esc_html( $c_postcode ); ?></div>
				<?php endif; ?>
			</div>
		</div>
	</div>

	<!-- Inquiries & Quotes Breakdown -->
	<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 20px;">
		<div class="vpdl-cust-card" style="padding: 18px;">
			<h4 style="margin: 0 0 12px 0; font-size: 14px; font-weight: 800; color: var(--vpdl-text-main);">
				<?php esc_html_e( 'Project Inquiries & Cases', 'vpdl-management' ); ?> (<?php echo esc_html( (string) count( $cust_inquiries ) ); ?>)
			</h4>
			<?php if ( ! empty( $cust_inquiries ) ) : ?>
				<table class="vpdl-cust-table">
					<thead>
						<tr>
							<th><?php esc_html_e( 'Service', 'vpdl-management' ); ?></th>
							<th><?php esc_html_e( 'Status', 'vpdl-management' ); ?></th>
							<th><?php esc_html_e( 'Date', 'vpdl-management' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $cust_inquiries as $inq ) : ?>
							<tr>
								<td style="font-weight: 700;"><?php echo esc_html( (string) $inq->service_category ); ?></td>
								<td><span class="vpdl-cust-pill vpdl-pill-type"><?php echo esc_html( (string) $inq->status ); ?></span></td>
								<td style="font-family: monospace; font-size: 11.5px; color: var(--vpdl-text-muted);"><?php echo esc_html( substr( (string) $inq->created_at, 0, 10 ) ); ?></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			<?php else : ?>
				<p style="color: var(--vpdl-text-muted); font-size: 12.5px; margin: 0;"><?php esc_html_e( 'No inquiries logged for this client.', 'vpdl-management' ); ?></p>
			<?php endif; ?>
		</div>

		<div class="vpdl-cust-card" style="padding: 18px;">
			<h4 style="margin: 0 0 12px 0; font-size: 14px; font-weight: 800; color: var(--vpdl-text-main);">
				<?php esc_html_e( 'Quotations & Invoices', 'vpdl-management' ); ?> (<?php echo esc_html( (string) ( count( $cust_quotes ) + count( $cust_invoices ) ) ); ?>)
			</h4>
			<?php if ( ! empty( $cust_quotes ) || ! empty( $cust_invoices ) ) : ?>
				<table class="vpdl-cust-table">
					<thead>
						<tr>
							<th><?php esc_html_e( 'Reference', 'vpdl-management' ); ?></th>
							<th><?php esc_html_e( 'Status', 'vpdl-management' ); ?></th>
							<th style="text-align: right;"><?php esc_html_e( 'Amount', 'vpdl-management' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $cust_quotes as $cq ) : ?>
							<tr>
								<td style="font-family: monospace; font-weight: 700; color: var(--vpdl-accent);"><?php echo esc_html( (string) $cq->quote_number ); ?></td>
								<td><?php echo esc_html( (string) $cq->status ); ?></td>
								<td style="text-align: right; font-family: monospace; font-weight: 700;"><?php echo esc_html( $currency . number_format( (float) $cq->grand_total, 2 ) ); ?></td>
							</tr>
						<?php endforeach; ?>
						<?php foreach ( $cust_invoices as $ci ) : ?>
							<tr>
								<td style="font-family: monospace; font-weight: 700; color: #10b981;"><?php echo esc_html( (string) $ci->invoice_number ); ?></td>
								<td><?php echo esc_html( (string) $ci->payment_status ); ?></td>
								<td style="text-align: right; font-family: monospace; font-weight: 800; color: #10b981;"><?php echo esc_html( $currency . number_format( (float) $ci->grand_total, 2 ) ); ?></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			<?php else : ?>
				<p style="color: var(--vpdl-text-muted); font-size: 12.5px; margin: 0;"><?php esc_html_e( 'No quotations or invoices generated yet.', 'vpdl-management' ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</div>