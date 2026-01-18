# Contributing to rtCamp Role-Based Access Restriction

Thank you for your interest in contributing! This document outlines our development standards and practices.

## Code Standards

### WordPress Coding Standards

- Follow [WordPress PHP Coding Standards](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/php/)
- Use tabs for indentation
- Use Yoda conditions for comparisons
- Add inline documentation for all functions

### Security Guidelines

**Always:**
- Verify nonces for form submissions
- Check user capabilities before sensitive operations
- Sanitize all input data
- Escape all output data
- Use prepared statements for database queries

**Functions to use:**
- `esc_html()`, `esc_attr()`, `esc_url()` for output
- `sanitize_text_field()`, `sanitize_email()`, `esc_url_raw()` for input
- `wp_verify_nonce()` for nonce verification
- `current_user_can()` for capability checks

### PHP Standards

```php
// Good: Proper spacing, Yoda conditions, documentation
if ( 'active' === $status && current_user_can( 'edit_posts' ) ) {
    // Code here
}

// Bad: No spacing, incorrect comparison
if($status=='active' && current_user_can('edit_posts')) {
    // Code here
}
```

### Naming Conventions

- **Functions**: `rtcamp_rar_function_name()`
- **Classes**: `rtCamp_Class_Name`
- **Constants**: `RTCAMP_RAR_CONSTANT`
- **Hooks**: `rtcamp_rar_hook_name`

## Development Workflow

1. **Fork the repository**
2. **Create a feature branch**: `git checkout -b feature/your-feature-name`
3. **Write clean, documented code**
4. **Test thoroughly** on multiple WordPress versions
5. **Submit a pull request** with detailed description

## Testing Checklist

- [ ] Test with WordPress 5.0+
- [ ] Test with PHP 7.2+
- [ ] Verify all user roles work correctly
- [ ] Check redirect functionality
- [ ] Validate custom messages display properly
- [ ] Test meta box save functionality
- [ ] Verify settings page works
- [ ] Check for PHP errors/warnings
- [ ] Test with WP_DEBUG enabled

## Documentation

- Add PHPDoc blocks for all functions and classes
- Update README.md if adding new features
- Include inline comments for complex logic
- Keep code self-documenting when possible

## Pull Request Guidelines

### Title Format
```
[Type] Brief description

Types: Feature, Fix, Enhancement, Docs, Refactor
```

### Description Template
```markdown
## Description
Brief description of changes

## Changes Made
- Change 1
- Change 2

## Testing
How to test these changes

## Screenshots (if applicable)
```

## Questions?

Open an issue or contact the rtCamp team.

---

**Remember**: Clean code is maintainable code. Think about the next developer who will read your work!
