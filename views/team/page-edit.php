<?php
/**
 * Team Page 5: Modify Staff Dossier & Switch Role
 * File: views/team/page-edit.php
 *
 * @package VPDLManagement
 * @version 1.3.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! current_user_can( 'manage_options' ) ) {
	wp_die( esc_html__( 'Access Denied: Administrator privileges required to manage team members.', 'vpdl-management' ), 403 );
}

$base_url = isset( $base_url ) ? (string) $base_url : admin_url( 'admin.php?page=vpdl&view=team' );
$dir_url  = add_query_arg( 'sub', 'directory', $base_url );

$defined_roles = isset( $defined_roles ) && is_array( $defined_roles ) ? $defined_roles : array(
	'administrator' => array(
		'name'  => __( 'Managing Director', 'vpdl-management' ),
		'badge' => 'rgba(215, 25, 32, 0.12)',
		'color' => '#D71920',
		'desc'  => __( 'Unrestricted access across terminal, audit reports, banking & system settings.', 'vpdl-management' ),
	),
	'vpdl_manager'  => array(
		'name'  => __( 'Operations Manager', 'vpdl-management' ),
		'badge' => 'rgba(92, 77, 140, 0.12)',
		'color' => '#5C4D8C',
		'desc'  => __( 'Access to project pipeline, invoicing, reports & client records.', 'vpdl-management' ),
	),
	'vpdl_salesman' => array(
		'name'  => __( 'Specialist / Estimator', 'vpdl-management' ),
		'badge' => 'rgba(84, 130, 185, 0.12)',
		'color' => '#5482B9',
		'desc'  => __( 'Terminal operations, survey/planning booking and quotation generation only.', 'vpdl-management' ),
	),
);

$target_id   = isset( $_GET['user_id'] ) ? absint( $_GET['user_id'] ) : 0;
$single_user = $target_id > 0 ? get_userdata( $target_id ) : null;

if ( ! $single_user ) :
	?>
	<div class="vpdl-card" style="padding: 32px; text-align: center; border-top: 4px solid #D71920;">
		<p style="color: var(--vpdl-text-muted); margin-bottom: 16px;"><?php esc_html_e( 'Requested staff member was not found.', 'vpdl-management' ); ?></p>
		<a href="<?php echo esc_url( $dir_url ); ?>" style="padding: 8px 16px; border-radius: 8px; font-size: 12.5px; font-weight: 700; text-decoration: none; background: #D71920; color: #ffffff; display: inline-flex; align-items: center; gap: 6px;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'arrow_left', '', 14 ) : ''; ?>
			<span><?php esc_html_e( 'Back to Roster', 'vpdl-management' ); ?></span>
		</a>
	</div>
	<?php
	return;
endif;

$u_roles      = (array) $single_user->roles;
$current_role = reset( $u_roles ) ?: 'vpdl_salesman';
$edit_job     = (string) get_user_meta( $single_user->ID, 'vpdl_job_title', true );
$edit_phone   = (string) get_user_meta( $single_user->ID, 'vpdl_phone', true );
$edit_accred  = (string) get_user_meta( $single_user->ID, 'vpdl_accreditation', true );

$job_options = array(
	'Lead Architectural Designer'     => __( 'Lead Architectural Designer (PDM)', 'vpdl-management' ),
	'Chartered Structural Engineer' => __( 'Chartered Structural Engineer (SDM)', 'vpdl-management' ),
	'Party Wall Surveyor'           => __( 'Party Wall Surveyor (BSM)', 'vpdl-management' ),
	'Project Manager / Consultant'  => __( 'Project Manager / Consultant (PMC)', 'vpdl-management' ),
	'Senior Estimator & Surveyor'   => __( 'Senior Estimator & Surveyor', 'vpdl-management' ),
	'Senior Sales Representative'   => __( 'Senior Sales Representative', 'vpdl-management' ),
);
if ( '' !== $edit_job && ! isset( $job_options[ $edit_job ] ) ) {
	$job_options[ $edit_job ] = $edit_job;
}
?>

<style>
	.vpdl-team-edit-root {
		border-top: 4px solid #D71920 !important;
	}
	.vpdl-team-edit-root .vpdl-role-radio-card {
		border: 1px solid var(--vpdl-border-color);
		border-radius: 10px;
		padding: 12px 14px;
		cursor: pointer;
		display: block;
		background: #ffffff;
	}
	.vpdl-team-edit-root .vpdl-role-radio-card.selected,
	.vpdl-team-edit-root .vpdl-role-radio-card.vpdl-selected {
		border: 2px solid #5482B9 !important;
		background: rgba(84, 130, 185, 0.06) !important;
	}
	.vpdl-team-edit-root .vpdl-btn-save-role {
		height: 42px;
		padding: 0 24px;
		font-weight: 700;
		border-radius: 8px;
		background: #D71920 !important;
		border: 1px solid #D71920 !important;
		color: #ffffff !important;
		cursor: pointer;
		display: inline-flex;
		align-items: center;
		gap: 8px;
	}
	.vpdl-team-edit-root .vpdl-btn-save-role:hover {
		background: #B01218 !important;
		border-color: #B01218 !important;
	}
</style>

<div class="vpdl-card vpdl-team-edit-root" id="vpdlTeamEditCard" style="padding: 28px; max-width: 800px; margin: 0 auto;">
	<div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 16px; margin-bottom: 24px; gap: 12px; flex-wrap: wrap;">
		<div>
			<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 4px;">
				<?php esc_html_e( 'PERSONNEL DOSSIER & ROLE GOVERNANCE', 'vpdl-management' ); ?>
			</div>
			<h3 style="margin: 0; font-size: 16.5px; font-weight: 800; color: var(--vpdl-text-main); display: flex; align-items: center; gap: 8px;">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'edit', '', 16 ) : ''; ?>
				<span>
					<?php esc_html_e( 'Modify Staff Dossier & Switch Role', 'vpdl-management' ); ?>
					(<span style="font-family: monospace; color: #5482B9;">@<?php echo esc_html( (string) $single_user->user_login ); ?></span>)
				</span>
			</h3>
		</div>
		<a href="<?php echo esc_url( $dir_url ); ?>" style="color: #0B0B0D; text-decoration: none; font-size: 13px; font-weight: 700; display: inline-flex; align-items: center; gap: 4px;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'close', '', 14 ) : ''; ?>
			<span><?php esc_html_e( 'Cancel', 'vpdl-management' ); ?></span>
		</a>
	</div>

	<form method="POST" action="<?php echo esc_url( $dir_url ); ?>" id="vpdlTeamEditForm">
		<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
		<input type="hidden" name="vpdl_action" value="update_team_member">
		<input type="hidden" name="return_view" value="team">
		<input type="hidden" name="user_id" value="<?php echo esc_attr( (string) $single_user->ID ); ?>">

		<!-- Interactive Role Switcher Radio Cards -->
		<div style="margin-bottom: 22px;">
			<label style="display: block; font-weight: 800; font-size: 13px; margin-bottom: 10px; color: var(--vpdl-text-main);">
				<?php esc_html_e( 'Switch Security Tier / Role (Real-Time Permissions Switch)', 'vpdl-management' ); ?> <span style="color: #D71920;">*</span>
			</label>
			<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 12px;" id="vpdlEditRoleCards">
				<?php
				foreach ( $defined_roles as $r_key => $r_val ) :
					$is_checked = ( $current_role === $r_key );
					$role_color = ! empty( $r_val['color'] ) ? (string) $r_val['color'] : '#5482B9';
					?>
					<label class="vpdl-role-radio-card <?php echo $is_checked ? 'selected vpdl-selected' : ''; ?>" id="label_role_<?php echo esc_attr( $r_key ); ?>">
						<div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
							<input type="radio" name="user_role" value="<?php echo esc_attr( $r_key ); ?>" <?php checked( $is_checked ); ?> data-action="select-role" data-key="<?php echo esc_attr( $r_key ); ?>" style="margin: 0;">
							<strong style="font-size: 13px; color: <?php echo esc_attr( $role_color ); ?>;"><?php echo esc_html( (string) $r_val['name'] ); ?></strong>
						</div>
						<p style="margin: 0; font-size: 11px; color: var(--vpdl-text-muted); line-height: 1.4;">
							<?php echo esc_html( (string) $r_val['desc'] ); ?>
						</p>
					</label>
				<?php endforeach; ?>
			</div>
		</div>

		<div class="vpdl-team-grid-2">
			<div>
				<label style="display: block; font-weight: 700; margin-bottom: 6px; font-size: 12.5px;"><?php esc_html_e( 'Display Name', 'vpdl-management' ); ?> <span style="color: #D71920;">*</span></label>
				<input type="text" name="display_name" value="<?php echo esc_attr( (string) $single_user->display_name ); ?>" required class="vpdl-team-input" style="color: #0B0B0D;">
			</div>
			<div>
				<label style="display: block; font-weight: 700; margin-bottom: 6px; font-size: 12.5px;"><?php esc_html_e( 'Official Email', 'vpdl-management' ); ?> <span style="color: #D71920;">*</span></label>
				<input type="email" name="user_email" value="<?php echo esc_attr( (string) $single_user->user_email ); ?>" required class="vpdl-team-input" style="color: #5482B9; font-weight: 700;">
			</div>
		</div>

		<div class="vpdl-team-grid-2">
			<div>
				<label style="display: block; font-weight: 700; margin-bottom: 6px; font-size: 12.5px;"><?php esc_html_e( 'Discipline / Job Title', 'vpdl-management' ); ?> <span style="color: #D71920;">*</span></label>
				<select name="job_title" class="vpdl-team-select" style="font-weight: 700; color: #5C4D8C;">
					<?php foreach ( $job_options as $j_val => $j_label ) : ?>
						<option value="<?php echo esc_attr( $j_val ); ?>" <?php selected( $edit_job, $j_val ); ?>>
							<?php echo esc_html( $j_label ); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</div>
			<div>
				<label style="display: block; font-weight: 700; margin-bottom: 6px; font-size: 12.5px;"><?php esc_html_e( 'Direct Phone / WhatsApp', 'vpdl-management' ); ?></label>
				<input type="tel" name="phone" value="<?php echo esc_attr( $edit_phone ); ?>" class="vpdl-team-input" style="font-family: monospace; color: #0B0B0D;">
			</div>
		</div>

		<div class="vpdl-team-box" style="margin-bottom: 24px;">
			<label style="display: block; font-weight: 700; margin-bottom: 6px; font-size: 12.5px;"><?php esc_html_e( 'Professional Accreditation', 'vpdl-management' ); ?></label>
			<input type="text" name="accreditation" value="<?php echo esc_attr( $edit_accred ); ?>" placeholder="<?php esc_attr_e( 'e.g. RIBA, IStructE, MFPWS, RICS', 'vpdl-management' ); ?>" class="vpdl-team-input" style="font-family: monospace; color: #5482B9; font-weight: 700;">
		</div>

		<div style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
			<button type="submit" class="button button-primary vpdl-btn-save-role">
				<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'check', '', 16 ) : ''; ?>
				<span><?php esc_html_e( 'Save & Apply Role Changes', 'vpdl-management' ); ?></span>
			</button>
			<a href="<?php echo esc_url( $dir_url ); ?>" style="display: inline-flex; align-items: center; padding: 0 20px; font-size: 13px; font-weight: 700; color: var(--vpdl-text-muted); text-decoration: none;">
				<?php esc_html_e( 'Discard', 'vpdl-management' ); ?>
			</a>
		</div>
	</form>
</div>

<script>
(function() {
	var cardsContainer = document.getElementById('vpdlEditRoleCards');
	if (!cardsContainer) return;

	function syncEditRoleCards() {
		var cards = cardsContainer.querySelectorAll('.vpdl-role-radio-card');
		cards.forEach(function(card) {
			var radio = card.querySelector('input[type="radio"][name="user_role"]');
			var isChecked = !!(radio && radio.checked);
			card.classList.toggle('selected', isChecked);
			card.classList.toggle('vpdl-selected', isChecked);
		});
	}

	cardsContainer.addEventListener('change', function(e) {
		if (e.target && e.target.matches('input[type="radio"][name="user_role"]')) {
			syncEditRoleCards();
		}
	});

	syncEditRoleCards();
})();
</script>