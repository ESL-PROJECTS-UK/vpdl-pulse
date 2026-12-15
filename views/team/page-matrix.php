<?php
/**
 * Team Page 3: Role-Based Access Control (RBAC) Entitlements Map
 * File: views/team/page-matrix.php
 *
 * @package VPDLManagement
 * @version 1.3.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! current_user_can( 'manage_options' ) ) {
	wp_die( esc_html__( 'Access Denied: Administrator privileges required to view RBAC matrix.', 'vpdl-management' ), 403 );
}

$defined_roles = isset( $defined_roles ) && is_array( $defined_roles ) ? $defined_roles : array(
	'administrator' => array(
		'name'  => __( 'Managing Director', 'vpdl-management' ),
		'badge' => 'rgba(215, 25, 32, 0.12)',
		'color' => '#D71920',
		'caps'  => array( 'Terminal Intake', 'Quotes & Billing', 'Ledger & Accounts', 'System Settings', 'Staff Provisioning' ),
	),
	'vpdl_manager'  => array(
		'name'  => __( 'Operations Manager', 'vpdl-management' ),
		'badge' => 'rgba(92, 77, 140, 0.12)',
		'color' => '#5C4D8C',
		'caps'  => array( 'Terminal Intake', 'Quotes & Billing', 'Client Dossier', 'Financial Reports' ),
	),
	'vpdl_salesman' => array(
		'name'  => __( 'Specialist / Estimator', 'vpdl-management' ),
		'badge' => 'rgba(84, 130, 185, 0.12)',
		'color' => '#5482B9',
		'caps'  => array( 'Terminal Intake', 'Create Quotes', 'Customer Dossier' ),
	),
);
?>

<style>
	.vpdl-team-matrix-root {
		border-top: 3px solid #D71920 !important;
	}
	.vpdl-team-matrix-root .vpdl-tbl thead th {
		background: #0B0B0D !important;
		color: #ffffff !important;
	}
	.vpdl-team-matrix-root .vpdl-rbac-cap-pill {
		display: inline-flex;
		align-items: center;
		gap: 5px;
		padding: 4px 10px;
		border-radius: 6px;
		font-size: 11.5px;
		font-weight: 700;
		background: rgba(11, 11, 13, 0.04);
		border: 1px solid var(--vpdl-border-color);
		color: #0B0B0D;
	}
</style>

<div class="vpdl-card vpdl-team-matrix-root" id="vpdlTeamMatrixCard" style="padding: 24px;">
	<div style="margin-bottom: 18px;">
		<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 4px;">
			<?php esc_html_e( 'ACCESS GOVERNANCE & SECURITY TIERS', 'vpdl-management' ); ?>
		</div>
		<h3 style="margin: 0; font-size: 16.5px; font-weight: 800; color: var(--vpdl-text-main);">
			<?php esc_html_e( 'Role-Based Access Control (RBAC) Entitlements Map', 'vpdl-management' ); ?>
		</h3>
		<p style="margin: 4px 0 0 0; font-size: 12px; color: var(--vpdl-text-muted);">
			<?php esc_html_e( 'Every role switch instantly adjusts capabilities across terminal view, invoicing, and audit statements.', 'vpdl-management' ); ?>
		</p>
	</div>

	<div style="overflow-x: auto;">
		<table class="vpdl-tbl" id="vpdlTeamMatrixTable">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Security Role / Tier', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Assigned Capability Entitlements', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Operating Authority', 'vpdl-management' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $defined_roles as $r_slug => $r_info ) : ?>
					<?php
					$r_color = ! empty( $r_info['color'] ) ? (string) $r_info['color'] : '#5482B9';
					$r_caps  = isset( $r_info['caps'] ) && is_array( $r_info['caps'] ) ? $r_info['caps'] : array();
					?>
					<tr style="break-inside: avoid;">
						<td>
							<strong style="color: <?php echo esc_attr( $r_color ); ?>; font-size: 13.5px; font-weight: 800;"><?php echo esc_html( (string) $r_info['name'] ); ?></strong>
							<div style="font-family: monospace; font-size: 11px; color: #0B0B0D; margin-top: 2px;"><?php echo esc_html( (string) $r_slug ); ?></div>
						</td>
						<td>
							<div style="display: flex; gap: 6px; flex-wrap: wrap;">
								<?php foreach ( $r_caps as $cap ) : ?>
									<span class="vpdl-role-pill vpdl-rbac-cap-pill">
										<span style="color: #5482B9; display: inline-flex; align-items: center;">
											<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'check', '', 12 ) : ''; ?>
										</span>
										<span><?php echo esc_html( (string) $cap ); ?></span>
									</span>
								<?php endforeach; ?>
							</div>
						</td>
						<td style="font-size: 12px; font-weight: 700; color: #5C4D8C;">
							<?php
							if ( 'administrator' === $r_slug ) {
								esc_html_e( 'Unrestricted Practice Authority', 'vpdl-management' );
							} elseif ( 'vpdl_manager' === $r_slug ) {
								esc_html_e( 'Operations & Accounting Management', 'vpdl-management' );
							} else {
								esc_html_e( 'Terminal Intake & Estimations', 'vpdl-management' );
							}
							?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
</div>