/**
 * ETOK Car AC Services — Unified Dashboard Script
 */

var IS_ADMIN         = false;
var allAppointments  = [];
var allUsers         = [];
var calendarInstance = null;
var refreshTimer     = null;
var REFRESH_MS       = 30000;
var apptList    = [];
var apptPage    = 1;
var apptPerPage = 10;
var histList    = [];
var histPage    = 1;
var histPerPage = 10;

// Pending action state
var _pendingArchiveApptId = null;
var _pendingArchiveAcctId = null;
var _pendingRestoreApptId = null;
var _pendingRestoreAcctId = null;
var _pendingEmailApptId   = null;

document.addEventListener('DOMContentLoaded', function () {
    IS_ADMIN = !!document.getElementById('accounts');
    initNavigation();
    initFilters();
    initGlobalSearch();
    initDeclineModal();
    initAccountFormValidation();
    loadStats();
    loadDashboardTable();
    loadAppointmentsTable();
    initCalendar();
    loadArchiveTable();
    if (IS_ADMIN) { loadHistory(); loadAccounts(); loadAccountsArchiveTable(); }
    startAutoRefresh();
});

// ═══════════════════════════════════════ AUTO REFRESH
function startAutoRefresh() {
    stopAutoRefresh();
    refreshTimer = setInterval(function () {
        loadStats();
        var active = document.querySelector('.page-content.active');
        if (!active) return;
        if (active.id === 'dashboard')    loadDashboardTable();
        if (active.id === 'appointments') loadAppointmentsTable();
        if (active.id === 'calendar' && calendarInstance) calendarInstance.refetchEvents();
        if (active.id === 'history'  && IS_ADMIN) loadHistory();
        if (active.id === 'archive') { loadArchiveTable(); if (IS_ADMIN) loadAccountsArchiveTable(); }
    }, REFRESH_MS);
}
function stopAutoRefresh() { if (refreshTimer) { clearInterval(refreshTimer); refreshTimer = null; } }
document.addEventListener('visibilitychange', function () { if (document.hidden) stopAutoRefresh(); else startAutoRefresh(); });

// ═══════════════════════════════════════ NAVIGATION
function initNavigation() {
    var links = document.querySelectorAll('.menu-link[data-page]');
    for (var i = 0; i < links.length; i++) {
        links[i].addEventListener('click', function (e) {
            e.preventDefault();
            navigateTo(this.getAttribute('data-page'));
            if (window.innerWidth < 768) { var sb = document.getElementById('sidebar'); if (sb) sb.classList.remove('open'); }
        });
    }
}
function navigateTo(page) {
    var pages = document.querySelectorAll('.page-content');
    var links = document.querySelectorAll('.menu-link');
    for (var i = 0; i < pages.length; i++) pages[i].classList.remove('active');
    for (var j = 0; j < links.length; j++) links[j].classList.remove('active');
    var target = document.getElementById(page); if (target) target.classList.add('active');
    var activeLink = document.querySelector('.menu-link[data-page="' + page + '"]'); if (activeLink) activeLink.classList.add('active');
    if (page === 'calendar') { setTimeout(function () { if (calendarInstance) calendarInstance.render(); }, 100); }
    else if (page === 'appointments') { loadAppointmentsTable(); }
    else if (page === 'archive') { loadArchiveTable(); if (IS_ADMIN) loadAccountsArchiveTable(); }
    else if (page === 'history' && IS_ADMIN) { loadHistory(); }
    else if (page === 'accounts' && IS_ADMIN) { loadAccounts(); }
}

// ── Navigate to Appointments page filtered by a status ──────────────
function goToAppointmentsWithFilter(status) {
    // 1. Switch to appointments page (activates nav + page)
    var pages = document.querySelectorAll('.page-content');
    var links = document.querySelectorAll('.menu-link');
    for (var i = 0; i < pages.length; i++) pages[i].classList.remove('active');
    for (var j = 0; j < links.length; j++) links[j].classList.remove('active');
    var target = document.getElementById('appointments');
    if (target) target.classList.add('active');
    var activeLink = document.querySelector('.menu-link[data-page="appointments"]');
    if (activeLink) activeLink.classList.add('active');

    // 2. Set the status filter dropdown value
    var sf = document.getElementById('statusFilter');
    if (sf) sf.value = status || '';

    // 3. Clear other filters
    var si = document.getElementById('searchInput'), sv = document.getElementById('serviceFilter');
    if (si) si.value = '';
    if (sv) sv.value = '';

    // 4. Load with the selected filter
    loadAppointmentsTable({ status: status || '' });

    // 5. Scroll to top of page
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// ═══════════════════════════════════════ STATS
function loadStats() {
    apiFetch('api_stats.php', 'GET', null, function (data) {
        if (!data || !data.success) return;
        var s = data.data;
        setEl('totalAppointments', s.total || 0); setEl('pendingCount', s.pending || 0);
        setEl('approvedCount', s.approved || 0);  setEl('completedCount', s.completed || 0);
        setEl('cancelledCount', s.cancelled || 0);
        setEl('declinedCount', s.declined || 0);
        var badge = document.getElementById('pendingBadge'); if (badge) badge.textContent = s.pending || 0;
        if (IS_ADMIN) { setEl('totalClients', s.customers || 0); setEl('totalTechnicians', s.technicians || 0); setEl('activeClients', s.active_clients || 0); }
    });
}

// ═══════════════════════════════════════ DASHBOARD TABLE (with search + sort)
function loadDashboardTable() {
    apiFetch('api_appointments.php', 'GET', null, function (data) {
        if (!data || !data.success) return;
        // Keep only the latest 8 for the dashboard
        _dashList     = data.data.slice(0, 8);
        _dashFiltered = _dashList.slice();
        _dashSortCol  = '';
        _dashSortDir  = 'asc';
        renderDashboardTable();
    });
}
 
// Apply all dashboard filters — search + status + service
function _applyDashFilters() {
    var searchEl  = document.getElementById('dashSearchInput');
    var statusEl  = document.getElementById('dashStatusFilter');
    var serviceEl = document.getElementById('dashServiceFilter');
    var search  = searchEl  ? searchEl.value.toLowerCase().trim()  : '';
    var status  = statusEl  ? statusEl.value.toLowerCase().trim()  : '';
    var service = serviceEl ? serviceEl.value.toLowerCase().trim() : '';
 
    _dashFiltered = [];
    for (var i = 0; i < _dashList.length; i++) {
        var a = _dashList[i];
        var aStatus  = (a.Status || '').toLowerCase();
        var aService = (a.Service_Name || a.Service_type || '').toLowerCase();
 
        if (status  && aStatus.indexOf(status)   === -1) continue;
        if (service && aService.indexOf(service)  === -1) continue;
        if (search) {
            var haystack = (
                String(a.Appointment_ID || '') + ' ' +
                (a.Customer_Name  || '') + ' ' +
                aService + ' ' +
                (a.Appointment_date || '') + ' ' +
                aStatus
            ).toLowerCase();
            if (haystack.indexOf(search) === -1) continue;
        }
        _dashFiltered.push(a);
    }
    if (_dashSortCol) _applySortToFiltered();
    renderDashboardTable();
}
 
function dashSearch()          { _applyDashFilters(); }
function dashFilterByStatus()  { _applyDashFilters(); }
function dashFilterByService() { _applyDashFilters(); }
 
// Sort by column key
function dashSort(col) {
    if (_dashSortCol === col) {
        _dashSortDir = _dashSortDir === 'asc' ? 'desc' : 'asc';
    } else {
        _dashSortCol = col;
        _dashSortDir = 'asc';
    }
    _applySortToFiltered();
    renderDashboardTable();
}
 
function _applySortToFiltered() {
    var col = _dashSortCol, dir = _dashSortDir;
    _dashFiltered.sort(function (a, b) {
        var av, bv;
        if (col === 'id') {
            av = parseInt(a.Appointment_ID) || 0;
            bv = parseInt(b.Appointment_ID) || 0;
        } else if (col === 'customer') {
            av = (a.Customer_Name || '').toLowerCase();
            bv = (b.Customer_Name || '').toLowerCase();
        } else if (col === 'service') {
            av = (a.Service_Name || a.Service_type || '').toLowerCase();
            bv = (b.Service_Name || b.Service_type || '').toLowerCase();
        } else if (col === 'date') {
            av = new Date(a.Appointment_date || 0).getTime();
            bv = new Date(b.Appointment_date || 0).getTime();
        } else if (col === 'status') {
            av = (a.Status || '').toLowerCase();
            bv = (b.Status || '').toLowerCase();
        } else {
            return 0;
        }
        if (av < bv) return dir === 'asc' ? -1 : 1;
        if (av > bv) return dir === 'asc' ? 1 : -1;
        return 0;
    });
}
 
// Render the dashboard table with current _dashFiltered data
function renderDashboardTable() {
    var tbody = document.getElementById('dashboardTable');
    if (!tbody) return;
 
    if (!_dashFiltered.length) {
        tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-4">No appointments found</td></tr>';
        _updateDashSortIcons();
        return;
    }
    var html = '';
    for (var i = 0; i < _dashFiltered.length; i++) {
        var a = _dashFiltered[i];
        html += '<tr><td><strong>' + a.Appointment_ID + '</strong></td>';
        html += '<td>' + esc(a.Customer_Name || '—') + '</td>';
        html += '<td>' + esc(a.Service_Name || a.Service_type || '—') + '</td>';
        html += '<td>' + fmtDate(a.Appointment_date) + '</td>';
        html += '<td>' + statusBadge(a.Status) + '</td></tr>';
    }
    tbody.innerHTML = html;
    _updateDashSortIcons();
}
 
// Update sort icon indicators in the dashboard thead
function _updateDashSortIcons() {
    var colMap = { id: 'dashSort-id', customer: 'dashSort-customer', service: 'dashSort-service', date: 'dashSort-date', status: 'dashSort-status' };
    for (var key in colMap) {
        var el = document.getElementById(colMap[key]);
        if (!el) continue;
        if (key === _dashSortCol) {
            el.innerHTML = _dashSortDir === 'asc' ? '<i class="bi bi-caret-up-fill"></i>' : '<i class="bi bi-caret-down-fill"></i>';
            el.style.color = '#F5A623';
        } else {
            el.innerHTML = '<i class="bi bi-arrow-down-up"></i>';
            el.style.color = 'rgba(255,255,255,0.35)';
        }
    }
}

// ═══════════════════════════════════════ APPOINTMENTS TABLE + PAGINATION
function loadAppointmentsTable(filters) {
    filters = filters || {};
    var qs = '';
    if (filters.status)  qs += 'status='     + encodeURIComponent(filters.status)  + '&';
    if (filters.service) qs += 'service_id=' + encodeURIComponent(filters.service) + '&';
    if (filters.search)  qs += 'search='     + encodeURIComponent(filters.search)  + '&';
    apiFetch('api_appointments.php?' + qs, 'GET', null, function (data) {
        if (!data || !data.success) {
            var tbody = document.getElementById('appointmentsTable');
            if (tbody) tbody.innerHTML = '<tr><td colspan="10" class="text-center text-muted py-4">Failed to load.</td></tr>';
            return;
        }
        allAppointments = data.data || []; apptList = allAppointments; apptPage = 1; renderApptPage();
    });
}
function renderApptPage() {
    var tbody = document.getElementById('appointmentsTable'); if (!tbody) return;
    var total = apptList.length, totalPages = Math.ceil(total / apptPerPage) || 1;
    if (apptPage > totalPages) apptPage = totalPages;
    if (apptPage < 1) apptPage = 1;
    var start = (apptPage - 1) * apptPerPage, end = Math.min(start + apptPerPage, total), page = apptList.slice(start, end);
    if (!page.length) { tbody.innerHTML = '<tr><td colspan="10" class="text-center text-muted py-4">No appointments found</td></tr>'; renderPagination('apptPagination', 0, 1, 1, 'appt'); return; }
    var html = '';
    for (var i = 0; i < page.length; i++) {
        var a = page[i];
        html += '<tr><td><strong>' + a.Appointment_ID + '</strong></td><td>' + esc(a.Customer_Name || '—') + '</td>';
        html += '<td>' + esc(a.Service_Name || a.Service_type || '—') + '</td><td>' + fmtServiceMode(a.Service_Mode) + '</td>';
        html += '<td>' + esc(a.Car_type || '—') + '</td><td>' + esc(a.Car_Model || '—') + '</td>';
        html += '<td>' + fmtDate(a.Appointment_date) + '</td><td>' + fmtTime(a.Appointment_time) + '</td>';
        html += '<td>' + statusBadge(a.Status) + '</td><td><div class="action-buttons">';
        html += '<button class="act-btn" title="View" onclick="viewAppointment(' + a.Appointment_ID + ')"><i class="bi bi-eye"></i></button>';
        html += '<button class="act-btn" title="Edit Status" onclick="editAppointment(' + a.Appointment_ID + ')"><i class="bi bi-pencil"></i></button>';
        html += '<button class="act-btn" title="Send Email" onclick="openEmailModal(' + a.Appointment_ID + ')"><i class="bi bi-envelope"></i></button>';
        html += '<button class="act-btn del" title="Archive" onclick="openArchiveApptModal(' + a.Appointment_ID + ')"><i class="bi bi-archive"></i></button>';
        html += '</div></td></tr>';
    }
    tbody.innerHTML = html;
    renderPagination('apptPagination', total, apptPage, totalPages, 'appt');
}
function apptGoTo(p) { apptPage = p; renderApptPage(); }
function initFilters() {
    var ids = ['searchInput', 'statusFilter', 'serviceFilter'];
    for (var i = 0; i < ids.length; i++) { var el = document.getElementById(ids[i]); if (el) el.addEventListener('input', applyFilters); }
}
function applyFilters() {
    var siEl = document.getElementById('searchInput'), stEl = document.getElementById('statusFilter'), svEl = document.getElementById('serviceFilter');
    loadAppointmentsTable({ search: siEl ? siEl.value : '', status: stEl ? stEl.value : '', service: svEl ? svEl.value : '' });
}
function refreshTable() {
    var si = document.getElementById('searchInput'), sf = document.getElementById('statusFilter'), sv = document.getElementById('serviceFilter');
    if (si) si.value = ''; if (sf) sf.value = ''; if (sv) sv.value = '';
    loadStats(); loadDashboardTable(); loadAppointmentsTable();
    if (calendarInstance) calendarInstance.refetchEvents();
}
function initGlobalSearch() {
    var el = document.getElementById('globalSearch'); if (!el) return;
    el.addEventListener('input', function () {
        var val = this.value.toLowerCase(), rows = document.querySelectorAll('#appointmentsTable tr');
        for (var i = 0; i < rows.length; i++) rows[i].style.display = rows[i].textContent.toLowerCase().indexOf(val) !== -1 ? '' : 'none';
    });
}

// ═══════════════════════════════════════ VIEW APPOINTMENT
function viewAppointment(id) {
    apiFetch('api_appointments.php?id=' + id, 'GET', null, function (data) {
        if (!data || !data.success || !data.data.length) { showToast('Appointment not found.', 'error'); return; }
        var a = data.data[0], html = '<div class="row g-3">';
        html += '<div class="col-md-6"><div class="detail-box"><div class="etok-label mb-2">Customer Information</div>';
        html += '<p class="mb-1 fw-bold">' + esc(a.Customer_Name || '—') + '</p>';
        html += '<p class="mb-1 small text-muted"><i class="bi bi-envelope me-1"></i>' + esc(a.Customer_Email || '—') + '</p>';
        html += '<p class="mb-0 small text-muted"><i class="bi bi-phone me-1"></i>' + esc(a.Customer_Contact || '—') + '</p></div></div>';
        html += '<div class="col-md-6"><div class="detail-box"><div class="etok-label mb-2">Appointment Details</div>';
        html += '<p class="mb-1"><strong>ID:</strong> ' + a.Appointment_ID + '</p>';
        html += '<p class="mb-1"><strong>Service:</strong> ' + esc(a.Service_Name || a.Service_type || '—') + '</p>';
        html += '<p class="mb-0"><strong>Status:</strong> ' + statusBadge(a.Status) + '</p></div></div>';
        html += '<div class="col-md-6"><div class="detail-box"><div class="etok-label mb-2">Schedule</div>';
        html += '<p class="mb-1"><i class="bi bi-calendar3 me-1" style="color:var(--orange)"></i>' + fmtDate(a.Appointment_date) + '</p>';
        html += '<p class="mb-0"><i class="bi bi-clock me-1" style="color:var(--orange)"></i>' + fmtTime(a.Appointment_time) + '</p></div></div>';
        html += '<div class="col-md-6"><div class="detail-box"><div class="etok-label mb-2">Vehicle</div>';
        html += '<p class="mb-1"><i class="bi bi-car-front me-1" style="color:var(--orange)"></i><strong>Type:</strong> ' + esc(a.Car_type || '—') + '</p>';
        html += '<p class="mb-0"><strong>Model:</strong> ' + esc(a.Car_Model || '—') + '</p></div></div>';
        html += '<div class="col-12"><div class="detail-box"><div class="etok-label mb-2">Location / Service Mode</div>';
        html += '<p class="mb-1"><i class="bi bi-geo-alt me-1" style="color:var(--orange)"></i>' + esc(a.Location || '—') + '</p>';
        html += '<p class="mb-0"><strong>Mode:</strong> ' + fmtServiceMode(a.Service_Mode) + '</p></div></div>';
        if (a.Additional_Details && a.Additional_Details.trim() !== '') {
            html += '<div class="col-12"><div class="detail-box"><div class="etok-label mb-2"><i class="bi bi-chat-left-text me-1" style="color:var(--orange)"></i>Additional Details</div>';
            html += '<p class="mb-0" style="white-space:pre-wrap;">' + esc(a.Additional_Details) + '</p></div></div>';
        }
        if (IS_ADMIN) {
            html += '<div class="col-12"><div class="detail-box"><div class="etok-label mb-2">Staff / Timestamps</div>';
            html += '<p class="mb-1"><strong>Handled by:</strong> ' + esc(a.User_Name || '—') + '</p>';
            html += '<p class="mb-1 small text-muted">Created: ' + fmtDateTime(a.Created_at) + '</p>';
            html += '<p class="mb-0 small text-muted">Last updated: ' + fmtDateTime(a.Updated_at) + '</p></div></div>';
        }
        html += '</div>';
        document.getElementById('viewModalBody').innerHTML = html;
        showModal('viewModal');
    });
}

// ═══════════════════════════════════════ EDIT STATUS
function editAppointment(id) {
    var apt = findById(allAppointments, 'Appointment_ID', id);
    if (apt) { populateEditModal(apt); return; }
    apiFetch('api_appointments.php?id=' + id, 'GET', null, function (d) { if (d && d.success && d.data.length) populateEditModal(d.data[0]); });
}
function populateEditModal(a) {
    document.getElementById('editAppointmentId').value = a.Appointment_ID;
    document.getElementById('editDisplayId').value     =  + a.Appointment_ID;
    document.getElementById('editCustomerName').value  = a.Customer_Name || '';
    document.getElementById('editCurrentStatus').value = capitalize(a.Status || '');
    var status = (a.Status || '').toLowerCase();
    var ab = document.getElementById('actionButtons'), cb = document.getElementById('completeButton'), nm = document.getElementById('noActionMsg');
    if (ab) ab.classList.add('d-none'); if (cb) cb.classList.add('d-none'); if (nm) nm.classList.add('d-none');
    if (status === 'pending') { if (ab) ab.classList.remove('d-none'); }
    else if (status === 'approved') { if (cb) cb.classList.remove('d-none'); }
    else { if (nm) nm.classList.remove('d-none'); }
    showModal('editModal');
}

function handleApprove() {
    var id       = document.getElementById('editAppointmentId').value;
    var customer = document.getElementById('editCustomerName').value;
    hideModal('editModal');
    for (var i = 0; i < allAppointments.length; i++) {
        if (allAppointments[i].Appointment_ID == id) { allAppointments[i].Status = 'approved'; break; }
    }
    apptList = allAppointments; renderApptPage(); loadStats();
    showToast('Appointment approved!', 'success');
    logHistory('Status Update', 'Appointment ' + id + ' (' + customer + ') approved');
    apiFetch('api_appointments.php', 'PUT', { Appointment_ID: parseInt(id), Status: 'approved' }, function () {
        setTimeout(function () { loadAppointmentsTable(); loadDashboardTable(); }, 500);
    });
    apiFetch('api_send_email.php', 'POST', { Appointment_ID: parseInt(id), Email_Type: 'confirmation' }, function (emailData) {
        if (emailData && emailData.success) { showToast('Email notification sent to customer.', 'success'); }
    });
}

function handleComplete() {
    var id       = document.getElementById('editAppointmentId').value;
    var customer = document.getElementById('editCustomerName').value;
    hideModal('editModal');
    for (var i = 0; i < allAppointments.length; i++) {
        if (allAppointments[i].Appointment_ID == id) { allAppointments[i].Status = 'completed'; break; }
    }
    apptList = allAppointments; renderApptPage(); loadStats();
    showToast('Appointment marked as completed!', 'success');
    logHistory('Status Update', 'Appointment ' + id + ' (' + customer + ') completed');
    apiFetch('api_appointments.php', 'PUT', { Appointment_ID: parseInt(id), Status: 'completed' }, function () {
        setTimeout(function () { loadAppointmentsTable(); loadDashboardTable(); }, 500);
    });
}

// ═══════════════════════════════════════ DECLINE WITH REASON
// ✅ SINGLE definition of each function — no duplicates

function initDeclineModal() {
    document.addEventListener('change', function (e) {
        if (e.target && e.target.name === 'declineReason') {
            var otherWrap = document.getElementById('declineOtherWrap');
            var errEl     = document.getElementById('declineReasonError');
            if (otherWrap) otherWrap.style.display = e.target.value === '__other__' ? 'block' : 'none';
            if (errEl)     errEl.style.display      = 'none';
        }
    });
}

function showDeclineConfirm() {
    // Reset state every time modal opens
    var radios = document.querySelectorAll('input[name="declineReason"]');
    for (var i = 0; i < radios.length; i++) radios[i].checked = false;
    var otherWrap  = document.getElementById('declineOtherWrap');
    var otherInput = document.getElementById('declineOtherText');
    var errEl      = document.getElementById('declineReasonError');
    if (otherWrap)  otherWrap.style.display = 'none';
    if (otherInput) otherInput.value        = '';
    if (errEl)      errEl.style.display     = 'none';

    hideModal('editModal');
    document.getElementById('editModal').addEventListener('hidden.bs.modal', function openConfirm() {
        showModal('declineConfirmModal');
        document.getElementById('editModal').removeEventListener('hidden.bs.modal', openConfirm);
    });
}

function cancelDecline() {
    hideModal('declineConfirmModal');
    document.getElementById('declineConfirmModal').addEventListener('hidden.bs.modal', function reopenEdit() {
        showModal('editModal');
        document.getElementById('declineConfirmModal').removeEventListener('hidden.bs.modal', reopenEdit);
    });
}

function confirmDecline() {
    var selected = document.querySelector('input[name="declineReason"]:checked');
    var errEl    = document.getElementById('declineReasonError');

    // Validate: must pick a reason
    if (!selected) {
        if (errEl) {
            errEl.innerHTML = '<i class="bi bi-exclamation-circle me-1"></i>Please select a reason before declining.';
            errEl.style.display = 'block';
        }
        return;
    }

    var reason = selected.value;

    // Validate: "Other" must have text
    if (reason === '__other__') {
        var otherVal = ((document.getElementById('declineOtherText') || {}).value || '').trim();
        if (!otherVal) {
            if (errEl) {
                errEl.innerHTML = '<i class="bi bi-exclamation-circle me-1"></i>Please specify the reason.';
                errEl.style.display = 'block';
            }
            return;
        }
        reason = otherVal;
    }

    var id       = document.getElementById('editAppointmentId').value;
    var customer = document.getElementById('editCustomerName').value;

    hideModal('declineConfirmModal');

    // Optimistic UI
    for (var i = 0; i < allAppointments.length; i++) {
        if (allAppointments[i].Appointment_ID == id) { allAppointments[i].Status = 'declined'; break; }
    }
    apptList = allAppointments;
    renderApptPage();
    loadStats();
    showToast('Appointment declined.', 'success');
    logHistory('Decline Appointment', 'Appointment ' + id + ' — Reason: ' + reason);

    // ✅ PUT request WITH Decline_Reason — saves to Decline_Reason column in DB
    apiFetch('api_appointments.php', 'PUT', {
        Appointment_ID: parseInt(id),
        Status:         'declined',
        Decline_Reason: reason
    }, function () {
        setTimeout(function () { loadAppointmentsTable(); loadDashboardTable(); }, 500);
    });

    // Send decline email with reason
    apiFetch('api_send_email.php', 'POST', {
        Appointment_ID: parseInt(id),
        Email_Type:     'declined',
        Decline_Reason: reason
    }, function (emailData) {
        if (emailData && emailData.success) { showToast('Decline notification sent to customer.', 'success'); }
    });
}

// ═══════════════════════════════════════ ARCHIVE APPOINTMENT MODAL
function openArchiveApptModal(id) {
    var apt = findById(allAppointments, 'Appointment_ID', id);
    _pendingArchiveApptId = id;
    setEl('archiveApptModalName', apt ? apt.Customer_Name : + id);
    setEl('archiveApptModalId',  + id);
    showModal('archiveApptModal');
}
function confirmArchiveAppt() {
    var id = _pendingArchiveApptId; if (!id) return;
    _pendingArchiveApptId = null;
    hideModal('archiveApptModal');
    apiFetch('api_appointments.php?id=' + id, 'DELETE', null, function (data) {
        if (data && data.success) { showToast('Appointment archived!', 'success'); logHistory('Archive Appointment', 'Appointment #' + id + ' archived'); refreshTable(); }
        else showToast((data && data.message) || 'Archive failed.', 'error');
    });
}

// ═══════════════════════════════════════ ARCHIVE ACCOUNT MODAL
function openArchiveAcctModal(id) {
    var u = findById(allUsers, 'User_ID', id);
    _pendingArchiveAcctId = id;
    var name = u ? (((u.First_name || '') + ' ' + (u.Last_name || '')).trim() || u.Username) : '#' + id;
    setEl('archiveAcctModalName', name);
    showModal('archiveAcctModal');
}
function confirmArchiveAcct() {
    var id = _pendingArchiveAcctId; if (!id) return;
    _pendingArchiveAcctId = null;
    hideModal('archiveAcctModal');
    apiFetch('api_users.php?id=' + id, 'DELETE', null, function (data) {
        if (data && data.success) { showToast('Account archived!', 'success'); logHistory('Archive Account', 'Account #' + id + ' archived'); loadAccounts(); }
        else showToast((data && data.message) || 'Error.', 'error');
    });
}

// ═══════════════════════════════════════ RESTORE APPOINTMENT MODAL
function openRestoreApptModal(archiveId) {
    _pendingRestoreApptId = archiveId;
    showModal('restoreApptModal');
}
function confirmRestoreAppt() {
    var id = _pendingRestoreApptId; if (!id) return;
    _pendingRestoreApptId = null;
    hideModal('restoreApptModal');
    apiFetch('api_archive.php', 'POST', { Archive_ID: id }, function (data) {
        if (data && data.success) { showToast('Appointment restored!', 'success'); logHistory('Restore Appointment', 'Archive #' + id + ' restored'); loadArchiveTable(); loadStats(); }
        else showToast((data && data.message) || 'Restore failed.', 'error');
    });
}

// ═══════════════════════════════════════ RESTORE ACCOUNT MODAL
function openRestoreAcctModal(archiveId) {
    _pendingRestoreAcctId = archiveId;
    showModal('restoreAcctModal');
}
function confirmRestoreAcct() {
    var id = _pendingRestoreAcctId; if (!id) return;
    _pendingRestoreAcctId = null;
    hideModal('restoreAcctModal');
    apiFetch('api_accounts_archive.php', 'POST', { Archive_ID: id }, function (data) {
        if (data && data.success) { showToast('Account restored!', 'success'); logHistory('Restore Account', 'Archive #' + id + ' restored'); loadAccountsArchiveTable(); if (IS_ADMIN) loadAccounts(); }
        else showToast((data && data.message) || 'Restore failed.', 'error');
    });
}

// ═══════════════════════════════════════ EMAIL MODAL
function openEmailModal(id) {
    var apt = findById(allAppointments, 'Appointment_ID', id);
    if (!apt || !apt.Customer_Email) { showToast('No customer email found.', 'error'); return; }
    _pendingEmailApptId = id;
    setEl('emailModalCustomer', apt.Customer_Name || '');
    setEl('emailModalEmail', apt.Customer_Email || '');
    showModal('emailModal');
}
function sendEmailType(type) {
    var id = _pendingEmailApptId; if (!id) return;
    var apt = findById(allAppointments, 'Appointment_ID', id);
    _pendingEmailApptId = null;
    hideModal('emailModal');
    apiFetch('api_send_email.php', 'POST', { Appointment_ID: id, Email_Type: type }, function (data) {
        var ok = data && data.success;
        showToast((data && data.message) || (ok ? 'Email sent!' : 'Failed.'), ok ? 'success' : 'error');
        if (ok && apt) logHistory('Send Email', capitalize(type) + ' email sent to ' + apt.Customer_Name + ' for #' + id);
    });
}

// ═══════════════════════════════════════ STATUS BADGE
function statusBadge(status) {
    var s = (status || '').toLowerCase();
    var map = { pending:'badge-pending', approved:'badge-approved', completed:'badge-completed', cancelled:'badge-cancelled', declined:'badge-cancelled' };
    return '<span class="' + (map[s] || 'badge-pending') + '">' + capitalize(s || 'unknown') + '</span>';
}

// ═══════════════════════════════════════ CALENDAR
function initCalendar() {
    var el = document.getElementById('appointmentCalendar');
    if (!el || typeof FullCalendar === 'undefined') return;
    calendarInstance = new FullCalendar.Calendar(el, {
        initialView: 'dayGridMonth',
        headerToolbar: { left:'prev,next today', center:'title', right:'dayGridMonth,timeGridWeek,listWeek' },
        height: 'auto', dayMaxEvents: 2,
        moreLinkText: function (n) { return '+' + n + ' more'; },
        events: function (info, success, failure) {
            fetch('api_calendar.php?start=' + info.startStr + '&end=' + info.endStr)
                .then(function (r) { return r.json(); }).then(function (evts) { success(Array.isArray(evts) ? evts : []); }).catch(failure);
        },
        eventContent: function (arg) {
            var p = arg.event.extendedProps || {}, status = p.status || 'pending';
            var bgMap = { pending:'#3d2800', approved:'#0d2e1a', completed:'#0d1f35', cancelled:'#1f1f1f', declined:'#3a1010' };
            var textMap = { pending:'#F5A623', approved:'#4CAF82', completed:'#5B9BD5', cancelled:'#9E9E9E', declined:'#E57373' };
            var bg = bgMap[status] || bgMap.pending, text = textMap[status] || textMap.pending;
            return { html: '<div style="background:' + bg + ';border-radius:5px;padding:3px 7px;display:flex;align-items:center;gap:5px;overflow:hidden;width:100%;box-sizing:border-box;">' +
                '<span style="width:7px;height:7px;border-radius:50%;background:' + text + ';flex-shrink:0;display:inline-block;"></span>' +
                '<span style="color:' + text + ';font-size:11.5px;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">' + esc(arg.event.title) + '</span></div>' };
        },
        eventDidMount: function (info) {
            var p = info.event.extendedProps || {};
            info.el.style.background = 'transparent'; info.el.style.border = 'none';
            info.el.style.padding = '0'; info.el.style.margin = '0 0 2px 0';
            info.el.style.borderRadius = '0'; info.el.style.boxShadow = 'none';
            info.el.title = (p.customer || info.event.title) + '\n' + (p.service || '') + '\n' + (p.time || '');
        },
        eventClick: function (info) {
            info.jsEvent.stopPropagation();
            var ev = info.event, p = ev.extendedProps || {};
            var dateStr = ev.start ? ev.start.toLocaleDateString('en-US', { month:'short', day:'numeric', year:'numeric' }) : '—';
            showCalPopup(info.jsEvent, { name:p.customer||ev.title||'—', service:p.service||'—', date:dateStr, time:p.time||'—', car:p.car||'—', location:p.location||'—', status:p.status||'pending' });
        }
    });
    calendarInstance.render();
}
function showCalPopup(jsEvent, data) {
    var popup = document.getElementById('calPopup'); if (!popup) return;
    var labels = { pending:'Pending', approved:'Approved', completed:'Completed', cancelled:'Cancelled', declined:'Declined' };
    var badge = document.getElementById('calPopupBadge');
    if (badge) { badge.className = 'pop-badge ' + data.status; badge.innerHTML = '<i class="bi bi-circle-fill" style="font-size:7px"></i> ' + (labels[data.status] || data.status); }
    setEl('calPopupName', data.name); setEl('calPopupService', data.service); setEl('calPopupDate', data.date);
    setEl('calPopupTime', data.time); setEl('calPopupCar', data.car); setEl('calPopupLocation', data.location);
    popup.style.display = 'block';
    var x = jsEvent.clientX + 14, y = jsEvent.clientY - 10;
    if (x + 300 > window.innerWidth) x = jsEvent.clientX - 300;
    if (y + 250 > window.innerHeight) y = jsEvent.clientY - 250;
    popup.style.left = x + 'px'; popup.style.top = y + 'px';
}
function closeCalPopup() { var popup = document.getElementById('calPopup'); if (popup) popup.style.display = 'none'; }
document.addEventListener('click', function (e) { var popup = document.getElementById('calPopup'); if (popup && popup.style.display === 'block' && !popup.contains(e.target)) closeCalPopup(); });

// ═══════════════════════════════════════ HISTORY + PAGINATION
function loadHistory() {
    apiFetch('api_history.php', 'GET', null, function (data) {
        if (!data || !data.success) { var tbody = document.getElementById('historyTable'); if (tbody) tbody.innerHTML = '<tr><td colspan="4" class="text-center text-muted py-4">Failed.</td></tr>'; return; }
        histList = data.data || []; histPage = 1; renderHistPage();
    });
}
function renderHistPage() {
    var tbody = document.getElementById('historyTable'); if (!tbody) return;
    var total = histList.length, totalPages = Math.ceil(total / histPerPage) || 1;
    if (histPage > totalPages) histPage = totalPages; if (histPage < 1) histPage = 1;
    var start = (histPage - 1) * histPerPage, end = Math.min(start + histPerPage, total), page = histList.slice(start, end);
    if (!page.length) { tbody.innerHTML = '<tr><td colspan="4" class="text-center text-muted py-4">No history records</td></tr>'; renderPagination('histPagination', 0, 1, 1, 'hist'); return; }
    var html = '';
    for (var i = 0; i < page.length; i++) {
        var h = page[i];
        html += '<tr><td>' + fmtDateTime(h.Created_at) + '</td><td>' + esc(h.User_Name || 'System') + '</td>';
        html += '<td><span class="badge-approved">' + esc(h.Action || '—') + '</span></td><td>' + esc(h.Details || '—') + '</td></tr>';
    }
    tbody.innerHTML = html;
    renderPagination('histPagination', total, histPage, totalPages, 'hist');
}
function histGoTo(p) { histPage = p; renderHistPage(); }
function logHistory(action, details) { apiFetch('api_history.php', 'POST', { Action: action, Details: details }, function () {}); }

// ═══════════════════════════════════════ PAGINATION
function renderPagination(containerId, total, currentPage, totalPages, prefix) {
    var container = document.getElementById(containerId); if (!container) return;
    if (total === 0) { container.innerHTML = ''; return; }
    var perPage = prefix === 'appt' ? apptPerPage : histPerPage;
    var startItem = (currentPage - 1) * perPage + 1, endItem = Math.min(currentPage * perPage, total);
    var html = '<div class="etok-pagination"><div class="pg-info">Showing ' + startItem + '–' + endItem + ' of ' + total + '</div><div class="pg-btns">';
    html += '<button class="pg-btn" onclick="' + prefix + 'GoTo(' + (currentPage - 1) + ')"' + (currentPage <= 1 ? ' disabled' : '') + '><i class="bi bi-chevron-left"></i></button>';
    var pages = buildPageWindow(currentPage, totalPages);
    for (var i = 0; i < pages.length; i++) {
        if (pages[i] === '...') html += '<span class="pg-ellipsis">…</span>';
        else html += '<button class="pg-btn' + (pages[i] === currentPage ? ' active' : '') + '" onclick="' + prefix + 'GoTo(' + pages[i] + ')">' + pages[i] + '</button>';
    }
    html += '<button class="pg-btn" onclick="' + prefix + 'GoTo(' + (currentPage + 1) + ')"' + (currentPage >= totalPages ? ' disabled' : '') + '><i class="bi bi-chevron-right"></i></button>';
    html += '</div></div>';
    container.innerHTML = html;
}
function buildPageWindow(current, total) {
    if (total <= 7) { var all = []; for (var i = 1; i <= total; i++) all.push(i); return all; }
    var pages = [];
    if (current <= 4) { for (var i = 1; i <= 5; i++) pages.push(i); pages.push('...'); pages.push(total); }
    else if (current >= total - 3) { pages.push(1); pages.push('...'); for (var i = total - 4; i <= total; i++) pages.push(i); }
    else { pages.push(1); pages.push('...'); pages.push(current - 1); pages.push(current); pages.push(current + 1); pages.push('...'); pages.push(total); }
    return pages;
}

// ═══════════════════════════════════════ ACCOUNTS
// Filter state
var _acctFilterRole   = 'all';
var _acctFilterStatus = 'all';
var _acctSearchVal    = '';

function loadAccounts() {
    apiFetch('api_users.php', 'GET', null, function (data) {
        if (!data || !data.success) return;
        allUsers = data.data || [];

        // Update stat counters (always from full list)
        var activeCount = 0, staffCount = 0, adminCount = 0;
        for (var k = 0; k < allUsers.length; k++) {
            var u2 = allUsers[k];
            if ((u2.Status || '').toLowerCase() === 'active') activeCount++;
            var role2 = (u2.Role_Name || '').toLowerCase();
            if (role2 === 'staff') staffCount++;
            if (role2 === 'admin') adminCount++;
        }
        setEl('totalActiveAccounts', activeCount);
        setEl('totalStaff',          staffCount);
        setEl('totalAdmins',         adminCount);

        renderAccountsList();
    });
}

function renderAccountsList() {
    var container = document.getElementById('accountsList'); if (!container) return;

    // Apply search + role + status filters
    var search = _acctSearchVal.toLowerCase();
    var filtered = [];
    for (var i = 0; i < allUsers.length; i++) {
        var u = allUsers[i];
        var fullName = ((u.First_name || '') + ' ' + (u.Last_name || '')).trim() || u.Username || '';
        var role     = (u.Role_Name || '').toLowerCase();
        var status   = (u.Status   || '').toLowerCase();

        // Role filter
        if (_acctFilterRole !== 'all' && role !== _acctFilterRole) continue;
        // Status filter
        if (_acctFilterStatus !== 'all' && status !== _acctFilterStatus) continue;
        // Search filter — matches name, email, or contact
        if (search) {
            var haystack = (fullName + ' ' + (u.Email || '') + ' ' + (u.Contact_Number || '')).toLowerCase();
            if (haystack.indexOf(search) === -1) continue;
        }

        filtered.push(u);
    }

    var rows = '';
    for (var j = 0; j < filtered.length; j++) {
        var u = filtered[j];
        var fullName = ((u.First_name || '') + ' ' + (u.Last_name || '')).trim() || u.Username || '—';
        var initial  = fullName[0].toUpperCase(), color = roleColor(u.Role_Name);
        var isARole  = (u.Role_Name || '').toLowerCase() === 'admin';
        var _uStat   = (u.Status || '').toLowerCase();
        var sHtml    = _uStat === 'active' ? '<span class="badge-active">Active</span>' : '<span class="badge-inactive">Inactive</span>';
        var tIcon    = _uStat === 'active' ? 'bi-toggle-on text-success' : 'bi-toggle-off';
        var tTarget  = _uStat === 'active' ? 'disabled' : 'active';
        rows += '<tr><td><div class="acct-avatar-cell"><div class="acct-avatar" style="background:' + color + '">' + initial + '</div>';
        rows += '<div><div class="acct-name">' + esc(fullName) + '</div><div class="acct-since">ID #' + u.User_ID + '</div></div></div></td>';
        rows += '<td>' + esc(u.Email || '—') + '</td>';
        rows += '<td><span class="' + (isARole ? 'role-tech' : 'role-client') + '">' + esc(u.Role_Name || '—') + '</span></td>';
        rows += '<td>' + esc(u.Contact_Number || '—') + '</td><td>' + sHtml + '</td><td>' + fmtDate(u.Created_at) + '</td>';
        rows += '<td><div class="action-buttons">';
        rows += '<button class="act-btn" title="View" onclick="viewAccount(' + u.User_ID + ')"><i class="bi bi-eye"></i></button>';
        rows += '<button class="act-btn" title="Toggle Status" onclick="toggleAccountStatus(' + u.User_ID + ',\'' + tTarget + '\')"><i class="bi ' + tIcon + '"></i></button>';
        rows += '<button class="act-btn del" title="Archive" onclick="openArchiveAcctModal(' + u.User_ID + ')"><i class="bi bi-archive"></i></button>';
        rows += '</div></td></tr>';
    }
    if (!rows) rows = '<tr><td colspan="7" class="text-center text-muted py-4">No accounts found</td></tr>';
    container.innerHTML = '<div class="table-responsive"><table class="table custom-table"><thead><tr><th>User</th><th>Email</th><th>Role</th><th>Contact</th><th>Status</th><th>Joined</th><th>Action</th></tr></thead><tbody>' + rows + '</tbody></table></div>';
}

// ── Called by search input oninput ───────────────────────────
function onAcctSearch() {
    var el = document.getElementById('acctSearchInput');
    _acctSearchVal = el ? el.value : '';
    renderAccountsList();
}

// ── Called by filter buttons ─────────────────────────────────
function setAcctFilter(type, value) {
    if (type === 'role')   _acctFilterRole   = value;
    if (type === 'status') _acctFilterStatus = value;

    // Update active button styles — Role buttons
    var roleMap = { all:'acct-active-all', staff:'acct-active-staff', admin:'acct-active-admin' };
    for (var rk in roleMap) {
        var btn = document.getElementById('acctRole-' + rk);
        if (btn) { btn.className = 'acct-filter-btn' + (rk === _acctFilterRole ? ' ' + roleMap[rk] : ''); }
    }
    // Update active button styles — Status buttons
    var statusMap = { all:'acct-active-all', active:'acct-active-active', inactive:'acct-active-inactive' };
    for (var sk in statusMap) {
        var btn2 = document.getElementById('acctStatus-' + sk);
        if (btn2) { btn2.className = 'acct-filter-btn' + (sk === _acctFilterStatus ? ' ' + statusMap[sk] : ''); }
    }
    renderAccountsList();
}
function viewAccount(id) {
    var u = findById(allUsers, 'User_ID', id); if (!u) { showToast('Account not found.', 'error'); return; }
    var sHtml = u.Status === 'active' ? '<span class="badge-active">Active</span>' : '<span class="badge-inactive">Inactive</span>';
    var html = '<div class="row g-3">';
    html += '<div class="col-md-6"><div class="detail-box"><div class="etok-label mb-1">User ID</div><p class="mb-0">#' + u.User_ID + '</p></div></div>';
    html += '<div class="col-md-6"><div class="detail-box"><div class="etok-label mb-1">First Name</div><p class="mb-0 fw-bold">' + esc(u.First_name || '—') + '</p></div></div>';
    html += '<div class="col-md-6"><div class="detail-box"><div class="etok-label mb-1">Last Name</div><p class="mb-0 fw-bold">' + esc(u.Last_name || '—') + '</p></div></div>';
    html += '<div class="col-md-6"><div class="detail-box"><div class="etok-label mb-1">Email</div><p class="mb-0">' + esc(u.Email) + '</p></div></div>';
    html += '<div class="col-md-6"><div class="detail-box"><div class="etok-label mb-1">Contact</div><p class="mb-0">' + esc(u.Contact_Number || '—') + '</p></div></div>';
    html += '<div class="col-md-6"><div class="detail-box"><div class="etok-label mb-1">Role</div><p class="mb-0">' + esc(u.Role_Name || '—') + '</p></div></div>';
    html += '<div class="col-md-6"><div class="detail-box"><div class="etok-label mb-1">Status</div><p class="mb-0">' + sHtml + '</p></div></div>';
    html += '<div class="col-12"><div class="detail-box"><div class="etok-label mb-1">Registered</div><p class="mb-0">' + fmtDateTime(u.Created_at) + '</p></div></div></div>';
    document.getElementById('viewAccountModalBody').innerHTML = html;
    showModal('viewAccountModal');
}

// ═══════════════════════════════════════ ACCOUNT FORM VALIDATION
function setFieldError(inputId, msg) {
    var el = document.getElementById(inputId);
    if (!el) return;
    el.classList.toggle('is-invalid', !!msg);
    el.classList.toggle('is-valid',   !msg && el.value.trim() !== '');
    var fb = document.getElementById('fb-' + inputId) || el.parentNode.querySelector('.invalid-feedback');
    if (fb) fb.textContent = msg || '';
}
function clearAccountForm() {
    var ids = ['staffFirstName','staffLastName','staffEmail','staffContact','staffPassword'];
    for (var i = 0; i < ids.length; i++) {
        var el = document.getElementById(ids[i]);
        if (el) { el.classList.remove('is-invalid','is-valid'); el.value = ''; }
        var fb = document.getElementById('fb-' + ids[i]);
        if (fb) fb.textContent = '';
    }
    var wrap = document.getElementById('passStrengthWrap');
    if (wrap) wrap.style.display = 'none';
    updatePassStrength('');
}
function toggleStaffPassVis() {
    var inp  = document.getElementById('staffPassword');
    var icon = document.getElementById('staffPassEyeIcon');
    if (!inp) return;
    if (inp.type === 'password') {
        inp.type = 'text';
        if (icon) { icon.classList.remove('bi-eye'); icon.classList.add('bi-eye-slash'); }
    } else {
        inp.type = 'password';
        if (icon) { icon.classList.remove('bi-eye-slash'); icon.classList.add('bi-eye'); }
    }
}
function validateFirstName(v) {
    if (!v) return 'First name is required.';
    if (/[0-9]/.test(v)) return 'First name must not contain numbers.';
    if (v.length < 2)    return 'First name must be at least 2 characters.';
    return '';
}
function validateLastName(v) {
    if (!v) return 'Last name is required.';
    if (/[0-9]/.test(v)) return 'Last name must not contain numbers.';
    if (v.length < 2)    return 'Last name must be at least 2 characters.';
    return '';
}
function validateEmail(v) {
    if (!v) return 'Email is required.';
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)) return 'Enter a valid email address (e.g. name@email.com).';
    return '';
}
function validateContact(v) {
    if (!v)                    return 'Contact number is required.';
    if (!/^[0-9]+$/.test(v))  return 'Contact number must contain digits only (no spaces or dashes).';
    if (v.length < 10 || v.length > 13) return 'Contact number must be 10 to 13 digits.';
    return '';
}
function validatePassword(v) {
    if (!v)                       return 'Password is required.';
    if (v.length < 8)             return 'Password must be at least 8 characters long.';
    if (!/[A-Z]/.test(v))         return 'Password must include at least one uppercase letter (A–Z).';
    if (!/[a-z]/.test(v))         return 'Password must include at least one lowercase letter (a–z).';
    if (!/[0-9]/.test(v))         return 'Password must include at least one number (0–9).';
    if (!/[^A-Za-z0-9]/.test(v))  return 'Password must include at least one special character (!@#$%^&* etc).';
    return '';
}
function updatePassStrength(v) {
    var wrap = document.getElementById('passStrengthWrap');
    if (!wrap) return;
    wrap.style.display = v.length > 0 ? 'block' : 'none';
    var checks = { 'pc-len': v.length >= 8, 'pc-upper': /[A-Z]/.test(v), 'pc-lower': /[a-z]/.test(v), 'pc-num': /[0-9]/.test(v), 'pc-sym': /[^A-Za-z0-9]/.test(v) };
    var passed = 0;
    var labels = { 'pc-len':'8+ chars', 'pc-upper':'Uppercase', 'pc-lower':'Lowercase', 'pc-num':'Number', 'pc-sym':'Symbol (!@#$ etc)' };
    for (var key in checks) {
        var ok = checks[key];
        var el = document.getElementById(key);
        if (el) { el.style.color = ok ? '#4CAF82' : '#9a8065'; el.innerHTML = (ok ? '<i class="bi bi-check-circle-fill"></i> ' : '<i class="bi bi-x-circle-fill"></i> ') + labels[key]; }
        if (ok) passed++;
    }
    var fillColor = passed <= 2 ? '#E57373' : passed === 3 ? '#F5A623' : passed === 4 ? '#f0c040' : '#4CAF82';
    for (var i = 0; i < 5; i++) { var seg = document.getElementById('pSeg' + i); if (seg) seg.style.background = i < passed ? fillColor : '#3a2a18'; }
}
function initAccountFormValidation() {
    var fieldMap = { staffFirstName: validateFirstName, staffLastName: validateLastName, staffEmail: validateEmail, staffContact: validateContact };
    for (var fid in fieldMap) {
        (function(id, fn) {
            var el = document.getElementById(id);
            if (el) el.addEventListener('input', function() { setFieldError(id, fn(this.value.trim())); });
        })(fid, fieldMap[fid]);
    }
    var passEl = document.getElementById('staffPassword');
    if (passEl) {
        passEl.addEventListener('input', function() { var v = this.value; updatePassStrength(v); setFieldError('staffPassword', validatePassword(v)); });
    }
    var modal = document.getElementById('addAccountModal');
    if (modal) { modal.addEventListener('hidden.bs.modal', function() { clearAccountForm(); }); }
}
function addAccount() {
    var fnEl = document.getElementById('staffFirstName'), lnEl = document.getElementById('staffLastName');
    var emailEl = document.getElementById('staffEmail'), contactEl = document.getElementById('staffContact');
    var roleEl = document.getElementById('staffRole'), passEl = document.getElementById('staffPassword');
    var firstName = fnEl ? fnEl.value.trim() : '', lastName = lnEl ? lnEl.value.trim() : '';
    var email = emailEl ? emailEl.value.trim() : '', contact = contactEl ? contactEl.value.trim() : '';
    var role = roleEl ? roleEl.value : 'staff', pass = passEl ? passEl.value : '';
    var e1 = validateFirstName(firstName), e2 = validateLastName(lastName);
    var e3 = validateEmail(email), e4 = validateContact(contact), e5 = validatePassword(pass);
    setFieldError('staffFirstName', e1); setFieldError('staffLastName', e2);
    setFieldError('staffEmail', e3); setFieldError('staffContact', e4); setFieldError('staffPassword', e5);
    if (e1 || e2 || e3 || e4 || e5) { showToast('Please fix the errors before submitting.', 'error'); return; }
    var roleId = role === 'admin' ? 1 : 2;
    apiFetch('api_users.php', 'POST',
        { First_name: firstName, Last_name: lastName, Username: firstName + ' ' + lastName,
          Email: email, Password: pass, Contact_Number: contact, Role_ID: roleId, Status: 'active' },
        function (data) {
            if (data && data.success) {
                hideModal('addAccountModal');
                showToast('Account created!', 'success');
                logHistory('Create Account', 'New ' + role + ': ' + firstName + ' ' + lastName);
                clearAccountForm(); loadAccounts();
            } else { showToast((data && data.message) || 'Error creating account.', 'error'); }
        }
    );
}

// ═══════════════════════════════════════ TOGGLE ACCOUNT STATUS
var _pendingToggleId     = null;
var _pendingToggleStatus = null;

function toggleAccountStatus(id, newStatus) {
    var u    = findById(allUsers, 'User_ID', id);
    var name = u ? (((u.First_name || '') + ' ' + (u.Last_name || '')).trim() || u.Username || 'Unknown') : 'Account #' + id;
    _pendingToggleId = id; _pendingToggleStatus = newStatus;
    var isDeactivating = newStatus === 'inactive';
    var iconEl = document.getElementById('toggleStatusIcon');
    if (iconEl) { iconEl.innerHTML = isDeactivating ? '<i class="bi bi-person-dash-fill" style="color:#E57373;"></i>' : '<i class="bi bi-person-check-fill" style="color:#4CAF82;"></i>'; }
    var titleEl = document.getElementById('toggleStatusTitle');
    if (titleEl) { titleEl.textContent = isDeactivating ? 'Deactivate Account?' : 'Activate Account?'; }
    var nameEl = document.getElementById('toggleStatusName');
    if (nameEl) nameEl.textContent = name;
    var hintEl = document.getElementById('toggleStatusHint');
    if (hintEl) { hintEl.textContent = isDeactivating ? 'This account will no longer be able to log in.' : 'This account will be restored and can log in again.'; }
    var btn = document.getElementById('toggleStatusConfirmBtn');
    if (btn) {
        if (isDeactivating) { btn.style.background = '#E57373'; btn.style.color = '#fff'; btn.innerHTML = '<i class="bi bi-person-dash me-1"></i> Yes, Deactivate'; }
        else { btn.style.background = '#4CAF82'; btn.style.color = '#fff'; btn.innerHTML = '<i class="bi bi-person-check me-1"></i> Yes, Activate'; }
    }
    showModal('toggleStatusModal');
}
function confirmToggleStatus() {
    var id = _pendingToggleId, newStatus = _pendingToggleStatus;
    if (!id || !newStatus) return;
    _pendingToggleId = null; _pendingToggleStatus = null;
    hideModal('toggleStatusModal');
    apiFetch('api_users.php', 'PUT', { User_ID: id, Status: newStatus }, function (data) {
        if (data && data.success) { showToast('Account ' + (newStatus === 'active' ? 'activated' : 'deactivated') + '!', 'success'); logHistory('Toggle Account', 'Account #' + id + ' set to ' + newStatus); loadAccounts(); }
        else showToast((data && data.message) || 'Error updating account.', 'error');
    });
}

// ═══════════════════════════════════════ ARCHIVE PAGE TABLES
function loadArchiveTable() {
    apiFetch('api_archive.php', 'GET', null, function (data) {
        if (!data || !data.success) return;
        var tbody = document.getElementById('archiveTable'); if (!tbody) return;
        if (!data.data.length) { tbody.innerHTML = '<tr><td colspan="10" class="text-center text-muted py-4">No archived appointments</td></tr>'; return; }
        var html = '';
        for (var i = 0; i < data.data.length; i++) {
            var a = data.data[i];
            html += '<tr><td><strong>' + a.Appointment_ID + '</strong></td><td>' + esc(a.Customer_Name || '—') + '</td>';
            html += '<td>' + esc(a.Service_Name || a.Service_type || '—') + '</td><td>' + esc(a.Car_type || '—') + '</td>';
            html += '<td>' + esc(a.Car_Model || '—') + '</td><td>' + fmtDate(a.Appointment_date) + '</td>';
            html += '<td>' + fmtTime(a.Appointment_time) + '</td><td>' + statusBadge(a.Status) + '</td>';
            html += '<td>' + fmtDateTime(a.Archived_at) + '</td>';
            html += '<td><button class="act-btn" title="Restore" onclick="openRestoreApptModal(' + a.Archive_ID + ')"><i class="bi bi-arrow-counterclockwise"></i></button></td></tr>';
        }
        tbody.innerHTML = html;
    });
}
function loadAccountsArchiveTable() {
    apiFetch('api_accounts_archive.php', 'GET', null, function (data) {
        if (!data || !data.success) return;
        var tbody = document.getElementById('accountsArchiveTable'); if (!tbody) return;
        if (!data.data.length) { tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted py-4">No archived accounts</td></tr>'; return; }
        var html = '';
        for (var i = 0; i < data.data.length; i++) {
            var u = data.data[i];
            var archiveName = ((u.First_name || '') + ' ' + (u.Last_name || '')).trim() || u.Username || '—';
            html += '<tr><td>' + esc(archiveName) + '</td><td>' + esc(u.Email || '—') + '</td>';
            html += '<td>' + esc(u.Role_Name || '—') + '</td><td>' + esc(u.Contact_Number || '—') + '</td>';
            html += '<td>' + fmtDateTime(u.Archived_at) + '</td>';
            html += '<td><button class="act-btn" title="Restore" onclick="openRestoreAcctModal(' + u.Archive_ID + ')"><i class="bi bi-arrow-counterclockwise"></i></button></td></tr>';
        }
        tbody.innerHTML = html;
    });
}

// ═══════════════════════════════════════ API FETCH
function apiFetch(endpoint, method, body, callback) {
    method = method || 'GET'; callback = callback || function () {};
    var opts = { method: method, headers: {} };
    if (body) { opts.headers['Content-Type'] = 'application/json'; opts.body = JSON.stringify(body); }
    fetch(endpoint, opts).then(function (res) { return res.json(); }).then(function (data) { callback(data); })
        .catch(function (err) { console.error('apiFetch [' + endpoint + ']:', err); callback(null); });
}

// ═══════════════════════════════════════ MODAL HELPERS
function showModal(id) { var el = document.getElementById(id); if (el && typeof bootstrap !== 'undefined') bootstrap.Modal.getOrCreateInstance(el).show(); }
function hideModal(id) { var el = document.getElementById(id); if (el && typeof bootstrap !== 'undefined') { var m = bootstrap.Modal.getInstance(el); if (m) m.hide(); } }

// ═══════════════════════════════════════ TOAST
function showToast(msg, type) {
    type = type || 'success';
    var colors = { success:'#16a34a', error:'#dc2626', info:'#3b82f6' }, icons = { success:'bi-check-circle-fill', error:'bi-x-circle-fill', info:'bi-info-circle-fill' };
    var c = colors[type] || colors.info, ic = icons[type] || icons.info;
    var old = document.getElementById('etokToast'); if (old) old.parentNode.removeChild(old);
    var t = document.createElement('div'); t.id = 'etokToast';
    t.setAttribute('style', 'position:fixed;bottom:1.5rem;right:1.5rem;z-index:9999;background:#fff;border-left:4px solid ' + c + ';border-radius:10px;padding:.75rem 1.1rem;box-shadow:0 4px 20px rgba(0,0,0,0.15);display:flex;align-items:center;gap:.6rem;font-family:inherit;font-size:.85rem;font-weight:600;color:#2c1a00;max-width:340px;animation:slideInRight .25s ease;');
    t.innerHTML = '<i class="bi ' + ic + '" style="color:' + c + ';font-size:1rem;flex-shrink:0"></i><span>' + esc(msg) + '</span>';
    document.body.appendChild(t);
    setTimeout(function () { if (t.parentNode) t.parentNode.removeChild(t); }, 3500);
}
(function () {
    if (document.getElementById('etokToastStyle')) return;
    var s = document.createElement('style'); s.id = 'etokToastStyle';
    s.textContent = '@keyframes slideInRight{from{opacity:0;transform:translateX(30px)}to{opacity:1;transform:translateX(0)}}.detail-box{background:#fdf8f2;border:1px solid rgba(200,133,10,0.15);border-radius:9px;padding:.75rem 1rem;height:100%;margin-bottom:.25rem}';
    document.head.appendChild(s);
}());

// ═══════════════════════════════════════ UTILITIES
function findById(arr, key, id) { for (var i = 0; i < arr.length; i++) { if (arr[i][key] == id) return arr[i]; } return null; }
function esc(str) { if (str === null || str === undefined) return ''; return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;'); }
function setEl(id, val) { var el = document.getElementById(id); if (el) el.textContent = val; }
function capitalize(str) { if (!str) return ''; return str.charAt(0).toUpperCase() + str.slice(1); }
function fmtDate(d) { if (!d) return '—'; try { return new Date(d).toLocaleDateString('en-US', { month:'short', day:'numeric', year:'numeric' }); } catch(e) { return String(d); } }
function fmtTime(t) {
    if (!t) return '—';
    try {
        var s = String(t).trim();
 
        // ✅ CASE 1: Already has AM/PM — e.g. "1:00 PM", "9:00 AM" (VARCHAR column)
        if (/\b(AM|PM)\b/i.test(s)) {
            return s.replace(/\b(am|pm)\b/i, function(m){ return m.toUpperCase(); });
        }
 
        // ✅ CASE 2: MySQL TIME column — "04:00:00", "09:00:00", "13:00:00"
        // MySQL drops AM/PM: "4:00 PM" → "04:00:00"
        // Store hours 8AM–6PM only, so hours 1–5 MUST be PM
        var parts = s.split(':');
        var hr = parseInt(parts[0]);
        var mn = parts[1] || '00';
        if (hr >= 1 && hr <= 5) hr += 12;
 
        return (hr % 12 || 12) + ':' + mn + ' ' + (hr >= 12 ? 'PM' : 'AM');
    } catch (e) { return String(t); }
}
function fmtDateTime(dt) {
    if (!dt) return '—';
    try { return new Date(dt).toLocaleString('en-US', { month:'short', day:'numeric', year:'numeric', hour:'numeric', minute:'2-digit' }); }
    catch (e) { return String(dt); }
}
function fmtServiceMode(mode) {
    if (mode === null || mode === undefined || mode === '') return '<span style="color:var(--text-muted)">—</span>';
    var m = String(mode).toLowerCase();
    if (m === '1' || m === 'home_service' || m === 'home service') return '<span class="badge-approved" style="display:inline-flex;align-items:center;gap:4px;white-space:nowrap;"><i class="bi bi-house-fill"></i>Home Service</span>';
    if (m === '2' || m === 'store_service' || m === 'store service') return '<span class="badge-completed" style="display:inline-flex;align-items:center;gap:4px;white-space:nowrap;"><i class="bi bi-shop"></i>Store Service</span>';
    return esc(mode);
}
function roleColor(role) { var r = (role || '').toLowerCase(); if (r === 'admin') return '#F5A623'; if (r === 'staff') return '#3b82f6'; if (r === 'technician') return '#16a34a'; return '#9ca3af'; }