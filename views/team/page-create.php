<?php
/**
 * Team Page 2: Provision Professional Staff Account
 * File: views/team/page-create.php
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
?>

<style>
	.vpdl-team-create-root {
		border-top: 4px solid #D71920 !important;
	}
	.vpdl-team-create-root .vpdl-role-radio-card {
		border: 1px solid var(--vpdl-border-color);
		border-radius: 10px;
		padding: 12px 14px;
		cursor: pointer;
		display: block;
		background: #ffffff;
	}
	.vpdl-team-create-root .vpdl-role-radio-card.selected,
	.vpdl-team-create-root .vpdl-role-radio-card.vpdl-selected {
		border: 2px solid #5482B9 !important;
		background: rgba(84, 130, 185, 0.06) !important;
	}
	.vpdl-team-create-root .vpdl-btn-provision {
		height: 44px;
		padding: 0 28px;
		font-weight: 700;
		border-radius: 8px;
		background: #D71920 !important;
		border: 1px solid #D71920 !important;
		color: #ffffff !important;
		font-size: 14px;
		cursor: pointer;
		display: inline-flex;
		align-items: center;
		gap: 8px;
	}
	.vpdl-team-create-root .vpdl-btn-provision:hover {
		background: #B01218 !important;
		border-color: #B01218 !important;
	}
</style>

<div class="vpdl-card vpdl-team-create-root" id="vpdlTeamCreateCard" style="padding: 28px; max-width: 820px;">
	<div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; margin-bottom: 20px; flex-wrap: wrap;">
		<div>
			<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 4px;">
				<?php esc_html_e( 'STAFF ACCOUNT PROVISIONING', 'vpdl-management' ); ?>
			</div>
			<h3 style="margin: 0; font-size: 16.5px; font-weight: 800; color: var(--vpdl-text-main);">
				<?php esc_html_e( 'Provision Professional Staff Account', 'vpdl-management' ); ?>
			</h3>
			<p style="margin: 4px 0 0 0; font-size: 12px; color: var(--vpdl-text-muted);">
				<?php esc_html_e( 'Provision access credentials for Engineers, Surveyors, Architects, or Estimators with role-based governance.', 'vpdl-management' ); ?>
			</p>
		</div>
		<a href="<?php echo esc_url( $dir_url ); ?>" style="color: #0B0B0D; text-decoration: none; font-size: 13px; font-weight: 700; display: inline-flex; align-items: center; gap: 4px;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'arrow_left', '', 14 ) : ''; ?>
			<span><?php esc_html_e( 'Back to Roster', 'vpdl-management' ); ?></span>
		</a>
	</div>

	<form method="POST" action="<?php echo esc_url( $dir_url ); ?>" id="vpdlTeamCreateForm">
		<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
		<input type="hidden" name="vpdl_action" value="create_team_member">
		<input type="hidden" name="return_view" value="team">

		<!-- Interactive Role Switcher Radio Cards in Creation -->
		<div style="margin-bottom: 22px;">
			<label style="display: block; font-weight: 800; font-size: 13px; margin-bottom: 10px; color: var(--vpdl-text-main);">
				<?php esc_html_e( 'Select Target Security Role (Interactive Switch)', 'vpdl-management' ); ?> <span style="color: #D71920;">*</span>
			</label>
			<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 12px;" id="vpdlCreateRoleCards">
				<?php
				foreach ( $defined_roles as $r_key => $r_val ) :
					$is_def     = ( 'vpdl_salesman' === $r_key );
					$role_color = ! empty( $r_val['color'] ) ? (string) $r_val['color'] : '#5482B9';
					?>
					<label class="vpdl-role-radio-card <?php echo $is_def ? 'selected vpdl-selected' : ''; ?>" id="create_role_<?php echo esc_attr( $r_key ); ?>" data-role-card="<?php echo esc_attr( $r_key ); ?>">
						<div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
							<input type="radio" name="user_role" value="<?php echo esc_attr( $r_key ); ?>" <?php checked( $is_def ); ?> data-action="select-create-role" data-key="<?php echo esc_attr( $r_key ); ?>" style="margin: 0;">
							<strong style="font-size: 13px; color: <?php echo esc_attr( $role_color ); ?>;"><?php echo esc_html( (string) $r_val['name'] ); ?></strong>
						</div>
						<p style="margin: 0; font-size: 11px; color: var(--vpdl-text-muted); line-height: 1.4;">
							<?php echo esc_html( (string) $r_val['desc'] ); ?>
						</p>
					</label>
				<?php endforeach; ?>
			</div>
		</div>

		<div class="vpdl-team-grid-3">
			<div>
				<label style="display: block; font-size: 12.5px; font-weight: 700; margin-bottom: 6px;"><?php esc_html_e( 'Full Name', 'vpdl-management' ); ?> <span style="color: #D71920;">*</span></label>
				<input type="text" name="display_name" placeholder="<?php esc_attr_e( 'e.g. Robert Smith', 'vpdl-management' ); ?>" required class="vpdl-team-input" style="color: #0B0B0D;">
			</div>
			<div>
				<label style="display: block; font-size: 12.5px; font-weight: 700; margin-bottom: 6px;"><?php esc_html_e( 'Username', 'vpdl-management' ); ?> <span style="color: #D71920;">*</span></label>
				<input type="text" name="user_login" placeholder="robertsmith" required class="vpdl-team-input" style="font-family: monospace; color: #5C4D8C; font-weight: 700;">
			</div>
			<div>
				<label style="display: block; font-size: 12.5px; font-weight: 700; margin-bottom: 6px;"><?php esc_html_e( 'Official Email Address', 'vpdl-management' ); ?> <span style="color: #D71920;">*</span></label>
				<input type="email" name="user_email" placeholder="robert@vpdl.co.uk" required class="vpdl-team-input" style="color: #5482B9; font-weight: 700;">
			</div>
		</div>

		<div class="vpdl-team-grid-2">
			<div>
				<label style="display: block; font-size: 12.5px; font-weight: 700; margin-bottom: 6px;"><?php esc_html_e( 'Professional Discipline', 'vpdl-management' ); ?> <span style="color: #D71920;">*</span></label>
				<select name="job_title" class="vpdl-team-select" style="font-weight: 700; color: #5C4D8C;">
					<option value="Lead Architectural Designer"><?php esc_html_e( 'Lead Architectural Designer (PDM)', 'vpdl-management' ); ?></option>
					<option value="Chartered Structural Engineer"><?php esc_html_e( 'Chartered Structural Engineer (SDM)', 'vpdl-management' ); ?></option>
					<option value="Party Wall Surveyor"><?php esc_html_e( 'Party Wall Surveyor (BSM)', 'vpdl-management' ); ?></option>
					<option value="Project Manager / Consultant"><?php esc_html_e( 'Project Manager / Consultant (PMC)', 'vpdl-management' ); ?></option>
					<option value="Senior Estimator & Surveyor" selected><?php esc_html_e( 'Senior Estimator & Surveyor', 'vpdl-management' ); ?></option>
				</select>
			</div>
			<div>
				<label style="display: block; font-size: 12.5px; font-weight: 700; margin-bottom: 6px;"><?php esc_html_e( 'Direct Phone / WhatsApp', 'vpdl-management' ); ?></label>
				<input type="tel" name="phone" placeholder="+44 7911 123456" class="vpdl-team-input" style="font-family: monospace; color: #0B0B0D;">
			</div>
		</div>

		<div class="vpdl-team-grid-2" style="margin-bottom: 24px;">
			<div>
				<label style="display: block; font-size: 12.5px; font-weight: 700; margin-bottom: 6px;"><?php esc_html_e( 'Professional Accreditation', 'vpdl-management' ); ?></label>
				<input type="text" name="accreditation" placeholder="<?php esc_attr_e( 'e.g. RIBA, IStructE, MFPWS', 'vpdl-management' ); ?>" class="vpdl-team-input" style="font-family: monospace; color: #5482B9; font-weight: 700;">
			</div>
			<div>
				<label style="display: block; font-size: 12.5px; font-weight: 700; margin-bottom: 6px;"><?php esc_html_e( 'Initial Password', 'vpdl-management' ); ?> <span style="color: #D71920;">*</span></label>
				<input type="password" name="user_pass" required class="vpdl-team-input" style="color: #0B0B0D;">
			</div>
		</div>

		<button type="submit" class="button button-primary vpdl-btn-provision">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'check', '', 16 ) : ''; ?>
			<span><?php esc_html_e( 'Provision Account & Grant Access', 'vpdl-management' ); ?></span>
		</button>
	</form>
</div>

<script>
(function() {
	var cardsContainer = document.getElementById('vpdlCreateRoleCards');
	if (!cardsContainer) return;

	function syncSelectedCards() {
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
			syncSelectedCards();
		}
	});

	syncSelectedCards();
})();
</script>