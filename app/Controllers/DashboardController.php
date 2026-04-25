<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\Dashboard;

class DashboardController extends Controller
{
    public function index(): void
    {
        if (!Auth::check()) {
            $this->redirect('/login');
        }

        $user = Auth::user();

        $dashboardModel = new Dashboard();
        $stats = $dashboardModel->getStatsBySchool((int)$user['school_id']);

        $this->view('dashboard.index', [
            'user' => $user,
            'stats' => $stats,
        ], 'base');
    }
}