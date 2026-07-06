<?php
/**
 * Uninstall handler for MShahbaz Login Branding.
 *
 * WordPress executes this file automatically (and only) when the plugin is
 * deleted via the Plugins screen -- never on simple deactivation. It removes
 * the single option this plugin ever creates, leaving no orphaned data in
 * wp_options. No other cleanup is required since this plugin creates no
 * custom tables, files, or transients.
 */

// Guard against direct access / execution outside of a genuine uninstall.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

/**
 * Remove all data this plugin ever stores.
 *
 * Wrapped in its own uniquely-prefixed function (rather than running at the
 * file's top level) so its working variables are local to the function, not
 * left sitting in the global scope.
 */
function mslb_uninstall() {
	delete_option( 'mslb_logo_attachment_id' );

	// Clean up the same option in all sites if this is a multisite network.
	if ( is_multisite() ) {
		// 'number' => 0 removes the default 100-site cap so every site in the
		// network is cleaned up, even on large multisite installs.
		$site_ids = get_sites( array( 'fields' => 'ids', 'number' => 0 ) );

		if ( ! empty( $site_ids ) ) {
			foreach ( $site_ids as $site_id ) {
				switch_to_blog( $site_id );
				delete_option( 'mslb_logo_attachment_id' );
				restore_current_blog();
			}
		}
	}
}

mslb_uninstall();
