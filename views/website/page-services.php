<?php
/**
 * Website Sub-Page 2: Services Directory, Tariffs & FAQs (100% Dynamic)
 * File: views/website/page-services.php
 *
 * @package VPDLManagement
 * @version 2.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! current_user_can( 'manage_options' ) ) {
	wp_die( esc_html__( 'Access Denied.', 'vpdl-management' ), 403 );
}

$base_url = isset( $base_url ) ? (string) $base_url : admin_url( 'admin.php?page=vpdl&view=website' );
$sub_tab  = isset( $_GET['sub'] ) ? sanitize_key( wp_unslash( $_GET['sub'] ) ) : 'all';
if ( ! in_array( $sub_tab, array( 'all', 'add', 'view', 'settings' ), true ) ) {
	$sub_tab = 'all';
}

// Inline SVG Icon Helper (standalone).
$srv_svg = static function ( $name, $size = 14 ) {
	$s = (int) $size;
	switch ( $name ) {
		case 'list':
			return '<svg viewBox="0 0 24 24" width="' . $s . '" height="' . $s . '" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="8" y1="6" x2="21" y2="6"></line><line x1="8" y1="12" x2="21" y2="12"></line><line x1="8" y1="18" x2="21" y2="18"></line><line x1="3" y1="6" x2="3.01" y2="6"></line><line x1="3" y1="12" x2="3.01" y2="12"></line><line x1="3" y1="18" x2="3.01" y2="18"></line></svg>';
		case 'plus':
			return '<svg viewBox="0 0 24 24" width="' . $s . '" height="' . $s . '" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>';
		case 'eye':
			return '<svg viewBox="0 0 24 24" width="' . $s . '" height="' . $s . '" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>';
		case 'edit':
			return '<svg viewBox="0 0 24 24" width="' . $s . '" height="' . $s . '" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>';
		case 'trash':
			return '<svg viewBox="0 0 24 24" width="' . $s . '" height="' . $s . '" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>';
		case 'settings':
			return '<svg viewBox="0 0 24 24" width="' . $s . '" height="' . $s . '" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>';
		case 'back':
			return '<svg viewBox="0 0 24 24" width="' . $s . '" height="' . $s . '" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>';
		case 'save':
			return '<svg viewBox="0 0 24 24" width="' . $s . '" height="' . $s . '" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>';
		default:
			return '';
	}
};

$services = get_option( 'vpdl_web_services_list', array() );
if ( ! is_array( $services ) ) {
	$services = array();
}

// Normalize keys to lowercase so View / Edit / Delete always match.
$normalized_services = array();
$needs_sync          = false;
foreach ( $services as $rk => $ri ) {
	if ( ! is_array( $ri ) ) {
		continue;
	}
	$ck = strtolower( sanitize_key( (string) $rk ) );
	if ( '' === $ck ) {
		continue;
	}
	if ( $ck !== (string) $rk || ( $ri['id'] ?? '' ) !== $ck ) {
		$needs_sync = true;
	}
	$ri['id']                   = $ck;
	$normalized_services[ $ck ] = $ri;
}
if ( $needs_sync ) {
	update_option( 'vpdl_web_services_list', $normalized_services );
}
$services = $normalized_services;

$notice_msg  = '';
$notice_type = 'success';

// Handle Service Delete.
if ( isset( $_GET['action'], $_GET['service_id'], $_GET['_wpnonce'] ) && 'delete' === sanitize_key( wp_unslash( $_GET['action'] ) ) ) {
	if ( wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'vpdl_delete_service_nonce' ) ) {
		$del_id = strtolower( sanitize_key( wp_unslash( $_GET['service_id'] ) ) );
		if ( isset( $services[ $del_id ] ) ) {
			unset( $services[ $del_id ] );
			update_option( 'vpdl_web_services_list', $services );
			$notice_msg = __( 'Service discipline deleted successfully.', 'vpdl-management' );
			$sub_tab    = 'all';
		}
	}
}

// Handle Service Add / Edit Save.
if ( isset( $_POST['vpdl_service_save'] ) && isset( $_POST['vpdl_service_nonce'] ) ) {
	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['vpdl_service_nonce'] ) ), 'vpdl_service_save_action' ) ) {
		wp_die( esc_html__( 'Security verification failed.', 'vpdl-management' ), 403 );
	}

	$raw_id     = isset( $_POST['service_id'] ) ? strtolower( sanitize_key( wp_unslash( $_POST['service_id'] ) ) ) : '';
	$service_id = ( '' !== $raw_id && isset( $services[ $raw_id ] ) )
		? $raw_id
		: 'srv_' . strtolower( wp_generate_password( 6, false, false ) );

	$title = isset( $_POST['title'] ) ? sanitize_text_field( wp_unslash( $_POST['title'] ) ) : '';
	if ( '' === $title ) {
		$notice_msg  = __( 'Service Title is required.', 'vpdl-management' );
		$notice_type = 'error';
		$sub_tab     = 'add';
	} else {
		$slug_in = isset( $_POST['slug'] ) ? sanitize_key( wp_unslash( $_POST['slug'] ) ) : '';
		$slug    = '' !== $slug_in ? $slug_in : sanitize_key( sanitize_title( $title ) );

		// Parse line-separated deliverables.
		$raw_deliv = isset( $_POST['deliverables_text'] ) ? (string) wp_unslash( $_POST['deliverables_text'] ) : '';
		$deliv_arr = array_values( array_filter( array_map( 'trim', explode( "\n", $raw_deliv ) ) ) );

		// Parse line-separated workflow steps (Title | Description).
		$raw_steps = isset( $_POST['steps_text'] ) ? (string) wp_unslash( $_POST['steps_text'] ) : '';
		$steps_arr = array();
		foreach ( array_filter( array_map( 'trim', explode( "\n", $raw_steps ) ) ) as $line ) {
			$parts = array_map( 'trim', explode( '|', $line, 2 ) );
			$steps_arr[] = array(
				'title' => sanitize_text_field( $parts[0] ?? '' ),
				'desc'  => sanitize_text_field( $parts[1] ?? '' ),
			);
		}

		// Parse line-separated matrix rows (Col 1 | Col 2 | Col 3).
		$raw_matrix = isset( $_POST['matrix_text'] ) ? (string) wp_unslash( $_POST['matrix_text'] ) : '';
		$matrix_arr = array();
		foreach ( array_filter( array_map( 'trim', explode( "\n", $raw_matrix ) ) ) as $line ) {
			$parts = array_map( 'trim', explode( '|', $line, 3 ) );
			$matrix_arr[] = array(
				'col1' => sanitize_text_field( $parts[0] ?? '' ),
				'col2' => sanitize_text_field( $parts[1] ?? '' ),
				'col3' => sanitize_text_field( $parts[2] ?? '' ),
			);
		}

		$services[ $service_id ] = array(
			'id'            => $service_id,
			'slug'          => $slug,
			'number'        => isset( $_POST['number'] ) ? sanitize_text_field( wp_unslash( $_POST['number'] ) ) : '01',
			'nav_title'     => isset( $_POST['nav_title'] ) ? sanitize_text_field( wp_unslash( $_POST['nav_title'] ) ) : $title,
			'nav_subtitle'  => isset( $_POST['nav_subtitle'] ) ? sanitize_text_field( wp_unslash( $_POST['nav_subtitle'] ) ) : '',
			'kicker'        => isset( $_POST['kicker'] ) ? sanitize_text_field( wp_unslash( $_POST['kicker'] ) ) : '',
			'title'         => $title,
			'lead_text'     => isset( $_POST['lead_text'] ) ? sanitize_textarea_field( wp_unslash( $_POST['lead_text'] ) ) : '',
			'deliverables'  => array_map( 'sanitize_text_field', $deliv_arr ),
			'steps'         => $steps_arr,
			'matrix_title'  => isset( $_POST['matrix_title'] ) ? sanitize_text_field( wp_unslash( $_POST['matrix_title'] ) ) : '',
			'matrix_rows'   => $matrix_arr,
			'metric_1_lbl'  => isset( $_POST['metric_1_lbl'] ) ? sanitize_text_field( wp_unslash( $_POST['metric_1_lbl'] ) ) : '',
			'metric_1_val'  => isset( $_POST['metric_1_val'] ) ? sanitize_text_field( wp_unslash( $_POST['metric_1_val'] ) ) : '',
			'metric_2_lbl'  => isset( $_POST['metric_2_lbl'] ) ? sanitize_text_field( wp_unslash( $_POST['metric_2_lbl'] ) ) : '',
			'metric_2_val'  => isset( $_POST['metric_2_val'] ) ? sanitize_text_field( wp_unslash( $_POST['metric_2_val'] ) ) : '',
			'metric_3_lbl'  => isset( $_POST['metric_3_lbl'] ) ? sanitize_text_field( wp_unslash( $_POST['metric_3_lbl'] ) ) : '',
			'metric_3_val'  => isset( $_POST['metric_3_val'] ) ? sanitize_text_field( wp_unslash( $_POST['metric_3_val'] ) ) : '',
			'image_url'     => isset( $_POST['image_url'] ) ? esc_url_raw( wp_unslash( $_POST['image_url'] ) ) : '',
			'cta_primary'   => isset( $_POST['cta_primary'] ) ? sanitize_text_field( wp_unslash( $_POST['cta_primary'] ) ) : '',
			'cta_url'       => isset( $_POST['cta_url'] ) ? esc_url_raw( wp_unslash( $_POST['cta_url'] ) ) : '',
			'callout_title' => isset( $_POST['callout_title'] ) ? sanitize_text_field( wp_unslash( $_POST['callout_title'] ) ) : '',
			'callout_text'  => isset( $_POST['callout_text'] ) ? sanitize_textarea_field( wp_unslash( $_POST['callout_text'] ) ) : '',
			'dark_title'    => isset( $_POST['dark_title'] ) ? sanitize_text_field( wp_unslash( $_POST['dark_title'] ) ) : '',
			'dark_text'     => isset( $_POST['dark_text'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dark_text'] ) ) : '',
		);

		update_option( 'vpdl_web_services_list', $services );
		$notice_msg = ( '' !== $raw_id )
			? __( 'Service discipline updated successfully.', 'vpdl-management' )
			: __( 'New service discipline added successfully.', 'vpdl-management' );
		$sub_tab    = 'all';
	}
}

// Handle Page Settings, Tariffs & FAQs Save.
if ( isset( $_POST['vpdl_srv_settings_save'] ) && isset( $_POST['vpdl_srv_settings_nonce'] ) ) {
	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['vpdl_srv_settings_nonce'] ) ), 'vpdl_srv_settings_action' ) ) {
		wp_die( esc_html__( 'Security verification failed.', 'vpdl-management' ), 403 );
	}

	if ( isset( $_POST['vpdl_srv'] ) && is_array( $_POST['vpdl_srv'] ) ) {
		foreach ( wp_unslash( $_POST['vpdl_srv'] ) as $k => $v ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			if ( is_array( $v ) ) {
				continue;
			}
			$opt_key = 'vpdl_web_srv_' . sanitize_key( $k );
			if ( 'hero_title' === $k ) {
				update_option( $opt_key, wp_kses( (string) $v, array( 'span' => array( 'class' => array() ) ) ) );
			} elseif ( false !== strpos( $k, 'url' ) ) {
				update_option( $opt_key, esc_url_raw( (string) $v ) );
			} elseif ( false !== strpos( $k, 'lead' ) || false !== strpos( $k, 'desc' ) || false !== strpos( $k, 'note' ) ) {
				update_option( $opt_key, sanitize_textarea_field( (string) $v ) );
			} else {
				update_option( $opt_key, sanitize_text_field( (string) $v ) );
			}
		}
	}

	// Tariffs Repeater.
	$tariffs_out = array();
	if ( isset( $_POST['vpdl_srv_tariffs'] ) && is_array( $_POST['vpdl_srv_tariffs'] ) ) {
		foreach ( wp_unslash( $_POST['vpdl_srv_tariffs'] ) as $row ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			if ( ! is_array( $row ) ) {
				continue;
			}
			$name = sanitize_text_field( (string) ( $row['name'] ?? '' ) );
			if ( '' !== $name ) {
				$tariffs_out[] = array(
					'name'        => $name,
					'deliverable' => sanitize_text_field( (string) ( $row['deliverable'] ?? '' ) ),
					'turnaround'  => sanitize_text_field( (string) ( $row['turnaround'] ?? '' ) ),
					'fee'         => sanitize_text_field( (string) ( $row['fee'] ?? '' ) ),
				);
			}
		}
	}
	update_option( 'vpdl_web_srv_tariffs', $tariffs_out );

	// FAQs Repeater.
	$faqs_out = array();
	if ( isset( $_POST['vpdl_srv_faqs'] ) && is_array( $_POST['vpdl_srv_faqs'] ) ) {
		foreach ( wp_unslash( $_POST['vpdl_srv_faqs'] ) as $row ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			if ( ! is_array( $row ) ) {
				continue;
			}
			$q = sanitize_text_field( (string) ( $row['q'] ?? '' ) );
			$a = sanitize_textarea_field( (string) ( $row['a'] ?? '' ) );
			if ( '' !== $q && '' !== $a ) {
				$faqs_out[] = array( 'q' => $q, 'a' => $a );
			}
		}
	}
	update_option( 'vpdl_web_srv_faqs', $faqs_out );

	$notice_msg = __( 'Services page settings, tariffs, and FAQs saved successfully.', 'vpdl-management' );
	$sub_tab    = 'settings';
}

// Edit / View lookup.
$edit_id  = isset( $_GET['edit'] ) ? strtolower( sanitize_key( wp_unslash( $_GET['edit'] ) ) ) : '';
$edit_srv = ( '' !== $edit_id && isset( $services[ $edit_id ] ) ) ? $services[ $edit_id ] : array();
if ( ! empty( $edit_srv ) ) {
	$sub_tab = 'add';
}

$view_id  = isset( $_GET['service_id'] ) ? strtolower( sanitize_key( wp_unslash( $_GET['service_id'] ) ) ) : '';
$view_srv = ( 'view' === $sub_tab && '' !== $view_id && isset( $services[ $view_id ] ) ) ? $services[ $view_id ] : array();
if ( 'view' === $sub_tab && empty( $view_srv ) ) {
	$sub_tab = 'all';
}

$get_s = static function ( $key, $default = '' ) {
	$v = get_option( 'vpdl_web_srv_' . $key, $default );
	return ( '' === $v || false === $v ) ? $default : (string) $v;
};

$tariffs_list = get_option( 'vpdl_web_srv_tariffs', array() );
if ( ! is_array( $tariffs_list ) || empty( $tariffs_list ) ) {
	$tariffs_list = array(
		array( 'name' => 'Structural Calculations', 'deliverable' => 'Individual beam/bearing or single wall removal', 'turnaround' => '3–5 Business Days', 'fee' => 'From £295 + VAT' ),
		array( 'name' => 'Full House Extension Engineering', 'deliverable' => 'Foundations, goalposts, steels, padstones, roof trimmers', 'turnaround' => '5–10 Business Days', 'fee' => 'From £650 + VAT' ),
		array( 'name' => 'Combined Extension Package', 'deliverable' => 'Planning + Architectural BIM + Full Structural Engineering', 'turnaround' => '4–6 Weeks Complete', 'fee' => 'From £1,750 + VAT (Save 25%)' ),
	);
}

$faqs_list = get_option( 'vpdl_web_srv_faqs', array() );
if ( ! is_array( $faqs_list ) || empty( $faqs_list ) ) {
	$faqs_list = array(
		array( 'q' => 'Why should I bundle planning, architecture, and structural engineering under one practice?', 'a' => 'At VPDL, our architects design alongside our chartered structural engineers under one roof, reducing redesign delays and saving up to 25% on combined consultant fees.' ),
	);
}

$all_url      = add_query_arg( array( 'tab' => 'services', 'sub' => 'all' ), $base_url );
$add_url      = add_query_arg( array( 'tab' => 'services', 'sub' => 'add' ), $base_url );
$settings_url = add_query_arg( array( 'tab' => 'services', 'sub' => 'settings' ), $base_url );
?>

<style>
	.vpdl-srv-topbar { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 18px; padding-bottom: 14px; border-bottom: 1px solid var(--vpdl-border-color); }
	.vpdl-srv-tabs { display: flex; gap: 8px; flex-wrap: wrap; }
	.vpdl-srv-tab { padding: 8px 15px; border-radius: 7px; font-size: 13px; font-weight: 700; text-decoration: none; color: var(--vpdl-text-muted); border: 1px solid var(--vpdl-border-color); display: inline-flex; align-items: center; gap: 6px; line-height: 1; }
	.vpdl-srv-tab:hover { color: #5C4D8C; border-color: #5C4D8C; }
	.vpdl-srv-tab.is-active { background: #5C4D8C !important; color: #ffffff !important; border-color: #5C4D8C !important; }
	.vpdl-srv-table-wrap { border: 1px solid var(--vpdl-border-color); border-top: 4px solid #D71920; border-radius: 10px; overflow-x: auto; background: var(--vpdl-card-bg); }
	.vpdl-srv-table { width: 100%; border-collapse: collapse; font-size: 13px; min-width: 720px; }
	.vpdl-srv-table thead th { background: #0B0B0D; color: #ffffff; padding: 12px 14px; text-align: left; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; white-space: nowrap; }
	.vpdl-srv-table tbody td { padding: 12px 14px; border-bottom: 1px solid var(--vpdl-border-color); vertical-align: middle; }
	.vpdl-srv-table tbody tr:last-child td { border-bottom: none; }
	.vpdl-srv-table tbody tr:nth-child(even) { background: rgba(148, 163, 184, 0.035); }
	.vpdl-srv-actions { display: inline-flex; align-items: center; gap: 6px; white-space: nowrap; }
	.vpdl-srv-btn { font-size: 11.5px; font-weight: 700; text-decoration: none; padding: 6px 10px; border-radius: 6px; display: inline-flex; align-items: center; gap: 5px; border: 1px solid transparent; line-height: 1; }
	.vpdl-srv-btn-view { background: rgba(92, 77, 140, 0.12); color: #5C4D8C; border-color: rgba(92, 77, 140, 0.25); }
	.vpdl-srv-btn-view:hover { background: #5C4D8C; color: #fff; }
	.vpdl-srv-btn-edit { background: rgba(84, 130, 185, 0.14); color: #5482B9; border-color: rgba(84, 130, 185, 0.25); }
	.vpdl-srv-btn-edit:hover { background: #5482B9; color: #fff; }
	.vpdl-srv-btn-del { background: rgba(215, 25, 32, 0.10); color: #D71920; border-color: rgba(215, 25, 32, 0.25); }
	.vpdl-srv-btn-del:hover { background: #D71920; color: #fff; }
	.vpdl-srv-grid-3 { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 14px; margin-bottom: 14px; }
	.vpdl-srv-sec { border: 1px solid var(--vpdl-border-color); border-radius: 10px; padding: 18px 20px; margin-bottom: 18px; }
	.vpdl-srv-sec-hdr { display: flex; justify-content: space-between; align-items: center; gap: 10px; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 10px; margin-bottom: 14px; }
	.vpdl-srv-rep-row { border: 1px solid var(--vpdl-border-color); border-left: 3px solid #5C4D8C; border-radius: 8px; padding: 12px; margin-bottom: 10px; background: rgba(92, 77, 140, 0.025); }
	.vpdl-srv-btn-add { padding: 6px 12px; border-radius: 6px; background: #5482B9 !important; border: 1px solid #5482B9 !important; color: #fff !important; font-size: 12px; font-weight: 700; cursor: pointer; }
	.vpdl-srv-btn-rm { padding: 4px 10px; border-radius: 6px; background: rgba(215, 25, 32, 0.10) !important; border: 1px solid rgba(215, 25, 32, 0.30) !important; color: #D71920 !important; font-size: 11px; font-weight: 700; cursor: pointer; }
</style>

<?php if ( '' !== $notice_msg ) : ?>
	<div class="vpdl-web-notice" style="<?php echo ( 'error' === $notice_type ) ? 'border-left-color:#D71920;background:rgba(215,25,32,0.08);color:#D71920;' : ''; ?>">
		<?php echo esc_html( $notice_msg ); ?>
	</div>
<?php endif; ?>

<div class="vpdl-srv-topbar">
	<div class="vpdl-srv-tabs">
		<a href="<?php echo esc_url( $all_url ); ?>" class="vpdl-srv-tab <?php echo ( 'all' === $sub_tab ) ? 'is-active' : ''; ?>">
			<?php echo $srv_svg( 'list', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<span><?php printf( esc_html__( 'All Services (%d)', 'vpdl-management' ), count( $services ) ); ?></span>
		</a>
		<a href="<?php echo esc_url( $add_url ); ?>" class="vpdl-srv-tab <?php echo ( 'add' === $sub_tab ) ? 'is-active' : ''; ?>">
			<?php echo $srv_svg( ! empty( $edit_srv ) ? 'edit' : 'plus', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<span><?php echo ! empty( $edit_srv ) ? esc_html__( 'Edit Service', 'vpdl-management' ) : esc_html__( 'Add Service', 'vpdl-management' ); ?></span>
		</a>
		<a href="<?php echo esc_url( $settings_url ); ?>" class="vpdl-srv-tab <?php echo ( 'settings' === $sub_tab ) ? 'is-active' : ''; ?>">
			<?php echo $srv_svg( 'settings', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<span><?php esc_html_e( 'Tariffs, FAQs & Settings', 'vpdl-management' ); ?></span>
		</a>
		<?php if ( 'view' === $sub_tab ) : ?>
			<span class="vpdl-srv-tab is-active">
				<?php echo $srv_svg( 'eye', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span><?php esc_html_e( 'View Service', 'vpdl-management' ); ?></span>
			</span>
		<?php endif; ?>
	</div>
</div>

<?php if ( 'all' === $sub_tab ) : ?>
	<!-- TAB 1: ALL SERVICES TABLE -->
	<div class="vpdl-srv-table-wrap">
		<table class="vpdl-srv-table">
			<thead>
				<tr>
					<th style="width:70px;"><?php esc_html_e( 'No.', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Service Title', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Sidebar Label', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Tab Slug', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Deliverables', 'vpdl-management' ); ?></th>
					<th style="text-align:right;width:220px;"><?php esc_html_e( 'Actions', 'vpdl-management' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php if ( empty( $services ) ) : ?>
					<tr><td colspan="6" style="text-align:center;padding:36px;color:var(--vpdl-text-muted);"><?php esc_html_e( 'No service disciplines added yet. Click "Add Service" to create one.', 'vpdl-management' ); ?></td></tr>
				<?php else : ?>
					<?php foreach ( $services as $sid => $srv ) : ?>
						<?php
						$v_url = add_query_arg( array( 'tab' => 'services', 'sub' => 'view', 'service_id' => $sid ), $base_url );
						$e_url = add_query_arg( array( 'tab' => 'services', 'sub' => 'add', 'edit' => $sid ), $base_url );
						$d_url = wp_nonce_url( add_query_arg( array( 'tab' => 'services', 'sub' => 'all', 'action' => 'delete', 'service_id' => $sid ), $base_url ), 'vpdl_delete_service_nonce' );
						?>
						<tr>
							<td style="font-family:monospace;font-weight:800;color:#5C4D8C;"><?php echo esc_html( (string) ( $srv['number'] ?? '01' ) ); ?></td>
							<td><a href="<?php echo esc_url( $v_url ); ?>" style="font-weight:700;color:var(--vpdl-text-main);text-decoration:none;"><?php echo esc_html( (string) ( $srv['title'] ?? '' ) ); ?></a></td>
							<td><?php echo esc_html( (string) ( $srv['nav_title'] ?? '' ) ); ?></td>
							<td style="font-family:monospace;font-size:12px;color:var(--vpdl-text-muted);"><?php echo esc_html( (string) ( $srv['slug'] ?? '' ) ); ?></td>
							<td><?php echo count( (array) ( $srv['deliverables'] ?? array() ) ); ?> <?php esc_html_e( 'items', 'vpdl-management' ); ?></td>
							<td style="text-align:right;">
								<div class="vpdl-srv-actions">
									<a href="<?php echo esc_url( $v_url ); ?>" class="vpdl-srv-btn vpdl-srv-btn-view"><?php echo $srv_svg( 'eye', 13 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php esc_html_e( 'View', 'vpdl-management' ); ?></span></a>
									<a href="<?php echo esc_url( $e_url ); ?>" class="vpdl-srv-btn vpdl-srv-btn-edit"><?php echo $srv_svg( 'edit', 13 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php esc_html_e( 'Edit', 'vpdl-management' ); ?></span></a>
									<a href="<?php echo esc_url( $d_url ); ?>" class="vpdl-srv-btn vpdl-srv-btn-del" onclick="return confirm('Delete this service discipline?');"><?php echo $srv_svg( 'trash', 13 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php esc_html_e( 'Delete', 'vpdl-management' ); ?></span></a>
								</div>
							</td>
						</tr>
					<?php endforeach; ?>
				<?php endif; ?>
			</tbody>
		</table>
	</div>

<?php elseif ( 'view' === $sub_tab && ! empty( $view_srv ) ) : ?>
	<!-- TAB 2: VIEW SERVICE DETAILS -->
	<?php
	$vid   = (string) ( $view_srv['id'] ?? $view_id );
	$e_url = add_query_arg( array( 'tab' => 'services', 'sub' => 'add', 'edit' => $vid ), $base_url );
	$d_url = wp_nonce_url( add_query_arg( array( 'tab' => 'services', 'sub' => 'all', 'action' => 'delete', 'service_id' => $vid ), $base_url ), 'vpdl_delete_service_nonce' );
	?>
	<div style="border:1px solid var(--vpdl-border-color);border-top:4px solid #5C4D8C;border-radius:12px;padding:24px;">
		<div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:14px;padding-bottom:16px;border-bottom:1px solid var(--vpdl-border-color);margin-bottom:18px;">
			<div>
				<span style="font-size:11px;font-weight:800;color:#5C4D8C;text-transform:uppercase;"><?php echo esc_html( (string) ( $view_srv['kicker'] ?? '' ) ); ?></span>
				<h3 style="margin:4px 0;font-size:20px;font-weight:800;"><?php echo esc_html( (string) ( $view_srv['title'] ?? '' ) ); ?></h3>
				<div style="font-size:12px;color:var(--vpdl-text-muted);font-family:monospace;">#<?php echo esc_html( (string) ( $view_srv['number'] ?? '01' ) ); ?> · <?php echo esc_html( (string) ( $view_srv['slug'] ?? '' ) ); ?></div>
			</div>
			<div class="vpdl-srv-actions">
				<a href="<?php echo esc_url( $all_url ); ?>" class="vpdl-srv-tab"><?php echo $srv_svg( 'back', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php esc_html_e( 'Back', 'vpdl-management' ); ?></span></a>
				<a href="<?php echo esc_url( $e_url ); ?>" class="vpdl-srv-btn vpdl-srv-btn-edit" style="padding:8px 14px;"><?php echo $srv_svg( 'edit', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php esc_html_e( 'Edit', 'vpdl-management' ); ?></span></a>
				<a href="<?php echo esc_url( $d_url ); ?>" class="vpdl-srv-btn vpdl-srv-btn-del" style="padding:8px 14px;" onclick="return confirm('Delete this service discipline?');"><?php echo $srv_svg( 'trash', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php esc_html_e( 'Delete', 'vpdl-management' ); ?></span></a>
			</div>
		</div>
		<p style="font-size:14px;line-height:1.65;"><?php echo esc_html( (string) ( $view_srv['lead_text'] ?? '' ) ); ?></p>
		<?php if ( ! empty( $view_srv['deliverables'] ) ) : ?>
			<div class="vpdl-web-kicker" style="margin-top:16px;"><?php esc_html_e( 'Core Deliverables', 'vpdl-management' ); ?></div>
			<ul style="margin:6px 0 0 18px;font-size:13.5px;line-height:1.6;">
				<?php foreach ( (array) $view_srv['deliverables'] as $dv ) : ?>
					<li><?php echo esc_html( (string) $dv ); ?></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>

<?php elseif ( 'add' === $sub_tab ) : ?>
	<!-- TAB 3: ADD / EDIT SERVICE FORM -->
	<?php
	$deliv_str = ! empty( $edit_srv['deliverables'] ) && is_array( $edit_srv['deliverables'] )
		? implode( "\n", $edit_srv['deliverables'] )
		: '';
	$steps_lines = array();
	foreach ( (array) ( $edit_srv['steps'] ?? array() ) as $st ) {
		if ( is_array( $st ) ) {
			$steps_lines[] = ( $st['title'] ?? '' ) . ' | ' . ( $st['desc'] ?? '' );
		}
	}
	$matrix_lines = array();
	foreach ( (array) ( $edit_srv['matrix_rows'] ?? array() ) as $mx ) {
		if ( is_array( $mx ) ) {
			$matrix_lines[] = ( $mx['col1'] ?? '' ) . ' | ' . ( $mx['col2'] ?? '' ) . ' | ' . ( $mx['col3'] ?? '' );
		}
	}
	?>
	<form method="POST" action="<?php echo esc_url( $add_url ); ?>">
		<?php wp_nonce_field( 'vpdl_service_save_action', 'vpdl_service_nonce' ); ?>
		<input type="hidden" name="vpdl_service_save" value="1">
		<input type="hidden" name="service_id" value="<?php echo esc_attr( (string) ( $edit_srv['id'] ?? '' ) ); ?>">

		<h3 style="margin:0 0 18px 0;font-size:16px;font-weight:800;"><?php echo ! empty( $edit_srv ) ? esc_html__( 'Edit Service Discipline', 'vpdl-management' ) : esc_html__( 'Add Service Discipline', 'vpdl-management' ); ?></h3>
		<div class="vpdl-srv-grid-3">
			<div class="vpdl-web-field"><label><?php esc_html_e( 'Display Number', 'vpdl-management' ); ?></label><input type="text" name="number" value="<?php echo esc_attr( (string) ( $edit_srv['number'] ?? '01' ) ); ?>" placeholder="01"></div>
			<div class="vpdl-web-field"><label><?php esc_html_e( 'Tab Slug', 'vpdl-management' ); ?></label><input type="text" name="slug" value="<?php echo esc_attr( (string) ( $edit_srv['slug'] ?? '' ) ); ?>" placeholder="planning"></div>
			<div class="vpdl-web-field"><label><?php esc_html_e( 'Sidebar Short Title', 'vpdl-management' ); ?></label><input type="text" name="nav_title" value="<?php echo esc_attr( (string) ( $edit_srv['nav_title'] ?? '' ) ); ?>" placeholder="Planning & Feasibility"></div>
			<div class="vpdl-web-field"><label><?php esc_html_e( 'Sidebar Subtitle', 'vpdl-management' ); ?></label><input type="text" name="nav_subtitle" value="<?php echo esc_attr( (string) ( $edit_srv['nav_subtitle'] ?? '' ) ); ?>" placeholder="LPA Submissions & Prior Approval"></div>
			<div class="vpdl-web-field"><label><?php esc_html_e( 'Stage Kicker', 'vpdl-management' ); ?></label><input type="text" name="kicker" value="<?php echo esc_attr( (string) ( $edit_srv['kicker'] ?? '' ) ); ?>" placeholder="Stage 01 · Statutory Compliance"></div>
			<div class="vpdl-web-field"><label><?php esc_html_e( 'Full Service Title *', 'vpdl-management' ); ?></label><input type="text" name="title" required value="<?php echo esc_attr( (string) ( $edit_srv['title'] ?? '' ) ); ?>" placeholder="Town Planning & Development Management"></div>
		</div>
		<div class="vpdl-web-field"><label><?php esc_html_e( 'Lead Paragraph', 'vpdl-management' ); ?></label><textarea name="lead_text" rows="2"><?php echo esc_textarea( (string) ( $edit_srv['lead_text'] ?? '' ) ); ?></textarea></div>
		<div class="vpdl-web-field"><label><?php esc_html_e( 'Core Deliverables (one per line)', 'vpdl-management' ); ?></label><textarea name="deliverables_text" rows="4" placeholder="Permitted Development & Prior Approval: ..."><?php echo esc_textarea( $deliv_str ); ?></textarea></div>
		<div class="vpdl-web-field"><label><?php esc_html_e( 'Workflow Steps (one per line: Step Title | Description)', 'vpdl-management' ); ?></label><textarea name="steps_text" rows="3" placeholder="Desktop Appraisal | Verification of Article 4 directions..."><?php echo esc_textarea( implode( "\n", $steps_lines ) ); ?></textarea></div>
		<div class="vpdl-web-field"><label><?php esc_html_e( 'Compliance Matrix Heading', 'vpdl-management' ); ?></label><input type="text" name="matrix_title" value="<?php echo esc_attr( (string) ( $edit_srv['matrix_title'] ?? '' ) ); ?>" placeholder="Statutory Compliance Matrix: Town Planning"></div>
		<div class="vpdl-web-field"><label><?php esc_html_e( 'Matrix Rows (one per line: Col 1 | Col 2 | Col 3)', 'vpdl-management' ); ?></label><textarea name="matrix_text" rows="3" placeholder="Householder Planning | 8 Weeks | Local Plan Householder SPG"><?php echo esc_textarea( implode( "\n", $matrix_lines ) ); ?></textarea></div>
		<div class="vpdl-srv-grid-3">
			<div class="vpdl-web-field"><label><?php esc_html_e( 'Metric 1 Label / Value', 'vpdl-management' ); ?></label><input type="text" name="metric_1_lbl" value="<?php echo esc_attr( (string) ( $edit_srv['metric_1_lbl'] ?? 'Target Turnaround' ) ); ?>" style="margin-bottom:6px;"><input type="text" name="metric_1_val" value="<?php echo esc_attr( (string) ( $edit_srv['metric_1_val'] ?? '' ) ); ?>" placeholder="2–3 Weeks Submission Pack"></div>
			<div class="vpdl-web-field"><label><?php esc_html_e( 'Metric 2 Label / Value', 'vpdl-management' ); ?></label><input type="text" name="metric_2_lbl" value="<?php echo esc_attr( (string) ( $edit_srv['metric_2_lbl'] ?? 'Statutory Framework' ) ); ?>" style="margin-bottom:6px;"><input type="text" name="metric_2_val" value="<?php echo esc_attr( (string) ( $edit_srv['metric_2_val'] ?? '' ) ); ?>" placeholder="Town & Country Planning Act 1990"></div>
			<div class="vpdl-web-field"><label><?php esc_html_e( 'Metric 3 Label / Value', 'vpdl-management' ); ?></label><input type="text" name="metric_3_lbl" value="<?php echo esc_attr( (string) ( $edit_srv['metric_3_lbl'] ?? 'Pre-App Appraisal' ) ); ?>" style="margin-bottom:6px;"><input type="text" name="metric_3_val" value="<?php echo esc_attr( (string) ( $edit_srv['metric_3_val'] ?? '' ) ); ?>" placeholder="£0 Complimentary"></div>
		</div>
		<div class="vpdl-srv-grid-3">
			<div class="vpdl-web-field"><label><?php esc_html_e( 'Panel Image URL', 'vpdl-management' ); ?></label><input type="url" name="image_url" value="<?php echo esc_attr( (string) ( $edit_srv['image_url'] ?? '' ) ); ?>"></div>
			<div class="vpdl-web-field"><label><?php esc_html_e( 'Primary CTA Label', 'vpdl-management' ); ?></label><input type="text" name="cta_primary" value="<?php echo esc_attr( (string) ( $edit_srv['cta_primary'] ?? '' ) ); ?>" placeholder="Calculate Planning Fees"></div>
			<div class="vpdl-web-field"><label><?php esc_html_e( 'Primary CTA URL', 'vpdl-management' ); ?></label><input type="url" name="cta_url" value="<?php echo esc_attr( (string) ( $edit_srv['cta_url'] ?? '' ) ); ?>"></div>
		</div>
		<div class="vpdl-web-grid-2">
			<div class="vpdl-web-field"><label><?php esc_html_e( 'Light Callout Card Title & Text', 'vpdl-management' ); ?></label><input type="text" name="callout_title" value="<?php echo esc_attr( (string) ( $edit_srv['callout_title'] ?? '' ) ); ?>" style="margin-bottom:6px;"><textarea name="callout_text" rows="2"><?php echo esc_textarea( (string) ( $edit_srv['callout_text'] ?? '' ) ); ?></textarea></div>
			<div class="vpdl-web-field"><label><?php esc_html_e( 'Dark Callout Card Title & Text', 'vpdl-management' ); ?></label><input type="text" name="dark_title" value="<?php echo esc_attr( (string) ( $edit_srv['dark_title'] ?? '' ) ); ?>" style="margin-bottom:6px;"><textarea name="dark_text" rows="2"><?php echo esc_textarea( (string) ( $edit_srv['dark_text'] ?? '' ) ); ?></textarea></div>
		</div>
		<div style="display:flex;justify-content:space-between;padding-top:12px;border-top:1px solid var(--vpdl-border-color);">
			<a href="<?php echo esc_url( $all_url ); ?>" class="vpdl-srv-tab"><?php echo $srv_svg( 'back', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php esc_html_e( 'Cancel', 'vpdl-management' ); ?></span></a>
			<button type="submit" class="vpdl-web-btn-save"><?php echo $srv_svg( 'save', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo ! empty( $edit_srv ) ? esc_html__( 'Update Service', 'vpdl-management' ) : esc_html__( 'Save Service', 'vpdl-management' ); ?></span></button>
		</div>
	</form>

<?php else : ?>
	<!-- TAB 4: PAGE SETTINGS, TARIFFS & FAQS -->
	<form method="POST" action="<?php echo esc_url( $settings_url ); ?>" id="vpdlSrvSettingsForm">
		<?php wp_nonce_field( 'vpdl_srv_settings_action', 'vpdl_srv_settings_nonce' ); ?>
		<input type="hidden" name="vpdl_srv_settings_save" value="1">

		<div class="vpdl-srv-sec">
			<div class="vpdl-srv-sec-hdr"><div class="vpdl-web-kicker" style="margin:0;"><?php esc_html_e( '1. HERO & CONTACT DESK', 'vpdl-management' ); ?></div></div>
			<div class="vpdl-web-grid-2">
				<div class="vpdl-web-field"><label><?php esc_html_e( 'Hero Tag', 'vpdl-management' ); ?></label><input type="text" name="vpdl_srv[hero_tag]" value="<?php echo esc_attr( $get_s( 'hero_tag', 'Chartered Multidisciplinary Practice' ) ); ?>"></div>
				<div class="vpdl-web-field"><label><?php esc_html_e( 'Hero Heading (span allowed)', 'vpdl-management' ); ?></label><input type="text" name="vpdl_srv[hero_title]" value="<?php echo esc_attr( $get_s( 'hero_title', 'INTEGRATED EXPERTISE. <span class="vpdl-highlight-brand">ENGINEERED CERTAINTY.</span>' ) ); ?>"></div>
			</div>
			<div class="vpdl-web-field"><label><?php esc_html_e( 'Hero Lead Description', 'vpdl-management' ); ?></label><textarea name="vpdl_srv[hero_lead]" rows="2"><?php echo esc_textarea( $get_s( 'hero_lead', 'Eliminating the friction between conceptual design, statutory planning permissions, Eurocode structural calculations, and live site management. Explore our operational disciplines below.' ) ); ?></textarea></div>
			<div class="vpdl-srv-grid-3">
				<div class="vpdl-web-field"><label><?php esc_html_e( 'Desk Phone Display', 'vpdl-management' ); ?></label><input type="text" name="vpdl_srv[phone_display]" value="<?php echo esc_attr( $get_s( 'phone_display', '+44 (0) 3333 44 5807' ) ); ?>"></div>
				<div class="vpdl-web-field"><label><?php esc_html_e( 'Desk Phone Link (tel:)', 'vpdl-management' ); ?></label><input type="text" name="vpdl_srv[phone_link]" value="<?php echo esc_attr( $get_s( 'phone_link', 'tel:+443333445807' ) ); ?>"></div>
				<div class="vpdl-web-field"><label><?php esc_html_e( 'Operating Hours', 'vpdl-management' ); ?></label><input type="text" name="vpdl_srv[hours]" value="<?php echo esc_attr( $get_s( 'hours', 'Mon–Fri: 08:30 – 17:30 GMT' ) ); ?>"></div>
			</div>
		</div>

		<div class="vpdl-srv-sec">
			<div class="vpdl-srv-sec-hdr">
				<div class="vpdl-web-kicker" style="margin:0;"><?php esc_html_e( '2. TARIFF MATRIX (REPEATER)', 'vpdl-management' ); ?></div>
				<button type="button" class="vpdl-srv-btn-add" data-add-srv-rep="tariffs">+ <?php esc_html_e( 'Add Tariff Row', 'vpdl-management' ); ?></button>
			</div>
			<div id="vpdlSrvRepTariffs">
				<?php foreach ( $tariffs_list as $i => $tf ) : ?>
					<div class="vpdl-srv-rep-row">
						<div style="display:flex;justify-content:flex-end;margin-bottom:6px;"><button type="button" class="vpdl-srv-btn-rm"><?php esc_html_e( 'Remove', 'vpdl-management' ); ?></button></div>
						<div class="vpdl-srv-grid-3" style="margin-bottom:0;">
							<div class="vpdl-web-field" style="margin-bottom:0;"><label><?php esc_html_e( 'Discipline', 'vpdl-management' ); ?></label><input type="text" name="vpdl_srv_tariffs[<?php echo (int) $i; ?>][name]" value="<?php echo esc_attr( (string) ( $tf['name'] ?? '' ) ); ?>"></div>
							<div class="vpdl-web-field" style="margin-bottom:0;"><label><?php esc_html_e( 'Deliverable Pack', 'vpdl-management' ); ?></label><input type="text" name="vpdl_srv_tariffs[<?php echo (int) $i; ?>][deliverable]" value="<?php echo esc_attr( (string) ( $tf['deliverable'] ?? '' ) ); ?>"></div>
							<div class="vpdl-web-field" style="margin-bottom:0;"><label><?php esc_html_e( 'Turnaround', 'vpdl-management' ); ?></label><input type="text" name="vpdl_srv_tariffs[<?php echo (int) $i; ?>][turnaround]" value="<?php echo esc_attr( (string) ( $tf['turnaround'] ?? '' ) ); ?>"></div>
							<div class="vpdl-web-field" style="margin-bottom:0;"><label><?php esc_html_e( 'Fee Baseline', 'vpdl-management' ); ?></label><input type="text" name="vpdl_srv_tariffs[<?php echo (int) $i; ?>][fee]" value="<?php echo esc_attr( (string) ( $tf['fee'] ?? '' ) ); ?>"></div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>

		<div class="vpdl-srv-sec">
			<div class="vpdl-srv-sec-hdr">
				<div class="vpdl-web-kicker" style="margin:0;"><?php esc_html_e( '3. FREQUENTLY ASKED QUESTIONS (REPEATER)', 'vpdl-management' ); ?></div>
				<button type="button" class="vpdl-srv-btn-add" data-add-srv-rep="faqs">+ <?php esc_html_e( 'Add FAQ', 'vpdl-management' ); ?></button>
			</div>
			<div id="vpdlSrvRepFaqs">
				<?php foreach ( $faqs_list as $i => $fq ) : ?>
					<div class="vpdl-srv-rep-row">
						<div style="display:flex;justify-content:flex-end;margin-bottom:6px;"><button type="button" class="vpdl-srv-btn-rm"><?php esc_html_e( 'Remove', 'vpdl-management' ); ?></button></div>
						<div class="vpdl-web-field" style="margin-bottom:8px;"><label><?php esc_html_e( 'Question', 'vpdl-management' ); ?></label><input type="text" name="vpdl_srv_faqs[<?php echo (int) $i; ?>][q]" value="<?php echo esc_attr( (string) ( $fq['q'] ?? '' ) ); ?>"></div>
						<div class="vpdl-web-field" style="margin-bottom:0;"><label><?php esc_html_e( 'Answer', 'vpdl-management' ); ?></label><textarea name="vpdl_srv_faqs[<?php echo (int) $i; ?>][a]" rows="2"><?php echo esc_textarea( (string) ( $fq['a'] ?? '' ) ); ?></textarea></div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>

		<div style="display:flex;justify-content:flex-end;padding-top:12px;border-top:1px solid var(--vpdl-border-color);">
			<button type="submit" class="vpdl-web-btn-save"><?php echo $srv_svg( 'save', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php esc_html_e( 'Save Services Settings', 'vpdl-management' ); ?></span></button>
		</div>
	</form>

	<script>
	(function() {
		var form = document.getElementById('vpdlSrvSettingsForm');
		if (!form) return;
		var uid = 1000;
		form.addEventListener('click', function(e) {
			var add = e.target.closest('[data-add-srv-rep]');
			if (add) {
				uid += 1;
				var t = add.getAttribute('data-add-srv-rep');
				if (t === 'tariffs') {
					document.getElementById('vpdlSrvRepTariffs').insertAdjacentHTML('beforeend',
						'<div class="vpdl-srv-rep-row"><div style="display:flex;justify-content:flex-end;margin-bottom:6px;"><button type="button" class="vpdl-srv-btn-rm">Remove</button></div><div class="vpdl-srv-grid-3" style="margin-bottom:0;"><div class="vpdl-web-field" style="margin-bottom:0;"><label>Discipline</label><input type="text" name="vpdl_srv_tariffs[' + uid + '][name]"></div><div class="vpdl-web-field" style="margin-bottom:0;"><label>Deliverable Pack</label><input type="text" name="vpdl_srv_tariffs[' + uid + '][deliverable]"></div><div class="vpdl-web-field" style="margin-bottom:0;"><label>Turnaround</label><input type="text" name="vpdl_srv_tariffs[' + uid + '][turnaround]"></div><div class="vpdl-web-field" style="margin-bottom:0;"><label>Fee Baseline</label><input type="text" name="vpdl_srv_tariffs[' + uid + '][fee]"></div></div></div>'
					);
				} else if (t === 'faqs') {
					document.getElementById('vpdlSrvRepFaqs').insertAdjacentHTML('beforeend',
						'<div class="vpdl-srv-rep-row"><div style="display:flex;justify-content:flex-end;margin-bottom:6px;"><button type="button" class="vpdl-srv-btn-rm">Remove</button></div><div class="vpdl-web-field" style="margin-bottom:8px;"><label>Question</label><input type="text" name="vpdl_srv_faqs[' + uid + '][q]"></div><div class="vpdl-web-field" style="margin-bottom:0;"><label>Answer</label><textarea name="vpdl_srv_faqs[' + uid + '][a]" rows="2"></textarea></div></div>'
					);
				}
				return;
			}
			var rm = e.target.closest('.vpdl-srv-btn-rm');
			if (rm) {
				var row = rm.closest('.vpdl-srv-rep-row');
				if (row) row.remove();
			}
		});
	})();
	</script>
<?php endif; ?>