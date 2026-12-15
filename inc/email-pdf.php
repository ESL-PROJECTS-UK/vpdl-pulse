<?php
/**
 * VPDL Native SMTP & Branded HTML Email / PDF Dispatch Engine
 * File: inc/email-pdf.php
 *
 * @package VPDLManagement
 * @version 1.3.1
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Native WordPress PHPMailer SMTP Configuration (No third-party plugin required).
 *
 * @param PHPMailer\PHPMailer\PHPMailer $phpmailer PHPMailer instance.
 * @return void
 */
add_action( 'phpmailer_init', 'vpdl_configure_native_smtp' );
function vpdl_configure_native_smtp( $phpmailer ) {
	$host   = defined( 'VPDL_SMTP_HOST' ) ? (string) VPDL_SMTP_HOST : (string) get_option( 'vpdl_smtp_host', '' );
	$port   = defined( 'VPDL_SMTP_PORT' ) ? (int) VPDL_SMTP_PORT : (int) get_option( 'vpdl_smtp_port', 587 );
	$secure = defined( 'VPDL_SMTP_SECURE' ) ? (string) VPDL_SMTP_SECURE : (string) get_option( 'vpdl_smtp_secure', 'tls' );
	$user   = defined( 'VPDL_SMTP_USER' ) ? (string) VPDL_SMTP_USER : (string) get_option( 'vpdl_smtp_user', '' );
	$pass   = defined( 'VPDL_SMTP_PASS' ) ? (string) VPDL_SMTP_PASS : (string) get_option( 'vpdl_smtp_pass', '' );
	$from   = defined( 'VPDL_SMTP_FROM' ) ? (string) VPDL_SMTP_FROM : (string) get_option( 'vpdl_email', get_option( 'admin_email' ) );

	if ( '' === trim( $host ) ) {
		return;
	}

	$phpmailer->isSMTP();
	$phpmailer->Host       = sanitize_text_field( $host );
	$phpmailer->Port       = $port > 0 ? $port : 587;
	$phpmailer->SMTPSecure = in_array( strtolower( $secure ), array( 'tls', 'ssl' ), true ) ? strtolower( $secure ) : '';

	if ( '' !== trim( $user ) && '' !== trim( $pass ) ) {
		$phpmailer->SMTPAuth = true;
		$phpmailer->Username = $user;
		$phpmailer->Password = $pass;
	} else {
		$phpmailer->SMTPAuth = false;
	}

	if ( '' !== trim( $from ) && is_email( $from ) ) {
		$b_name = preg_replace( '/[\r\n]+/', ' ', (string) get_option( 'vpdl_business_name', 'VOLUME PLANNING AND DEVELOPMENTS LIMITED' ) );
		try {
			$phpmailer->setFrom( $from, wp_specialchars_decode( $b_name, ENT_QUOTES ), false );
		} catch ( Exception $e ) {
			$phpmailer->From = $from;
		}
	}
}

/**
 * Capture last wp_mail error message scoped to current user for diagnostics.
 *
 * @param WP_Error $wp_error Mail error object.
 * @return void
 */
add_action( 'wp_mail_failed', 'vpdl_log_last_mail_error' );
function vpdl_log_last_mail_error( $wp_error ) {
	if ( is_wp_error( $wp_error ) ) {
		$uid = get_current_user_id();
		set_transient( 'vpdl_last_mail_error_' . $uid, sanitize_text_field( $wp_error->get_error_message() ), 300 );
	}
}

/**
 * Custom POST handler: Send branded quotation email with VPDL logo & direct PDF download link.
 *
 * @return void
 */
add_action( 'admin_post_vpdl_send_quote_email', 'vpdl_handle_send_quote_email' );
function vpdl_handle_send_quote_email() {
	if ( ! current_user_can( 'vpdl_create_quotes' ) && ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Forbidden.', 'vpdl-management' ), 403 );
	}

	check_admin_referer( 'vpdl_send_quote_email_action', 'vpdl_quote_email_nonce' );

	global $wpdb;
	$t_quotes = $wpdb->prefix . 'vpdl_quotations';
	$t_cust   = $wpdb->prefix . 'vpdl_customers';

	$quote_id     = isset( $_POST['quote_id'] ) ? absint( $_POST['quote_id'] ) : 0;
	$custom_email = isset( $_POST['recipient_email'] ) ? sanitize_email( wp_unslash( $_POST['recipient_email'] ) ) : '';
	$is_test_send = ! empty( $_POST['is_test_send'] );
	$fallback_url = admin_url( 'admin.php?page=vpdl&view=quotes' );
	$referer      = wp_get_referer();
	$base_url     = $referer ? wp_validate_redirect( $referer, $fallback_url ) : $fallback_url;

	// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
	$quote = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$t_quotes} WHERE id = %d", $quote_id ) );
	if ( ! $quote ) {
		wp_safe_redirect( add_query_arg( array( 'msg' => 'err_missing_data' ), $base_url ) );
		exit;
	}

	// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
	$customer = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$t_cust} WHERE id = %d", (int) $quote->customer_id ) );

	$to_email = '' !== $custom_email ? $custom_email : ( $customer ? sanitize_email( $customer->email ) : '' );
	if ( '' === $to_email || ! is_email( $to_email ) ) {
		wp_safe_redirect( add_query_arg( array( 'msg' => 'err_no_email' ), $base_url ) );
		exit;
	}

	$currency       = (string) get_option( 'vpdl_currency', '£' );
	$b_name         = preg_replace( '/[\r\n]+/', ' ', (string) get_option( 'vpdl_business_name', 'VOLUME PLANNING AND DEVELOPMENTS LIMITED' ) );
	$company_tag    = (string) get_option( 'vpdl_company_tag', 'Civil, Structural & Architectural Engineering Consultancy' );
	$reg_no         = (string) get_option( 'vpdl_reg_no', '' );
	$vat_number     = (string) get_option( 'vpdl_vat_number', '' );
	$b_address      = (string) get_option( 'vpdl_address', '' );
	$b_phone        = (string) get_option( 'vpdl_phone', '' );
	$from_email     = sanitize_email( (string) get_option( 'vpdl_email', get_option( 'admin_email' ) ) );
	$quote_validity = absint( get_option( 'vpdl_quote_validity', 30 ) );
	$quote_terms    = (string) get_option( 'vpdl_quote_terms', 'This quotation is valid for 30 days from the date of issue. All architectural and structural engineering works are carried out in accordance with UK Building Regulations.' );
	$logo_url       = vpdl_get_company_logo_url();

	$issue_date  = ! empty( $quote->created_at ) ? substr( (string) $quote->created_at, 0, 10 ) : current_time( 'Y-m-d' );
	$valid_until = gmdate( 'Y-m-d', strtotime( '+' . max( 1, $quote_validity ) . ' days', strtotime( $issue_date ) ) );

	// Points directly to the Plugin Subdomain public viewer endpoint.
	$share_url = add_query_arg(
		array(
			'vpdl_view' => 'quote',
			'token'     => $quote->access_token,
		),
		home_url( '/' )
	);

	$pdf_download_url = add_query_arg(
		array(
			'vpdl_view'    => 'quote',
			'token'        => $quote->access_token,
			'autodownload' => '1',
		),
		home_url( '/' )
	);

	$subject_prefix = $is_test_send ? '[TEST ESTIMATE] ' : '';
	$subject        = $subject_prefix . $b_name . ' — Quotation ' . $quote->quote_number;

	$items_html = '';
	$decoded    = json_decode( (string) $quote->items_json, true );
	if ( is_array( $decoded ) && ! empty( $decoded ) ) {
		$idx = 1;
		foreach ( $decoded as $row ) {
			$desc        = esc_html( $row['description'] ?? ( $row['desc'] ?? 'Consultancy Service Item' ) );
			$qty         = esc_html( (string) ( $row['quantity'] ?? ( $row['qty'] ?? 1 ) ) );
			$unit_price  = number_format( (float) ( $row['unit_price'] ?? ( $row['price'] ?? 0 ) ), 2 );
			$tot         = number_format( (float) ( $row['total'] ?? ( $row['unit_price'] ?? 0 ) ), 2 );
			$bg_row      = ( 0 === $idx % 2 ) ? 'background:#f8fafc;' : 'background:#ffffff;';
			$items_html .= '<tr style="' . $bg_row . '">'
				. '<td style="padding:10px 12px;border-bottom:1px solid #e2e8f0;color:#64748b;text-align:center;">' . $idx++ . '</td>'
				. '<td style="padding:10px 12px;border-bottom:1px solid #e2e8f0;font-weight:600;color:#0B0B0D;">' . $desc . '</td>'
				. '<td style="padding:10px 12px;border-bottom:1px solid #e2e8f0;text-align:center;font-family:monospace;">' . $qty . '</td>'
				. '<td style="padding:10px 12px;border-bottom:1px solid #e2e8f0;text-align:right;font-family:monospace;">' . esc_html( $currency . $unit_price ) . '</td>'
				. '<td style="padding:10px 12px;border-bottom:1px solid #e2e8f0;text-align:right;font-family:monospace;font-weight:700;color:#0B0B0D;">' . esc_html( $currency . $tot ) . '</td>'
				. '</tr>';
		}
	} else {
		$items_html = '<tr><td colspan="4" style="padding:10px 12px;border-bottom:1px solid #e2e8f0;">Lump-sum architectural &amp; engineering consultancy fee</td><td style="padding:10px 12px;border-bottom:1px solid #e2e8f0;text-align:right;font-family:monospace;font-weight:700;">' . esc_html( $currency . number_format( (float) $quote->subtotal, 2 ) ) . '</td></tr>';
	}

	$client_name    = ( $customer && ! empty( $customer->name ) ) ? $customer->name : 'Client';
	$client_phone   = ( $customer && ! empty( $customer->phone ) ) ? $customer->phone : '';
	$client_address = ( $customer && ! empty( $customer->site_address ) ) ? $customer->site_address : 'Client Nominated Site';
	$client_post    = ( $customer && ! empty( $customer->postcode ) ) ? $customer->postcode : '—';

	$meta_parts = array();
	if ( '' !== trim( $reg_no ) ) {
		$meta_parts[] = 'Company Reg: <strong>' . esc_html( $reg_no ) . '</strong>';
	}
	if ( '' !== trim( $vat_number ) ) {
		$meta_parts[] = 'VAT No: <strong>' . esc_html( $vat_number ) . '</strong>';
	}

	// Branded HTML Email matched to VPDL Logo (#D71920 Red, #5C4D8C Purple, #5482B9 Blue, #0B0B0D Black).
	$body = '<!DOCTYPE html><html><head><meta charset="UTF-8"></head><body style="margin:0;padding:24px 12px;background:#f1f5f9;font-family:-apple-system,BlinkMacSystemFont,Segoe UI,Roboto,Helvetica,Arial,sans-serif;color:#0B0B0D;line-height:1.5;">'
		. '<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:720px;margin:0 auto;background:#ffffff;border:1px solid #cbd5e1;border-radius:12px;overflow:hidden;">'
		// Top Brand Header
		. '<tr><td style="padding:28px 32px;border-bottom:3px solid #D71920;">'
		. '<table role="presentation" width="100%" cellspacing="0" cellpadding="0"><tr>'
		. '<td valign="top" style="width:62%;padding-right:16px;">'
		. '<img src="' . esc_url( $logo_url ) . '" alt="' . esc_attr( $b_name ) . '" style="max-height:58px;max-width:170px;width:auto;display:block;margin-bottom:10px;">'
		. '<div style="font-size:15px;font-weight:800;color:#0B0B0D;margin-bottom:3px;">' . esc_html( $b_name ) . '</div>'
		. '<div style="font-size:11px;color:#64748b;margin-bottom:4px;">' . esc_html( $company_tag ) . '</div>'
		. ( '' !== trim( $b_address ) ? '<div style="font-size:11px;color:#64748b;">' . esc_html( $b_address ) . '</div>' : '' )
		. '<div style="font-size:11px;color:#64748b;margin-top:3px;">'
		. ( '' !== trim( $b_phone ) ? 'Tel: ' . esc_html( $b_phone ) . ' &bull; ' : '' )
		. esc_html( $from_email )
		. '</div>'
		. ( ! empty( $meta_parts ) ? '<div style="font-size:11px;color:#475569;margin-top:4px;">' . implode( ' &bull; ', $meta_parts ) . '</div>' : '' )
		. '</td>'
		. '<td valign="top" align="right" style="width:38%;">'
		. '<div style="font-size:22px;font-weight:900;color:#D71920;letter-spacing:0.8px;text-transform:uppercase;margin-bottom:10px;">QUOTATION</div>'
		. '<table role="presentation" cellspacing="0" cellpadding="0" style="font-size:12px;margin-left:auto;">'
		. '<tr><td style="padding:2px 8px 2px 0;color:#64748b;font-weight:600;text-align:right;">Quote Ref:</td><td style="padding:2px 0;font-weight:700;font-family:monospace;text-align:right;color:#0B0B0D;">' . esc_html( $quote->quote_number ) . '</td></tr>'
		. '<tr><td style="padding:2px 8px 2px 0;color:#64748b;font-weight:600;text-align:right;">Issue Date:</td><td style="padding:2px 0;font-weight:700;font-family:monospace;text-align:right;color:#0B0B0D;">' . esc_html( $issue_date ) . '</td></tr>'
		. '<tr><td style="padding:2px 8px 2px 0;color:#64748b;font-weight:600;text-align:right;">Valid Until:</td><td style="padding:2px 0;font-weight:700;font-family:monospace;text-align:right;color:#0B0B0D;">' . esc_html( $valid_until ) . '</td></tr>'
		. '</table>'
		. '</td>'
		. '</tr></table>'
		. '</td></tr>'

		// Client & Site Info Boxes
		. '<tr><td style="padding:24px 32px 10px 32px;">'
		. '<p style="margin:0 0 16px 0;font-size:13.5px;color:#334155;">Dear <strong>' . esc_html( $client_name ) . '</strong>, please find our formal quotation and fee schedule detailed below:</p>'
		. '<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="margin-bottom:20px;"><tr>'
		. '<td valign="top" style="width:48%;background:#f8fafc;border:1px solid #cbd5e1;border-top:3px solid #5C4D8C;border-radius:8px;padding:14px;">'
		. '<div style="font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:0.6px;color:#5C4D8C;border-bottom:1px solid #e2e8f0;padding-bottom:4px;margin-bottom:6px;">Prepared For (Client)</div>'
		. '<div style="font-size:14px;font-weight:800;color:#0B0B0D;margin-bottom:4px;">' . esc_html( $client_name ) . '</div>'
		. ( '' !== trim( $client_phone ) ? '<div style="font-size:12px;color:#475569;"><strong>Phone:</strong> ' . esc_html( $client_phone ) . '</div>' : '' )
		. '<div style="font-size:12px;color:#475569;"><strong>Email:</strong> ' . esc_html( $to_email ) . '</div>'
		. '</td>'
		. '<td style="width:4%;"></td>'
		. '<td valign="top" style="width:48%;background:#f8fafc;border:1px solid #cbd5e1;border-top:3px solid #5482B9;border-radius:8px;padding:14px;">'
		. '<div style="font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:0.6px;color:#5482B9;border-bottom:1px solid #e2e8f0;padding-bottom:4px;margin-bottom:6px;">Project Site &amp; Scope</div>'
		. '<div style="font-size:13.5px;font-weight:800;color:#0B0B0D;margin-bottom:4px;">' . esc_html( $client_address ) . '</div>'
		. '<div style="font-size:12px;color:#475569;"><strong>Postcode:</strong> ' . esc_html( $client_post ) . '</div>'
		. ( (float) $quote->total_sqm > 0 ? '<div style="font-size:12px;color:#475569;"><strong>Floor Area:</strong> ' . esc_html( number_format( (float) $quote->total_sqm, 2 ) ) . ' sq.m</div>' : '' )
		. '</td>'
		. '</tr></table>'

		// Line Items Table
		. '<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border-collapse:collapse;font-size:12.5px;margin-bottom:20px;">'
		. '<thead><tr style="background:#0B0B0D;color:#ffffff;">'
		. '<th style="padding:10px 12px;text-align:center;font-size:10.5px;text-transform:uppercase;width:36px;">#</th>'
		. '<th style="padding:10px 12px;text-align:left;font-size:10.5px;text-transform:uppercase;">Service / Scope Description</th>'
		. '<th style="padding:10px 12px;text-align:center;font-size:10.5px;text-transform:uppercase;width:55px;">Qty</th>'
		. '<th style="padding:10px 12px;text-align:right;font-size:10.5px;text-transform:uppercase;width:105px;">Unit Fee</th>'
		. '<th style="padding:10px 12px;text-align:right;font-size:10.5px;text-transform:uppercase;width:115px;">Net Amount</th>'
		. '</tr></thead>'
		. '<tbody>' . $items_html . '</tbody>'
		. '</table>'

		// Terms & Financial Summary
		. '<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="margin-bottom:22px;"><tr>'
		. '<td valign="top" style="width:55%;padding-right:16px;">'
		. '<div style="font-size:11px;color:#475569;line-height:1.55;padding:12px 14px;border:1px dashed #cbd5e1;border-radius:8px;background:#f8fafc;">'
		. '<div style="font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:0.5px;color:#0B0B0D;margin-bottom:4px;">Terms &amp; Conditions</div>'
		. nl2br( esc_html( $quote_terms ) )
		. '</div>'
		. '</td>'
		. '<td valign="top" style="width:45%;">'
		. '<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border:1px solid #cbd5e1;border-radius:8px;overflow:hidden;font-size:12.5px;">'
		. '<tr><td style="padding:9px 14px;border-bottom:1px solid #e2e8f0;color:#475569;">Net Subtotal:</td><td style="padding:9px 14px;border-bottom:1px solid #e2e8f0;text-align:right;font-family:monospace;font-weight:700;">' . esc_html( $currency . number_format( (float) $quote->subtotal, 2 ) ) . '</td></tr>'
		. '<tr><td style="padding:9px 14px;border-bottom:1px solid #e2e8f0;color:#475569;">VAT:</td><td style="padding:9px 14px;border-bottom:1px solid #e2e8f0;text-align:right;font-family:monospace;font-weight:700;">' . esc_html( $currency . number_format( (float) $quote->vat_amount, 2 ) ) . '</td></tr>'
		. '<tr style="background:#D71920;color:#ffffff;"><td style="padding:11px 14px;font-weight:800;font-size:13.5px;">Total Estimate:</td><td style="padding:11px 14px;text-align:right;font-family:monospace;font-weight:800;font-size:14.5px;">' . esc_html( $currency . number_format( (float) $quote->grand_total, 2 ) ) . '</td></tr>'
		. '</table>'
		. '</td>'
		. '</tr></table>'

		// PDF Download & View CTA Buttons
		. '<div style="text-align:center;padding:18px;background:#fef2f2;border:1px solid #fecaca;border-radius:10px;margin-bottom:16px;">'
		. '<a href="' . esc_url( $pdf_download_url ) . '" style="display:inline-block;background:#D71920;color:#ffffff;text-decoration:none;padding:12px 22px;border-radius:8px;font-weight:800;font-size:13.5px;margin:4px 6px;">&#128196; Download PDF / Print Quotation</a>'
		. '<a href="' . esc_url( $share_url ) . '" style="display:inline-block;background:#0B0B0D;color:#ffffff;text-decoration:none;padding:12px 20px;border-radius:8px;font-weight:700;font-size:13px;margin:4px 6px;">View Online Dossier</a>'
		. '<div style="font-size:11px;color:#64748b;margin-top:10px;word-break:break-all;">Direct Link: ' . esc_html( $share_url ) . '</div>'
		. '</div>'
		. '</td></tr>'

		// Footer
		. '<tr><td style="background:#f8fafc;padding:14px 32px;border-top:1px solid #e2e8f0;text-align:center;font-size:11px;color:#64748b;">'
		. esc_html( $b_name ) . ' &bull; Automated Client Quotation Portal'
		. '</td></tr>'
		. '</table></body></html>';

	$headers = array( 'Content-Type: text/html; charset=UTF-8' );
	if ( '' !== $from_email && is_email( $from_email ) ) {
		$clean_sender = wp_specialchars_decode( $b_name, ENT_QUOTES );
		$headers[]    = 'From: ' . $clean_sender . ' <' . $from_email . '>';
		$headers[]    = 'Reply-To: ' . $clean_sender . ' <' . $from_email . '>';
	}

	$uid = get_current_user_id();
	delete_transient( 'vpdl_last_mail_error_' . $uid );
	$sent = wp_mail( $to_email, $subject, $body, $headers );

	if ( $sent ) {
		if ( ! $is_test_send && 'Draft' === $quote->status ) {
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
			$wpdb->update( $t_quotes, array( 'status' => 'Sent' ), array( 'id' => $quote_id ), array( '%s' ), array( '%d' ) );
		}
		wp_safe_redirect( add_query_arg( array( 'msg' => 'quote_email_sent' ), $base_url ) );
		exit;
	}

	$last_err = get_transient( 'vpdl_last_mail_error_' . $uid );
	if ( $last_err ) {
		set_transient( 'vpdl_mail_fail_detail_' . $uid, sanitize_text_field( (string) $last_err ), 120 );
	}

	wp_safe_redirect( add_query_arg( array( 'msg' => 'err_email_failed' ), $base_url ) );
	exit;
}