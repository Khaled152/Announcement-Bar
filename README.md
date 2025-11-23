## Announcement Bar

Lightweight, customizable announcement bar for WordPress. Display a site‑wide message at the top of your site with an optional CTA button, color controls, and a dismiss button. Responsive and accessible.

### Features
- **Top bar message**: Show a short announcement across the entire site.
- **CTA button**: Optional label and link to drive traffic to any URL.
- **Design controls**: Background and text color pickers in the admin.
- **Dismiss button**: Optional close “×” so visitors can hide the bar.
- **Responsive & accessible**: Works on mobile; semantic markup and ARIA labels.

### Requirements
- WordPress 5.2+
- PHP 7.4+

### Installation
1. Copy the `announcement-bar` folder into `wp-content/plugins/`.
2. In WordPress Admin, go to Plugins → Announcement Bar → Activate.
3. If you use a cache/minifier, clear it after activation.

### Usage
1. In the WordPress Admin, open the top‑level menu: **Announcement Bar**.
2. Fill in:
   - **Announcement text**
   - **Button text** (optional)
   - **Button link** (optional)
   - **Background color**
   - **Text color**
   - **Show close button**
3. Save. The bar renders at the top of every page.

### Markup & Selectors
- Container: `#announcement-ann-bar` (also has class `announcement-ann-bar`)
- CTA button: `.announcement-bar-btn`
- Close button: `.announcement-bar-close` (× icon, placed at the right)

The CTA inherits the bar’s text color (`currentColor`). Adjust colors in settings for instant theming.

### Styling Notes
- Base styles live in `assets/style.css` and are enqueued automatically.
- The close button is pinned to the far right; the bar reserves padding on the right so content stays centered.
- You can override styles in your theme by targeting the selectors above.

Example override (in your theme stylesheet):
```css
#announcement-ann-bar {
  background-color: #111;    /* or use the admin color picker */
  color: #fff;
}
.announcement-ann-bar .announcement-bar-btn {
  border-color: #fff;
}
```

### Accessibility
- Close control is a real `<button>` with `aria-label`.
- Focus styles are included for keyboard users.

### Changelog
- 1.0: Initial release


