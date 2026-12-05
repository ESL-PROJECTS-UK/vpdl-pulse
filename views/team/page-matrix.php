<?php
/**
 * Team Page 3: Role-Based Access Control (RBAC) Entitlements Map
 * File: views/team/page-matrix.php
 *
 * @package VPDLManagement
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<div class="vpdl-card" style="padding: 24px;">
	<div style="margin-bottom: 18px;">
		<h3 style="margin: 0; font-size: 16px; font-weight: 800; color: var(--vpdl-text-main);">
			<?php esc_html_e( 'Role-Based Access Control (RBAC) Entitlements Map', 'vpdl-management' ); ?>
		</h3>
		<p style="margin: 4px 0 0 0; font-size: 12px; color: var(--vpdl-text-muted);">
			<?php esc_html_e( 'Every role switch instantly adjusts capabilities across terminal view, invoicing, and audit statements.', 'vpdl-management' ); ?>
		</p>
	</div>

	<table class="vpdl-tbl">
		<thead>
			<tr>
				<th><?php esc_html_e( 'Security Role / Tier', 'vpdl-management' ); ?></th>
				<th><?php esc_html_e( 'Assigned Capability Entitlements', 'vpdl-management' ); ?></th>
				<th><?php esc_html_e( 'Operating Authority', 'vpdl-management' ); ?></th>
			</tr>
		</thead>
		<tbody>
			<?php foreach ( $defined_roles as $r_slug => $r_info ) : ?>
				<tr>
					<td>
						<strong style="color: var(--vpdl-text-main); font-size: 13.5px;"><?php echo esc_html( $r_info['name'] ); ?></strong>
						<div style="font-family: monospace; font-size: 11px; color: var(--vpdl-text-muted); margin-top: 2px;"><?php echo esc_html( $r_slug ); ?></div>
					</td>
					<td>
						<div style="display: flex; gap: 6px; flex-wrap: wrap;">
							<?php foreach ( $r_info['caps'] as $cap ) : ?>
								<span class="vpdl-role-pill" style="background: rgba(255, 255, 255, 0.05); border: 1px solid var(--vpdl-border-color); color: var(--vpdl-text-main);">
									<?php echo vpdl_get_svg( 'check', '', 12 ); ?>
									<span><?php echo esc_html( $cap ); ?></span>
								</span>
							<?php endforeach; ?>
						</div>
					</td>
					<td style="font-size: 12px; color: var(--vpdl-text-muted);">
						<?php
						echo 'administrator' === $r_slug
							? esc_html__( 'Unrestricted Practice Authority', 'vpdl-management' )
							: ( 'vpdl_manager' === $r_slug
								? esc_html__( 'Operations & Accounting Management', 'vpdl-management' )
								: esc_html__( 'Terminal Intake & Estimations', 'vpdl-management' )
							);
						?>
					</td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
</div>