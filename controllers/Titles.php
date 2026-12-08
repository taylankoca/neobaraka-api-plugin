<?php namespace Livstag\Neobaraka\Controllers;

use Backend\Classes\Controller;
use BackendMenu;
use Flash;
use Redirect;
use Livstag\Neobaraka\Classes\TitleMerge;
use Livstag\Neobaraka\Models\Title;

class Titles extends Controller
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
        BackendMenu::setContext('Livstag.Neobaraka', 'neobaraka', 'titles');
    }

    /**
     * Move every entry from this title into another title and leave a (bkz:) stub.
     */
    public function onMergeInto($recordId = null)
    {
        $source = Title::find($recordId ?: post('id'));
        if (!$source) {
            throw new \ApplicationException('Kaynak baslik bulunamadi.');
        }

        $raw = trim((string) post('target_title', ''));
        if ($raw === '') {
            throw new \ApplicationException('Hedef baslik yaz.');
        }

        $target = TitleMerge::findTitle($raw);
        if (!$target) {
            $target = new Title();
            $target->title = $raw;
            $target->slug = Title::makeSlug($raw);
            $target->created_by = $source->created_by;
            $target->save();
        }

        try {
            $result = TitleMerge::mergeInto($source, $target);
        } catch (\InvalidArgumentException $e) {
            throw new \ApplicationException($e->getMessage());
        }

        Flash::success(
            $result['moved'] . ' entry tasindi; kaynak baslikta bkz birakildi; '
            . $result['notified'] . ' yazara bildirim gitti.'
        );

        return Redirect::to(\Backend::url('livstag/neobaraka/titles/update/' . (int) $source->id));
    }
}
