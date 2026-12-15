<?php
/**
 * Customers Page 1: Clients & Leads Directory Table
 * File: views/customers/page-list.php
 *
 * @package VPDLManagement
 * @version 1.3.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! current_user_can( 'vpdl_manage_customers' ) && ! current_user_can( 'manage_options' ) ) {
	wp_die( esc_html__( 'Unauthorized access.', 'vpdl-management' ), 403 );
}

global $wpdb;

$t_cust   = isset( $t_cust ) ? $t_cust : $wpdb->prefix . 'vpdl_customers';
$t_inq    = isset( $t_inq ) ? $t_inq : $wpdb->prefix . 'vpdl_inquiries';
$t_inv    = isset( $t_inv ) ? $t_inv : $wpdb->prefix . 'vpdl_invoices';
$currency = isset( $currency ) ? (string) $currency : (string) get_option( 'vpdl_currency', '£' );
$base_url = isset( $base_url ) ? (string) $base_url : admin_url( 'admin.php?page=vpdl&view=customers' );
$is_admin = current_user_can( 'manage_options' );

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$customers = $wpdb->get_results(
	"SELECT c.*,
			COALESCE(inq_agg.total_inquiries, 0) AS total_inquiries,
			COALESCE(inv_agg.total_billed, 0.00) AS total_billed
	 FROM {$t_cust} c
	 LEFT JOIN (
		 SELECT customer_id, COUNT(id) AS total_inquiries
		 FROM {$t_inq}
		 GROUP BY customer_id
	 ) inq_agg ON inq_agg.customer_id = c.id
	 LEFT JOIN (
		 SELECT customer_id, COALESCE(SUM(grand_total), 0.00) AS total_billed
		 FROM {$t_inv}
		 WHERE payment_status != 'Cancelled'
		 GROUP BY customer_id
	 ) inv_agg ON inv_agg.customer_id = c.id
	 ORDER BY c.id DESC
	 LIMIT 200"
);
// phpcs:enable

$rows      = array();
$seen_keys = array();

if ( is_array( $customers ) ) {
	foreach ( $customers as $cust ) {
		$c_name     = ! empty( $cust->name ) ? (string) $cust->name : __( 'Unnamed Client', 'vpdl-management' );
		$c_type     = ! empty( $cust->client_type ) ? (string) $cust->client_type : __( 'Homeowner', 'vpdl-management' );
		$c_phone    = (string) ( $cust->phone ?? '' );
		$c_email    = (string) ( $cust->email ?? '' );
		$c_postcode = (string) ( $cust->postcode ?? '' );
		$c_council  = (string) ( $cust->council_name ?? '' );
		$inq_cnt    = (int) ( $cust->total_inquiries ?? 0 );
		$billed_amt = (float) ( $cust->total_billed ?? 0.00 );

		$dedup_key = strtolower( '' !== trim( $c_email ) ? trim( $c_email ) : trim( $c_name ) );
		if ( '' !== $dedup_key ) {
			$seen_keys[ $dedup_key ] = true;
		}

		$rows[] = array(
			'source'        => 'pulse',
			'id'            => (int) ( $cust->id ?? 0 ),
			'name'          => $c_name,
			'type'          => $c_type,
			'phone'         => $c_phone,
			'email'         => $c_email,
			'postcode'      => $c_postcode,
			'council'       => $c_council,
			'inquiries_cnt' => $inq_cnt,
			'billed_amt'    => $billed_amt,
			'permalink'     => '',
		);
	}
}

// Pull client info from theme subdomain (/wp-json/planning/v1/theme-data) if helper exists.
if ( function_exists( 'vpdl_fetch_data_from_theme' ) ) {
	$theme_payload = vpdl_fetch_data_from_theme( '', false, 100 );
	if ( ! is_wp_error( $theme_payload ) && is_array( $theme_payload ) ) {
		$theme_candidates = array();

		// 1) If theme returns explicit client/user records in 'clients', 'users', or 'leads'.
		foreach ( array( 'clients', 'users', 'leads' ) as $bucket ) {
			if ( ! empty( $theme_payload[ $bucket ] ) && is_array( $theme_payload[ $bucket ] ) ) {
				foreach ( $theme_payload[ $bucket ] as $entry ) {
					if ( is_array( $entry ) ) {
						$theme_candidates[] = $entry;
					}
				}
			}
		}

		// 2) Also check 'items' if any item has client meta or client-related post type.
		if ( ! empty( $theme_payload['items'] ) && is_array( $theme_payload['items'] ) ) {
			foreach ( $theme_payload['items'] as $item ) {
				if ( ! is_array( $item ) ) {
					continue;
				}
				$meta      = isset( $item['meta'] ) && is_array( $item['meta'] ) ? $item['meta'] : array();
				$item_type = isset( $item['type'] ) ? sanitize_key( (string) $item['type'] ) : '';

				$is_client_record = in_array( $item_type, array( 'client', 'clients', 'lead', 'leads', 'customer', 'customers' ), true )
					|| isset( $meta['client_name'] )
					|| isset( $meta['client_email'] )
					|| isset( $meta['customer_name'] );

				if ( $is_client_record ) {
					$raw_name           = $meta['client_name'] ?? ( $meta['customer_name'] ?? ( $item['title'] ?? '' ) );
					$theme_candidates[] = array(
						'id'        => $item['id'] ?? 0,
						'name'      => is_scalar( $raw_name ) ? (string) $raw_name : '',
						'email'     => isset( $meta['client_email'] ) && is_scalar( $meta['client_email'] ) ? (string) $meta['client_email'] : ( isset( $meta['email'] ) && is_scalar( $meta['email'] ) ? (string) $meta['email'] : '' ),
						'phone'     => isset( $meta['client_phone'] ) && is_scalar( $meta['client_phone'] ) ? (string) $meta['client_phone'] : ( isset( $meta['phone'] ) && is_scalar( $meta['phone'] ) ? (string) $meta['phone'] : '' ),
						'postcode'  => isset( $meta['postcode'] ) && is_scalar( $meta['postcode'] ) ? (string) $meta['postcode'] : '',
						'council'   => isset( $meta['council_name'] ) && is_scalar( $meta['council_name'] ) ? (string) $meta['council_name'] : ( isset( $meta['council'] ) && is_scalar( $meta['council'] ) ? (string) $meta['council'] : '' ),
						'type'      => isset( $meta['client_type'] ) && is_scalar( $meta['client_type'] ) ? (string) $meta['client_type'] : __( 'Theme Client', 'vpdl-management' ),
						'permalink' => isset( $item['permalink'] ) && is_scalar( $item['permalink'] ) ? (string) $item['permalink'] : '',
					);
				}
			}
		}

		foreach ( $theme_candidates as $tc ) {
			$t_name = trim( (string) ( $tc['name'] ?? $tc['display_name'] ?? '' ) );
			if ( '' === $t_name ) {
				continue;
			}
			$t_email   = trim( (string) ( $tc['email'] ?? $tc['user_email'] ?? '' ) );
			$dedup_key = strtolower( '' !== $t_email ? $t_email : $t_name );
			if ( '' !== $dedup_key && isset( $seen_keys[ $dedup_key ] ) ) {
				continue;
			}
			if ( '' !== $dedup_key ) {
				$seen_keys[ $dedup_key ] = true;
			}

			$rows[] = array(
				'source'        => 'theme',
				'id'            => (int) ( $tc['id'] ?? 0 ),
				'name'          => $t_name,
				'type'          => ! empty( $tc['type'] ) ? (string) $tc['type'] : __( 'Theme Client', 'vpdl-management' ),
				'phone'         => (string) ( $tc['phone'] ?? '' ),
				'email'         => $t_email,
				'postcode'      => (string) ( $tc['postcode'] ?? '' ),
				'council'       => (string) ( $tc['council'] ?? '' ),
				'inquiries_cnt' => 0,
				'billed_amt'    => 0.00,
				'permalink'     => (string) ( $tc['permalink'] ?? '' ),
			);
		}
	}
}
?>

<style>
	.vpdl-cust-table-wrap {
		border-top: 3px solid #D71920;
	}
	.vpdl-cust-pill-theme {
		background: rgba(92, 77, 140, 0.12) !important;
		color: #5C4D8C !important;
		border: 1px solid rgba(92, 77, 140, 0.25);
	}
	.vpdl-cust-postcode-badge {
		background: rgba(84, 130, 185, 0.12) !important;
		color: #5482B9 !important;
		border: 1px solid rgba(84, 130, 185, 0.28);
	}
	.vpdl-cust-billed-val {
		color: #5482B9 !important;
		font-weight: 800;
	}
	.vpdl-cust-action-btn.vpdl-btn-delete {
		color: #D71920 !important;
		border-color: rgba(215, 25, 32, 0.28) !important;
	}
	.vpdl-cust-action-btn.vpdl-btn-delete:hover {
		background: #D71920 !important;
		color: #ffffff !important;
	}
</style>

<div class="vpdl-cust-card vpdl-cust-table-wrap" id="vpdlCustomersListCard">
	<div class="vpdl-cust-search-row vpdl-no-print">
		<input type="text" id="vpdlCustomerSearch" placeholder="<?php esc_attr_e( 'Search clients by name, phone, email, postcode, or council...', 'vpdl-management' ); ?>" class="vpdl-cust-search-input">
		<span id="vpdlCustomerCountDisplay" class="vpdl-cust-count-display">
			<?php
			printf(
				/* translators: %d: number of clients displayed */
				esc_html__( 'Showing %d clients', 'vpdl-management' ),
				absint( count( $rows ) )
			);
			?>
		</span>
	</div>

	<div class="vpdl-cust-responsive-table">
		<table class="vpdl-cust-table" id="vpdlCustomersTable">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Client & Type', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Contact Info', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Site Postcode & LPA', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Inquiries & Billed', 'vpdl-management' ); ?></th>
					<th class="vpdl-th-right vpdl-no-print"><?php esc_html_e( 'Actions', 'vpdl-management' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php if ( empty( $rows ) ) : ?>
					<tr>
						<td colspan="5" class="vpdl-cust-empty-state">
							<?php esc_html_e( 'No clients or leads registered yet. Click "Register New Client" to add your first record.', 'vpdl-management' ); ?>
						</td>
					</tr>
				<?php else : ?>
					<?php foreach ( $rows as $row ) : ?>
						<?php
						$is_theme_row = ( 'theme' === $row['source'] );
						$c_name       = $row['name'];
						$c_type       = $row['type'];
						$c_phone      = $row['phone'];
						$c_email      = $row['email'];
						$c_postcode   = $row['postcode'];
						$c_council    = $row['council'];
						$inq_cnt      = (int) $row['inquiries_cnt'];
						$billed_amt   = (float) $row['billed_amt'];
						$cust_id      = (int) $row['id'];
						?>
						<tr class="vpdl-cust-row" style="break-inside: avoid;">
							<td>
								<strong class="vpdl-cust-name-title"><?php echo esc_html( $c_name ); ?></strong>
								<span class="vpdl-cust-pill vpdl-pill-type"><?php echo esc_html( $c_type ); ?></span>
								<?php if ( $is_theme_row ) : ?>
									<span class="vpdl-cust-pill vpdl-cust-pill-theme"><?php esc_html_e( 'From Theme', 'vpdl-management' ); ?></span>
								<?php endif; ?>
							</td>
							<td>
								<div class="vpdl-cust-phone-val"><?php echo '' !== $c_phone ? esc_html( $c_phone ) : '—'; ?></div>
								<?php if ( ! empty( $c_email ) ) : ?>
									<span class="vpdl-cust-email-sub"><?php echo esc_html( $c_email ); ?></span>
								<?php endif; ?>
							</td>
							<td>
								<?php if ( ! empty( $c_postcode ) ) : ?>
									<span class="vpdl-cust-postcode-badge"><?php echo esc_html( $c_postcode ); ?></span>
								<?php else : ?>
									<span class="vpdl-cust-muted-dash">—</span>
								<?php endif; ?>
								<?php if ( ! empty( $c_council ) ) : ?>
									<span class="vpdl-cust-council-sub"><?php echo esc_html( $c_council ); ?></span>
								<?php endif; ?>
							</td>
							<td>
								<?php if ( $is_theme_row ) : ?>
									<span class="vpdl-cust-muted-dash"><?php esc_html_e( 'Synced from Theme', 'vpdl-management' ); ?></span>
								<?php else : ?>
									<div class="vpdl-cust-stat-line">
										<?php
										printf(
											/* translators: %d: total inquiries count */
											esc_html__( 'Inquiries: %d', 'vpdl-management' ),
											absint( $inq_cnt )
										);
										?>
									</div>
									<div class="vpdl-cust-billed-val">
										<?php echo esc_html( $currency . ' ' . number_format( $billed_amt, 2 ) ); ?>
									</div>
								<?php endif; ?>
							</td>
							<td class="vpdl-cust-actions-cell vpdl-no-print">
								<?php if ( $is_theme_row ) : ?>
									<?php if ( ! empty( $row['permalink'] ) ) : ?>
										<a href="<?php echo esc_url( $row['permalink'] ); ?>" target="_blank" rel="noopener noreferrer" class="vpdl-cust-action-btn vpdl-btn-view">
											<?php echo vpdl_get_svg( 'eye', '', 13 ); ?>
											<span><?php esc_html_e( 'View', 'vpdl-management' ); ?></span>
										</a>
									<?php else : ?>
										<span class="vpdl-cust-muted-dash">—</span>
									<?php endif; ?>
								<?php else : ?>
									<a href="<?php echo esc_url( add_query_arg( array( 'sub' => 'view', 'customer_id' => $cust_id ), $base_url ) ); ?>" class="vpdl-cust-action-btn vpdl-btn-view">
										<?php echo vpdl_get_svg( 'eye', '', 13 ); ?>
										<span><?php esc_html_e( 'View', 'vpdl-management' ); ?></span>
									</a>

									<a href="<?php echo esc_url( add_query_arg( array( 'sub' => 'edit', 'customer_id' => $cust_id ), $base_url ) ); ?>" class="vpdl-cust-action-btn vpdl-btn-edit">
										<?php echo vpdl_get_svg( 'edit', '', 13 ); ?>
										<span><?php esc_html_e( 'Edit', 'vpdl-management' ); ?></span>
									</a>

									<?php if ( $is_admin ) : ?>
										<a href="<?php echo esc_url( add_query_arg( array( 'sub' => 'delete', 'customer_id' => $cust_id ), $base_url ) ); ?>" class="vpdl-cust-action-btn vpdl-btn-delete">
											<?php echo vpdl_get_svg( 'trash', '', 13 ); ?>
											<span><?php esc_html_e( 'Delete', 'vpdl-management' ); ?></span>
										</a>
									<?php endif; ?>
								<?php endif; ?>
							</td>
						</tr>
					<?php endforeach; ?>
				<?php endif; ?>
			</tbody>
		</table>
	</div>
</div>