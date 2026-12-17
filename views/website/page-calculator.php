<?php
/**
 * Website Sub-Page 4: Public Quote Calculator (100% Dynamic, English Labels & Repeaters)
 * File: views/website/page-calculator.php
 *
 * @package VPDLManagement
 * @version 1.7.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! current_user_can( 'manage_options' ) ) {
	wp_die( esc_html__( 'Access Denied.', 'vpdl-management' ), 403 );
}

$base_url = isset( $base_url ) ? (string) $base_url : admin_url( 'admin.php?page=vpdl&view=website' );
$saved    = false;

if ( isset( $_POST['vpdl_calc_repeater_save'] ) && isset( $_POST['vpdl_calc_repeater_nonce'] ) ) {
	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['vpdl_calc_repeater_nonce'] ) ), 'vpdl_calc_repeater_save_action' ) ) {
		wp_die( esc_html__( 'Security verification failed. Please try again.', 'vpdl-management' ), 403 );
	}

	if ( isset( $_POST['vpdl_web'] ) && is_array( $_POST['vpdl_web'] ) ) {
		$raw_web = wp_unslash( $_POST['vpdl_web'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		foreach ( $raw_web as $key => $val ) {
			if ( is_array( $val ) ) {
				continue;
			}
			$clean_key = 'vpdl_web_' . sanitize_key( $key );
			if ( false !== strpos( $key, 'url' ) || false !== strpos( $key, 'link' ) ) {
				update_option( $clean_key, esc_url_raw( (string) $val ) );
			} elseif ( 'calc_hero_title' === $key ) {
				update_option( $clean_key, wp_kses( (string) $val, array( 'span' => array( 'class' => array() ) ) ) );
			} elseif ( false !== strpos( $key, 'desc' ) || false !== strpos( $key, 'note' ) || false !== strpos( $key, 'lead' ) || false !== strpos( $key, 'subtext' ) ) {
				update_option( $clean_key, sanitize_textarea_field( (string) $val ) );
			} else {
				update_option( $clean_key, sanitize_text_field( (string) $val ) );
			}
		}
	}

	// 1. Save Stats Repeater.
	$stats_out = array();
	if ( isset( $_POST['vpdl_calc_stats'] ) && is_array( $_POST['vpdl_calc_stats'] ) ) {
		$raw_stats = wp_unslash( $_POST['vpdl_calc_stats'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		foreach ( $raw_stats as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			$label = sanitize_text_field( (string) ( $row['label'] ?? '' ) );
			$sub   = sanitize_text_field( (string) ( $row['sub'] ?? '' ) );
			if ( '' !== $label || '' !== $sub ) {
				$stats_out[] = array( 'label' => $label, 'sub' => $sub );
			}
		}
	}
	update_option( 'vpdl_web_calc_stats', $stats_out );

	// 2. Save Typology Repeater.
	$typologies_out = array();
	if ( isset( $_POST['vpdl_calc_typologies'] ) && is_array( $_POST['vpdl_calc_typologies'] ) ) {
		$raw_typ = wp_unslash( $_POST['vpdl_calc_typologies'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		foreach ( $raw_typ as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			$slug  = sanitize_key( (string) ( $row['slug'] ?? '' ) );
			$title = sanitize_text_field( (string) ( $row['title'] ?? '' ) );
			$sub   = sanitize_text_field( (string) ( $row['sub'] ?? '' ) );
			if ( '' !== $title ) {
				$typologies_out[] = array(
					'slug'  => '' !== $slug ? $slug : sanitize_title( $title ),
					'title' => $title,
					'sub'   => $sub,
				);
			}
		}
	}
	update_option( 'vpdl_web_calc_typologies', $typologies_out );

	// 3. Save Service Disciplines Repeater.
	$disciplines_out = array();
	if ( isset( $_POST['vpdl_calc_disciplines'] ) && is_array( $_POST['vpdl_calc_disciplines'] ) ) {
		$raw_disc = wp_unslash( $_POST['vpdl_calc_disciplines'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		foreach ( $raw_disc as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			$slug    = sanitize_key( (string) ( $row['slug'] ?? '' ) );
			$title   = sanitize_text_field( (string) ( $row['title'] ?? '' ) );
			$badge   = sanitize_text_field( (string) ( $row['badge'] ?? '' ) );
			$desc    = sanitize_textarea_field( (string) ( $row['desc'] ?? '' ) );
			$fee     = (float) ( $row['fee'] ?? 0 );
			$checked = ! empty( $row['default_checked'] ) ? 1 : 0;
			if ( '' !== $title ) {
				$disciplines_out[] = array(
					'slug'            => '' !== $slug ? $slug : sanitize_title( $title ),
					'title'           => $title,
					'badge'           => $badge,
					'desc'            => $desc,
					'fee'             => number_format( max( 0, $fee ), 2, '.', '' ),
					'default_checked' => $checked,
				);
			}
		}
	}
	update_option( 'vpdl_web_calc_disciplines', $disciplines_out );

	$saved = true;
}

$get_val = static function ( $key, $default = '' ) {
	$v = get_option( 'vpdl_web_' . $key, $default );
	return ( '' === $v || false === $v ) ? $default : (string) $v;
};

$stats_list = get_option( 'vpdl_web_calc_stats', array() );
if ( ! is_array( $stats_list ) || empty( $stats_list ) ) {
	$stats_list = array(
		array( 'label' => '60 Seconds', 'sub' => 'Instant Live Estimate' ),
		array( 'label' => '100% Fixed', 'sub' => 'Transparent Tariff Schedule' ),
		array( 'label' => 'Zero Obligation', 'sub' => 'Free Preliminary Assessment' ),
		array( 'label' => 'Save up to 25%', 'sub' => 'Integrated Multi-Stage Bundles' ),
	);
}

$typology_list = get_option( 'vpdl_web_calc_typologies', array() );
if ( ! is_array( $typology_list ) || empty( $typology_list ) ) {
	$typology_list = array(
		array( 'slug' => 'extension', 'title' => 'Rear / Side Extension', 'sub' => 'Single / Double Storey Enlargement' ),
		array( 'slug' => 'loft', 'title' => 'Loft / Mansard Conversion', 'sub' => 'Dormer, Velux or Hip-to-Gable' ),
		array( 'slug' => 'newbuild', 'title' => 'New Build Housing', 'sub' => 'Bespoke Dwellings & Infill Schemes' ),
		array( 'slug' => 'conversion', 'title' => 'Flat / HMO Conversion', 'sub' => 'Commercial Class MA / Multi-Unit' ),
	);
}

$discipline_list = get_option( 'vpdl_web_calc_disciplines', array() );
if ( ! is_array( $discipline_list ) || empty( $discipline_list ) ) {
	$discipline_list = array(
		array( 'slug' => 'planning', 'title' => 'Town Planning & Prior Approval', 'badge' => 'Planning', 'desc' => 'Laser survey coordination, Permitted Development Class MA prior approval, Lawful Development Certificates, or full council planning applications.', 'fee' => '850.00', 'default_checked' => 1 ),
		array( 'slug' => 'architecture', 'title' => 'Architectural Design & 3D Modeling', 'badge' => 'Architecture', 'desc' => '3D Revit BIM digital twins, photorealistic exterior renders, spatial layouts, and detailed Building Regulations construction sets (Parts A–S).', 'fee' => '925.00', 'default_checked' => 1 ),
		array( 'slug' => 'structural', 'title' => 'Structural Calculations & Design', 'badge' => 'Structural', 'desc' => 'Chartered Eurocode 3 engineering calculation booklet, universal steel beams (RSJs), padstone bearings, moment connections, and Building Control packs.', 'fee' => '975.00', 'default_checked' => 1 ),
		array( 'slug' => 'surveys', 'title' => 'Party Wall & Building Surveys', 'badge' => 'Party Wall', 'desc' => 'Party Wall etc. Act 1996 statutory notices (Sections 1, 2, 6), photographic schedules of condition, and legally binding neighbor dispute awards.', 'fee' => '725.00', 'default_checked' => 0 ),
		array( 'slug' => 'management', 'title' => 'Project & Site Management', 'badge' => 'Management', 'desc' => 'Tender pack compilation, contractor vetting, JCT Minor Works contract administration, interim payment certifications, and milestone hold-point sign-offs.', 'fee' => '2475.00', 'default_checked' => 0 ),
	);
}
?>

<style>
	.vpdl-calc-section {
		border: 1px solid var(--vpdl-border-color);
		border-radius: 10px;
		padding: 20px 22px;
		margin-bottom: 22px;
		background: var(--vpdl-card-bg);
	}
	.vpdl-calc-section-hdr {
		display: flex;
		justify-content: space-between;
		align-items: flex-start;
		gap: 12px;
		flex-wrap: wrap;
		border-bottom: 1px solid var(--vpdl-border-color);
		padding-bottom: 12px;
		margin-bottom: 16px;
	}
	.vpdl-calc-sec-title {
		font-size: 14px;
		font-weight: 800;
		color: #0B0B0D;
		margin: 0 0 2px 0;
	}
	.vpdl-calc-sec-desc {
		font-size: 12px;
		color: var(--vpdl-text-muted);
		margin: 0;
	}
	.vpdl-field-hint {
		display: block;
		font-size: 11px;
		color: var(--vpdl-text-muted);
		margin-top: 4px;
		line-height: 1.35;
	}
	.vpdl-rep-row {
		border: 1px solid var(--vpdl-border-color);
		border-left: 3px solid #5C4D8C;
		border-radius: 8px;
		padding: 14px;
		margin-bottom: 12px;
		background: rgba(92, 77, 140, 0.025);
	}
	.vpdl-rep-grid-3 {
		display: grid;
		grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
		gap: 14px;
	}
	.vpdl-btn-add-row {
		padding: 7px 14px;
		border-radius: 6px;
		background: #5482B9 !important;
		border: 1px solid #5482B9 !important;
		color: #ffffff !important;
		font-size: 12px;
		font-weight: 700;
		cursor: pointer;
	}
	.vpdl-btn-remove-row {
		padding: 5px 10px;
		border-radius: 6px;
		background: rgba(215, 25, 32, 0.10) !important;
		border: 1px solid rgba(215, 25, 32, 0.30) !important;
		color: #D71920 !important;
		font-size: 11.5px;
		font-weight: 700;
		cursor: pointer;
	}
</style>

<?php if ( $saved ) : ?>
	<div class="vpdl-web-notice"><?php esc_html_e( 'All Calculator settings and repeater items saved successfully.', 'vpdl-management' ); ?></div>
<?php endif; ?>

<form method="POST" action="<?php echo esc_url( add_query_arg( 'tab', 'calculator', $base_url ) ); ?>" id="vpdlCalcAdminForm">
	<?php wp_nonce_field( 'vpdl_calc_repeater_save_action', 'vpdl_calc_repeater_nonce' ); ?>
	<input type="hidden" name="vpdl_calc_repeater_save" value="1">
	<input type="hidden" name="active_tab" value="calculator">

	<!-- 1. Top Banner & Links -->
	<div class="vpdl-calc-section">
		<div class="vpdl-calc-section-hdr">
			<div>
				<h4 class="vpdl-calc-sec-title"><?php esc_html_e( '1. Top Banner & Action Links', 'vpdl-management' ); ?></h4>
				<p class="vpdl-calc-sec-desc"><?php esc_html_e( 'Controls the hero heading, description, phone number, and button links at the top of the Calculator page.', 'vpdl-management' ); ?></p>
			</div>
		</div>

		<div class="vpdl-web-grid-2">
			<div class="vpdl-web-field">
				<label><?php esc_html_e( 'Small Badge Text', 'vpdl-management' ); ?></label>
				<input type="text" name="vpdl_web[calc_hero_kicker]" value="<?php echo esc_attr( $get_val( 'calc_hero_kicker', 'Instant Tariff Assessment · 60-Second Turnaround' ) ); ?>">
				<small class="vpdl-field-hint"><?php esc_html_e( 'Shown inside the pill badge above the main heading.', 'vpdl-management' ); ?></small>
			</div>
			<div class="vpdl-web-field">
				<label><?php esc_html_e( 'Main Page Heading', 'vpdl-management' ); ?></label>
				<input type="text" name="vpdl_web[calc_hero_title]" value="<?php echo esc_attr( $get_val( 'calc_hero_title', 'INSTANT <span class="vpdl-highlight-brand">FEE ESTIMATOR.</span>' ) ); ?>">
				<small class="vpdl-field-hint"><?php esc_html_e( 'Use <span class="vpdl-highlight-brand">...</span> for highlighted text.', 'vpdl-management' ); ?></small>
			</div>
		</div>

		<div class="vpdl-web-field">
			<label><?php esc_html_e( 'Short Description Under Heading', 'vpdl-management' ); ?></label>
			<textarea name="vpdl_web[calc_hero_lead]" rows="2"><?php echo esc_textarea( $get_val( 'calc_hero_lead', 'Configure your development parameters across town planning, architectural BIM design, Eurocode structural calculations, and party wall surveying for a transparent, itemized estimate with budget VAT allowance breakdown.' ) ); ?></textarea>
		</div>

		<div class="vpdl-rep-grid-3">
			<div class="vpdl-web-field">
				<label><?php esc_html_e( 'Phone Number (Display)', 'vpdl-management' ); ?></label>
				<input type="text" name="vpdl_web[calc_phone_display]" value="<?php echo esc_attr( $get_val( 'calc_phone_display', '+447806990035' ) ); ?>">
				<small class="vpdl-field-hint"><?php esc_html_e( 'Shown to visitors on the Estimate card.', 'vpdl-management' ); ?></small>
			</div>
			<div class="vpdl-web-field">
				<label><?php esc_html_e( 'Phone Call Link', 'vpdl-management' ); ?></label>
				<input type="text" name="vpdl_web[calc_phone_link]" value="<?php echo esc_attr( $get_val( 'calc_phone_link', 'tel:+447806990035' ) ); ?>">
				<small class="vpdl-field-hint"><?php esc_html_e( 'Always start with tel:, e.g. tel:+447806990035', 'vpdl-management' ); ?></small>
			</div>
			<div class="vpdl-web-field">
				<label><?php esc_html_e( 'Consultation Form Action URL', 'vpdl-management' ); ?></label>
				<input type="url" name="vpdl_web[calc_consult_url]" value="<?php echo esc_attr( $get_val( 'calc_consult_url', home_url( '/consultation' ) ) ); ?>">
				<small class="vpdl-field-hint"><?php esc_html_e( 'Destination URL when the user submits the estimate form.', 'vpdl-management' ); ?></small>
			</div>
			<div class="vpdl-web-field">
				<label><?php esc_html_e( 'Guidelines Button URL', 'vpdl-management' ); ?></label>
				<input type="url" name="vpdl_web[calc_resources_url]" value="<?php echo esc_attr( $get_val( 'calc_resources_url', home_url( '/resources' ) ) ); ?>">
			</div>
			<div class="vpdl-web-field">
				<label><?php esc_html_e( 'Projects Button URL', 'vpdl-management' ); ?></label>
				<input type="url" name="vpdl_web[calc_projects_url]" value="<?php echo esc_attr( $get_val( 'calc_projects_url', home_url( '/projects' ) ) ); ?>">
			</div>
		</div>
	</div>

	<!-- 2. Hero Highlight Badges Repeater -->
	<div class="vpdl-calc-section">
		<div class="vpdl-calc-section-hdr">
			<div>
				<h4 class="vpdl-calc-sec-title"><?php esc_html_e( '2. Highlight Badges (Repeater)', 'vpdl-management' ); ?></h4>
				<p class="vpdl-calc-sec-desc"><?php esc_html_e( 'Add, edit, or remove the quick highlight items shown under the hero text (e.g., 60 Seconds, 100% Fixed).', 'vpdl-management' ); ?></p>
			</div>
			<button type="button" class="vpdl-btn-add-row" data-add-repeater="stats">+ <?php esc_html_e( 'Add Highlight', 'vpdl-management' ); ?></button>
		</div>
		<div id="vpdlRepStats">
			<?php foreach ( $stats_list as $i => $st ) : ?>
				<div class="vpdl-rep-row">
					<div style="display:flex;justify-content:flex-end;margin-bottom:6px;"><button type="button" class="vpdl-btn-remove-row"><?php esc_html_e( 'Remove', 'vpdl-management' ); ?></button></div>
					<div class="vpdl-web-grid-2" style="margin-bottom:0;">
						<div class="vpdl-web-field" style="margin-bottom:0;">
							<label><?php esc_html_e( 'Highlight Title', 'vpdl-management' ); ?></label>
							<input type="text" name="vpdl_calc_stats[<?php echo (int) $i; ?>][label]" value="<?php echo esc_attr( (string) ( $st['label'] ?? '' ) ); ?>">
						</div>
						<div class="vpdl-web-field" style="margin-bottom:0;">
							<label><?php esc_html_e( 'Short Caption', 'vpdl-management' ); ?></label>
							<input type="text" name="vpdl_calc_stats[<?php echo (int) $i; ?>][sub]" value="<?php echo esc_attr( (string) ( $st['sub'] ?? '' ) ); ?>">
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>

	<!-- 3. Step Headings & Subtexts -->
	<div class="vpdl-calc-section">
		<div class="vpdl-calc-section-hdr">
			<div>
				<h4 class="vpdl-calc-sec-title"><?php esc_html_e( '3. Calculator Step Titles & Instructions', 'vpdl-management' ); ?></h4>
				<p class="vpdl-calc-sec-desc"><?php esc_html_e( 'Update the badge label, heading, and short instruction for Steps 01, 02, and 03.', 'vpdl-management' ); ?></p>
			</div>
		</div>
		<div class="vpdl-rep-grid-3">
			<div class="vpdl-web-field"><label><?php esc_html_e( 'Step 01 Badge', 'vpdl-management' ); ?></label><input type="text" name="vpdl_web[calc_step1_badge]" value="<?php echo esc_attr( $get_val( 'calc_step1_badge', 'Step 01' ) ); ?>"></div>
			<div class="vpdl-web-field"><label><?php esc_html_e( 'Step 01 Heading', 'vpdl-management' ); ?></label><input type="text" name="vpdl_web[calc_step1_title]" value="<?php echo esc_attr( $get_val( 'calc_step1_title', 'Select Project Typology & Scale' ) ); ?>"></div>
			<div class="vpdl-web-field"><label><?php esc_html_e( 'Step 01 Instruction', 'vpdl-management' ); ?></label><input type="text" name="vpdl_web[calc_step1_subtext]" value="<?php echo esc_attr( $get_val( 'calc_step1_subtext', 'Choose your primary development scope and adjust estimated internal floor area:' ) ); ?>"></div>

			<div class="vpdl-web-field"><label><?php esc_html_e( 'Step 02 Badge', 'vpdl-management' ); ?></label><input type="text" name="vpdl_web[calc_step2_badge]" value="<?php echo esc_attr( $get_val( 'calc_step2_badge', 'Step 02' ) ); ?>"></div>
			<div class="vpdl-web-field"><label><?php esc_html_e( 'Step 02 Heading', 'vpdl-management' ); ?></label><input type="text" name="vpdl_web[calc_step2_title]" value="<?php echo esc_attr( $get_val( 'calc_step2_title', 'Select Practice Disciplines' ) ); ?>"></div>
			<div class="vpdl-web-field"><label><?php esc_html_e( 'Step 02 Instruction', 'vpdl-management' ); ?></label><input type="text" name="vpdl_web[calc_step2_subtext]" value="<?php echo esc_attr( $get_val( 'calc_step2_subtext', 'Toggle the statutory and technical services required for your scheme:' ) ); ?>"></div>

			<div class="vpdl-web-field"><label><?php esc_html_e( 'Step 03 Badge', 'vpdl-management' ); ?></label><input type="text" name="vpdl_web[calc_step3_badge]" value="<?php echo esc_attr( $get_val( 'calc_step3_badge', 'Step 03' ) ); ?>"></div>
			<div class="vpdl-web-field"><label><?php esc_html_e( 'Step 03 Heading', 'vpdl-management' ); ?></label><input type="text" name="vpdl_web[calc_step3_title]" value="<?php echo esc_attr( $get_val( 'calc_step3_title', 'Lock Estimate & Direct Brief Transmission' ) ); ?>"></div>
			<div class="vpdl-web-field"><label><?php esc_html_e( 'Step 03 Instruction', 'vpdl-management' ); ?></label><input type="text" name="vpdl_web[calc_step3_subtext]" value="<?php echo esc_attr( $get_val( 'calc_step3_subtext', 'Submit your calculated configuration directly to our principal engineering desk for preliminary verification:' ) ); ?>"></div>
		</div>
	</div>

	<!-- 4. Project Types Repeater -->
	<div class="vpdl-calc-section">
		<div class="vpdl-calc-section-hdr">
			<div>
				<h4 class="vpdl-calc-sec-title"><?php esc_html_e( '4. Project Types (Repeater)', 'vpdl-management' ); ?></h4>
				<p class="vpdl-calc-sec-desc"><?php esc_html_e( 'Manage the project type cards shown in Step 01 (Extension, Loft, New Build, Conversion, etc.).', 'vpdl-management' ); ?></p>
			</div>
			<button type="button" class="vpdl-btn-add-row" data-add-repeater="typology">+ <?php esc_html_e( 'Add Project Type', 'vpdl-management' ); ?></button>
		</div>
		<div id="vpdlRepTypologies">
			<?php foreach ( $typology_list as $i => $tp ) : ?>
				<div class="vpdl-rep-row">
					<div style="display:flex;justify-content:flex-end;margin-bottom:6px;"><button type="button" class="vpdl-btn-remove-row"><?php esc_html_e( 'Remove', 'vpdl-management' ); ?></button></div>
					<div class="vpdl-rep-grid-3">
						<div class="vpdl-web-field" style="margin-bottom:0;">
							<label><?php esc_html_e( 'Internal ID / Slug', 'vpdl-management' ); ?></label>
							<input type="text" name="vpdl_calc_typologies[<?php echo (int) $i; ?>][slug]" value="<?php echo esc_attr( (string) ( $tp['slug'] ?? '' ) ); ?>">
							<small class="vpdl-field-hint"><?php esc_html_e( 'Lowercase, no spaces (e.g. extension).', 'vpdl-management' ); ?></small>
						</div>
						<div class="vpdl-web-field" style="margin-bottom:0;">
							<label><?php esc_html_e( 'Project Type Name', 'vpdl-management' ); ?></label>
							<input type="text" name="vpdl_calc_typologies[<?php echo (int) $i; ?>][title]" value="<?php echo esc_attr( (string) ( $tp['title'] ?? '' ) ); ?>">
						</div>
						<div class="vpdl-web-field" style="margin-bottom:0;">
							<label><?php esc_html_e( 'Short Description', 'vpdl-management' ); ?></label>
							<input type="text" name="vpdl_calc_typologies[<?php echo (int) $i; ?>][sub]" value="<?php echo esc_attr( (string) ( $tp['sub'] ?? '' ) ); ?>">
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>

	<!-- 5. Floor Area Slider & VAT Settings -->
	<div class="vpdl-calc-section">
		<div class="vpdl-calc-section-hdr">
			<div>
				<h4 class="vpdl-calc-sec-title"><?php esc_html_e( '5. Floor Area Slider, Currency & VAT Budget Rate', 'vpdl-management' ); ?></h4>
				<p class="vpdl-calc-sec-desc"><?php esc_html_e( 'Set the floor area slider range, currency symbol, and VAT budget estimate percentage.', 'vpdl-management' ); ?></p>
			</div>
		</div>
		<div class="vpdl-rep-grid-3">
			<div class="vpdl-web-field"><label><?php esc_html_e( 'Minimum Area (sq.m)', 'vpdl-management' ); ?></label><input type="number" name="vpdl_web[calc_area_min]" value="<?php echo esc_attr( $get_val( 'calc_area_min', '15' ) ); ?>"></div>
			<div class="vpdl-web-field"><label><?php esc_html_e( 'Maximum Area (sq.m)', 'vpdl-management' ); ?></label><input type="number" name="vpdl_web[calc_area_max]" value="<?php echo esc_attr( $get_val( 'calc_area_max', '350' ) ); ?>"></div>
			<div class="vpdl-web-field"><label><?php esc_html_e( 'Starting Area (sq.m)', 'vpdl-management' ); ?></label><input type="number" name="vpdl_web[calc_area_default]" value="<?php echo esc_attr( $get_val( 'calc_area_default', '45' ) ); ?>"></div>
			<div class="vpdl-web-field"><label><?php esc_html_e( 'Increase By Step (sq.m)', 'vpdl-management' ); ?></label><input type="number" name="vpdl_web[calc_area_step]" value="<?php echo esc_attr( $get_val( 'calc_area_step', '5' ) ); ?>"></div>
			<div class="vpdl-web-field"><label><?php esc_html_e( 'Currency Symbol', 'vpdl-management' ); ?></label><input type="text" name="vpdl_web[calc_currency]" value="<?php echo esc_attr( $get_val( 'calc_currency', '£' ) ); ?>"></div>
			<div class="vpdl-web-field"><label><?php esc_html_e( 'VAT Budget Estimate (%)', 'vpdl-management' ); ?></label><input type="number" step="0.1" name="vpdl_web[calc_vat_rate]" value="<?php echo esc_attr( $get_val( 'calc_vat_rate', '20' ) ); ?>"></div>
			<div class="vpdl-web-field"><label><?php esc_html_e( 'Slider Left Note', 'vpdl-management' ); ?></label><input type="text" name="vpdl_web[calc_area_min_label]" value="<?php echo esc_attr( $get_val( 'calc_area_min_label', '(Single Kitchen/Side Pod)' ) ); ?>"></div>
			<div class="vpdl-web-field"><label><?php esc_html_e( 'Slider Middle Note', 'vpdl-management' ); ?></label><input type="text" name="vpdl_web[calc_area_mid_label]" value="<?php echo esc_attr( $get_val( 'calc_area_mid_label', '120 m² (Average Full Home)' ) ); ?>"></div>
			<div class="vpdl-web-field"><label><?php esc_html_e( 'Slider Right Note', 'vpdl-management' ); ?></label><input type="text" name="vpdl_web[calc_area_max_label]" value="<?php echo esc_attr( $get_val( 'calc_area_max_label', '(Major Complex Scheme)' ) ); ?>"></div>
		</div>
	</div>

	<!-- 6. Services & Base Fees Repeater -->
	<div class="vpdl-calc-section">
		<div class="vpdl-calc-section-hdr">
			<div>
				<h4 class="vpdl-calc-sec-title"><?php esc_html_e( '6. Services & Base Fees (Repeater)', 'vpdl-management' ); ?></h4>
				<p class="vpdl-calc-sec-desc"><?php esc_html_e( 'Add or update the selectable service disciplines in Step 02, including base fees and default checked state.', 'vpdl-management' ); ?></p>
			</div>
			<button type="button" class="vpdl-btn-add-row" data-add-repeater="discipline">+ <?php esc_html_e( 'Add Service', 'vpdl-management' ); ?></button>
		</div>
		<div id="vpdlRepDisciplines">
			<?php foreach ( $discipline_list as $i => $ds ) : ?>
				<div class="vpdl-rep-row">
					<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;flex-wrap:wrap;gap:8px;">
						<label style="font-size:12px;font-weight:700;display:inline-flex;align-items:center;gap:6px;margin:0;">
							<input type="checkbox" name="vpdl_calc_disciplines[<?php echo (int) $i; ?>][default_checked]" value="1" <?php checked( ! empty( $ds['default_checked'] ) ); ?>>
							<span><?php esc_html_e( 'Checked by default on page load', 'vpdl-management' ); ?></span>
						</label>
						<button type="button" class="vpdl-btn-remove-row"><?php esc_html_e( 'Remove', 'vpdl-management' ); ?></button>
					</div>
					<div class="vpdl-rep-grid-3" style="margin-bottom:10px;">
						<div class="vpdl-web-field" style="margin-bottom:0;"><label><?php esc_html_e( 'Internal ID / Slug', 'vpdl-management' ); ?></label><input type="text" name="vpdl_calc_disciplines[<?php echo (int) $i; ?>][slug]" value="<?php echo esc_attr( (string) ( $ds['slug'] ?? '' ) ); ?>"></div>
						<div class="vpdl-web-field" style="margin-bottom:0;"><label><?php esc_html_e( 'Service Title', 'vpdl-management' ); ?></label><input type="text" name="vpdl_calc_disciplines[<?php echo (int) $i; ?>][title]" value="<?php echo esc_attr( (string) ( $ds['title'] ?? '' ) ); ?>"></div>
						<div class="vpdl-web-field" style="margin-bottom:0;"><label><?php esc_html_e( 'Small Badge Name', 'vpdl-management' ); ?></label><input type="text" name="vpdl_calc_disciplines[<?php echo (int) $i; ?>][badge]" value="<?php echo esc_attr( (string) ( $ds['badge'] ?? '' ) ); ?>"></div>
						<div class="vpdl-web-field" style="margin-bottom:0;"><label><?php esc_html_e( 'Base Fee (£)', 'vpdl-management' ); ?></label><input type="number" step="0.01" min="0" name="vpdl_calc_disciplines[<?php echo (int) $i; ?>][fee]" value="<?php echo esc_attr( (string) ( $ds['fee'] ?? '0.00' ) ); ?>"></div>
					</div>
					<div class="vpdl-web-field" style="margin-bottom:0;"><label><?php esc_html_e( 'Service Description', 'vpdl-management' ); ?></label><textarea name="vpdl_calc_disciplines[<?php echo (int) $i; ?>][desc]" rows="2"><?php echo esc_textarea( (string) ( $ds['desc'] ?? '' ) ); ?></textarea></div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>

	<!-- 7. Submit Button, Summary Card & Bottom Help Bar -->
	<div class="vpdl-calc-section">
		<div class="vpdl-calc-section-hdr">
			<div>
				<h4 class="vpdl-calc-sec-title"><?php esc_html_e( '7. Submit Button, Summary Box & Bottom Help Bar', 'vpdl-management' ); ?></h4>
				<p class="vpdl-calc-sec-desc"><?php esc_html_e( 'Edit the form submit button, right-hand Fee Estimate card, VAT budget note, and bottom guidance ribbon.', 'vpdl-management' ); ?></p>
			</div>
		</div>
		<div class="vpdl-rep-grid-3">
			<div class="vpdl-web-field"><label><?php esc_html_e( 'Form Submit Button Text', 'vpdl-management' ); ?></label><input type="text" name="vpdl_web[calc_submit_btn_text]" value="<?php echo esc_attr( $get_val( 'calc_submit_btn_text', 'Lock Estimate & Book Free Consultation' ) ); ?>"></div>
			<div class="vpdl-web-field"><label><?php esc_html_e( 'Summary Box Small Title', 'vpdl-management' ); ?></label><input type="text" name="vpdl_web[calc_summary_kicker]" value="<?php echo esc_attr( $get_val( 'calc_summary_kicker', 'Real-Time Tariff Breakdown' ) ); ?>"></div>
			<div class="vpdl-web-field"><label><?php esc_html_e( 'Summary Box Main Title', 'vpdl-management' ); ?></label><input type="text" name="vpdl_web[calc_summary_title]" value="<?php echo esc_attr( $get_val( 'calc_summary_title', 'Fee Estimate' ) ); ?>"></div>
			<div class="vpdl-web-field"><label><?php esc_html_e( 'Guarantee Title', 'vpdl-management' ); ?></label><input type="text" name="vpdl_web[calc_guarantee_title]" value="<?php echo esc_attr( $get_val( 'calc_guarantee_title', 'Zero-Dispute Statutory Guarantee' ) ); ?>"></div>
			<div class="vpdl-web-field"><label><?php esc_html_e( 'Guarantee Short Text', 'vpdl-management' ); ?></label><input type="text" name="vpdl_web[calc_guarantee_desc]" value="<?php echo esc_attr( $get_val( 'calc_guarantee_desc', 'All Eurocode structural calculations and architectural drawings are warranted for local authority & Building Control compliance.' ) ); ?>"></div>
			<div class="vpdl-web-field"><label><?php esc_html_e( 'Bottom Help Tag', 'vpdl-management' ); ?></label><input type="text" name="vpdl_web[calc_guidance_tag]" value="<?php echo esc_attr( $get_val( 'calc_guidance_tag', 'Statutory Knowledge Base' ) ); ?>"></div>
		</div>
		<div class="vpdl-web-field">
			<label><?php esc_html_e( 'VAT Budget Note', 'vpdl-management' ); ?></label>
			<textarea name="vpdl_web[calculator_note]" rows="2"><?php echo esc_textarea( $get_val( 'calculator_note', 'We do not charge clients any separate VAT. The VAT allowance shown here is included strictly for client budgeting of the total estimated price.' ) ); ?></textarea>
		</div>
		<div class="vpdl-web-grid-2" style="margin-bottom:0;">
			<div class="vpdl-web-field" style="margin-bottom:0;"><label><?php esc_html_e( 'Bottom Help Heading', 'vpdl-management' ); ?></label><input type="text" name="vpdl_web[calc_guidance_title]" value="<?php echo esc_attr( $get_val( 'calc_guidance_title', 'CONFUSED ABOUT PERMITTED DEVELOPMENT OR PARTY WALL NOTICES?' ) ); ?>"></div>
			<div class="vpdl-web-field" style="margin-bottom:0;"><label><?php esc_html_e( 'Bottom Help Description', 'vpdl-management' ); ?></label><input type="text" name="vpdl_web[calc_guidance_desc]" value="<?php echo esc_attr( $get_val( 'calc_guidance_desc', 'Review our comprehensive guides covering Class MA commercial conversions, permitted extensions, and mandatory neighbor notice lead times.' ) ); ?>"></div>
		</div>
	</div>

	<div style="display:flex;justify-content:flex-end;padding-top:12px;border-top:1px solid var(--vpdl-border-color);">
		<button type="submit" class="vpdl-web-btn-save"><span><?php esc_html_e( 'Save All Calculator Settings', 'vpdl-management' ); ?></span></button>
	</div>
</form>

<script>
(function() {
	var form = document.getElementById('vpdlCalcAdminForm');
	if (!form) return;
	var uid = 1000;

	form.addEventListener('click', function(e) {
		var addBtn = e.target.closest('[data-add-repeater]');
		if (addBtn) {
			var type = addBtn.getAttribute('data-add-repeater');
			uid += 1;
			if (type === 'stats') {
				document.getElementById('vpdlRepStats').insertAdjacentHTML('beforeend',
					'<div class="vpdl-rep-row"><div style="display:flex;justify-content:flex-end;margin-bottom:6px;"><button type="button" class="vpdl-btn-remove-row">Remove</button></div><div class="vpdl-web-grid-2" style="margin-bottom:0;"><div class="vpdl-web-field" style="margin-bottom:0;"><label>Highlight Title</label><input type="text" name="vpdl_calc_stats[' + uid + '][label]"></div><div class="vpdl-web-field" style="margin-bottom:0;"><label>Short Caption</label><input type="text" name="vpdl_calc_stats[' + uid + '][sub]"></div></div></div>'
				);
			} else if (type === 'typology') {
				document.getElementById('vpdlRepTypologies').insertAdjacentHTML('beforeend',
					'<div class="vpdl-rep-row"><div style="display:flex;justify-content:flex-end;margin-bottom:6px;"><button type="button" class="vpdl-btn-remove-row">Remove</button></div><div class="vpdl-rep-grid-3"><div class="vpdl-web-field" style="margin-bottom:0;"><label>Internal ID / Slug</label><input type="text" name="vpdl_calc_typologies[' + uid + '][slug]"></div><div class="vpdl-web-field" style="margin-bottom:0;"><label>Project Type Name</label><input type="text" name="vpdl_calc_typologies[' + uid + '][title]"></div><div class="vpdl-web-field" style="margin-bottom:0;"><label>Short Description</label><input type="text" name="vpdl_calc_typologies[' + uid + '][sub]"></div></div></div>'
				);
			} else if (type === 'discipline') {
				document.getElementById('vpdlRepDisciplines').insertAdjacentHTML('beforeend',
					'<div class="vpdl-rep-row"><div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;"><label style="font-size:12px;font-weight:700;display:inline-flex;align-items:center;gap:6px;margin:0;"><input type="checkbox" name="vpdl_calc_disciplines[' + uid + '][default_checked]" value="1"><span>Checked by default on page load</span></label><button type="button" class="vpdl-btn-remove-row">Remove</button></div><div class="vpdl-rep-grid-3" style="margin-bottom:10px;"><div class="vpdl-web-field" style="margin-bottom:0;"><label>Internal ID / Slug</label><input type="text" name="vpdl_calc_disciplines[' + uid + '][slug]"></div><div class="vpdl-web-field" style="margin-bottom:0;"><label>Service Title</label><input type="text" name="vpdl_calc_disciplines[' + uid + '][title]"></div><div class="vpdl-web-field" style="margin-bottom:0;"><label>Small Badge Name</label><input type="text" name="vpdl_calc_disciplines[' + uid + '][badge]"></div><div class="vpdl-web-field" style="margin-bottom:0;"><label>Base Fee (£)</label><input type="number" step="0.01" min="0" name="vpdl_calc_disciplines[' + uid + '][fee]" value="0.00"></div></div><div class="vpdl-web-field" style="margin-bottom:0;"><label>Service Description</label><textarea name="vpdl_calc_disciplines[' + uid + '][desc]" rows="2"></textarea></div></div>'
				);
			}
			return;
		}
		var rmBtn = e.target.closest('.vpdl-btn-remove-row');
		if (rmBtn) {
			var row = rmBtn.closest('.vpdl-rep-row');
			if (row) row.remove();
		}
	});
})();
</script>