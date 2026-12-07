<?php

namespace App\Support;

class ModuleRegistry
{
    /**
     * Modules offered in the shell. The component gallery exists in local development only.
     *
     * @return array<string, array{label: string, icon: string, summary: string}>
     */
    public static function all(): array
    {
        $modules = config('orbit.modules');

        if (app()->environment('local')) {
            $modules['gallery'] = ['label' => 'Components', 'icon' => 'component', 'summary' => 'Shared component gallery.'];
        }

        return $modules;
    }
}
