<?php

declare(strict_types=1);

namespace SundayWorld\DeployManager\Core;

final class Deactivator
{
    public static function deactivate(): void
    {
        delete_transient('swdm_deployment_lock');

        flush_rewrite_rules();
    }
}
