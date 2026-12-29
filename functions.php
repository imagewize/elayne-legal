<?php
/**
 * Elayne Legal functions and definitions
 *
 * @package ElayneLegal
 * @since   0.1.0
 */

namespace ElayneLegal;

/**
 * Register Legal Corporate block styles and enqueue their CSS on demand.
 *
 * Each CSS file loads only on pages where the corresponding section is used.
 * The header and footer CSS are enqueued against core/group without a
 * registered style, because those patterns scope their own selectors.
 */
function register_block_styles() {
	$styles = array(
		'legal-corporate-hero' => __( 'Legal Corporate Hero', 'elayne-legal' ),
		'legal-practice-areas' => __( 'Legal Practice Areas', 'elayne-legal' ),
		'legal-ticker'         => __( 'Legal Ticker', 'elayne-legal' ),
		'legal-departments'    => __( 'Legal Departments', 'elayne-legal' ),
		'legal-offices'        => __( 'Legal Offices', 'elayne-legal' ),
	);

	foreach ( $styles as $name => $label ) {
		register_block_style(
			'core/group',
			array(
				'name'  => $name,
				'label' => $label,
			)
		);

		wp_enqueue_block_style(
			'core/group',
			array(
				'handle' => "elayne-legal-{$name}",
				'src'    => get_theme_file_uri( "assets/styles/block-styles/{$name}.css" ),
				'path'   => get_theme_file_path( "assets/styles/block-styles/{$name}.css" ),
				'ver'    => (string) filemtime( get_theme_file_path( "assets/styles/block-styles/{$name}.css" ) ),
			)
		);
	}

	foreach ( array( 'legal-corporate-header', 'legal-corporate-footer' ) as $name ) {
		wp_enqueue_block_style(
			'core/group',
			array(
				'handle' => "elayne-{$name}",
				'src'    => get_theme_file_uri( "assets/styles/block-styles/{$name}.css" ),
				'path'   => get_theme_file_path( "assets/styles/block-styles/{$name}.css" ),
				'ver'    => (string) filemtime( get_theme_file_path( "assets/styles/block-styles/{$name}.css" ) ),
			)
		);
	}

	// Button hover states apply to every core/button, so they load with the block.
	wp_enqueue_block_style(
		'core/button',
		array(
			'handle' => 'elayne-legal-buttons',
			'src'    => get_theme_file_uri( 'assets/styles/block-styles/legal-buttons.css' ),
			'path'   => get_theme_file_path( 'assets/styles/block-styles/legal-buttons.css' ),
			'ver'    => (string) filemtime( get_theme_file_path( 'assets/styles/block-styles/legal-buttons.css' ) ),
		)
	);

	// The expertise band is a cover block that scopes its own selectors (class legal-expertise).
	wp_enqueue_block_style(
		'core/cover',
		array(
			'handle' => 'elayne-legal-expertise',
			'src'    => get_theme_file_uri( 'assets/styles/block-styles/legal-expertise.css' ),
			'path'   => get_theme_file_path( 'assets/styles/block-styles/legal-expertise.css' ),
			'ver'    => (string) filemtime( get_theme_file_path( 'assets/styles/block-styles/legal-expertise.css' ) ),
		)
	);
}
add_action( 'init', __NAMESPACE__ . '\register_block_styles' );

/**
 * Enqueue the practice-area filter script only when the section is rendered.
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block.
 * @return string Unmodified block content.
 */
function enqueue_practice_filter( $block_content, $block ) {
	if ( 'core/group' !== $block['blockName'] || empty( $block['attrs']['className'] ) || false === strpos( $block['attrs']['className'], 'is-style-legal-practice-areas' ) ) {
		return $block_content;
	}

	wp_enqueue_script(
		'elayne-legal-practice-filter',
		get_theme_file_uri( 'assets/js/legal-practice-filter.js' ),
		array(),
		(string) filemtime( get_theme_file_path( 'assets/js/legal-practice-filter.js' ) ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	return $block_content;
}
add_filter( 'render_block', __NAMESPACE__ . '\enqueue_practice_filter', 10, 2 );

/**
 * Turn the list in a legal-ticker group into a seamless scrolling track.
 *
 * The editor keeps a plain, editable list. On the front end the list is
 * duplicated (the copy hidden from assistive tech) and both are wrapped in a
 * track that CSS translates by half its width.
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block.
 * @return string Block HTML with the ticker track.
 */
function render_ticker( $block_content, $block ) {
	if ( 'core/group' !== $block['blockName'] || empty( $block['attrs']['className'] ) || false === strpos( $block['attrs']['className'], 'is-style-legal-ticker' ) ) {
		return $block_content;
	}

	if ( ! preg_match( '#<ul\b.*?</ul>#s', $block_content, $match ) ) {
		return $block_content;
	}

	$copy  = preg_replace( '#^<ul\b#', '<ul aria-hidden="true"', $match[0] );
	$track = '<div class="legal-ticker__track">' . $match[0] . $copy . '</div>';

	return str_replace( $match[0], $track, $block_content );
}
add_filter( 'render_block', __NAMESPACE__ . '\render_ticker', 10, 2 );

/**
 * Point the parent's template-part references at this theme.
 *
 * Elayne's template patterns hard-code `"theme":"elayne"` on their
 * template-part blocks (its compliance checker requires the attribute).
 * WordPress only resolves a part from the theme files when that attribute
 * equals the active stylesheet, so under a child theme every part would render
 * as unavailable and the child's own parts/header.html would never be reached.
 * Rewrite the attribute at render time; parts the child does not ship fall
 * back to the parent's files.
 *
 * @param array $parsed_block The block being rendered.
 * @return array Block with the theme attribute retargeted.
 */
function retarget_template_parts( $parsed_block ) {
	if ( 'core/template-part' === $parsed_block['blockName'] && get_template() === ( $parsed_block['attrs']['theme'] ?? '' ) ) {
		$parsed_block['attrs']['theme'] = get_stylesheet();
	}

	return $parsed_block;
}
add_filter( 'render_block_data', __NAMESPACE__ . '\\retarget_template_parts' );

/**
 * Drop the parent's theme attribute from its template patterns in the editor.
 *
 * The render-time rewrite above does not reach the Site Editor, which loads
 * template parts over REST by theme and slug. With `"theme":"elayne"` it asks
 * for `elayne//header`, which does not exist under a child theme, and shows the
 * header and footer as unavailable. Without the attribute it uses the active theme.
 */
function retarget_template_parts_in_patterns() {
	$registry = \WP_Block_Patterns_Registry::get_instance();
	$needle   = '"theme":"' . get_template() . '"';

	foreach ( $registry->get_all_registered() as $pattern ) {
		if ( 0 !== strpos( $pattern['name'], 'elayne/template-' ) || false === strpos( $pattern['content'], $needle ) ) {
			continue;
		}

		$name               = $pattern['name'];
		$pattern['content'] = str_replace( array( ',' . $needle, $needle . ',' ), '', $pattern['content'] );
		unset( $pattern['name'], $pattern['filePath'] );

		$registry->unregister( $name );
		$registry->register( $name, $pattern );
	}
}
add_action( 'rest_api_init', __NAMESPACE__ . '\retarget_template_parts_in_patterns' );

/**
 * Drop the parent's theme attribute from its template files in the editor.
 *
 * Same reason as above, for the parent templates that hold template parts
 * directly (the WooCommerce ones). Templates saved by the user are left alone.
 *
 * @param \WP_Block_Template|\WP_Block_Template[]|null $templates One template or a list.
 * @return \WP_Block_Template|\WP_Block_Template[]|null Same value, retargeted.
 */
function retarget_template_parts_in_templates( $templates ) {
	$needle = '"theme":"' . get_template() . '"';

	foreach ( is_array( $templates ) ? $templates : array( $templates ) as $template ) {
		if ( $template instanceof \WP_Block_Template && 'theme' === $template->source ) {
			$template->content = str_replace( $needle, '"theme":"' . get_stylesheet() . '"', $template->content );
		}
	}

	return $templates;
}
add_filter( 'get_block_templates', __NAMESPACE__ . '\retarget_template_parts_in_templates' );
add_filter( 'get_block_template', __NAMESPACE__ . '\retarget_template_parts_in_templates' );
add_filter( 'get_block_file_template', __NAMESPACE__ . '\retarget_template_parts_in_templates' );
