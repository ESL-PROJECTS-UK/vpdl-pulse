<?php
/**
 * Team Page 6: Dedicated Personnel Delete Confirmation Page
 * File: views/team/page-delete.php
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
		'color' => '#D71920',
	),
	'vpdl_manager'  => array(
		'name'  => __( 'Operations Manager', 'vpdl-management' ),
		'color' => '#5C4D8C',
	),
	'vpdl_salesman' => array(
		'name'  => __( 'Specialist / Estimator', 'vpdl-management' ),
		'color' => '#5482B9',
	),
);

$target_id   = isset( $_GET['user_id'] ) ? absint( $_GET['user_id'] ) : 0;
$single_user = $target_id > 0 ? get_userdata( $target_id ) : null;

if ( ! $single_user || (int) $single_user->ID === (int) get_current_user_id() ) :
	?>
	<div class="vpdl-card" style="padding: 32px; text-align: center; border-top: 4px solid #D71920;">
		<p style="color: var(--vpdl-text-muted); margin-bottom: 16px;">
			<?php
			echo ( $single_user && (int) $single_user->ID === (int) get_current_user_id() )
				? esc_html__( 'You cannot delete your own currently logged-in account.', 'vpdl-management' )
				: esc_html__( 'Requested staff account was not found.', 'vpdl-management' );
			?>
		</p>
		<a href="<?php echo esc_url( $dir_url ); ?>" style="padding: 8px 16px; border-radius: 8px; font-size: 12.5px; font-weight: 700; text-decoration: none; background: #D71920; color: #ffffff; display: inline-flex; align-items: center; gap: 6px;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'arrow_left', '', 14 ) : ''; ?>
			<span><?php esc_html_e( 'Back to Roster', 'vpdl-management' ); ?></span>
		</a>
	</div>
	<?php
	return;
endif;

$u_roles   = (array) $single_user->roles;
$curr_r    = reset( $u_roles ) ?: 'vpdl_salesman';
$role_info = $defined_roles[ $curr_r ] ?? $defined_roles['vpdl_salesman'];
$u_job     = get_user_meta( $single_user->ID, 'vpdl_job_title', true ) ?: (string) $role_info['name'];
?>

<style>
	.vpdl-team-delete-root {
		border: 2px solid #D71920 !important;
		border-top: 4px solid #D71920 !important;
	}
	.vpdl-team-delete-root .vpdl-btn-del-member {
		height: 42px;
		padding: 0 24px;
		font-weight: 700;
		border-radius: 8px;
		background: #D71920 !important;
		color: #ffffff !important;
		border: 1px solid #D71920 !important;
		cursor: pointer;
		display: inline-flex;
		align-items: center;
		gap: 8px;
	}
	.vpdl-team-delete-root .vpdl-btn-del-member:hover {
		background: #B01218 !important;
		border-color: #B01218 !important;
	}
</style>

<div class="vpdl-card vpdl-team-delete-root" id="vpdlTeamDeleteCard" style="padding: 28px; max-width: 640px; margin: 0 auto;">
	<div style="display: flex; align-items: center; gap: 12px; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 16px; margin-bottom: 20px;">
		<div style="width: 42px; height: 42px; border-radius: 10px; background: rgba(215, 25, 32, 0.12); color: #D71920; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'trash', '', 20 ) : ''; ?>
		</div>
		<div>
			<div style="font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #5C4D8C; margin-bottom: 2px;">
				<?php esc_html_e( 'PERMANENT STAFF ACCOUNT REVOCATION', 'vpdl-management' ); ?>
			</div>
			<h3 style="margin: 0; font-size: 17px; font-weight: 800; color: #D71920;">
				<?php esc_html_e( 'Confirm Personnel Account Deletion', 'vpdl-management' ); ?>
				(<span style="font-family: monospace; color: #5482B9;">@<?php echo esc_html( (string) $single_user->user_login ); ?></span>)
			</h3>
			<div style="font-size: 12px; color: var(--vpdl-text-muted); margin-top: 2px;">
				<?php esc_html_e( 'This action will permanently remove the WordPress user account and revoke all VPDL access. This cannot be undone.', 'vpdl-management' ); ?>
			</div>
		</div>
	</div>

	<div style="background: rgba(215, 25, 32, 0.05); border: 1px solid rgba(215, 25, 32, 0.24); border-left: 4px solid #D71920; border-radius: 8px; padding: 16px; margin-bottom: 24px; line-height: 1.75; color: #0B0B0D;">
		<div style="font-size: 13.5px;">
			<strong><?php esc_html_e( 'Full Name:', 'vpdl-management' ); ?></strong>
			<span><?php echo esc_html( (string) $single_user->display_name ); ?></span>
		</div>
		<div style="font-size: 13.5px;">
			<strong><?php esc_html_e( 'Email Address:', 'vpdl-management' ); ?></strong>
			<span style="font-family: monospace; font-weight: 700; color: #5482B9;"><?php echo esc_html( (string) $single_user->user_email ); ?></span>
		</div>
		<div style="font-size: 13.5px;">
			<strong><?php esc_html_e( 'Discipline & Role:', 'vpdl-management' ); ?></strong>
			<span><?php echo esc_html( (string) $u_job ); ?></span>
			(<strong style="color: #5C4D8C;"><?php echo esc_html( (string) $role_info['name'] ); ?></strong>)
		</div>
	</div>

	<form method="POST" action="<?php echo esc_url( $dir_url ); ?>" id="vpdlTeamDeleteForm" style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
		<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
		<input type="hidden" name="vpdl_action" value="delete_team_member">
		<input type="hidden" name="return_view" value="team">
		<input type="hidden" name="user_id" value="<?php echo esc_attr( (string) $single_user->ID ); ?>">

		<button type="submit" class="button vpdl-btn-del-member">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'trash', '', 15 ) : ''; ?>
			<span><?php esc_html_e( 'Yes, Permanently Delete Account', 'vpdl-management' ); ?></span>
		</button>

		<a href="<?php echo esc_url( $dir_url ); ?>" style="padding: 10px 20px; border-radius: 8px; font-size: 13px; font-weight: 700; text-decoration: none; background: var(--vpdl-card-bg); border: 1px solid var(--vpdl-border-color); color: var(--vpdl-text-main); display: inline-flex; align-items: center; gap: 6px;">
			<?php echo function_exists( 'vpdl_get_svg' ) ? vpdl_get_svg( 'close', '', 14 ) : ''; ?>
			<span><?php esc_html_e( 'Cancel & Go Back', 'vpdl-management' ); ?></span>
		</a>
	</form>
</div>