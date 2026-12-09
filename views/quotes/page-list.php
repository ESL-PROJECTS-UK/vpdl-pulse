<?php
/**
 * Quotes Page 1: Clean & Compact Quotations Table
 * File: views/quotes/page-list.php
 *
 * @package VPDLManagement
 * @version 1.3.1
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $wpdb;
if ( ! isset( $wpdb ) || ! is_object( $wpdb ) ) {
	$wpdb = $GLOBALS['wpdb'] ?? null;
}

if ( ! is_object( $wpdb ) ) {
	echo '<div class="vpdl-q-card vpdl-q-clean-card"><p style="margin:0; color:#b91c1c; font-weight:600;">' . esc_html__( 'Database connection is unavailable.', 'vpdl-management' ) . '</p></div>';
	return;
}

$t_quotes = ! empty( $t_quotes ) ? (string) $t_quotes : $wpdb->prefix . 'vpdl_quotations';
$t_cust   = ! empty( $t_cust ) ? (string) $t_cust : $wpdb->prefix . 'vpdl_customers';
$currency = isset( $currency ) ? (string) $currency : (string) get_option( 'vpdl_currency', '£' );
$b_name   = (string) get_option( 'vpdl_business_name', 'VOLUME PLANNING AND DEVELOPMENTS LIMITED' );

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$quotes = $wpdb->get_results(
	"SELECT q.id, q.quote_number, q.customer_id, q.subtotal, q.vat_amount, q.grand_total, q.status, q.access_token, q.created_at,
	        c.name AS customer_name, c.email AS customer_email, c.phone AS customer_phone
	 FROM {$t_quotes} q
	 LEFT JOIN {$t_cust} c ON q.customer_id = c.id
	 ORDER BY q.id DESC
	 LIMIT 200"
);
// phpcs:enable

$vpdl_list_quote_wa_url = static function ( $quote, $currency, $b_name ) {
	if ( function_exists( 'vpdl_build_quote_whatsapp_url' ) ) {
		$customer_obj = (object) array(
			'name'  => ! empty( $quote->customer_name ) ? (string) $quote->customer_name : 'Client',
			'phone' => ! empty( $quote->customer_phone ) ? (string) $quote->customer_phone : '',
			'email' => ! empty( $quote->customer_email ) ? (string) $quote->customer_email : '',
		);
		return vpdl_build_quote_whatsapp_url( $quote, $customer_obj );
	}

	$token     = isset( $quote->access_token ) ? sanitize_text_field( (string) $quote->access_token ) : '';
	$share_url = add_query_arg(
		array(
			'vpdl_view' => 'quote',
			'token'     => $token,
		),
		home_url( '/' )
	);

	$client_name = ! empty( $quote->customer_name ) ? sanitize_text_field( (string) $quote->customer_name ) : 'Client';
	$quote_num   = ! empty( $quote->quote_number ) ? sanitize_text_field( (string) $quote->quote_number ) : 'QUO-' . absint( $quote->id );
	$grand_total = number_format( (float) ( $quote->grand_total ?? 0 ), 2 );

	$text = '*' . $b_name . "*\n"
		. 'Quotation: *' . $quote_num . "*\n"
		. 'Dear ' . $client_name . ",\n"
		. '*Total Estimate: ' . $currency . $grand_total . "*\n"
		. 'View full quote: ' . $share_url;

	$digits = ! empty( $quote->customer_phone ) ? preg_replace( '/[^0-9]/', '', (string) $quote->customer_phone ) : '';
	if ( strlen( $digits ) === 11 && strpos( $digits, '07' ) === 0 ) {
		$digits = '44' . substr( $digits, 1 );
	}

	$encoded = rawurlencode( $text );
	return ! empty( $digits )
		? 'https://wa.me/' . $digits . '?text=' . $encoded
		: 'https://api.whatsapp.com/send?text=' . rawurlencode( $text );
};
?>

<div class="vpdl-q-card vpdl-q-clean-card">
	<div class="vpdl-q-toolbar vpdl-no-print">
		<input
			type="text"
			id="vpdlQuoteSearch"
			placeholder="<?php esc_attr_e( 'Search quote #, client, or status...', 'vpdl-management' ); ?>"
			class="vpdl-q-search-box"
		>
		<span id="vpdlQuoteCountDisplay" class="vpdl-q-count-pill">
			<?php printf( esc_html__( '%d Quotations', 'vpdl-management' ), absint( is_array( $quotes ) ? count( $quotes ) : 0 ) ); ?>
		</span>
	</div>

	<div class="vpdl-q-table-responsive">
		<table class="vpdl-q-table vpdl-q-clean-table" id="vpdlQuotesTable">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Quote Ref', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Client', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Total', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Status', 'vpdl-management' ); ?></th>
					<th class="vpdl-no-print" style="text-align:right;"><?php esc_html_e( 'Dispatch & View', 'vpdl-management' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php if ( empty( $quotes ) ) : ?>
					<tr>
						<td colspan="5" class="vpdl-q-empty-state">
							<div class="vpdl-q-empty-title"><?php esc_html_e( 'No quotations found', 'vpdl-management' ); ?></div>
							<div class="vpdl-q-empty-desc"><?php esc_html_e( 'Click "+ Add Quotation" above to create one.', 'vpdl-management' ); ?></div>
						</td>
					</tr>
				<?php else : ?>
					<?php
					foreach ( $quotes as $q ) :
						$st_val       = ! empty( $q->status ) ? (string) $q->status : 'Draft';
						$st_lower     = strtolower( $st_val );
						$status_class = 'vpdl-q-badge-draft';
						if ( in_array( $st_lower, array( 'accepted', 'converted', 'invoiced' ), true ) ) {
							$status_class = 'vpdl-q-badge-accepted';
						} elseif ( 'sent' === $st_lower ) {
							$status_class = 'vpdl-q-badge-sent';
						} elseif ( 'rejected' === $st_lower ) {
							$status_class = 'vpdl-q-badge-rejected';
						}

						$client_name  = ! empty( $q->customer_name ) ? (string) $q->customer_name : __( 'Unknown Client', 'vpdl-management' );
						$client_email = ! empty( $q->customer_email ) ? sanitize_email( (string) $q->customer_email ) : '';
						$view_url     = add_query_arg(
							array(
								'view'     => 'quotes',
								'subview'  => 'view',
								'sub'      => 'view',
								'quote_id' => absint( $q->id ),
							),
							admin_url( 'admin.php?page=vpdl' )
						);
						$wa_url       = $vpdl_list_quote_wa_url( $q, $currency, $b_name );
						$email_id     = 'vpdl_q_email_' . absint( $q->id );
						?>
						<tr class="vpdl-quotes-row" style="break-inside: avoid;">
							<td>
								<span class="vpdl-q-mono-ref"><?php echo esc_html( (string) $q->quote_number ); ?></span>
								<div class="vpdl-q-date-sub"><?php echo esc_html( substr( (string) $q->created_at, 0, 10 ) ); ?></div>
							</td>
							<td>
								<span class="vpdl-q-client-name"><?php echo esc_html( $client_name ); ?></span>
							</td>
							<td>
								<span class="vpdl-q-gross-total"><?php echo esc_html( $currency . number_format( (float) $q->grand_total, 2 ) ); ?></span>
							</td>
							<td>
								<span class="vpdl-q-badge <?php echo esc_attr( $status_class ); ?>">
									<?php echo esc_html( $st_val ); ?>
								</span>
							</td>
							<td class="vpdl-no-print">
								<div class="vpdl-q-clean-actions">
									<a href="<?php echo esc_url( $view_url ); ?>" class="vpdl-q-btn vpdl-q-btn-primary-soft">
										<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'eye', '', 13 ) : ''; ?>
										<span><?php esc_html_e( 'View', 'vpdl-management' ); ?></span>
									</a>

									<button
										type="button"
										class="vpdl-q-btn vpdl-q-btn-wa"
										data-action="send-whatsapp"
										data-wa-url="<?php echo esc_url( $wa_url ); ?>"
									>
										<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'whatsapp', '', 13 ) : ''; ?>
										<span><?php esc_html_e( 'WhatsApp', 'vpdl-management' ); ?></span>
									</button>

									<form
										method="post"
										action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"
										data-action="quote-email-form"
										class="vpdl-q-inline-mail"
									>
										<?php wp_nonce_field( 'vpdl_send_quote_email_action', 'vpdl_quote_email_nonce' ); ?>
										<input type="hidden" name="action" value="vpdl_send_quote_email">
										<input type="hidden" name="quote_id" value="<?php echo absint( $q->id ); ?>">
										<input type="hidden" name="is_test_send" value="0">
										<label for="<?php echo esc_attr( $email_id ); ?>" class="screen-reader-text">
											<?php esc_html_e( 'Recipient email', 'vpdl-management' ); ?>
										</label>
										<input
											id="<?php echo esc_attr( $email_id ); ?>"
											type="email"
											name="recipient_email"
											value="<?php echo esc_attr( $client_email ); ?>"
											placeholder="<?php esc_attr_e( 'Email address...', 'vpdl-management' ); ?>"
											required
											class="vpdl-q-mail-input"
										>
										<button type="submit" class="vpdl-q-btn vpdl-q-btn-mail">
											<?php esc_html_e( 'Send Email', 'vpdl-management' ); ?>
										</button>
									</form>
								</div>
							</td>
						</tr>
					<?php endforeach; ?>
				<?php endif; ?>
			</tbody>
		</table>
	</div>
</div>