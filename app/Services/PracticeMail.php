<?php
declare(strict_types=1);
namespace App\Services;

/** Presentation only. The queue and direct senders own delivery and recipients. */
final class PracticeMail
{
    private const HEADINGS = [
        'contact_customer_confirmation' => ['Patient enquiries', 'We received your request', 'The clinic will follow up with you.'],
        'contact_admin' => ['Clinic inbox', 'New patient enquiry', 'Review this message and follow up with the sender.'],
        'verification' => ['Email verification', 'Verify your email', 'Enter your one-time code on the website.'],
        'test' => ['Email delivery', 'Your test email arrived', 'This message checks the clinic’s outgoing mail.'],
        'welcome' => ['Patient account', 'Welcome', 'Your account is ready to use.'],
        'password_reset' => ['Account security', 'Reset your password', 'Use the secure link in this email to choose a new password.'],
        'password_changed' => ['Account security', 'Password changed', 'Please check this change to your account.'],
        'login_notification' => ['Account security', 'New sign-in', 'Review this sign-in to your account.'],
        'appointment_accepted' => ['Visit update', 'Your visit is confirmed', 'Review the appointment details below.'],
        'appointment_declined' => ['Visit update', 'Please choose another time', 'The requested appointment was unavailable.'],
        'appointment_cancelled' => ['Visit update', 'Visit cancelled', 'Contact the clinic if you need another appointment.'],
        'appointment_completed' => ['Visit update', 'Thank you for visiting', 'Get in touch if you have follow-up questions.'],
        'blog_newsletter' => ['Patient guides', '', 'A new guide is available to read.'],
    ];

    /** $content is a trusted template fragment. Escape all submission data before passing it in. */
    public static function render(string $type, string $content, bool $admin = false): string
    {
        $settings = (new SettingsService())->public();
        $profile = (new SiteProfileService())->published();
        $theme = SiteProfileService::practice()['editorial'];
        $colors = $profile['palette'];
        // Site colours are validated against the canvas. The mail body also uses white and paper.
        foreach (['palette_text', 'palette_link'] as $key) {
            if (BrandAssetService::contrast($colors[$key], '#FFFFFF') < 4.5
                || BrandAssetService::contrast($colors[$key], $theme['paper']) < 4.5) {
                $colors[$key] = $theme['pine'];
            }
        }
        $phone = ClinicContactService::channelsFromSettings($settings)['phones'][0] ?? '';
        $logo = $profile['logo_url'] !== '' ? SeoService::publicUrl($profile['logo_url']) : '';
        [$section, $title, $preview] = self::HEADINGS[$type] ??
            [$admin ? 'Clinic inbox' : 'Patient services', '', 'An update from ' . $profile['name']];
        $legal = array_filter([$settings['gst_legal_name'] ?? '', $settings['gst_address'] ?? '',
            empty($settings['gstin']) ? '' : 'GSTIN ' . $settings['gstin']]);
        ob_start();
        try {
            require app_path('views/partials/practice-email.php');
            return (string)ob_get_contents();
        } finally {
            ob_end_clean();
        }
    }

    public static function receipt(array $submission): string
    {
        $pine = SiteProfileService::practice()['editorial']['pine'];
        $name = trim((string)($submission['name'] ?? ''));
        return '<p style="margin:0 0 12px">Hello ' . e($name ?: 'there') . ',</p>'
            . '<p style="margin:0 0 20px">Thank you for getting in touch. Our team will review your message and contact you using the details you provided.</p>'
            . self::fields(['Request reference' => $submission['id'] ?? ''])
            . '<h2 style="font:normal 24px/1.3 Georgia,serif;margin:24px 0 8px;color:' . $pine . '">What happens next?</h2>'
            . '<p style="margin:0 0 20px">If you requested a visit, please wait for the clinic to confirm a date and time before travelling.</p>'
            . MailQueueService::button('Contact the clinic', SeoService::publicUrl('/contact'))
            . '<p style="font-size:14px;color:#485e5b;margin:18px 0 0">Please keep medical reports and sensitive details for your consultation.</p>';
    }

    public static function alert(array $submission): string
    {
        $rows = ['Name' => $submission['name'], 'Email' => $submission['email'], 'Phone' => $submission['phone'] ?? '',
            'Regarding' => $submission['campaign_title'] ?? $submission['subject'], 'Message' => $submission['message']];
        foreach ($submission['form_data'] ?? [] as $key => $value) {
            $rows[] = [CampaignPageService::answerLabel($submission, (string)$key), $value];
        }
        $rows['Reference'] = $submission['id'];
        return '<p style="margin:0 0 18px">Please review the details below and contact the patient to follow up.</p>'
            . self::fields($rows)
            . MailQueueService::button('Open clinic inbox', SeoService::publicUrl('/admin/contact-submissions'))
            . '<p style="font-size:14px;color:#485e5b;margin:14px 0 0">For the clinic team only. Sign in to review the saved enquiry.</p>';
    }

    public static function verification(string $code, int $minutes): string
    {
        $theme = SiteProfileService::practice()['editorial'];
        return self::render('verification', '<p style="margin:0 0 18px">Enter this code on the website to continue.</p>'
            . '<div style="background:' . $theme['paper'] . ';padding:18px 0;text-align:center;color:' . $theme['pine'] . ';font:bold 32px/1.3 monospace;letter-spacing:5px;border-radius:10px">' . e($code) . '</div>'
            . '<p>It expires in <strong>' . $minutes . ' minutes</strong>. Never share your code.</p>'
            . '<p style="margin:0">If you didn’t request this code, you can ignore this email.</p>');
    }

    public static function deliveryTest(string $transport, string $from, string $sentAt): string
    {
        return self::render('test', '<p style="margin:0 0 18px">The website sent this message to check delivery to this inbox. No appointment was requested or scheduled.</p>'
            . self::fields(['Sent from' => $from, 'Delivery method' => strtoupper($transport), 'Sent at' => $sentAt])
            . MailQueueService::button('Visit the website', SeoService::publicUrl('/')));
    }

    /** Stack labels over values so long references and answers fit a phone. */
    private static function fields(array $rows): string
    {
        $palette = (new SiteProfileService())->published()['palette'];
        $canvas = $palette['palette_canvas'];
        // Inherited practice colours may differ from defaults used when the canvas was saved.
        foreach (['palette_text', 'palette_link'] as $key) {
            if (BrandAssetService::contrast($palette[$key], $canvas) < 4.5) {
                $palette[$key] = BrandAssetService::contrast('#000000', $canvas) >= 4.5 ? '#000000' : '#FFFFFF';
            }
        }
        $html = '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" bgcolor="' . $canvas . '" style="background:' . $canvas . ';border-left:3px solid ' . $palette['palette_primary'] . ';table-layout:fixed">';
        foreach ($rows as $label => $value) {
            if (is_int($label)) [$label, $value] = $value;
            if (trim((string)$value) === '') continue;
            $display = nl2br(e((string)$value), false);
            if ($label === 'Email' && filter_var($value, FILTER_VALIDATE_EMAIL)) {
                $display = '<a style="color:' . $palette['palette_link'] . '" href="mailto:' . e((string)$value) . '">' . $display . '</a>';
            } elseif ($label === 'Phone' && preg_match('/^\+?[0-9 ()-]{7,24}$/D', (string)$value)) {
                $display = '<a style="color:' . $palette['palette_link'] . '" href="tel:' . preg_replace('/[^0-9+]/', '', (string)$value) . '">' . $display . '</a>';
            } elseif (in_array($label, ['Request reference', 'Reference'], true)) {
                $display = '<span style="font-size:14px">' . str_replace('_', '_<wbr>', $display) . '</span>';
            }
            $html .= '<tr><td style="padding:12px 18px;border-bottom:1px solid #d5e5de;word-break:break-word;overflow-wrap:anywhere">'
                . '<div style="font:bold 12px/1.5 Arial,sans-serif;color:' . $palette['palette_link'] . ';letter-spacing:1px;text-transform:uppercase">' . e($label) . '</div>'
                . '<div style="font:16px/1.5 Arial,sans-serif;color:' . $palette['palette_text'] . '">' . $display . '</div></td></tr>';
        }
        return $html . '</table>';
    }
}
