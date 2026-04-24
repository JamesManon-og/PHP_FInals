<?php

namespace App\Controllers;

class HomeController extends BaseController
{
    /**
     * Dashboard / Home page.
     */
    public function index()
    {
        return view('home/index');
    }
}
