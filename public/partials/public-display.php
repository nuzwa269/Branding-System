<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Provide a public-facing view for the plugin
 *
 * @link       https://coachpro.ai/
 * @since      1.0.0
 * @package    CoachPro_AI_Social_Branding
 * @subpackage CoachPro_AI_Social_Branding/public/partials
 */

$instance_id   = wp_unique_id( 'cpai-tsb-' );
$cpai_payload  = isset( $cpai_tsb_payload ) ? $cpai_tsb_payload : array();
$cpai_lang     = isset( $cpai_payload['default_language'] ) && 'ur' === $cpai_payload['default_language'] ? 'ur' : 'en';
$cpai_is_urdu  = 'ur' === $cpai_lang;
$cpai_branding = ! isset( $cpai_tsb_settings['show_branding'] ) || ! empty( $cpai_tsb_settings['show_branding'] );
?>
<div id="<?php echo esc_attr( $instance_id ); ?>" class="cpai-tsb-wrapper" data-cpai-instance="<?php echo esc_attr( $instance_id ); ?>" dir="<?php echo $cpai_is_urdu ? 'rtl' : 'ltr'; ?>" lang="<?php echo esc_attr( $cpai_lang ); ?>">
	<script type="application/json" class="cpai-tsb-bootstrap-data"><?php echo wp_json_encode( $cpai_payload ); ?></script>

	<?php if ( $cpai_branding ) : ?>
	<!-- Static Title -->
	<div class="cpai-tsb-main-title" dir="auto">
		COACHPRO AI<br>Teacher's Social Branding System
	</div>
	<?php endif; ?>

	<!-- Sticky Header Navigation -->
	<div class="cpai-tsb-sticky-header">
		<div class="cpai-tsb-platforms-nav">
			<!-- Platforms injected via JS -->
		</div>

		<div class="cpai-tsb-language-selector" role="group" aria-label="Language / زبان">
			<button type="button" class="cpai-lang-btn<?php echo $cpai_is_urdu ? ' active' : ''; ?>" data-lang="ur" lang="ur" aria-pressed="<?php echo $cpai_is_urdu ? 'true' : 'false'; ?>">Ur</button>
			<button type="button" class="cpai-lang-btn<?php echo $cpai_is_urdu ? '' : ' active'; ?>" data-lang="en" lang="en" aria-pressed="<?php echo $cpai_is_urdu ? 'false' : 'true'; ?>">En</button>
		</div>
	</div>

	<!-- Main Content Area -->
	<div class="cpai-tsb-content">
		<!-- Platform specific content will be injected here -->
		<div class="cpai-tsb-loading"><?php echo $cpai_is_urdu ? 'برانڈنگ سسٹم لوڈ ہو رہا ہے…' : 'Loading Branding System...'; ?></div>
	</div>

</div>
