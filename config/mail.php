<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../vendor/autoload.php';

class Mailer {
    private static function getConfig() {
        return [
            'host'       => 'smtp.hostinger.com',
            'username'   => 'info@varahiinfratech.com',
            'password'   => 'your-smtp-password',
            'port'       => 465,
            'encryption' => 'ssl',
            'from_email' => 'info@varahiinfratech.com',
            'from_name'  => 'Varahi Infratech',
        ];
    }

    public static function send($to, $subject, $body, $altBody = '') {
        $config = self::getConfig();
        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host       = $config['host'];
            $mail->SMTPAuth   = true;
            $mail->Username   = $config['username'];
            $mail->Password   = $config['password'];
            $mail->SMTPSecure = $config['encryption'];
            $mail->Port       = $config['port'];
            $mail->CharSet    = 'UTF-8';
            $mail->isHTML(true);

            $mail->setFrom($config['from_email'], $config['from_name']);
            $mail->addAddress($to);

            $mail->Subject = $subject;
            $mail->Body    = $body;
            $mail->AltBody = $altBody ?: strip_tags($body);

            return $mail->send();
        } catch (Exception $e) {
            error_log("Mail Error: " . $mail->ErrorInfo);
            return false;
        }
    }

    public static function sendEnquiryNotification($enquiry) {
        $subject = "New Enquiry – {$enquiry['name']} – Varahi Infratech";

        ob_start();
        include __DIR__ . '/../email-templates/admin-notification.php';
        $body = ob_get_clean();

        $settings = getSettings();
        $adminEmail1 = $settings['admin_email_1'] ?? 'info@varahiinfratech.com';
        $adminEmail2 = $settings['admin_email_2'] ?? 'contact@varahiinfratech.com';

        self::send($adminEmail1, $subject, $body);
        self::send($adminEmail2, $subject, $body);
    }

    public static function sendCustomerConfirmation($enquiry) {
        $subject = "Thank You – We've Received Your Enquiry – Varahi Infratech";

        ob_start();
        include __DIR__ . '/../email-templates/customer-confirmation.php';
        $body = ob_get_clean();

        self::send($enquiry['email'], $subject, $body);
    }
}
