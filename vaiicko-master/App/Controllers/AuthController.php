<?php

namespace App\Controllers;

use App\Configuration;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class AuthController extends BaseController
{
    public function authorize(Request $request, string $action): bool
    {
        return in_array($action, ['index', 'login', 'logout'], true);
    }

    public function index(Request $request): Response
    {
        return $this->redirect(Configuration::LOGIN_URL);
    }

    public function login(Request $request): Response
    {
        if ($this->user->isLoggedIn()) {
            return $this->redirect($this->url('home.index'));
        }

        $message = null;
        if ($request->isPost()) {
            $username = trim((string) $request->post('username'));
            $password = (string) $request->post('password');
            if ($username !== '' && $password !== '' && $this->app->getAuthenticator()->login($username, $password)) {
                return $this->redirect($this->url('home.index'));
            }
            $message = 'Nesprávne prihlasovacie meno alebo heslo.';
        }

        return $this->html(['message' => $message]);
    }

    public function logout(Request $request): Response
    {
        $this->app->getAuthenticator()?->logout();
        return $this->redirect(Configuration::LOGIN_URL);
    }
}
