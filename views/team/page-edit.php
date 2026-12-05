<?php
/**
 * Team Page 5: Modify Staff Dossier & Switch Role
 * File: views/team/page-edit.php
 *
 * @package VPDLManagement
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$target_id   = isset( $_GET['user_id'] ) ? absint( $_GET['user_id'] ) : 0;
$single_user = $target_id > 0 ? get_userdata( $target_id ) : null;
$dir_url     = add_query_arg( 'sub', 'directory', $base_url );

if ( ! $single_user ) :
	?>
	<div class="vpdl-card" style="padding: 32px; text-align: center;">
		<p style="color: var(--vpdl-text-muted); margin-bottom: 16px;"><?php esc_html_e( 'Requested staff member was not found.', 'vpdl-management' ); ?></p>
		<a href="<?php echo esc_url( $dir_url ); ?>" style="padding: 8px 16px; border-radius: 8px; font-size: 12.5px; font-weight: 700; text-decoration: none; background: var(--vpdl-accent); color: #ffffff; display: inline-flex; align-items: center; gap: 6px;">
			<?php echo vpdl_get_svg( 'arrow_left', '', 14 ); ?>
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
?>

<div class="vpdl-card" style="padding: 28px; max-width: 800px; margin: 0 auto;">
	<div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 16px; margin-bottom: 24px;">
		<h3 style="margin: 0; font-size: 16px; font-weight: 800; color: var(--vpdl-text-main); display: flex; align-items: center; gap: 8px;">
			<?php echo vpdl_get_svg( 'edit', '', 16 ); ?>
			<span><?php esc_html_e( 'Modify Staff Dossier & Switch Role', 'vpdl-management' ); ?> (@<?php echo esc_html( $single_user->user_login ); ?>)</span>
		</h3>
		<a href="<?php echo esc_url( $dir_url ); ?>" style="color: var(--vpdl-text-muted); text-decoration: none; font-size: 13px; font-weight: 700; display: inline-flex; align-items: center; gap: 4px;">
			<?php echo vpdl_get_svg( 'close', '', 14 ); ?>
			<span><?php esc_html_e( 'Cancel', 'vpdl-management' ); ?></span>
		</a>
	</div>

	<form method="POST" action="<?php echo esc_url( $dir_url ); ?>">
		<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
		<input type="hidden" name="vpdl_action" value="update_team_member">
		<input type="hidden" name="user_id" value="<?php echo esc_attr( (string) $single_user->ID ); ?>">

		<!-- Interactive Role Switcher Radio Cards -->
		<div style="margin-bottom: 22px;">
			<label style="display: block; font-weight: 800; font-size: 13px; margin-bottom: 10px; color: var(--vpdl-text-main);">
				<?php esc_html_e( 'Switch Security Tier / Role (Real-Time Permissions Switch)', 'vpdl-management' ); ?> *
			</label>
			<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 12px;">
				<?php
				foreach ( $defined_roles as $r_key => $r_val ) :
					$is_checked = ( $current_role === $r_key );
					?>
					<label class="vpdl-role-radio-card <?php echo $is_checked ? 'selected' : ''; ?>" id="label_role_<?php echo esc_attr( $r_key ); ?>">
						<div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
							<input type="radio" name="user_role" value="<?php echo esc_attr( $r_key ); ?>" <?php checked( $is_checked ); ?> data-action="select-role" data-key="<?php echo esc_attr( $r_key ); ?>" style="margin: 0;">
							<strong style="font-size: 13px; color: <?php echo esc_attr( $r_val['color'] ); ?>;"><?php echo esc_html( $r_val['name'] ); ?></strong>
						</div>
						<p style="margin: 0; font-size: 11px; color: var(--vpdl-text-muted); line-height: 1.4;">
							<?php echo esc_html( $r_val['desc'] ); ?>
						</p>
					</label>
				<?php endforeach; ?>
			</div>
		</div>

		<div class="vpdl-team-grid-2">
			<div>
				<label style="display: block; font-weight: 700; margin-bottom: 6px; font-size: 12.5px;"><?php esc_html_e( 'Display Name', 'vpdl-management' ); ?> *</label>
				<input type="text" name="display_name" value="<?php echo esc_attr( $single_user->display_name ); ?>" required class="vpdl-team-input">
			</div>
			<div>
				<label style="display: block; font-weight: 700; margin-bottom: 6px; font-size: 12.5px;"><?php esc_html_e( 'Official Email', 'vpdl-management' ); ?> *</label>
				<input type="email" name="user_email" value="<?php echo esc_attr( $single_user->user_email ); ?>" required class="vpdl-team-input">
			</div>
		</div>

		<div class="vpdl-team-grid-2">
			<div>
				<label style="display: block; font-weight: 700; margin-bottom: 6px; font-size: 12.5px;"><?php esc_html_e( 'Discipline / Job Title', 'vpdl-management' ); ?> *</label>
				<select name="job_title" class="vpdl-team-select">
					<option value="Lead Architectural Designer" <?php selected( $edit_job, 'Lead Architectural Designer' ); ?>><?php esc_html_e( 'Lead Architectural Designer (PDM)', 'vpdl-management' ); ?></option>
					<option value="Chartered Structural Engineer" <?php selected( $edit_job, 'Chartered Structural Engineer' ); ?>><?php esc_html_e( 'Chartered Structural Engineer (SDM)', 'vpdl-management' ); ?></option>
					<option value="Party Wall Surveyor" <?php selected( $edit_job, 'Party Wall Surveyor' ); ?>><?php esc_html_e( 'Party Wall Surveyor (BSM)', 'vpdl-management' ); ?></option>
					<option value="Project Manager / Consultant" <?php selected( $edit_job, 'Project Manager / Consultant' ); ?>><?php esc_html_e( 'Project Manager / Consultant (PMC)', 'vpdl-management' ); ?></option>
					<option value="Senior Sales Representative" <?php selected( $edit_job, 'Senior Sales Representative' ); ?>><?php esc_html_e( 'Senior Sales Representative', 'vpdl-management' ); ?></option>
				</select>
			</div>
			<div>
				<label style="display: block; font-weight: 700; margin-bottom: 6px; font-size: 12.5px;"><?php esc_html_e( 'Direct Phone / WhatsApp', 'vpdl-management' ); ?></label>
				<input type="tel" name="phone" value="<?php echo esc_attr( $edit_phone ); ?>" class="vpdl-team-input" style="font-family: monospace;">
			</div>
		</div>

		<div class="vpdl-team-box" style="margin-bottom: 24px;">
			<label style="display: block; font-weight: 700; margin-bottom: 6px; font-size: 12.5px;"><?php esc_html_e( 'Professional Accreditation', 'vpdl-management' ); ?></label>
			<input type="text" name="accreditation" value="<?php echo esc_attr( $edit_accred ); ?>" placeholder="<?php esc_attr_e( 'e.g. RIBA, IStructE, MFPWS, RICS', 'vpdl-management' ); ?>" class="vpdl-team-input">
		</div>

		<div style="display: flex; gap: 12px; align-items: center;">
			<button type="submit" class="button button-primary" style="height: 42px; padding: 0 24px; font-weight: 700; border-radius: 8px; background: var(--vpdl-accent); border: none; display: inline-flex; align-items: center; gap: 8px;">
				<?php echo vpdl_get_svg( 'check', '', 16 ); ?>
				<span><?php esc_html_e( 'Save & Apply Role Changes', 'vpdl-management' ); ?></span>
			</button>
			<a href="<?php echo esc_url( $dir_url ); ?>" style="display: inline-flex; align-items: center; padding: 0 20px; font-size: 13px; font-weight: 700; color: var(--vpdl-text-muted); text-decoration: none;">
				<?php esc_html_e( 'Discard', 'vpdl-management' ); ?>
			</a>
		</div>
	</form>
</div>