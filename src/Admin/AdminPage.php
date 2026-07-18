<?php

declare(strict_types=1);

namespace SundayWorld\DeployManager\Admin;

final class AdminPage
{
    private const PAGE_SLUG = 'sundayworld-deploy-manager';

    public function register(): void
    {
        add_action('admin_menu', [$this, 'addMenuPage']);
        add_action('admin_enqueue_scripts', [$this, 'enqueueAssets']);
    }

    public function addMenuPage(): void
    {
        add_menu_page(
            __('Sunday World DevOps', 'sundayworld-deploy-manager'),
            __('SW DevOps', 'sundayworld-deploy-manager'),
            'manage_options',
            self::PAGE_SLUG,
            [$this, 'render'],
            'dashicons-cloud-upload',
            58
        );
    }

    public function enqueueAssets(string $hookSuffix): void
    {
        if ($hookSuffix !== 'toplevel_page_' . self::PAGE_SLUG) {
            return;
        }

        wp_enqueue_style(
            'swdm-admin',
            SWDM_URL . 'assets/css/admin.css',
            [],
            SWDM_VERSION
        );

        wp_enqueue_script(
            'swdm-admin',
            SWDM_URL . 'assets/js/admin.js',
            [],
            SWDM_VERSION,
            true
        );
    }

    public function render(): void
    {
        if (!current_user_can('manage_options')) {
            wp_die(
                esc_html__(
                    'You do not have permission to access this page.',
                    'sundayworld-deploy-manager'
                )
            );
        }

        $phpVersion = PHP_VERSION;
        $wpVersion  = get_bloginfo('version');
        ?>
        <div class="wrap swdm-wrap">
            <div class="swdm-header">
                <div>
                    <h1><?php esc_html_e('Sunday World DevOps', 'sundayworld-deploy-manager'); ?></h1>

                    <p>
                        <?php esc_html_e(
                            'Secure deployment management for Sunday World WordPress projects.',
                            'sundayworld-deploy-manager'
                        ); ?>
                    </p>
                </div>

                <span class="swdm-version">
                    <?php echo esc_html('v' . SWDM_VERSION); ?>
                </span>
            </div>

            <div class="swdm-grid">
                <section class="swdm-card">
                    <h2><?php esc_html_e('Deployment Engine', 'sundayworld-deploy-manager'); ?></h2>

                    <span class="swdm-status swdm-status-warning">
                        <?php esc_html_e('Bootstrap only', 'sundayworld-deploy-manager'); ?>
                    </span>

                    <p>
                        <?php esc_html_e(
                            'The secure deployment API will be introduced in the next milestones.',
                            'sundayworld-deploy-manager'
                        ); ?>
                    </p>
                </section>

                <section class="swdm-card">
                    <h2><?php esc_html_e('System', 'sundayworld-deploy-manager'); ?></h2>

                    <dl class="swdm-details">
                        <div>
                            <dt><?php esc_html_e('WordPress', 'sundayworld-deploy-manager'); ?></dt>
                            <dd><?php echo esc_html($wpVersion); ?></dd>
                        </div>

                        <div>
                            <dt><?php esc_html_e('PHP', 'sundayworld-deploy-manager'); ?></dt>
                            <dd><?php echo esc_html($phpVersion); ?></dd>
                        </div>

                        <div>
                            <dt><?php esc_html_e('Environment', 'sundayworld-deploy-manager'); ?></dt>
                            <dd><?php echo esc_html(wp_get_environment_type()); ?></dd>
                        </div>
                    </dl>
                </section>

                <section class="swdm-card">
                    <h2><?php esc_html_e('Repositories', 'sundayworld-deploy-manager'); ?></h2>

                    <p>
                        <?php esc_html_e(
                            'No repositories have been registered yet.',
                            'sundayworld-deploy-manager'
                        ); ?>
                    </p>
                </section>

                <section class="swdm-card">
                    <h2><?php esc_html_e('Recent deployments', 'sundayworld-deploy-manager'); ?></h2>

                    <p>
                        <?php esc_html_e(
                            'No deployments have been recorded.',
                            'sundayworld-deploy-manager'
                        ); ?>
                    </p>
                </section>
            </div>
        </div>
        <?php
    }
}
