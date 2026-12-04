<?php namespace Livstag\Neobaraka\Controllers;

use Backend\Classes\Controller;
use BackendMenu;

class Users extends Controller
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
        BackendMenu::setContext('Livstag.Neobaraka', 'neobaraka', 'users');
    }

    public function onSendPassword()
    {
        $recordId = (int) ($this->params[0] ?? 0);
        $user = $recordId ? \Livstag\Neobaraka\Models\User::find($recordId) : null;
        if (!$user) {
            throw new \ApplicationException('Kullanıcı bulunamadı. Önce nick ve e-postayı kaydet.');
        }
        $email = strtolower(trim((string) $user->email));
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new \ApplicationException('Geçerli bir e-posta kaydedilmiş olmalı.');
        }
        if (trim((string) $user->username) === '') {
            throw new \ApplicationException('Nick kaydedilmiş olmalı.');
        }

        $password = \Livstag\Neobaraka\Classes\AppMail::makePassword();
        try {
            \Livstag\Neobaraka\Classes\AppMail::sendIssuedPassword($user, $password);
        } catch (\Throwable $e) {
            \Log::error('neobaraka issued password mail failed: ' . $e->getMessage());
            throw new \ApplicationException('E-posta gönderilemedi. Şifre değiştirilmedi.');
        }

        $user->password = $password;
        $user->email_verified_at = date('Y-m-d H:i:s');
        $user->save();
        \Livstag\Neobaraka\Classes\ActivityLog::note((int) $user->id, 'yeni şifre atandı ve e-posta ile gönderildi');

        \Flash::success('Şifre ' . $email . ' adresine gönderildi.');
    }
}
