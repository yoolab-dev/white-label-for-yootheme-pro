# Changelog

All notable changes to this project are documented here. Versions follow [Semantic Versioning](https://semver.org/).

## [0.5.0] - 2026-12-24

### Changed

- **The plugin is now called Yoolab White Label for YOOtheme Pro** (on Joomla: System - Yoolab White
  Label for YOOtheme Pro). Nothing else changes in how it works.
  - **WordPress:** the folder and text domain are now `yoolab-white-label-for-yootheme-pro`, so an
    earlier copy (folder `white-label`) shows as a second plugin. Activate the new one **first**, then
    deactivate and delete the older one: the settings are kept. The new copy waits, and says so, while
    both are active.
  - **Joomla** updates in place and offers this version by itself from 0.4.0 on.
- Release files are named `yoolab-white-label-for-yootheme-pro-<cms>-<version>.zip`.
- The repository is now `yoolab-dev/yoolab-white-label-for-yootheme-pro`; the old links redirect.

## [0.4.0] - 2026-12-24

### Added

- **Joomla update notices:** the extension manager now offers new versions. Coming from 0.3.2 or older,
  install this zip over the old one once.
- **Joomla 5.4** support (5.4.12 or newer), next to Joomla 6.

### Changed

- **Requires PHP 8.3 or newer** (was 8.1). PHP 8.1 is out of support and 8.2 ends on 2026-12-31.
  WordPress refuses to activate the plugin on older PHP (`Requires PHP`); on Joomla the installer
  refuses to install or update it there.
- **Joomla 5.4.12 or 6.2.2 is the minimum:** the installer refuses older releases, which miss fixes for
  critical security flaws in Joomla itself.
- **YOOtheme Pro 5.0.60 is the declared minimum:** 5.0.0-5.0.59 let anyone run code on the server
  (CVE-2026-154967). The plugin does not block older versions.
- **Author:** Lucas C.S. (https://github.com/lucascouts) in the WordPress plugin header and the
  Joomla manifest, which showed no author before.
- The same commit now always builds the same zip files, with a `SHA256SUMS` file.

### Fixed

- Clients no longer see the "What's New in YOOtheme Pro" window, which YOOtheme opens for the first user
  who opens the customizer after an update. It follows the option that hides YOOtheme's help; the
  agency finds the news in Settings → About.
- Joomla 6: when a request fails before the plugin starts, Joomla's error page shows the original error
  again. The plugin's classes were not loaded yet, and that second error replaced it.

### Tests

- The e2e suite has its own lab (`tests/e2e/lab`) with WordPress, Joomla 6 and Joomla 5.4 on PHP 8.3.
- `bin/audit` checks the setting that opens YOOtheme's news window.

## [0.3.2] - 2026-12-11

### Changed

- **Licence:** MIT instead of GPL-2.0-or-later. Releases up to 0.3.1 keep their GPL-2.0-or-later grant.

## [0.3.1] - 2026-12-11

### Fixed

- WordPress child theme: when the zip cannot be written (temp directory missing or read-only), the
  download fails with its error message and an `ERROR` log line only, without a PHP warning first.

### Tests

- e2e covers the Joomla dashboard quick icon (YOOtheme's module is published only for that check).

## [0.3.0] - 2026-12-11

### Added

- **WordPress child theme:** Settings → White Label builds a child theme of YOOtheme named after the
  brand, with an optional author, author URL and screenshot, as a zip to install in Appearance → Themes.
  The Themes screen then shows the brand instead of YOOtheme; YOOtheme still updates as the parent
  and copies the site's theme settings, menus and widgets to the child on first activation. The plugin
  never installs or activates themes itself. New lock constants `WHITELABEL_THEME_AUTHOR`,
  `WHITELABEL_THEME_URI` and `WHITELABEL_THEME_SCREENSHOT`.
- `bin/audit` checks YOOtheme's child-theme config copy.

## [0.2.0] - 2026-12-11

### Added

- **Logo:** an image from the site's media replaces the customizer sidebar logo (up to 40 px high).
  The brand name stays its accessible name. Without a logo, the brand name shows as before.
- **Admin icon:** an image from the site's media replaces YOOtheme's icon, as a mask in the admin's
  text colour: on WordPress the admin menu item and the admin bar button, on Joomla the administrator
  menu item and the control-panel quick icon.
- WordPress picks both images in the media library; Joomla uses image fields. Only the site's own
  media is accepted, never a URL. New lock constants `WHITELABEL_LOGO` and `WHITELABEL_ICON`.
- `bin/audit` checks the markup the logo and icon depend on.

## [0.1.0] - 2026-12-11

First release, for WordPress and Joomla.

### Added

- **Rebranding** of the YOOtheme customizer for every user: customizer name, sidebar logo (with an
  accessible name), the "YOOtheme Help" string in every locale YOOtheme ships, and an optional help URL.
- **WordPress:** the admin menu item and the admin bar button show the brand. Settings live under
  Settings → White Label.
- **Joomla:** the admin menu item and the "System - YOOtheme Framework" plugin name show the brand.
  Settings live in the plugin's options form.
- **Client view:** users who can open the customizer but are not the agency no longer see API Key,
  Advanced (with Image Quality), System Check, About, or YOOtheme's help videos and links.
- **Save guard:** when a client saves, the settings of those hidden panels, including fields other
  extensions add to them, keep their stored values. A tampered save request cannot change them.
- **Locks:** every setting can be fixed with a `WHITELABEL_*` constant (`wp-config.php`, or Joomla's
  `defines.php`).
- **`bin/audit`:** checks a new YOOtheme release against the plugin's assumptions before you support it.
- **Security:** the YOOtheme API key is no longer sent to a client's browser; on Joomla, the template
  style form is guarded too, and only the agency can change the plugin's options (both CMSs).
- Uninstall removes the plugin's settings and generated files; the theme config is never touched.

Tested with YOOtheme Pro 5.0.56 on WordPress 7.1 and Joomla 6.2, PHP 8.4.
