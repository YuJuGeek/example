<?php namespace Frukt\Plushki\Controllers;

use Backend\Classes\Controller;
use Backend\Facades\BackendMenu;


class Feedbacks extends Controller
{
    public $implement = [
        'Backend\Behaviors\ListController',
        'Backend\Behaviors\FormController'
    ];

    public $listConfig = 'config_list.yaml';
    public $formConfig = 'config_form.yaml';

    public function __construct()
    {
        parent::__construct();
        BackendMenu::setContext('Frukt.Plushki', 'main-menu-item', 'side-menu-item');
    }
}
