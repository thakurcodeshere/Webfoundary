# Foundry OnePage — Installation & Setup Guide

This guide walks you through deploying the `foundry-theme` to any standard WordPress installation (local, staging, or production).

---

## 1. Quick Installation via WordPress Admin

1. Compress the `foundry-theme/` folder into a ZIP archive named `foundry-theme.zip`.
2. Log in to your WordPress Admin dashboard (`/wp-admin`).
3. Navigate to **Appearance → Themes → Add New → Upload Theme**.
4. Choose `foundry-theme.zip` and click **Install Now**.
5. Click **Activate**.

---

## 2. Direct FTP / File Manager Installation

1. Upload the entire `foundry-theme` directory to your server at:
   ```text
   /wp-content/themes/foundry-theme/
   ```
2. Log in to WordPress Admin → **Appearance → Themes**.
3. Locate **Foundry OnePage** and click **Activate**.

---

## 3. Initial Configuration & Verification

Upon theme activation, the theme automatically:
- Creates the dedicated database table `wp_foundry_leads` for capturing inquiries.
- Registers the **Services** Custom Post Type (`foundry_service`).
- Adds the **Lead Pipeline** dashboard to your WordPress admin sidebar (**WP Admin → Leads**).
- Registers the Customizer controls under **Appearance → Customize → Foundry OnePage Settings**.

### Recommended Settings:
1. **Reading Settings**: Navigate to **Settings → Reading**. Ensure "Your latest posts" or a designated Front Page is set. The theme's `front-page.php` orchestrates the single-page layout automatically.
2. **Permalinks**: Navigate to **Settings → Permalinks** and choose **Post name** (`/%postname%/`), then click **Save Changes**.
3. **Notification Email**: Go to **Appearance → Customize → Foundry OnePage Settings → Contact & Lead Routing** and enter your desired notification email.

---

## 4. Server Requirements

- **PHP Version**: 7.4 or higher (PHP 8.0, 8.1, 8.2, 8.3 fully supported)
- **WordPress Version**: 6.0+ (Tested up to WordPress 6.7)
- **MySQL / MariaDB**: 5.7+ / 10.3+
- **HTTPS**: Recommended for production SSL encryption.
