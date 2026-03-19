<?php namespace Frukt\Frushop;

use System\Classes\PluginBase;

use Frukt\Frushop\Components\Shop as ComponentShop;

class Plugin extends PluginBase
{
    public function registerComponents()
    {
        return [
            ComponentShop::class => 'shop',
        ];
    }

    public function registerSettings(): array
    {
        return [
            'settings' => [
                'label'       => 'Настройки магазина',
                'description' => 'Управление настройками магазина.',
                'category'    => 'Frushop',
                'icon'        => 'icon-cog',
                'class'       => 'Frukt\Frushop\Models\Settings',
                'order'       => 500,
                'keywords'    => 'settings'
            ]
        ];
    }
}
