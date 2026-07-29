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
            'errors'    => session()->getFlashdata('errors') ?? [],
            'success'   => session()->getFlashdata('success'),
        ];

        return view('layout/header', $data)
            . view('portal/contact', $data)
            . view('layout/footer', $data);
    }

    public function contactSubmit()
    {
        $rules = [
            'name'    => 'required|min_length[2]|max_length[100]',
            'email'   => 'required|valid_email|max_length[120]',
            'phone'   => 'required|min_length[10]|max_length[20]',
            'company' => 'permit_empty|max_length[120]',
            'subject' => 'required|in_list[general,pickup,vendor,corporate,other]',
            'message' => 'required|min_length[10]|max_length[2000]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $inquiry = [
            'name'    => trim((string) $this->request->getPost('name')),
            'email'   => trim((string) $this->request->getPost('email')),
            'phone'   => trim((string) $this->request->getPost('phone')),
            'company' => trim((string) $this->request->getPost('company')),
            'subject' => (string) $this->request->getPost('subject'),
            'message' => trim((string) $this->request->getPost('message')),
            'sent_at' => date('c'),
            'ip'      => $this->request->getIPAddress(),
        ];

        $saved = $this->saveContactInquiry($inquiry);
        $emailResult = $this->sendContactEmails($inquiry);

        if (! $saved && ! $emailResult['company']) {
            return redirect()->back()
                ->withInput()
                ->with('errors', ['form' => lang('App.contactError')]);
        }

        if (! $emailResult['company']) {
            return redirect()->back()
                ->withInput()
                ->with('errors', ['form' => lang('App.contactEmailError')]);
        }

        $successMessage = lang('App.contactSuccess');

        if (! $emailResult['customer']) {
            $successMessage = lang('App.contactSuccessNoCustomerCopy');
        }

        return redirect()->to(site_url('contact'))
            ->with('success', $successMessage);
    }

    private function saveContactInquiry(array $inquiry): bool
    {
        $dir = WRITEPATH . 'contact_inquiries';

        if (! is_dir($dir) && ! mkdir($dir, 0755, true) && ! is_dir($dir)) {
            return false;
        }

        $filename = $dir . '/' . date('Y-m-d_His') . '_' . bin2hex(random_bytes(4)) . '.json';

        return file_put_contents($filename, json_encode($inquiry, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) !== false;
    }

    private function sendContactEmails(array $inquiry): array
    {
        $subjectLabel = $this->contactSubjectLabel($inquiry['subject']);
        $emailConfig  = config('Email');
        $companyInbox = $emailConfig->contactTo !== ''
            ? $emailConfig->contactTo
            : lang('App.contactEmail');

        $companySent = $this->deliverContactEmail(
            $companyInbox,
            'Contact Form: ' . $subjectLabel,
            $this->buildCompanyContactEmailBody($inquiry, $subjectLabel),
            $inquiry['email'],
            $inquiry['name']
        );

        $customerSent = $this->deliverContactEmail(
            $inquiry['email'],
            lang('App.contactCustomerEmailSubject'),
            $this->buildCustomerContactEmailBody($inquiry, $subjectLabel),
            $companyInbox,
            'Scrap On Wheels'
        );

        return [
            'company'  => $companySent,
            'customer' => $customerSent,
        ];
    }

    private function contactSubjectLabel(string $subjectKey): string
    {
        $subjects = [
            'general'   => lang('App.contactSubjectGeneral'),
            'pickup'    => lang('App.contactSubjectPickup'),
            'vendor'    => lang('App.contactSubjectVendor'),
            'corporate' => lang('App.contactSubjectCorporate'),
            'other'     => lang('App.contactSubjectOther'),
        ];

        return $subjects[$subjectKey] ?? $subjectKey;
    }

    private function buildCompanyContactEmailBody(array $inquiry, string $subjectLabel): string
    {
        return "New contact form submission\n\n"
            . 'Name: ' . $inquiry['name'] . "\n"
            . 'Email: ' . $inquiry['email'] . "\n"
            . 'Phone: ' . $inquiry['phone'] . "\n"
            . 'Company: ' . ($inquiry['company'] !== '' ? $inquiry['company'] : '—') . "\n"
            . 'Subject: ' . $subjectLabel . "\n\n"
            . "Message:\n" . $inquiry['message'] . "\n\n"
            . 'Sent at: ' . $inquiry['sent_at'] . "\n"
            . 'IP: ' . $inquiry['ip'] . "\n";
    }

    private function buildCustomerContactEmailBody(array $inquiry, string $subjectLabel): string
    {
        $intro = str_replace(
            '{name}',
            $inquiry['name'],
            lang('App.contactCustomerEmailIntro')
        );

        $footer = str_replace(
            ['{phone}', '{email}'],
            [lang('App.contactPhone'), lang('App.contactEmail')],
            lang('App.contactCustomerEmailFooter')
        );

        return $intro . "\n\n"
            . "Your submission details:\n"
            . 'Subject: ' . $subjectLabel . "\n"
            . 'Phone: ' . $inquiry['phone'] . "\n"
            . 'Company: ' . ($inquiry['company'] !== '' ? $inquiry['company'] : '—') . "\n\n"
            . "Message:\n" . $inquiry['message'] . "\n\n"
            . $footer . "\n";
    }

    private function deliverContactEmail(
        string $to,
        string $subject,
        string $body,
        ?string $replyToEmail = null,
        ?string $replyToName = null
    ): bool {
        $config = config('Email');

        if ($config->fromEmail === '' || $config->protocol !== 'smtp' || $config->SMTPHost === '') {
            log_message('error', 'Contact email is not configured for SMTP.');

            return false;
        }

        try {
            $email = service('email');
            $email->clear(true);
            $email->setTo($to);
            $email->setFrom(
                $config->fromEmail,
                $config->fromName !== '' ? $config->fromName : 'Scrap On Wheels'
            );

            if ($replyToEmail !== null && $replyToEmail !== '') {
                $email->setReplyTo($replyToEmail, $replyToName ?? '');
            }

            $email->setSubject($subject);
            $email->setMessage($body);

            $sent = $email->send(false);

            if (! $sent) {
                log_message('error', 'Contact email failed to {email}. Debug: {debug}', [
                    'email' => $to,
                    'debug' => $email->printDebugger(['headers']),
                ]);
            }

            return $sent;
        } catch (\Throwable $exception) {
            log_message('error', 'Contact email exception for {email}: {message}', [
                'email'   => $to,
                'message' => $exception->getMessage(),
            ]);

            return false;
        }
    }

    public function about()
    {
        $data = [
            'pageTitle' => 'About Us — Scrap On Wheels Global Private Limited',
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


