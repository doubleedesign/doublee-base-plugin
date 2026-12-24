# Double-E Plugin changelog

## Version 4.4.4
Date: 24 December 2026

- Disable Notes in the block editor by default

## Version 4.4.3
Date: 15 November 2026

- Removed Xdebug styling because I wasn't using it
- Fix(UserRolesAndCapabilities): Fix user queries being called too early
- Fix(WelcomeScreen): Link to Global Settings
- Fix: For file "galleries" on non-Gutenberg posts, change button text to "Add files"
- Fix(CPT Indexes): Don't show slugs in edit screen
- Fix: Load Google Maps key into ACF for admin if present
- Feat(CPT Indexes): Ability to show shared content blocks
- Fix: Show Welcome Screen for all users who have higher permissions than subscriber or customer
- Fix(CPTIndexHandler): Allow clearing field
- Feat: Don't show ACF in admin in production
- Fix (WelcomeScreen): Check some fields exist before use
- Feat(Login): Set up sensible defaults and matching of wp-admin login form and wp_login_form() output

## Version 4.4.2
Date: 25 June 2026

- Feature: Load login screen CSS from theme
- Feature: Style ACF stylised select fields (select2) to better match other fields + customised theme
- Feature: add View link to row actions in admin list for CPT Indexes
- Fix: Custom user roles when using plugin as a must-use
- Fix: Ensure The SEO Framework metabox is below ACF fields for Classic Editor post types
- Fix: Don't add dash to the automatic meta title if there's no site description set
- Feature: Enable SVG uploads
- Cleanup: Don't show individual Posts or Tags in the nav menu manager

## Version 4.4.0
Date: 14 June 2026

- Feature: Include tagline in the default page title when no SEO plugin is taking it over
- Feature: Handling for must-use plugins that are dependencies of others, and to display them as active in the plugins list so they aren't hidden away
- Fix: Disable link to "Design" (site-editor.php) in Appearance and remove unused styles
- Fix: Login logo and styling
- Fix/feat: Admin styling tweaks and first pass at automatic client-level theming of the admin
- Refactor: Rename main plugin file to `index.php` to make automation in PowerPress and similar tools easier.

## Version 4.3.0
Date: 24 May 2026

- Feature: Add WooCommerce-related buttons to the welcome screen
- Fix: Do not attempt to load ACF Drag Handle JS and CSS if the block editor is not active
- Fix: Remove unsupported features introduced by WP 7 from the admin menu
-
	- Feature/refactor: Move Menus from Appearance to the top-level Content section in the admin menu
- Dev feature: Add filter to opt-out of showing the Indexes in the admin
- Dev feature/refactor: Add structure and filter to make it easier for plugins to make further alterations to the admin menu
- Dev feature: Put utility functions for Global Settings, for plugins to use to insert their options into specific places when using doublee_global_settings_fields filter

## Version 4.2.0
Date: 8 April 2026

- Feature: Add drag handle to ACF block edit modal.

## Version 4.1.2
Date: 6 April 2026

- Fix: Hardcode plugin name because `Doublee::get_name()` method no longer exists.

## Version 4.1.1
Date: 17 January 2026

- Refactor: Move integrations settings out of Global Settings screen and into their own admin menu page
- Refactor: Move Global and Integrations settings into General Settings submenu (rather than being under Appearance)
- Feature: Allow Editor Plus users access to certain core settings (General, Reading, Writing, Permalinks, Privacy)
- Fix: Disable display some unused settings in the admin (Post by email, Update Services)
- Fix: Client-side disable of editing the admin email if the user is not an administrator
- Fix: Explicitly assign Smashballoon Instagram Feed permission to Editor Plus because of how they're checking for it for the setup flow

## Version 4.1.0
Date: 4 Janurary 2026

- Feature: Specialised custom post type "CPT index" to allow for custom post types that meet certain criteria to be treated like pages in specific contexts, such as ACF post object and relationship fields. See the [README](README.md#cpt-index-post-type) for details.

## Version 4.0.0
Date: 4 January 2026

- Refactor: Refactor plugin structure to use PSR-4 autoloading via Composer
- Cleanup: Cleanup: Remove unused code from when ACF JSON was used for field group storage
- Cleanup: Remove unused fields from my brief experimentation with ACF Extended

## Version 3.1.0
Date: 20 December 2025

- Feature: Add custom welcome screen and disable the default one
- Refactor: Move Page Behaviour field group definition into PHP
- Cleanup: Remove block pattern menu item customisation and block instructions fields (now handled in my block plugin)

## Version 3.0.0
Date: 6 September 2025

- Feature: Add Page Behaviour options
- Feature: Highlight my plugins in the plugins list
- Enhancement: Improved messaging and ability to override global settings fields from other plugins/themes
- Refactor: Move global options ACF field registration into PHP (instead of JSON)
- Refactor: Simplify custom admin menu implementation
- Fix: Set PAGE_FOR_POSTS constant within the plugin
- Fix: Add ACF Pro as a required plugin
- Fix: Show where event fields are saved in backend
- Fix: Remove WP version requirement to enable ClassicPress support
- Cleanup: Remove dev logging functions that I now have in separate local dev plugin

## Version 2.1.0
Date: 21 April 2024

### Approach change
- Renamed plugin and updated README to reflect using this plugin as-is across client sites because much of the functionality doesn't change, it just gets added to. So it makes sense to make this more easily updatable and put further customisations in a second, per-client plugin.

### General fixes and improvements
- `show_where_acf_fields_are_loaded_from`: Account for Double-E Events plugin
- Better account for WooCommerce and Ninja Forms in admin menu sectioning/ordering
- Add basic SEO-friendly title for sites that don't require a full SEO plugin (intending to add more basic SEO functionality)
- Add permissions to Editor Plus role for managing Smash Balloon Instagram and Facebook plugin settings

## Version 2.0.0
Date: 4 November 2023

### Refactors
- Removed the loader class, instead running actions and filters in the individual classes' constructors
	- This is a more modular approach, keeping things more self-contained
	- This removes the need to tag functions with @wp-hook because PHPStorm now correctly identifies that they are being used
- Move the setup of ACF 'Global Options' page into this plugin instead of my Starterkit theme

### New features
- Load 'Global Options' ACF field group from, and save it to, the plugin folder instead of the active theme
	- Note: The same process should be followed for fields for custom post types and taxonomies added via the plugin. Example for an 'Event' CPT is below.
- Enable loading of ACF JSON files from the plugin (`assets/acf-json` folder), while keeping loading from the theme intact
	- Update Local JSON column in the ACF Field Groups list to say whether the fields are in the plugin or the theme
- Hide some edit screen metaboxes by default for UI simplicity (all can still be shown using Screen Options for individual users as standard)
	- Dashboard: Quick Draft, WordPress News & Events
	- Pages: Comments, revisions, Yoast SEO (if active)
	- Posts: Yoast SEO, comments, revisions, tags, Yoast SEO (if active)
	- Products (if WooCommerce is active): Short description, reviews, tags, product gallery, Yoast SEO (if active)
- Hide some admin list table columns by default for UI simplicity
	- Pages: Yoast SEO columns (if active)
	- Posts: Tags, Yoast SEO columns (if active)
	- Products (if WooCommerce is active): Tags, SKU, Yoast SEO columns (if active)
- Remove the Welcome panel that appears after an update to WordPress (I may bring this back if/when I add block theme capabilities)
- Add section titles to the admin menu and organise menu items into groups accordingly
	- Plugin-wise, this accounts for WooCommerce, Ninja Forms, ACF, and Yoast SEO out of the box
- Load an admin stylesheet for plugin-specific admin CSS customisations
- Add a new `after_title` metabox context
	- If WooCommerce is active, this is used to move the Product Data box above the description by default (users can still drag and drop it to an alternative location as normal though)

### Fixes
- Added requirement for Classic Editor as an admin notice if it isn't installed and active
- Added minimum WordPress and PHP version requirements* (*these are just what I'm working with at the time of writing; slightly lower versions may work, I haven't tested extensively)

