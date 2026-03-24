<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('welcome_message');
    }

    public function ironpdfCpp(): string
    {
        return view('ironpdf_cpp');
    }
}
