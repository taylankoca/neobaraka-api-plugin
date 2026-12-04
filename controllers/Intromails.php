<?php namespace Livstag\Neobaraka\Controllers;

use Backend\Classes\Controller;
use BackendMenu;
use Flash;
use Livstag\Neobaraka\Classes\AppMail;
use Livstag\Neobaraka\Models\IntroMail;
use System\Models\MailTemplate;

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
        $perPage = 50;
        $total = (int) IntroMail::count();
        $pages = max(1, (int) ceil($total / $perPage));
        $page = (int) input('page', 1);
        if ($page < 1) {
            $page = 1;
        }
        if ($page > $pages) {
            $page = $pages;
        }
        $this->vars['rows'] = IntroMail::orderBy('id', 'desc')
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get();
        $this->vars['page'] = $page;
        $this->vars['pages'] = $pages;
        $this->vars['total'] = $total;
        $this->vars['pageUrl'] = \Backend::url('livstag/neobaraka/intromails');
        $this->vars['waiting'] = IntroMail::where('status', 'queued')->count();
        $next = IntroMail::where('status', 'queued')->orderBy('send_at')->first();
        $this->vars['nextAt'] = $next ? $next->istanbul($next->send_at) : '';
        $preview = self::mailPreview();
        $this->vars['mailSubject'] = $preview['subject'];
        $this->vars['mailBody'] = $preview['body'];
        $this->vars['mailEditUrl'] = $preview['editUrl'];
    }

    protected static function mailPreview()
    {
        $template = MailTemplate::findOrMakeTemplate('livstag.neobaraka::mail.intro');
        $url = AppMail::introUrl();
        $subject = $template ? (string) $template->subject : 'neobaraka';
        $body = $template ? (string) $template->content_html : '';
        try {
            $body = \Twig::parse($body, ['url' => $url]);
        } catch (\Throwable $e) {
            $body = str_replace(['{{ url }}', '{{url}}'], [$url, $url], $body);
        }

        return [
            'subject' => $subject,
            'body' => $body,
            'editUrl' => $template ? \Backend::url('system/mailtemplates/update/' . $template->id) : '',
        ];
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
