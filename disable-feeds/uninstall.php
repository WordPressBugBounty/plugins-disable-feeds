<?php
/**
 * Removes the plugin's options when the plugin is deleted.
 *
 * @package Disable_Feeds
 */

// Only run when WordPress itself is uninstalling the plugin.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'disable_feeds_redirect' );
delete_option( 'disable_feeds_allow_main' );

// On a network, remove the options from the other sites too.
if ( is_multisite() && function_exists( 'get_sites' ) && ! wp_is_large_network() ) {
	$disable_feeds_site_ids = get_sites(
		array(
			'fields' => 'ids',
			'number' => 0,
		)
	);

	foreach ( $disable_feeds_site_ids as $disable_feeds_site_id ) {
		switch_to_blog( $disable_feeds_site_id );
		delete_option( 'disable_feeds_redirect' );
		delete_option( 'disable_feeds_allow_main' );
		restore_current_blog();
	}
}
