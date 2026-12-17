<?php
/**
 * Website Sub-Page 3: Careers Management (All / View / Add-Edit Tabs with SVG Icons)
 * File: views/website/page-careers.php
 *
 * @package VPDLManagement
 * @version 2.2.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! current_user_can( 'manage_options' ) ) {
	wp_die( esc_html__( 'Access Denied.', 'vpdl-management' ), 403 );
}

$base_url = isset( $base_url ) ? (string) $base_url : admin_url( 'admin.php?page=vpdl&view=website' );
$sub_tab  = isset( $_GET['sub'] ) ? sanitize_key( wp_unslash( $_GET['sub'] ) ) : 'all';
if ( ! in_array( $sub_tab, array( 'all', 'add', 'view' ), true ) ) {
	$sub_tab = 'all';
}

$careers = get_option( 'vpdl_web_careers_list', array() );
if ( ! is_array( $careers ) ) {
	$careers = array();
}

// Normalize keys to lowercase so older mixed-case IDs also match sanitize_key().
$normalized_careers = array();
$needs_key_sync     = false;
foreach ( $careers as $raw_k => $raw_item ) {
	if ( ! is_array( $raw_item ) ) {
		continue;
	}
	$clean_k = strtolower( sanitize_key( (string) $raw_k ) );
	if ( '' === $clean_k ) {
		continue;
	}
	if ( $clean_k !== (string) $raw_k || ( $raw_item['id'] ?? '' ) !== $clean_k ) {
		$needs_key_sync = true;
	}
	$raw_item['id']                 = $clean_k;
	$normalized_careers[ $clean_k ] = $raw_item;
}
if ( $needs_key_sync ) {
	update_option( 'vpdl_web_careers_list', $normalized_careers );
}
$careers = $normalized_careers;

// Inline SVG Icon Helper (standalone, no external dependency).
$car_svg = static function ( $name, $size = 14 ) {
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
		case 'back':
			return '<svg viewBox="0 0 24 24" width="' . $s . '" height="' . $s . '" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>';
		case 'save':
			return '<svg viewBox="0 0 24 24" width="' . $s . '" height="' . $s . '" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>';
		default:
			return '';
	}
};

$notice_msg  = '';
$notice_type = 'success';

// Handle Delete Action.
if ( isset( $_GET['action'], $_GET['job_id'], $_GET['_wpnonce'] ) && 'delete' === sanitize_key( wp_unslash( $_GET['action'] ) ) ) {
	if ( wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'vpdl_delete_career_nonce' ) ) {
		$del_id = strtolower( sanitize_key( wp_unslash( $_GET['job_id'] ) ) );
		if ( isset( $careers[ $del_id ] ) ) {
			unset( $careers[ $del_id ] );
			update_option( 'vpdl_web_careers_list', $careers );
			$notice_msg = __( 'Career position deleted successfully.', 'vpdl-management' );
			$sub_tab    = 'all';
		}
	}
}

// Handle Add / Edit Save Action.
if ( isset( $_POST['vpdl_career_save'] ) && isset( $_POST['vpdl_career_nonce'] ) ) {
	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['vpdl_career_nonce'] ) ), 'vpdl_career_save_action' ) ) {
		wp_die( esc_html__( 'Security verification failed. Please try again.', 'vpdl-management' ), 403 );
	}

	$raw_id = isset( $_POST['job_id'] ) ? strtolower( sanitize_key( wp_unslash( $_POST['job_id'] ) ) ) : '';
	$job_id = ( '' !== $raw_id && isset( $careers[ $raw_id ] ) )
		? $raw_id
		: 'job_' . strtolower( wp_generate_password( 6, false, false ) );

	$title = isset( $_POST['title'] ) ? sanitize_text_field( wp_unslash( $_POST['title'] ) ) : '';
	if ( '' === $title ) {
		$notice_msg  = __( 'Position Title is required.', 'vpdl-management' );
		$notice_type = 'error';
		$sub_tab     = 'add';
	} else {
		$slug_input = isset( $_POST['slug'] ) ? sanitize_title( wp_unslash( $_POST['slug'] ) ) : '';
		$slug       = '' !== $slug_input ? $slug_input : sanitize_title( $title );
		$tag_color  = isset( $_POST['tag_color'] ) ? sanitize_key( wp_unslash( $_POST['tag_color'] ) ) : 'blue';
		if ( ! in_array( $tag_color, array( 'blue', 'red', 'purple' ), true ) ) {
			$tag_color = 'blue';
		}

		$careers[ $job_id ] = array(
			'id'              => $job_id,
			'code'            => isset( $_POST['code'] ) ? sanitize_text_field( wp_unslash( $_POST['code'] ) ) : '',
			'slug'            => $slug,
			'title'           => $title,
			'discipline'      => isset( $_POST['discipline'] ) ? sanitize_text_field( wp_unslash( $_POST['discipline'] ) ) : '',
			'tag_color'       => $tag_color,
			'status'          => isset( $_POST['status'] ) ? sanitize_text_field( wp_unslash( $_POST['status'] ) ) : 'Open',
			'location'        => isset( $_POST['location'] ) ? sanitize_text_field( wp_unslash( $_POST['location'] ) ) : '',
			'employment_type' => isset( $_POST['employment_type'] ) ? sanitize_text_field( wp_unslash( $_POST['employment_type'] ) ) : 'Full-Time',
			'experience'      => isset( $_POST['experience'] ) ? sanitize_text_field( wp_unslash( $_POST['experience'] ) ) : '',
			'salary'          => isset( $_POST['salary'] ) ? sanitize_text_field( wp_unslash( $_POST['salary'] ) ) : '',
			'salary_min'      => isset( $_POST['salary_min'] ) ? absint( $_POST['salary_min'] ) : 0,
			'salary_max'      => isset( $_POST['salary_max'] ) ? absint( $_POST['salary_max'] ) : 0,
			'short_desc'      => isset( $_POST['short_desc'] ) ? sanitize_textarea_field( wp_unslash( $_POST['short_desc'] ) ) : '',
			'tags'            => isset( $_POST['tags'] ) ? sanitize_text_field( wp_unslash( $_POST['tags'] ) ) : '',
		);

		update_option( 'vpdl_web_careers_list', $careers );
		$notice_msg = ( '' !== $raw_id )
			? __( 'Career position updated successfully.', 'vpdl-management' )
			: __( 'New career position added successfully.', 'vpdl-management' );
		$sub_tab    = 'all';
	}
}

// Determine Edit / View record.
$edit_id  = isset( $_GET['edit'] ) ? strtolower( sanitize_key( wp_unslash( $_GET['edit'] ) ) ) : '';
$edit_job = ( '' !== $edit_id && isset( $careers[ $edit_id ] ) ) ? $careers[ $edit_id ] : array();
if ( ! empty( $edit_job ) ) {
	$sub_tab = 'add';
}

$view_id  = isset( $_GET['job_id'] ) ? strtolower( sanitize_key( wp_unslash( $_GET['job_id'] ) ) ) : '';
$view_job = ( 'view' === $sub_tab && '' !== $view_id && isset( $careers[ $view_id ] ) ) ? $careers[ $view_id ] : array();
if ( 'view' === $sub_tab && empty( $view_job ) ) {
	$sub_tab = 'all';
}

$all_url = add_query_arg( array( 'tab' => 'careers', 'sub' => 'all' ), $base_url );
$add_url = add_query_arg( array( 'tab' => 'careers', 'sub' => 'add' ), $base_url );
?>

<style>
	.vpdl-car-topbar {
		display: flex;
		justify-content: space-between;
		align-items: center;
		flex-wrap: wrap;
		gap: 12px;
		margin-bottom: 18px;
		padding-bottom: 14px;
		border-bottom: 1px solid var(--vpdl-border-color);
	}
	.vpdl-subtabs {
		display: flex;
		gap: 8px;
		flex-wrap: wrap;
	}
	.vpdl-subtab {
		padding: 8px 15px;
		border-radius: 7px;
		font-size: 13px;
		font-weight: 700;
		text-decoration: none;
		color: var(--vpdl-text-muted);
		background: transparent;
		border: 1px solid var(--vpdl-border-color);
		transition: all 0.15s ease;
		display: inline-flex;
		align-items: center;
		gap: 6px;
		line-height: 1;
	}
	.vpdl-subtab:hover {
		color: #5C4D8C;
		border-color: #5C4D8C;
	}
	.vpdl-subtab.is-active {
		background: #5C4D8C !important;
		color: #ffffff !important;
		border-color: #5C4D8C !important;
	}
	.vpdl-car-table-wrap {
		border: 1px solid var(--vpdl-border-color);
		border-top: 4px solid #D71920;
		border-radius: 10px;
		overflow-x: auto;
		background: var(--vpdl-card-bg);
	}
	.vpdl-car-table {
		width: 100%;
		border-collapse: collapse;
		font-size: 13px;
		min-width: 760px;
	}
	.vpdl-car-table thead th {
		background: #0B0B0D;
		color: #ffffff;
		padding: 12px 14px;
		text-align: left;
		font-size: 11px;
		font-weight: 700;
		text-transform: uppercase;
		letter-spacing: 0.5px;
		white-space: nowrap;
	}
	.vpdl-car-table tbody td {
		padding: 13px 14px;
		border-bottom: 1px solid var(--vpdl-border-color);
		vertical-align: middle;
		color: var(--vpdl-text-main);
	}
	.vpdl-car-table tbody tr:last-child td {
		border-bottom: none;
	}
	.vpdl-car-table tbody tr:nth-child(even) {
		background: rgba(148, 163, 184, 0.035);
	}
	.vpdl-car-table tbody tr:hover {
		background: rgba(84, 130, 185, 0.05);
	}
	.vpdl-car-badge {
		display: inline-block;
		padding: 3px 10px;
		border-radius: 6px;
		font-size: 11px;
		font-weight: 700;
		white-space: nowrap;
	}
	.vpdl-car-badge-blue { background: rgba(84, 130, 185, 0.14); color: #5482B9; }
	.vpdl-car-badge-red { background: rgba(215, 25, 32, 0.12); color: #D71920; }
	.vpdl-car-badge-purple { background: rgba(92, 77, 140, 0.14); color: #5C4D8C; }
	.vpdl-car-status {
		display: inline-block;
		padding: 3px 9px;
		border-radius: 999px;
		font-size: 11px;
		font-weight: 700;
		background: rgba(84, 130, 185, 0.12);
		color: var(--vpdl-text-main);
		border: 1px solid rgba(84, 130, 185, 0.25);
	}
	.vpdl-car-actions {
		display: inline-flex;
		align-items: center;
		gap: 6px;
		white-space: nowrap;
	}
	.vpdl-car-action-link {
		font-size: 11.5px;
		font-weight: 700;
		text-decoration: none;
		padding: 6px 10px;
		border-radius: 6px;
		display: inline-flex;
		align-items: center;
		gap: 5px;
		border: 1px solid transparent;
		line-height: 1;
	}
	.vpdl-car-btn-view { background: rgba(92, 77, 140, 0.12); color: #5C4D8C; border-color: rgba(92, 77, 140, 0.25); }
	.vpdl-car-btn-view:hover { background: #5C4D8C; color: #ffffff; }
	.vpdl-car-btn-edit { background: rgba(84, 130, 185, 0.14); color: #5482B9; border-color: rgba(84, 130, 185, 0.25); }
	.vpdl-car-btn-edit:hover { background: #5482B9; color: #ffffff; }
	.vpdl-car-btn-del { background: rgba(215, 25, 32, 0.10); color: #D71920; border-color: rgba(215, 25, 32, 0.25); }
	.vpdl-car-btn-del:hover { background: #D71920; color: #ffffff; }
	.vpdl-car-grid-3 {
		display: grid;
		grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
		gap: 16px;
		margin-bottom: 16px;
	}
	.vpdl-car-dossier {
		border: 1px solid var(--vpdl-border-color);
		border-top: 4px solid #5C4D8C;
		border-radius: 12px;
		padding: 26px 28px;
		background: var(--vpdl-card-bg);
	}
	.vpdl-car-dossier-hdr {
		display: flex;
		justify-content: space-between;
		align-items: flex-start;
		flex-wrap: wrap;
		gap: 14px;
		padding-bottom: 18px;
		border-bottom: 1px solid var(--vpdl-border-color);
		margin-bottom: 20px;
	}
	.vpdl-car-meta-grid {
		display: grid;
		grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
		gap: 14px;
		margin-bottom: 22px;
	}
	.vpdl-car-meta-box {
		padding: 12px 14px;
		border-radius: 8px;
		border: 1px solid var(--vpdl-border-color);
		background: rgba(148, 163, 184, 0.04);
	}
	.vpdl-car-meta-box small {
		display: block;
		font-size: 10.5px;
		font-weight: 800;
		text-transform: uppercase;
		color: var(--vpdl-text-muted);
		letter-spacing: 0.4px;
		margin-bottom: 4px;
	}
	.vpdl-car-meta-box strong {
		font-size: 13.5px;
		color: var(--vpdl-text-main);
	}
	.vpdl-car-tag-chip {
		display: inline-block;
		padding: 4px 10px;
		border-radius: 6px;
		font-size: 12px;
		font-weight: 600;
		background: rgba(84, 130, 185, 0.10);
		color: #5482B9;
		border: 1px solid rgba(84, 130, 185, 0.22);
		margin: 0 6px 6px 0;
	}
</style>

<?php if ( '' !== $notice_msg ) : ?>
	<div class="vpdl-web-notice" style="<?php echo ( 'error' === $notice_type ) ? 'border-left-color: #D71920; background: rgba(215, 25, 32, 0.08); color: #D71920;' : ''; ?>">
		<?php echo esc_html( $notice_msg ); ?>
	</div>
<?php endif; ?>

<!-- Top Sub-Tabs Bar -->
<div class="vpdl-car-topbar">
	<div class="vpdl-subtabs">
		<a href="<?php echo esc_url( $all_url ); ?>" class="vpdl-subtab <?php echo ( 'all' === $sub_tab ) ? 'is-active' : ''; ?>">
			<?php echo $car_svg( 'list', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<span>
				<?php
				printf(
					/* translators: %d: number of listed careers */
					esc_html__( 'All Careers (%d)', 'vpdl-management' ),
					count( $careers )
				);
				?>
			</span>
		</a>
		<a href="<?php echo esc_url( $add_url ); ?>" class="vpdl-subtab <?php echo ( 'add' === $sub_tab ) ? 'is-active' : ''; ?>">
			<?php echo $car_svg( ! empty( $edit_job ) ? 'edit' : 'plus', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<span><?php echo ! empty( $edit_job ) ? esc_html__( 'Edit Career', 'vpdl-management' ) : esc_html__( 'Add Career', 'vpdl-management' ); ?></span>
		</a>
		<?php if ( 'view' === $sub_tab ) : ?>
			<span class="vpdl-subtab is-active">
				<?php echo $car_svg( 'eye', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span><?php esc_html_e( 'View Position', 'vpdl-management' ); ?></span>
			</span>
		<?php endif; ?>
	</div>
</div>

<?php if ( 'all' === $sub_tab ) : ?>
	<!-- TAB 1: ALL CAREERS TABLE -->
	<div class="vpdl-car-table-wrap">
		<table class="vpdl-car-table">
			<thead>
				<tr>
					<th style="width: 110px;"><?php esc_html_e( 'Code', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Position Title', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Discipline', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Location', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Type', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Salary', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Status', 'vpdl-management' ); ?></th>
					<th style="text-align: right; width: 220px;"><?php esc_html_e( 'Actions', 'vpdl-management' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php if ( empty( $careers ) ) : ?>
					<tr>
						<td colspan="8" style="text-align: center; padding: 36px 20px; color: var(--vpdl-text-muted);">
							<?php esc_html_e( 'No career positions added yet. Click "Add Career" to publish your first role.', 'vpdl-management' ); ?>
						</td>
					</tr>
				<?php else : ?>
					<?php foreach ( $careers as $j_id => $job ) : ?>
						<?php
						$t_color  = in_array( ( $job['tag_color'] ?? 'blue' ), array( 'blue', 'red', 'purple' ), true ) ? $job['tag_color'] : 'blue';
						$view_url = add_query_arg( array( 'tab' => 'careers', 'sub' => 'view', 'job_id' => $j_id ), $base_url );
						$edit_url = add_query_arg( array( 'tab' => 'careers', 'sub' => 'add', 'edit' => $j_id ), $base_url );
						$del_url  = wp_nonce_url(
							add_query_arg( array( 'tab' => 'careers', 'sub' => 'all', 'action' => 'delete', 'job_id' => $j_id ), $base_url ),
							'vpdl_delete_career_nonce'
						);
						?>
						<tr>
							<td style="font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-weight: 700; color: #5C4D8C;">
								<?php echo esc_html( ! empty( $job['code'] ) ? (string) $job['code'] : '—' ); ?>
							</td>
							<td>
								<a href="<?php echo esc_url( $view_url ); ?>" style="font-weight: 700; color: var(--vpdl-text-main); text-decoration: none;">
									<?php echo esc_html( (string) ( $job['title'] ?? '' ) ); ?>
								</a>
								<div style="font-size: 11px; color: var(--vpdl-text-muted); font-family: ui-monospace, SFMono-Regular, Menlo, monospace; margin-top: 2px;">
									<?php echo esc_html( (string) ( $job['slug'] ?? '' ) ); ?>
								</div>
							</td>
							<td>
								<span class="vpdl-car-badge vpdl-car-badge-<?php echo esc_attr( $t_color ); ?>">
									<?php echo esc_html( ! empty( $job['discipline'] ) ? (string) $job['discipline'] : 'General' ); ?>
								</span>
							</td>
							<td><?php echo esc_html( ! empty( $job['location'] ) ? (string) $job['location'] : '—' ); ?></td>
							<td><?php echo esc_html( ! empty( $job['employment_type'] ) ? (string) $job['employment_type'] : '—' ); ?></td>
							<td style="font-weight: 600;"><?php echo esc_html( ! empty( $job['salary'] ) ? (string) $job['salary'] : '—' ); ?></td>
							<td>
								<span class="vpdl-car-status">
									<?php echo esc_html( ! empty( $job['status'] ) ? (string) $job['status'] : 'Open' ); ?>
								</span>
							</td>
							<td style="text-align: right;">
								<div class="vpdl-car-actions">
									<a href="<?php echo esc_url( $view_url ); ?>" class="vpdl-car-action-link vpdl-car-btn-view">
										<?php echo $car_svg( 'eye', 13 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
										<span><?php esc_html_e( 'View', 'vpdl-management' ); ?></span>
									</a>
									<a href="<?php echo esc_url( $edit_url ); ?>" class="vpdl-car-action-link vpdl-car-btn-edit">
										<?php echo $car_svg( 'edit', 13 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
										<span><?php esc_html_e( 'Edit', 'vpdl-management' ); ?></span>
									</a>
									<a href="<?php echo esc_url( $del_url ); ?>" class="vpdl-car-action-link vpdl-car-btn-del" onclick="return confirm('Delete this career position?');">
										<?php echo $car_svg( 'trash', 13 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
										<span><?php esc_html_e( 'Delete', 'vpdl-management' ); ?></span>
									</a>
								</div>
							</td>
						</tr>
					<?php endforeach; ?>
				<?php endif; ?>
			</tbody>
		</table>
	</div>

<?php elseif ( 'view' === $sub_tab && ! empty( $view_job ) ) : ?>
	<!-- TAB 2: VIEW CAREER DOSSIER -->
	<?php
	$v_id       = (string) ( $view_job['id'] ?? $view_id );
	$v_color    = in_array( ( $view_job['tag_color'] ?? 'blue' ), array( 'blue', 'red', 'purple' ), true ) ? $view_job['tag_color'] : 'blue';
	$v_edit_url = add_query_arg( array( 'tab' => 'careers', 'sub' => 'add', 'edit' => $v_id ), $base_url );
	$v_del_url  = wp_nonce_url(
		add_query_arg( array( 'tab' => 'careers', 'sub' => 'all', 'action' => 'delete', 'job_id' => $v_id ), $base_url ),
		'vpdl_delete_career_nonce'
	);
	$v_tags     = array_filter( array_map( 'trim', explode( ',', (string) ( $view_job['tags'] ?? '' ) ) ) );
	?>
	<div class="vpdl-car-dossier">
		<div class="vpdl-car-dossier-hdr">
			<div>
				<div style="display: flex; align-items: center; gap: 8px; margin-bottom: 8px; flex-wrap: wrap;">
					<span class="vpdl-car-badge vpdl-car-badge-<?php echo esc_attr( $v_color ); ?>">
						<?php echo esc_html( ! empty( $view_job['discipline'] ) ? (string) $view_job['discipline'] : 'General' ); ?>
					</span>
					<span class="vpdl-car-status">
						<?php echo esc_html( ! empty( $view_job['status'] ) ? (string) $view_job['status'] : 'Open' ); ?>
					</span>
					<?php if ( ! empty( $view_job['code'] ) ) : ?>
						<span style="font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 12px; font-weight: 700; color: var(--vpdl-text-muted);">
							<?php echo esc_html( (string) $view_job['code'] ); ?>
						</span>
					<?php endif; ?>
				</div>
				<h3 style="margin: 0 0 4px 0; font-size: 20px; font-weight: 800; color: var(--vpdl-text-main);">
					<?php echo esc_html( (string) ( $view_job['title'] ?? '' ) ); ?>
				</h3>
				<div style="font-size: 12px; color: var(--vpdl-text-muted); font-family: ui-monospace, SFMono-Regular, Menlo, monospace;">
					<?php esc_html_e( 'Slug:', 'vpdl-management' ); ?> <?php echo esc_html( (string) ( $view_job['slug'] ?? '' ) ); ?>
				</div>
			</div>

			<div class="vpdl-car-actions">
				<a href="<?php echo esc_url( $all_url ); ?>" class="vpdl-subtab">
					<?php echo $car_svg( 'back', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span><?php esc_html_e( 'Back', 'vpdl-management' ); ?></span>
				</a>
				<a href="<?php echo esc_url( $v_edit_url ); ?>" class="vpdl-car-action-link vpdl-car-btn-edit" style="padding: 8px 14px; font-size: 12.5px;">
					<?php echo $car_svg( 'edit', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span><?php esc_html_e( 'Edit Position', 'vpdl-management' ); ?></span>
				</a>
				<a href="<?php echo esc_url( $v_del_url ); ?>" class="vpdl-car-action-link vpdl-car-btn-del" style="padding: 8px 14px; font-size: 12.5px;" onclick="return confirm('Delete this career position?');">
					<?php echo $car_svg( 'trash', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span><?php esc_html_e( 'Delete', 'vpdl-management' ); ?></span>
				</a>
			</div>
		</div>

		<div class="vpdl-car-meta-grid">
			<div class="vpdl-car-meta-box">
				<small><?php esc_html_e( 'Location', 'vpdl-management' ); ?></small>
				<strong><?php echo esc_html( ! empty( $view_job['location'] ) ? (string) $view_job['location'] : '—' ); ?></strong>
			</div>
			<div class="vpdl-car-meta-box">
				<small><?php esc_html_e( 'Employment Type', 'vpdl-management' ); ?></small>
				<strong><?php echo esc_html( ! empty( $view_job['employment_type'] ) ? (string) $view_job['employment_type'] : '—' ); ?></strong>
			</div>
			<div class="vpdl-car-meta-box">
				<small><?php esc_html_e( 'Experience Required', 'vpdl-management' ); ?></small>
				<strong><?php echo esc_html( ! empty( $view_job['experience'] ) ? (string) $view_job['experience'] : '—' ); ?></strong>
			</div>
			<div class="vpdl-car-meta-box">
				<small><?php esc_html_e( 'Salary Display', 'vpdl-management' ); ?></small>
				<strong><?php echo esc_html( ! empty( $view_job['salary'] ) ? (string) $view_job['salary'] : '—' ); ?></strong>
			</div>
			<div class="vpdl-car-meta-box">
				<small><?php esc_html_e( 'Schema Salary Range (GBP)', 'vpdl-management' ); ?></small>
				<strong>
					<?php
					$s_min = (int) ( $view_job['salary_min'] ?? 0 );
					$s_max = (int) ( $view_job['salary_max'] ?? 0 );
					echo ( $s_min > 0 || $s_max > 0 )
						? esc_html( '£' . number_format( $s_min ) . ' – £' . number_format( $s_max ) )
						: '—';
					?>
				</strong>
			</div>
		</div>

		<div style="margin-bottom: 20px;">
			<div class="vpdl-web-kicker"><?php esc_html_e( 'Role Description', 'vpdl-management' ); ?></div>
			<div style="font-size: 13.5px; line-height: 1.65; color: var(--vpdl-text-main); padding: 14px 16px; border-radius: 8px; border: 1px solid var(--vpdl-border-color); background: rgba(148, 163, 184, 0.03);">
				<?php echo ! empty( $view_job['short_desc'] ) ? nl2br( esc_html( (string) $view_job['short_desc'] ) ) : esc_html__( 'No description provided.', 'vpdl-management' ); ?>
			</div>
		</div>

		<?php if ( ! empty( $v_tags ) ) : ?>
			<div>
				<div class="vpdl-web-kicker" style="margin-bottom: 8px;"><?php esc_html_e( 'Skill Tags', 'vpdl-management' ); ?></div>
				<div>
					<?php foreach ( $v_tags as $tg ) : ?>
						<span class="vpdl-car-tag-chip"><?php echo esc_html( $tg ); ?></span>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endif; ?>
	</div>

<?php else : ?>
	<!-- TAB 3: ADD / EDIT CAREER FORM -->
	<form method="POST" action="<?php echo esc_url( $add_url ); ?>">
		<?php wp_nonce_field( 'vpdl_career_save_action', 'vpdl_career_nonce' ); ?>
		<input type="hidden" name="vpdl_career_save" value="1">
		<input type="hidden" name="job_id" value="<?php echo esc_attr( (string) ( $edit_job['id'] ?? '' ) ); ?>">

		<div class="vpdl-web-kicker"><?php echo ! empty( $edit_job ) ? esc_html__( 'UPDATE POSITION DETAILS', 'vpdl-management' ) : esc_html__( 'CREATE NEW POSITION', 'vpdl-management' ); ?></div>
		<h3 style="margin: 0 0 18px 0; font-size: 16px; font-weight: 800; color: var(--vpdl-text-main);">
			<?php echo ! empty( $edit_job ) ? esc_html__( 'Edit Career Position', 'vpdl-management' ) : esc_html__( 'Add New Career Position', 'vpdl-management' ); ?>
		</h3>

		<div class="vpdl-car-grid-3">
			<div class="vpdl-web-field">
				<label for="car_title"><?php esc_html_e( 'Position Title *', 'vpdl-management' ); ?></label>
				<input type="text" id="car_title" name="title" required value="<?php echo esc_attr( (string) ( $edit_job['title'] ?? '' ) ); ?>" placeholder="e.g. Senior Structural Engineer">
			</div>
			<div class="vpdl-web-field">
				<label for="car_code"><?php esc_html_e( 'Job Code', 'vpdl-management' ); ?></label>
				<input type="text" id="car_code" name="code" value="<?php echo esc_attr( (string) ( $edit_job['code'] ?? '' ) ); ?>" placeholder="e.g. VPDL-STR-01">
			</div>
			<div class="vpdl-web-field">
				<label for="car_slug"><?php esc_html_e( 'URL Slug', 'vpdl-management' ); ?></label>
				<input type="text" id="car_slug" name="slug" value="<?php echo esc_attr( (string) ( $edit_job['slug'] ?? '' ) ); ?>" placeholder="Auto-generated if left empty">
			</div>
		</div>

		<div class="vpdl-car-grid-3">
			<div class="vpdl-web-field">
				<label for="car_discipline"><?php esc_html_e( 'Discipline', 'vpdl-management' ); ?></label>
				<input type="text" id="car_discipline" name="discipline" value="<?php echo esc_attr( (string) ( $edit_job['discipline'] ?? '' ) ); ?>" placeholder="e.g. Structural Design">
			</div>
			<div class="vpdl-web-field">
				<label for="car_tag_color"><?php esc_html_e( 'Badge Color', 'vpdl-management' ); ?></label>
				<select id="car_tag_color" name="tag_color" style="width: 100%; padding: 9px 12px;">
					<option value="blue" <?php selected( ( $edit_job['tag_color'] ?? 'blue' ), 'blue' ); ?>><?php esc_html_e( 'Blue', 'vpdl-management' ); ?></option>
					<option value="red" <?php selected( ( $edit_job['tag_color'] ?? '' ), 'red' ); ?>><?php esc_html_e( 'Red', 'vpdl-management' ); ?></option>
					<option value="purple" <?php selected( ( $edit_job['tag_color'] ?? '' ), 'purple' ); ?>><?php esc_html_e( 'Purple', 'vpdl-management' ); ?></option>
				</select>
			</div>
			<div class="vpdl-web-field">
				<label for="car_status"><?php esc_html_e( 'Status Label', 'vpdl-management' ); ?></label>
				<input type="text" id="car_status" name="status" value="<?php echo esc_attr( (string) ( $edit_job['status'] ?? 'Open' ) ); ?>" placeholder="e.g. Open / Hiring">
			</div>
		</div>

		<div class="vpdl-car-grid-3">
			<div class="vpdl-web-field">
				<label for="car_location"><?php esc_html_e( 'Location', 'vpdl-management' ); ?></label>
				<input type="text" id="car_location" name="location" value="<?php echo esc_attr( (string) ( $edit_job['location'] ?? '' ) ); ?>" placeholder="e.g. Caerphilly / Hybrid">
			</div>
			<div class="vpdl-web-field">
				<label for="car_employment_type"><?php esc_html_e( 'Employment Type', 'vpdl-management' ); ?></label>
				<input type="text" id="car_employment_type" name="employment_type" value="<?php echo esc_attr( (string) ( $edit_job['employment_type'] ?? 'Full-Time' ) ); ?>" placeholder="e.g. Full-Time">
			</div>
			<div class="vpdl-web-field">
				<label for="car_experience"><?php esc_html_e( 'Experience Required', 'vpdl-management' ); ?></label>
				<input type="text" id="car_experience" name="experience" value="<?php echo esc_attr( (string) ( $edit_job['experience'] ?? '' ) ); ?>" placeholder="e.g. 5+ Years">
			</div>
		</div>

		<div class="vpdl-car-grid-3">
			<div class="vpdl-web-field">
				<label for="car_salary"><?php esc_html_e( 'Salary Display Text', 'vpdl-management' ); ?></label>
				<input type="text" id="car_salary" name="salary" value="<?php echo esc_attr( (string) ( $edit_job['salary'] ?? '' ) ); ?>" placeholder="e.g. £45,000 - £60,000">
			</div>
			<div class="vpdl-web-field">
				<label for="car_salary_min"><?php esc_html_e( 'Min Salary (for Schema)', 'vpdl-management' ); ?></label>
				<input type="number" id="car_salary_min" name="salary_min" value="<?php echo esc_attr( (string) ( $edit_job['salary_min'] ?? '' ) ); ?>" placeholder="45000">
			</div>
			<div class="vpdl-web-field">
				<label for="car_salary_max"><?php esc_html_e( 'Max Salary (for Schema)', 'vpdl-management' ); ?></label>
				<input type="number" id="car_salary_max" name="salary_max" value="<?php echo esc_attr( (string) ( $edit_job['salary_max'] ?? '' ) ); ?>" placeholder="60000">
			</div>
		</div>

		<div class="vpdl-web-field">
			<label for="car_short_desc"><?php esc_html_e( 'Short Description', 'vpdl-management' ); ?></label>
			<textarea id="car_short_desc" name="short_desc" rows="3" placeholder="Brief summary of the role and key responsibilities..."><?php echo esc_textarea( (string) ( $edit_job['short_desc'] ?? '' ) ); ?></textarea>
		</div>

		<div class="vpdl-web-field">
			<label for="car_tags"><?php esc_html_e( 'Skill Tags (comma-separated)', 'vpdl-management' ); ?></label>
			<input type="text" id="car_tags" name="tags" value="<?php echo esc_attr( (string) ( $edit_job['tags'] ?? '' ) ); ?>" placeholder="e.g. Eurocode 3, Revit BIM, Steel Design">
		</div>

		<div style="display: flex; justify-content: space-between; align-items: center; padding-top: 12px; border-top: 1px solid var(--vpdl-border-color); flex-wrap: wrap; gap: 10px;">
			<a href="<?php echo esc_url( $all_url ); ?>" class="vpdl-subtab">
				<?php echo $car_svg( 'back', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span><?php esc_html_e( 'Cancel', 'vpdl-management' ); ?></span>
			</a>
			<button type="submit" class="vpdl-web-btn-save">
				<?php echo $car_svg( 'save', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span><?php echo ! empty( $edit_job ) ? esc_html__( 'Update Career Position', 'vpdl-management' ) : esc_html__( 'Save Career Position', 'vpdl-management' ); ?></span>
			</button>
		</div>
	</form>
<?php endif; ?>