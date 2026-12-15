<?php
/**
 * View: VPDL Financial Ledger, HMRC VAT & Accounting Center (Multi-Page Router)
 * File: views/accounts/accounts.php
 *
 * @package VPDLManagement
 * @version 1.3.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! current_user_can( 'manage_options' ) && ! current_user_can( 'vpdl_view_finances' ) ) {
	wp_die( esc_html__( 'Access Denied: Financial privileges required.', 'vpdl-management' ), 403 );
}

global $wpdb;

$t_accounts = $wpdb->prefix . 'vpdl_accounts';
$currency   = (string) get_option( 'vpdl_currency', '£' );
$vat_rate   = (float) get_option( 'vpdl_vat_rate', 20.00 );
$vat_number = (string) get_option( 'vpdl_vat_number', '' );
$base_url   = admin_url( 'admin.php?page=vpdl&view=accounts' );
$is_admin   = current_user_can( 'manage_options' ) || current_user_can( 'vpdl_manage_settings' );

// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$kpi_row = $wpdb->get_row(
	"SELECT
		COALESCE(SUM(CASE WHEN type = 'Income' THEN amount ELSE 0.00 END), 0.00) AS total_income,
		COALESCE(SUM(CASE WHEN type = 'Expense' THEN amount ELSE 0.00 END), 0.00) AS total_expense,
		COALESCE(SUM(CASE WHEN type = 'Income' THEN vat_collected ELSE 0.00 END), 0.00) AS output_vat,
		COALESCE(SUM(CASE WHEN type = 'Expense' THEN vat_collected ELSE 0.00 END), 0.00) AS input_vat
	 FROM {$t_accounts}"
);
// phpcs:enable

$total_income  = (float) ( $kpi_row->total_income ?? 0.00 );
$total_expense = (float) ( $kpi_row->total_expense ?? 0.00 );
$output_vat    = (float) ( $kpi_row->output_vat ?? 0.00 );
$input_vat     = (float) ( $kpi_row->input_vat ?? 0.00 );

$net_margin  = $total_income - $total_expense;
$net_vat_due = $output_vat - $input_vat;

$raw_sub = isset( $_GET['sub'] ) ? sanitize_key( wp_unslash( $_GET['sub'] ) ) : '';
if ( '' === $raw_sub && isset( $_GET['tab'] ) ) {
	$tab_map = array(
		'overview' => 'overview',
		'outflows' => 'outflows',
		'inflows'  => 'inflows',
	);
	$t_val   = sanitize_key( wp_unslash( $_GET['tab'] ) );
	$raw_sub = $tab_map[ $t_val ] ?? 'overview';
}

$valid_subs  = array( 'overview', 'outflows', 'inflows', 'edit', 'delete' );
$current_sub = in_array( $raw_sub, $valid_subs, true ) ? $raw_sub : 'overview';

if ( 'delete' === $current_sub && ! $is_admin ) {
	$current_sub = 'overview';
}

$msg_code = isset( $_GET['msg'] ) ? sanitize_key( wp_unslash( $_GET['msg'] ) ) : '';

$csv_url = wp_nonce_url(
	add_query_arg(
		array(
			'page'              => 'vpdl',
			'view'              => 'accounts',
			'export_ledger_csv' => '1',
		),
		admin_url( 'admin.php' )
	),
	'vpdl_export_ledger'
);

$alerts = array(
	'entry_saved'      => array( 'msg' => __( 'Financial entry recorded in the fiscal ledger.', 'vpdl-management' ), 'type' => 'success' ),
	'entry_updated'    => array( 'msg' => __( 'Ledger transaction updated successfully.', 'vpdl-management' ), 'type' => 'success' ),
	'entry_deleted'    => array( 'msg' => __( 'Ledger transaction permanently removed.', 'vpdl-management' ), 'type' => 'success' ),
	'err_missing_data' => array( 'msg' => __( 'Please enter a valid description/payee and positive amount.', 'vpdl-management' ), 'type' => 'error' ),
	'err_forbidden'    => array( 'msg' => __( 'Security Error: Action not permitted.', 'vpdl-management' ), 'type' => 'error' ),
);
?>

<div class="vpdl-acc-container" id="vpdlAccountsModule">
	<style>
		.vpdl-acc-container .vpdl-acc-header-card {
			border-left: 4px solid #D71920;
		}
		.vpdl-acc-container .vpdl-acc-header-icon {
			background: #0B0B0D !important;
			color: #ffffff !important;
		}
		.vpdl-acc-container .vpdl-pill-vat {
			background: rgba(92, 77, 140, 0.12) !important;
			color: #5C4D8C !important;
			border: 1px solid rgba(92, 77, 140, 0.28);
		}
		.vpdl-acc-container .vpdl-acc-btn-csv {
			background: #0B0B0D !important;
			color: #ffffff !important;
			border-color: #0B0B0D !important;
		}
		.vpdl-acc-container .vpdl-acc-kpi-box:nth-child(1) { border-top: 3px solid #5482B9; }
		.vpdl-acc-container .vpdl-acc-kpi-box:nth-child(2) { border-top: 3px solid #D71920; }
		.vpdl-acc-container .vpdl-acc-kpi-box:nth-child(3) { border-top: 3px solid #0B0B0D; }
		.vpdl-acc-container .vpdl-acc-kpi-box:nth-child(4) { border-top: 3px solid #5C4D8C; }
		.vpdl-acc-container .vpdl-acc-tab-btn.vpdl-is-active,
		.vpdl-acc-container .vpdl-acc-tab-btn.is-active {
			background: #D71920 !important;
			color: #ffffff !important;
			border-color: #D71920 !important;
		}
		.vpdl-acc-container .vpdl-acc-alert-error {
			border-left: 4px solid #D71920 !important;
			color: #D71920 !important;
		}
		.vpdl-acc-container .vpdl-acc-alert-success {
			border-left: 4px solid #5482B9 !important;
			color: #0B0B0D !important;
		}
	</style>

	<?php if ( isset( $alerts[ $msg_code ] ) ) : ?>
		<div class="vpdl-acc-alert vpdl-no-print <?php echo 'error' === $alerts[ $msg_code ]['type'] ? 'vpdl-acc-alert-error' : 'vpdl-acc-alert-success'; ?>">
			<?php echo vpdl_get_svg( 'error' === $alerts[ $msg_code ]['type'] ? 'close' : 'check', '', 16 ); ?>
			<span><?php echo esc_html( $alerts[ $msg_code ]['msg'] ); ?></span>
		</div>
	<?php endif; ?>

	<!-- Header Panel -->
	<div class="vpdl-acc-card vpdl-acc-header-card vpdl-no-print">
		<div class="vpdl-acc-header-left">
			<div class="vpdl-acc-header-icon">
				<?php echo vpdl_get_svg( 'accounts', '', 22 ); ?>
			</div>
			<div>
				<h2 class="vpdl-acc-header-title"><?php esc_html_e( 'Accounts, VAT Ledger & Financial Control', 'vpdl-management' ); ?></h2>
				<div class="vpdl-acc-header-subtitle">
					<?php esc_html_e( 'Practice cash inflows, expense outflows, HMRC output/input VAT reconciliation & CSV export.', 'vpdl-management' ); ?>
				</div>
			</div>
		</div>

		<div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
			<?php if ( ! empty( $vat_number ) ) : ?>
				<span class="vpdl-acc-pill vpdl-pill-vat">
					<?php
					printf(
						/* translators: %s: VAT registration number */
						esc_html__( 'VAT: %s', 'vpdl-management' ),
						esc_html( $vat_number )
					);
					?>
				</span>
			<?php endif; ?>
			<a href="<?php echo esc_url( $csv_url ); ?>" class="vpdl-acc-btn-csv" style="text-decoration: none;">
				<?php echo vpdl_get_svg( 'download', '', 14 ); ?>
				<span><?php esc_html_e( 'Export Ledger CSV', 'vpdl-management' ); ?></span>
			</a>
		</div>
	</div>

	<!-- Top KPI Summary Grid -->
	<div class="vpdl-acc-kpi-grid">
		<div class="vpdl-acc-card vpdl-acc-kpi-box">
			<div class="vpdl-acc-kpi-lbl"><?php esc_html_e( 'Total Income (Inflows)', 'vpdl-management' ); ?></div>
			<div class="vpdl-acc-kpi-val" style="color: #5482B9; font-family: monospace;"><?php echo esc_html( $currency . ' ' . number_format( $total_income, 2 ) ); ?></div>
			<div class="vpdl-acc-kpi-sub">
				<?php
				printf(
					/* translators: 1: currency symbol, 2: output VAT amount */
					esc_html__( 'Output VAT: %1$s%2$s', 'vpdl-management' ),
					esc_html( $currency ),
					esc_html( number_format( $output_vat, 2 ) )
				);
				?>
			</div>
		</div>

		<div class="vpdl-acc-card vpdl-acc-kpi-box">
			<div class="vpdl-acc-kpi-lbl"><?php esc_html_e( 'Total Expenses (Outflows)', 'vpdl-management' ); ?></div>
			<div class="vpdl-acc-kpi-val" style="color: #D71920; font-family: monospace;"><?php echo esc_html( $currency . ' ' . number_format( $total_expense, 2 ) ); ?></div>
			<div class="vpdl-acc-kpi-sub">
				<?php
				printf(
					/* translators: 1: currency symbol, 2: input VAT amount */
					esc_html__( 'Input VAT: %1$s%2$s', 'vpdl-management' ),
					esc_html( $currency ),
					esc_html( number_format( $input_vat, 2 ) )
				);
				?>
			</div>
		</div>

		<div class="vpdl-acc-card vpdl-acc-kpi-box">
			<div class="vpdl-acc-kpi-lbl"><?php esc_html_e( 'Net Margin', 'vpdl-management' ); ?></div>
			<div class="vpdl-acc-kpi-val" style="color: <?php echo $net_margin >= 0 ? '#5482B9' : '#D71920'; ?>; font-family: monospace;">
				<?php echo esc_html( $currency . ' ' . number_format( $net_margin, 2 ) ); ?>
			</div>
			<div class="vpdl-acc-kpi-sub"><?php esc_html_e( 'Inflows minus Outflows', 'vpdl-management' ); ?></div>
		</div>

		<div class="vpdl-acc-card vpdl-acc-kpi-box">
			<div class="vpdl-acc-kpi-lbl"><?php esc_html_e( 'Net HMRC VAT Position', 'vpdl-management' ); ?></div>
			<div class="vpdl-acc-kpi-val" style="color: #5C4D8C; font-family: monospace;"><?php echo esc_html( $currency . ' ' . number_format( $net_vat_due, 2 ) ); ?></div>
			<div class="vpdl-acc-kpi-sub"><?php esc_html_e( 'Output VAT minus Input VAT', 'vpdl-management' ); ?></div>
		</div>
	</div>

	<!-- Separate Sub-Pages Navigation Bar -->
	<nav class="vpdl-acc-tab-nav vpdl-no-print" aria-label="<?php esc_attr_e( 'Accounts Pages', 'vpdl-management' ); ?>">
		<a href="<?php echo esc_url( add_query_arg( 'sub', 'overview', $base_url ) ); ?>" class="vpdl-acc-tab-btn <?php echo ( 'overview' === $current_sub ) ? 'is-active vpdl-is-active' : ''; ?>" style="text-decoration: none;">
			<?php echo vpdl_get_svg( 'accounts', '', 18 ); ?>
			<span><?php esc_html_e( 'Overview & Log Entry', 'vpdl-management' ); ?></span>
		</a>

		<a href="<?php echo esc_url( add_query_arg( 'sub', 'outflows', $base_url ) ); ?>" class="vpdl-acc-tab-btn <?php echo in_array( $current_sub, array( 'outflows', 'edit', 'delete' ), true ) ? 'is-active vpdl-is-active' : ''; ?>" style="text-decoration: none;">
			<?php echo vpdl_get_svg( 'invoice', '', 18 ); ?>
			<span><?php esc_html_e( 'Expenses & Outflows', 'vpdl-management' ); ?></span>
		</a>

		<a href="<?php echo esc_url( add_query_arg( 'sub', 'inflows', $base_url ) ); ?>" class="vpdl-acc-tab-btn <?php echo ( 'inflows' === $current_sub ) ? 'is-active vpdl-is-active' : ''; ?>" style="text-decoration: none;">
			<?php echo vpdl_get_svg( 'receipt', '', 18 ); ?>
			<span><?php esc_html_e( 'Income & Settlements', 'vpdl-management' ); ?></span>
		</a>
	</nav>

	<!-- Load Active Sub-Page -->
	<div class="vpdl-acc-page-content" id="vpdlAccountsPageContent">
		<?php
		$base_dir  = realpath( __DIR__ );
		$page_file = $base_dir ? realpath( $base_dir . '/page-' . $current_sub . '.php' ) : false;

		if ( $page_file && 0 === strpos( $page_file, $base_dir . DIRECTORY_SEPARATOR ) && file_exists( $page_file ) ) {
			include $page_file;
		} else {
			echo '<div class="vpdl-acc-card vpdl-acc-table-wrap" style="text-align: center;">';
			echo '<p style="color: var(--vpdl-text-muted);">' . esc_html__( 'Accounts sub-page file not found:', 'vpdl-management' ) . ' <code>page-' . esc_html( $current_sub ) . '.php</code></p>';
			echo '</div>';
		}
		?>
	</div>

</div>