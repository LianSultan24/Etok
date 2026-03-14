<?php
/**
 * ETOK Car AC Services — Verify OTP for Email Verification
 * Table: password_resets_otps (existing, type = 'email_verification')
 * POST body: { "email": "user@example.com", "otp": "123456" }
 */

ob_start();
require_once 'config.php';
ob_end_clean();

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }

// ── Parse request (cast to string — Flutter JSON may send non-strings) ──
$data  = json_decode(file_get_contents('php://input'), true);
$email = trim((string)($data['email'] ?? ''));
$otp   = preg_replace('/\D/', '', (string)($data['otp'] ?? ''));

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Invalid email address.']);
    exit;
}
if (strlen($otp) !== 6) {
    echo json_encode(['success' => false, 'message' => 'Please enter all 6 digits.']);
    exit;
}

$conn = getDBConnection();

// ── Fetch latest unused email_verification OTP ────────────────
$stmt = $conn->prepare("
    SELECT id, otp, expires_at
    FROM password_reset_otps
    WHERE email = ?
      AND type  = 'email_verification'
      AND used  = 0
    ORDER BY id DESC
    LIMIT 1
");
$stmt->bind_param('s', $email);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$row) {
    echo json_encode(['success' => false, 'message' => 'No verification code found. Please request a new one.']);
    $conn->close();
    exit;
}

if ($row['expires_at'] < date('Y-m-d H:i:s')) {
    echo json_encode(['success' => false, 'message' => 'Code has expired. Please request a new one.']);
    $conn->close();
    exit;
}

// String compare — preserves leading zeros (e.g. "012345")
if ($row['otp'] !== $otp) {
    echo json_encode(['success' => false, 'message' => 'Incorrect code. Please try again.']);
    $conn->close();
    exit;
}

// ── Mark as used (keeps audit trail) ─────────────────────────
$upd = $conn->prepare("UPDATE password_reset_otps SET used = 1 WHERE id = ?");
$upd->bind_param('i', $row['id']);
$upd->execute();
$upd->close();
$conn->close();

echo json_encode(['success' => true, 'message' => 'Email verified successfully.']);
exit;
?>