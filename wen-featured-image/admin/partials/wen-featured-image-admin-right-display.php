<?php

if (! defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}

$wfi_themes = array(
	'Education Hub' => 'https://wenthemes.com/item/wordpress-themes/education-hub/',
	'Photo Perfect' => 'https://wenthemes.com/item/wordpress-themes/photo-perfect/',
	'Travel Eye'    => 'https://wenthemes.com/item/wordpress-themes/travel-eye/',
	'Restaurantz'   => 'https://wenthemes.com/item/wordpress-themes/restaurantz/',
	'Trade Line'    => 'https://wenthemes.com/item/wordpress-themes/trade-line/',
	'WEN Business'  => 'https://wenthemes.com/item/wordpress-themes/wen-business/',
	'WEN Corporate' => 'https://wenthemes.com/item/wordpress-themes/wen-corporate/',
	'WEN Associate' => 'https://wenthemes.com/item/wordpress-themes/wen-associate/',
);

$wfi_plugins = array(
	'WEN Logo Slider'        => 'https://wenthemes.com/item/wordpress-plugins/wen-logo-slider/',
	'WEN Skill Charts'       => 'https://wenthemes.com/item/wordpress-plugins/wen-skill-charts/',
	'WEN Featured Image'     => 'https://wenthemes.com/item/wordpress-plugins/wen-featured-image/',
	'WEN Map Marker'         => 'https://wenthemes.com/item/wordpress-plugins/wen-map-marker/',
	'WEN Responsive Columns' => 'https://wenthemes.com/item/wordpress-plugins/wen-responsive-columns/',
	'WEN Call To Action'     => 'https://wenthemes.com/item/wordpress-plugins/wen-call-to-action/',
);
?>

<div class="meta-box-sortables">

	<div class="postbox">

		<h3><span><?php esc_html_e('Help & Support', 'wen-featured-image'); ?></span></h3>
		<div class="inside">
			<ul>
				<li><strong><?php esc_html_e('Questions, bugs or great ideas?', 'wen-featured-image'); ?></strong></li>
				<li><a href="<?php echo esc_url('https://wordpress.org/support/plugin/wen-featured-image'); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e('Visit our plugin support page', 'wen-featured-image'); ?></a></li>
				<li><strong><?php esc_html_e('Wanna help make this plugin better?', 'wen-featured-image'); ?></strong></li>
				<li><a href="<?php echo esc_url('https://wordpress.org/support/plugin/wen-featured-image/reviews/'); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e('Review and rate this plugin on WordPress.org', 'wen-featured-image'); ?></a></li>
			</ul>
		</div> <!-- .inside -->

	</div> <!-- .postbox -->

</div> <!-- .meta-box-sortables -->

<div class="meta-box-sortables">
	<div class="postbox">

		<h3><span><?php esc_html_e('Our Themes and Plugins', 'wen-featured-image'); ?></span></h3>
		<div class="inside">
			<h4><?php esc_html_e('WordPress Themes', 'wen-featured-image'); ?></h4>
			<ul>
				<?php foreach ($wfi_themes as $wfi_label => $wfi_url) : ?>
					<li><a href="<?php echo esc_url($wfi_url); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html($wfi_label); ?></a></li>
				<?php endforeach; ?>
			</ul>

			<h4><?php esc_html_e('WordPress Plugins', 'wen-featured-image'); ?></h4>
			<ul>
				<?php foreach ($wfi_plugins as $wfi_label => $wfi_url) : ?>
					<li><a href="<?php echo esc_url($wfi_url); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html($wfi_label); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</div> <!-- .inside -->

	</div> <!-- .postbox -->
</div> <!-- .meta-box-sortables -->
