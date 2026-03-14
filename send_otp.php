<?php
/**
 * ETOK Car AC Services — Send OTP for Email Verification
 * Table: password_resets_otps (existing, type = 'email_verification')
 * POST body: { "email": "user@example.com" }
 */

ob_start();
require_once 'config.php';
require_once 'phpmailer/PHPMailer.php';
require_once 'phpmailer/SMTP.php';
require_once 'phpmailer/Exception.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
ob_end_clean();

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }

// ── Parse request ─────────────────────────────────────────────
$data  = json_decode(file_get_contents('php://input'), true);
$email = trim((string)($data['email'] ?? ''));

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Invalid email address.']);
    exit;
}

$conn = getDBConnection();

// ── Auto-add `type` column safely (no IF NOT EXISTS — not all MySQL supports it) ──
$colCheck = $conn->query("
    SELECT COUNT(*) AS cnt
    FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME   = 'password_reset_otps'
      AND COLUMN_NAME  = 'type'
");
if ($colCheck) {
    $colRow = $colCheck->fetch_assoc();
    if ((int)$colRow['cnt'] === 0) {
        $conn->query("ALTER TABLE password_reset_otps ADD COLUMN type VARCHAR(30) NOT NULL DEFAULT 'password_reset' AFTER otp");
    }
}

// ── Check if email is already registered ─────────────────────
$chk = $conn->prepare("SELECT Customer_ID FROM customer_tb WHERE Email = ? LIMIT 1");
$chk->bind_param('s', $email);
$chk->execute();
$chk->store_result();
if ($chk->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => 'This email is already registered. Please login instead.']);
    $chk->close();
    $conn->close();
    exit;
}
$chk->close();

// ── Generate OTP ──────────────────────────────────────────────
$otp     = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
$expires = date('Y-m-d H:i:s', time() + 600); // 10 minutes

// ── Send email FIRST ──────────────────────────────────────────
$sent = sendVerificationEmail($email, $otp);
if (!$sent['sent']) {
    echo json_encode(['success' => false, 'message' => 'Failed to send email: ' . ($sent['error'] ?? 'Unknown error.')]);
    $conn->close();
    exit;
}

// ── Delete old email_verification OTPs for this email ─────────
$del = $conn->prepare("DELETE FROM password_reset_otps WHERE email = ? AND type = 'email_verification'");
$del->bind_param('s', $email);
$del->execute();
$del->close();

// ── Insert new OTP ─────────────────────────────────────────────
$ins = $conn->prepare("INSERT INTO password_reset_otps (email, otp, type, token, used, expires_at, created_at) VALUES (?, ?, 'email_verification', '', 0, ?, NOW())");
$ins->bind_param('sss', $email, $otp, $expires);
if (!$ins->execute()) {
    echo json_encode(['success' => false, 'message' => 'Could not save OTP. Error: ' . $conn->error]);
    $ins->close();
    $conn->close();
    exit;
}
$ins->close();
$conn->close();

echo json_encode(['success' => true, 'message' => 'Verification code sent to your email.']);
exit;

// ═════════════════════════════════════════════════════════════
//  EMAIL
// ═════════════════════════════════════════════════════════════
function sendVerificationEmail($toEmail, $otp) {
    $year = date('Y');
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
<div class="hdr"><h1>ETOK Car AC Services</h1><p>Email Verification</p></div>
<div class="bdy">
  <p>Hello,</p>
  <p>Use the code below to verify your email and complete your registration:</p>
  <div class="obox">
    <div class="ocode">' . $otp . '</div>
    <div class="note">&#9203; Expires in <strong>10 minutes</strong></div>
  </div>
  <p>If you did not sign up for an ETOK account, you can safely ignore this email.</p>
</div>
<div class="ftr">&copy; ' . $year . ' ETOK Car AC Services</div>
</div></body></html>';

    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USER;
        $mail->Password   = SMTP_PASS;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = SMTP_PORT;
        $mail->setFrom(SMTP_FROM, 'ETOK Car AC Services');
        $mail->addAddress($toEmail);
        $mail->addReplyTo(SMTP_FROM, 'ETOK Car AC Services');
        $mail->isHTML(true);
        $mail->Subject = 'ETOK - Email Verification Code';
        $mail->Body    = $body;
        $mail->AltBody = 'Your ETOK verification code is: ' . $otp . '. Expires in 10 minutes.';
        $mail->send();
        return ['sent' => true];
    } catch (Exception $e) {
        error_log('ETOK email verification error: ' . $mail->ErrorInfo);
        return ['sent' => false, 'error' => $mail->ErrorInfo];
    }
}
?>