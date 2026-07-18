<?php

declare(strict_types=1);

namespace SundayWorld\DeployManager\Core;

use SundayWorld\DeployManager\Admin\AdminPage;

final class Plugin
{
    private static ?self $instance = null;

    private bool $booted = false;

    private function __construct()
    {
    }

    public static function instance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    public function boot(): void
    {
        if ($this->booted) {
            return;
        }

        $this->booted = true;

        $this->loadTextDomain();
        $this->registerServices();
    }

    private function loadTextDomain(): void
    {
        load_plugin_textdomain(
            'sundayworld-deploy-manager',
            false,
            dirname(SWDM_BASENAME) . '/languages'
        );
    }

    private function registerServices(): void
    {
        if (is_admin()) {
            (new AdminPage())->register();
        }

        do_action('swdm_loaded', $this);
    }
}
