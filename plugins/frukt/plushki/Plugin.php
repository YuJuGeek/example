<?php namespace Frukt\Plushki;

use System\Classes\PluginBase;

class Plugin extends PluginBase
{
    public function registerComponents()
    {
        return [
            'Frukt\Plushki\Components\Feedback' => 'feedback',
            'Frukt\Plushki\Components\Subscription' => 'subscription',
            'Frukt\Plushki\Components\Blog' => 'blog',
        ];
    }

    public function registerSettings()
    {
    }
}
