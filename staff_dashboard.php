<?php
require_once 'session_check.php';
checkStaffAccess();
// ── Fetch fresh user data directly from DB ─────────────────
$_topConn = new mysqli('localhost', 'root', '', 'admin_system_db');
$_topFirst = ''; $_topLast = ''; $_topFullName = ''; $_topInitial = '?';
if (!$_topConn->connect_error && isset($_SESSION['user_id'])) {
    $_uid  = (int)$_SESSION['user_id'];
    $_stmt = $_topConn->prepare("SELECT First_name, Last_name FROM users WHERE User_ID = ?");
    if ($_stmt) {
        $_stmt->bind_param('i', $_uid);
        $_stmt->execute();
        $_row = $_stmt->get_result()->fetch_assoc();
        $_stmt->close();
        if ($_row) {
            $_topFirst    = trim($_row['First_name'] ?? '');
            $_topLast     = trim($_row['Last_name']  ?? '');
            $_topFullName = trim($_topFirst . ' ' . $_topLast);
            $_topInitial  = $_topFirst ? strtoupper($_topFirst[0]) : '?';
            // Sync into session so getUserInfo() also sees it
            $_SESSION['first_name'] = $_topFirst;
            $_SESSION['last_name']  = $_topLast;
        }
    }
    $_topConn->close();
}
$userInfo = getUserInfo();
// Fallback: if DB fetch failed, derive from session/userInfo
if (!$_topFullName) {
    $_topFullName = $userInfo['name'] ?? '';
    $_topInitial  = $_topFullName ? strtoupper($_topFullName[0]) : '?';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Dashboard - ETOK Car AC Services</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/main.min.css' rel='stylesheet' />
    <link rel="stylesheet" href="style.css">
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
                <span class="logo-badge">Staff Dashboard</span>
            </div>
        </div>

        <div class="sidebar-section">
            <div class="sidebar-section-label">Overview</div>
            <a href="#" class="menu-link active" data-page="dashboard">
                <i class="bi bi-grid-1x2"></i> Dashboard
            </a>
            <a href="#" class="menu-link" data-page="appointments">
                <i class="bi bi-calendar-check"></i> Appointments
                <span class="nav-badge" id="pendingBadge">0</span>
            </a>
            <a href="#" class="menu-link" data-page="calendar">
                <i class="bi bi-calendar3"></i> Calendar
            </a>
        </div>

        <div class="sidebar-section">
            <div class="sidebar-section-label">Management</div>
            <a href="#" class="menu-link" data-page="archive">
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
                <img src="assets/logo.png" alt="ETOK Logo" class="top-logo"
                     onerror="this.style.display='none'">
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

            <!-- ───────────────────────────
                 DASHBOARD PAGE
            ─────────────────────────── -->
            <div id="dashboard" class="page-content active">

                <div class="page-header">
                    <div>
                        <h1 class="page-title">Dashboard</h1>
                        <p class="page-sub">Welcome back, <?php echo htmlspecialchars($userInfo['name']); ?>!</p>
                    </div>
                </div>

                <!-- Stat Cards -->
                <div class="row g-3 mb-4">
                    <div class="col-6 col-xl">
                    <div class="stat-card total" onclick="goToAppointmentsWithFilter('')" style="cursor:pointer;">
                            <div class="stat-icon"><i class="bi bi-calendar-check"></i></div>
                            <div class="stat-body">
                                <div class="stat-num" id="totalAppointments">0</div>
                                <div class="stat-label">Total</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-xl">
                    <div class="stat-card pending" onclick="goToAppointmentsWithFilter('pending')" style="cursor:pointer;">
                            <div class="stat-icon"><i class="bi bi-clock-history"></i></div>
                            <div class="stat-body">
                                <div class="stat-num" id="pendingCount">0</div>
                                <div class="stat-label">Pending</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-xl">
                    <div class="stat-card approved" onclick="goToAppointmentsWithFilter('approved')" style="cursor:pointer;">
                            <div class="stat-icon"><i class="bi bi-check-circle"></i></div>
                            <div class="stat-body">
                                <div class="stat-num" id="approvedCount">0</div>
                                <div class="stat-label">Approved</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-xl">
                    <div class="stat-card completed" onclick="goToAppointmentsWithFilter('completed')" style="cursor:pointer;">
                            <div class="stat-icon"><i class="bi bi-check-all"></i></div>
                            <div class="stat-body">
                                <div class="stat-num" id="completedCount">0</div>
                                <div class="stat-label">Completed</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-xl">
                    <div class="stat-card cancelled" onclick="goToAppointmentsWithFilter('cancelled')" style="cursor:pointer;">
                            <div class="stat-icon"><i class="bi bi-x-circle"></i></div>
                            <div class="stat-body">
                                <div class="stat-num" id="cancelledCount">0</div>
                                <div class="stat-label">Cancelled</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-xl">
                    <div class="stat-card declined" onclick="goToAppointmentsWithFilter('declined')" style="cursor:pointer;">
                            <div class="stat-icon"><i class="bi bi-slash-circle"></i></div>
                            <div class="stat-body">
                                <div class="stat-num" id="declinedCount">0</div>
                                <div class="stat-label">Declined</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Appointments Table — with search + sortable columns -->
               <div class="row g-2 mb-3">
                    <div class="col-md-5">
                        <input type="text" class="form-control dash-input" id="dashSearchInput"
                               placeholder="🔍 Search appointments..."
                               oninput="dashSearch()">
                    </div>
                    <div class="col-md-3">
                        <select class="form-select dash-input" id="dashStatusFilter" onchange="dashFilterByStatus()">
                            <option value="">All Status</option>
                            <option value="pending">Pending</option>
                            <option value="approved">Approved</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                            <option value="declined">Declined</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <select class="form-select dash-input" id="dashServiceFilter" onchange="dashFilterByService()">
                            <option value="">All Services</option>
                            <option value="Consultation & Repair">Consultation &amp; Repair</option>
                            <option value="AC Cleaning">AC Cleaning</option>
                            <option value="Freon Recharge">Freon Recharge</option>
                            <option value="AC Installation">AC Installation</option>
                        </select>
                    </div>
                </div>
                <div class="table-card">
                    <div class="table-card-header">Recent Appointments</div>
                    <div class="table-card-body">
                        <div class="table-responsive">
                            <table class="table custom-table">
                                <thead>
                                    <tr>
                                        <th class="dash-sort-th" onclick="dashSort('id')">
                                            ID <span id="dashSort-id" class="dash-sort-icon"><i class="bi bi-arrow-down-up"></i></span>
                                        </th>
                                        <th class="dash-sort-th" onclick="dashSort('customer')">
                                            Customer <span id="dashSort-customer" class="dash-sort-icon"><i class="bi bi-arrow-down-up"></i></span>
                                        </th>
                                        <th class="dash-sort-th" onclick="dashSort('service')">
                                            Service <span id="dashSort-service" class="dash-sort-icon"><i class="bi bi-arrow-down-up"></i></span>
                                        </th>
                                        <th class="dash-sort-th" onclick="dashSort('date')">
                                            Date <span id="dashSort-date" class="dash-sort-icon"><i class="bi bi-arrow-down-up"></i></span>
                                        </th>
                                        <th class="dash-sort-th" onclick="dashSort('status')">
                                            Status <span id="dashSort-status" class="dash-sort-icon"><i class="bi bi-arrow-down-up"></i></span>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody id="dashboardTable"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

     <!-- APPOINTMENTS PAGE — NO REFRESH BUTTON -->
     <div id="appointments" class="page-content">
                <div class="page-header">
                    <div><h1 class="page-title">Appointments</h1><p class="page-sub">Manage all service bookings</p></div>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-md-5">
                        <input type="text" class="form-control dash-input" id="searchInput" placeholder="🔍 Search appointments...">
                    </div>
                    <div class="col-md-3">
                        <select class="form-select dash-input" id="statusFilter">
                            <option value="">All Status</option>
                            <option value="pending">Pending</option>
                            <option value="approved">Approved</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                            <option value="declined">Declined</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <select class="form-select dash-input" id="serviceFilter">
                            <option value="">All Services</option>
                            <option value="1">Consultation &amp; Repair</option>
                            <option value="2">AC Cleaning</option>
                            <option value="3">Freon Recharge</option>
                            <option value="4">AC Installation</option>
                        </select>
                    </div>
                </div>
                <div class="table-card">
                    <div class="table-card-header">Appointments</div>
                    <div class="table-card-body">
                        <div class="table-responsive">
                            <table class="table custom-table">
                                <thead>
                                    <tr>
                                        <th>ID</th><th>Customer Name</th><th>Service</th><th>Service Mode</th>
                                        <th>Car Type</th><th>Car Model</th><th>Date</th><th>Time</th><th>Status</th><th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="appointmentsTable"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div id="apptPagination"></div>
            </div>
            <!-- ───────────────────────────
                 CALENDAR PAGE
            ─────────────────────────── -->
            <div id="calendar" class="page-content">

                <div class="page-header">
                    <div>
                        <h1 class="page-title">Calendar</h1>
                        <p class="page-sub">View appointments by date</p>
                    </div>
                </div>

                <div class="cal-legend">
                <span class="leg-label">Status:</span>
                <div class="cal-legend-item"><div class="cal-legend-dot" style="background:var(--c-pending)"></div> Pending</div>
                <div class="cal-legend-item"><div class="cal-legend-dot" style="background:var(--c-approved)"></div> Approved</div>
                <div class="cal-legend-item"><div class="cal-legend-dot" style="background:var(--c-completed)"></div> Completed</div>
                <div class="cal-legend-item"><div class="cal-legend-dot" style="background:var(--c-cancelled)"></div> Cancelled</div>
                <div class="cal-legend-item"><div class="cal-legend-dot" style="background:var(--c-declined)"></div> Declined</div>
                </div>


                <div class="table-card">
                    <div class="table-card-header">Appointment Calendar</div>
                    <div class="table-card-body-appointment">
                        <div id="appointmentCalendar"></div>
                    </div>
                </div>
            </div>

            <!-- ───────────────────────────
                 ARCHIVE PAGE
            ─────────────────────────── -->
            <div id="archive" class="page-content">

                <div class="page-header">
                    <div>
                        <h1 class="page-title">Archive</h1>
                        <p class="page-sub">Archived appointments</p>
                    </div>
                </div>

                <div class="table-card">
                    <div class="table-card-header">Archived Appointments</div>
                    <div class="table-card-body">
                        <div class="table-responsive">
                            <table class="table custom-table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Customer Name</th>
                                        <th>Service</th>
                                        <th>Car Type</th>
                                        <th>Car Model</th>
                                        <th>Date</th>
                                        <th>Time</th>
                                        <th>Status</th>
                                        <th>Archived Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="archiveTable"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div><!-- /content-area -->
    </div><!-- /main-content -->


    <!-- ═══════════════════════════════
         MODALS
    ═══════════════════════════════ -->

    <!-- View Appointment -->
    <div class="modal fade" id="viewModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content etok-modal">
                <div class="modal-header etok-modal-header">
                    <h5 class="modal-title">Appointment Details</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body etok-modal-body" id="viewModalBody"></div>
                <div class="modal-footer etok-modal-footer">
                    <button type="button" class="btn btn-etok-sec" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

      <!-- Edit Status Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content etok-modal">
            <div class="modal-header etok-modal-header">
                <h5 class="modal-title">Appointment Action</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body etok-modal-body">
                <input type="hidden" id="editAppointmentId">

                <div class="mb-3">
                    <label class="etok-label">Appointment ID</label>
                    <input type="text" class="etok-input" id="editDisplayId" readonly>
                </div>
                <div class="mb-3">
                    <label class="etok-label">Customer Name</label>
                    <input type="text" class="etok-input" id="editCustomerName" readonly>
                </div>
                <div class="mb-3">
                    <label class="etok-label">Current Status</label>
                    <input type="text" class="etok-input" id="editCurrentStatus" readonly>
                </div>

                <!-- Approve/Decline buttons — shown when status is pending -->
                <div id="actionButtons" class="d-flex gap-2 mt-3">
                    <button type="button" class="btn btn-success flex-fill"
                        onclick="handleApprove()">
                        <i class="bi bi-check-circle me-1"></i> Approve
                    </button>
                    <button type="button" class="btn btn-danger flex-fill"
                        onclick="showDeclineConfirm()">
                        <i class="bi bi-x-circle me-1"></i> Decline
                    </button>
                </div>

                <!-- Mark as Completed button — shown when status is approved -->
                <div id="completeButton" class="mt-3 d-none">
                    <button type="button" class="btn btn-primary w-100 fw-bold"
                        onclick="handleComplete()">
                        <i class="bi bi-check2-all me-1"></i> MARK AS COMPLETED
                    </button>
                </div>

                <!-- No action message — shown when declined/completed/cancelled -->
                <div id="noActionMsg" class="mt-3 d-none text-center">
                    <span class="badge bg-secondary px-3 py-2" style="font-size:13px;">
                        <i class="bi bi-slash-circle me-1"></i> No action available
                    </span>
                </div>
            </div>
            <div class="modal-footer etok-modal-footer">
                <button type="button" class="btn btn-etok-sec" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

    <!-- MODALS -->
    <div class="modal fade" id="viewModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content etok-modal">
                <div class="modal-header etok-modal-header">
                    <h5 class="modal-title">Appointment Details</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body etok-modal-body" id="viewModalBody"></div>
                <div class="modal-footer etok-modal-footer">
                    <button type="button" class="btn btn-etok-sec" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content etok-modal">
                <div class="modal-header etok-modal-header">
                    <h5 class="modal-title">Appointment Action</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body etok-modal-body">
                    <input type="hidden" id="editAppointmentId">
                    <div class="mb-3"><label class="etok-label">Appointment ID</label><input type="text" class="etok-input" id="editDisplayId" readonly></div>
                    <div class="mb-3"><label class="etok-label">Customer Name</label><input type="text" class="etok-input" id="editCustomerName" readonly></div>
                    <div class="mb-3"><label class="etok-label">Current Status</label><input type="text" class="etok-input" id="editCurrentStatus" readonly></div>
                    <div id="actionButtons" class="d-flex gap-2 mt-3">
                        <button type="button" class="btn btn-success flex-fill" onclick="handleApprove()"><i class="bi bi-check-circle me-1"></i> Approve</button>
                        <button type="button" class="btn btn-danger flex-fill" onclick="showDeclineConfirm()"><i class="bi bi-x-circle me-1"></i> Decline</button>
                    </div>
                    <div id="completeButton" class="mt-3 d-none">
                        <button type="button" class="btn btn-primary w-100 fw-bold" onclick="handleComplete()"><i class="bi bi-check2-all me-1"></i> MARK AS COMPLETED</button>
                    </div>
                    <div id="noActionMsg" class="mt-3 d-none text-center">
                        <span class="badge bg-secondary px-3 py-2" style="font-size:13px;"><i class="bi bi-slash-circle me-1"></i> No action available</span>
                    </div>
                </div>
                <div class="modal-footer etok-modal-footer">
                    <button type="button" class="btn btn-etok-sec" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Decline Appointment Modal — with reason selection -->
    <div class="modal fade" id="declineConfirmModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content etok-modal">
                <div class="modal-header etok-modal-header">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-x-circle-fill" style="color:#E57373;font-size:1.3rem;"></i>
                        <h5 class="modal-title mb-0">Decline Appointment</h5>
                    </div>
                    <button type="button" class="btn-close btn-close-white" onclick="cancelDecline()"></button>
                </div>
                <div class="modal-body etok-modal-body">
                    <p style="color: #000000;font-size:.88rem;margin-bottom:1rem;">
                        Please select a reason for declining this appointment. The customer will be notified via email.
                    </p>

                    <div class="etok-label mb-2">Select Reason <span style="color:#E57373;">*</span></div>

                    <div class="decline-reasons">
                        <label class="decline-radio-item">
                            <input type="radio" name="declineReason" value="Incomplete requirements">
                            <span class="decline-radio-box">
                                <i class="bi bi-file-earmark-x"></i>
                                Incomplete requirements
                            </span>
                        </label>
                        <label class="decline-radio-item">
                            <input type="radio" name="declineReason" value="Wrong schedule">
                            <span class="decline-radio-box">
                                <i class="bi bi-calendar-x"></i>
                                Wrong schedule
                            </span>
                        </label>
                        <label class="decline-radio-item">
                            <input type="radio" name="declineReason" value="Duplicate booking">
                            <span class="decline-radio-box">
                                <i class="bi bi-files"></i>
                                Duplicate booking
                            </span>
                        </label>
                        <label class="decline-radio-item">
                            <input type="radio" name="declineReason" value="No available slot on selected date">
                            <span class="decline-radio-box">
                                <i class="bi bi-calendar-minus"></i>
                                No available slot on selected date
                            </span>
                        </label>
                        <label class="decline-radio-item" id="otherRadioWrap">
                            <input type="radio" name="declineReason" value="__other__">
                            <span class="decline-radio-box">
                                <i class="bi bi-pencil-square"></i>
                                Other
                            </span>
                        </label>
                    </div>

                    <!-- Other text input — hidden unless "Other" selected -->
                    <div id="declineOtherWrap" style="display:none;margin-top:.75rem;">
                        <input type="text" class="etok-input" id="declineOtherText"
                               placeholder="Please specify the reason..."
                               maxlength="200">
                        <div style="font-size:.75rem;color:#7a6540;margin-top:4px;">Max 200 characters</div>
                    </div>

                    <!-- Validation message -->
                    <div id="declineReasonError" style="display:none;color:#E57373;font-size:.82rem;margin-top:.6rem;">
                        <i class="bi bi-exclamation-circle me-1"></i>Please select a reason before declining.
                    </div>
                </div>
                <div class="modal-footer etok-modal-footer justify-content-end gap-2">
                    <button type="button" class="btn btn-etok-sec px-4" onclick="cancelDecline()">Cancel</button>
                    <button type="button" class="btn btn-danger px-4 fw-bold" onclick="confirmDecline()">
                        <i class="bi bi-x-circle me-1"></i> Confirm Decline
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Logout Confirmation -->
    <div class="modal fade" id="logoutModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content etok-modal" style="border-radius:16px; overflow:hidden;">
                <div class="modal-body text-center" style="background:#2B1F14; color:#fff; padding:2.5rem 2rem 1.5rem;">
                    <i class="bi bi-box-arrow-right"
                       style="font-size:3rem; color:#F5A623; display:block; margin-bottom:1rem;"></i>
                    <h5 class="fw-bold mb-1">Are you sure?</h5>
                    <p style="color:#B0BEC5; margin:0;">You are about to logout.</p>
                </div>
                <div class="modal-footer justify-content-center border-0"
                     style="background:#2B1F14; padding-bottom:1.75rem; gap:.75rem;">
                    <button type="button" class="btn btn-secondary px-4"
                            data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn px-4"
                            style="background:#F5A623; color:#fff; font-weight:700;"
                            onclick="window.location.href='logout.php'">Logout</button>
                </div>
            </div>
        </div>
    </div>

        <!-- Basta antes sa </body> — bisan asa -->
    <div class="etok-cal-popup" id="calPopup">
            <button class="pop-close" onclick="closeCalPopup()"><i class="bi bi-x"></i></button>
        <div class="pop-badge" id="calPopupBadge"></div>
        <div class="pop-name" id="calPopupName"></div>
        <div class="pop-row"><i class="bi bi-wrench-adjustable-circle"></i><span id="calPopupService"></span></div>
        <div class="pop-row"><i class="bi bi-calendar3"></i><span id="calPopupDate"></span></div>
        <div class="pop-row"><i class="bi bi-clock"></i><span id="calPopupTime"></span></div>
        <div class="pop-row"><i class="bi bi-car-front"></i><span id="calPopupCar"></span></div>
        <div class="pop-row"><i class="bi bi-geo-alt"></i><span id="calPopupLocation"></span></div>
    </div>

    <!-- ═══════════════════════════════
         ARCHIVE APPOINTMENT MODAL
    ═══════════════════════════════ -->
    <div class="modal fade" id="archiveApptModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content etok-modal text-center">
                <div class="modal-header etok-modal-header justify-content-center border-0 pb-0" style="background:#2B1F14;">
                    <i class="bi bi-archive-fill" style="font-size:2.8rem;color:#F5A623;margin-top:.5rem;"></i>
                </div>
                <div class="modal-body etok-modal-body pt-2" style="background:#2B1F14;">
                    <h5 class="fw-bold mb-1" style="color:#fff;">Archive Appointment?</h5>
                    <p class="mb-1" style="color:#B0BEC5;font-size:.88rem;">
                        Appointment <strong id="archiveApptModalId" style="color:#F5A623;"></strong>
                    </p>
                    <p class="mb-0" style="color:#B0BEC5;font-size:.88rem;">
                        Customer: <strong id="archiveApptModalName" style="color:#fff;"></strong>
                    </p>
                    <p class="mt-2 mb-0" style="color:#7a6540;font-size:.8rem;">This can be restored from the Archive page.</p>
                </div>
                <div class="modal-footer justify-content-center border-0 pt-0 pb-4 gap-2" style="background:#2B1F14;">
                    <button type="button" class="btn btn-etok-sec px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn px-4 fw-bold" style="background:#F5A623;color:#fff;" onclick="confirmArchiveAppt()">
                        <i class="bi bi-archive me-1"></i> Yes, Archive
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- ═══════════════════════════════
         RESTORE APPOINTMENT MODAL
    ═══════════════════════════════ -->
    <div class="modal fade" id="restoreApptModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content etok-modal text-center">
                <div class="modal-header etok-modal-header justify-content-center border-0 pb-0" style="background:#2B1F14;">
                    <i class="bi bi-arrow-counterclockwise" style="font-size:2.8rem;color:#4CAF82;margin-top:.5rem;"></i>
                </div>
                <div class="modal-body etok-modal-body pt-2" style="background:#2B1F14;">
                    <h5 class="fw-bold mb-1" style="color:#fff;">Restore Appointment?</h5>
                    <p class="mb-0" style="color:#B0BEC5;font-size:.88rem;">This appointment will be moved back to the active appointments list.</p>
                </div>
                <div class="modal-footer justify-content-center border-0 pt-0 pb-4 gap-2" style="background:#2B1F14;">
                    <button type="button" class="btn btn-etok-sec px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn px-4 fw-bold" style="background:#4CAF82;color:#fff;" onclick="confirmRestoreAppt()">
                        <i class="bi bi-arrow-counterclockwise me-1"></i> Yes, Restore
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- ═══════════════════════════════
         SEND EMAIL MODAL
    ═══════════════════════════════ -->
    <div class="modal fade" id="emailModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content etok-modal">
                <div class="modal-header etok-modal-header">
                    <h5 class="modal-title"><i class="bi bi-envelope-fill me-2" style="color:#F5A623;"></i>Send Email</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body etok-modal-body">
                    <div class="detail-box mb-3">
                        <div class="etok-label mb-1">Customer</div>
                        <p class="mb-0 fw-bold" id="emailModalCustomer"></p>
                        <p class="mb-0 small text-muted"><i class="bi bi-envelope me-1"></i><span id="emailModalEmail"></span></p>
                    </div>
                    <p class="mb-3" style="color:var(--text-muted);font-size:.85rem;">Choose the type of email to send:</p>
                    <div class="d-flex gap-3">
                        <button type="button" class="btn flex-fill py-3 fw-bold" style="background:rgba(76,175,130,0.12);border:1.5px solid #4CAF82;color:#4CAF82;border-radius:10px;" onclick="sendEmailType('confirmation')">
                            <i class="bi bi-check-circle-fill d-block mb-1" style="font-size:1.4rem;"></i>
                            Appointment<br>Confirmation
                        </button>
                        <button type="button" class="btn flex-fill py-3 fw-bold" style="background:rgba(245,166,35,0.12);border:1.5px solid #F5A623;color:#d4890a;border-radius:10px;" onclick="sendEmailType('reminder')">
                            <i class="bi bi-bell-fill d-block mb-1" style="font-size:1.4rem;"></i>
                            Appointment<br>Reminder
                        </button>
                    </div>
                </div>
                <div class="modal-footer etok-modal-footer">
                    <button type="button" class="btn btn-etok-sec" data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>
    <!-- ═══════════════════════════════════════════
       Deactivate modal
    ═══════════════════════════════════════════ -->

    <div class="modal fade" id="toggleStatusModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content etok-modal text-center">

                <!-- Icon header — changes based on action -->
                <div class="modal-header etok-modal-header justify-content-center border-0 pb-0"
                     style="background:#2B1F14;">
                    <div id="toggleStatusIcon" style="margin-top:.5rem;font-size:2.8rem;"></div>
                </div>

                <!-- Body -->
                <div class="modal-body etok-modal-body pt-2" style="background:#2B1F14;">
                    <h5 class="fw-bold mb-1" style="color:#fff;" id="toggleStatusTitle">
                        Deactivate Account?
                    </h5>
                    <p class="mb-0" style="color:#B0BEC5;font-size:.88rem;">
                        Account: <strong id="toggleStatusName" style="color:#fff;"></strong>
                    </p>
                    <p class="mt-2 mb-0" style="color:#7a6540;font-size:.8rem;" id="toggleStatusHint">
                        This account will no longer be able to log in.
                    </p>
                </div>

                <!-- Footer -->
                <div class="modal-footer justify-content-center border-0 pt-0 pb-4 gap-2"
                     style="background:#2B1F14;">
                    <button type="button" class="btn btn-etok-sec px-4"
                            data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn px-4 fw-bold"
                            id="toggleStatusConfirmBtn"
                            onclick="confirmToggleStatus()">
                        Confirm
                    </button>
                </div>

            </div>
        </div>
    </div>



    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js'></script>
    <script src="script.js"></script>
</body>
</html>