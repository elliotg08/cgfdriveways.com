<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

define('SECRET_KEY', getenv('TURNSTILE_SECRET_KEY'));

function verify() {
    $ip = $_SERVER['HTTP_CF_CONNECTING_IP'];
    $token = $_POST['cf-turnstile-response'];

    // Validate the token by calling the "/siteverify" API endpoint.
    $url = 'https://challenges.cloudflare.com/turnstile/v0/siteverify';

    $data = array(
        'secret' => SECRET_KEY,
        'response' => $token,
        'remoteip' => $ip
    );

    $options = array(
        'http' => array(
            'header' => "Content-type: application/x-www-form-urlencoded\r\n",
            'method' => 'POST',
            'content' => http_build_query($data)
        )
    );

    $context = stream_context_create($options);
    $result = file_get_contents($url, false, $context);
    
    if ($result === FALSE) {
        // Handle the request error.
    } else {
        $outcome = json_decode($result, true);
        
        if ($outcome['success']) {
            $mail = new PHPMailer(true);
            
            $mail->SMTPDebug = SMTP::DEBUG_SERVER;
            $mail->isSMTP();
            $mail->Host       = 'live.smtp.mailtrap.io';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'api';
            $mail->Password   = getenv('SMTP_PASSWORD');
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            // Get inputs
            $name = $_POST['name'];
            $email = $_POST['email'];
            $phone = $_POST['phone'];
            $message = $_POST['message'];

            $mail->setFrom('form@cgfdriveways.com', $name);
            $mail->addAddress('contact@cgfdriveways.com', 'Contact');   
            $mail->addReplyTo($email, $name);

            $mail->Subject = $phone;
            $mail->Body = $message;

            try {
                $mail->send();
                header("Location: /?emailsuccess#contact");
                //echo 'Message has been sent';
            } catch (Exception $e) {
                header("Location: /?emailerror#contact");
                //echo $e->getMessage();
            }
        } else {
            // Token verification failed. Handle accordingly.
            header("Location: /?emailerror#contact");
        }
    }
}

// Call the function to handle the form submission.
verify();
?>