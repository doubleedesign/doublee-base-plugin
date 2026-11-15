<?php
namespace Doubleedesign\BasePlugin;

/**
 * This class customises the WordPress dashboard welcome screen.
 *
 * @since      3.1.0
 *
 * @package    Doublee
 *
 * @author     Leesa Ward
 */
class WelcomeScreen {

	public function __construct() {
		add_action('admin_init', [$this, 'remove_default_welcome_panel']);
		add_action('wp_dashboard_setup', [$this, 'remove_google_site_kit_widget'], 5);
		add_action('admin_init', [$this, 'remove_default_metaboxes'], 5);
		add_filter('user_has_cap', [$this, 'adjust_capability_required_to_view_welcome_panel'], 10, 4);
		add_action('welcome_panel', [$this, 'custom_dashboard_welcome_panel']);

		add_action('admin_init', [$this, 'always_show_welcome_panel'], 1);
		add_action('user_register', [$this, 'ensure_welcome_for_new_user']);
	}

	/**
	 * Disable the WP dashboard welcome panel because it may promote unsupported features
	 *
	 * @return void
	 */
	public function remove_default_welcome_panel(): void {
		remove_action('welcome_panel', 'wp_welcome_panel');
	}

	/**
	 * Google Site Kit calls a private method inside an anonymous function to register its dashboard widget,
	 * so instead of just unhooking the method we have to find it in the global object and remove it from there.
	 * @return void
	 */
	public function remove_google_site_kit_widget(): void {
		if(!class_exists('\Google\Site_Kit\Core\Admin\Dashboard')) return;

		global $wp_filter;
		if (!isset($wp_filter['wp_dashboard_setup'])) return;

		foreach ($wp_filter['wp_dashboard_setup']->callbacks as $priority => $callbacks) {
			foreach($callbacks as $key => $callback) {
				$function = $callback['function'];
				if(!$function instanceof \Closure) continue;

				// Get the class the closure is bound to
				try {
					$reflection = new \ReflectionFunction($function);
					$object = $reflection->getClosureThis();
					if($object instanceof \Google\Site_Kit\Core\Admin\Dashboard) {
						unset($wp_filter['wp_dashboard_setup']->callbacks[$priority][$key]);
					}
				}
				catch(\ReflectionException $e) {
				}
			}
		}
	}

	/**
	 * Remove default dashboard metaboxes because they are often unrepresentative of the site's features (e.g., summary only shows posts and pages)
	 * or are just not useful to clients (e.g., WordPress News), and I'd rather they focus on the custom welcome panel content.
	 *
	 * @return void
	 */
	public function remove_default_metaboxes(): void {
		remove_meta_box('dashboard_primary', 'dashboard', 'side'); // WordPress News
		remove_meta_box('dashboard_quick_press', 'dashboard', 'side'); // Quick draft
		remove_meta_box('dashboard_right_now', 'dashboard', 'normal'); // At a Glance
		remove_meta_box('dashboard_activity', 'dashboard', 'normal'); // Activity
		remove_meta_Box('dashboard_site_health', 'dashboard', 'normal'); // Site Health Status
	}

	/**
	 * Custom welcome panel content
	 *
	 * @return void
	 */
	public function custom_dashboard_welcome_panel(): void {
		$current_user = wp_get_current_user();
		$username = $current_user->user_firstname ? $current_user->user_firstname : $current_user->user_login;

		// Get all public post types (except attachments and CPT indexes) to create links to them.
		// Using publicly_queryable here is not suitable because of things like my blocks' plugin's "Shared content"
		// which is not publicly queryable but is available in the admin UI.
		$post_types = get_post_types(['public' => true], 'objects');
		$post_types = array_filter($post_types, function($def) {
			return $def->name !== 'attachment' && $def->name !== 'cpt_index';
		});

		// Client themes/plugins can modify this list via the 'doublee_welcome_screen_post_types' filter
		// (e.g., remove the link to create/edit Posts for clients who don't really blog)
		$include = apply_filters('doublee_welcome_screen_included_post_types', array_keys($post_types));

		// Filter the default list
		$filtered = array_filter($post_types, function($def, $key) use ($include) {
			return in_array($key, $include);
		}, ARRAY_FILTER_USE_BOTH);

		// Ensure any CPTs added to the $include list by a plugin or theme are added
		$missing = array_diff($include, array_keys($filtered));
		foreach($missing as $cpt) {
			$def = get_post_type_object($cpt);
			if($def) {
				$filtered[$cpt] = $def;
			}
		}


		$primary_links = [];
		$secondary_links = [];

		if(current_user_can('edit_posts')) {
			foreach($filtered as $post_type) {
				$primary_links[] = [
					'label' => $post_type->labels->singular_name === 'Shared Content'
						? 'Create or edit shared content'
						: sprintf(
							'Create or edit %s %s',
							(preg_match('/^[aeiou]/i', $post_type->labels->singular_name)) ? 'an' : 'a',
							$post_type->labels->singular_name
						),
					'url'   => admin_url('edit.php?post_type=' . $post_type->name),
					'icon'  => $post_type->menu_icon,
				];
			}
		}

		// WooCommerce Subscriptions
		if(class_exists('WC_Subscriptions_Admin') && current_user_can('manage_woocommerce')) {
			$primary_links[] = [
				'label' => 'Manage subscriptions',
				'url'   => admin_url('edit.php?post_type=shop_subscription'),
				'icon'  => 'dashicons-update',
			];
		}

		// WooCommerce general orders
		if(class_exists('WC_Order') && current_user_can('manage_woocommerce')) {
			$primary_links[] = [
				'label' => 'Manage orders',
				'url'   => admin_url('edit.php?post_type=shop_order'),
				'icon'  => 'dashicons-cart',
			];
		}

		// WooCommerce Box Office
		if(class_exists('WC_Box_Office_Product_Admin') && current_user_can('manage_woocommerce')) {
			$primary_links[] = [
				'label' => 'Manage event tickets',
				'url'   => admin_url('edit.php?post_type=event_ticket'),
				'icon'  => 'dashicons-tickets',
			];
		}

		if(class_exists('Ninja_Forms') && current_user_can('manage_forms')) {
			$primary_links[] = [
				'label' => 'Check form submissions',
				'url'   => admin_url('admin.php?page=nf-submissions'),
				'icon'  => 'dashicons-feedback',
			];
		}

		if(current_user_can('edit_theme_options')) {
			$secondary_links[] = [
				'label' => 'Manage navigation menus',
				'url'   => admin_url('nav-menus.php'),
				'icon'  => 'dashicons-menu',
			];
		}

		$site_name = get_bloginfo('name');
		$secondary_links[] = [
			'label' => "Update $site_name's contact information",
			'url'   => admin_url('options-general.php?page=acf-options-global-options'),
			'icon'  => 'dashicons-email',
		];
		$secondary_links[] = [
			'label' => 'Change your password',
			'url'   => admin_url('profile.php'),
			'icon'  => 'dashicons-lock',
		];
		if(current_user_can('list_users')) {
			$secondary_links[] = [
				'label' => 'Manage user accounts',
				'url'   => admin_url('users.php'),
				'icon'  => 'dashicons-admin-users',
			];
		}

		$primary_links = apply_filters('doublee_welcome_screen_primary_links', $primary_links);
		$secondary_links = apply_filters('doublee_welcome_screen_secondary_links', $secondary_links);

		$primary_links_html = '';
		foreach($primary_links as $link) {
			$icon_html = $link['icon'] ? sprintf('<span class="dashicons %s"></span> ', esc_attr($link['icon'])) : '';
			$primary_links_html .= sprintf(
				'<li><a href="%s" class="button button-primary button-large">%s<span class="label">%s</span></a></li>',
				esc_url($link['url']),
				$icon_html,
				esc_html($link['label'])
			);
		}

		$secondary_links_html = '';
		foreach($secondary_links as $link) {
			$icon_html = $link['icon'] ? sprintf('<span class="dashicons %s"></span> ', esc_attr($link['icon'])) : '';
			$secondary_links_html .= sprintf(
				'<li><a href="%s">%s <span class="label">%s</span></a></li>',
				esc_url($link['url']),
				$icon_html,
				esc_html($link['label'])
			);
		}

		echo <<<HTML
		<section class="welcome-panel__content">
			<header class="welcome-panel__content__header">
				<h2>Welcome, $username!</h2>
				<p class="lead">What would you like to do today?</p>
			</header>
			<div class="welcome-panel__content__body">
				<ul class="welcome-panel-list welcome-panel-list--primary">
					$primary_links_html
				</ul>
				<ul class="welcome-panel-list welcome-panel-list--secondary">
					$secondary_links_html
				</ul>
			</div>
		</section>
		HTML;
	}

	/**
	 * The welcome_panel WP action hook only fires for users with the edit_theme_options capability.
	 * That is, unless we hack our way around it on the user_has_cap filter.
	 */
	public function adjust_capability_required_to_view_welcome_panel($all_caps, $caps, $args, $user): array {
		// Bail if not checking edit_theme_options
		if($args[0] !== 'edit_theme_options') {
			return $all_caps;
		}

		// Bail if the request is not being made from the dashboard screen
		global $current_screen;
		if(!$current_screen || $current_screen->id !== 'dashboard') {
			return $all_caps;
		}

		// Bail if the user already has the capability
		if(isset($user->caps['edit_theme_options']) && $user->caps['edit_theme_options']) {
			return $all_caps;
		}

		// Bail if the user is only a subscriber and/or customer (no other roles)
		$roles = $user->roles;
		if(count($roles) == 1 && ($roles[0] === 'subscriber' || $roles[0] === 'customer')) {
			return $all_caps;
		}
		else if(empty(array_diff($roles, ['subscriber', 'customer']))) {
			return $all_caps;
		}

		$all_caps['edit_theme_options'] = true;

		return $all_caps;
	}

	public function always_show_welcome_panel(): void {
		$user_id = get_current_user_id();
		if($user_id && get_user_meta($user_id, 'show_welcome_panel', true) !== '1') {
			update_user_meta($user_id, 'show_welcome_panel', 1);
		}
	}

	public function ensure_welcome_for_new_user(int $user_id): void {
		update_user_meta($user_id, 'show_welcome_panel', 1);
	}
}
