<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Load Composer's autoloader
require 'phpMailer/Exception.php';
require 'phpMailer/PHPMailer.php';
require 'phpMailer/SMTP.php';

// Create an instance; passing `true` enables exceptions
$mail = new PHPMailer(true);

try {
    // Server settings
    $mail->SMTPDebug = SMTP::DEBUG_OFF; // Set to SMTP::DEBUG_SERVER for debugging
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'thegaloregourmet@gmail.com';
    $mail->Password   = 'ubkrcolvjdbfouse';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    // Recipients
    $mail->setFrom('thegaloregourmet@gmail.com', 'The Galore Gourmet Team');
    $mail->addAddress($_POST['email'], $_POST['first-name']);

    // Content
    $mail->isHTML(true);
    $mail->Subject = 'Welcome to The Galore Gourmet Family! Your 10% Off Awaits';
    $mail->Body    = 'Hello Gourmet Enthusiast,'. '<br><br>Welcome to The Galore Gourmet, where your culinary adventures begin! 🌟' . '<br><br>We’re thrilled to have you on board. To celebrate, we’re gifting you a 10% off coupon code to enhance your next grocery shopping spree! 🛒'. '<br><br>Your Exclusive Coupon Code: <strong>' . generatePromoCode() . '</strong><br><br>Use this code at checkout and dive into our treasure trove of gourmet groceries. From exotic spices to artisan treats, we’ve got everything to make your meals magical.'. '<br><br>Happy cooking and bon appétit!' . '<br><br>Warmest wishes,' . '<br>The Galore Gourmet Team';


    $mail->send();
    echo 'Promo Code Has Been Sent';
} catch (Exception $e) {
    echo "We are unable to send you promo code. Mailer Error: {$mail->ErrorInfo}";
}

// Function to generate a random promotion code
function generatePromoCode($length = 8) {
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $promoCode = '';
    for ($i = 0; $i < $length; $i++) {
        $promoCode .= $characters[rand(0, strlen($characters) - 1)];
    }
    return $promoCode;
}
?>
