<?php
/**
 * Customers Page 1: Clients & Leads Directory Table
 * File: views/customers/page-list.php
 *
 * @package VPDLManagement
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$customers = $wpdb->get_results(
	"SELECT c.*, 
            (SELECT COUNT(id) FROM {$t_inq} WHERE customer_id = c.id) AS total_inquiries,
            (SELECT COALESCE(SUM(grand_total), 0.00) FROM {$t_inv} WHERE customer_id = c.id AND payment_status != 'Cancelled') AS total_billed
     FROM {$t_cust} c 
     ORDER BY c.id DESC 
     LIMIT 200"
);
// phpcs:enable
?>

<div class="vpdl-cust-card vpdl-cust-table-wrap">
	<div class="vpdl-cust-search-row">
		<input type="text" id="vpdlCustomerSearch" placeholder="<?php esc_attr_e( 'Search clients by name, phone, email, postcode, or council...', 'vpdl-management' ); ?>" class="vpdl-cust-search-input">
		<span id="vpdlCustomerCountDisplay" class="vpdl-cust-count-display">
			<?php printf( esc_html__( 'Showing %d clients', 'vpdl-management' ), absint( is_array( $customers ) ? count( $customers ) : 0 ) ); ?>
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
					<th class="vpdl-th-right"><?php esc_html_e( 'Actions', 'vpdl-management' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php if ( empty( $customers ) ) : ?>
					<tr>
						<td colspan="5" class="vpdl-cust-empty-state">
							<?php esc_html_e( 'No clients or leads registered yet. Click "Register New Client" to add your first record.', 'vpdl-management' ); ?>
						</td>
					</tr>
				<?php else : ?>
					<?php
					foreach ( $customers as $cust ) :
						$c_name     = ! empty( $cust->name ) ? (string) $cust->name : __( 'Unnamed Client', 'vpdl-management' );
						$c_type     = ! empty( $cust->client_type ) ? (string) $cust->client_type : __( 'Homeowner', 'vpdl-management' );
						$c_phone    = (string) ( $cust->phone ?? '' );
						$c_email    = (string) ( $cust->email ?? '' );
						$c_postcode = (string) ( $cust->postcode ?? '' );
						$c_council  = (string) ( $cust->council_name ?? '' );
						$inq_cnt    = (int) ( $cust->total_inquiries ?? 0 );
						$billed_amt = (float) ( $cust->total_billed ?? 0.00 );
						?>
						<tr class="vpdl-cust-row">
							<td>
								<strong class="vpdl-cust-name-title"><?php echo esc_html( $c_name ); ?></strong>
								<span class="vpdl-cust-pill vpdl-pill-type"><?php echo esc_html( $c_type ); ?></span>
							</td>
							<td>
								<div class="vpdl-cust-phone-val"><?php echo esc_html( $c_phone ); ?></div>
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
								<div class="vpdl-cust-stat-line">
									<?php printf( esc_html__( 'Inquiries: %d', 'vpdl-management' ), absint( $inq_cnt ) ); ?>
								</div>
								<div class="vpdl-cust-billed-val">
									<?php echo esc_html( $currency . ' ' . number_format( $billed_amt, 2 ) ); ?>
								</div>
							</td>
							<td class="vpdl-cust-actions-cell">
								<a href="<?php echo esc_url( add_query_arg( array( 'sub' => 'view', 'customer_id' => $cust->id ), $base_url ) ); ?>" class="vpdl-cust-action-btn vpdl-btn-view">
									<?php echo vpdl_get_svg( 'eye', '', 13 ); ?>
									<span><?php esc_html_e( 'View', 'vpdl-management' ); ?></span>
								</a>

								<a href="<?php echo esc_url( add_query_arg( array( 'sub' => 'edit', 'customer_id' => $cust->id ), $base_url ) ); ?>" class="vpdl-cust-action-btn vpdl-btn-edit">
									<?php echo vpdl_get_svg( 'edit', '', 13 ); ?>
									<span><?php esc_html_e( 'Edit', 'vpdl-management' ); ?></span>
								</a>

								<?php if ( $is_admin ) : ?>
									<a href="<?php echo esc_url( add_query_arg( array( 'sub' => 'delete', 'customer_id' => $cust->id ), $base_url ) ); ?>" class="vpdl-cust-action-btn vpdl-btn-delete">
										<?php echo vpdl_get_svg( 'trash', '', 13 ); ?>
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