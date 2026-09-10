<?php namespace Livstag\Neobaraka\Controllers;

use Backend\Classes\Controller;
use BackendMenu;

class Attachmentcomments extends Controller
{
    public $implement = ['Backend\Behaviors\ListController', 'Backend\Behaviors\FormController'];

    public $listConfig = 'config_list.yaml';
    public $formConfig = 'config_form.yaml';

    public $requiredPermissions = [
        'neobaraka'
    ];

    public function __construct()
    {
        parent::__construct();
        BackendMenu::setContext('Livstag.Neobaraka', 'neobaraka', 'attachmentcomments');
    }
}
