<?php

define('BIKE_REPAIR_GARAGE_NOTICE_BUY_NOW',__('https://www.wpradiant.net/products/bike-garage-wordpress-theme','bike-repair-garage'));

define('BIKE_REPAIR_GARAGE_BUY_BUNDLE',__('https://www.wpradiant.net/products/wordpress-theme-bundle','bike-repair-garage'));

// Upsell
if ( class_exists( 'WP_Customize_Section' ) ) {
	class Bike_Repair_Garage_Upsell_Section extends WP_Customize_Section {
		public $type = 'bike-repair-garage-upsell';
		public $button_text = '';
		public $url = '';
		public $background_color = '';
		public $text_color = '';
		protected function render() {
			$background_color = ! empty( $this->background_color ) ? esc_attr( $this->background_color ) : '#3e5aef';
			$text_color       = ! empty( $this->text_color ) ? esc_attr( $this->text_color ) : '#fff';
			?>
			<li id="accordion-section-<?php echo esc_attr( $this->id ); ?>" class="bike_repair_garage_upsell_section accordion-section control-section control-section-<?php echo esc_attr( $this->id ); ?> cannot-expand">
				<h3 class="accordion-section-title" style="color:#fff; background:<?php echo esc_attr( $background_color ); ?>;border-left-color:<?php echo esc_attr( $background_color ); ?>;">
					<?php echo esc_html( $this->title ); ?>
					<a href="<?php echo esc_url( $this->url ); ?>" class="button button-secondary alignright" target="_blank" style="margin-top: -4px;"><?php echo esc_html( $this->button_text ); ?></a>
				</h3>
			</li>
			<?php
		}
	}
}
function bike_repair_garage_admin_notice_style() {
	wp_enqueue_style('bike-repair-garage-custom-admin-notice-style', esc_url(get_template_directory_uri()) . '/get-started/getstart.css');
}
add_action('admin_enqueue_scripts', 'bike_repair_garage_admin_notice_style');

/**
 * Display the admin notice if not dismissed.
 */
function bike_repair_garage_admin_notice() {
    // Check if the notice is dismissed
    $bike_repair_garage_dismissed = get_user_meta(get_current_user_id(), 'bike_repair_garage_dismissed_notice', true);
    $bike_repair_garage_current_page = '';
    if(isset($_GET['page'])) {
    	$bike_repair_garage_current_page = admin_url( "admin.php?page=".sanitize_text_field($_GET["page"]));
    }

    // Display the notice only if not dismissed
    if (!$bike_repair_garage_dismissed && $bike_repair_garage_current_page != admin_url( "admin.php?page=wordclever-templates")) {
        ?>
        <div class="updated notice notice-success is-dismissible notice-get-started-class" data-notice="get-start" style="display: flex;padding: 10px;">
        		<div class="notice-content">
	        		<div class="notice-holder">
	                        <h5><span class="theme-name"><span><?php echo __('Welcome to Bike Repair Garage', 'bike-repair-garage'); ?></span></h5>
	                        <h1><?php echo __('Enhance Your Website Development with Radiant Blocks!!', 'bike-repair-garage'); ?></h1>
	                        </h3>
	                        <div class="notice-text">
	                            <p class="blocks-text"><?php echo __('Effortlessly craft websites for any niche with Radiant Blocks! Experience seamless functionality and stunning responsiveness as you enhance your digital presence with Block WordPress Themes. Start building your ideal website today!', 'bike-repair-garage') ?></p>
	                        </div>
	                        <a href="javascript:void(0);" id="install-activate-button" class="button admin-button info-button">
							   <?php echo __('Getting started', 'bike-repair-garage'); ?>
							</a>
						<script type="text/javascript">
	                            document.getElementById('install-activate-button').addEventListener('click', function () {
	                                const bike_repair_garage_button = this;
	                                const bike_repair_garage_redirectUrl = '<?php echo esc_url(admin_url("themes.php?page=bike-repair-garage")); ?>';
	                                // First, check if plugin is already active
	                                jQuery.post(ajaxurl, { action: 'check_plugin_activation' }, function (response) {
	                                    if (response.success && response.data.active) {
	                                        // Plugin already active — just redirect
	                                        window.location.href = bike_repair_garage_redirectUrl;
	                                    } else {
	                                        // Show Installing & Activating only if not already active
	                                        bike_repair_garage_button.textContent = 'Installing & Activating...';

	                                        jQuery.post(ajaxurl, {
	                                            action: 'install_and_activate_required_plugin',
	                                            nonce: '<?php echo wp_create_nonce("install_activate_nonce"); ?>'
	                                        }, function (response) {
	                                            if (response.success) {
	                                                window.location.href = bike_repair_garage_redirectUrl;
	                                            } else {
	                                                alert('Failed to activate the plugin.');
	                                                bike_repair_garage_button.textContent = 'Try Again';
	                                            }
	                                        });
	                                    }
	                                });
	                            });
	                        </script>

	                       <a href="<?php echo esc_url( BIKE_REPAIR_GARAGE_NOTICE_BUY_NOW ); ?>" target="_blank" id="go-pro-button" class="button admin-button buy-now-button"><?php echo __('Buy Now ', 'bike-repair-garage'); ?></a>

	                        <a href="<?php echo esc_url( BIKE_REPAIR_GARAGE_BUY_BUNDLE ); ?>" target="_blank" id="bundle-button" class="button admin-button bundle-button"><?php echo __('Get Bundle', 'bike-repair-garage'); ?></a>

	                        <a href="<?php echo esc_url( BIKE_REPAIR_GARAGE_DOC_URL ); ?>" target="_blank" id="doc-button" class="button admin-button bundle-button"><?php echo __('Free Documentation', 'bike-repair-garage'); ?></a>
	            	</div>
	            </div>
                <div class="theme-hero-screens">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/get-started/notice.png'); ?>" />
                </div>
        </div>
        <?php
    }
}

// Hook to display the notice
add_action('admin_notices', 'bike_repair_garage_admin_notice');

/**
 * AJAX handler to dismiss the notice.
 */
function bike_repair_garage_dismissed_notice() {
    // Set user meta to indicate the notice is dismissed
    update_user_meta(get_current_user_id(), 'bike_repair_garage_dismissed_notice', true);
    die();
}

// Hook for the AJAX action
add_action('wp_ajax_bike_repair_garage_dismissed_notice', 'bike_repair_garage_dismissed_notice');

/**
 * Clear dismissed notice state when switching themes.
 */
function bike_repair_garage_switch_theme() {
    // Clear the dismissed notice state when switching themes
    delete_user_meta(get_current_user_id(), 'bike_repair_garage_dismissed_notice');
}

// Hook for switching themes
add_action('after_switch_theme', 'bike_repair_garage_switch_theme');  