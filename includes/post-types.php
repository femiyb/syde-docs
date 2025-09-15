<?php
if (!defined('ABSPATH')) exit;

class Syde_Docs_Post_Types {
	public static function register() {
		// Docs CPT (hierarchical to allow parent/child sections)
		register_post_type('syde_doc', [
			'labels' => [
				'name' => __('Docs', 'syde-docs'),
				'singular_name' => __('Doc', 'syde-docs'),
				'add_new_item' => __('Add New Doc', 'syde-docs'),
				'edit_item' => __('Edit Doc', 'syde-docs'),
			],
			'public' => true,
			'show_in_rest' => true,
			'has_archive' => true,
			'hierarchical' => true,
			'menu_icon' => 'dashicons-media-document',
			'supports' => ['title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'revisions'],
			'rewrite' => ['slug' => 'docs'],
		]);

		// Sections taxonomy
		register_taxonomy('syde_section', 'syde_doc', [
			'labels' => [
				'name' => __('Sections', 'syde-docs'),
				'singular_name' => __('Section', 'syde-docs'),
			],
			'public' => true,
			'show_in_rest' => true,
			'hierarchical' => true,
			'rewrite' => ['slug' => 'docs/section'],
		]);
	}
}

// Hook registration on init
add_action('init', ['Syde_Docs_Post_Types', 'register']);
