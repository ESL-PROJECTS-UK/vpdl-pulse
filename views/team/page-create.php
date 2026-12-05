<?php
/**
 * Team Page 2: Provision Professional Staff Account
 * File: views/team/page-create.php
 *
 * @package VPDLManagement
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$dir_url = add_query_arg( 'sub', 'directory', $base_url );
?>

<div class="vpdl-card" style="padding: 28px; max-width: 820px;">
	<div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; margin-bottom: 20px; flex-wrap: wrap;">
		<div>
			<h3 style="margin: 0; font-size: 16px; font-weight: 800; color: var(--vpdl-text-main);">
				<?php esc_html_e( 'Provision Professional Staff Account', 'vpdl-management' ); ?>
			</h3>
			<p style="margin: 4px 0 0 0; font-size: 12px; color: var(--vpdl-text-muted);">
				<?php esc_html_e( 'Provision access credentials for Engineers, Surveyors, Architects, or Estimators with role-based governance.', 'vpdl-management' ); ?>
			</p>
		</div>
		<a href="<?php echo esc_url( $dir_url ); ?>" style="color: var(--vpdl-text-muted); text-decoration: none; font-size: 13px; font-weight: 700; display: inline-flex; align-items: center; gap: 4px;">
			<?php echo vpdl_get_svg( 'arrow_left', '', 14 ); ?>
			<span><?php esc_html_e( 'Back to Roster', 'vpdl-management' ); ?></span>
		</a>
	</div>

	<form method="POST" action="<?php echo esc_url( $dir_url ); ?>">
		<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
		<input type="hidden" name="vpdl_action" value="create_team_member">

		<!-- Interactive Role Switcher Radio Cards in Creation -->
		<div style="margin-bottom: 22px;">
			<label style="display: block; font-weight: 800; font-size: 13px; margin-bottom: 10px; color: var(--vpdl-text-main);">
				<?php esc_html_e( 'Select Target Security Role (Interactive Switch)', 'vpdl-management' ); ?> *
			</label>
			<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 12px;">
				<?php
				foreach ( $defined_roles as $r_key => $r_val ) :
					$is_def = ( 'vpdl_salesman' === $r_key );
					?>
					<label class="vpdl-role-radio-card <?php echo $is_def ? 'selected' : ''; ?>" id="create_role_<?php echo esc_attr( $r_key ); ?>">
						<div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
							<input type="radio" name="user_role" value="<?php echo esc_attr( $r_key ); ?>" <?php checked( $is_def ); ?> data-action="select-create-role" data-key="<?php echo esc_attr( $r_key ); ?>" style="margin: 0;">
							<strong style="font-size: 13px; color: <?php echo esc_attr( $r_val['color'] ); ?>;"><?php echo esc_html( $r_val['name'] ); ?></strong>
						</div>
						<p style="margin: 0; font-size: 11px; color: var(--vpdl-text-muted); line-height: 1.4;">
							<?php echo esc_html( $r_val['desc'] ); ?>
						</p>
					</label>
				<?php endforeach; ?>
			</div>
		</div>

		<div class="vpdl-team-grid-3">
			<div>
				<label style="display: block; font-size: 12.5px; font-weight: 700; margin-bottom: 6px;"><?php esc_html_e( 'Full Name', 'vpdl-management' ); ?> *</label>
				<input type="text" name="display_name" placeholder="<?php esc_attr_e( 'e.g. Robert Smith', 'vpdl-management' ); ?>" required class="vpdl-team-input">
			</div>
			<div>
				<label style="display: block; font-size: 12.5px; font-weight: 700; margin-bottom: 6px;"><?php esc_html_e( 'Username', 'vpdl-management' ); ?> *</label>
				<input type="text" name="user_login" placeholder="robertsmith" required class="vpdl-team-input">
			</div>
			<div>
				<label style="display: block; font-size: 12.5px; font-weight: 700; margin-bottom: 6px;"><?php esc_html_e( 'Official Email Address', 'vpdl-management' ); ?> *</label>
				<input type="email" name="user_email" placeholder="robert@vpdl.co.uk" required class="vpdl-team-input">
			</div>
		</div>

		<div class="vpdl-team-grid-2">
			<div>
				<label style="display: block; font-size: 12.5px; font-weight: 700; margin-bottom: 6px;"><?php esc_html_e( 'Professional Discipline', 'vpdl-management' ); ?> *</label>
				<select name="job_title" class="vpdl-team-select">
					<option value="Lead Architectural Designer"><?php esc_html_e( 'Lead Architectural Designer (PDM)', 'vpdl-management' ); ?></option>
					<option value="Chartered Structural Engineer"><?php esc_html_e( 'Chartered Structural Engineer (SDM)', 'vpdl-management' ); ?></option>
					<option value="Party Wall Surveyor"><?php esc_html_e( 'Party Wall Surveyor (BSM)', 'vpdl-management' ); ?></option>
					<option value="Project Manager / Consultant"><?php esc_html_e( 'Project Manager / Consultant (PMC)', 'vpdl-management' ); ?></option>
					<option value="Senior Estimator & Surveyor" selected><?php esc_html_e( 'Senior Estimator & Surveyor', 'vpdl-management' ); ?></option>
				</select>
			</div>
			<div>
				<label style="display: block; font-size: 12.5px; font-weight: 700; margin-bottom: 6px;"><?php esc_html_e( 'Direct Phone / WhatsApp', 'vpdl-management' ); ?></label>
				<input type="tel" name="phone" placeholder="+44 7911 123456" class="vpdl-team-input" style="font-family: monospace;">
			</div>
		</div>

		<div class="vpdl-team-grid-2" style="margin-bottom: 24px;">
			<div>
				<label style="display: block; font-size: 12.5px; font-weight: 700; margin-bottom: 6px;"><?php esc_html_e( 'Professional Accreditation', 'vpdl-management' ); ?></label>
				<input type="text" name="accreditation" placeholder="<?php esc_attr_e( 'e.g. RIBA, IStructE, MFPWS', 'vpdl-management' ); ?>" class="vpdl-team-input">
			</div>
			<div>
				<label style="display: block; font-size: 12.5px; font-weight: 700; margin-bottom: 6px;"><?php esc_html_e( 'Initial Password', 'vpdl-management' ); ?> *</label>
				<input type="password" name="user_pass" required class="vpdl-team-input">
			</div>
		</div>

		<button type="submit" class="button button-primary" style="height: 44px; padding: 0 28px; font-weight: 700; border-radius: 8px; background: var(--vpdl-accent); border: none; font-size: 14px; display: inline-flex; align-items: center; gap: 8px;">
			<?php echo vpdl_get_svg( 'check', '', 16 ); ?>
			<span><?php esc_html_e( 'Provision Account & Grant Access', 'vpdl-management' ); ?></span>
		</button>
	</form>
</div>