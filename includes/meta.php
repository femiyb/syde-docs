<?php
if (!defined('ABSPATH')) exit;

class Syde_Docs_Meta {
	public static function register() {
		register_post_meta('syde_doc', 'summary', [
			'single' => true,
			'type' => 'string',
			'show_in_rest' => true,
			'auth_callback' => function() { return current_user_can('edit_posts'); },
		]);
		register_post_meta('syde_doc', 'difficulty', [
			'single' => true,
			'type' => 'string',
			'show_in_rest' => true,
			'auth_callback' => function() { return current_user_can('edit_posts'); },
		]);
	}
}

add_action('init', ['Syde_Docs_Meta', 'register']);