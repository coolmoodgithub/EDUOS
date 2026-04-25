<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Request;
use App\Core\Session;

class AuthController extends Controller
{
    public function showLogin(): void
    {
        if (Auth::check()) {
            $this->redirect('/dashboard');
        }

        $this->view('auth.login', [
            'error' => Session::getFlash('error'),
        ], 'auth');
    }

    public function login(Request $request): void
    {
        $login = trim((string) $request->input('login', ''));
        $password = (string) $request->input('password', '');

        if ($login === '' || $password === '') {
            Session::flash('error', 'Please enter your login details.');
            $this->redirect('/login');
        }

        if (!Auth::attempt($login, $password)) {
            Session::flash('error', 'Invalid credentials or inactive account.');
            $this->redirect('/login');
        }

        $this->redirect('/dashboard');
    }

    public function logout(): void
    {
        Auth::logout();
        Session::flash('error', 'You have been logged out.');
        $this->redirect('/login');
    }
}