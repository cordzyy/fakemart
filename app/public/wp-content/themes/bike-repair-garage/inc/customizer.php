<?php
/**
 * Customizer
 * 
 * @package WordPress
 * @subpackage bike-repair-garage
 * @since bike-repair-garage 1.0
 */

/**
 * Add postMessage support for site title and description for the Theme Customizer.
 *
 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
 */
function bike_repair_garage_customize_register( $wp_customize ) {
	$wp_customize->add_section( new Bike_Repair_Garage_Upsell_Section($wp_customize,'upsell_section',array(
		'title'            => __( 'Bike Repair Garage Pro', 'bike-repair-garage' ),
		'button_text'      => __( 'Upgrade Pro', 'bike-repair-garage' ),
		'url'              => 'https://www.wpradiant.net/products/bike-garage-wordpress-theme',
		'priority'         => 0,
	)));
}
add_action( 'customize_register', 'bike_repair_garage_customize_register' );

/**
 * Enqueue script for custom customize control.
 */
function bike_repair_garage_custom_control_scripts() {
	wp_enqueue_script( 'bike-repair-garage-custom-controls-js', get_template_directory_uri() . '/assets/js/custom-controls.js', array( 'jquery', 'jquery-ui-core', 'jquery-ui-sortable' ), '1.0', true );
	wp_enqueue_style( 'bike-repair-garage-customize-controls', trailingslashit( get_template_directory_uri() ) . '/assets/css/customize-controls.css' );
}
add_action( 'customize_controls_enqueue_scripts', 'bike_repair_garage_custom_control_scripts' );
