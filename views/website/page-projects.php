<?php
/**
 * Website Sub-Page 1: Projects Portfolio, Gallery & Hubs (100% Dynamic)
 * File: views/website/page-projects.php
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
$prj_svg = static function ( $name, $size = 14 ) {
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

$projects = get_option( 'vpdl_web_projects_list', array() );
if ( ! is_array( $projects ) ) {
	$projects = array();
}

// Normalize keys to lowercase so View / Edit / Delete always match.
$normalized_projects = array();
$needs_sync          = false;
foreach ( $projects as $rk => $ri ) {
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
	$normalized_projects[ $ck ] = $ri;
}
if ( $needs_sync ) {
	update_option( 'vpdl_web_projects_list', $normalized_projects );
}
$projects = $normalized_projects;

$categories = array(
	'residential' => 'Residential',
	'commercial'  => 'Commercial & Fit-Out',
	'industrial'  => 'Industrial & Logistics',
	'investment'  => 'Property Investment',
);

$notice_msg  = '';
$notice_type = 'success';

// Handle Project Delete.
if ( isset( $_GET['action'], $_GET['project_id'], $_GET['_wpnonce'] ) && 'delete' === sanitize_key( wp_unslash( $_GET['action'] ) ) ) {
	if ( wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'vpdl_delete_project_nonce' ) ) {
		$del_id = strtolower( sanitize_key( wp_unslash( $_GET['project_id'] ) ) );
		if ( isset( $projects[ $del_id ] ) ) {
			unset( $projects[ $del_id ] );
			update_option( 'vpdl_web_projects_list', $projects );
			$notice_msg = __( 'Project deleted successfully.', 'vpdl-management' );
			$sub_tab    = 'all';
		}
	}
}

// Handle Project Add / Edit Save.
if ( isset( $_POST['vpdl_project_save'] ) && isset( $_POST['vpdl_project_nonce'] ) ) {
	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['vpdl_project_nonce'] ) ), 'vpdl_project_save_action' ) ) {
		wp_die( esc_html__( 'Security verification failed.', 'vpdl-management' ), 403 );
	}

	$raw_id     = isset( $_POST['project_id'] ) ? strtolower( sanitize_key( wp_unslash( $_POST['project_id'] ) ) ) : '';
	$project_id = ( '' !== $raw_id && isset( $projects[ $raw_id ] ) )
		? $raw_id
		: 'prj_' . strtolower( wp_generate_password( 6, false, false ) );

	$title = isset( $_POST['title'] ) ? sanitize_text_field( wp_unslash( $_POST['title'] ) ) : '';
	if ( '' === $title ) {
		$notice_msg  = __( 'Project Title is required.', 'vpdl-management' );
		$notice_type = 'error';
		$sub_tab     = 'add';
	} else {
		$slug_in = isset( $_POST['slug'] ) ? sanitize_title( wp_unslash( $_POST['slug'] ) ) : '';
		$slug    = '' !== $slug_in ? $slug_in : sanitize_title( $title );
		$cat     = isset( $_POST['category'] ) ? sanitize_key( wp_unslash( $_POST['category'] ) ) : 'residential';
		if ( ! array_key_exists( $cat, $categories ) ) {
			$cat = 'residential';
		}

		$projects[ $project_id ] = array(
			'id'         => $project_id,
			'slug'       => $slug,
			'title'      => $title,
			'category'   => $cat,
			'badge'      => isset( $_POST['badge'] ) ? sanitize_text_field( wp_unslash( $_POST['badge'] ) ) : '',
			'uplift'     => isset( $_POST['uplift'] ) ? sanitize_text_field( wp_unslash( $_POST['uplift'] ) ) : '',
			'discipline' => isset( $_POST['discipline'] ) ? sanitize_text_field( wp_unslash( $_POST['discipline'] ) ) : '',
			'location'   => isset( $_POST['location'] ) ? sanitize_text_field( wp_unslash( $_POST['location'] ) ) : '',
			'image_url'  => isset( $_POST['image_url'] ) ? esc_url_raw( wp_unslash( $_POST['image_url'] ) ) : '',
			'image_alt'  => isset( $_POST['image_alt'] ) ? sanitize_text_field( wp_unslash( $_POST['image_alt'] ) ) : $title,
			'short_desc' => isset( $_POST['short_desc'] ) ? sanitize_textarea_field( wp_unslash( $_POST['short_desc'] ) ) : '',
		);

		update_option( 'vpdl_web_projects_list', $projects );
		$notice_msg = ( '' !== $raw_id )
			? __( 'Project updated successfully.', 'vpdl-management' )
			: __( 'New project added successfully.', 'vpdl-management' );
		$sub_tab    = 'all';
	}
}

// Handle Page Settings & Repeaters Save (Hero, Stats, Gallery, Regional Hubs, Footer CTA).
if ( isset( $_POST['vpdl_proj_settings_save'] ) && isset( $_POST['vpdl_proj_settings_nonce'] ) ) {
	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['vpdl_proj_settings_nonce'] ) ), 'vpdl_proj_settings_action' ) ) {
		wp_die( esc_html__( 'Security verification failed.', 'vpdl-management' ), 403 );
	}

	if ( isset( $_POST['vpdl_proj'] ) && is_array( $_POST['vpdl_proj'] ) ) {
		$raw_p = wp_unslash( $_POST['vpdl_proj'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		foreach ( $raw_p as $k => $v ) {
			if ( is_array( $v ) ) {
				continue;
			}
			$opt_key = 'vpdl_web_proj_' . sanitize_key( $k );
			if ( false !== strpos( $k, 'url' ) ) {
				update_option( $opt_key, esc_url_raw( (string) $v ) );
			} elseif ( 'hero_title' === $k || 'gallery_title' === $k ) {
				update_option( $opt_key, wp_kses( (string) $v, array( 'span' => array( 'class' => array() ) ) ) );
			} elseif ( false !== strpos( $k, 'desc' ) || false !== strpos( $k, 'lead' ) ) {
				update_option( $opt_key, sanitize_textarea_field( (string) $v ) );
			} else {
				update_option( $opt_key, sanitize_text_field( (string) $v ) );
			}
		}
	}

	// Stats Repeater.
	$stats_out = array();
	if ( isset( $_POST['vpdl_proj_stats'] ) && is_array( $_POST['vpdl_proj_stats'] ) ) {
		foreach ( wp_unslash( $_POST['vpdl_proj_stats'] ) as $row ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			if ( ! is_array( $row ) ) {
				continue;
			}
			$lbl = sanitize_text_field( (string) ( $row['label'] ?? '' ) );
			$sub = sanitize_text_field( (string) ( $row['sub'] ?? '' ) );
			if ( '' !== $lbl || '' !== $sub ) {
				$stats_out[] = array( 'label' => $lbl, 'sub' => $sub );
			}
		}
	}
	update_option( 'vpdl_web_proj_stats', $stats_out );

	// Gallery Repeater.
	$gal_out = array();
	if ( isset( $_POST['vpdl_proj_gallery'] ) && is_array( $_POST['vpdl_proj_gallery'] ) ) {
		foreach ( wp_unslash( $_POST['vpdl_proj_gallery'] ) as $row ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			if ( ! is_array( $row ) ) {
				continue;
			}
			$img = esc_url_raw( (string) ( $row['image_url'] ?? '' ) );
			$ttl = sanitize_text_field( (string) ( $row['title'] ?? '' ) );
			if ( '' !== $img || '' !== $ttl ) {
				$gal_out[] = array(
					'image_url' => $img,
					'tag'       => sanitize_text_field( (string) ( $row['tag'] ?? '' ) ),
					'title'     => $ttl,
					'desc'      => sanitize_text_field( (string) ( $row['desc'] ?? '' ) ),
				);
			}
		}
	}
	update_option( 'vpdl_web_proj_gallery', $gal_out );

	// Regional Hubs Repeater.
	$hubs_out = array();
	if ( isset( $_POST['vpdl_proj_hubs'] ) && is_array( $_POST['vpdl_proj_hubs'] ) ) {
		foreach ( wp_unslash( $_POST['vpdl_proj_hubs'] ) as $row ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			if ( ! is_array( $row ) ) {
				continue;
			}
			$name = sanitize_text_field( (string) ( $row['name'] ?? '' ) );
			if ( '' !== $name ) {
				$hubs_out[] = array(
					'slug'     => sanitize_key( (string) ( $row['slug'] ?? sanitize_title( $name ) ) ),
					'name'     => $name,
					'status'   => sanitize_text_field( (string) ( $row['status'] ?? 'Active' ) ),
					'coverage' => sanitize_text_field( (string) ( $row['coverage'] ?? '' ) ),
				);
			}
		}
	}
	update_option( 'vpdl_web_proj_hubs', $hubs_out );

	$notice_msg = __( 'Projects page settings and repeaters saved successfully.', 'vpdl-management' );
	$sub_tab    = 'settings';
}

// Edit / View lookup.
$edit_id  = isset( $_GET['edit'] ) ? strtolower( sanitize_key( wp_unslash( $_GET['edit'] ) ) ) : '';
$edit_prj = ( '' !== $edit_id && isset( $projects[ $edit_id ] ) ) ? $projects[ $edit_id ] : array();
if ( ! empty( $edit_prj ) ) {
	$sub_tab = 'add';
}

$view_id  = isset( $_GET['project_id'] ) ? strtolower( sanitize_key( wp_unslash( $_GET['project_id'] ) ) ) : '';
$view_prj = ( 'view' === $sub_tab && '' !== $view_id && isset( $projects[ $view_id ] ) ) ? $projects[ $view_id ] : array();
if ( 'view' === $sub_tab && empty( $view_prj ) ) {
	$sub_tab = 'all';
}

$get_p = static function ( $key, $default = '' ) {
	$v = get_option( 'vpdl_web_proj_' . $key, $default );
	return ( '' === $v || false === $v ) ? $default : (string) $v;
};

$stats_list = get_option( 'vpdl_web_proj_stats', array() );
if ( ! is_array( $stats_list ) || empty( $stats_list ) ) {
	$stats_list = array(
		array( 'label' => '£28M+', 'sub' => 'Delivered GDV' ),
		array( 'label' => '100%', 'sub' => 'Building Control Clearance' ),
		array( 'label' => '4 Regional Hubs', 'sub' => 'South Wales, Bristol, London, North' ),
		array( 'label' => 'RIBA 0–6', 'sub' => 'Full Lifecycle Coverage' ),
	);
}

$gallery_list = get_option( 'vpdl_web_proj_gallery', array() );
if ( ! is_array( $gallery_list ) || empty( $gallery_list ) ) {
	$gallery_list = array(
		array( 'image_url' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1600&q=85', 'tag' => 'Residential BIM', 'title' => 'Bentry Road Exterior Elevation', 'desc' => '3D Visualization & Glazing Layout' ),
	);
}

$hubs_list = get_option( 'vpdl_web_proj_hubs', array() );
if ( ! is_array( $hubs_list ) || empty( $hubs_list ) ) {
	$hubs_list = array(
		array( 'slug' => 'newport', 'name' => 'South Wales & Newport Hub', 'status' => 'Active Lead Hub', 'coverage' => 'Coverage: Newport, Cardiff, Caerphilly, Monmouthshire, Swansea' ),
		array( 'slug' => 'bristol', 'name' => 'Bristol & West of England Hub', 'status' => 'Active Live Sites', 'coverage' => 'Coverage: Clifton, Bedminster, Filton, Bath, North Somerset' ),
	);
}

$all_url      = add_query_arg( array( 'tab' => 'projects', 'sub' => 'all' ), $base_url );
$add_url      = add_query_arg( array( 'tab' => 'projects', 'sub' => 'add' ), $base_url );
$settings_url = add_query_arg( array( 'tab' => 'projects', 'sub' => 'settings' ), $base_url );
?>

<style>
	.vpdl-prj-topbar { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 18px; padding-bottom: 14px; border-bottom: 1px solid var(--vpdl-border-color); }
	.vpdl-prj-tabs { display: flex; gap: 8px; flex-wrap: wrap; }
	.vpdl-prj-tab { padding: 8px 15px; border-radius: 7px; font-size: 13px; font-weight: 700; text-decoration: none; color: var(--vpdl-text-muted); border: 1px solid var(--vpdl-border-color); display: inline-flex; align-items: center; gap: 6px; line-height: 1; }
	.vpdl-prj-tab:hover { color: #5C4D8C; border-color: #5C4D8C; }
	.vpdl-prj-tab.is-active { background: #5C4D8C !important; color: #ffffff !important; border-color: #5C4D8C !important; }
	.vpdl-prj-table-wrap { border: 1px solid var(--vpdl-border-color); border-top: 4px solid #D71920; border-radius: 10px; overflow-x: auto; background: var(--vpdl-card-bg); }
	.vpdl-prj-table { width: 100%; border-collapse: collapse; font-size: 13px; min-width: 760px; }
	.vpdl-prj-table thead th { background: #0B0B0D; color: #ffffff; padding: 12px 14px; text-align: left; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; white-space: nowrap; }
	.vpdl-prj-table tbody td { padding: 12px 14px; border-bottom: 1px solid var(--vpdl-border-color); vertical-align: middle; }
	.vpdl-prj-table tbody tr:last-child td { border-bottom: none; }
	.vpdl-prj-table tbody tr:nth-child(even) { background: rgba(148, 163, 184, 0.035); }
	.vpdl-prj-table tbody tr:hover { background: rgba(84, 130, 185, 0.05); }
	.vpdl-prj-thumb { width: 58px; height: 42px; object-fit: cover; border-radius: 6px; border: 1px solid var(--vpdl-border-color); display: block; }
	.vpdl-prj-actions { display: inline-flex; align-items: center; gap: 6px; white-space: nowrap; }
	.vpdl-prj-btn { font-size: 11.5px; font-weight: 700; text-decoration: none; padding: 6px 10px; border-radius: 6px; display: inline-flex; align-items: center; gap: 5px; border: 1px solid transparent; line-height: 1; }
	.vpdl-prj-btn-view { background: rgba(92, 77, 140, 0.12); color: #5C4D8C; border-color: rgba(92, 77, 140, 0.25); }
	.vpdl-prj-btn-view:hover { background: #5C4D8C; color: #fff; }
	.vpdl-prj-btn-edit { background: rgba(84, 130, 185, 0.14); color: #5482B9; border-color: rgba(84, 130, 185, 0.25); }
	.vpdl-prj-btn-edit:hover { background: #5482B9; color: #fff; }
	.vpdl-prj-btn-del { background: rgba(215, 25, 32, 0.10); color: #D71920; border-color: rgba(215, 25, 32, 0.25); }
	.vpdl-prj-btn-del:hover { background: #D71920; color: #fff; }
	.vpdl-prj-grid-3 { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 14px; margin-bottom: 14px; }
	.vpdl-prj-sec { border: 1px solid var(--vpdl-border-color); border-radius: 10px; padding: 18px 20px; margin-bottom: 18px; }
	.vpdl-prj-sec-hdr { display: flex; justify-content: space-between; align-items: center; gap: 10px; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 10px; margin-bottom: 14px; }
	.vpdl-prj-rep-row { border: 1px solid var(--vpdl-border-color); border-left: 3px solid #5C4D8C; border-radius: 8px; padding: 12px; margin-bottom: 10px; background: rgba(92, 77, 140, 0.025); }
	.vpdl-prj-btn-add { padding: 6px 12px; border-radius: 6px; background: #5482B9 !important; border: 1px solid #5482B9 !important; color: #fff !important; font-size: 12px; font-weight: 700; cursor: pointer; }
	.vpdl-prj-btn-rm { padding: 4px 10px; border-radius: 6px; background: rgba(215, 25, 32, 0.10) !important; border: 1px solid rgba(215, 25, 32, 0.30) !important; color: #D71920 !important; font-size: 11px; font-weight: 700; cursor: pointer; }
</style>

<?php if ( '' !== $notice_msg ) : ?>
	<div class="vpdl-web-notice" style="<?php echo ( 'error' === $notice_type ) ? 'border-left-color:#D71920;background:rgba(215,25,32,0.08);color:#D71920;' : ''; ?>">
		<?php echo esc_html( $notice_msg ); ?>
	</div>
<?php endif; ?>

<div class="vpdl-prj-topbar">
	<div class="vpdl-prj-tabs">
		<a href="<?php echo esc_url( $all_url ); ?>" class="vpdl-prj-tab <?php echo ( 'all' === $sub_tab ) ? 'is-active' : ''; ?>">
			<?php echo $prj_svg( 'list', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<span><?php printf( esc_html__( 'All Projects (%d)', 'vpdl-management' ), count( $projects ) ); ?></span>
		</a>
		<a href="<?php echo esc_url( $add_url ); ?>" class="vpdl-prj-tab <?php echo ( 'add' === $sub_tab ) ? 'is-active' : ''; ?>">
			<?php echo $prj_svg( ! empty( $edit_prj ) ? 'edit' : 'plus', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<span><?php echo ! empty( $edit_prj ) ? esc_html__( 'Edit Project', 'vpdl-management' ) : esc_html__( 'Add Project', 'vpdl-management' ); ?></span>
		</a>
		<a href="<?php echo esc_url( $settings_url ); ?>" class="vpdl-prj-tab <?php echo ( 'settings' === $sub_tab ) ? 'is-active' : ''; ?>">
			<?php echo $prj_svg( 'settings', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<span><?php esc_html_e( 'Page Settings & Repeaters', 'vpdl-management' ); ?></span>
		</a>
		<?php if ( 'view' === $sub_tab ) : ?>
			<span class="vpdl-prj-tab is-active">
				<?php echo $prj_svg( 'eye', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span><?php esc_html_e( 'View Project', 'vpdl-management' ); ?></span>
			</span>
		<?php endif; ?>
	</div>
</div>

<?php if ( 'all' === $sub_tab ) : ?>
	<!-- TAB 1: ALL PROJECTS TABLE -->
	<div class="vpdl-prj-table-wrap">
		<table class="vpdl-prj-table">
			<thead>
				<tr>
					<th style="width:76px;"><?php esc_html_e( 'Image', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Project Title', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Category', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Badge / Uplift', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Location', 'vpdl-management' ); ?></th>
					<th style="text-align:right;width:220px;"><?php esc_html_e( 'Actions', 'vpdl-management' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php if ( empty( $projects ) ) : ?>
					<tr><td colspan="6" style="text-align:center;padding:36px;color:var(--vpdl-text-muted);"><?php esc_html_e( 'No projects added yet. Click "Add Project" to create your first case study.', 'vpdl-management' ); ?></td></tr>
				<?php else : ?>
					<?php foreach ( $projects as $pid => $prj ) : ?>
						<?php
						$v_url = add_query_arg( array( 'tab' => 'projects', 'sub' => 'view', 'project_id' => $pid ), $base_url );
						$e_url = add_query_arg( array( 'tab' => 'projects', 'sub' => 'add', 'edit' => $pid ), $base_url );
						$d_url = wp_nonce_url( add_query_arg( array( 'tab' => 'projects', 'sub' => 'all', 'action' => 'delete', 'project_id' => $pid ), $base_url ), 'vpdl_delete_project_nonce' );
						$cat_k = (string) ( $prj['category'] ?? 'residential' );
						?>
						<tr>
							<td>
								<?php if ( ! empty( $prj['image_url'] ) ) : ?>
									<img src="<?php echo esc_url( (string) $prj['image_url'] ); ?>" alt="" class="vpdl-prj-thumb">
								<?php else : ?>
									<span style="font-size:11px;color:var(--vpdl-text-muted);">—</span>
								<?php endif; ?>
							</td>
							<td>
								<a href="<?php echo esc_url( $v_url ); ?>" style="font-weight:700;color:var(--vpdl-text-main);text-decoration:none;"><?php echo esc_html( (string) ( $prj['title'] ?? '' ) ); ?></a>
								<div style="font-size:11px;color:var(--vpdl-text-muted);font-family:monospace;"><?php echo esc_html( (string) ( $prj['slug'] ?? '' ) ); ?></div>
							</td>
							<td><span style="font-size:11px;font-weight:700;padding:3px 9px;border-radius:6px;background:rgba(84,130,185,0.12);color:#5482B9;"><?php echo esc_html( $categories[ $cat_k ] ?? $cat_k ); ?></span></td>
							<td>
								<strong><?php echo esc_html( (string) ( $prj['badge'] ?? '—' ) ); ?></strong>
								<?php if ( ! empty( $prj['uplift'] ) ) : ?>
									<div style="font-size:11px;color:#5C4D8C;font-weight:700;"><?php echo esc_html( (string) $prj['uplift'] ); ?></div>
								<?php endif; ?>
							</td>
							<td><?php echo esc_html( (string) ( $prj['location'] ?? '—' ) ); ?></td>
							<td style="text-align:right;">
								<div class="vpdl-prj-actions">
									<a href="<?php echo esc_url( $v_url ); ?>" class="vpdl-prj-btn vpdl-prj-btn-view"><?php echo $prj_svg( 'eye', 13 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php esc_html_e( 'View', 'vpdl-management' ); ?></span></a>
									<a href="<?php echo esc_url( $e_url ); ?>" class="vpdl-prj-btn vpdl-prj-btn-edit"><?php echo $prj_svg( 'edit', 13 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php esc_html_e( 'Edit', 'vpdl-management' ); ?></span></a>
									<a href="<?php echo esc_url( $d_url ); ?>" class="vpdl-prj-btn vpdl-prj-btn-del" onclick="return confirm('Delete this project?');"><?php echo $prj_svg( 'trash', 13 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php esc_html_e( 'Delete', 'vpdl-management' ); ?></span></a>
								</div>
							</td>
						</tr>
					<?php endforeach; ?>
				<?php endif; ?>
			</tbody>
		</table>
	</div>

<?php elseif ( 'view' === $sub_tab && ! empty( $view_prj ) ) : ?>
	<!-- TAB 2: VIEW PROJECT DETAILS -->
	<?php
	$vid   = (string) ( $view_prj['id'] ?? $view_id );
	$e_url = add_query_arg( array( 'tab' => 'projects', 'sub' => 'add', 'edit' => $vid ), $base_url );
	$d_url = wp_nonce_url( add_query_arg( array( 'tab' => 'projects', 'sub' => 'all', 'action' => 'delete', 'project_id' => $vid ), $base_url ), 'vpdl_delete_project_nonce' );
	?>
	<div style="border:1px solid var(--vpdl-border-color);border-top:4px solid #5C4D8C;border-radius:12px;padding:24px;">
		<div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:14px;padding-bottom:16px;border-bottom:1px solid var(--vpdl-border-color);margin-bottom:18px;">
			<div>
				<span style="font-size:11px;font-weight:800;color:#5C4D8C;text-transform:uppercase;"><?php echo esc_html( (string) ( $view_prj['badge'] ?? '' ) ); ?></span>
				<h3 style="margin:4px 0;font-size:20px;font-weight:800;"><?php echo esc_html( (string) ( $view_prj['title'] ?? '' ) ); ?></h3>
				<div style="font-size:12px;color:var(--vpdl-text-muted);font-family:monospace;"><?php echo esc_html( (string) ( $view_prj['slug'] ?? '' ) ); ?> · <?php echo esc_html( (string) ( $view_prj['location'] ?? '' ) ); ?></div>
			</div>
			<div class="vpdl-prj-actions">
				<a href="<?php echo esc_url( $all_url ); ?>" class="vpdl-prj-tab"><?php echo $prj_svg( 'back', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php esc_html_e( 'Back', 'vpdl-management' ); ?></span></a>
				<a href="<?php echo esc_url( $e_url ); ?>" class="vpdl-prj-btn vpdl-prj-btn-edit" style="padding:8px 14px;"><?php echo $prj_svg( 'edit', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php esc_html_e( 'Edit', 'vpdl-management' ); ?></span></a>
				<a href="<?php echo esc_url( $d_url ); ?>" class="vpdl-prj-btn vpdl-prj-btn-del" style="padding:8px 14px;" onclick="return confirm('Delete this project?');"><?php echo $prj_svg( 'trash', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php esc_html_e( 'Delete', 'vpdl-management' ); ?></span></a>
			</div>
		</div>
		<?php if ( ! empty( $view_prj['image_url'] ) ) : ?>
			<img src="<?php echo esc_url( (string) $view_prj['image_url'] ); ?>" alt="<?php echo esc_attr( (string) ( $view_prj['image_alt'] ?? '' ) ); ?>" style="width:100%;max-height:320px;object-fit:cover;border-radius:10px;margin-bottom:18px;border:1px solid var(--vpdl-border-color);">
		<?php endif; ?>
		<div class="vpdl-prj-grid-3">
			<div><small style="color:var(--vpdl-text-muted);font-weight:700;"><?php esc_html_e( 'CATEGORY', 'vpdl-management' ); ?></small><div style="font-weight:700;"><?php echo esc_html( $categories[ $view_prj['category'] ?? '' ] ?? '—' ); ?></div></div>
			<div><small style="color:var(--vpdl-text-muted);font-weight:700;"><?php esc_html_e( 'UPLIFT / METRIC', 'vpdl-management' ); ?></small><div style="font-weight:700;"><?php echo esc_html( (string) ( $view_prj['uplift'] ?? '—' ) ); ?></div></div>
			<div><small style="color:var(--vpdl-text-muted);font-weight:700;"><?php esc_html_e( 'DISCIPLINE LINE', 'vpdl-management' ); ?></small><div style="font-weight:700;"><?php echo esc_html( (string) ( $view_prj['discipline'] ?? '—' ) ); ?></div></div>
		</div>
		<p style="font-size:13.5px;line-height:1.65;margin:14px 0 0 0;"><?php echo nl2br( esc_html( (string) ( $view_prj['short_desc'] ?? '' ) ) ); ?></p>
	</div>

<?php elseif ( 'add' === $sub_tab ) : ?>
	<!-- TAB 3: ADD / EDIT PROJECT FORM -->
	<form method="POST" action="<?php echo esc_url( $add_url ); ?>">
		<?php wp_nonce_field( 'vpdl_project_save_action', 'vpdl_project_nonce' ); ?>
		<input type="hidden" name="vpdl_project_save" value="1">
		<input type="hidden" name="project_id" value="<?php echo esc_attr( (string) ( $edit_prj['id'] ?? '' ) ); ?>">

		<h3 style="margin:0 0 18px 0;font-size:16px;font-weight:800;"><?php echo ! empty( $edit_prj ) ? esc_html__( 'Edit Project Case Study', 'vpdl-management' ) : esc_html__( 'Add New Project Case Study', 'vpdl-management' ); ?></h3>
		<div class="vpdl-prj-grid-3">
			<div class="vpdl-web-field"><label><?php esc_html_e( 'Project Title *', 'vpdl-management' ); ?></label><input type="text" name="title" required value="<?php echo esc_attr( (string) ( $edit_prj['title'] ?? '' ) ); ?>" placeholder="House Extension & Garden Integration"></div>
			<div class="vpdl-web-field"><label><?php esc_html_e( 'Case Study Slug / ID', 'vpdl-management' ); ?></label><input type="text" name="slug" value="<?php echo esc_attr( (string) ( $edit_prj['slug'] ?? '' ) ); ?>" placeholder="bentry-road"></div>
			<div class="vpdl-web-field">
				<label><?php esc_html_e( 'Category', 'vpdl-management' ); ?></label>
				<select name="category" style="width:100%;padding:9px 12px;">
					<?php foreach ( $categories as $ck => $cl ) : ?>
						<option value="<?php echo esc_attr( $ck ); ?>" <?php selected( ( $edit_prj['category'] ?? 'residential' ), $ck ); ?>><?php echo esc_html( $cl ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="vpdl-web-field"><label><?php esc_html_e( 'Badge Label', 'vpdl-management' ); ?></label><input type="text" name="badge" value="<?php echo esc_attr( (string) ( $edit_prj['badge'] ?? '' ) ); ?>" placeholder="Residential Extension"></div>
			<div class="vpdl-web-field"><label><?php esc_html_e( 'Uplift / Key Metric', 'vpdl-management' ); ?></label><input type="text" name="uplift" value="<?php echo esc_attr( (string) ( $edit_prj['uplift'] ?? '' ) ); ?>" placeholder="+60% Footprint"></div>
			<div class="vpdl-web-field"><label><?php esc_html_e( 'Location', 'vpdl-management' ); ?></label><input type="text" name="location" value="<?php echo esc_attr( (string) ( $edit_prj['location'] ?? '' ) ); ?>" placeholder="Bentry Road, UK"></div>
		</div>
		<div class="vpdl-web-field"><label><?php esc_html_e( 'Discipline Line', 'vpdl-management' ); ?></label><input type="text" name="discipline" value="<?php echo esc_attr( (string) ( $edit_prj['discipline'] ?? '' ) ); ?>" placeholder="RIBA Stage 4 · Building Control Sign-Off"></div>
		<div class="vpdl-web-grid-2">
			<div class="vpdl-web-field"><label><?php esc_html_e( 'Cover Image URL', 'vpdl-management' ); ?></label><input type="url" name="image_url" value="<?php echo esc_attr( (string) ( $edit_prj['image_url'] ?? '' ) ); ?>" placeholder="https://..."></div>
			<div class="vpdl-web-field"><label><?php esc_html_e( 'Image Alt Text', 'vpdl-management' ); ?></label><input type="text" name="image_alt" value="<?php echo esc_attr( (string) ( $edit_prj['image_alt'] ?? '' ) ); ?>"></div>
		</div>
		<div class="vpdl-web-field"><label><?php esc_html_e( 'Short Description', 'vpdl-management' ); ?></label><textarea name="short_desc" rows="3"><?php echo esc_textarea( (string) ( $edit_prj['short_desc'] ?? '' ) ); ?></textarea></div>

		<div style="display:flex;justify-content:space-between;padding-top:12px;border-top:1px solid var(--vpdl-border-color);">
			<a href="<?php echo esc_url( $all_url ); ?>" class="vpdl-prj-tab"><?php echo $prj_svg( 'back', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php esc_html_e( 'Cancel', 'vpdl-management' ); ?></span></a>
			<button type="submit" class="vpdl-web-btn-save"><?php echo $prj_svg( 'save', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo ! empty( $edit_prj ) ? esc_html__( 'Update Project', 'vpdl-management' ) : esc_html__( 'Save Project', 'vpdl-management' ); ?></span></button>
		</div>
	</form>

<?php else : ?>
	<!-- TAB 4: PAGE SETTINGS & REPEATERS (Hero, Stats, Gallery, Regional Hubs, Footer) -->
	<form method="POST" action="<?php echo esc_url( $settings_url ); ?>" id="vpdlProjSettingsForm">
		<?php wp_nonce_field( 'vpdl_proj_settings_action', 'vpdl_proj_settings_nonce' ); ?>
		<input type="hidden" name="vpdl_proj_settings_save" value="1">

		<div class="vpdl-prj-sec">
			<div class="vpdl-prj-sec-hdr"><div class="vpdl-web-kicker" style="margin:0;"><?php esc_html_e( '1. HERO HEADER & MAP SETTINGS', 'vpdl-management' ); ?></div></div>
			<div class="vpdl-web-grid-2">
				<div class="vpdl-web-field"><label><?php esc_html_e( 'Hero Kicker Pill', 'vpdl-management' ); ?></label><input type="text" name="vpdl_proj[hero_kicker]" value="<?php echo esc_attr( $get_p( 'hero_kicker', 'Multidisciplinary Project Delivery' ) ); ?>"></div>
				<div class="vpdl-web-field"><label><?php esc_html_e( 'Hero Heading (span allowed)', 'vpdl-management' ); ?></label><input type="text" name="vpdl_proj[hero_title]" value="<?php echo esc_attr( $get_p( 'hero_title', 'PROJECTS SHAPED <span class="vpdl-highlight-brand">WITH RIGOUR.</span>' ) ); ?>"></div>
			</div>
			<div class="vpdl-web-field"><label><?php esc_html_e( 'Hero Lead Description', 'vpdl-management' ); ?></label><textarea name="vpdl_proj[hero_lead]" rows="2"><?php echo esc_textarea( $get_p( 'hero_lead', 'From complex residential alterations and high-density commercial conversions to industrial warehouses and high-yield property investment portfolios.' ) ); ?></textarea></div>
			<div class="vpdl-web-field"><label><?php esc_html_e( 'Google Maps Embed URL', 'vpdl-management' ); ?></label><input type="url" name="vpdl_proj[map_embed_url]" value="<?php echo esc_attr( $get_p( 'map_embed_url', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d158858.4734005888!2d-3.0805569!3d51.5877429!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4871e44fefb4d7f5%3A0x6b9d62d2948bc8c4!2sNewport%2C%20UK!5e0!3m2!1sen!2suk!4v1710000000000!5m2!1sen!2suk' ) ); ?>"></div>
		</div>

		<div class="vpdl-prj-sec">
			<div class="vpdl-prj-sec-hdr">
				<div class="vpdl-web-kicker" style="margin:0;"><?php esc_html_e( '2. HERO STATS BAND (REPEATER)', 'vpdl-management' ); ?></div>
				<button type="button" class="vpdl-prj-btn-add" data-add-prj-rep="stats">+ <?php esc_html_e( 'Add Stat', 'vpdl-management' ); ?></button>
			</div>
			<div id="vpdlPrjRepStats">
				<?php foreach ( $stats_list as $i => $st ) : ?>
					<div class="vpdl-prj-rep-row">
						<div style="display:flex;justify-content:flex-end;margin-bottom:6px;"><button type="button" class="vpdl-prj-btn-rm"><?php esc_html_e( 'Remove', 'vpdl-management' ); ?></button></div>
						<div class="vpdl-web-grid-2" style="margin-bottom:0;">
							<div class="vpdl-web-field" style="margin-bottom:0;"><label><?php esc_html_e( 'Stat Value', 'vpdl-management' ); ?></label><input type="text" name="vpdl_proj_stats[<?php echo (int) $i; ?>][label]" value="<?php echo esc_attr( (string) ( $st['label'] ?? '' ) ); ?>"></div>
							<div class="vpdl-web-field" style="margin-bottom:0;"><label><?php esc_html_e( 'Stat Caption', 'vpdl-management' ); ?></label><input type="text" name="vpdl_proj_stats[<?php echo (int) $i; ?>][sub]" value="<?php echo esc_attr( (string) ( $st['sub'] ?? '' ) ); ?>"></div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>

		<div class="vpdl-prj-sec">
			<div class="vpdl-prj-sec-hdr">
				<div class="vpdl-web-kicker" style="margin:0;"><?php esc_html_e( '3. VISUAL GALLERY PLATES (REPEATER)', 'vpdl-management' ); ?></div>
				<button type="button" class="vpdl-prj-btn-add" data-add-prj-rep="gallery">+ <?php esc_html_e( 'Add Gallery Image', 'vpdl-management' ); ?></button>
			</div>
			<div id="vpdlPrjRepGallery">
				<?php foreach ( $gallery_list as $i => $gl ) : ?>
					<div class="vpdl-prj-rep-row">
						<div style="display:flex;justify-content:flex-end;margin-bottom:6px;"><button type="button" class="vpdl-prj-btn-rm"><?php esc_html_e( 'Remove', 'vpdl-management' ); ?></button></div>
						<div class="vpdl-prj-grid-3" style="margin-bottom:0;">
							<div class="vpdl-web-field" style="margin-bottom:0;"><label><?php esc_html_e( 'Image URL', 'vpdl-management' ); ?></label><input type="url" name="vpdl_proj_gallery[<?php echo (int) $i; ?>][image_url]" value="<?php echo esc_attr( (string) ( $gl['image_url'] ?? '' ) ); ?>"></div>
							<div class="vpdl-web-field" style="margin-bottom:0;"><label><?php esc_html_e( 'Tag', 'vpdl-management' ); ?></label><input type="text" name="vpdl_proj_gallery[<?php echo (int) $i; ?>][tag]" value="<?php echo esc_attr( (string) ( $gl['tag'] ?? '' ) ); ?>"></div>
							<div class="vpdl-web-field" style="margin-bottom:0;"><label><?php esc_html_e( 'Title', 'vpdl-management' ); ?></label><input type="text" name="vpdl_proj_gallery[<?php echo (int) $i; ?>][title]" value="<?php echo esc_attr( (string) ( $gl['title'] ?? '' ) ); ?>"></div>
							<div class="vpdl-web-field" style="margin-bottom:0;"><label><?php esc_html_e( 'Caption / Subtitle', 'vpdl-management' ); ?></label><input type="text" name="vpdl_proj_gallery[<?php echo (int) $i; ?>][desc]" value="<?php echo esc_attr( (string) ( $gl['desc'] ?? '' ) ); ?>"></div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>

		<div class="vpdl-prj-sec">
			<div class="vpdl-prj-sec-hdr">
				<div class="vpdl-web-kicker" style="margin:0;"><?php esc_html_e( '4. REGIONAL COVERAGE HUBS (REPEATER)', 'vpdl-management' ); ?></div>
				<button type="button" class="vpdl-prj-btn-add" data-add-prj-rep="hubs">+ <?php esc_html_e( 'Add Hub', 'vpdl-management' ); ?></button>
			</div>
			<div id="vpdlPrjRepHubs">
				<?php foreach ( $hubs_list as $i => $hb ) : ?>
					<div class="vpdl-prj-rep-row">
						<div style="display:flex;justify-content:flex-end;margin-bottom:6px;"><button type="button" class="vpdl-prj-btn-rm"><?php esc_html_e( 'Remove', 'vpdl-management' ); ?></button></div>
						<div class="vpdl-prj-grid-3" style="margin-bottom:0;">
							<div class="vpdl-web-field" style="margin-bottom:0;"><label><?php esc_html_e( 'Hub Slug', 'vpdl-management' ); ?></label><input type="text" name="vpdl_proj_hubs[<?php echo (int) $i; ?>][slug]" value="<?php echo esc_attr( (string) ( $hb['slug'] ?? '' ) ); ?>"></div>
							<div class="vpdl-web-field" style="margin-bottom:0;"><label><?php esc_html_e( 'Hub Name', 'vpdl-management' ); ?></label><input type="text" name="vpdl_proj_hubs[<?php echo (int) $i; ?>][name]" value="<?php echo esc_attr( (string) ( $hb['name'] ?? '' ) ); ?>"></div>
							<div class="vpdl-web-field" style="margin-bottom:0;"><label><?php esc_html_e( 'Status Badge', 'vpdl-management' ); ?></label><input type="text" name="vpdl_proj_hubs[<?php echo (int) $i; ?>][status]" value="<?php echo esc_attr( (string) ( $hb['status'] ?? '' ) ); ?>"></div>
							<div class="vpdl-web-field" style="margin-bottom:0;"><label><?php esc_html_e( 'Coverage Text', 'vpdl-management' ); ?></label><input type="text" name="vpdl_proj_hubs[<?php echo (int) $i; ?>][coverage]" value="<?php echo esc_attr( (string) ( $hb['coverage'] ?? '' ) ); ?>"></div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>

		<div style="display:flex;justify-content:flex-end;padding-top:12px;border-top:1px solid var(--vpdl-border-color);">
			<button type="submit" class="vpdl-web-btn-save"><?php echo $prj_svg( 'save', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php esc_html_e( 'Save Projects Page Settings', 'vpdl-management' ); ?></span></button>
		</div>
	</form>

	<script>
	(function() {
		var form = document.getElementById('vpdlProjSettingsForm');
		if (!form) return;
		var uid = 1000;
		form.addEventListener('click', function(e) {
			var add = e.target.closest('[data-add-prj-rep]');
			if (add) {
				uid += 1;
				var t = add.getAttribute('data-add-prj-rep');
				if (t === 'stats') {
					document.getElementById('vpdlPrjRepStats').insertAdjacentHTML('beforeend',
						'<div class="vpdl-prj-rep-row"><div style="display:flex;justify-content:flex-end;margin-bottom:6px;"><button type="button" class="vpdl-prj-btn-rm">Remove</button></div><div class="vpdl-web-grid-2" style="margin-bottom:0;"><div class="vpdl-web-field" style="margin-bottom:0;"><label>Stat Value</label><input type="text" name="vpdl_proj_stats[' + uid + '][label]"></div><div class="vpdl-web-field" style="margin-bottom:0;"><label>Stat Caption</label><input type="text" name="vpdl_proj_stats[' + uid + '][sub]"></div></div></div>'
					);
				} else if (t === 'gallery') {
					document.getElementById('vpdlPrjRepGallery').insertAdjacentHTML('beforeend',
						'<div class="vpdl-prj-rep-row"><div style="display:flex;justify-content:flex-end;margin-bottom:6px;"><button type="button" class="vpdl-prj-btn-rm">Remove</button></div><div class="vpdl-prj-grid-3" style="margin-bottom:0;"><div class="vpdl-web-field" style="margin-bottom:0;"><label>Image URL</label><input type="url" name="vpdl_proj_gallery[' + uid + '][image_url]"></div><div class="vpdl-web-field" style="margin-bottom:0;"><label>Tag</label><input type="text" name="vpdl_proj_gallery[' + uid + '][tag]"></div><div class="vpdl-web-field" style="margin-bottom:0;"><label>Title</label><input type="text" name="vpdl_proj_gallery[' + uid + '][title]"></div><div class="vpdl-web-field" style="margin-bottom:0;"><label>Caption / Subtitle</label><input type="text" name="vpdl_proj_gallery[' + uid + '][desc]"></div></div></div>'
					);
				} else if (t === 'hubs') {
					document.getElementById('vpdlPrjRepHubs').insertAdjacentHTML('beforeend',
						'<div class="vpdl-prj-rep-row"><div style="display:flex;justify-content:flex-end;margin-bottom:6px;"><button type="button" class="vpdl-prj-btn-rm">Remove</button></div><div class="vpdl-prj-grid-3" style="margin-bottom:0;"><div class="vpdl-web-field" style="margin-bottom:0;"><label>Hub Slug</label><input type="text" name="vpdl_proj_hubs[' + uid + '][slug]"></div><div class="vpdl-web-field" style="margin-bottom:0;"><label>Hub Name</label><input type="text" name="vpdl_proj_hubs[' + uid + '][name]"></div><div class="vpdl-web-field" style="margin-bottom:0;"><label>Status Badge</label><input type="text" name="vpdl_proj_hubs[' + uid + '][status]"></div><div class="vpdl-web-field" style="margin-bottom:0;"><label>Coverage Text</label><input type="text" name="vpdl_proj_hubs[' + uid + '][coverage]"></div></div></div>'
					);
				}
				return;
			}
			var rm = e.target.closest('.vpdl-prj-btn-rm');
			if (rm) {
				var row = rm.closest('.vpdl-prj-rep-row');
				if (row) row.remove();
			}
		});
	})();
	</script>
<?php endif; ?>