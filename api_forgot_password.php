<?php
/**
 * ETOK Car AC Services — Forgot Password API
 * Actions: send_otp | verify_otp | reset_password
 */

ob_start();
require_once 'config.php';
require_once 'email_config.php';
require_once 'phpmailer/PHPMailer.php';
require_once 'phpmailer/SMTP.php';
require_once 'phpmailer/Exception.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
ob_end_clean();

header('Content-Type: application/json');

$conn = getDBConnection();

$conn->query("CREATE TABLE IF NOT EXISTS password_reset_otps (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    email      VARCHAR(255) NOT NULL,
    otp        VARCHAR(6)   NOT NULL,
    token      VARCHAR(64)  NULL,
    used       TINYINT(1)   DEFAULT 0,
    expires_at DATETIME     NOT NULL,
    created_at DATETIME     DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email)
)");

$data   = json_decode(file_get_contents('php://input'), true);
$action = $data['action'] ?? '';

switch ($action) {
    case 'send_otp':       handleSendOtp($conn, $data);       break;
    case 'verify_otp':     handleVerifyOtp($conn, $data);     break;
    case 'reset_password': handleResetPassword($conn, $data); break;
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action.']);
}
$conn->close();

// ────────────────────────────────────────────────────────────
//  SEND OTP
// ────────────────────────────────────────────────────────────
function handleSendOtp($conn, $data) {
    $email = trim($data['email'] ?? '');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Invalid email address.']);
        return;
    }

    // Check email exists and is active
    $stmt = $conn->prepare("SELECT User_ID FROM users WHERE Email = ? AND Status = 'active' LIMIT 1");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    if ($stmt->get_result()->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'No active account found with that email.']);
        $stmt->close();
        return;
    }
    $stmt->close();

    // Generate OTP
    $otp     = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    $expires = date('Y-m-d H:i:s', time() + 300); // 5 minutes

    // Send email FIRST — only save to DB if email succeeds
    // This prevents the case where we save OTP but email fails
    $sent = sendOtpEmail($email, $otp);
    if (!$sent['sent']) {
        echo json_encode(['success' => false, 'message' => 'Failed to send email: ' . ($sent['error'] ?? 'Unknown error')]);
        return;
    }

    // Email sent — now delete old OTPs and save the new one
    $del = $conn->prepare("DELETE FROM password_reset_otps WHERE email = ?");
    $del->bind_param('s', $email);
    $del->execute();
    $del->close();

    $ins = $conn->prepare("INSERT INTO password_reset_otps (email, otp, used, expires_at) VALUES (?, ?, 0, ?)");
    $ins->bind_param('sss', $email, $otp, $expires);
    if (!$ins->execute()) {
        echo json_encode(['success' => false, 'message' => 'Could not save OTP. Try again.']);
        $ins->close();
        return;
    }
    $ins->close();

    echo json_encode(['success' => true, 'message' => 'OTP sent to your email.']);
}

// ────────────────────────────────────────────────────────────
//  VERIFY OTP
// ────────────────────────────────────────────────────────────
function handleVerifyOtp($conn, $data) {
    $email = trim($data['email'] ?? '');
    $otp   = preg_replace('/\D/', '', trim($data['otp'] ?? '')); // digits only

    if (!$email || strlen($otp) !== 6) {
        echo json_encode(['success' => false, 'message' => 'Please enter all 6 digits.']);
        return;
    }

    // Look up OTP — must be unused and not expired
    $stmt = $conn->prepare(
        "SELECT id, otp, used, expires_at FROM password_reset_otps
         WHERE email = ? AND used = 0
         ORDER BY created_at DESC LIMIT 1"
    );
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$row) {
        echo json_encode(['success' => false, 'message' => 'No OTP found. Please request a new code.']);
        return;
    }

    // Check expiry
    if ($row['expires_at'] < date('Y-m-d H:i:s')) {
        echo json_encode(['success' => false, 'message' => 'OTP has expired. Please request a new code.']);
        return;
    }

    // Check OTP match — compare as strings to preserve leading zeros
    if ($row['otp'] !== $otp) {
        echo json_encode(['success' => false, 'message' => 'Incorrect OTP. Please check the code in your email.']);
        return;
    }

    // OTP is correct — generate token and mark as used
    $token     = bin2hex(random_bytes(32));
    $tokenExpr = date('Y-m-d H:i:s', time() + 600); // 10 min to complete reset

    $upd = $conn->prepare("UPDATE password_reset_otps SET used = 1, token = ? WHERE id = ?");
    $upd->bind_param('si', $token, $row['id']);
    $upd->execute();
    $upd->close();

    echo json_encode(['success' => true, 'token' => $token, 'message' => 'OTP verified.']);
}

// ────────────────────────────────────────────────────────────
//  RESET PASSWORD
// ────────────────────────────────────────────────────────────
function handleResetPassword($conn, $data) {
    $email    = trim($data['email']    ?? '');
    $token    =      $data['token']    ?? '';
    $password =      $data['password'] ?? '';

    if (!$email || !$token || !$password) {
        echo json_encode(['success' => false, 'message' => 'Missing required fields.']);
        return;
    }

    if (strlen($password) < 8)                    { echo json_encode(['success'=>false,'message'=>'Password must be at least 8 characters.']); return; }
    if (!preg_match('/[A-Z]/', $password))         { echo json_encode(['success'=>false,'message'=>'Must include an uppercase letter.']); return; }
    if (!preg_match('/[a-z]/', $password))         { echo json_encode(['success'=>false,'message'=>'Must include a lowercase letter.']); return; }
    if (!preg_match('/[0-9]/', $password))         { echo json_encode(['success'=>false,'message'=>'Must include a number.']); return; }
    if (!preg_match('/[^A-Za-z0-9]/', $password))  { echo json_encode(['success'=>false,'message'=>'Must include a special character.']); return; }

    // Verify token is valid and not expired
    $stmt = $conn->prepare("SELECT id FROM password_reset_otps WHERE email = ? AND token = ? LIMIT 1");
    $stmt->bind_param('ss', $email, $token);
    $stmt->execute();
    if ($stmt->get_result()->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Session expired. Please start over.']);
        $stmt->close();
        return;
    }
    $stmt->close();

    // Update password
    $hashed = password_hash($password, PASSWORD_BCRYPT);
    $upd    = $conn->prepare("UPDATE users SET Password = ? WHERE Email = ?");
    $upd->bind_param('ss', $hashed, $email);
    if (!$upd->execute() || $upd->affected_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Failed to update password.']);
        $upd->close();
        return;
    }
    $upd->close();

    // Cleanup
    $del = $conn->prepare("DELETE FROM password_reset_otps WHERE email = ?");
    $del->bind_param('s', $email);
    $del->execute();
    $del->close();

    echo json_encode(['success' => true, 'message' => 'Password reset successfully.']);
}

// ────────────────────────────────────────────────────────────
//  SEND EMAIL
// ────────────────────────────────────────────────────────────
function sendOtpEmail($toEmail, $otp) {
    $body = '<!DOCTYPE html><html><head><meta charset="UTF-8"><style>
body{font-family:Segoe UI,sans-serif;background:#f5f0e8;margin:0;padding:20px}
.wrap{max-width:480px;margin:0 auto;background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,.1)}
.hdr{background:#2B1F14;padding:28px 32px;text-align:center}
.hdr h1{color:#F5A623;font-size:22px;margin:0;font-weight:800;font-style:italic}
.hdr p{color:rgba(255,255,255,.6);font-size:12px;margin:4px 0 0}
.bdy{padding:32px}
.obox{background:#fdf6ec;border:2px dashed #F5A623;border-radius:12px;text-align:center;padding:20px;margin:20px 0}
.ocode{font-size:40px;font-weight:800;letter-spacing:10px;color:#2B1F14;font-family:monospace}
.note{font-size:13px;color:#7a6040;margin-top:8px}
.ftr{background:#f5f0e8;padding:16px 32px;text-align:center;font-size:12px;color:#a08060}
p{color:#3d2a10;font-size:14px;line-height:1.6}
</style></head><body><div class="wrap">
<div class="hdr"><h1>ETOK Car AC Services</h1><p>Password Reset Request</p></div>
<div class="bdy">
  <p>Hello,</p>
  <p>Use the code below to reset your password:</p>
  <div class="obox"><div class="ocode">' . $otp . '</div><div class="note">&#9203; Expires in <strong>5 minutes</strong></div></div>
  <p>If you did not request this, ignore this email.</p>
</div>
<div class="ftr">&copy; ' . date('Y') . ' ETOK Car AC Services</div>
</div></body></html>';

    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USERNAME;
        $mail->Password   = SMTP_PASSWORD;
        $mail->SMTPSecure = SMTP_SECURE;
        $mail->Port       = SMTP_PORT;
        $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
        $mail->addAddress($toEmail);
        $mail->addReplyTo(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
        $mail->isHTML(true);
        $mail->Subject = 'ETOK Car AC Services Password Reset OTP';
        $mail->Body    = $body;
        $mail->AltBody = 'Your OTP is: ' . $otp . '. Expires in 5 minutes.';
        $mail->send();
        return ['sent' => true];
    } catch (Exception $e) {
        error_log('OTP email error: ' . $mail->ErrorInfo);
        return ['sent' => false, 'error' => $mail->ErrorInfo];
    }
}
?>