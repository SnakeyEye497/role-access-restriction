=== rtCamp Role-Based Access Restriction ===
Contributors: rtcamp
Tags: access control, roles, permissions, security, restriction
Requires at least: 5.0
Tested up to: 6.4
Stable tag: 1.0.0
Requires PHP: 7.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Professional role-based access control for WordPress posts, pages, and custom post types.

== Description ==

rtCamp Role-Based Access Restriction is a powerful yet simple plugin that allows you to restrict access to your WordPress content based on user roles. Perfect for membership sites, educational platforms, and any site requiring granular content control.

= Key Features =

* **Role-Based Restrictions** - Restrict content to specific WordPress user roles
* **Flexible Control** - Set restrictions per post, page, or custom post type
* **Custom Redirects** - Define global or per-content redirect URLs
* **Custom Messages** - Display tailored messages for unauthorized users
* **Admin Override** - Administrators always have full access
* **Easy Meta Box** - Simple checkbox interface for setting restrictions
* **Clean Code** - Follows WordPress coding standards and best practices
* **Security First** - Proper sanitization, validation, and nonce verification

= Use Cases =

* Membership sites with tiered content access
* Educational platforms with student/teacher content
* Corporate intranets with department-specific content
* Premium content sections
* Beta feature access for specific user groups

= How It Works =

1. Install and activate the plugin
2. Configure global settings (Settings → Role Access)
3. Edit any post or page
4. Use the Access Restriction meta box to select allowed roles
5. Choose redirect or display a custom message

If no roles are selected, content is public. When roles are selected, only users with those roles can access the content.

= Developer Friendly =

Built with clean, well-documented code following WordPress coding standards. Includes hooks and filters for custom extensions.

== Installation ==

1. Upload the plugin folder to `/wp-content/plugins/`
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Go to Settings → Role Access to configure
4. Start restricting content using the meta box on posts/pages

== Frequently Asked Questions ==

= Can I restrict content to multiple roles? =

Yes! Simply check all the roles that should have access to the content.

= Do administrators need to be explicitly selected? =

No, administrators always have access regardless of restriction settings.

= What happens to logged-out users? =

If any restriction is set, logged-out users will be denied access.

= Can I customize the redirect URL per post? =

Yes, each post/page has an option for a custom redirect URL in the meta box.

= Does this work with custom post types? =

Yes! You can enable role restrictions for any public post type in the settings.

= Is this plugin secure? =

Absolutely. The plugin follows WordPress security best practices including nonce verification, capability checks, input sanitization, and output escaping.

== Screenshots ==

1. Settings page with global configuration options
2. Meta box on post editor for setting restrictions
3. Available roles display in settings
4. Restriction message shown to unauthorized users

== Changelog ==

= 1.0.0 =
* Initial release
* Role-based access restrictions
* Per-content meta box interface
* Global settings page
* Redirect functionality
* Custom restriction messages
* Support for all public post types

== Upgrade Notice ==

= 1.0.0 =
Initial release of rtCamp Role-Based Access Restriction.

== Credits ==

Developed by rtCamp - https://rtcamp.com

== Support ==

For support, please visit the plugin's GitHub repository or contact rtCamp support.
