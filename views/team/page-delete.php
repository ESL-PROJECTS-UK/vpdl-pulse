<?php
/**
 * Team Page 6: Dedicated Personnel Delete Confirmation Page
 * File: views/team/page-delete.php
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

if ( ! $single_user || (int) $single_user->ID === get_current_user_id() ) :
	?>
	<div class="vpdl-card" style="padding: 32px; text-align: center;">
		<p style="color: var(--vpdl-text-muted); margin-bottom: 16px;">
			<?php echo ( $single_user && (int) $single_user->ID === get_current_user_id() ) ? esc_html__( 'You cannot delete your own currently logged-in account.', 'vpdl-management' ) : esc_html__( 'Requested staff account was not found.', 'vpdl-management' ); ?>
		</p>
		<a href="<?php echo esc_url( $dir_url ); ?>" style="padding: 8px 16px; border-radius: 8px; font-size: 12.5px; font-weight: 700; text-decoration: none; background: var(--vpdl-accent); color: #ffffff; display: inline-flex; align-items: center; gap: 6px;">
			<?php echo vpdl_get_svg( 'arrow_left', '', 14 ); ?>
			<span><?php esc_html_e( 'Back to Roster', 'vpdl-management' ); ?></span>
		</a>
	</div>
	<?php
	return;
endif;

$u_roles   = (array) $single_user->roles;
$curr_r    = reset( $u_roles ) ?: 'vpdl_salesman';
$role_info = $defined_roles[ $curr_r ] ?? $defined_roles['vpdl_salesman'];
$u_job     = get_user_meta( $single_user->ID, 'vpdl_job_title', true ) ?: $role_info['name'];
?>

<div class="vpdl-card" style="padding: 28px; max-width: 640px; margin: 0 auto; border: 2px solid #ef4444;">
	<div style="display: flex; align-items: center; gap: 12px; border-bottom: 1px solid var(--vpdl-border-color); padding-bottom: 16px; margin-bottom: 20px;">
		<div style="width: 42px; height: 42px; border-radius: 10px; background: rgba(239, 68, 68, 0.1); color: #ef4444; display: flex; align-items: center; justify-content: center;">
			<?php echo vpdl_get_svg( 'trash', '', 20 ); ?>
		</div>
		<div>
			<h3 style="margin: 0; font-size: 17px; font-weight: 800; color: #ef4444;">
				<?php esc_html_e( 'Confirm Personnel Account Deletion', 'vpdl-management' ); ?> (@<?php echo esc_html( $single_user->user_login ); ?>)
			</h3>
			<div style="font-size: 12px; color: var(--vpdl-text-muted); margin-top: 2px;">
				<?php esc_html_e( 'This action will permanently remove the WordPress user account and revoke all VPDL access. This cannot be undone.', 'vpdl-management' ); ?>
			</div>
		</div>
	</div>

	<div style="background: rgba(239, 68, 68, 0.04); border: 1px solid rgba(239, 68, 68, 0.2); border-radius: 8px; padding: 16px; margin-bottom: 24px; line-height: 1.7;">
		<div style="font-size: 13.5px;">
			<strong><?php esc_html_e( 'Full Name:', 'vpdl-management' ); ?></strong>
			<span><?php echo esc_html( $single_user->display_name ); ?></span>
		</div>
		<div style="font-size: 13.5px;">
			<strong><?php esc_html_e( 'Email Address:', 'vpdl-management' ); ?></strong>
			<span style="font-family: monospace;"><?php echo esc_html( $single_user->user_email ); ?></span>
		</div>
		<div style="font-size: 13.5px;">
			<strong><?php esc_html_e( 'Discipline & Role:', 'vpdl-management' ); ?></strong>
			<span><?php echo esc_html( $u_job ); ?> (<?php echo esc_html( $role_info['name'] ); ?>)</span>
		</div>
	</div>

	<form method="POST" action="<?php echo esc_url( $dir_url ); ?>" style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
		<?php wp_nonce_field( 'vpdl_secure_action', 'vpdl_action_nonce' ); ?>
		<input type="hidden" name="vpdl_action" value="delete_team_member">
		<input type="hidden" name="user_id" value="<?php echo esc_attr( (string) $single_user->ID ); ?>">

		<button type="submit" class="button" style="height: 42px; padding: 0 24px; font-weight: 700; border-radius: 8px; background: #ef4444; color: #ffffff; border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 8px;">
			<?php echo vpdl_get_svg( 'trash', '', 15 ); ?>
			<span><?php esc_html_e( 'Yes, Permanently Delete Account', 'vpdl-management' ); ?></span>
		</button>

		<a href="<?php echo esc_url( $dir_url ); ?>" style="padding: 10px 20px; border-radius: 8px; font-size: 13px; font-weight: 700; text-decoration: none; background: var(--vpdl-card-bg); border: 1px solid var(--vpdl-border-color); color: var(--vpdl-text-main); display: inline-flex; align-items: center; gap: 6px;">
			<?php echo vpdl_get_svg( 'close', '', 14 ); ?>
			<span><?php esc_html_e( 'Cancel & Go Back', 'vpdl-management' ); ?></span>
		</a>
	</form>
</div>