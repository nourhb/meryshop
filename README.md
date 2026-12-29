# meryshop

WordPress site files for the Mery Shop store, exported from its Hostinger hosting.

## Screenshots

![Bundled WordPress readme](screenshots/home.png)

![Mobile view](screenshots/mobile.png)

The screenshots show the WordPress readme bundled in this repository. The
export is incomplete: it has no `wp-includes` directory and no theme under
`wp-content`, so the store itself does not boot from this repository alone.
It needs a full WordPress install, the site database, and the missing theme
files to run.

## Contents

- WordPress core entry files and `wp-admin`
- `wp-content/plugins/call-now-button`
- Hostinger mu-plugins for automatic updates and preview domains

## Running it

1. Install WordPress on a PHP and MySQL host.
2. Restore the site database and the missing theme files.
3. Point `wp-config.php` at that database and open the site in a browser.
