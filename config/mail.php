<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Charge PHPMailer : Composer s'il existe, sinon l'installation manuelle (libs/)
if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
    require_once __DIR__ . '/../vendor/autoload.php';
} else {
    require_once __DIR__ . '/../libs/PHPMailer/src/Exception.php';
    require_once __DIR__ . '/../libs/PHPMailer/src/PHPMailer.php';
    require_once __DIR__ . '/../libs/PHPMailer/src/SMTP.php';
}

// Les identifiants sont dans config/mail.local.php (non commité)
function mailConfig(): array {
    return require __DIR__ . '/mail.local.php';
}

// Envoie un e-mail HTML. Retourne true si envoyé, false sinon.
function sendMail(string $to, string $toName, string $subject, string $html): bool {
    $c = mailConfig();
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host     = $c['host'];
        $mail->SMTPAuth = true;
        $mail->Username = $c['username'];
        $mail->Password = $c['password'];
        $mail->Port     = $c['port'];
        if (!empty($c['secure'])) {
            $mail->SMTPSecure = $c['secure'];
        }
        $mail->CharSet = 'UTF-8';
        $mail->setFrom($c['from'], $c['from_name']);
        $mail->addAddress($to, $toName);
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $html;
        $mail->AltBody = strip_tags($html);
        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log('Mail error: ' . $mail->ErrorInfo);
        return false;
    }
}

// E-mail envoyé au client quand l'admin valide sa commande
function sendOrderValidatedMail(array $order, array $items, string $deliveryDate): bool {
    $rows = '';
    foreach ($items as $i) {
        $rows .= '<li>' . e($i['name']) . ' x ' . (int) $i['quantity']
              . ' (' . e($i['unit_price']) . ')</li>';
    }
    $html = '<h2>Your order #' . (int) $order['id'] . ' is confirmed</h2>'
          . '<p>Hello ' . e($order['first_name']) . ',</p>'
          . '<p>Your order has been validated. Expected delivery date: <strong>'
          . e($deliveryDate) . '</strong>.</p>'
          . '<ul>' . $rows . '</ul>'
          . '<p>Total: <strong>' . e($order['total']) . '</strong></p>'
          . '<p>Thank you for your purchase!</p>';

    return sendMail(
        $order['email'],
        $order['first_name'] . ' ' . $order['last_name'],
        'Order #' . $order['id'] . ' confirmed',
        $html
    );
}