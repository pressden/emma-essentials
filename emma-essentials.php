<?php
/**
 * Plugin Name:       Emma Essentials
 * Plugin URI:        https://github.com/pressden/emma-essentials
 * Description:       Companion plugin for the Emma theme: site behavior that doesn't belong in a theme.
 * Version:           1.0.0
 * Requires at least: 7.2
 * Requires PHP:      8.4
 * Author:            D.S. Webster | Eric Michel
 * Author URI:        https://github.com/pressden
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       emma-essentials
 * Update URI:        https://github.com/pressden/emma-essentials
 *
 * @package EmmaEssentials
 */

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/inc/emoji.php';
require_once __DIR__ . '/inc/search.php';
