<?php
class MailHelper {
    public static function sendMail($to, $subject, $body) {
        $headers = [
            'MIME-Version: 1.0',
            'Content-type: text/html; charset=utf-8',
            'From: ' . MAIL_USERNAME,
            'Reply-To: ' . MAIL_USERNAME,
            'X-Mailer: PHP/' . phpversion()
        ];

        if (DEBUG_MODE) {
            Logger::log("Mail to: $to, Subject: $subject", 'debug');
            return true;
        }

        return mail($to, $subject, $body, implode("\r\n", $headers));
    }

    public static function getTemplate($template, $data) {
        $file = __DIR__ . '/../views/mail/' . $template . '.html';
        if (!file_exists($file)) {
            throw new Exception("Email template not found: $template");
        }

        $content = file_get_contents($file);
        foreach ($data as $key => $value) {
            $content = str_replace('{{' . $key . '}}', $value, $content);
        }
        
        return $content;
    }
}
?>