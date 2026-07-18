<?php

declare(strict_types=1);

namespace SundayWorld\DeployManager\Core;

final class Activator
{
    public static function activate(): void
    {
        if (version_compare(PHP_VERSION, '8.1', '<')) {
            deactivate_plugins(SWDM_BASENAME);

            wp_die(
                esc_html__(
                    'Sunday World Deploy Manager requires PHP 8.1 or newer.',
                    'sundayworld-deploy-manager'
                )
            );
        }

        if (get_option('swdm_installed_version') === false) {
            add_option('swdm_installed_version', SWDM_VERSION);
            add_option('swdm_deployment_history', []);
        } else {
            update_option('swdm_installed_version', SWDM_VERSION);
        }

        flush_rewrite_rules();
    }
}
