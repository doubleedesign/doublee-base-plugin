<?php

namespace Doubleedesign\BasePlugin;

class BlockEditorHandler {

	public function __construct() {
		add_action('init', [$this, 'disable_notes'], 100);
	}

	function disable_notes(): void {
		foreach (get_post_types_by_support('editor') as $post_type) {
			// Re-adding plain 'editor' support drops the 'notes' flag.
			remove_post_type_support($post_type, 'editor');
			add_post_type_support($post_type, 'editor');
		}
	}
}
