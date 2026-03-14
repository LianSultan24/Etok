<?php
require_once 'session_check.php';
checkAdminAccess();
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
    <title>Admin Dashboard - ETOK Car AC Services</title>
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
                <span class="logo-badge">Admin Dashboard</span>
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
            <a href="#" class="menu-link" data-page="history">
                <i class="bi bi-clock-history"></i> History
            </a>
            <a href="#" class="menu-link" data-page="accounts">
                <i class="bi bi-people-fill"></i> Accounts
            </a>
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
            <!-- Right: user button (name + role + avatar) -->
            <a href="profile.php" class="topbar-user-pill" title="My Profile">
                <div class="tup-info">
                    <span class="tup-name"><?php echo htmlspecialchars(trim(($userInfo['first_name'] ?? '') . ' ' . ($userInfo['last_name'] ?? '')) ?: $userInfo['name']); ?></span>
                    <span class="tup-role"><?php echo htmlspecialchars($_SESSION['role'] ?? 'Admin'); ?></span>
                </div>
                <div class="tup-avatar"><?php echo strtoupper(substr($userInfo['first_name'] ?? $userInfo['name'], 0, 1)); ?></div>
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
                        <!-- Sulod sa #calendar div, IBABAW sa appointmentCalendar div -->
                        <div id="appointmentCalendar"></div>
                    </div>
                </div>
            </div>
            <!-- HISTORY PAGE -->
            <div id="history" class="page-content">
                <div class="page-header">
                    <div><h1 class="page-title">History</h1><p class="page-sub">Activity log and records</p></div>
                </div>
                <div class="table-card">
                    <div class="table-card-header">Activity History</div>
                    <div class="table-card-body">
                        <div class="table-responsive">
                            <table class="table custom-table">
                                <thead><tr><th>Date &amp; Time</th><th>User</th><th>Action</th><th>Details</th></tr></thead>
                                <tbody id="historyTable"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <!-- Pagination outside table-card — overflow:hidden on card was clipping it -->
                <div id="histPagination"></div>
            </div>
<!-- ───────────────────────────
                 ACCOUNTS PAGE
            ─────────────────────────── -->
            <div id="accounts" class="page-content">

                <!-- Page Header -->
                <div class="page-header">
                    <div>
                        <h1 class="page-title">Accounts</h1>
                        <p class="page-sub">Manage registered clients and staff</p>
                    </div>
                    <button class="btn-add" data-bs-toggle="modal" data-bs-target="#addAccountModal">
                        <i class="bi bi-person-plus-fill"></i> Add Account
                    </button>
                </div>

                <!-- Accounts Stat Cards -->
                <div class="row g-3 mb-4">
                    <div class="col-12 col-sm-4">
                        <div class="stat-card total">
                            <div class="stat-icon"><i class="bi bi-person-check-fill"></i></div>
                            <div class="stat-body">
                                <div class="stat-num" id="totalActiveAccounts">0</div>
                                <div class="stat-label">Total Active Accounts</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-4">
                        <div class="stat-card approved">
                            <div class="stat-icon"><i class="bi bi-person-badge-fill"></i></div>
                            <div class="stat-body">
                                <div class="stat-num" id="totalStaff">0</div>
                                <div class="stat-label">Staff</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-4">
                        <div class="stat-card completed">
                            <div class="stat-icon"><i class="bi bi-shield-fill-check"></i></div>
                            <div class="stat-body">
                                <div class="stat-num" id="totalAdmins">0</div>
                                <div class="stat-label">Admin</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Search + Filter Toolbar -->
                <div class="acct-toolbar">
                    <div class="acct-search-wrap">
                        <i class="bi bi-search"></i>
                        <input type="text" id="acctSearchInput"
                               placeholder="Search name, email, contact…"
                               oninput="onAcctSearch()">
                    </div>

                    <div class="acct-toolbar-divider"></div>

                    <!-- Role filter -->
                    <div class="acct-filter-group">
                        <span class="acct-filter-label">ROLE</span>
                        <button id="acctRole-all"   class="acct-filter-btn acct-active-all" onclick="setAcctFilter('role','all')">
                            <i class="bi bi-grid-fill"></i> All
                        </button>
                        <button id="acctRole-staff" class="acct-filter-btn"                 onclick="setAcctFilter('role','staff')">
                            <i class="bi bi-person-badge"></i> Staff
                        </button>
                        <button id="acctRole-admin" class="acct-filter-btn"                 onclick="setAcctFilter('role','admin')">
                            <i class="bi bi-shield-check"></i> Admin
                        </button>
                    </div>

                    <div class="acct-toolbar-divider"></div>

                    <!-- Status filter -->
                    <div class="acct-filter-group">
                        <span class="acct-filter-label">STATUS</span>
                        <button id="acctStatus-all"      class="acct-filter-btn acct-active-all" onclick="setAcctFilter('status','all')">
                            <i class="bi bi-circle-half"></i> All
                        </button>
                        <button id="acctStatus-active"   class="acct-filter-btn"                 onclick="setAcctFilter('status','active')">
                            <i class="bi bi-circle-fill" style="font-size:.55rem;color:#4caf82"></i> Active
                        </button>
                        <button id="acctStatus-inactive" class="acct-filter-btn" onclick="setAcctFilter('status','disabled')">
                            <i class="bi bi-circle" style="font-size:.7rem"></i> Inactive
                        </button>
                    </div>
                </div>

                <!-- Accounts Table -->
                <div class="table-card">
                    <div class="table-card-header">
                        All Accounts
                        <div class="table-header-underline"></div>
                    </div>
                    <div class="table-card-body">
                        <div id="accountsList"></div>
                    </div>
                </div>

            </div>
            <!-- END ACCOUNTS PAGE -->

            <!-- ───────────────────────────
                 ARCHIVE PAGE
            ─────────────────────────── -->
            <div id="archive" class="page-content">

                <div class="page-header">
                    <div>
                        <h1 class="page-title">Archive</h1>
                        <p class="page-sub">Archived appointments and accounts</p>
                    </div>
                </div>

                <div class="table-card mb-4">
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

                <div class="table-card">
                    <div class="table-card-header">Archived Accounts</div>
                    <div class="table-card-body">
                        <div class="table-responsive">
                            <table class="table custom-table">
                                <thead>
                                    <tr>
                                        <th>Username</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                        <th>Contact Number</th>
                                        <th>Archived Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="accountsArchiveTable"></tbody>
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
    <!-- Add Account -->
    <div class="modal fade" id="addAccountModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content etok-modal">
                <div class="modal-header etok-modal-header">
                    <h5 class="modal-title"><i class="bi bi-person-plus-fill me-2" style="color:#F5A623;"></i>Add Staff Account</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body etok-modal-body">
                    <form id="addAccountForm" novalidate autocomplete="off">

                        <div class="row g-2 mb-2">
                            <div class="col-6">
                                <label class="etok-label">First Name <span style="color:#E57373;">*</span></label>
                                <input type="text" class="etok-input" id="staffFirstName" placeholder="e.g., Juan" autocomplete="off">
                                <div class="invalid-feedback" id="fb-staffFirstName"></div>
                            </div>
                            <div class="col-6">
                                <label class="etok-label">Last Name <span style="color:#E57373;">*</span></label>
                                <input type="text" class="etok-input" id="staffLastName" placeholder="e.g., Dela Cruz" autocomplete="off">
                                <div class="invalid-feedback" id="fb-staffLastName"></div>
                            </div>
                        </div>

                        <div class="mb-2">
                            <label class="etok-label">Email <span style="color:#E57373;">*</span></label>
                            <input type="text" class="etok-input" id="staffEmail" placeholder="e.g., juan@email.com" autocomplete="off">
                            <div class="invalid-feedback" id="fb-staffEmail"></div>
                        </div>

                        <div class="mb-2">
                            <label class="etok-label">Contact Number <span style="color:#E57373;">*</span></label>
                            <input type="text" class="etok-input" id="staffContact" placeholder="e.g., 09123456789" maxlength="13" autocomplete="off">
                            <div class="invalid-feedback" id="fb-staffContact"></div>
                        </div>

                        <div class="mb-2">
                            <label class="etok-label">Role <span style="color:#E57373;">*</span></label>
                            <select class="etok-input" id="staffRole">
                                <option value="staff">Staff</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>

                        <div class="mb-1">
                            <label class="etok-label">Password <span style="color:#E57373;">*</span></label>
                            <div style="position:relative;">
                                <input type="password" class="etok-input" id="staffPassword"
                                    placeholder="Min. 8 chars with upper, lower, number &amp; symbol"
                                    autocomplete="new-password"
                                    style="padding-right:2.6rem;">
                                <button type="button" onclick="toggleStaffPassVis()" title="Show/Hide"
                                    style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--text-muted,#9a8065);cursor:pointer;padding:0;line-height:1;">
                                    <i class="bi bi-eye" id="staffPassEyeIcon" style="font-size:1rem;"></i>
                                </button>
                            </div>
                            <div class="invalid-feedback" id="fb-staffPassword"></div>

                            <!-- Password strength indicator -->
                            <div id="passStrengthWrap" style="margin-top:8px;display:none;">
                                <div style="display:flex;gap:4px;margin-bottom:5px;">
                                    <div class="pass-seg" id="pSeg0"></div>
                                    <div class="pass-seg" id="pSeg1"></div>
                                    <div class="pass-seg" id="pSeg2"></div>
                                    <div class="pass-seg" id="pSeg3"></div>
                                    <div class="pass-seg" id="pSeg4"></div>
                                </div>
                                <div style="display:flex;flex-wrap:wrap;gap:4px 8px;">
                                    <span class="pass-check" id="pc-len"><i class="bi bi-x-circle-fill"></i> 8+ chars</span>
                                    <span class="pass-check" id="pc-upper"><i class="bi bi-x-circle-fill"></i> Uppercase</span>
                                    <span class="pass-check" id="pc-lower"><i class="bi bi-x-circle-fill"></i> Lowercase</span>
                                    <span class="pass-check" id="pc-num"><i class="bi bi-x-circle-fill"></i> Number</span>
                                    <span class="pass-check" id="pc-sym"><i class="bi bi-x-circle-fill"></i> Symbol (!@#$ etc)</span>
                                </div>
                            </div>
                        </div>

                    </form>
                </div>
                <div class="modal-footer etok-modal-footer">
                    <button type="button" class="btn btn-etok-sec" data-bs-dismiss="modal" onclick="clearAccountForm()">Cancel</button>
                    <button type="button" class="btn btn-etok-primary" onclick="addAccount()">
                        <i class="bi bi-person-plus-fill me-1"></i> Add Account
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- View Account Details -->
    <div class="modal fade" id="viewAccountModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content etok-modal">
                <div class="modal-header etok-modal-header">
                    <h5 class="modal-title">Account Details</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body etok-modal-body" id="viewAccountModalBody"></div>
                <div class="modal-footer etok-modal-footer">
                    <button type="button" class="btn btn-etok-sec" data-bs-dismiss="modal">Close</button>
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
         ARCHIVE ACCOUNT MODAL
    ═══════════════════════════════ -->
    <div class="modal fade" id="archiveAcctModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content etok-modal text-center">
                <div class="modal-header etok-modal-header justify-content-center border-0 pb-0" style="background:#2B1F14;">
                    <i class="bi bi-person-dash-fill" style="font-size:2.8rem;color:#F5A623;margin-top:.5rem;"></i>
                </div>
                <div class="modal-body etok-modal-body pt-2" style="background:#2B1F14;">
                    <h5 class="fw-bold mb-1" style="color:#fff;">Archive Account?</h5>
                    <p class="mb-0" style="color:#B0BEC5;font-size:.88rem;">
                        Account: <strong id="archiveAcctModalName" style="color:#fff;"></strong>
                    </p>
                    <p class="mt-2 mb-0" style="color:#7a6540;font-size:.8rem;">This can be restored from the Archive page.</p>
                </div>
                <div class="modal-footer justify-content-center border-0 pt-0 pb-4 gap-2" style="background:#2B1F14;">
                    <button type="button" class="btn btn-etok-sec px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger px-4 fw-bold" onclick="confirmArchiveAcct()">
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
         RESTORE ACCOUNT MODAL
    ═══════════════════════════════ -->
    <div class="modal fade" id="restoreAcctModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content etok-modal text-center">
                <div class="modal-header etok-modal-header justify-content-center border-0 pb-0" style="background:#2B1F14;">
                    <i class="bi bi-person-check-fill" style="font-size:2.8rem;color:#4CAF82;margin-top:.5rem;"></i>
                </div>
                <div class="modal-body etok-modal-body pt-2" style="background:#2B1F14;">
                    <h5 class="fw-bold mb-1" style="color:#fff;">Restore Account?</h5>
                    <p class="mb-0" style="color:#B0BEC5;font-size:.88rem;">This account will be moved back to the active accounts list.</p>
                </div>
                <div class="modal-footer justify-content-center border-0 pt-0 pb-4 gap-2" style="background:#2B1F14;">
                    <button type="button" class="btn btn-etok-sec px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn px-4 fw-bold" style="background:#4CAF82;color:#fff;" onclick="confirmRestoreAcct()">
                        <i class="bi bi-person-check me-1"></i> Yes, Restore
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
        Deactivate Modal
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
    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('open');
        }
    </script>
</body>
</html>