<?php namespace Livstag\Neobaraka\Controllers;

use Backend\Classes\Controller;
use BackendMenu;
use Flash;
use Livstag\Neobaraka\Models\IntroMail;

class Intromails extends Controller
{
    public $requiredPermissions = [
        'neobaraka',
    ];

    public function __construct()
    {
        parent::__construct();
        BackendMenu::setContext('Livstag.Neobaraka', 'neobaraka', 'intromails');
    }

    public function index()
    {
        $this->pageTitle = 'tanıtım';
        $this->vars['rows'] = IntroMail::orderBy('id', 'desc')->limit(100)->get();
        $this->vars['waiting'] = IntroMail::where('status', 'queued')->count();
        $next = IntroMail::where('status', 'queued')->orderBy('send_at')->first();
        $this->vars['nextAt'] = $next ? $next->istanbul($next->send_at) : '';
    }

    public function onQueue()
    {
        $result = IntroMail::queueFromText(post('emails'));
        if ($result['added'] < 1 && $result['skipped'] < 1 && $result['bad'] < 1) {
            Flash::warning('adres yok.');
            return;
        }
        Flash::success(
            $result['added'] . ' adres sıraya alındı. '
            . $result['skipped'] . ' tanesi zaten vardı. '
            . $result['bad'] . ' tanesi adres değil.'
        );
        return \Backend::redirect('livstag/neobaraka/intromails');
    }
}
