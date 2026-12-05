<?php
/**
 * Quotes Page 3: Detailed Quotation Dossier & Public Share View
 * File: views/quotes/page-view.php
 *
 * @package VPDLManagement
 * @version 1.3.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $wpdb;
if ( ! isset( $wpdb ) || ! is_object( $wpdb ) ) {
	$wpdb = $GLOBALS['wpdb'] ?? null;
}

if ( ! is_object( $wpdb ) ) {
	echo '<div class="vpdl-q-card" style="padding: 24px;"><p style="margin:0; color:#b91c1c; font-weight:600;">' . esc_html__( 'Database connection is unavailable.', 'vpdl-management' ) . '</p></div>';
	return;
}

$t_quotes      = ! empty( $t_quotes ) ? (string) $t_quotes : $wpdb->prefix . 'vpdl_quotations';
$t_cust        = ! empty( $t_cust ) ? (string) $t_cust : $wpdb->prefix . 'vpdl_customers';
$business_name = ! empty( $business_name ) ? (string) $business_name : (string) get_option( 'vpdl_business_name', 'VOLUME PLANNING AND DEVELOPMENTS LIMITED' );
$reg_no        = ! empty( $reg_no ) ? (string) $reg_no : (string) get_option( 'vpdl_reg_no', '' );
$vat_number    = ! empty( $vat_number ) ? (string) $vat_number : (string) get_option( 'vpdl_vat_number', '' );
$currency      = ! empty( $currency ) ? (string) $currency : (string) get_option( 'vpdl_currency', '£' );
$is_admin      = isset( $is_admin ) ? (bool) $is_admin : ( current_user_can( 'manage_options' ) || current_user_can( 'vpdl_manage_settings' ) );
$quote_id      = isset( $_GET['quote_id'] ) ? absint( $_GET['quote_id'] ) : 0;
$list_url      = add_query_arg(
	array(
		'page'    => 'vpdl',
		'view'    => 'quotes',
		'subview' => 'list',
		'sub'     => 'list',
	),
	admin_url( 'admin.php' )
);

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$quote_row = $quote_id > 0 ? $wpdb->get_row(
	$wpdb->prepare(
		"SELECT q.*, c.name AS customer_name, c.phone AS customer_phone, c.email AS customer_email, c.site_address, c.postcode
         FROM {$t_quotes} q
         LEFT JOIN {$t_cust} c ON q.customer_id = c.id
         WHERE q.id = %d",
		$quote_id
	)
) : null;
// phpcs:enable

if ( ! $quote_row ) :
	?>
	<div class="vpdl-q-card" style="padding: 32px; text-align: center;">
		<p style="color: var(--vpdl-text-muted); margin: 0 0 16px 0; font-size: 14px;">
			<?php esc_html_e( 'Requested quotation was not found.', 'vpdl-management' ); ?>
		</p>
		<a href="<?php echo esc_url( $list_url ); ?>" class="vpdl-q-btn vpdl-q-btn-primary-soft">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'arrow_left', '', 14 ) : ''; ?>
			<span><?php esc_html_e( 'Back to Quotations', 'vpdl-management' ); ?></span>
		</a>
	</div>
	<?php
	return;
endif;

$items        = json_decode( (string) ( $quote_row->items_json ?? '' ), true );
$items        = is_array( $items ) ? $items : array();
$st_val       = ! empty( $quote_row->status ) ? (string) $quote_row->status : 'Draft';
$st_lower     = strtolower( $st_val );
$status_class = 'vpdl-q-badge-draft';
if ( in_array( $st_lower, array( 'accepted', 'converted', 'invoiced' ), true ) ) {
	$status_class = 'vpdl-q-badge-accepted';
} elseif ( 'sent' === $st_lower ) {
	$status_class = 'vpdl-q-badge-sent';
} elseif ( 'rejected' === $st_lower ) {
	$status_class = 'vpdl-q-badge-rejected';
}

$client_name  = ! empty( $quote_row->customer_name ) ? (string) $quote_row->customer_name : __( 'Unknown Client', 'vpdl-management' );
$client_email = ! empty( $quote_row->customer_email ) ? sanitize_email( (string) $quote_row->customer_email ) : '';
$public_url   = ! empty( $quote_row->access_token ) ? home_url( '?vpdl_view=quote&token=' . rawurlencode( (string) $quote_row->access_token ) ) : '';
$edit_url     = add_query_arg(
	array(
		'page'     => 'vpdl',
		'view'     => 'quotes',
		'subview'  => 'edit',
		'sub'      => 'edit',
		'quote_id' => absint( $quote_row->id ),
	),
	admin_url( 'admin.php' )
);
$del_url      = add_query_arg(
	array(
		'page'     => 'vpdl',
		'view'     => 'quotes',
		'subview'  => 'delete',
		'sub'      => 'delete',
		'quote_id' => absint( $quote_row->id ),
	),
	admin_url( 'admin.php' )
);
$convert_url  = wp_nonce_url(
	add_query_arg(
		array(
			'page'     => 'vpdl',
			'view'     => 'quotes',
			'action'   => 'convert_invoice',
			'quote_id' => absint( $quote_row->id ),
		),
		admin_url( 'admin.php' )
	),
	'vpdl_quote_convert_nonce'
);

if ( function_exists( 'vpdl_build_quote_whatsapp_url' ) ) {
	$customer_obj = (object) array(
		'name'  => $client_name,
		'phone' => (string) ( $quote_row->customer_phone ?? '' ),
		'email' => $client_email,
	);
	$wa_url = vpdl_build_quote_whatsapp_url( $quote_row, $customer_obj );
} else {
	$quote_num   = ! empty( $quote_row->quote_number ) ? (string) $quote_row->quote_number : 'QUO-' . absint( $quote_row->id );
	$grand_total = number_format( (float) $quote_row->grand_total, 2 );
	$wa_text     = '*' . $business_name . "*\n"
		. 'Quotation: *' . $quote_num . "*\n"
		. 'Dear ' . $client_name . ",\n"
		. '*Total Estimate: ' . $currency . $grand_total . "*\n"
		. 'View full quote: ' . $public_url;
	$digits      = ! empty( $quote_row->customer_phone ) ? preg_replace( '/[^0-9]/', '', (string) $quote_row->customer_phone ) : '';
	if ( strlen( $digits ) === 11 && strpos( $digits, '07' ) === 0 ) {
		$digits = '44' . substr( $digits, 1 );
	}
	$wa_url = ! empty( $digits )
		? 'https://wa.me/' . $digits . '?text=' . rawurlencode( $wa_text )
		: 'https://api.whatsapp.com/send?text=' . rawurlencode( $wa_text );
}
?>

<div class="vpdl-q-card vpdl-q-form-card" style="max-width: 920px; margin: 0 auto;">
	<div class="vpdl-q-doc-header">
		<div>
			<div class="vpdl-q-co-name"><?php echo esc_html( $business_name ); ?></div>
			<div class="vpdl-q-co-meta">
				<?php if ( ! empty( $reg_no ) ) : ?>
					<?php esc_html_e( 'CRN:', 'vpdl-management' ); ?> <strong><?php echo esc_html( $reg_no ); ?></strong>
				<?php endif; ?>
				<?php if ( ! empty( $vat_number ) ) : ?>
					<?php echo ! empty( $reg_no ) ? ' | ' : ''; ?>
					<?php esc_html_e( 'VAT:', 'vpdl-management' ); ?> <strong><?php echo esc_html( $vat_number ); ?></strong>
				<?php endif; ?>
			</div>
		</div>

		<div class="vpdl-q-view-toolbar vpdl-no-print">
			<?php if ( ! in_array( $st_lower, array( 'invoiced', 'converted' ), true ) ) : ?>
				<a href="<?php echo esc_url( $convert_url ); ?>" class="vpdl-q-btn vpdl-q-btn-invoice">
					<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'arrow_right', '', 13 ) : ''; ?>
					<span><?php esc_html_e( 'To Invoice', 'vpdl-management' ); ?></span>
				</a>
			<?php endif; ?>

			<a href="<?php echo esc_url( $edit_url ); ?>" class="vpdl-q-btn">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'edit', '', 13 ) : ''; ?>
				<span><?php esc_html_e( 'Edit', 'vpdl-management' ); ?></span>
			</a>

			<button type="button" class="vpdl-q-btn vpdl-q-btn-wa" data-action="send-whatsapp" data-wa-url="<?php echo esc_url( $wa_url ); ?>">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'whatsapp', '', 13 ) : ''; ?>
				<span><?php esc_html_e( 'WhatsApp', 'vpdl-management' ); ?></span>
			</button>

			<button type="button" class="vpdl-q-btn vpdl-q-btn-primary" data-action="print-window">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'printer', '', 13 ) : ''; ?>
				<span><?php esc_html_e( 'Print / PDF', 'vpdl-management' ); ?></span>
			</button>

			<?php if ( $is_admin ) : ?>
				<a href="<?php echo esc_url( $del_url ); ?>" class="vpdl-q-btn vpdl-q-btn-delete">
					<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'trash', '', 13 ) : ''; ?>
					<span><?php esc_html_e( 'Delete', 'vpdl-management' ); ?></span>
				</a>
			<?php endif; ?>

			<a href="<?php echo esc_url( $list_url ); ?>" class="vpdl-q-btn">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'arrow_left', '', 13 ) : ''; ?>
				<span><?php esc_html_e( 'Back', 'vpdl-management' ); ?></span>
			</a>
		</div>
	</div>

	<div class="vpdl-q-meta-strip">
		<span class="vpdl-q-badge <?php echo esc_attr( $status_class ); ?>">
			<?php printf( esc_html__( 'Status: %s', 'vpdl-management' ), esc_html( $st_val ) ); ?>
		</span>
		<span class="vpdl-q-mono-ref">
			<?php echo esc_html( (string) $quote_row->quote_number ); ?>
		</span>
	</div>

	<div class="vpdl-q-parties-grid">
		<div class="vpdl-q-party-cell">
			<div class="vpdl-q-section-title"><?php esc_html_e( 'Client Details', 'vpdl-management' ); ?></div>
			<div class="vpdl-q-party-name"><?php echo esc_html( $client_name ); ?></div>
			<div class="vpdl-q-party-details">
				<?php if ( ! empty( $quote_row->customer_phone ) ) : ?>
					<div><?php echo esc_html( (string) $quote_row->customer_phone ); ?></div>
				<?php endif; ?>
				<?php if ( ! empty( $quote_row->customer_email ) ) : ?>
					<div><?php echo esc_html( (string) $quote_row->customer_email ); ?></div>
				<?php endif; ?>
			</div>
		</div>

		<div class="vpdl-q-party-cell">
			<div class="vpdl-q-section-title"><?php esc_html_e( 'Site & Area Scope', 'vpdl-management' ); ?></div>
			<div class="vpdl-q-party-name"><?php echo esc_html( ! empty( $quote_row->site_address ) ? (string) $quote_row->site_address : '—' ); ?></div>
			<div class="vpdl-q-party-details">
				<div>
					<?php esc_html_e( 'Postcode:', 'vpdl-management' ); ?>
					<strong><?php echo esc_html( ! empty( $quote_row->customer_postcode ) ? (string) $quote_row->customer_postcode : '—' ); ?></strong>
				</div>
				<div>
					<?php esc_html_e( 'Floor Area:', 'vpdl-management' ); ?>
					<strong><?php echo esc_html( number_format( (float) $quote_row->total_sqm, 2 ) ); ?> sq.m</strong>
				</div>
			</div>
		</div>
	</div>

	<div class="vpdl-q-items-box vpdl-q-table-responsive">
		<table class="vpdl-q-items-table">
			<thead class="vpdl-q-items-thead">
				<tr>
					<th style="text-align: left;"><?php esc_html_e( 'Description', 'vpdl-management' ); ?></th>
					<th style="text-align: center;"><?php esc_html_e( 'Qty', 'vpdl-management' ); ?></th>
					<th style="text-align: right;"><?php esc_html_e( 'Unit Price', 'vpdl-management' ); ?></th>
					<th style="text-align: right;"><?php esc_html_e( 'Total', 'vpdl-management' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php if ( ! empty( $items ) ) : ?>
					<?php
					foreach ( $items as $it ) :
						$desc = (string) ( $it['description'] ?? ( $it['desc'] ?? __( 'Service Item', 'vpdl-management' ) ) );
						$qty  = (float) ( $it['quantity'] ?? ( $it['qty'] ?? 1 ) );
						$up   = (float) ( $it['unit_price'] ?? ( $it['price'] ?? 0 ) );
						$tot  = isset( $it['total'] ) ? (float) $it['total'] : ( $qty * $up );
						?>
						<tr class="vpdl-q-item-row">
							<td class="vpdl-q-item-td">
								<div class="vpdl-q-item-desc"><?php echo esc_html( $desc ); ?></div>
							</td>
							<td class="vpdl-q-item-qty">
								<?php echo esc_html( (string) $qty ); ?>
							</td>
							<td class="vpdl-q-item-fee">
								<?php echo esc_html( $currency . ' ' . number_format( $up, 2 ) ); ?>
							</td>
							<td class="vpdl-q-item-fee">
								<?php echo esc_html( $currency . ' ' . number_format( $tot, 2 ) ); ?>
							</td>
						</tr>
					<?php endforeach; ?>
				<?php else : ?>
					<tr class="vpdl-q-item-row">
						<td colspan="4" class="vpdl-q-item-td" style="text-align: center; color: var(--vpdl-text-muted);">
							<?php esc_html_e( 'Lump-sum quotation entry.', 'vpdl-management' ); ?>
						</td>
					</tr>
				<?php endif; ?>
			</tbody>
		</table>
	</div>

	<div class="vpdl-q-totals-container">
		<div class="vpdl-q-totals-block">
			<div class="vpdl-q-totals-line">
				<span><?php esc_html_e( 'Net Subtotal:', 'vpdl-management' ); ?></span>
				<span class="vpdl-q-totals-line-val"><?php echo esc_html( $currency . ' ' . number_format( (float) $quote_row->subtotal, 2 ) ); ?></span>
			</div>
			<div class="vpdl-q-totals-line">
				<span><?php esc_html_e( 'VAT Total:', 'vpdl-management' ); ?></span>
				<span class="vpdl-q-totals-line-val"><?php echo esc_html( $currency . ' ' . number_format( (float) $quote_row->vat_amount, 2 ) ); ?></span>
			</div>
			<div class="vpdl-q-totals-grand">
				<span><?php esc_html_e( 'Grand Total:', 'vpdl-management' ); ?></span>
				<span style="font-family: monospace;"><?php echo esc_html( $currency . ' ' . number_format( (float) $quote_row->grand_total, 2 ) ); ?></span>
			</div>
		</div>
	</div>

	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-action="quote-email-form" class="vpdl-q-inline-mail vpdl-no-print" style="margin-bottom: 16px;">
		<?php wp_nonce_field( 'vpdl_send_quote_email_action', 'vpdl_quote_email_nonce' ); ?>
		<input type="hidden" name="action" value="vpdl_send_quote_email">
		<input type="hidden" name="quote_id" value="<?php echo absint( $quote_row->id ); ?>">
		<input type="hidden" name="is_test_send" value="1">
		<input
			type="email"
			name="recipient_email"
			value="<?php echo esc_attr( $client_email ); ?>"
			placeholder="<?php esc_attr_e( 'Recipient email...', 'vpdl-management' ); ?>"
			required
			class="vpdl-q-mail-input"
			style="min-width: 220px;"
		>
		<button type="submit" class="vpdl-q-btn vpdl-q-btn-mail">
			<?php esc_html_e( 'Send Email', 'vpdl-management' ); ?>
		</button>
	</form>

	<?php if ( ! empty( $public_url ) ) : ?>
		<div class="vpdl-q-share-box vpdl-no-print">
			<strong><?php esc_html_e( 'Client Share Link:', 'vpdl-management' ); ?></strong>
			<a href="<?php echo esc_url( $public_url ); ?>" target="_blank" rel="noopener noreferrer" style="font-family: monospace; color: var(--vpdl-accent); word-break: break-all;">
				<?php echo esc_html( $public_url ); ?>
			</a>
		</div>
	<?php endif; ?>
</div>