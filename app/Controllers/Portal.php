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

    public function vendors()
    {
        $data = [
            'pageTitle' => 'Vendor Network — Scrap on Wheels',
            'activeNav' => 'vendors',
        ];

        return view('layout/header', $data)
            . view('portal/vendors', $data)
            . view('layout/footer', $data);
    }

    public function corporate()
    {
        $data = [
            'pageTitle' => 'Corporate Solutions — Scrap on Wheels',
            'activeNav' => 'corporate',
        ];

        return view('layout/header', $data)
            . view('portal/corporate', $data)
            . view('layout/footer', $data);
    }

    public function resources()
    {
        $data = [
            'pageTitle' => 'Resources — Scrap on Wheels',
            'activeNav' => 'resources',
        ];

        return view('layout/header', $data)
            . view('portal/resources', $data)
            . view('layout/footer', $data);
    }

    public function rateCard()
    {
        $data = [
            'pageTitle' => 'Rate Card — Scrap on Wheels',
            'activeNav' => 'rate-card',
        ];

        return view('layout/header', $data)
            . view('portal/rate-card', $data)
            . view('layout/footer', $data);
    }

    public function contact()
    {
        $data = [
            'pageTitle' => 'Contact Us — Scrap on Wheels',
            'activeNav' => 'contact',
        ];

        return view('layout/header', $data)
            . view('portal/contact', $data)
            . view('layout/footer', $data);
    }

    public function about()
    {
        $data = [
            'pageTitle' => 'About Us — Scrap on Wheels',
            'activeNav' => 'about',
        ];

        return view('layout/header', $data)
            . view('portal/about', $data)
            . view('layout/footer', $data);
    }

    public function privacy()
    {
        $data = [
            'pageTitle' => 'Privacy Policy — Scrap On Wheels Global Private Limited',
            'activeNav' => '',
        ];

        return view('layout/header', $data)
            . view('portal/privacy', $data)
            . view('layout/footer', $data);
    }

    public function terms()
    {
        $data = [
            'pageTitle' => 'Terms & Conditions — Scrap On Wheels Global Private Limited',
            'activeNav' => '',
        ];

        return view('layout/header', $data)
            . view('portal/terms', $data)
            . view('layout/footer', $data);
    }

    public function refund()
    {
        $data = [
            'pageTitle' => 'Refund & Cancellation Policy — Scrap On Wheels Global Private Limited',
            'activeNav' => '',
        ];

        return view('layout/header', $data)
            . view('portal/refund', $data)
            . view('layout/footer', $data);
    }
}


