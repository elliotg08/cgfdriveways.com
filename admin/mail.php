<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require '../vendor/autoload.php';

if ($_POST['emailtype'] == "info") {

    $mail = new PHPMailer(true);
        
    $mail->SMTPDebug = SMTP::DEBUG_SERVER;
    $mail->isSMTP();
    $mail->Host       = 'live.smtp.mailtrap.io';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'api';
    $mail->Password   = getenv('SMTP_PASSWORD');
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    $mail->setFrom('contact@crucifixum.com', 'Crucifixum');
    $mail->addAddress($_POST['email']);

    $mail->isHTML(); 
    $mail->Subject = 'Order confirmation';

    $emaildata = [
        "htmlContent" => '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <meta name="color-scheme" content="light only">
            <meta name="supported-color-scheme" content="light only">
            <title>Order Confirmation</title>
            <style>
                * {
                    font-family: "Inter", sans-serif;
                    margin: 0;
                    padding: 0;
                }

                body {
                    background-color: #ffffff;
                }

                .container {
                    max-width: 600px;
                    margin: 0 auto;
                }

                h1 {
                    font-size: 1.5rem;
                    font-weight: 600;
                    margin: 0 0 1.5rem 0;
                    color: #ffffff;
                }

                .summary {
                    color: #000000;
                }

                h2 {
                    font-size: 1rem;
                    font-weight: 600;
                    color: #000000;
                }

                .contact {
                    margin-top: 2rem;
                }

                .contact h2 {
                    margin-bottom: 0.2rem;
                    font-size: 0.8rem;
                    font-weight: 400;
                    color: #000000;
                    text-align: center;
                }

                .contact h3 {
                    font-size: 0.8rem;
                    font-weight: 600;
                    color: #000000;
                    text-align: center;
                }

                p {
                    font-size: 1rem;
                    font-weight: 400;
                    margin: 1.5rem 3rem 0;
                }

                .thankyou {
                    color: #ffffff;
                }

                .copyright {
                    color: #000000;
                }

                .order-summary {
                    width: 100%;
                    text-align: center;
                    padding: 2rem 0 1rem;
                }

                .delivery {
                    width: 100%;
                    text-align: center;
                    padding: 1rem 0 1rem;
                }

                .delivery .content {
                    display: flex;
                    justify-content: center;
                    text-align: left;
                }

                .delivery .content .address {
                    margin-right: 1.5rem;
                }

                .delivery .content .address h3 {
                    text-transform: uppercase;
                }

                .delivery .content .expected {
                    margin-left: 1.5rem;
                }

                .delivery-header {
                    margin: 0 0 0.8rem 0;
                }

                .footer {
                    margin: 2rem 0 2rem;
                    text-align: center;
                    color: #000000;
                }

                .logo {
                    margin-bottom: 0.5rem;
                    text-align: center;
                    max-height: 112.5px;
                }

                .logo img {
                    max-width: 150px;
                }

                .section1 {
                    background-color: #1f1f1f;
                    border-radius: 1rem;
                    width: 100%;
                    text-align: center;
                    padding: 2rem 0;
                }

                .ordernum {
                    display: flex;
                    width: 15rem;
                    height: 3rem;
                    background-color: #ffffff;
                    border-radius: 2rem;
                    margin: auto;
                    align-items: center;
                    justify-content: center;
                }

                table {
                    width: 100%;
                    border-collapse: separate;
                    border-spacing: 0 0.4rem;
                }

                table tr td .content {
                    display: flex;
                    align-items: center;
                }

                .image-quantity-container {
                    display: flex;
                }

                table tr td .content .image {
                    width: 6rem;
                    margin-right: 1rem;
                    border-radius: 0.4rem;
                }

                table tr td .content .quantity-count {
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    position: relative;
                    bottom: 0;
                    left: -1.4rem;
                    width: 1.75rem;
                    height: 1.75rem;
                    background-color: #161616;
                    color: #ffffff;
                    border-radius: 50%;
                    font-size: 0.9rem;
                }

                table tr td .content .details {
                    text-align: left;
                }

                h3 {
                    font-size: 1rem;
                    font-weight: 400;
                    color: #161616;
                }

                h4 {
                    font-size: 0.8rem;
                    font-weight: 400;
                    color: #808080;
                }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="logo">
                    <img src="https://crucifixum.com/images/logo-transparent.png" alt="Crucifixum">
                </div>
                <div class="section1">
                    <h1>Thanks For Your Order!</h1>
                    <div class="ordernum"><h2>Order Number: ' . $ordernum . '</h2></div>
                    <p class="thankyou">Thank you for your recent order. We are pleased to confirm that your order has been received and is currently being processed.</p>
                </div>

                <div class="order-summary">
                    <h1 class="summary">Order Summary</h1>
                    <h2>Order Total: £' . $paidtotal .'</h2>
                </div>
                <div class="delivery">
                    <h1 class="delivery-header summary">Delivery details</h1>
                    <div class="content">
                        <div class="address">
                            <h4>Your order will be sent to:</h4>
                            <h3>' . $address . '</h3>
                        </div>
                        <div class="expected">
                            <h4>Expected delivery:</h4>
                            <h3>4-10 business days</h3>
                        </div>
                    </div>
                </div>
                <div class="contact">
                    <h2>Get in touch</h2>
                    <h3>+44 7700 900000</h3>
                    <h3>contact@crucifixum.com</h3>
                </div>
                <div class="footer">
                    <p class="copyright">&copy;2024 Crucifixum</p>
                </div>
            </div>
        </body>
        </html>
    '];
                            
    $mail->Body = $emaildata['htmlContent'];

    $mail->send();
}

if ($_POST['emailtype'] == "invoice") {

    $mail = new PHPMailer(true);
        
    $mail->SMTPDebug = SMTP::DEBUG_SERVER;
    $mail->isSMTP();
    $mail->Host       = 'live.smtp.mailtrap.io';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'api';
    $mail->Password   = getenv('SMTP_PASSWORD');
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    $mail->setFrom('contact@crucifixum.com', 'Crucifixum');
    $mail->addAddress($_POST['email']);

    $mail->isHTML(); 
    $mail->Subject = 'Order confirmation';

    $emaildata = [
        "htmlContent" => '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <meta name="color-scheme" content="light only">
            <meta name="supported-color-scheme" content="light only">
            <title>Order Confirmation</title>
            <style>
                * {
                    font-family: "Inter", sans-serif;
                    margin: 0;
                    padding: 0;
                }

                body {
                    background-color: #ffffff;
                }

                .container {
                    max-width: 600px;
                    margin: 0 auto;
                }

                h1 {
                    font-size: 1.5rem;
                    font-weight: 600;
                    margin: 0 0 1.5rem 0;
                    color: #ffffff;
                }

                .summary {
                    color: #000000;
                }

                h2 {
                    font-size: 1rem;
                    font-weight: 600;
                    color: #000000;
                }

                .contact {
                    margin-top: 2rem;
                }

                .contact h2 {
                    margin-bottom: 0.2rem;
                    font-size: 0.8rem;
                    font-weight: 400;
                    color: #000000;
                    text-align: center;
                }

                .contact h3 {
                    font-size: 0.8rem;
                    font-weight: 600;
                    color: #000000;
                    text-align: center;
                }

                p {
                    font-size: 1rem;
                    font-weight: 400;
                    margin: 1.5rem 3rem 0;
                }

                .thankyou {
                    color: #ffffff;
                }

                .copyright {
                    color: #000000;
                }

                .order-summary {
                    width: 100%;
                    text-align: center;
                    padding: 2rem 0 1rem;
                }

                .delivery {
                    width: 100%;
                    text-align: center;
                    padding: 1rem 0 1rem;
                }

                .delivery .content {
                    display: flex;
                    justify-content: center;
                    text-align: left;
                }

                .delivery .content .address {
                    margin-right: 1.5rem;
                }

                .delivery .content .address h3 {
                    text-transform: uppercase;
                }

                .delivery .content .expected {
                    margin-left: 1.5rem;
                }

                .delivery-header {
                    margin: 0 0 0.8rem 0;
                }

                .footer {
                    margin: 2rem 0 2rem;
                    text-align: center;
                    color: #000000;
                }

                .logo {
                    margin-bottom: 0.5rem;
                    text-align: center;
                    max-height: 112.5px;
                }

                .logo img {
                    max-width: 150px;
                }

                .section1 {
                    background-color: #1f1f1f;
                    border-radius: 1rem;
                    width: 100%;
                    text-align: center;
                    padding: 2rem 0;
                }

                .ordernum {
                    display: flex;
                    width: 15rem;
                    height: 3rem;
                    background-color: #ffffff;
                    border-radius: 2rem;
                    margin: auto;
                    align-items: center;
                    justify-content: center;
                }

                table {
                    width: 100%;
                    border-collapse: separate;
                    border-spacing: 0 0.4rem;
                }

                table tr td .content {
                    display: flex;
                    align-items: center;
                }

                .image-quantity-container {
                    display: flex;
                }

                table tr td .content .image {
                    width: 6rem;
                    margin-right: 1rem;
                    border-radius: 0.4rem;
                }

                table tr td .content .quantity-count {
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    position: relative;
                    bottom: 0;
                    left: -1.4rem;
                    width: 1.75rem;
                    height: 1.75rem;
                    background-color: #161616;
                    color: #ffffff;
                    border-radius: 50%;
                    font-size: 0.9rem;
                }

                table tr td .content .details {
                    text-align: left;
                }

                h3 {
                    font-size: 1rem;
                    font-weight: 400;
                    color: #161616;
                }

                h4 {
                    font-size: 0.8rem;
                    font-weight: 400;
                    color: #808080;
                }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="logo">
                    <img src="https://crucifixum.com/images/logo-transparent.png" alt="Crucifixum">
                </div>
                <div class="section1">
                    <h1>Thanks For Your Order!</h1>
                    <div class="ordernum"><h2>Order Number: ' . $ordernum . '</h2></div>
                    <p class="thankyou">Thank you for your recent order. We are pleased to confirm that your order has been received and is currently being processed.</p>
                </div>

                <div class="order-summary">
                    <h1 class="summary">Order Summary</h1>
                    <h2>Order Total: £' . $paidtotal .'</h2>
                </div>
                <div class="delivery">
                    <h1 class="delivery-header summary">Delivery details</h1>
                    <div class="content">
                        <div class="address">
                            <h4>Your order will be sent to:</h4>
                            <h3>' . $address . '</h3>
                        </div>
                        <div class="expected">
                            <h4>Expected delivery:</h4>
                            <h3>4-10 business days</h3>
                        </div>
                    </div>
                </div>
                <div class="contact">
                    <h2>For any inquiries or concerns about your order, please contact our customer support team.</h2>
                    <h3>+44 7700 900000</h3>
                    <h3>contact@crucifixum.com</h3>
                </div>
                <div class="footer">
                    <p class="copyright">&copy;2024 Crucifixum</p>
                </div>
            </div>
        </body>
        </html>
    '];
                            
    $mail->Body = $emaildata['htmlContent'];

    $mail->send();
}

?>