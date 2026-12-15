<?php
/**
 * Quotes Page 3: Detailed Quotation Dossier & Print-Ready PDF Layout
 * File: views/quotes/page-view.php
 *
 * @package VPDLManagement
 * @version 1.4.3
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! current_user_can( 'vpdl_access_terminal' ) && ! current_user_can( 'vpdl_create_quotes' ) && ! current_user_can( 'manage_options' ) ) {
	wp_die( esc_html__( 'Unauthorized access.', 'vpdl-management' ), 403 );
}

global $wpdb;
if ( ! isset( $wpdb ) || ! is_object( $wpdb ) ) {
	$wpdb = $GLOBALS['wpdb'] ?? null;
}

if ( ! is_object( $wpdb ) ) {
	echo '<div class="vpdl-q-card" style="padding: 24px; border-top: 4px solid #D71920;"><p style="margin:0; color:#D71920; font-weight:700;">' . esc_html__( 'Database connection is unavailable.', 'vpdl-management' ) . '</p></div>';
	return;
}

$t_quotes       = ! empty( $t_quotes ) ? (string) $t_quotes : $wpdb->prefix . 'vpdl_quotations';
$t_cust         = ! empty( $t_cust ) ? (string) $t_cust : $wpdb->prefix . 'vpdl_customers';
$business_name  = ! empty( $business_name ) ? (string) $business_name : (string) get_option( 'vpdl_business_name', 'VOLUME PLANNING AND DEVELOPMENTS LIMITED' );
$company_tag    = (string) get_option( 'vpdl_company_tag', 'VPDL Offers Project Management, Civil and Structural Engineering, Planning and Survey Services' );
$reg_no         = ! empty( $reg_no ) ? (string) $reg_no : (string) get_option( 'vpdl_reg_no', '08456916' );
$vat_number     = ! empty( $vat_number ) ? (string) $vat_number : (string) get_option( 'vpdl_vat_number', '' );
$b_address      = (string) get_option( 'vpdl_address', 'VPDL - Welsh ICE Ty Merlin, Caerphilly Business Park, Van Rd, Caerphilly CF83 3GS' );
$b_phone        = (string) get_option( 'vpdl_phone', '+447806990035' );
$b_email        = (string) get_option( 'vpdl_email', 'vpdl.uk@gmail.com' );
$quote_validity = absint( get_option( 'vpdl_quote_validity', 30 ) );
$quote_terms    = (string) get_option(
	'vpdl_quote_terms',
	"No separate VAT is charged to the client; VAT allowance is included strictly so the client can budget the total price.\n1. Unless noted otherwise in the Agreement payment of interim invoices, if any, and of the final invoice is due on the date of invoice.\n2. The Client agrees to issue any notice to withhold payment no later than date of invoice plus 14 days.\n3. Interest, at the rate of 15% over the base rate of Lloyds TSB Bank plc shall be added to all amounts remaining unpaid after the final date for payment.\n4. Unless payment is not received in full as per contract further action may will be instigated, the solicitors will be instructed for debts recovery.\n5. A reminder letter carries a charge of £70"
);

$bank_account = (string) get_option( 'vpdl_bank_account', 'VOLUME PLANNING AND DEVELOPMENTS LIMITED' );
$bank_name    = (string) get_option( 'vpdl_bank_name', 'National Westminster Bank Plc' );
$bank_acc_no  = (string) get_option( 'vpdl_bank_account_no', '10214623' );
$bank_sort    = (string) get_option( 'vpdl_bank_sort_code', '60-20-12' );
$payment_url  = (string) get_option( 'vpdl_payment_link', 'https://paymentrequest.natwestpayit.com/reusable-links/ba12c937-8e11-4b63-824c-52943fb0fd0e' );

$logo_url = function_exists( 'vpdl_get_company_logo_url' ) ? vpdl_get_company_logo_url() : (string) get_option( 'vpdl_logo_url', '' );
if ( '' === $logo_url ) {
	$logo_url = 'https://pulse.vpdl.co.uk/wp-content/uploads/2026/12/logo.png';
}

$currency         = ! empty( $currency ) ? (string) $currency : (string) get_option( 'vpdl_currency', '£' );
$is_admin         = isset( $is_admin ) ? (bool) $is_admin : current_user_can( 'manage_options' );
$can_create_quote = $is_admin || current_user_can( 'vpdl_create_quotes' );
$quote_id         = isset( $_GET['quote_id'] ) ? absint( $_GET['quote_id'] ) : 0;
$list_url         = add_query_arg(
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
		"SELECT q.*, c.name AS customer_name, c.phone AS customer_phone, c.email AS customer_email, c.site_address, c.postcode, c.council_name
		 FROM {$t_quotes} q
		 LEFT JOIN {$t_cust} c ON q.customer_id = c.id
		 WHERE q.id = %d",
		$quote_id
	)
) : null;
// phpcs:enable

if ( ! $quote_row ) :
	?>
	<div class="vpdl-q-card" style="padding: 32px; text-align: center; border-top: 4px solid #D71920;">
		<p style="color: var(--vpdl-text-muted); margin: 0 0 16px 0; font-size: 14px;">
			<?php esc_html_e( 'Requested quotation was not found.', 'vpdl-management' ); ?>
		</p>
		<a href="<?php echo esc_url( $list_url ); ?>" class="vpdl-q-btn vpdl-q-btn-primary-soft" style="text-decoration: none;">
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
$issue_date   = ! empty( $quote_row->created_at ) ? substr( (string) $quote_row->created_at, 0, 10 ) : current_time( 'Y-m-d' );
$issue_ts     = strtotime( $issue_date ) ?: time();
$valid_until  = gmdate( 'Y-m-d', strtotime( '+' . max( 1, $quote_validity ) . ' days', $issue_ts ) );
$public_url   = ! empty( $quote_row->access_token ) ? home_url( '?vpdl_view=quote&token=' . rawurlencode( (string) $quote_row->access_token ) ) : '';

$edit_url    = add_query_arg(
	array(
		'page'     => 'vpdl',
		'view'     => 'quotes',
		'subview'  => 'edit',
		'sub'      => 'edit',
		'quote_id' => absint( $quote_row->id ),
	),
	admin_url( 'admin.php' )
);
$del_url     = add_query_arg(
	array(
		'page'     => 'vpdl',
		'view'     => 'quotes',
		'subview'  => 'delete',
		'sub'      => 'delete',
		'quote_id' => absint( $quote_row->id ),
	),
	admin_url( 'admin.php' )
);
$convert_url = wp_nonce_url(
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
		. '*Total Budget Estimate: ' . $currency . $grand_total . "*\n"
		. 'View full quote: ' . $public_url;
	$digits      = ! empty( $quote_row->customer_phone ) ? preg_replace( '/[^0-9]/', '', (string) $quote_row->customer_phone ) : '';
	if ( 11 === strlen( $digits ) && 0 === strpos( $digits, '07' ) ) {
		$digits = '44' . substr( $digits, 1 );
	}
	$wa_url = ! empty( $digits )
		? 'https://wa.me/' . $digits . '?text=' . rawurlencode( $wa_text )
		: 'https://api.whatsapp.com/send?text=' . rawurlencode( $wa_text );
}
?>

<style>
	.vpdl-doc-sheet {
		max-width: 920px;
		margin: 0 auto;
		background: var(--vpdl-card-bg);
		border: 1px solid var(--vpdl-border-color);
		border-top: 4px solid #D71920;
		border-radius: 14px;
		padding: 36px 40px;
		box-shadow: var(--vpdl-shadow-sm);
		color: var(--vpdl-text-main);
		box-sizing: border-box;
	}
	.vpdl-doc-actionbar {
		max-width: 920px;
		margin: 0 auto 16px auto;
		display: flex;
		align-items: center;
		justify-content: space-between;
		flex-wrap: wrap;
		gap: 10px;
	}
	.vpdl-doc-top-banner {
		display: flex;
		justify-content: space-between;
		align-items: flex-start;
		gap: 20px;
		padding-bottom: 22px;
		border-bottom: 2px solid #D71920;
		margin-bottom: 24px;
	}
	.vpdl-doc-brand-col {
		display: flex;
		align-items: flex-start;
		gap: 14px;
		flex: 1 1 56%;
		min-width: 0;
	}
	.vpdl-doc-logo {
		max-height: 58px;
		max-width: 135px;
		width: auto;
		object-fit: contain;
		display: block;
		flex-shrink: 0;
	}
	.vpdl-doc-biz-title {
		font-size: 15.5px;
		font-weight: 800;
		letter-spacing: 0.2px;
		color: var(--vpdl-text-main);
		margin: 0 0 4px 0;
		line-height: 1.3;
	}
	.vpdl-doc-biz-tag {
		font-size: 11px;
		color: var(--vpdl-text-muted);
		margin-bottom: 6px;
		line-height: 1.4;
	}
	.vpdl-doc-biz-meta {
		font-size: 10.5px;
		color: var(--vpdl-text-muted);
		line-height: 1.55;
	}
	.vpdl-doc-title-col {
		text-align: right;
		flex: 0 0 auto;
		min-width: 215px;
	}
	.vpdl-doc-type-label {
		font-size: 22px;
		font-weight: 900;
		letter-spacing: 0.8px;
		color: #D71920;
		text-transform: uppercase;
		margin: 0 0 8px 0;
		line-height: 1.1;
	}
	.vpdl-doc-ref-table {
		margin-left: auto;
		border-collapse: collapse;
		font-size: 11.5px;
	}
	.vpdl-doc-ref-table td {
		padding: 3px 0 3px 10px;
		white-space: nowrap;
	}
	.vpdl-doc-ref-table td:first-child {
		color: var(--vpdl-text-muted);
		font-weight: 600;
		text-align: right;
	}
	.vpdl-doc-ref-table td:last-child {
		font-weight: 700;
		font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
		text-align: right;
	}
	.vpdl-doc-info-grid {
		display: grid;
		grid-template-columns: 1fr 1fr;
		gap: 18px;
		margin-bottom: 24px;
	}
	.vpdl-doc-info-box {
		border: 1px solid var(--vpdl-border-color);
		border-top: 3px solid #5C4D8C;
		border-radius: 10px;
		padding: 15px 18px;
		background: rgba(92, 77, 140, 0.025);
	}
	.vpdl-doc-info-box:nth-child(2) {
		border-top-color: #5482B9;
		background: rgba(84, 130, 185, 0.025);
	}
	.vpdl-doc-box-heading {
		font-size: 10px;
		font-weight: 800;
		text-transform: uppercase;
		letter-spacing: 0.7px;
		color: #5C4D8C;
		margin-bottom: 8px;
		border-bottom: 1px solid var(--vpdl-border-color);
		padding-bottom: 5px;
	}
	.vpdl-doc-info-box:nth-child(2) .vpdl-doc-box-heading {
		color: #5482B9;
	}
	.vpdl-doc-client-name {
		font-size: 14.5px;
		font-weight: 800;
		margin-bottom: 5px;
		line-height: 1.35;
	}
	.vpdl-doc-box-line {
		font-size: 12px;
		color: var(--vpdl-text-muted);
		line-height: 1.6;
	}
	.vpdl-doc-line-table {
		width: 100%;
		border-collapse: collapse;
		margin-bottom: 24px;
		font-size: 12.5px;
	}
	.vpdl-doc-line-table thead th {
		background: #0B0B0D;
		color: #ffffff;
		font-size: 10.5px;
		font-weight: 700;
		text-transform: uppercase;
		letter-spacing: 0.5px;
		padding: 10px 12px;
	}
	.vpdl-doc-line-table thead th:first-child { border-top-left-radius: 6px; }
	.vpdl-doc-line-table thead th:last-child { border-top-right-radius: 6px; }
	.vpdl-doc-line-table tbody td {
		padding: 11px 12px;
		border-bottom: 1px solid var(--vpdl-border-color);
		vertical-align: top;
	}
	.vpdl-doc-line-table tbody tr:nth-child(even) {
		background: rgba(148, 163, 184, 0.04);
	}
	.vpdl-doc-summary-wrap {
		display: flex;
		justify-content: space-between;
		align-items: flex-start;
		gap: 20px;
		margin-bottom: 24px;
	}
	.vpdl-doc-terms-note {
		flex: 1 1 auto;
		font-size: 11px;
		color: var(--vpdl-text-muted);
		line-height: 1.6;
		padding: 13px 15px;
		border-radius: 8px;
		border: 1px dashed var(--vpdl-border-color);
	}
	.vpdl-doc-bank-box {
		margin-top: 10px;
		padding-top: 10px;
		border-top: 1px solid var(--vpdl-border-color);
		font-size: 11px;
		line-height: 1.55;
	}
	.vpdl-doc-totals-card {
		flex: 0 0 285px;
		border: 1px solid var(--vpdl-border-color);
		border-radius: 8px;
		overflow: hidden;
	}
	.vpdl-doc-tot-row {
		display: flex;
		justify-content: space-between;
		padding: 9px 14px;
		font-size: 12.5px;
		border-bottom: 1px solid var(--vpdl-border-color);
	}
	.vpdl-doc-tot-row span:last-child {
		font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
		font-weight: 700;
	}
	.vpdl-doc-tot-grand {
		display: flex;
		justify-content: space-between;
		align-items: center;
		padding: 12px 14px;
		background: #0B0B0D;
		border-top: 3px solid #D71920;
		color: #ffffff;
		font-size: 14px;
		font-weight: 800;
	}
	.vpdl-doc-tot-grand span:last-child {
		font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
		font-size: 15px;
	}
	.vpdl-doc-signoff {
		display: none;
	}

	@media print {
		@page {
			size: A4 portrait;
			margin: 14mm 14mm 14mm 14mm;
		}
		* {
			-webkit-print-color-adjust: exact !important;
			print-color-adjust: exact !important;
		}
		.vpdl-q-tab-nav,
		.vpdl-q-header-card,
		.vpdl-q-nav-bar,
		.vpdl-no-print {
			display: none !important;
		}
		.vpdl-doc-sheet {
			max-width: 100% !important;
			width: 100% !important;
			border: none !important;
			border-radius: 0 !important;
			box-shadow: none !important;
			padding: 4mm 6mm !important;
			margin: 0 !important;
			background: #ffffff !important;
			color: #0B0B0D !important;
			box-sizing: border-box !important;
		}
		.vpdl-doc-top-banner {
			gap: 16px !important;
			padding-bottom: 16px !important;
			margin-bottom: 18px !important;
		}
		.vpdl-doc-brand-col {
			flex: 1 1 55% !important;
		}
		.vpdl-doc-title-col {
			min-width: 195px !important;
			padding-right: 2px !important;
		}
		.vpdl-doc-type-label {
			font-size: 20px !important;
			color: #D71920 !important;
		}
		.vpdl-doc-biz-title, .vpdl-doc-client-name {
			color: #0B0B0D !important;
		}
		.vpdl-doc-biz-tag, .vpdl-doc-biz-meta, .vpdl-doc-box-line, .vpdl-doc-terms-note {
			color: #475569 !important;
		}
		.vpdl-doc-info-box {
			background: #f8fafc !important;
			border: 1px solid #cbd5e1 !important;
			border-top: 3px solid #5C4D8C !important;
			break-inside: avoid;
		}
		.vpdl-doc-info-box:nth-child(2) {
			border-top-color: #5482B9 !important;
		}
		.vpdl-doc-line-table thead th {
			background: #0B0B0D !important;
			color: #ffffff !important;
		}
		.vpdl-doc-line-table tbody td {
			border-bottom: 1px solid #e2e8f0 !important;
		}
		.vpdl-doc-summary-wrap {
			break-inside: avoid;
		}
		.vpdl-doc-totals-card {
			flex: 0 0 250px !important;
			border: 1px solid #cbd5e1 !important;
		}
		.vpdl-doc-tot-grand {
			background: #0B0B0D !important;
			border-top: 3px solid #D71920 !important;
			color: #ffffff !important;
		}
		.vpdl-doc-signoff {
			display: grid !important;
			grid-template-columns: 1fr 1fr;
			gap: 40px;
			margin-top: 34px;
			padding-top: 16px;
			break-inside: avoid;
			font-size: 11px;
			color: #334155;
			line-height: 1.55;
		}
		.vpdl-doc-sign-line {
			border-bottom: 1px solid #64748b;
			height: 30px;
			margin-bottom: 8px;
		}
	}
</style>

<!-- Screen Action Bar (Hidden in Print/PDF) -->
<div class="vpdl-doc-actionbar vpdl-no-print">
	<a href="<?php echo esc_url( $list_url ); ?>" class="vpdl-q-btn" style="text-decoration: none;">
		<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'arrow_left', '', 13 ) : ''; ?>
		<span><?php esc_html_e( 'Back to Quotations', 'vpdl-management' ); ?></span>
	</a>

	<div class="vpdl-q-view-toolbar">
		<?php if ( $can_create_quote && ! in_array( $st_lower, array( 'invoiced', 'converted' ), true ) ) : ?>
			<a href="<?php echo esc_url( $convert_url ); ?>" class="vpdl-q-btn vpdl-q-btn-invoice" style="background: #5482B9; color: #ffffff; border-color: #5482B9; text-decoration: none;">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'arrow_right', '', 13 ) : ''; ?>
				<span><?php esc_html_e( 'Convert to Invoice', 'vpdl-management' ); ?></span>
			</a>
		<?php endif; ?>

		<?php if ( $can_create_quote ) : ?>
			<a href="<?php echo esc_url( $edit_url ); ?>" class="vpdl-q-btn" style="text-decoration: none;">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'edit', '', 13 ) : ''; ?>
				<span><?php esc_html_e( 'Edit', 'vpdl-management' ); ?></span>
			</a>
		<?php endif; ?>

		<button type="button" class="vpdl-q-btn vpdl-q-btn-wa" data-action="send-whatsapp" data-wa-url="<?php echo esc_url( $wa_url ); ?>" style="cursor: pointer;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'whatsapp', '', 13 ) : ''; ?>
			<span><?php esc_html_e( 'WhatsApp', 'vpdl-management' ); ?></span>
		</button>

		<button type="button" class="vpdl-q-btn vpdl-q-btn-primary" data-action="print-window" style="background: #D71920; color: #ffffff; border-color: #D71920; cursor: pointer;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'printer', '', 13 ) : ''; ?>
			<span><?php esc_html_e( 'Print / Save PDF', 'vpdl-management' ); ?></span>
		</button>

		<?php if ( $is_admin ) : ?>
			<a href="<?php echo esc_url( $del_url ); ?>" class="vpdl-q-btn vpdl-q-btn-delete" style="color: #D71920; border-color: rgba(215, 25, 32, 0.28); text-decoration: none;">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'trash', '', 13 ) : ''; ?>
				<span><?php esc_html_e( 'Delete', 'vpdl-management' ); ?></span>
			</a>
		<?php endif; ?>
	</div>
</div>

<!-- Print-Ready A4 Quotation Sheet -->
<div class="vpdl-doc-sheet" id="vpdlQuotationDocumentSheet">
	<!-- Document Header -->
	<div class="vpdl-doc-top-banner">
		<div class="vpdl-doc-brand-col">
			<?php if ( ! empty( $logo_url ) ) : ?>
				<img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php echo esc_attr( $business_name ); ?>" class="vpdl-doc-logo">
			<?php endif; ?>
			<div>
				<h2 class="vpdl-doc-biz-title"><?php echo esc_html( $business_name ); ?></h2>
				<?php if ( ! empty( $company_tag ) ) : ?>
					<div class="vpdl-doc-biz-tag"><?php echo esc_html( $company_tag ); ?></div>
				<?php endif; ?>
				<div class="vpdl-doc-biz-meta">
					<?php if ( ! empty( $b_address ) ) : ?>
						<div><?php echo esc_html( $b_address ); ?></div>
					<?php endif; ?>
					<div>
						<?php if ( ! empty( $b_phone ) ) : ?>
							<span><?php esc_html_e( 'Tel/WhatsApp:', 'vpdl-management' ); ?> <?php echo esc_html( $b_phone ); ?></span>
						<?php endif; ?>
						<?php if ( ! empty( $b_email ) ) : ?>
							<?php echo ! empty( $b_phone ) ? ' &bull; ' : ''; ?>
							<span><?php echo esc_html( $b_email ); ?></span>
						<?php endif; ?>
					</div>
					<div>
						<?php if ( ! empty( $reg_no ) ) : ?>
							<span><?php esc_html_e( 'Company Registered in England and Wales No.', 'vpdl-management' ); ?> <strong><?php echo esc_html( $reg_no ); ?></strong></span>
						<?php endif; ?>
						<?php if ( ! empty( $vat_number ) ) : ?>
							<?php echo ! empty( $reg_no ) ? ' &bull; ' : ''; ?>
							<span><?php esc_html_e( 'VAT No:', 'vpdl-management' ); ?> <strong><?php echo esc_html( $vat_number ); ?></strong></span>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</div>

		<div class="vpdl-doc-title-col">
			<div class="vpdl-doc-type-label"><?php esc_html_e( 'Quotation', 'vpdl-management' ); ?></div>
			<table class="vpdl-doc-ref-table">
				<tr>
					<td><?php esc_html_e( 'Quote Ref:', 'vpdl-management' ); ?></td>
					<td><?php echo esc_html( (string) $quote_row->quote_number ); ?></td>
				</tr>
				<tr>
					<td><?php esc_html_e( 'Issue Date:', 'vpdl-management' ); ?></td>
					<td><?php echo esc_html( $issue_date ); ?></td>
				</tr>
				<tr>
					<td><?php esc_html_e( 'Valid Until:', 'vpdl-management' ); ?></td>
					<td><?php echo esc_html( $valid_until ); ?></td>
				</tr>
				<tr class="vpdl-no-print">
					<td><?php esc_html_e( 'Status:', 'vpdl-management' ); ?></td>
					<td>
						<span class="vpdl-q-badge <?php echo esc_attr( $status_class ); ?>">
							<?php echo esc_html( $st_val ); ?>
						</span>
					</td>
				</tr>
			</table>
		</div>
	</div>

	<!-- Client & Site Information Boxes -->
	<div class="vpdl-doc-info-grid">
		<div class="vpdl-doc-info-box">
			<div class="vpdl-doc-box-heading"><?php esc_html_e( 'Prepared For (Client)', 'vpdl-management' ); ?></div>
			<div class="vpdl-doc-client-name"><?php echo esc_html( $client_name ); ?></div>
			<div class="vpdl-doc-box-line">
				<?php if ( ! empty( $quote_row->customer_phone ) ) : ?>
					<div><strong><?php esc_html_e( 'Phone:', 'vpdl-management' ); ?></strong> <?php echo esc_html( (string) $quote_row->customer_phone ); ?></div>
				<?php endif; ?>
				<?php if ( ! empty( $quote_row->customer_email ) ) : ?>
					<div><strong><?php esc_html_e( 'Email:', 'vpdl-management' ); ?></strong> <?php echo esc_html( (string) $quote_row->customer_email ); ?></div>
				<?php endif; ?>
			</div>
		</div>

		<div class="vpdl-doc-info-box">
			<div class="vpdl-doc-box-heading"><?php esc_html_e( 'Project Site & Scope', 'vpdl-management' ); ?></div>
			<div class="vpdl-doc-client-name"><?php echo esc_html( ! empty( $quote_row->site_address ) ? (string) $quote_row->site_address : __( 'Client Nominated Site', 'vpdl-management' ) ); ?></div>
			<div class="vpdl-doc-box-line">
				<div>
					<strong><?php esc_html_e( 'Postcode:', 'vpdl-management' ); ?></strong>
					<?php echo esc_html( ! empty( $quote_row->postcode ) ? (string) $quote_row->postcode : '—' ); ?>
					<?php if ( ! empty( $quote_row->council_name ) ) : ?>
						&bull; <strong><?php esc_html_e( 'LPA:', 'vpdl-management' ); ?></strong> <?php echo esc_html( (string) $quote_row->council_name ); ?>
					<?php endif; ?>
				</div>
				<?php if ( (float) $quote_row->total_sqm > 0 ) : ?>
					<div>
						<strong><?php esc_html_e( 'Estimated Floor Area:', 'vpdl-management' ); ?></strong>
						<?php echo esc_html( number_format( (float) $quote_row->total_sqm, 2 ) ); ?> sq.m
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>

	<!-- Line Items Table -->
	<div class="vpdl-q-table-responsive">
		<table class="vpdl-doc-line-table">
			<thead>
				<tr>
					<th style="width: 38px; text-align: center;">#</th>
					<th style="text-align: left;"><?php esc_html_e( 'Service / Scope Description', 'vpdl-management' ); ?></th>
					<th style="width: 60px; text-align: center;"><?php esc_html_e( 'Qty', 'vpdl-management' ); ?></th>
					<th style="width: 110px; text-align: right;"><?php esc_html_e( 'Unit Fee', 'vpdl-management' ); ?></th>
					<th style="width: 118px; text-align: right;"><?php esc_html_e( 'Net Amount', 'vpdl-management' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php if ( ! empty( $items ) ) : ?>
					<?php
					$line_no = 1;
					foreach ( $items as $it ) :
						$desc = (string) ( $it['description'] ?? ( $it['desc'] ?? __( 'Consultancy Service Item', 'vpdl-management' ) ) );
						$cat  = (string) ( $it['category'] ?? '' );
						$qty  = (float) ( $it['quantity'] ?? ( $it['qty'] ?? 1 ) );
						$up   = (float) ( $it['unit_price'] ?? ( $it['price'] ?? 0 ) );
						$tot  = isset( $it['total'] ) ? (float) $it['total'] : ( $qty * $up );
						?>
						<tr style="break-inside: avoid;">
							<td style="text-align: center; color: var(--vpdl-text-muted); font-weight: 600;"><?php echo esc_html( (string) $line_no++ ); ?></td>
							<td>
								<div style="font-weight: 700;"><?php echo esc_html( $desc ); ?></div>
								<?php if ( ! empty( $cat ) ) : ?>
									<div style="font-size: 11px; color: var(--vpdl-text-muted); margin-top: 2px;"><?php echo esc_html( $cat ); ?></div>
								<?php endif; ?>
							</td>
							<td style="text-align: center; font-family: monospace;"><?php echo esc_html( (string) $qty ); ?></td>
							<td style="text-align: right; font-family: monospace;"><?php echo esc_html( $currency . number_format( $up, 2 ) ); ?></td>
							<td style="text-align: right; font-family: monospace; font-weight: 700;"><?php echo esc_html( $currency . number_format( $tot, 2 ) ); ?></td>
						</tr>
					<?php endforeach; ?>
				<?php else : ?>
					<tr>
						<td colspan="5" style="text-align: center; color: var(--vpdl-text-muted); padding: 20px;">
							<?php esc_html_e( 'Lump-sum architectural & engineering consultancy fee.', 'vpdl-management' ); ?>
						</td>
					</tr>
				<?php endif; ?>
			</tbody>
		</table>
	</div>

	<!-- Terms, Bank Remittance & Financial Summary -->
	<div class="vpdl-doc-summary-wrap">
		<div class="vpdl-doc-terms-note">
			<div style="font-weight: 800; text-transform: uppercase; font-size: 10.5px; letter-spacing: 0.5px; margin-bottom: 4px; color: #5C4D8C;">
				<?php esc_html_e( 'Terms & Conditions', 'vpdl-management' ); ?>
			</div>
			<div><?php echo nl2br( esc_html( $quote_terms ) ); ?></div>

			<div class="vpdl-doc-bank-box">
				<div style="font-weight: 800; color: #5482B9; text-transform: uppercase; margin-bottom: 3px;">
					<?php esc_html_e( 'Please Remit To (Bank & Payment Details)', 'vpdl-management' ); ?>
				</div>
				<div><strong><?php esc_html_e( 'Name of the Account:', 'vpdl-management' ); ?></strong> <?php echo esc_html( $bank_account ); ?></div>
				<div><strong><?php esc_html_e( 'Name of the Bank:', 'vpdl-management' ); ?></strong> <?php echo esc_html( $bank_name ); ?></div>
				<div><strong><?php esc_html_e( 'Account No:', 'vpdl-management' ); ?></strong> <?php echo esc_html( $bank_acc_no ); ?> &bull; <strong><?php esc_html_e( 'Sort Code:', 'vpdl-management' ); ?></strong> <?php echo esc_html( $bank_sort ); ?></div>
				<?php if ( ! empty( $payment_url ) ) : ?>
					<div><strong><?php esc_html_e( 'Payment Link:', 'vpdl-management' ); ?></strong> <a href="<?php echo esc_url( $payment_url ); ?>" target="_blank" rel="noopener noreferrer" style="color: #5482B9; font-weight: 700;"><?php esc_html_e( 'CLICK HERE', 'vpdl-management' ); ?></a></div>
				<?php endif; ?>
			</div>
		</div>

		<div class="vpdl-doc-totals-card">
			<div class="vpdl-doc-tot-row">
				<span><?php esc_html_e( 'Net Subtotal:', 'vpdl-management' ); ?></span>
				<span><?php echo esc_html( $currency . number_format( (float) $quote_row->subtotal, 2 ) ); ?></span>
			</div>
			<div class="vpdl-doc-tot-row">
				<span><?php esc_html_e( 'VAT (Budget Estimate):', 'vpdl-management' ); ?></span>
				<span><?php echo esc_html( $currency . number_format( (float) $quote_row->vat_amount, 2 ) ); ?></span>
			</div>
			<div class="vpdl-doc-tot-grand">
				<span><?php esc_html_e( 'Total Budget Estimate:', 'vpdl-management' ); ?></span>
				<span><?php echo esc_html( $currency . number_format( (float) $quote_row->grand_total, 2 ) ); ?></span>
			</div>
		</div>
	</div>

	<!-- Print-Only Client Acceptance & Sign-Off Block -->
	<div class="vpdl-doc-signoff">
		<div>
			<div class="vpdl-doc-sign-line"></div>
			<div style="font-weight: 700; margin-bottom: 2px;"><?php esc_html_e( 'Client Signature & Acceptance', 'vpdl-management' ); ?></div>
			<div style="font-size: 10.5px; color: #64748b;"><?php echo esc_html( $client_name ); ?></div>
		</div>
		<div>
			<div class="vpdl-doc-sign-line"></div>
			<div style="font-weight: 700; margin-bottom: 2px;"><?php esc_html_e( 'Date of Acceptance', 'vpdl-management' ); ?></div>
			<div style="font-size: 10.5px; color: #64748b;"><?php echo esc_html( $business_name ); ?></div>
		</div>
	</div>

	<!-- Screen Email Dispatch & Public Link (Hidden in Print/PDF) -->
	<div class="vpdl-no-print" style="border-top: 1px solid var(--vpdl-border-color); padding-top: 18px; margin-top: 10px;">
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-action="quote-email-form" class="vpdl-q-inline-mail" style="margin-bottom: 14px;">
			<?php wp_nonce_field( 'vpdl_send_quote_email_action', 'vpdl_quote_email_nonce' ); ?>
			<input type="hidden" name="action" value="vpdl_send_quote_email">
			<input type="hidden" name="quote_id" value="<?php echo absint( $quote_row->id ); ?>">
			<input type="hidden" name="is_test_send" value="0">
			<input
				type="email"
				name="recipient_email"
				value="<?php echo esc_attr( $client_email ); ?>"
				placeholder="<?php esc_attr_e( 'Recipient email...', 'vpdl-management' ); ?>"
				required
				class="vpdl-q-mail-input"
				style="min-width: 240px;"
			>
			<button type="submit" class="vpdl-q-btn vpdl-q-btn-mail" style="background: #0B0B0D; color: #ffffff; border-color: #0B0B0D; cursor: pointer;">
				<?php esc_html_e( 'Dispatch Quotation Email', 'vpdl-management' ); ?>
			</button>
		</form>

		<?php if ( ! empty( $public_url ) ) : ?>
			<div class="vpdl-q-share-box">
				<strong><?php esc_html_e( 'Client Share Link:', 'vpdl-management' ); ?></strong>
				<a href="<?php echo esc_url( $public_url ); ?>" target="_blank" rel="noopener noreferrer" style="font-family: monospace; color: #5482B9; word-break: break-all;">
					<?php echo esc_html( $public_url ); ?>
				</a>
			</div>
		<?php endif; ?>
	</div>
</div>