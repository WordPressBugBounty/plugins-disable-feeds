<?php
/**
 * Plugin Name: Disable Feeds
 * Plugin URI: https://wordpress.org/plugins/disable-feeds/
 * Description: Disable all RSS/Atom feeds on your WordPress site.
 * Version: 1.4.5
 * Requires at least: 4.0
 * Requires PHP: 5.6
 * Author: WPDeveloper
 * Author URI: https://wpdeveloper.com/
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: disable-feeds
 * Domain Path: /languages
 *
 * Originally written by Samir Shah, with bbPress support by Matthew Sigley.
 *
 * @package Disable_Feeds
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Disables the site's feeds.
 *
 * Feed requests are redirected to the matching HTML page or answered with a
 * 404, depending on the options on Settings > Reading.
 */
class Disable_Feeds {

	/**
	 * The single instance of this class.
	 *
	 * @var Disable_Feeds|null
	 */
	private static $instance = null;

	/**
	 * Get the single instance of this class.
	 *
	 * @return Disable_Feeds
	 */
	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	/**
	 * Register the hooks.
	 */
	private function __construct() {
		if ( is_admin() ) {
			add_action( 'admin_init', array( $this, 'admin_setup' ) );
		} else {
			add_action( 'wp_loaded', array( $this, 'remove_links' ) );
			add_action( 'parse_request', array( $this, 'ignore_feed_validators' ) );
			add_action( 'template_redirect', array( $this, 'filter_feeds' ), 1 );
			add_filter( 'bbp_request', array( $this, 'filter_bbp_feeds' ), 9 );
		}

		add_action( 'plugins_loaded', array( $this, 'register_text_domain' ) );
	}

	/**
	 * Load the plugin's translations.
	 *
	 * @return void
	 */
	public function register_text_domain() {
		load_plugin_textdomain( 'disable-feeds', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
	}

	/**
	 * Register the options and their field on Settings > Reading.
	 *
	 * @return void
	 */
	public function admin_setup() {
		add_settings_field( 'disable_feeds_redirect', __( 'Disable Feeds Plugin', 'disable-feeds' ), array( $this, 'settings_field' ), 'reading' );
		register_setting( 'reading', 'disable_feeds_redirect', array( $this, 'sanitize_redirect' ) );
		register_setting( 'reading', 'disable_feeds_allow_main', array( $this, 'sanitize_allow_main' ) );
	}

	/**
	 * Sanitize the "redirect or 404" option before it is saved.
	 *
	 * Only "on" has ever meant "redirect"; every other stored value has always
	 * produced a 404, so anything that is not "on" is saved as "off". A boolean
	 * true is what the earliest versions stored, and is read as "on".
	 *
	 * @param mixed $value Submitted value.
	 * @return string "on" or "off".
	 */
	public function sanitize_redirect( $value ) {
		return ( 'on' === $value || true === $value ) ? 'on' : 'off';
	}

	/**
	 * Sanitize the "keep the global feeds" option before it is saved.
	 *
	 * @param mixed $value Submitted value.
	 * @return string "on" or "off".
	 */
	public function sanitize_allow_main( $value ) {
		return ( 'on' === $value || true === $value ) ? 'on' : 'off';
	}

	/**
	 * Print the plugin's field on Settings > Reading.
	 *
	 * @return void
	 */
	public function settings_field() {
		// Any stored value other than "on" behaves as "off", so show it that way.
		$redirect = ( 'on' === $this->redirect_status() ) ? 'on' : 'off';

		echo '<p>' . wp_kses( __( 'The <em>Disable Feeds</em> plugin is active, By default, all feeds are disabled, and all requests for feeds are redirected to the corresponding HTML content. You can tweak this behaviour below.', 'disable-feeds' ), array( 'em' => array() ) ) . '</p>';
		echo '<p><input type="radio" name="disable_feeds_redirect" value="on" id="disable_feeds_redirect_yes" class="radio" ' . checked( $redirect, 'on', false ) . '/><label for="disable_feeds_redirect_yes"> ' . esc_html__( 'Redirect feed requests to corresponding HTML content', 'disable-feeds' ) . '</label>';
		echo '<br /><input type="radio" name="disable_feeds_redirect" value="off" id="disable_feeds_redirect_no" class="radio" ' . checked( $redirect, 'off', false ) . '/><label for="disable_feeds_redirect_no"> ' . esc_html__( 'Issue a Page Not Found (404) error for feed requests', 'disable-feeds' ) . '</label></p>';
		echo '<p><input type="checkbox" name="disable_feeds_allow_main" value="on" id="disable_feeds_allow_main" ' . checked( $this->allow_main(), true, false ) . '/><label for="disable_feeds_allow_main"> ' . wp_kses( __( 'Do not disable the <strong>global post feed</strong> and <strong>global comment feed</strong>', 'disable-feeds' ), array( 'strong' => array() ) ) . '</label></p>';
	}

	/**
	 * Remove the feed discovery links from the page head.
	 *
	 * @return void
	 */
	public function remove_links() {
		remove_action( 'wp_head', 'feed_links', 2 );
		remove_action( 'wp_head', 'feed_links_extra', 3 );
	}

	/**
	 * Stop WordPress answering a disabled feed with "304 Not Modified".
	 *
	 * WordPress answers conditional feed requests (If-None-Match and
	 * If-Modified-Since) while it sends its headers, which is before this plugin
	 * can redirect. A feed reader holding a copy fetched before the feed was
	 * disabled would be told its copy is still current, for as long as the site
	 * publishes nothing new. Dropping the validators makes WordPress carry on, so
	 * the request reaches filter_feeds() like any other.
	 *
	 * @param WP $wp Current WordPress environment instance.
	 * @return void
	 */
	public function ignore_feed_validators( $wp ) {
		if ( ! $wp instanceof WP || empty( $wp->query_vars['feed'] ) ) {
			return;
		}

		if ( ! isset( $_SERVER['HTTP_IF_NONE_MATCH'] ) && ! isset( $_SERVER['HTTP_IF_MODIFIED_SINCE'] ) ) {
			return;
		}

		// Respect integrations that unhooked the feed filter.
		if ( false === has_action( 'template_redirect', array( $this, 'filter_feeds' ) ) ) {
			return;
		}

		// A feed that stays enabled keeps its normal conditional responses.
		if ( $this->allow_main() ) {
			$query = new WP_Query();
			$query->parse_query( $wp->query_vars );

			if ( ! $this->is_secondary_feed( $query ) ) {
				return;
			}
		}

		unset( $_SERVER['HTTP_IF_NONE_MATCH'], $_SERVER['HTTP_IF_MODIFIED_SINCE'] );
	}

	/**
	 * Disable the requested feed, if it is one this plugin disables.
	 *
	 * @return void
	 */
	public function filter_feeds() {
		global $wp_query;

		if ( ! is_feed() || is_404() ) {
			return;
		}

		if ( $this->allow_main() && ! $this->is_secondary_feed( $wp_query ) ) {
			return;
		}

		if ( ! $this->should_disable() ) {
			return;
		}

		$this->redirect_feed();
	}

	/**
	 * Disable bbPress feeds.
	 *
	 * BBPress feed detection sourced from bbp_request_feed_trap() in BBPress Core.
	 *
	 * @param array<string,mixed> $query_vars Query variables of the request.
	 * @return array<string,mixed> The query variables.
	 */
	public function filter_bbp_feeds( $query_vars ) {
		// Looking at a feed.
		if ( isset( $query_vars['feed'] ) && function_exists( 'bbp_get_forum_post_type' ) ) {

			// Forum/Topic/Reply Feed.
			if ( isset( $query_vars['post_type'] ) ) {

				// Matched post type.
				$post_type = false;

				// Post types to check.
				$post_types = array(
					bbp_get_forum_post_type(),
					bbp_get_topic_post_type(),
					bbp_get_reply_post_type(),
				);

				// Cast query vars as array outside of foreach loop.
				$qv_array = (array) $query_vars['post_type'];

				// Check if this query is for a bbPress post type.
				foreach ( $post_types as $bbp_pt ) {
					if ( in_array( $bbp_pt, $qv_array, true ) ) {
						$post_type = $bbp_pt;
						break;
					}
				}

				// Looking at a bbPress post type.
				if ( ! empty( $post_type ) && $this->should_disable() ) {
					if ( 'on' !== $this->redirect_status() ) {
						/*
						 * bbPress prints its feed as soon as this filter returns, which
						 * is before WordPress runs its query, so a 404 cannot be sent
						 * from here the way send_404() does it. Ask WordPress for its
						 * "not found" page instead of the feed.
						 */
						return array( 'error' => '404' );
					}

					$this->redirect_feed();
				}
			}
			// @todo User profile feeds.
		}

		// No feed so continue on.
		return $query_vars;
	}

	/**
	 * Whether a query is for a feed other than the global post and comment feeds.
	 *
	 * @param WP_Query $query Query to check.
	 * @return bool
	 */
	private function is_secondary_feed( $query ) {
		if ( ! $query instanceof WP_Query ) {
			return false;
		}

		return $query->is_singular() || $query->is_archive() || $query->is_date() || $query->is_author() || $query->is_category() || $query->is_tag() || $query->is_tax() || $query->is_search();
	}

	/**
	 * Whether the feed being requested should be disabled.
	 *
	 * @return bool
	 */
	private function should_disable() {
		/**
		 * Filters whether the feed being requested is disabled.
		 *
		 * Return false to leave one feed enabled, for example a feed added by
		 * another plugin. Conditional tags such as is_feed( 'name' ) are available
		 * to the callback, except for bbPress feeds.
		 *
		 * @since 1.4.5
		 *
		 * @param bool $disable Whether to disable the feed. Default true.
		 */
		return (bool) apply_filters( 'disable_feeds_disable_feed', true );
	}

	/**
	 * Answer a feed request with a redirect or a 404, as configured.
	 *
	 * @return void
	 */
	private function redirect_feed() {
		global $wp_rewrite;

		if ( 'on' !== $this->redirect_status() ) {
			$this->send_404();
			return;
		}

		list( $path, $query ) = $this->get_request_parts();

		/*
		 * A feed asked for in the query string: send the visitor to the same
		 * address without that argument. The request's own query string is
		 * looked at, not $_GET, so that a feed argument added by a rewrite rule
		 * of the web server cannot cause a redirect to the same address.
		 */
		wp_parse_str( $query, $query_args );

		if ( isset( $query_args['feed'] ) ) {
			$this->redirect( remove_query_arg( 'feed', $path . '?' . $query ) );
		}

		// WP redirects these anyway, and removing the query var will confuse it thoroughly.
		if ( 'old' !== get_query_var( 'feed' ) ) {
			set_query_var( 'feed', '' );
		}

		// Let WP figure out the appropriate redirect URL.
		redirect_canonical();

		// Still here? redirect_canonical did not redirect. Remove the feed portion of the path instead.
		$struct = ( ! is_singular() && is_comment_feed() ) ? $wp_rewrite->get_comment_feed_permastruct() : $wp_rewrite->get_feed_permastruct();

		if ( $struct ) {
			$struct   = preg_quote( $struct, '#' );
			$struct   = str_replace( '%feed%', '([^/]+)?', $struct );
			$struct   = preg_replace( '#/+#', '/', $struct );
			$new_path = preg_replace( '#' . $struct . '/?$#', '', $path );

			if ( $new_path === $path && $wp_rewrite->feed_base ) {
				// Permalink structures the pattern above does not match, such as PATHINFO permalinks.
				$new_path = preg_replace( '#/' . preg_quote( $wp_rewrite->feed_base, '#' ) . '(/[^/]+)?/?$#', '/', $path );
			}

			if ( is_string( $new_path ) && $new_path !== $path ) {
				$this->redirect( $this->get_home_origin() . $new_path . ( '' !== $query ? '?' . $query : '' ) );
			}
		}

		/*
		 * No HTML equivalent could be worked out, for example because the feed was
		 * requested with POST. Never fall through to serving the feed: send the
		 * visitor to the home page, unless that is the page being requested.
		 */
		$home_path = (string) parse_url( home_url( '/' ), PHP_URL_PATH ); // phpcs:ignore WordPress.WP.AlternativeFunctions.parse_url_parse_url -- wp_parse_url() needs WordPress 4.4; home_url() is well formed.
		$method    = isset( $_SERVER['REQUEST_METHOD'] ) ? strtoupper( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) ) : 'GET';

		if ( in_array( $method, array( 'GET', 'HEAD' ), true ) && '' === $query && untrailingslashit( $path ) === untrailingslashit( $home_path ) ) {
			$this->send_404();
			return;
		}

		$this->redirect( home_url( '/' ) );
	}

	/**
	 * Answer the current request with a 404.
	 *
	 * @return void
	 */
	private function send_404() {
		global $wp_query;

		$wp_query->is_feed = false;
		$wp_query->set_404();
		status_header( 404 );

		// Override the xml+rss header set by WP in send_headers.
		if ( ! headers_sent() ) {
			header( 'Content-Type: ' . get_option( 'html_type' ) . '; charset=' . get_option( 'blog_charset' ) );
		}
	}

	/**
	 * Redirect to a location on this site and stop.
	 *
	 * @param string $location Path on this site, or absolute URL of this site.
	 * @return void
	 */
	private function redirect( $location ) {
		/*
		 * Look at the location the way it will be sent, then make sure it cannot
		 * leave the site: a path keeps exactly one leading slash (browsers read
		 * "//host" as another site), and a full URL must be on an allowed host.
		 */
		$location = wp_sanitize_redirect( esc_url_raw( $location ) );

		if ( ! preg_match( '#^https?://#i', $location ) ) {
			$location = '/' . ltrim( $location, '/' );
		}

		wp_safe_redirect( wp_validate_redirect( $location, home_url( '/' ) ), 301, 'Disable Feeds' );
		exit;
	}

	/**
	 * Get the path and query string of the current request.
	 *
	 * The request target comes from the client and may name another host
	 * ("//example.org/", "http://example.org/", "/\example.org/"). Only a path on
	 * this site is returned.
	 *
	 * @return string[] Path (always starting with a single slash) and query string (without "?").
	 */
	private function get_request_parts() {
		$uri   = isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '/';
		$parts = explode( '?', $uri, 2 );
		$path  = $parts[0];
		$query = isset( $parts[1] ) ? $parts[1] : '';

		// Drop the scheme and host of an absolute request target.
		$path = preg_replace( '#^[a-z][a-z0-9+.\-]*://[^/\\\\]*#i', '', $path );

		// Browsers treat a backslash as a slash.
		$path = '/' . ltrim( str_replace( '\\', '/', (string) $path ), '/' );

		return array( $path, $query );
	}

	/**
	 * Get the scheme and host (and port) of the site's home URL.
	 *
	 * Used instead of the Host request header, which the client controls.
	 *
	 * @return string For example "https://example.com". Empty if it cannot be determined.
	 */
	private function get_home_origin() {
		return preg_match( '#^https?://[^/?\#]+#i', home_url(), $matches ) ? $matches[0] : '';
	}

	/**
	 * Whether feed requests are redirected ("on") or answered with a 404.
	 *
	 * @return mixed "on" to redirect. Any other value means 404.
	 */
	private function redirect_status() {
		$r = get_option( 'disable_feeds_redirect', 'on' );

		// Back compat: early versions stored a boolean.
		if ( is_bool( $r ) ) {
			$r = $r ? 'on' : 'off';
			update_option( 'disable_feeds_redirect', $r );
		}

		return $r;
	}

	/**
	 * Whether the global post and comment feeds are left enabled.
	 *
	 * @return bool
	 */
	private function allow_main() {
		$allow = get_option( 'disable_feeds_allow_main', 'off' );

		return 'on' === $allow || true === $allow;
	}
}

Disable_Feeds::get_instance();
