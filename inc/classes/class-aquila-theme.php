<?php

/**
 * Bootstraps the theme
 * 
 * @package Aquila
 */

namespace AQUILA_THEME\Inc;

use AQUILA_THEME\Inc\Traits\Singleton;

class AQUILA_THEME
{
	use Singleton;

	protected function __construct()
	{	// test for instantiation
		//wp_die('instantiated!');

		// load classes
		Assets::get_instance();
		Menus::get_instance();

		$this->setup_hooks();
	}

	protected function setup_hooks()
	{
		/**
		 *  Actions
		 */
		add_action('after_setup_theme', [$this, 'setup_theme']);
	}

	public function setup_theme()
	{
		//wp_die('setup_theme function!');
		add_theme_support('title-tag');
		add_theme_support('custom-logo', [
			'header-text' => ['site-title', 'site-description'],
			'height' => 180,
			'width'  => 420,
			'flex-height' => true,
			'flex-width' => true
		]);
		// add_theme_support('custom-background', [
		// 	'default-color' => 'ff0000',
		// 	'default-image' => ''
		// ]);
		add_theme_support('automatic-feed-links');
		add_theme_support('html5', [
			'search-form',
			'comment-form',
			'gallery',
			'caption',
			'script',
			'style'
		]);
		add_theme_support('post-thumbnails');
		add_theme_support('customize-selective-refresh-widgets');
		add_theme_support('wp-block-styles');
		add_theme_support('align-wide');

		global $content_width;
		if (!isset($content_width)) {
			$content_width = 1240;
		}
	}
}
