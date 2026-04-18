<?php namespace Livstag\Neobaraka\Controllers;

use Backend\Classes\Controller;
use BackendMenu;

/**
 * Yazarlar (Users) backend controller'ı.
 * RainLab Builder konvansiyonuyla FormController + ListController davranışlarını uygular.
 */
class Users extends Controller
{
    public $implement = [
        \Backend\Behaviors\FormController::class,
        \Backend\Behaviors\ListController::class,
    ];

    public $formConfig = 'config_form.yaml';
    public $listConfig = 'config_list.yaml';

    public $requiredPermissions = ['livstag.neobaraka.access_users'];

    public function __construct()
    {
        parent::__construct();
        BackendMenu::setContext('Livstag.Neobaraka', 'neobaraka', 'users');
    }
}
