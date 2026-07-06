<?php

namespace App\Controllers;

class Portal extends BaseController
{
    public function index()
    {
        $data = ['activeNav' => 'home'];

        return view('layout/header', $data)
            . view('portal/home', $data)
            . view('layout/footer', $data);
    }

    public function services()
    {
        $data = [
            'pageTitle' => 'Our Services — Scrap on Wheels',
            'activeNav' => 'services',
        ];

        return view('layout/header', $data)
            . view('portal/services', $data)
            . view('layout/footer', $data);
    }

    public function contact()
    {
        $data = ['activeNav' => 'contact'];

        return view('layout/header', $data)
            . view('portal/contact', $data)
            . view('layout/footer', $data);
    }

    public function privacy()
    {
        return view('layout/header')
            . view('portal/privacy')
            . view('layout/footer');
    }

    public function terms()
    {
        return view('layout/header')
            . view('portal/terms')
            . view('layout/footer');
    }
}


