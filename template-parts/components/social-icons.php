<?php
/**
 * Social icons (footer). Links are set in Design → Customizer → "Footer & Social Media".
 */

$icons = array(
	'x'         => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false"><path d="M3.5 3h4.8l12.2 18h-4.8L3.5 3z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M20 3l-6.8 7.6M4 21l6.8-7.6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>',
	'instagram' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false"><rect x="3" y="3" width="18" height="18" rx="5" stroke="currentColor" stroke-width="1.8"/><circle cx="12" cy="12" r="4.2" stroke="currentColor" stroke-width="1.8"/><circle cx="17.3" cy="6.7" r="1.2" fill="currentColor"/></svg>',
	'youtube'   => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false"><rect x="2" y="5" width="20" height="14" rx="4" fill="currentColor"/><path d="M10 9l5 3-5 3V9z" fill="#fff"/></svg>',
	'linkedin'  => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false"><rect x="2" y="2" width="20" height="20" rx="3" fill="currentColor"/><rect x="6" y="10" width="2.6" height="8" fill="#fff"/><circle cx="7.3" cy="6.8" r="1.6" fill="#fff"/><path d="M11 10h2.5v1.2c.5-.8 1.5-1.4 2.8-1.4 2 0 3.2 1.3 3.2 3.8V18h-2.6v-4c0-1.2-.5-1.9-1.5-1.9s-1.8.7-1.8 1.9v4H11v-8z" fill="#fff"/></svg>',
);
?>
<ul class="social-icons">
	<?php foreach ( projecttheme_social_networks() as $key => $label ) :
		$url = get_theme_mod( 'projecttheme_social_' . $key, '' );
		?>
		<li>
			<a href="<?php echo esc_url( $url ? $url : '#' ); ?>"
			   <?php echo $url ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>
			   aria-label="<?php echo esc_attr( $label ); ?>">
				<?php echo $icons[ $key ]; // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG markup ?>
			</a>
		</li>
	<?php endforeach; ?>
</ul>
