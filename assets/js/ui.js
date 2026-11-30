/* ==========================================================================
   SDMS Shared UI Shell & Formatting Helpers
   ========================================================================== */
(function (global) {
  'use strict';

  function esc(val) {
    return String(val ?? '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  function badgeClass(status) {
    switch (String(status || '').toLowerCase()) {
      case 'paid':
      case 'resolved':
      case 'accepted':
      case 'read':
      case 'admin':
        return 'badge-success';
      case 'pending':
      case 'unread':
      case 'user':
        return 'badge-warning';
      case 'rejected':
      case 'cancelled':
        return 'badge-danger';
      default:
        return 'badge-neutral';
    }
  }

  function fmtMoney(num) {
    return '৳' + Number(num || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
  }

  function renderFlashHtml(flash) {
    if (!flash) return '';
    return `<div class="alert alert-${esc(flash.type)}">${esc(flash.msg)}</div>`;
  }

  function bindTableSearch() {
    document.querySelectorAll('[data-table-search]').forEach(input => {
      const target = document.querySelector(input.dataset.tableSearch);
      if (!target) return;
      input.addEventListener('input', () => {
        const q = input.value.toLowerCase().trim();
        target.querySelectorAll('tbody tr').forEach(tr => {
          tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
        });
      });
    });
  }

  function mountShell({ title, subtitle, activePage, role }) {
    const session = role === 'admin' ? SDMSStore.requireAdmin('../') : SDMSStore.requireResident('../');
    if (!session) return null;

    document.title = `${title} — SDMS`;
    const unreadCount = SDMSStore.getUnreadNotificationCount(session.userid);
    const flash = SDMSStore.popFlash();

    const adminNav = `
      <div class="nav-section-label">Overview</div>
      <a class="nav-link ${activePage === 'dashboard' ? 'active' : ''}" href="dashboard.html">Dashboard</a>
      <a class="nav-link ${activePage === 'notifications' ? 'active' : ''}" href="notifications.html">
        <span>Notifications</span>
        ${unreadCount > 0 ? `<span class="badge badge-warning">${unreadCount}</span>` : ''}
      </a>

      <div class="nav-section-label">Property & People</div>
      <a class="nav-link ${activePage === 'properties' ? 'active' : ''}" href="properties.html">Societies, Buildings & Flats</a>
      <a class="nav-link ${activePage === 'residents' ? 'active' : ''}" href="residents.html">Residents & Roles</a>
      <a class="nav-link ${activePage === 'staff' ? 'active' : ''}" href="staff.html">Building Staff</a>

      <div class="nav-section-label">Finance & Operations</div>
      <a class="nav-link ${activePage === 'payments' ? 'active' : ''}" href="payments.html">Payments & Transactions</a>
      <a class="nav-link ${activePage === 'bookings' ? 'active' : ''}" href="bookings.html">Facilities & Bookings</a>
      <a class="nav-link ${activePage === 'complaints' ? 'active' : ''}" href="complaints.html">Complaints</a>
      <a class="nav-link ${activePage === 'events' ? 'active' : ''}" href="events.html">Society Events</a>
      <a class="nav-link ${activePage === 'security' ? 'active' : ''}" href="security.html">Security Gate Logs</a>
    `;

    const residentNav = `
      <div class="nav-section-label">Resident Menu</div>
      <a class="nav-link ${activePage === 'dashboard' ? 'active' : ''}" href="dashboard.html">My Dashboard</a>
      <a class="nav-link ${activePage === 'payments' ? 'active' : ''}" href="payments.html">My Bills & Payments</a>
      <a class="nav-link ${activePage === 'bookings' ? 'active' : ''}" href="bookings.html">Facility Bookings</a>
      <a class="nav-link ${activePage === 'complaints' ? 'active' : ''}" href="complaints.html">My Complaints</a>
      <a class="nav-link ${activePage === 'events' ? 'active' : ''}" href="events.html">Society Events & Staff</a>
      <a class="nav-link ${activePage === 'profile' ? 'active' : ''}" href="profile.html">Profile & Emergency Contacts</a>
      <a class="nav-link ${activePage === 'notifications' ? 'active' : ''}" href="notifications.html">
        <span>Notifications</span>
        ${unreadCount > 0 ? `<span class="badge badge-warning">${unreadCount}</span>` : ''}
      </a>
    `;

    const shell = document.getElementById('appShell');
    shell.className = 'app-shell';
    shell.innerHTML = `
      <aside class="sidebar">
        <div class="brand">
          <div class="brand-icon">S</div>
          <div>
            <div>SDMS</div>
            <div style="font-size:0.72rem;color:var(--text-muted);font-weight:500;">${esc(session.role.toUpperCase())} PANEL</div>
          </div>
        </div>
        <nav class="sidebar-nav">
          ${session.role === 'admin' ? adminNav : residentNav}
        </nav>
        <div style="border-top:1px solid var(--border);padding-top:1rem;margin-top:1rem;">
          <div style="font-size:0.86rem;font-weight:700;">${esc(session.name)}</div>
          <div style="font-size:0.78rem;color:var(--text-muted);margin-bottom:0.65rem;">@${esc(session.username)}</div>
          <button id="signOutBtn" type="button" class="btn btn-secondary btn-sm" style="width:100%;margin-bottom:0.45rem;">Sign Out</button>
          <button id="resetDemoBtn" type="button" class="btn btn-secondary btn-sm" style="width:100%;font-size:0.76rem;color:var(--text-muted);">Reset Demo Data</button>
        </div>
      </aside>
      <main class="main-area">
        <div class="topbar">
          <div>
            <h1>${esc(title)}</h1>
            <p>${esc(subtitle)}</p>
          </div>
          <div style="display:flex;gap:0.5rem;flex-wrap:wrap;">
            <a href="../index.html" class="btn btn-secondary btn-sm">Public Home</a>
          </div>
        </div>
        <div id="flashZone">${renderFlashHtml(flash)}</div>
        <div id="pageContent"></div>
      </main>
    `;

    document.getElementById('signOutBtn').addEventListener('click', () => SDMSStore.logout('../login.html'));
    document.getElementById('resetDemoBtn').addEventListener('click', () => {
      if (confirm('Reset all demo data back to the initial sdms.sql dataset?')) {
        SDMSStore.resetDemoData();
        window.location.href = '../login.html';
      }
    });

    return {
      session,
      content: document.getElementById('pageContent'),
      flashZone: document.getElementById('flashZone')
    };
  }

  global.SDMSUI = {
    esc,
    badgeClass,
    fmtMoney,
    renderFlashHtml,
    bindTableSearch,
    mountShell
  };
})(window);
