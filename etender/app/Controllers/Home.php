<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        // Use the URL helper's base_url() function
        $homeUrl = base_url('/home');

        // Utilize the session service
        $this->session->set('key', 'value');

        // Load a view
        return view('welcome_message');
    }
}
