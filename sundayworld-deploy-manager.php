<?php
/**
 * Plugin Name: Sunday World Deploy Manager
 * Plugin URI:  https://github.com/djsiya27/sundayworld-deploy-manager
 * Description: Secure GitHub-to-WordPress deployment, backup, health-check and rollback platform.
 * Version:     1.0.0-alpha1
 * Author:      Sunday World
 * Text Domain: sundayworld-deploy-manager
 * Domain Path: /languages
 * Requires PHP: 8.1
 * Requires at least: 6.4
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

define('SWDM_VERSION', '1.0.0-alpha1');
define('SWDM_FILE', __FILE__);
define('SWDM_PATH', plugin_dir_path(__FILE__));
define('SWDM_URL', plugin_dir_url(__FILE__));
define('SWDM_BASENAME', plugin_basename(__FILE__));

$autoload = SWDM_PATH . 'vendor/autoload.php';

if (!file_exists($autoload)) {
    add_action(
        'admin_notices',
        static function (): void {
            if (!current_user_can('activate_plugins')) {
                return;
            }

            echo '<div class="notice notice-error"><p>';
            echo esc_html__(
                'Sunday World Deploy Manager cannot start because Composer dependencies are missing. Run composer install.',
                'sundayworld-deploy-manager'
            );
            echo '</p></div>';
        }
    );

    return;
}

require_once $autoload;

register_activation_hook(
    SWDM_FILE,
    [\SundayWorld\DeployManager\Core\Activator::class, 'activate']
);

register_deactivation_hook(
    SWDM_FILE,
    [\SundayWorld\DeployManager\Core\Deactivator::class, 'deactivate']
);

add_action(
    'plugins_loaded',
    static function (): void {
        \SundayWorld\DeployManager\Core\Plugin::instance()->boot();
    }
);
