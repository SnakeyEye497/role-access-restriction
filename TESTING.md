# Testing Guide for rtCamp Role-Based Access Restriction

## Quick Start Testing

### 1. Setup Local WordPress

**Using Local by Flywheel (Easiest):**
1. Download [Local by Flywheel](https://localwp.com/)
2. Create a new WordPress site
3. Copy the `rtcamp-role-access-restriction` folder to `wp-content/plugins/`
4. Activate the plugin

**Using XAMPP/WAMP:**
1. Install XAMPP or WAMP
2. Download WordPress and extract to `htdocs/wordpress`
3. Create database via phpMyAdmin
4. Complete WordPress installation
5. Copy plugin folder to `wp-content/plugins/`

**Using Docker:**
```bash
# Create docker-compose.yml
docker-compose up -d
# Access at http://localhost:8000
```

### 2. Install the Plugin

1. Navigate to WordPress admin (`/wp-admin`)
2. Go to **Plugins → Installed Plugins**
3. Find "rtCamp Role-Based Access Restriction"
4. Click **Activate**

### 3. Test Scenarios

#### Test 1: Basic Setup
✅ **Expected Result:** Plugin activates without errors

1. Activate plugin
2. Go to **Settings → Role Access**
3. Verify settings page loads correctly
4. Check that all WordPress roles are listed

#### Test 2: Global Settings
✅ **Expected Result:** Settings save correctly

1. Go to **Settings → Role Access**
2. Set default redirect URL: `http://yoursite.com/login`
3. Set restriction message: "Please log in to view this content."
4. Select post types: Posts, Pages
5. Click **Save Changes**
6. Refresh page and verify settings are saved

#### Test 3: Restrict a Post to Editors Only
✅ **Expected Result:** Only logged-in editors can access

**Setup:**
1. Create a test post titled "Editor Only Content"
2. In the **Access Restriction** meta box (right sidebar)
3. Check only "Editor" role
4. Enable redirect
5. Publish the post

**Test Cases:**
- **As Admin:** ✅ Should see content (admins always have access)
- **As Editor:** ✅ Should see content
- **As Author:** ❌ Should be redirected
- **As Subscriber:** ❌ Should be redirected
- **Logged out:** ❌ Should be redirected

#### Test 4: Multiple Roles
✅ **Expected Result:** Users with any allowed role can access

**Setup:**
1. Create post "Multi-Role Content"
2. Check "Editor" AND "Author" roles
3. Publish

**Test Cases:**
- **As Editor:** ✅ Should see content
- **As Author:** ✅ Should see content
- **As Subscriber:** ❌ Should be denied
- **Logged out:** ❌ Should be denied

#### Test 5: Custom Redirect URL
✅ **Expected Result:** Redirects to custom URL

**Setup:**
1. Create post "Custom Redirect Test"
2. Check "Subscriber" only
3. Enable redirect
4. Set custom redirect URL: `http://yoursite.com/pricing`
5. Publish

**Test:**
- Visit as logged-out user → Should redirect to `/pricing`

#### Test 6: Restriction Message (No Redirect)
✅ **Expected Result:** Shows custom message instead of content

**Setup:**
1. Create post "Message Test"
2. Check "Editor" only
3. **Disable** redirect checkbox
4. Publish

**Test:**
- Visit as Author → Should see restriction message instead of content
- Visit as Editor → Should see normal content

#### Test 7: No Restriction (Public)
✅ **Expected Result:** Everyone can access

**Setup:**
1. Create post "Public Content"
2. Leave ALL roles unchecked
3. Publish

**Test:**
- Anyone (logged in or out) → Should see content

#### Test 8: Custom Post Type
✅ **Expected Result:** Works with CPTs

**Setup:**
1. Install a plugin that creates CPTs (or use WooCommerce products)
2. Go to **Settings → Role Access**
3. Enable the custom post type
4. Create a CPT item and set restrictions
5. Test access

## 4. Create Test Users

You'll need users with different roles:

```php
// Add this to functions.php temporarily, then visit /wp-admin once

// Create Editor
$editor = wp_create_user('test_editor', 'password123', 'editor@test.com');
wp_update_user(['ID' => $editor, 'role' => 'editor']);

// Create Author
$author = wp_create_user('test_author', 'password123', 'author@test.com');
wp_update_user(['ID' => $author, 'role' => 'author']);

// Create Subscriber
$subscriber = wp_create_user('test_subscriber', 'password123', 'subscriber@test.com');
wp_update_user(['ID' => $subscriber, 'role' => 'subscriber']);
```

**Or create via admin:**
1. Go to **Users → Add New**
2. Create users with different roles
3. Use incognito/private windows to test different users

## 5. Testing Checklist

### Functionality Tests
- [ ] Plugin activates without errors
- [ ] Settings page loads correctly
- [ ] Settings save and persist
- [ ] Meta box appears on enabled post types
- [ ] Meta box doesn't appear on disabled post types
- [ ] Restrictions save correctly
- [ ] Redirect works for unauthorized users
- [ ] Custom redirect URLs work
- [ ] Restriction message displays when redirect disabled
- [ ] Multiple roles work correctly
- [ ] No restrictions = public access
- [ ] Administrators always have access
- [ ] Logged-out users are denied access when restricted

### Security Tests
- [ ] Non-admins can't access settings page
- [ ] Nonce verification prevents CSRF
- [ ] Input is sanitized (try entering `<script>alert('xss')</script>`)
- [ ] Output is escaped properly
- [ ] Direct file access is blocked (try accessing plugin file directly)

### Edge Cases
- [ ] What happens with deleted roles?
- [ ] What if user has multiple roles?
- [ ] What if custom redirect URL is invalid?
- [ ] What if restriction message is empty?
- [ ] Plugin deactivation/reactivation
- [ ] Plugin uninstall (data cleanup)

### Browser Testing
- [ ] Chrome
- [ ] Firefox
- [ ] Safari
- [ ] Edge

### WordPress Version Testing
- [ ] WordPress 5.0
- [ ] WordPress 6.0+
- [ ] Latest WordPress version

## 6. Debug Mode Testing

Enable debugging in `wp-config.php`:

```php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);
```

Check `/wp-content/debug.log` for any errors.

## 7. Quick Test Commands

**Check if plugin files are in place:**
```bash
ls -la wp-content/plugins/rtcamp-role-access-restriction/
```

**Check WordPress database for plugin data:**
```sql
SELECT * FROM wp_options WHERE option_name = 'rtcamp_rar_settings';
SELECT * FROM wp_postmeta WHERE meta_key LIKE '_rtcamp_rar_%';
```

## 8. Expected Database Changes

**After activation:**
- Option: `rtcamp_rar_settings` should exist

**After setting restrictions on a post:**
```sql
wp_postmeta:
- meta_key: _rtcamp_rar_allowed_roles (serialized array)
- meta_key: _rtcamp_rar_enable_redirect (0 or 1)
- meta_key: _rtcamp_rar_custom_redirect (URL string)
```

## 9. Common Issues & Solutions

| Issue | Solution |
|-------|----------|
| Meta box not showing | Check if post type is enabled in settings |
| Redirects not working | Check if "Enable redirect" is checked |
| Still see content when restricted | Clear browser cache, check if logged in as admin |
| Settings not saving | Check file permissions on wp-content |
| Plugin won't activate | Check PHP version (requires 7.2+) |

## 10. Automated Testing (Advanced)

For automated testing, consider using:
- **PHPUnit** for unit tests
- **WordPress Plugin Testing** framework
- **Codeception** for acceptance tests

## Success Criteria

✅ All scenarios pass without errors  
✅ No PHP warnings or notices in debug log  
✅ Restrictions work as expected for each role  
✅ Redirects function properly  
✅ Settings persist correctly  
✅ No security vulnerabilities  
✅ Clean uninstall (no orphaned data)

---

**Need Help?**
- Check `/wp-content/debug.log` for errors
- Verify user roles in **Users** menu
- Use browser dev tools to check redirects (Network tab)
- Test in incognito mode to avoid cache issues
