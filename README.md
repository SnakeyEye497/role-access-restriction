# rtCamp Role-Based Access Restriction

A professional WordPress plugin that enables granular role-based access control for posts, pages, and custom post types.

## Features

✅ **Role-Based Restrictions**: Restrict content access to specific WordPress user roles  
✅ **Flexible Configuration**: Per-post/page control via meta box  
✅ **Custom Redirects**: Set global or per-content redirect URLs  
✅ **Custom Messages**: Display custom messages for unauthorized access  
✅ **Post Type Support**: Works with posts, pages, and custom post types  
✅ **Administrator Override**: Admins always have access  
✅ **Clean Code**: Follows WordPress coding standards  
✅ **Production Ready**: Sanitization, validation, and security best practices

## Installation

1. Upload the `rtcamp-role-access-restriction` folder to `/wp-content/plugins/`
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Navigate to **Settings → Role Access** to configure global settings

## Usage

### Global Settings

1. Go to **Settings → Role Access**
2. Configure:
   - **Default Redirect URL**: Where to redirect unauthorized users
   - **Restriction Message**: Message shown when redirect is disabled
   - **Enabled Post Types**: Select which post types can have restrictions

### Per-Content Restrictions

1. Edit any post/page
2. Find the **Access Restriction** meta box (sidebar)
3. Select roles that should have access
4. Optionally enable redirect and set custom redirect URL
5. Publish/Update

### How It Works

- **No roles selected**: Content is public (everyone can access)
- **Roles selected**: Only users with those roles can access
- **Administrators**: Always have access regardless of settings
- **Logged-out users**: Denied access if any restriction is set

## Code Quality

This plugin demonstrates rtCamp values:

- **PHP Best Practices**: PSR standards, proper OOP structure
- **WordPress Internals**: Hooks, filters, meta boxes, settings API
- **Security**: Nonces, capability checks, input sanitization, output escaping
- **Documentation**: Comprehensive inline documentation
- **Singleton Pattern**: Clean instance management
- **Production-Ready**: Error handling, validation, and edge cases covered

## Requirements

- WordPress 5.0 or higher
- PHP 7.2 or higher

## Technical Details

### Main Class Structure

```php
rtCamp_Role_Access_Restriction
├── Settings Management
├── Meta Box Implementation
├── Access Control Logic
└── Hook Management
```

### Key Functions

- `restrict_content_access()` - Template redirect for unauthorized access
- `filter_restricted_content()` - Content filtering with custom messages
- `user_has_access()` - Role-based access verification
- `save_meta_box_data()` - Secure meta data handling

### Database

**Post Meta Keys:**
- `_rtcamp_rar_allowed_roles` - Array of allowed role slugs
- `_rtcamp_rar_enable_redirect` - Enable/disable redirect (1/0)
- `_rtcamp_rar_custom_redirect` - Custom redirect URL

**Options:**
- `rtcamp_rar_settings` - Array of global settings

## Security Features

✅ Nonce verification on all form submissions  
✅ Capability checks (`manage_options`, `edit_post`)  
✅ Input sanitization (`esc_url_raw`, `sanitize_text_field`)  
✅ Output escaping (`esc_html`, `esc_attr`, `wp_kses_post`)  
✅ Prepared statements for database queries  
✅ Direct file access prevention

## Hooks & Filters

### Actions
- `template_redirect` - Early access control
- `add_meta_boxes` - Register meta box
- `save_post` - Save restriction settings
- `admin_menu` - Add settings page

### Filters
- `the_content` - Filter restricted content

## Testing

### Quick Start with Docker

```bash
cd wordpress
docker-compose up -d
```

Visit **http://localhost:8000** and complete WordPress setup.

### Testing Checklist

**1. Activate Plugin:**
- Go to Plugins → Installed Plugins
- Activate "rtCamp Role-Based Access Restriction"
- Verify no errors appear

**2. Configure Settings:**
- Navigate to Settings → Role Access
- Set default redirect URL
- Customize restriction message
- Select enabled post types
- Save changes

**3. Create Test Scenario:**
- Create users with different roles (Editor, Author, Subscriber)
- Create a post with role restrictions
- Test access as different users:
  - ✅ Admin: Always has access
  - ✅ Allowed role: Can view content
  - ❌ Restricted role: Gets redirected or sees message
  - ❌ Logged out: Denied access

**4. Test Features:**
- Multiple roles selection
- Custom redirect URLs
- Restriction messages (when redirect disabled)
- No restriction = public access
- Meta box saves correctly

### Detailed Testing

See [TESTING.md](TESTING.md) for comprehensive test scenarios and expected results.

### Alternative Testing Methods

- **Local by Flywheel**: https://localwp.com/
- **XAMPP**: See [XAMPP-SETUP.md](XAMPP-SETUP.md)
- **Existing WordPress**: Upload to `/wp-content/plugins/`

## License

GPL v2 or later

### 1.0.0
- Initial release
- Role-based access restrictions
- Meta box interface
- Global settings page
- Redirect functionality
- Custom restriction messages
