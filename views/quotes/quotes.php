<?php
/**
 * View: VPDL Quotations & Scope Proposals Sub-Page
 * File: views/quotes.php
 *
 * @package VPDLManagement
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $wpdb;
$t_quotes = $wpdb->prefix . 'vpdl_quotations';
$t_cust   = $wpdb->prefix . 'vpdl_customers';
$currency = (string) get_option( 'vpdl_currency', '£' );
$base_url = admin_url( 'admin.php?page=vpdl' );

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$quotes    = $wpdb->get_results( "SELECT * FROM {$t_quotes} ORDER BY id DESC" );
$customers = $wpdb->get_results( "SELECT * FROM {$t_cust} ORDER BY name ASC" );
// phpcs:enable

$customer_map = array();
foreach ( $customers as $c ) {
	$customer_map[ (int) $c->id ] = $c;
}
?>

<div class="vpdl-quotes-page-content" id="vpdlQuotesModule">
	<div class="vpdl-panel" style="padding: 24px;">
		<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:20px;">
			<div>
				<h2 style="margin:0; font-size:18px; font-weight:700;"><?php esc_html_e( 'Quotations & Estimates Dispatch', 'vpdl-management' ); ?></h2>
				<p style="margin:4px 0 0 0; color:var(--vpdl-text-muted); font-size:13px;">
					<?php esc_html_e( 'Test and send quotations/estimates directly via Email or WhatsApp without third-party plugins.', 'vpdl-management' ); ?>
				</p>
			</div>
			<button type="button" class="button" data-action="print-window">
				<?php echo vpdl_get_svg( 'printer', '', 15 ); ?>
				<span><?php esc_html_e( 'Print List', 'vpdl-management' ); ?></span>
			</button>
		</div>

		<?php if ( empty( $quotes ) ) : ?>
			<p style="color:var(--vpdl-text-muted); margin:0;"><?php esc_html_e( 'No quotations found yet.', 'vpdl-management' ); ?></p>
		<?php else : ?>
			<div style="overflow-x:auto;">
				<table class="widefat striped" style="border-radius:8px; overflow:hidden;">
					<thead>
						<tr>
							<th><?php esc_html_e( 'Quote #', 'vpdl-management' ); ?></th>
							<th><?php esc_html_e( 'Client', 'vpdl-management' ); ?></th>
							<th><?php esc_html_e( 'Total', 'vpdl-management' ); ?></th>
							<th><?php esc_html_e( 'Status', 'vpdl-management' ); ?></th>
							<th><?php esc_html_e( 'Email Test & WhatsApp Dispatch', 'vpdl-management' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $quotes as $q ) : ?>
							<?php
							$cust         = $customer_map[ (int) $q->customer_id ] ?? null;
							$client_name  = $cust ? $cust->name : __( 'Unknown Client', 'vpdl-management' );
							$client_email = $cust ? sanitize_email( $cust->email ) : '';
							$wa_url       = vpdl_build_quote_whatsapp_url( $q, $cust );
							$share_url    = add_query_arg(
								array(
									'vpdl_view' => 'quote',
									'token'     => $q->access_token,
								),
								home_url( '/' )
							);
							?>
							<tr class="vpdl-quote-row">
								<td><strong><?php echo esc_html( $q->quote_number ); ?></strong></td>
								<td>
									<div><?php echo esc_html( $client_name ); ?></div>
									<?php if ( $cust && ! empty( $cust->phone ) ) : ?>
										<small style="color:var(--vpdl-text-muted);"><?php echo esc_html( $cust->phone ); ?></small>
									<?php endif; ?>
								</td>
								<td style="font-family:monospace; font-weight:700;">
									<?php echo esc_html( $currency . number_format( (float) $q->grand_total, 2 ) ); ?>
								</td>
								<td>
									<?php
									$status_urls = array(
										'Draft'    => wp_nonce_url( add_query_arg( array( 'view' => 'quotes', 'action' => 'update_status', 'quote_id' => $q->id, 'new_status' => 'Draft' ), $base_url ), 'vpdl_quote_status_nonce' ),
										'Sent'     => wp_nonce_url( add_query_arg( array( 'view' => 'quotes', 'action' => 'update_status', 'quote_id' => $q->id, 'new_status' => 'Sent' ), $base_url ), 'vpdl_quote_status_nonce' ),
										'Accepted' => wp_nonce_url( add_query_arg( array( 'view' => 'quotes', 'action' => 'update_status', 'quote_id' => $q->id, 'new_status' => 'Accepted' ), $base_url ), 'vpdl_quote_status_nonce' ),
										'Rejected' => wp_nonce_url( add_query_arg( array( 'view' => 'quotes', 'action' => 'update_status', 'quote_id' => $q->id, 'new_status' => 'Rejected' ), $base_url ), 'vpdl_quote_status_nonce' ),
									);
									?>
									<select data-action="status-select">
										<?php foreach ( $status_urls as $st_label => $st_url ) : ?>
											<option value="<?php echo esc_url( $st_url ); ?>" <?php selected( $q->status, $st_label ); ?>>
												<?php echo esc_html( $st_label ); ?>
											</option>
										<?php endforeach; ?>
									</select>
								</td>
								<td>
									<div style="display:flex; flex-wrap:wrap; gap:8px; align-items:center;">
										<button
											type="button"
											class="button"
											data-action="send-whatsapp"
											data-wa-url="<?php echo esc_url( $wa_url ); ?>"
										>
											<?php echo vpdl_get_svg( 'whatsapp', '', 15 ); ?>
											<span><?php esc_html_e( 'WhatsApp', 'vpdl-management' ); ?></span>
										</button>

										<button
											type="button"
											class="button"
											data-action="copy-share-link"
											data-url="<?php echo esc_url( $share_url ); ?>"
										>
											<?php echo vpdl_get_svg( 'copy', '', 15 ); ?>
											<span><?php esc_html_e( 'Copy Link', 'vpdl-management' ); ?></span>
										</button>

										<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-action="quote-email-form" style="display:inline-flex; gap:6px; align-items:center; margin:0;">
											<?php wp_nonce_field( 'vpdl_send_quote_email_action', 'vpdl_quote_email_nonce' ); ?>
											<input type="hidden" name="action" value="vpdl_send_quote_email">
											<input type="hidden" name="quote_id" value="<?php echo absint( $q->id ); ?>">
											<input type="hidden" name="is_test_send" value="1">
											<input
												type="email"
												name="recipient_email"
												value="<?php echo esc_attr( $client_email ); ?>"
												placeholder="<?php esc_attr_e( 'Test email...', 'vpdl-management' ); ?>"
												style="width:175px; padding:4px 8px;"
											>
											<button type="submit" class="button button-primary">
												<?php esc_html_e( 'Send Email', 'vpdl-management' ); ?>
											</button>
										</form>
									</div>
								</td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		<?php endif; ?>
	</div>
</div>