<?php

namespace App\Core;

class App
{
    public function run(): void
    {
        Session::start();

        $router = new Router();
        $request = new Request();

        require base_path('routes/web.php');

        $router->dispatch($request);
    }
}