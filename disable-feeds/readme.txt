=== Disable Feeds - Turn Off RSS, Atom & RDF Feeds ===
Contributors: wpdevteam, solarissmoke
Donate link: https://wpdeveloper.com/
Tags: Disable Feeds, Disable RSS, RSS, Atom, Feeds
Requires at least: 4.0
Tested up to: 7.2
Requires PHP: 5.6
Stable tag: 1.4.5
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Disable all RSS, Atom and RDF feeds on your WordPress site. Redirect feed requests to the matching page or return a 404. bbPress and multisite ready.

== Description ==

= Disable Feeds - Turn Off RSS, Atom & RDF Feeds =

Disable all RSS, Atom and RDF feeds on your WordPress site with one plugin. It is useful if you use WordPress purely as a content management system (and not for blogging). Requests for feeds are redirected to the corresponding HTML content, or answered with a 404 if you prefer.

[FAQ](https://wordpress.org/plugins/disable-feeds/#faq) ◼️ [Support Forum](https://wordpress.org/support/plugin/disable-feeds/) ◼️ [More From WPDeveloper](https://wpdeveloper.com/)

## Turn Off Every Feed On Your WordPress Site
Activate the plugin and every feed is disabled straight away: posts, comments, categories, tags, authors, search results, archives and custom feeds.

## Redirect Feed Requests Or Return A 404
Send visitors and feed readers to the page the feed belongs to, or answer feed requests with a Page Not Found (404) error. You choose.

## Keep Only The Feeds You Need
Keep the global post feed and the global comment feed while all other feeds stay disabled, or keep a single feed enabled with one filter.

## KEY FEATURES OF DISABLE FEEDS

* All RSS, RSS2, Atom and RDF feeds are disabled as soon as the plugin is activated.
* Post, comment, category, tag, author, search, archive and custom feeds are all covered.
* Feed requests are redirected to the corresponding HTML content, so a category feed leads to the category page and a post's comment feed leads to the post.
* Option to issue a Page Not Found (404) error for feed requests instead of redirecting them.
* Option to keep the global post feed and the global comment feed while all other feeds stay disabled.
* Feed links are removed from the `<head>` of your pages.
* Every form of feed address is handled, such as `/feed/`, `/feed`, `/?feed=rss2` and `/feed/?utm_source=x`.
* bbPress forum, topic and reply feeds are disabled too.
* Works on Multi-site Networks, with separate settings for each site.
* Keep a single feed enabled with the `disable_feeds_disable_feed` filter.
* Lightweight: no extra database tables, and no scripts or styles added to your site.
* Translation ready.

**Important note**: Use this plugin if you don't want feeds on your site. It only disables feeds. Posts that are public stay available through the other ways WordPress publishes them, such as the REST API and the XML sitemap. The links to feeds that your theme or widgets show are not removed either. There are details on both in **[the FAQ](https://wordpress.org/plugins/disable-feeds/#faq).**

If you come across any bugs or have suggestions, please use the [plugin support forum](https://wordpress.org/support/plugin/disable-feeds/). We can't fix it if we don't know it's broken! Please check the **[FAQ](https://wordpress.org/plugins/disable-feeds/#faq)** for common issues.

### Advanced Configuration

Some of the plugin’s behavior can be modified by site administrators and plugin/theme developers through code:

* Use the `disable_feeds_disable_feed` filter and return `false` to keep a particular feed enabled. There is an example in **[the FAQ](https://wordpress.org/plugins/disable-feeds/#faq).**

The filter can be added in a small plugin of your own or in your theme's `functions.php` file.


**THIS PLUGIN IS NOW MAINTAINED BY THE TEAM** [WPDeveloper](https://wpdeveloper.com/).


### 💙 LOVED DISABLE FEEDS?

- If you love Disable Feeds, [rate us on WordPress](https://wordpress.org/support/plugin/disable-feeds/reviews/?filter=5)

- Need help? Ask in the [Support Forum](https://wordpress.org/support/plugin/disable-feeds/)

- Join our [Facebook Group](https://www.facebook.com/groups/wpdeveloper.net/)


### 🔥 GET FREEBIES FOR YOUR WORDPRESS SITE

Consider checking out our other WordPress solutions & boost your WordPress website:

🤖 [ThinkRank](https://wordpress.org/plugins/thinkrank/): The AI SEO plugin for WordPress that your AI assistant can operate directly.

🚀 [xSpeed Cache](https://wordpress.org/plugins/xspeed/): All-in-one WordPress caching & performance plugin that serves your pages as static files, with an AI optimization layer.

💬 [Disable Comments](https://wordpress.org/plugins/disable-comments/): Disable comments site-wide or by post type, delete existing comments in bulk & stop comment spam.

🔝 [Essential Addons For Elementor](https://wordpress.org/plugins/essential-addons-for-elementor-lite/): Most popular Elementor addons with 2 million+ happy users & 95+ widgets & ready blocks

🔔 [NotificationX](https://notificationx.com/) – Best Social Proof & FOMO Marketing Solution to increase conversion rates.

🔗 [BetterLinks](https://wordpress.org/plugins/betterlinks/): Latest best WordPress link management plugin for link shortening, tracking & analyzing.

📄 [EmbedPress](https://wordpress.org/plugins/embedpress/): EmbedPress lets you embed anything including videos, images, posts, audio, maps and upload PDF, DOC, PPT etc.

☁ [Templately](https://wordpress.org/plugins/templately/): 6000+ Free templates library for Elementor & Gutenberg along with the cloud collaboration for WordPress.

📚 [BetterDocs](https://wordpress.org/plugins/betterdocs/): Best Documentation & Knowledge Base Plugin for WordPress reduce manual support tickets & improve user experience.

⏰ [SchedulePress](https://wordpress.org/plugins/wp-scheduled-posts/): Advanced editorial calendar with WordPress Post Scheduling, Social Sharing, Missed scheduled alerts, and more.

⚡ [Flexia](https://wordpress.org/themes/flexia/): Most lightweight, customizable & multi purpose theme for WordPress.


Visit [WPDeveloper](https://wpdeveloper.com/) to learn more about how to do better in WordPress with [Help Tutorial, Tips & Tricks](https://wpdeveloper.com/blog).

== Installation ==

= Modern Way: =
1. Go to the WordPress Dashboard "Add New Plugin" section.
2. Search For "Disable Feeds".
3. Install, then Activate it.
4. That's it. All feeds are now disabled (and any requests for a feed will be redirected back to the parent content). The plugin's options are in `Settings -> Reading`.

= Old Way: =
1. Upload the plugin folder to the `/wp-content/plugins/` directory
2. Activate the plugin through the 'Plugins' menu in WordPress
3. That's it. All feeds are now disabled (and any requests for a feed will be redirected back to the parent content). The plugin's options are in `Settings -> Reading`.



== Frequently Asked Questions ==

= Why should I disable feeds? =

Feeds are useful if you have regularly updated content (blog posts, comments) on your site, and you want people to be able to subscribe to those updates. If you have static pages, then they aren't, and just add overhead to your site.

= There are still RSS links on my site! =

This plugin is only able to disable feeds themselves. The links to feeds are generated by your theme, and you will have to edit your theme (or remove the related widgets) to remove those links.

= What if I don't want to redirect feed requests? =

In `Settings -> Reading` you will find an option to turn off redirection and issue a 404 (page not found) response instead.

= What if I want to keep the main post/comment feeds but disable all other feeds? =

In `Settings -> Reading` you will find an option to allow global feeds. All other feeds (individual post comments, archives, search, category etc.) will still be disabled.

= Does this plugin hide my content from the REST API or the XML sitemap? =

No. It only disables feeds. Posts that are public stay available through the other ways WordPress publishes them, such as the REST API (`/wp-json/`), the XML sitemap (`/wp-sitemap.xml`) and oEmbed. If you need those switched off too, you will need a separate solution for each.

= Are bbPress feeds disabled too? =

Yes. Forum, topic and reply feeds are redirected to the forum pages, or answered with a 404, following the same setting.

= Does it work on a multisite network? =

Yes. Network-activate the plugin to disable feeds on every site, or activate it on single sites only. Each site has its own options in `Settings -> Reading`.

= How do I keep one particular feed enabled? =

Use the `disable_feeds_disable_feed` filter and return `false` for the feed you want to keep. For example, to keep a feed registered under the name `podcast`:

`add_filter( 'disable_feeds_disable_feed', function ( $disable ) {
	return is_feed( 'podcast' ) ? false : $disable;
} );`

= What happens if I deactivate the plugin? =

Feeds work again straight away, exactly as WordPress and your theme provide them. Your options stay saved in case you activate the plugin again, and are removed when you delete the plugin.



== Changelog ==

= [1.4.5] - 2026-12-23 =
* Improved: feed redirects always lead to a page on your own site.
* Improved: feeds are disabled consistently for every form of feed address, including addresses with a query string (such as `/feed/?utm_source=x`) or without the final slash (`/feed`), feeds requested with POST, and custom feeds.
* Improved: feed readers that kept an old copy of a feed now get the same redirect or 404 as everyone else.
* Improved: bbPress forum, topic and reply feeds follow the "Page Not Found (404)" option.
* Improved: settings are validated when they are saved.
* Improved: on a multisite network, deleting the plugin removes its settings from every site.
* Fixed: the settings screen shows the 404 option as selected for sites whose setting was stored by a very old version. How those sites behave is unchanged.
* New: the `disable_feeds_disable_feed` filter keeps a single feed enabled (see the FAQ).
* Compatibility: tested with WordPress 7.2 and PHP 7.4 to 8.5.
* Your settings are not changed by this update.

= 1.4.4 =
* Add translation support.

= 1.4.3 =
* Compatiblity for for WP 3.6 when feed URLs are set to return a 404 response.

= 1.4.2 =
* Fix potential security issue when redirecting feeds.

= 1.4 =
* Added BBPress support, thanks to Matthew Sigley.

= 1.3.1 =
* Bugfix: Missing global variable caused error when feed URL were set to 404.

= 1.3 =
* More robust feed redirection. In some rare cases, WordPress fails to automatically redirect the user to the parent content. If this happens, the plugin now attempts a redirect by parsing the URL and removing the feed portion manually. Most installations will not be affected.

= 1.2.1 =
* Bugfix: Old WordPress feed URLs were not being redirected.

= 1.2 =
* Added the option to allow the global post and comment feeds.

= 1.1.1 =
* Bugfix: Redirect/404 setting in `Settings -> Reading` did not update properly.

= 1.1 =
* Added the option to disable redirection of feed requests (and issue a 404 instead)

= 1.0 =
* First public release.

== Upgrade Notice ==

= 1.4.5 =
Recommended update. Feeds are disabled more consistently, and the plugin is tested with WordPress 7.2. Your settings are kept.
