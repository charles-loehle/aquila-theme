<?php

/**
 * Register menus
 * 
 * @package Aquila
 */

namespace AQUILA_THEME\Inc;

use AQUILA_THEME\Inc\Traits\Singleton;

class Menus
{
	use Singleton;

	protected function __construct()
	{	// test for instantiation
		//wp_die('instantiated!');

		// load class
		Assets::get_instance();

		$this->setup_hooks();
	}

	protected function setup_hooks()
	{
		/**
		 *  Actions
		 */
		add_action('init', [$this, 'register_menus']);
	}

	public function register_menus()
	{
		register_nav_menus([
			'aquila-header-menu' => __('Header Menu', 'aquila'),
			'aquila-footer-menu' => __('Footer Menu', 'aquila')
		]);
	}

	public function get_menu_id($location)
	{
		// get all nav locations
		$locations = get_nav_menu_locations();
		// echo '<pre>';
		// print_r($locations);
		// print_r($locations['aquila-header-menu']);
		// wp_die();

		// get object id by location 
		$menu_id = $locations[$location];
		// echo '<pre>';
		// print_r($menu_id);
		// wp_die();

		return !empty($menu_id) ? $menu_id : '';
	}

	public function get_child_menu_items($menu_array, $parent_id)
	{
		$child_menus = [];

		if (!empty($menu_array) && is_array($menu_array)) {
			foreach ($menu_array as $menu) {
				if (intval($menu->menu_item_parent) === $parent_id) {
					array_push($child_menus, $menu);
				}
			}
		}

		return $child_menus;
	}
}
