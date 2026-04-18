<?php namespace Livstag\Neobaraka\Controllers;

use Backend\Classes\Controller;
use BackendMenu;

class Entries extends Controller
{
    public $implement = [
        \Backend\Behaviors\FormController::class,
        \Backend\Behaviors\ListController::class,
    ];

    public $formConfig = 'config_form.yaml';
    public $listConfig = 'config_list.yaml';

    public $requiredPermissions = ['livstag.neobaraka.access_entries'];

    public function __construct()
    {
        parent::__construct();
        BackendMenu::setContext('Livstag.Neobaraka', 'neobaraka', 'entries');
    }

    /**
     * Diğer kullanıcıların entry'lerini düzenleme/silme yetkisi yoksa
     * listeyi sahip olduklarına filtrele.
     */
    public function listExtendQuery($query)
    {
        if (!$this->user->hasAnyAccess(['livstag.neobaraka.moderate_entries'])) {
            $query->where('author_id', $this->user->id);
        }
    }

    public function formExtendQuery($query)
    {
        if (!$this->user->hasAnyAccess(['livstag.neobaraka.moderate_entries'])) {
            $query->where('author_id', $this->user->id);
        }
    }
}
