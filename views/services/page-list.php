<?php
/**
 * Services Page 1: Tariff Catalog Table for Selected Category
 * File: views/services/page-list.php
 *
 * @package VPDLManagement
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$cat_services = $wpdb->get_results(
	$wpdb->prepare( "SELECT * FROM {$t_services} WHERE category = %s ORDER BY code ASC, fee ASC", $active_cat )
);
// phpcs:enable
?>

<div class="vpdl-srv-card vpdl-srv-table-wrap">
	<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; gap: 12px; flex-wrap: wrap;">
		<h3 style="margin: 0; font-size: 15px; font-weight: 800; color: var(--vpdl-text-main);">
			<?php printf( esc_html__( '%s Standardized Service Rates', 'vpdl-management' ), esc_html( $active_cat ) ); ?> (<?php echo esc_html( (string) ( is_array( $cat_services ) ? count( $cat_services ) : 0 ) ); ?>)
		</h3>
		<a href="<?php echo esc_url( add_query_arg( array( 'sub' => 'add', 'cat' => $active_cat ), $base_url ) ); ?>" class="vpdl-srv-btn-view" style="text-decoration: none; background: var(--vpdl-accent); color: #ffffff; border-color: var(--vpdl-accent); padding: 8px 14px;">
			<?php echo vpdl_get_svg( 'plus', '', 14 ); ?>
			<span><?php printf( esc_html__( 'Add %s Item', 'vpdl-management' ), esc_html( $active_cat ) ); ?></span>
		</a>
	</div>

	<div class="vpdl-srv-responsive-table">
		<table class="vpdl-srv-table">
			<thead>
				<tr>
					<th style="width: 110px;"><?php esc_html_e( 'Code', 'vpdl-management' ); ?></th>
					<th><?php esc_html_e( 'Service / Scope Description', 'vpdl-management' ); ?></th>
					<th style="text-align: right; width: 150px;"><?php esc_html_e( 'Base Fee (Ex. VAT)', 'vpdl-management' ); ?></th>
					<th class="vpdl-th-right" style="width: 170px;"><?php esc_html_e( 'Actions', 'vpdl-management' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php if ( empty( $cat_services ) ) : ?>
					<tr>
						<td colspan="4" class="vpdl-srv-empty-state">
							<?php printf( esc_html__( 'No service tariff items found under %s.', 'vpdl-management' ), esc_html( $active_cat ) ); ?>
						</td>
					</tr>
				<?php else : ?>
					<?php
					foreach ( $cat_services as $srv ) :
						$edit_url = add_query_arg( array( 'sub' => 'edit', 'cat' => $active_cat, 'service_id' => absint( $srv->id ) ), $base_url );
						$del_url  = add_query_arg( array( 'sub' => 'delete', 'cat' => $active_cat, 'service_id' => absint( $srv->id ) ), $base_url );
						?>
						<tr>
							<td class="vpdl-srv-code-cell"><?php echo esc_html( (string) $srv->code ); ?></td>
							<td class="vpdl-srv-desc-cell"><?php echo esc_html( (string) $srv->description ); ?></td>
							<td class="vpdl-srv-fee-cell"><?php echo esc_html( $currency . ' ' . number_format( (float) $srv->fee, 2 ) ); ?></td>
							<td class="vpdl-srv-actions-cell">
								<a href="<?php echo esc_url( $edit_url ); ?>" class="vpdl-srv-btn-view" style="text-decoration: none;">
									<?php echo vpdl_get_svg( 'edit', '', 13 ); ?>
									<span><?php esc_html_e( 'Edit', 'vpdl-management' ); ?></span>
								</a>
								<a href="<?php echo esc_url( $del_url ); ?>" class="vpdl-srv-btn-view" style="text-decoration: none; color: #ef4444; border-color: rgba(239, 68, 68, 0.25);">
									<?php echo vpdl_get_svg( 'trash', '', 13 ); ?>
									<span><?php esc_html_e( 'Delete', 'vpdl-management' ); ?></span>
								</a>
							</td>
						</tr>
					<?php endforeach; ?>
				<?php endif; ?>
			</tbody>
		</table>
	</div>
</div>