<?php
require_once 'session_check.php';
checkLogin();

// ── Fetch fresh user data from DB ───────────────────────────────
// db.php uses getDBConnection() function — no global $conn.
// We also avoid require_once db.php here because it forces
// Content-Type: application/json header which would break HTML output.
// Instead, connect directly using the same credentials.
$_profConn = new mysqli('localhost', 'root', '', 'admin_system_db');
if ($_profConn->connect_error) {
    die('DB connection failed: ' . $_profConn->connect_error);
}

// Safety: if user_id missing, force re-login
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
$_uid  = (int)$_SESSION['user_id'];
$_stmt = $_profConn->prepare(
    "SELECT First_name, Last_name, Email, Contact_Number
     FROM users WHERE User_ID = ?"
);
$_stmt->bind_param('i', $_uid);
$_stmt->execute();
$_row = $_stmt->get_result()->fetch_assoc();
$_stmt->close();
$_profConn->close();

if (!$_row) {
    // User not found in DB — could mean user_id in session is wrong
    // Uncomment below to debug: die('DEBUG: user_id=' . $_uid . ' not found in users table.');
    session_destroy();
    header('Location: login.php');
    exit;
}

// Debug: uncomment the line below temporarily if values still show blank
// error_log("profile.php DB fetch for user_id={$_uid}: " . json_encode($_row));
// Push fresh DB values into session so getUserInfo() returns them correctly
$_SESSION['first_name'] = $_row['First_name'];
$_SESSION['last_name']  = $_row['Last_name'];
$_SESSION['email']      = $_row['Email'];
$_SESSION['contact']    = $_row['Contact_Number'];

$userInfo = getUserInfo();
$isAdmin  = ($_SESSION['role'] === 'Admin');
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile — ETOK Car AC Services</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
    <style>
        /* ── Profile-specific styles (no conflicts with style.css) ── */

        /* Page header text → white */
        .page-title { color: #ffffff !important; }
        .page-sub   { color: rgba(255,255,255,.55) !important; }

        .profile-hero {
            background: var(--bg-card, #1a1208);
            border: 1px solid var(--border, rgba(245,166,35,.12));
            border-radius: 18px;
            padding: 28px 32px;
            display: flex;
            align-items: center;
            gap: 28px;
            margin-bottom: 22px;
            position: relative;
            overflow: hidden;
        }
        .profile-hero::before {
            content: '';
            position: absolute; top: -50px; right: -50px;
            width: 200px; height: 200px; border-radius: 50%;
            background: radial-gradient(circle, rgba(245,166,35,.1), transparent 70%);
            pointer-events: none;
        }
        .profile-avatar-big {
            width: 80px; height: 80px; border-radius: 50%;
            background: linear-gradient(135deg, #F5A623, #c47a10);
            display: flex; align-items: center; justify-content: center;
            font-size: 2rem; font-weight: 800; color: #fff;
            border: 3px solid rgba(245,166,35,.4);
            box-shadow: 0 0 0 6px rgba(245,166,35,.07);
            flex-shrink: 0; position: relative;
        }
        .avatar-online {
            position: absolute; bottom: 3px; right: 3px;
            width: 15px; height: 15px; border-radius: 50%;
            background: #4CAF82;
            border: 2.5px solid var(--bg-card, #1a1208);
        }
        .profile-hero-name { font-size: 1.4rem; font-weight: 800; color: #F5A623; margin-bottom: 4px; }
        .profile-role-badge {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 3px 12px; border-radius: 20px;
            background: rgba(245,166,35,.15);
            border: 1px solid rgba(245,166,35,.28);
            color: #F5A623; font-size: .73rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: .06em; margin-bottom: 10px;
        }
        .profile-meta { display: flex; gap: 18px; flex-wrap: wrap; }
        .profile-meta-item { display: flex; align-items: center; gap: 6px; font-size: .81rem; color: var(--text-sub, #b09070); }
        .profile-meta-item i { color: #F5A623; }
        .btn-profile-edit {
            display: inline-flex; align-items: center; gap: 7px;
            padding: 9px 18px; border-radius: 10px;
            background: linear-gradient(135deg, #F5A623, #d4890a);
            color: #fff; font-weight: 700; font-size: .84rem;
            border: none; cursor: pointer; transition: all .2s;
            box-shadow: 0 4px 14px rgba(245,166,35,.28); flex-shrink: 0;
        }
        .btn-profile-edit:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(245,166,35,.4); }

        /* Section cards */
        .profile-section {
            background: var(--bg-card, #1a1208);
            border: 1px solid var(--border, rgba(245,166,35,.12));
            border-radius: 16px; overflow: hidden; margin-bottom: 20px;
        }
        .profile-section-header {
            padding: 16px 22px 13px;
            border-bottom: 1px solid var(--border, rgba(245,166,35,.12));
            display: flex; align-items: center; justify-content: space-between;
        }
        .profile-section-title {
            font-size: .92rem; font-weight: 700; color: #F5A623;
            display: flex; align-items: center; gap: 8px;
        }
        .profile-section-title i { color: #F5A623; }
        .profile-section-body { padding: 20px 22px; }

        /* Detail rows */
        .pdetail-row {
            display: flex; align-items: flex-start;
            padding: 11px 0;
            border-bottom: 1px solid rgba(245,166,35,.055);
        }
        .pdetail-row:last-child { border-bottom: none; }
        .pdetail-label {
            width: 130px; flex-shrink: 0;
            font-size: .72rem; font-weight: 600;
            color: var(--text-muted, #8a7560);
            text-transform: uppercase; letter-spacing: .04em; padding-top: 2px;
        }
        .pdetail-value { flex: 1; font-size: .87rem; font-weight: 500; color: #ffffff; }
        .role-chip {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 3px 10px; border-radius: 20px;
            background: rgba(245,166,35,.14); color: #F5A623;
            border: 1px solid rgba(245,166,35,.22);
            font-size: .73rem; font-weight: 700;
        }
        .role-lock {
            display: inline-flex; align-items: center; gap: 4px;
            font-size: .7rem; color: var(--text-muted, #8a7560); margin-left: 8px;
        }

        /* View/Edit toggle */
        .view-state { display: block; }
        .edit-state { display: none; }
        .edit-state.active { display: block; }
        .view-state.hidden { display: none; }

        /* Form */
        .pform-group { margin-bottom: 16px; }
        .pform-group label {
            display: block; font-size: .72rem; font-weight: 600;
            color: var(--text-muted, #8a7560); text-transform: uppercase;
            letter-spacing: .05em; margin-bottom: 6px;
        }

        .pform-actions {
            display: flex; gap: 10px; justify-content: flex-end;
            margin-top: 4px; padding-top: 16px;
            border-top: 1px solid var(--border, rgba(245,166,35,.12));
        }
        .btn-psave {
            display: inline-flex; align-items: center; gap: 7px;
            padding: 9px 20px; border-radius: 9px;
            background: linear-gradient(135deg, #F5A623, #d4890a);
            color: #fff; font-weight: 700; font-size: .84rem;
            border: none; cursor: pointer; transition: all .2s;
            box-shadow: 0 3px 12px rgba(245,166,35,.25);
        }
        .btn-psave:hover { transform: translateY(-1px); box-shadow: 0 5px 18px rgba(245,166,35,.38); }
        .btn-pcancel {
            display: inline-flex; align-items: center; gap: 7px;
            padding: 9px 16px; border-radius: 9px;
            background: transparent;
            border: 1.5px solid rgba(255,255,255,.1);
            color: var(--text-muted, #8a7560); font-weight: 600; font-size: .84rem;
            cursor: pointer; transition: all .18s;
        }
        /* btn-pcancel hover removed */

        /* Password section toggle */
        .pw-toggle {
            display: flex; align-items: center; justify-content: space-between;
            cursor: pointer; padding: 2px 0;
        }
        .pw-toggle-label { font-size: .85rem; font-weight: 600; color: #F5A623; }
        .pw-toggle-icon {
            width: 27px; height: 27px; border-radius: 7px;
            background: rgba(245,166,35,.15); color: #F5A623;
            display: flex; align-items: center; justify-content: center; font-size: .88rem;
        }
        .pw-body { display: none; margin-top: 16px; }
        .pw-body.open { display: block; }

        /* Password strength bar */
        .pw-strength-bar {
            display: flex; gap: 4px; margin-top: 7px; margin-bottom: 6px;
        }
        .pw-seg {
            flex: 1; height: 4px; border-radius: 2px;
            background: rgba(255,255,255,.08); transition: background .25s;
        }

        /* Checklist */
        .pw-checks { display: flex; flex-wrap: wrap; gap: 4px 10px; margin-top: 4px; }
        .pw-check {
            font-size: .72rem; font-weight: 600;
            color: var(--text-muted, #8a7560); transition: color .2s;
            display: flex; align-items: center; gap: 4px;
        }
        .pw-check.ok { color: #4CAF82; }

        /* Eye button */
        .input-eye-wrap { position: relative; }
        .input-eye-wrap .etok-input { padding-right: 42px; }
        .input-eye-btn {
            position: absolute; right: 11px; top: 50%; transform: translateY(-50%);
            background: none; border: none;
            color: var(--text-muted, #8a7560); cursor: pointer; padding: 2px;
            font-size: .95rem; transition: color .15s; line-height: 1;
        }
        .input-eye-btn:hover { color: #F5A623; }

        /* Validation states */
        .etok-input.p-invalid { border-color: #E57373 !important; box-shadow: 0 0 0 3px rgba(229,115,115,.12) !important; }
        .etok-input.p-valid   { border-color: #4CAF82 !important; }
        .p-error-msg { font-size: .72rem; color: #E57373; margin-top: 4px; display: flex; align-items: center; gap: 4px; }
        .p-error-msg i { font-size: .8rem; }

        /* Page background */
        .content-area { background: #fdf6ec !important; }
        /* Page title + subtitle white */
        .page-title { color: #1a1208 !important; }
        .page-sub   { color: #2B1F14 !important; }
        /* Outer wrapper keeps all 3 cards same width */
        .profile-wrap { width: 100%; }
        /* Vertical layout — all 3 containers same full width */
        .profile-vertical {
            display: flex;
            flex-direction: column;
            gap: 0;
        }
        /* Responsive */

        @media (max-width: 640px) {
            .profile-hero { flex-direction: column; text-align: center; }
            .profile-meta { justify-content: center; }
            .btn-profile-edit { width: 100%; justify-content: center; }
        }
    </style>
</head>
<body>

    <!-- ═══════════════════════════════
         SIDEBAR
    ═══════════════════════════════ -->
    <aside class="sidebar" id="sidebar">

        <div class="sidebar-logo">
            <div class="logo-icon"><i class="bi bi-snow2"></i></div>
            <div class="logo-text">
                <div class="logo-name">Etok <span>Aircon</span></div>
                <div class="logo-sub">Car A/C Services</div>
                <span class="logo-badge"><?php echo htmlspecialchars($_SESSION['role']); ?> Dashboard</span>
            </div>
        </div>

        <div class="sidebar-section">
            <div class="sidebar-section-label">Overview</div>
            <a href="<?php echo $isAdmin ? 'admin_dashboard.php' : 'staff_dashboard.php'; ?>" class="menu-link">
                <i class="bi bi-grid-1x2"></i> Dashboard
            </a>
            <a href="<?php echo $isAdmin ? 'admin_dashboard.php' : 'staff_dashboard.php'; ?>" class="menu-link">
                <i class="bi bi-calendar-check"></i> Appointments
            </a>
            <a href="<?php echo $isAdmin ? 'admin_dashboard.php' : 'staff_dashboard.php'; ?>" class="menu-link">
                <i class="bi bi-calendar3"></i> Calendar
            </a>
        </div>

        <div class="sidebar-section">
            <div class="sidebar-section-label">Management</div>
            <?php if ($isAdmin): ?>
            <a href="admin_dashboard.php" class="menu-link"><i class="bi bi-clock-history"></i> History</a>
            <a href="admin_dashboard.php" class="menu-link"><i class="bi bi-people-fill"></i> Accounts</a>
            <?php endif; ?>
            <a href="<?php echo $isAdmin ? 'admin_dashboard.php' : 'staff_dashboard.php'; ?>" class="menu-link">
                <i class="bi bi-archive"></i> Archive
            </a>
        </div>

        <div class="sidebar-spacer"></div>

        <div class="sidebar-logout-wrap">
            <a href="#" data-bs-toggle="modal" data-bs-target="#logoutModal" class="sidebar-logout-link">
                <i class="bi bi-box-arrow-left"></i> Logout
            </a>
        </div>

    </aside>

    <!-- ═══════════════════════════════
         MAIN CONTENT
    ═══════════════════════════════ -->
    <div class="main-content">

        <!-- Top Header -->
        <div class="top-header">
            <div class="d-flex align-items-center gap-2">
                <button class="hamburger-btn d-lg-none" onclick="toggleSidebar()">
                    <i class="bi bi-list"></i>
                </button>
                <img src="assets/logo.png" alt="ETOK Logo" class="top-logo" onerror="this.style.display='none'">
                <span class="nav-title">
                    <span class="text-car">Car</span>
                    <span class="text-air"> Air</span>
                    <span class="text-conditioning"> Conditioning</span>
                    <span class="text-services"> Services</span>
                </span>
            </div>
            <a href="profile.php" class="topbar-user-pill topbar-user-pill--active" title="My Profile">
            <div class="tup-info">
                <span class="tup-name" id="topbarName"><?php echo htmlspecialchars(trim(($userInfo['first_name'] ?? '') . ' ' . ($userInfo['last_name'] ?? '')) ?: $userInfo['name']); ?></span>
                <span class="tup-role"><?php echo htmlspecialchars($_SESSION['role'] ?? 'Staff'); ?></span>
            </div>
            <div class="tup-avatar" id="topbarInitial"><?php echo strtoupper(substr($userInfo['first_name'] ?? $userInfo['name'], 0, 1)); ?></div>
        </a>
        </div>

        <!-- Content Area -->
        <div class="content-area">

            <div class="page-header">
                <div>
                    <h1 class="page-title">My Profile</h1>
                    <p class="page-sub">Manage your personal information and security settings</p>
                </div>
            </div>

            <div class="profile-wrap">
            <!-- ── HERO CARD ── -->
            <div class="profile-hero">
                <div style="position:relative;flex-shrink:0;">
                    <div class="profile-avatar-big" id="heroAvatar">
                        <?php echo strtoupper(substr($userInfo['first_name'] ?? $userInfo['name'], 0, 1)); ?>
                    </div>
                    <div class="avatar-online"></div>
                </div>
                <div style="flex:1;min-width:0;">
                    <div class="profile-hero-name" id="heroName">
                        <?php echo htmlspecialchars(trim(($userInfo['first_name'] ?? '') . ' ' . ($userInfo['last_name'] ?? ''))); ?>
                    </div>
                    <div class="profile-role-badge">
                        <i class="bi bi-<?php echo $isAdmin ? 'shield-fill-check' : 'person-badge-fill'; ?>"></i>
                        <?php echo htmlspecialchars($_SESSION['role'] ?? 'Staff'); ?>
                    </div>
                    <div class="profile-meta">
                        <div class="profile-meta-item">
                            <i class="bi bi-envelope-fill"></i>
                            <span id="heroEmail"><?php echo htmlspecialchars($userInfo['email'] ?: '—'); ?></span>
                        </div>
                        <div class="profile-meta-item">
                            <i class="bi bi-phone-fill"></i>
                            <span id="heroPhone"><?php echo htmlspecialchars($userInfo['contact'] ?: '—'); ?></span>
                        </div>
                    </div>
                </div>

            </div>

            <div class="profile-vertical">

                <!-- ── ACCOUNT DETAILS ── -->

                <div class="profile-section">
                    <div class="profile-section-header">
                        <div class="profile-section-title">
                            <i class="bi bi-person-fill"></i> Account Details
                        </div>
                        <button class="btn-profile-edit" style="padding:6px 14px;font-size:.78rem;" onclick="enterEditMode()" id="sectionEditBtn">
                            <i class="bi bi-pencil"></i> Edit
                        </button>
                    </div>
                    <div class="profile-section-body">

                        <!-- VIEW MODE -->
                        <div class="view-state" id="viewMode">
                            <div class="pdetail-row">
                                <div class="pdetail-label">First Name</div>
                                <div class="pdetail-value" id="vFirstName"><?php echo htmlspecialchars($userInfo['first_name'] ?: '—'); ?></div>
                            </div>
                            <div class="pdetail-row">
                                <div class="pdetail-label">Last Name</div>
                                <div class="pdetail-value" id="vLastName"><?php echo htmlspecialchars($userInfo['last_name'] ?: '—'); ?></div>
                            </div>
                            <div class="pdetail-row">
                                <div class="pdetail-label">Email</div>
                                <div class="pdetail-value" id="vEmail"><?php echo htmlspecialchars($userInfo['email'] ?: '—'); ?></div>
                            </div>
                            <div class="pdetail-row">
                                <div class="pdetail-label">Contact</div>
                                <div class="pdetail-value" id="vContact"><?php echo htmlspecialchars($userInfo['contact'] ?: '—'); ?></div>
                            </div>
                            <div class="pdetail-row">
                                <div class="pdetail-label">Role</div>
                                <div class="pdetail-value">
                                    <span class="role-chip">
                                        <i class="bi bi-<?php echo $isAdmin ? 'shield-fill-check' : 'person-badge-fill'; ?>"></i>
                                        <?php echo htmlspecialchars($_SESSION['role'] ?? 'Staff'); ?>
                                    </span>
                                    <span class="role-lock"><i class="bi bi-lock-fill"></i> Cannot be changed</span>
                                </div>
                            </div>
                            <div class="pdetail-row">
                                <div class="pdetail-label">Status</div>
                                <div class="pdetail-value">
                                    <span style="display:inline-flex;align-items:center;gap:5px;color:#4CAF82;font-size:.83rem;font-weight:600;">
                                        <i class="bi bi-circle-fill" style="font-size:.42rem;"></i> Active
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- EDIT MODE -->
                        <div class="edit-state" id="editMode">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="pform-group">
                                        <label>First Name <span style="color:#E57373">*</span></label>
                                        <input type="text" class="etok-input" id="eFirstName" placeholder="e.g. Juan" autocomplete="off">
                                        <div class="p-error-msg" id="err-eFirstName" style="display:none;"><i class="bi bi-exclamation-circle"></i><span></span></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="pform-group">
                                        <label>Last Name <span style="color:#E57373">*</span></label>
                                        <input type="text" class="etok-input" id="eLastName" placeholder="e.g. Dela Cruz" autocomplete="off">
                                        <div class="p-error-msg" id="err-eLastName" style="display:none;"><i class="bi bi-exclamation-circle"></i><span></span></div>
                                    </div>
                                </div>
                            </div>
                            <div class="pform-group">
                                <label>Email Address <span style="color:#E57373">*</span></label>
                                <input type="text" class="etok-input" id="eEmail" placeholder="e.g. juan@email.com" autocomplete="off">
                                <div class="p-error-msg" id="err-eEmail" style="display:none;"><i class="bi bi-exclamation-circle"></i><span></span></div>
                            </div>
                            <div class="pform-group">
                                <label>Contact Number <span style="color:#E57373">*</span></label>
                                <input type="text" class="etok-input" id="eContact" placeholder="e.g. 09123456789" maxlength="13" autocomplete="off">
                                <div class="p-error-msg" id="err-eContact" style="display:none;"><i class="bi bi-exclamation-circle"></i><span></span></div>
                            </div>
                            <div class="pform-group">
                                <label>Role</label>
                                <input type="text" class="etok-input" value="<?php echo htmlspecialchars($_SESSION['role'] ?? 'Staff'); ?>" disabled style="opacity:.55;cursor:not-allowed;">
                                <div style="font-size:.72rem;color:var(--text-muted,#8a7560);margin-top:4px;display:flex;align-items:center;gap:4px;">
                                    <i class="bi bi-lock-fill" style="color:#F5A623;font-size:.8rem;"></i> Role cannot be changed
                                </div>
                            </div>
                            <div class="pform-actions">
                                <button class="btn-pcancel" onclick="cancelEditMode()"><i class="bi bi-x"></i> Cancel</button>
                                <button class="btn-psave"   onclick="saveProfile()"><i class="bi bi-check-lg"></i> Save Changes</button>
                            </div>
                        </div>

                    </div>
                </div>


                <!-- ── SECURITY / CHANGE PASSWORD ── -->

                <div class="profile-section">
                    <div class="profile-section-header">
                        <div class="profile-section-title">
                            <i class="bi bi-lock-fill"></i> Security
                        </div>
                    </div>
                    <div class="profile-section-body">

                        <div class="pw-toggle" onclick="togglePwSection()">
                            <span class="pw-toggle-label">Change Password</span>
                            <span class="pw-toggle-icon">
                                <i class="bi bi-chevron-down" id="pwChevron"></i>
                            </span>
                        </div>

                        <div class="pw-body" id="pwBody">

                            <!-- Current Password -->
                            <div class="pform-group" style="margin-top:16px;">
                                <label>Current Password <span style="color:#E57373">*</span></label>
                                <div class="input-eye-wrap">
                                    <input type="password" class="etok-input" id="pwCurrent"
                                           placeholder="Enter your current password" autocomplete="current-password">
                                    <button type="button" class="input-eye-btn" onclick="toggleEye('pwCurrent','eyeCurrent')">
                                        <i class="bi bi-eye" id="eyeCurrent"></i>
                                    </button>
                                </div>
                                <div class="p-error-msg" id="err-pwCurrent" style="display:none;"><i class="bi bi-exclamation-circle"></i><span></span></div>
                            </div>

                            <!-- New Password -->
                            <div class="pform-group">
                                <label>New Password <span style="color:#E57373">*</span></label>
                                <div class="input-eye-wrap">
                                    <input type="password" class="etok-input" id="pwNew"
                                           placeholder="Min. 8 chars — upper, lower, number &amp; symbol"
                                           autocomplete="new-password" oninput="onNewPwInput(this.value)">
                                    <button type="button" class="input-eye-btn" onclick="toggleEye('pwNew','eyeNew')">
                                        <i class="bi bi-eye" id="eyeNew"></i>
                                    </button>
                                </div>
                                <div class="p-error-msg" id="err-pwNew" style="display:none;"><i class="bi bi-exclamation-circle"></i><span></span></div>

                                <!-- Strength bar -->
                                <div class="pw-strength-bar" id="pwStrengthBar" style="display:none;">
                                    <div class="pw-seg" id="seg0"></div>
                                    <div class="pw-seg" id="seg1"></div>
                                    <div class="pw-seg" id="seg2"></div>
                                    <div class="pw-seg" id="seg3"></div>
                                    <div class="pw-seg" id="seg4"></div>
                                </div>

                                <!-- Checklist -->
                                <div class="pw-checks" id="pwChecks" style="display:none;">
                                    <span class="pw-check" id="chk-len"  ><i class="bi bi-x-circle-fill"></i> 8+ characters</span>
                                    <span class="pw-check" id="chk-upper"><i class="bi bi-x-circle-fill"></i> Uppercase (A-Z)</span>
                                    <span class="pw-check" id="chk-lower"><i class="bi bi-x-circle-fill"></i> Lowercase (a-z)</span>
                                    <span class="pw-check" id="chk-num"  ><i class="bi bi-x-circle-fill"></i> Number (0-9)</span>
                                    <span class="pw-check" id="chk-sym"  ><i class="bi bi-x-circle-fill"></i> Symbol (!@#$...)</span>
                                </div>
                            </div>

                            <!-- Confirm Password -->
                            <div class="pform-group">
                                <label>Confirm New Password <span style="color:#E57373">*</span></label>
                                <div class="input-eye-wrap">
                                    <input type="password" class="etok-input" id="pwConfirm"
                                           placeholder="Re-enter new password"
                                           autocomplete="new-password" oninput="onConfirmPwInput(this.value)">
                                    <button type="button" class="input-eye-btn" onclick="toggleEye('pwConfirm','eyeConfirm')">
                                        <i class="bi bi-eye" id="eyeConfirm"></i>
                                    </button>
                                </div>
                                <div class="p-error-msg" id="err-pwConfirm" style="display:none;"><i class="bi bi-exclamation-circle"></i><span></span></div>
                            </div>

                            <div class="pform-actions">
                                <button class="btn-pcancel" onclick="cancelPwSection()"><i class="bi bi-x"></i> Cancel</button>
                                <button class="btn-psave"   onclick="savePassword()"><i class="bi bi-shield-check"></i> Update Password</button>
                            </div>

                        </div><!-- /pw-body -->
                    </div>
                </div>



            </div><!-- /profile-vertical -->
            </div><!-- /profile-wrap -->
        </div><!-- /content-area -->
    </div><!-- /main-content -->


    <!-- ═══════════════════════════════
         LOGOUT MODAL (identical to dashboard)
    ═══════════════════════════════ -->
    <div class="modal fade" id="logoutModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content etok-modal" style="border-radius:16px;overflow:hidden;">
                <div class="modal-body text-center" style="background:#2B1F14;color:#fff;padding:2.5rem 2rem 1.5rem;">
                    <i class="bi bi-box-arrow-right" style="font-size:3rem;color:#F5A623;display:block;margin-bottom:1rem;"></i>
                    <h5 class="fw-bold mb-1">Are you sure?</h5>
                    <p style="color:#B0BEC5;margin:0;">You are about to logout.</p>
                </div>
                <div class="modal-footer justify-content-center border-0" style="background:#2B1F14;padding-bottom:1.75rem;gap:.75rem;">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn px-4" style="background:#F5A623;color:#fff;font-weight:700;"
                            onclick="window.location.href='logout.php'">Logout</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>

    // ════════════════════════════════════════
    //  SIDEBAR
    // ════════════════════════════════════════
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('open');
    }

    // ════════════════════════════════════════
    //  ACCOUNT DETAILS — EDIT / SAVE
    // ════════════════════════════════════════

    function enterEditMode() {
        setVal('eFirstName', getText('vFirstName'));
        setVal('eLastName',  getText('vLastName'));
        setVal('eEmail',     getText('vEmail'));
        setVal('eContact',   getText('vContact'));
        clearFieldError('eFirstName'); clearFieldError('eLastName');
        clearFieldError('eEmail');     clearFieldError('eContact');
        document.getElementById('viewMode').classList.add('hidden');
        document.getElementById('editMode').classList.add('active');
        document.getElementById('sectionEditBtn').style.display = 'none';
        wireEditValidation();
    }

    function cancelEditMode() {
        document.getElementById('viewMode').classList.remove('hidden');
        document.getElementById('editMode').classList.remove('active');
        document.getElementById('sectionEditBtn').style.display = '';
    }

    function saveProfile() {
        var fn = getVal('eFirstName').trim();
        var ln = getVal('eLastName').trim();
        var em = getVal('eEmail').trim();
        var ct = getVal('eContact').trim();

        var e1 = validateFirstName(fn),  e2 = validateLastName(ln);
        var e3 = validateEmailField(em), e4 = validateContact(ct);

        showFieldError('eFirstName', e1); showFieldError('eLastName', e2);
        showFieldError('eEmail',     e3); showFieldError('eContact',  e4);

        if (e1||e2||e3||e4) { showToast('Please fix the errors before saving.', 'error'); return; }

        apiFetch('api_profile.php', 'POST', {
            action: 'update_details',
            first_name: fn, last_name: ln, email: em, contact_number: ct
        }, function(data) {
            if (data && data.success) {
                var full = fn + ' ' + ln;
                setText('vFirstName', fn); setText('vLastName', ln);
                setText('vEmail', em);     setText('vContact', ct);
                setText('heroName', full); setText('heroEmail', em); setText('heroPhone', ct);
                setText('heroAvatar', fn[0].toUpperCase());
                setText('topbarName', full);
                setText('topbarInitial', fn[0].toUpperCase());
                setText('sidebarInitial', fn[0].toUpperCase());
                setText('sidebarName', full);
                cancelEditMode();
                showToast('Profile updated successfully!', 'success');
            } else {
                showToast((data && data.message) || 'Update failed. Please try again.', 'error');
            }
        });
    }

    function wireEditValidation() {
        wireField('eFirstName', validateFirstName);
        wireField('eLastName',  validateLastName);
        wireField('eEmail',     validateEmailField);
        wireField('eContact',   validateContact);
    }
    function wireField(id, fn) {
        var el = document.getElementById(id);
        if (el && !el._wired) {
            el.addEventListener('input', function() { showFieldError(id, fn(this.value.trim())); });
            el._wired = true;
        }
    }

    // Edit validators
    function validateFirstName(v) {
        if (!v)           return 'First name is required.';
        if (/\d/.test(v)) return 'First name must not contain numbers.';
        if (v.length < 2) return 'Must be at least 2 characters.';
        return '';
    }
    function validateLastName(v) {
        if (!v)           return 'Last name is required.';
        if (/\d/.test(v)) return 'Last name must not contain numbers.';
        if (v.length < 2) return 'Must be at least 2 characters.';
        return '';
    }
    function validateEmailField(v) {
        if (!v)                                      return 'Email is required.';
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)) return 'Enter a valid email (e.g. name@email.com).';
        return '';
    }
    function validateContact(v) {
        if (!v)                               return 'Contact number is required.';
        if (!/^\d+$/.test(v))                 return 'Digits only — no spaces or dashes.';
        if (v.length < 10 || v.length > 13)  return 'Must be 10 to 13 digits.';
        return '';
    }

    // ════════════════════════════════════════
    //  CHANGE PASSWORD
    // ════════════════════════════════════════
    var _pwOpen = false;

    function togglePwSection() {
        _pwOpen = !_pwOpen;
        document.getElementById('pwBody').classList.toggle('open', _pwOpen);
        document.getElementById('pwChevron').className = _pwOpen ? 'bi bi-chevron-up' : 'bi bi-chevron-down';
    }

    function cancelPwSection() {
        setVal('pwCurrent', ''); setVal('pwNew', ''); setVal('pwConfirm', '');
        clearFieldError('pwCurrent'); clearFieldError('pwNew'); clearFieldError('pwConfirm');
        resetPwStrength();
        _pwOpen = false;
        document.getElementById('pwBody').classList.remove('open');
        document.getElementById('pwChevron').className = 'bi bi-chevron-down';
    }

    function savePassword() {
        var cur  = getVal('pwCurrent');
        var nw   = getVal('pwNew');
        var conf = getVal('pwConfirm');

        var e1 = cur ? '' : 'Current password is required.';
        var e2 = validateNewPassword(nw);
        var e3 = !conf ? 'Please confirm your new password.'
                       : nw !== conf ? 'Passwords do not match.' : '';

        showFieldError('pwCurrent', e1);
        showFieldError('pwNew',     e2);
        showFieldError('pwConfirm', e3);

        if (e1||e2||e3) { showToast('Please fix the errors before updating.', 'error'); return; }

        apiFetch('api_profile.php', 'POST', {
            action: 'change_password',
            current_password: cur,
            new_password:     nw
        }, function(data) {
            if (data && data.success) {
                cancelPwSection();
                showToast('Password updated successfully!', 'success');
            } else {
                showToast((data && data.message) || 'Incorrect current password. Please try again.', 'error');
            }
        });
    }

    // Password validation — 8+ chars, upper, lower, number, symbol
    function validateNewPassword(v) {
        if (!v)                      return 'New password is required.';
        if (v.length < 8)            return 'Must be at least 8 characters.';
        if (!/[A-Z]/.test(v))        return 'Must include at least one uppercase letter (A-Z).';
        if (!/[a-z]/.test(v))        return 'Must include at least one lowercase letter (a-z).';
        if (!/[0-9]/.test(v))        return 'Must include at least one number (0-9).';
        if (!/[^A-Za-z0-9]/.test(v)) return 'Must include at least one special character (!@#$%^&*...).';
        return '';
    }

    // Live password → strength bar + checklist
    function onNewPwInput(v) {
        var bar    = document.getElementById('pwStrengthBar');
        var checks = document.getElementById('pwChecks');

        if (!v) {
            bar.style.display = checks.style.display = 'none';
            resetPwStrength(); clearFieldError('pwNew'); return;
        }

        bar.style.display    = 'flex';
        checks.style.display = 'flex';

        var rules = {
            'chk-len':   v.length >= 8,
            'chk-upper': /[A-Z]/.test(v),
            'chk-lower': /[a-z]/.test(v),
            'chk-num':   /[0-9]/.test(v),
            'chk-sym':   /[^A-Za-z0-9]/.test(v)
        };
        var labels = {
            'chk-len':   '8+ characters',
            'chk-upper': 'Uppercase (A-Z)',
            'chk-lower': 'Lowercase (a-z)',
            'chk-num':   'Number (0-9)',
            'chk-sym':   'Symbol (!@#$...)'
        };

        var passed = 0;
        for (var key in rules) {
            var ok = rules[key];
            var el = document.getElementById(key);
            if (el) {
                el.className = 'pw-check' + (ok ? ' ok' : '');
                el.innerHTML = (ok
                    ? '<i class="bi bi-check-circle-fill"></i> '
                    : '<i class="bi bi-x-circle-fill"></i> ')
                    + labels[key];
            }
            if (ok) passed++;
        }

        // Strength segments
        var segColor = passed <= 2 ? '#E57373' : passed === 3 ? '#F5A623' : passed === 4 ? '#f0c040' : '#4CAF82';
        for (var i = 0; i < 5; i++) {
            var seg = document.getElementById('seg' + i);
            if (seg) seg.style.background = i < passed ? segColor : 'rgba(255,255,255,.08)';
        }

        // Inline error shown once user has typed ≥3 chars
        if (v.length >= 3) showFieldError('pwNew', validateNewPassword(v));
        else clearFieldError('pwNew');
    }

    // Live confirm match
    function onConfirmPwInput(v) {
        if (!v) { clearFieldError('pwConfirm'); return; }
        showFieldError('pwConfirm', v !== getVal('pwNew') ? 'Passwords do not match.' : '');
    }

    function resetPwStrength() {
        for (var i = 0; i < 5; i++) {
            var seg = document.getElementById('seg' + i);
            if (seg) seg.style.background = 'rgba(255,255,255,.08)';
        }
        document.getElementById('pwChecks').style.display    = 'none';
        document.getElementById('pwStrengthBar').style.display = 'none';
        var cids   = ['chk-len','chk-upper','chk-lower','chk-num','chk-sym'];
        var clabels = ['8+ characters','Uppercase (A-Z)','Lowercase (a-z)','Number (0-9)','Symbol (!@#$...)'];
        for (var j = 0; j < cids.length; j++) {
            var el = document.getElementById(cids[j]);
            if (el) { el.className = 'pw-check'; el.innerHTML = '<i class="bi bi-x-circle-fill"></i> ' + clabels[j]; }
        }
    }

    // Show/hide password eye
    function toggleEye(inputId, iconId) {
        var inp = document.getElementById(inputId);
        if (!inp) return;
        inp.type = inp.type === 'password' ? 'text' : 'password';
        var icon = document.getElementById(iconId);
        if (icon) icon.className = inp.type === 'text' ? 'bi bi-eye-slash' : 'bi bi-eye';
    }

    // ════════════════════════════════════════
    //  FIELD ERROR HELPERS
    // ════════════════════════════════════════
    function showFieldError(id, msg) {
        var inp = document.getElementById(id);
        var err = document.getElementById('err-' + id);
        if (inp) {
            inp.classList.toggle('p-invalid', !!msg);
            inp.classList.toggle('p-valid',   !msg && inp.value.trim() !== '');
        }
        if (err) {
            err.style.display = msg ? 'flex' : 'none';
            var sp = err.querySelector('span');
            if (sp) sp.textContent = msg || '';
        }
    }
    function clearFieldError(id) { showFieldError(id, ''); }

    // ════════════════════════════════════════
    //  API FETCH  (same pattern as script.js)
    // ════════════════════════════════════════
    function apiFetch(endpoint, method, body, callback) {
        var opts = { method: method || 'GET', headers: {} };
        if (body) { opts.headers['Content-Type'] = 'application/json'; opts.body = JSON.stringify(body); }
        fetch(endpoint, opts)
            .then(function(r) { return r.json(); })
            .then(function(d) { callback(d); })
            .catch(function(e) { console.error(endpoint, e); callback(null); });
    }

    // ════════════════════════════════════════
    //  TOAST  (identical to script.js)
    // ════════════════════════════════════════
    function showToast(msg, type) {
        type = type || 'success';
        var colors = { success:'#16a34a', error:'#dc2626', info:'#3b82f6' };
        var icons  = { success:'bi-check-circle-fill', error:'bi-x-circle-fill', info:'bi-info-circle-fill' };
        var c = colors[type] || colors.info, ic = icons[type] || icons.info;
        var old = document.getElementById('etokToast'); if (old) old.parentNode.removeChild(old);
        var t = document.createElement('div'); t.id = 'etokToast';
        t.setAttribute('style',
            'position:fixed;bottom:1.5rem;right:1.5rem;z-index:9999;background:#fff;' +
            'border-left:4px solid ' + c + ';border-radius:10px;padding:.75rem 1.1rem;' +
            'box-shadow:0 4px 20px rgba(0,0,0,.15);display:flex;align-items:center;gap:.6rem;' +
            'font-family:inherit;font-size:.85rem;font-weight:600;color:#2c1a00;max-width:340px;' +
            'animation:slideInRight .25s ease;');
        t.innerHTML = '<i class="bi ' + ic + '" style="color:' + c + ';font-size:1rem;flex-shrink:0"></i><span>' + esc(msg) + '</span>';
        document.body.appendChild(t);
        setTimeout(function() { if (t.parentNode) t.parentNode.removeChild(t); }, 3500);
    }
    (function() {
        if (document.getElementById('etokToastStyle')) return;
        var s = document.createElement('style'); s.id = 'etokToastStyle';
        s.textContent = '@keyframes slideInRight{from{opacity:0;transform:translateX(30px)}to{opacity:1;transform:translateX(0)}}';
        document.head.appendChild(s);
    }());

    // ── Micro utils ──
    function getVal(id)    { var el = document.getElementById(id); return el ? el.value : ''; }
    function setVal(id, v) { var el = document.getElementById(id); if (el) el.value = v; }
    function getText(id)   { var el = document.getElementById(id); return el ? el.textContent.trim() : ''; }
    function setText(id,v) { var el = document.getElementById(id); if (el) el.textContent = v; }
    function esc(s) {
        return String(s||'')
            .replace(/&/g,'&amp;').replace(/</g,'&lt;')
            .replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }

    </script>
</body>
</html>