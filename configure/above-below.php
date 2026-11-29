<?php
/**
 * ABOVE / BELOW – theme helpers
 *
 * - Detects pages that start with a hero (header then floats over the image)
 * - Customizer settings for social links and footer texts
 */

/**
 * True if the current page's first ACF module is the full-bleed hero.
 */
function projecttheme_page_starts_with_hero() {
	if ( ! is_singular() || ! function_exists( 'get_field' ) ) {
		return false;
	}

	$modules = get_field( 'page_modules', get_queried_object_id() );

	return is_array( $modules )
		&& ! empty( $modules[0]['acf_fc_layout'] )
		&& 'hero' === $modules[0]['acf_fc_layout'];
}

/**
 * Social networks shown in the footer (key => label).
 */
function projecttheme_social_networks() {
	return array(
		'x'         => 'X',
		'instagram' => 'Instagram',
		'youtube'   => 'YouTube',
		'linkedin'  => 'LinkedIn',
	);
}

/**
 * Customizer: Design → "ABOVE / BELOW Footer"
 */
function projecttheme_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'projecttheme_footer',
		array(
			'title'    => __( 'Footer & Social Media', 'textdomaintomodify' ),
			'priority' => 160,
		)
	);

	foreach ( projecttheme_social_networks() as $key => $label ) {
		$wp_customize->add_setting(
			'projecttheme_social_' . $key,
			array(
				'default'           => '',
				'sanitize_callback' => 'esc_url_raw',
			)
		);
		$wp_customize->add_control(
			'projecttheme_social_' . $key,
			array(
				/* translators: %s: social network name */
				'label'   => sprintf( __( '%s Link', 'textdomaintomodify' ), $label ),
				'section' => 'projecttheme_footer',
				'type'    => 'url',
			)
		);
	}

	$wp_customize->add_setting(
		'projecttheme_footer_copyright',
		array(
			'default'           => 'ABOVE / BELOW',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'projecttheme_footer_copyright',
		array(
			'label'   => __( 'Copyright-Name (nach © Jahr)', 'textdomaintomodify' ),
			'section' => 'projecttheme_footer',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'projecttheme_footer_note',
		array(
			'default'           => 'An independent university project exploring Alpine landscapes, culture and everyday life.',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'projecttheme_footer_note',
		array(
			'label'   => __( 'Footer-Text', 'textdomaintomodify' ),
			'section' => 'projecttheme_footer',
			'type'    => 'textarea',
		)
	);
}
add_action( 'customize_register', 'projecttheme_customize_register' );
