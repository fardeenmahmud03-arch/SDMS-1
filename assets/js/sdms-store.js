/* ==========================================================================
   SDMS Client-Side Relational Store (Mirrors sdms.sql for GitHub Pages UI)
   ========================================================================== */
(function (global) {
  'use strict';

  const DB_KEY = 'sdms_static_db_v1';
  const SESSION_KEY = 'sdms_static_session_v1';
  const FLASH_KEY = 'sdms_static_flash_v1';

  function createSeedData() {
    return {
      users: [
        { userid: 1, username: 'admin', name: 'System Admin', email: 'admin@sdms.local', contact: '01700000000', password: 'password' },
        { userid: 9, username: 'user1', name: 'Md. Rahim', email: 'rahim@example.com', contact: '01857102597', password: 'password' },
        { userid: 10, username: 'user2', name: 'Ayesha Siddiqua', email: 'ayesha@example.com', contact: null, password: 'password' },
        { userid: 11, username: 'user3', name: 'Tanvir Hossain', email: 'tanvir@example.com', contact: null, password: 'password' },
        { userid: 12, username: 'user4', name: 'Nasrin Akter', email: 'nasrin@example.com', contact: null, password: 'password' },
        { userid: 13, username: 'user5', name: 'Rafiq Islam', email: 'rafiq@example.com', contact: null, password: 'password' },
        { userid: 14, username: 'user6', name: 'Shahidul Alam', email: 'shahidul@example.com', contact: null, password: 'password' },
        { userid: 15, username: 'user7', name: 'Sumaiya Rahman', email: 'sumaiya@example.com', contact: null, password: 'password' },
        { userid: 16, username: 'user8', name: 'Ashikur Rahman', email: 'ashikur@example.com', contact: null, password: 'password' },
        { userid: 17, username: 'user9', name: 'Mehnaz Sultana', email: 'mehnaz@example.com', contact: '01700000009', password: 'password' },
        { userid: 18, username: 'user10', name: 'Jahirul Islam', email: 'jahirul@example.com', contact: null, password: 'password' },
        { userid: 22, username: 'sumaiya', name: 'mst.sumaiya aziz', email: 'sumaiya@gmail.com', contact: null, password: 'password' },
        { userid: 24, username: 'hridita', name: 'sanjida momotaz', email: 'sanjida.momotaz@gmail.com', contact: null, password: 'password' },
        { userid: 30, username: 'masud', name: null, email: null, contact: null, password: 'password' },
        { userid: 34, username: 'mahtab07', name: 'Mahtab Bin Kashem', email: 'mahtabbk7@gmail.com', contact: '01975602537', password: 'password' },
        { userid: 37, username: 'tushar', name: 'Tushar Dipu', email: 'tushar.basak@northsouth.edu', contact: '01857102597', password: 'password' },
        { userid: 40, username: 'pranto', name: 'kazi hasib', email: 'hasib@gmail.com', contact: '01825815770', password: 'password' },
        { userid: 44, username: 'hridita1', name: 'hridita red', email: 'hridired@gmail.com', contact: '0183616651', password: 'password' },
        { userid: 45, username: 'rafsat', name: 'rafsat wairan', email: 'wairanrafsat@gmail.com', contact: '01975602537', password: 'password' },
        { userid: 46, username: 'hrired', name: 'sanjida momotaj', email: 'sanjida.momotaz1@northsouth.edu', contact: '02223212354', password: 'password' }
      ],
      user_roles: [
        { role_id: 1, userid: 1, role: 'admin' },
        { role_id: 2, userid: 9, role: 'user' },
        { role_id: 3, userid: 10, role: 'user' },
        { role_id: 4, userid: 11, role: 'user' },
        { role_id: 5, userid: 12, role: 'user' },
        { role_id: 6, userid: 13, role: 'user' },
        { role_id: 7, userid: 14, role: 'user' },
        { role_id: 8, userid: 15, role: 'user' },
        { role_id: 9, userid: 16, role: 'user' },
        { role_id: 10, userid: 17, role: 'user' },
        { role_id: 11, userid: 18, role: 'user' },
        { role_id: 12, userid: 22, role: 'user' },
        { role_id: 13, userid: 24, role: 'user' },
        { role_id: 14, userid: 30, role: 'user' },
        { role_id: 15, userid: 34, role: 'admin' },
        { role_id: 16, userid: 37, role: 'user' },
        { role_id: 17, userid: 40, role: 'user' },
        { role_id: 18, userid: 44, role: 'user' },
        { role_id: 19, userid: 45, role: 'user' },
        { role_id: 20, userid: 46, role: 'user' }
      ],
      society: [
        { society_id: 1, society_name: 'Dhaka Residential Society' },
        { society_id: 2, society_name: 'Chittagong Hill Society' },
        { society_id: 3, society_name: 'Sylhet Urban Society' },
        { society_id: 4, society_name: 'Gazipur Green Society' },
        { society_id: 5, society_name: 'Comilla Central Society' },
        { society_id: 6, society_name: 'Khulna Eco Society' }
      ],
      buildings: [
        { building_id: 1, society_id: 1, building_name: 'Building A' },
        { building_id: 2, society_id: 1, building_name: 'Building B' },
        { building_id: 3, society_id: 2, building_name: 'Building C' },
        { building_id: 4, society_id: 3, building_name: 'Building D' },
        { building_id: 5, society_id: 1, building_name: 'Building E' },
        { building_id: 6, society_id: 2, building_name: 'Building F' },
        { building_id: 7, society_id: 3, building_name: 'Building G' }
      ],
      flats: [
        { flat_id: 1, flat_number: 'A1', building_id: 1 },
        { flat_id: 2, flat_number: 'A2', building_id: 1 },
        { flat_id: 3, flat_number: 'B1', building_id: 2 },
        { flat_id: 4, flat_number: 'C1', building_id: 3 },
        { flat_id: 5, flat_number: 'D1', building_id: 4 },
        { flat_id: 6, flat_number: 'D2', building_id: 4 },
        { flat_id: 7, flat_number: 'E1', building_id: 5 },
        { flat_id: 8, flat_number: 'E2', building_id: 5 },
        { flat_id: 9, flat_number: 'F1', building_id: 6 },
        { flat_id: 10, flat_number: 'G1', building_id: 7 },
        { flat_id: 11, flat_number: 'G2', building_id: 7 },
        { flat_id: 12, flat_number: 'G3', building_id: 7 }
      ],
      residents: [
        { resident_id: 101, userid: 9, name: 'Md. Rahim Alam', flat_id: 1, contact: '01700000001', email: 'rahim@example.com' },
        { resident_id: 102, userid: 10, name: 'Ayesha Siddiqua', flat_id: 2, contact: '01700000002', email: 'ayesha@example.com' },
        { resident_id: 103, userid: 11, name: 'Tanvir Hossain', flat_id: 3, contact: '01700000003', email: 'tanvir@example.com' },
        { resident_id: 105, userid: 13, name: 'Rafiq Islam', flat_id: 5, contact: '01700000005', email: 'rafiq@example.com' },
        { resident_id: 106, userid: 14, name: 'Shahidul Alam', flat_id: 6, contact: '01700000006', email: 'shahidul@example.com' },
        { resident_id: 107, userid: 15, name: 'Sumaiya Rahman', flat_id: 1, contact: '01700000007', email: 'sumaiya@example.com' },
        { resident_id: 109, userid: 17, name: 'Mehnaz Sultana', flat_id: 3, contact: '01700000009', email: 'mehnaz@example.com' },
        { resident_id: 110, userid: 18, name: 'Jahirul Islam', flat_id: 4, contact: '01700000010', email: 'jahirul@example.com' },
        { resident_id: 113, userid: 34, name: 'Mahtab Bin Kashem', flat_id: 5, contact: '01975602537', email: 'mahtabbk7@gmail.com' },
        { resident_id: 122, userid: 44, name: 'hridita red', flat_id: 4, contact: '01975602537', email: 'hriditared@gmail.com' },
        { resident_id: 123, userid: 45, name: 'rafsat wairan', flat_id: 3, contact: '01857102597', email: 'wairanrafsat@gmail.com' },
        { resident_id: 124, userid: 46, name: 'sanjida momotaz', flat_id: 4, contact: '02223212354', email: 'sanjida.momotaz1@northsouth.edu' },
        { resident_id: 125, userid: 40, name: 'kazi hasib', flat_id: 7, contact: '02223212354', email: 'pranto@gmail.com' },
        { resident_id: 126, userid: 37, name: 'tushar basak', flat_id: 1, contact: '01825815770', email: 'tushar.basak@northsouth.edu' }
      ],
      contacts: [
        { contact_id: 6, resident_id: 101, contact_name: 'Guardian of Rahim', phone: '01800000001' },
        { contact_id: 7, resident_id: 102, contact_name: 'Guardian of Ayesha', phone: '01800000002' },
        { contact_id: 8, resident_id: 103, contact_name: 'Guardian of Tanvir', phone: '01800000003' },
        { contact_id: 10, resident_id: 105, contact_name: 'Guardian of Rafiq', phone: '01800000005' },
        { contact_id: 16, resident_id: 106, contact_name: 'Guardian of Shahidul', phone: '01800000006' },
        { contact_id: 17, resident_id: 107, contact_name: 'Guardian of Sumaiya', phone: '01800000007' },
        { contact_id: 19, resident_id: 109, contact_name: 'Guardian of Mehnaz', phone: '01800000009' },
        { contact_id: 20, resident_id: 110, contact_name: 'Guardian of Jahirul', phone: '01800000010' }
      ],
      complaints: [
        { complaint_id: 6, resident_id: 101, complaint_details: 'Water leakage in bathroom', date_logged: '2026-10-04', status: 'Resolved' },
        { complaint_id: 7, resident_id: 102, complaint_details: 'Broken elevator', date_logged: '2026-10-05', status: 'Resolved' },
        { complaint_id: 8, resident_id: 103, complaint_details: 'Noise complaint from neighbors', date_logged: '2026-10-06', status: 'Resolved' },
        { complaint_id: 10, resident_id: 105, complaint_details: 'Street light broken', date_logged: '2026-10-08', status: 'Resolved' },
        { complaint_id: 11, resident_id: 106, complaint_details: 'AC malfunctioning in lobby', date_logged: '2026-10-11', status: 'Resolved' },
        { complaint_id: 12, resident_id: 107, complaint_details: 'Water supply disruption', date_logged: '2026-10-12', status: 'Resolved' },
        { complaint_id: 14, resident_id: 109, complaint_details: 'Street light issue near entrance', date_logged: '2026-10-14', status: 'Resolved' },
        { complaint_id: 15, resident_id: 110, complaint_details: 'Loud noises from rooftop', date_logged: '2026-10-15', status: 'Resolved' },
        { complaint_id: 17, resident_id: 101, complaint_details: 'My neighbor from a1 is very loud', date_logged: '2026-11-09', status: 'Pending' }
      ],
      payments: [
        { payment_id: 100, resident_id: 101, payment_name: 'Monthly Society Fee', payment_date: '2026-11-07', amount: 100.00, status: 'Paid' },
        { payment_id: 101, resident_id: 102, payment_name: 'Monthly Society Fee', payment_date: '2026-11-07', amount: 100.00, status: 'Pending' },
        { payment_id: 103, resident_id: 103, payment_name: 'Monthly Society Fee', payment_date: '2026-11-07', amount: 100.00, status: 'Pending' },
        { payment_id: 105, resident_id: 105, payment_name: 'Monthly Society Fee', payment_date: '2026-11-07', amount: 100.00, status: 'Pending' },
        { payment_id: 106, resident_id: 106, payment_name: 'Monthly Society Fee', payment_date: '2026-11-07', amount: 100.00, status: 'Pending' },
        { payment_id: 111, resident_id: 113, payment_name: 'Monthly Society Fee', payment_date: '2026-11-07', amount: 100.00, status: 'Paid' },
        { payment_id: 116, resident_id: 113, payment_name: 'Flat Rent', payment_date: '2026-11-06', amount: 12222.00, status: 'Pending' },
        { payment_id: 118, resident_id: 101, payment_name: 'Maintenance Charge', payment_date: '2026-11-10', amount: 100.00, status: 'Paid' },
        { payment_id: 119, resident_id: 102, payment_name: 'Maintenance Charge', payment_date: '2026-11-10', amount: 100.00, status: 'Pending' },
        { payment_id: 120, resident_id: 103, payment_name: 'Maintenance Charge', payment_date: '2026-11-10', amount: 100.00, status: 'Pending' },
        { payment_id: 130, resident_id: 101, payment_name: 'December Maintenance', payment_date: '2026-12-05', amount: 1500.00, status: 'Pending' },
        { payment_id: 146, resident_id: 122, payment_name: 'Rent', payment_date: '2026-11-12', amount: 450.00, status: 'Pending' },
        { payment_id: 147, resident_id: 123, payment_name: 'Society Fee', payment_date: '2026-11-12', amount: 100.00, status: 'Paid' },
        { payment_id: 148, resident_id: 124, payment_name: 'Maintenance Charge', payment_date: '2026-11-12', amount: 100.00, status: 'Paid' },
        { payment_id: 149, resident_id: 126, payment_name: 'Utility Bill', payment_date: '2026-12-10', amount: 100.00, status: 'Paid' }
      ],
      transactions: [
        { transaction_id: 1, payment_id: 100, transaction_date: '2026-11-07', method: 'bKash' },
        { transaction_id: 2, payment_id: 111, transaction_date: '2026-11-07', method: 'Cash' },
        { transaction_id: 3, payment_id: 118, transaction_date: '2026-11-10', method: 'Nagad' },
        { transaction_id: 4, payment_id: 147, transaction_date: '2026-11-12', method: 'Bank Transfer' },
        { transaction_id: 5, payment_id: 148, transaction_date: '2026-11-12', method: 'bKash' },
        { transaction_id: 6, payment_id: 149, transaction_date: '2026-12-10', method: 'Card' }
      ],
      facilities: [
        { facility_id: 1, facility_name: 'Community Hall' },
        { facility_id: 2, facility_name: 'Swimming Pool' },
        { facility_id: 3, facility_name: 'Gymnasium' },
        { facility_id: 4, facility_name: 'Tennis Court' },
        { facility_id: 5, facility_name: 'Basketball Court' },
        { facility_id: 6, facility_name: 'Library' },
        { facility_id: 7, facility_name: 'Rooftop Garden' }
      ],
      bookings: [
        { booking_id: 11, resident_id: 101, facility_id: 1, booking_date: '2026-10-20', status: 'Accepted' },
        { booking_id: 12, resident_id: 102, facility_id: 2, booking_date: '2026-10-25', status: 'Rejected' },
        { booking_id: 13, resident_id: 103, facility_id: 3, booking_date: '2026-10-30', status: 'Cancelled' },
        { booking_id: 15, resident_id: 105, facility_id: 4, booking_date: '2026-11-09', status: 'Accepted' },
        { booking_id: 21, resident_id: 101, facility_id: 4, booking_date: '2026-12-12', status: 'Pending' },
        { booking_id: 22, resident_id: 101, facility_id: 6, booking_date: '2026-12-18', status: 'Pending' },
        { booking_id: 33, resident_id: 113, facility_id: 4, booking_date: '2026-11-05', status: 'Accepted' },
        { booking_id: 36, resident_id: 123, facility_id: 4, booking_date: '2026-11-13', status: 'Accepted' },
        { booking_id: 37, resident_id: 124, facility_id: 3, booking_date: '2026-11-11', status: 'Accepted' },
        { booking_id: 38, resident_id: 101, facility_id: 3, booking_date: '2026-12-03', status: 'Accepted' },
        { booking_id: 39, resident_id: 126, facility_id: 4, booking_date: '2026-11-20', status: 'Accepted' }
      ],
      events: [
        { event_id: 1, society_id: 1, event_name: 'Independence Day Celebration', event_date: '2026-03-26' },
        { event_id: 2, society_id: 2, event_name: 'Eid Gathering', event_date: '2026-03-21' },
        { event_id: 3, society_id: 3, event_name: 'Pohela Boishakh Festival', event_date: '2026-04-14' },
        { event_id: 4, society_id: 1, event_name: 'Community Clean-up', event_date: '2026-12-05' },
        { event_id: 5, society_id: 2, event_name: 'Winter Picnic', event_date: '2026-12-15' },
        { event_id: 6, society_id: 3, event_name: 'Blood Donation Drive', event_date: '2026-12-20' }
      ],
      staff: [
        { staff_id: 1, building_id: 1, name: 'Kamrul Islam', role: 'Security Guard' },
        { staff_id: 2, building_id: 2, name: 'Marium Begum', role: 'Cleaner' },
        { staff_id: 3, building_id: 3, name: 'Abul Kalam', role: 'Electrician' },
        { staff_id: 4, building_id: 4, name: 'Salma Khan', role: 'Gardener' },
        { staff_id: 5, building_id: 5, name: 'Rubel Ahmed', role: 'Plumber' },
        { staff_id: 6, building_id: 6, name: 'Lamia Khatun', role: 'Gardener' },
        { staff_id: 7, building_id: 7, name: 'Sakib Ali', role: 'Electrician' }
      ],
      security_logs: [
        { log_id: 6, resident_id: 101, entry_time: '2026-11-30 08:00:00', exit_time: null },
        { log_id: 7, resident_id: 102, entry_time: '2026-11-30 09:00:00', exit_time: '2026-11-30 14:15:00' },
        { log_id: 8, resident_id: 103, entry_time: '2026-11-29 10:00:00', exit_time: '2026-11-29 20:00:00' },
        { log_id: 10, resident_id: 105, entry_time: '2026-11-29 06:00:00', exit_time: '2026-11-29 16:00:00' }
      ],
      notifications: [
        { notification_id: 1, user_id: 1, message: 'Welcome to SDMS Admin Panel. 2 pending facility booking requests await review.', created_at: '2026-11-30 09:00:00', status: 'unread' },
        { notification_id: 2, user_id: 34, message: 'Monthly maintenance invoices generated for November.', created_at: '2026-11-25 10:15:00', status: 'read' },
        { notification_id: 8, user_id: 9, message: 'New invoice: December Maintenance (BDT 1500), due 2026-12-05.', created_at: '2026-11-28 11:41:45', status: 'unread' },
        { notification_id: 9, user_id: 9, message: 'Your Gymnasium booking on 2026-12-03 is now Accepted.', created_at: '2026-11-27 14:20:00', status: 'read' },
        { notification_id: 10, user_id: 10, message: 'You have a pending maintenance payment of BDT 100.', created_at: '2026-11-25 11:41:45', status: 'unread' },
        { notification_id: 11, user_id: 11, message: 'You have a pending maintenance payment of BDT 100.', created_at: '2026-11-25 11:41:45', status: 'unread' }
      ],
      otps: []
    };
  }

  function loadDb() {
    try {
      const raw = localStorage.getItem(DB_KEY);
      if (raw) return JSON.parse(raw);
    } catch (_) {}
    const seed = createSeedData();
    saveDb(seed);
    return seed;
  }

  function saveDb(db) {
    localStorage.setItem(DB_KEY, JSON.stringify(db));
  }

  function resetDemoData() {
    const seed = createSeedData();
    saveDb(seed);
    localStorage.removeItem(SESSION_KEY);
    setFlash('info', 'Demo database reset to initial sdms.sql state.');
    return seed;
  }

  function nextId(rows, field) {
    if (!rows.length) return 1;
    return Math.max(...rows.map(r => Number(r[field]) || 0)) + 1;
  }

  function todayStr(offsetDays = 0) {
    const d = new Date();
    d.setDate(d.getDate() + offsetDays);
    return d.toISOString().slice(0, 10);
  }

  function nowDateTime() {
    const d = new Date();
    const pad = n => String(n).padStart(2, '0');
    return `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())} ${pad(d.getHours())}:${pad(d.getMinutes())}:${pad(d.getSeconds())}`;
  }

  function setFlash(type, msg) {
    localStorage.setItem(FLASH_KEY, JSON.stringify({ type, msg }));
  }

  function popFlash() {
    try {
      const raw = localStorage.getItem(FLASH_KEY);
      if (!raw) return null;
      localStorage.removeItem(FLASH_KEY);
      return JSON.parse(raw);
    } catch (_) {
      return null;
    }
  }

  function getSession() {
    try {
      const raw = localStorage.getItem(SESSION_KEY);
      return raw ? JSON.parse(raw) : null;
    } catch (_) {
      return null;
    }
  }

  function setSession(user, role) {
    const session = {
      userid: user.userid,
      username: user.username,
      name: user.name || user.username,
      role: role || 'user'
    };
    localStorage.setItem(SESSION_KEY, JSON.stringify(session));
    return session;
  }

  function logout(redirectPath = 'login.html') {
    localStorage.removeItem(SESSION_KEY);
    window.location.href = redirectPath;
  }

  function getUserRole(db, userid) {
    const r = db.user_roles.find(ur => ur.userid === userid);
    return r ? r.role : 'user';
  }

  function notifyUser(db, userId, message) {
    db.notifications.push({
      notification_id: nextId(db.notifications, 'notification_id'),
      user_id: Number(userId),
      message: String(message).slice(0, 250),
      created_at: nowDateTime(),
      status: 'unread'
    });
  }

  function login(identifier, password) {
    const db = loadDb();
    const q = String(identifier || '').trim().toLowerCase();
    const user = db.users.find(
      u => u.username.toLowerCase() === q || (u.email && u.email.toLowerCase() === q)
    );
    if (!user || user.password !== password) {
      return { ok: false, error: 'Invalid username/email or password.' };
    }
    const role = getUserRole(db, user.userid);
    const session = setSession(user, role);
    return { ok: true, session };
  }

  function quickLogin(username) {
    const db = loadDb();
    const user = db.users.find(u => u.username === username);
    if (!user) return { ok: false, error: 'Demo user not found.' };
    const role = getUserRole(db, user.userid);
    const session = setSession(user, role);
    return { ok: true, session };
  }

  function registerUser({ username, name, email, contact, password, flatId }) {
    const db = loadDb();
    username = String(username || '').trim();
    name = String(name || '').trim();
    email = String(email || '').trim();
    contact = String(contact || '').trim();
    flatId = Number(flatId || 0);

    if (!username || !name || !email || String(password || '').length < 4) {
      return { ok: false, error: 'Please fill in all required fields (password min 4 chars).' };
    }
    const dup = db.users.find(
      u => u.username.toLowerCase() === username.toLowerCase() || (u.email && u.email.toLowerCase() === email.toLowerCase())
    );
    if (dup) {
      return { ok: false, error: 'Registration failed: Username or email already exists.' };
    }

    const newUserId = nextId(db.users, 'userid');
    db.users.push({
      userid: newUserId,
      username,
      name,
      email,
      contact: contact || null,
      password
    });
    db.user_roles.push({
      role_id: nextId(db.user_roles, 'role_id'),
      userid: newUserId,
      role: 'user'
    });

    if (flatId > 0) {
      db.residents.push({
        resident_id: nextId(db.residents, 'resident_id'),
        userid: newUserId,
        name,
        flat_id: flatId,
        contact: contact || null,
        email
      });
      notifyUser(db, newUserId, 'Welcome to SDMS! Your resident profile is active.');
    }

    db.user_roles
      .filter(ur => ur.role === 'admin')
      .forEach(ur => notifyUser(db, ur.userid, `New user registered: ${name} (${username}).`));

    saveDb(db);
    setFlash('success', 'Account created successfully! Please sign in.');
    return { ok: true };
  }

  function requestOtp(identifier) {
    const db = loadDb();
    const q = String(identifier || '').trim().toLowerCase();
    const user = db.users.find(
      u => u.username.toLowerCase() === q || (u.email && u.email.toLowerCase() === q)
    );
    if (!user) return { ok: false, error: 'No user found with that username or email.' };
    const code = String(Math.floor(100000 + Math.random() * 900000));
    db.otps.push({
      otp_id: nextId(db.otps, 'otp_id'),
      userid: user.userid,
      otp_code: code,
      expires_at: Date.now() + 15 * 60 * 1000,
      is_used: 0
    });
    saveDb(db);
    return { ok: true, username: user.username, code };
  }

  function verifyOtp(identifier, code, newPassword) {
    const db = loadDb();
    const q = String(identifier || '').trim().toLowerCase();
    const user = db.users.find(
      u => u.username.toLowerCase() === q || (u.email && u.email.toLowerCase() === q)
    );
    if (!user) return { ok: false, error: 'Invalid/expired OTP or password too short (min 4 chars).' };
    const otp = [...db.otps]
      .reverse()
      .find(o => o.userid === user.userid && o.otp_code === String(code).trim() && o.is_used === 0 && o.expires_at >= Date.now());
    if (!otp || String(newPassword || '').length < 4) {
      return { ok: false, error: 'Invalid/expired OTP or password too short (min 4 chars).' };
    }
    user.password = newPassword;
    otp.is_used = 1;
    saveDb(db);
    setFlash('success', 'Password reset using OTP! You may now sign in.');
    return { ok: true };
  }

  function requireAdmin(basePath = '../') {
    const s = getSession();
    if (!s) {
      window.location.href = `${basePath}login.html`;
      return null;
    }
    if (s.role !== 'admin') {
      window.location.href = `${basePath}resident/dashboard.html`;
      return null;
    }
    return s;
  }

  function requireResident(basePath = '../') {
    const s = getSession();
    if (!s) {
      window.location.href = `${basePath}login.html`;
      return null;
    }
    if (s.role === 'admin') {
      window.location.href = `${basePath}admin/dashboard.html`;
      return null;
    }
    return s;
  }

  // Enrich helpers
  function flatMeta(db, flatId) {
    const flat = db.flats.find(f => f.flat_id === flatId);
    if (!flat) return { flat_number: '-', building_name: '-', building_id: 0, society_name: '-', society_id: 0 };
    const bld = db.buildings.find(b => b.building_id === flat.building_id) || {};
    const soc = db.society.find(s => s.society_id === bld.society_id) || {};
    return {
      flat_number: flat.flat_number,
      building_id: bld.building_id || 0,
      building_name: bld.building_name || '-',
      society_id: soc.society_id || 0,
      society_name: soc.society_name || '-'
    };
  }

  function getUnreadNotificationCount(userid) {
    const db = loadDb();
    return db.notifications.filter(n => n.user_id === userid && n.status === 'unread').length;
  }

  // Public flat options for registration
  function getAllFlatOptions() {
    const db = loadDb();
    return db.flats
      .map(f => ({ flat_id: f.flat_id, ...flatMeta(db, f.flat_id) }))
      .sort((a, b) =>
        a.society_name.localeCompare(b.society_name) ||
        a.building_name.localeCompare(b.building_name) ||
        a.flat_number.localeCompare(b.flat_number)
      );
  }

  // Admin queries & mutations
  function getAdminDashboard() {
    const db = loadDb();
    const pendingAmount = db.payments.filter(p => p.status === 'Pending').reduce((s, p) => s + Number(p.amount), 0);
    const collectedAmount = db.payments.filter(p => p.status === 'Paid').reduce((s, p) => s + Number(p.amount), 0);
    const stats = {
      residents: db.residents.length,
      flats: db.flats.length,
      pending_amount: pendingAmount,
      collected_amount: collectedAmount,
      open_complaints: db.complaints.filter(c => c.status === 'Pending').length,
      pending_bookings: db.bookings.filter(b => b.status === 'Pending').length,
      inside_now: db.security_logs.filter(l => !l.exit_time).length
    };
    const recentPayments = [...db.payments]
      .sort((a, b) => b.payment_id - a.payment_id)
      .slice(0, 6)
      .map(p => {
        const r = db.residents.find(x => x.resident_id === p.resident_id) || {};
        const fm = flatMeta(db, r.flat_id);
        return { ...p, resident_name: r.name || 'Unknown', flat_number: fm.flat_number };
      });
    const recentBookings = [...db.bookings]
      .sort((a, b) => b.booking_id - a.booking_id)
      .slice(0, 6)
      .map(bk => {
        const r = db.residents.find(x => x.resident_id === bk.resident_id) || {};
        const fc = db.facilities.find(x => x.facility_id === bk.facility_id) || {};
        return { ...bk, resident_name: r.name || 'Unknown', facility_name: fc.facility_name || '-' };
      });
    return { stats, recentPayments, recentBookings };
  }

  function getPropertiesData() {
    const db = loadDb();
    const societies = [...db.society].sort((a, b) => a.society_id - b.society_id);
    const buildings = db.buildings.map(b => {
      const s = db.society.find(x => x.society_id === b.society_id) || {};
      return { ...b, society_name: s.society_name || '-' };
    });
    const flats = db.flats
      .map(f => ({
        ...f,
        ...flatMeta(db, f.flat_id),
        resident_count: db.residents.filter(r => r.flat_id === f.flat_id).length
      }))
      .sort((a, b) =>
        a.society_name.localeCompare(b.society_name) ||
        a.building_name.localeCompare(b.building_name) ||
        a.flat_number.localeCompare(b.flat_number)
      );
    return { societies, buildings, flats };
  }

  function addSociety(societyName) {
    const db = loadDb();
    const name = String(societyName || '').trim();
    if (!name) return { ok: false, error: 'Society name is required.' };
    if (db.society.some(s => s.society_name.toLowerCase() === name.toLowerCase())) {
      return { ok: false, error: 'Error: Duplicate society name.' };
    }
    db.society.push({ society_id: nextId(db.society, 'society_id'), society_name: name });
    saveDb(db);
    setFlash('success', 'Society added.');
    return { ok: true };
  }

  function addBuilding(societyId, buildingName) {
    const db = loadDb();
    const sid = Number(societyId);
    const name = String(buildingName || '').trim();
    if (!name || !sid) return { ok: false, error: 'Building name is required.' };
    if (db.buildings.some(b => b.society_id === sid && b.building_name.toLowerCase() === name.toLowerCase())) {
      return { ok: false, error: 'Error: Duplicate building in this society.' };
    }
    db.buildings.push({ building_id: nextId(db.buildings, 'building_id'), society_id: sid, building_name: name });
    saveDb(db);
    setFlash('success', 'Building added.');
    return { ok: true };
  }

  function addFlat(buildingId, flatNumber) {
    const db = loadDb();
    const bid = Number(buildingId);
    const num = String(flatNumber || '').trim();
    if (!num || !bid) return { ok: false, error: 'Flat number is required.' };
    if (db.flats.some(f => f.building_id === bid && f.flat_number.toLowerCase() === num.toLowerCase())) {
      return { ok: false, error: 'Error: Duplicate flat number in this building.' };
    }
    db.flats.push({ flat_id: nextId(db.flats, 'flat_id'), flat_number: num, building_id: bid });
    saveDb(db);
    setFlash('success', 'Flat added.');
    return { ok: true };
  }

  function getAccountsAndResidents() {
    const db = loadDb();
    const users = db.users
      .map(u => {
        const role = getUserRole(db, u.userid);
        const res = db.residents.find(r => r.userid === u.userid);
        const fm = res ? flatMeta(db, res.flat_id) : null;
        return {
          ...u,
          role,
          resident_id: res ? res.resident_id : null,
          flat_id: res ? res.flat_id : null,
          flat_number: fm ? fm.flat_number : null,
          building_name: fm ? fm.building_name : null,
          society_name: fm ? fm.society_name : null
        };
      })
      .sort((a, b) => a.userid - b.userid);
    return { users, flats: getAllFlatOptions() };
  }

  function assignResident({ userid, flatId, name, contact, email }) {
    const db = loadDb();
    userid = Number(userid);
    flatId = Number(flatId);
    name = String(name || '').trim();
    contact = String(contact || '').trim() || null;
    email = String(email || '').trim() || null;
    const existing = db.residents.find(r => r.userid === userid);
    if (existing) {
      existing.name = name;
      existing.flat_id = flatId;
      existing.contact = contact;
      existing.email = email;
    } else {
      db.residents.push({
        resident_id: nextId(db.residents, 'resident_id'),
        userid,
        name,
        flat_id: flatId,
        contact,
        email
      });
    }
    notifyUser(db, userid, 'Your resident flat assignment has been updated by Admin.');
    saveDb(db);
    setFlash('success', 'Resident profile saved.');
    return { ok: true };
  }

  function toggleUserRole(userid, newRole) {
    const db = loadDb();
    userid = Number(userid);
    const roleVal = newRole === 'admin' ? 'admin' : 'user';
    const existing = db.user_roles.find(ur => ur.userid === userid);
    if (existing) existing.role = roleVal;
    else db.user_roles.push({ role_id: nextId(db.user_roles, 'role_id'), userid, role: roleVal });
    const session = getSession();
    if (session && session.userid === userid) {
      session.role = roleVal;
      localStorage.setItem(SESSION_KEY, JSON.stringify(session));
    }
    saveDb(db);
    setFlash('success', `Role updated to ${roleVal}.`);
  }

  function getStaffData() {
    const db = loadDb();
    const buildings = db.buildings
      .map(b => {
        const s = db.society.find(x => x.society_id === b.society_id) || {};
        return { ...b, society_name: s.society_name || '-' };
      })
      .sort((a, b) => a.society_name.localeCompare(b.society_name) || a.building_name.localeCompare(b.building_name));
    const staffList = [...db.staff]
      .sort((a, b) => b.staff_id - a.staff_id)
      .map(st => {
        const b = buildings.find(x => x.building_id === st.building_id) || {};
        return { ...st, building_name: b.building_name || '-', society_name: b.society_name || '-' };
      });
    return { buildings, staffList };
  }

  function addStaff(buildingId, name, role) {
    const db = loadDb();
    db.staff.push({
      staff_id: nextId(db.staff, 'staff_id'),
      building_id: Number(buildingId),
      name: String(name || '').trim(),
      role: String(role || '').trim()
    });
    saveDb(db);
    setFlash('success', 'Staff member added.');
  }

  function deleteStaff(staffId) {
    const db = loadDb();
    db.staff = db.staff.filter(s => s.staff_id !== Number(staffId));
    saveDb(db);
    setFlash('success', 'Staff member removed.');
  }

  function getResidentSelectList() {
    const db = loadDb();
    return [...db.residents]
      .sort((a, b) => a.name.localeCompare(b.name))
      .map(r => ({
        resident_id: r.resident_id,
        name: r.name,
        flat_number: flatMeta(db, r.flat_id).flat_number
      }));
  }

  function getAdminPaymentsData() {
    const db = loadDb();
    const payments = [...db.payments]
      .sort((a, b) => b.payment_id - a.payment_id)
      .map(p => {
        const r = db.residents.find(x => x.resident_id === p.resident_id) || {};
        const fm = flatMeta(db, r.flat_id);
        const txn = db.transactions.find(t => t.payment_id === p.payment_id);
        return {
          ...p,
          resident_name: r.name || 'Unknown',
          flat_number: fm.flat_number,
          transaction_id: txn ? txn.transaction_id : null,
          transaction_date: txn ? txn.transaction_date : null,
          method: txn ? txn.method : null
        };
      });
    return { residents: getResidentSelectList(), payments };
  }

  function createInvoice({ target, residentId, paymentName, paymentDate, amount }) {
    const db = loadDb();
    const amt = Number(amount);
    const title = String(paymentName || '').trim();
    if (!(amt > 0) || !title) return;
    if (target === 'all') {
      db.residents.forEach(r => {
        db.payments.push({
          payment_id: nextId(db.payments, 'payment_id'),
          resident_id: r.resident_id,
          payment_name: title,
          payment_date: paymentDate,
          amount: amt,
          status: 'Pending'
        });
        notifyUser(db, r.userid, `New invoice: ${title} (BDT ${amt}), due ${paymentDate}.`);
      });
      setFlash('success', `Invoice issued to all ${db.residents.length} residents.`);
    } else {
      const r = db.residents.find(x => x.resident_id === Number(residentId));
      if (r) {
        db.payments.push({
          payment_id: nextId(db.payments, 'payment_id'),
          resident_id: r.resident_id,
          payment_name: title,
          payment_date: paymentDate,
          amount: amt,
          status: 'Pending'
        });
        notifyUser(db, r.userid, `New invoice: ${title} (BDT ${amt}), due ${paymentDate}.`);
        setFlash('success', 'Invoice created.');
      }
    }
    saveDb(db);
  }

  function markPaymentPaid(paymentId, method = 'Cash') {
    const db = loadDb();
    const p = db.payments.find(x => x.payment_id === Number(paymentId));
    if (!p) return;
    p.status = 'Paid';
    db.transactions.push({
      transaction_id: nextId(db.transactions, 'transaction_id'),
      payment_id: p.payment_id,
      transaction_date: todayStr(),
      method: method || 'Cash'
    });
    saveDb(db);
    setFlash('success', `Payment #${p.payment_id} marked Paid & transaction logged.`);
  }

  function getAdminBookingsData() {
    const db = loadDb();
    const order = { Pending: 1, Accepted: 2, Rejected: 3, Cancelled: 4 };
    const bookings = [...db.bookings]
      .sort((a, b) => (order[a.status] || 9) - (order[b.status] || 9) || b.booking_date.localeCompare(a.booking_date))
      .map(bk => {
        const r = db.residents.find(x => x.resident_id === bk.resident_id) || {};
        const fm = flatMeta(db, r.flat_id);
        const fc = db.facilities.find(x => x.facility_id === bk.facility_id) || {};
        return {
          ...bk,
          resident_name: r.name || 'Unknown',
          flat_number: fm.flat_number,
          facility_name: fc.facility_name || '-'
        };
      });
    return { facilities: [...db.facilities], bookings };
  }

  function addFacility(facilityName) {
    const db = loadDb();
    const name = String(facilityName || '').trim();
    if (!name) return;
    if (db.facilities.some(f => f.facility_name.toLowerCase() === name.toLowerCase())) {
      setFlash('danger', 'Facility already exists.');
      return;
    }
    db.facilities.push({ facility_id: nextId(db.facilities, 'facility_id'), facility_name: name });
    saveDb(db);
    setFlash('success', 'Facility added.');
  }

  function updateBookingStatus(bookingId, status) {
    const db = loadDb();
    const bk = db.bookings.find(x => x.booking_id === Number(bookingId));
    if (!bk) return;
    if (status === 'Accepted') {
      const conflict = db.bookings.some(
        x => x.facility_id === bk.facility_id && x.booking_date === bk.booking_date && x.status === 'Accepted' && x.booking_id !== bk.booking_id
      );
      if (conflict) {
        setFlash('danger', `Conflict: Another booking is already Accepted for this facility on ${bk.booking_date}.`);
        return;
      }
    }
    bk.status = status;
    const r = db.residents.find(x => x.resident_id === bk.resident_id);
    const fc = db.facilities.find(x => x.facility_id === bk.facility_id);
    if (r) {
      notifyUser(db, r.userid, `Your ${fc ? fc.facility_name : 'Facility'} booking on ${bk.booking_date} is now ${status}.`);
    }
    saveDb(db);
    setFlash('success', `Booking #${bk.booking_id} updated to ${status}.`);
  }

  function getAdminComplaints() {
    const db = loadDb();
    const order = { Pending: 1, Resolved: 2 };
    return [...db.complaints]
      .sort((a, b) => (order[a.status] || 9) - (order[b.status] || 9) || b.date_logged.localeCompare(a.date_logged))
      .map(c => {
        const r = db.residents.find(x => x.resident_id === c.resident_id) || {};
        const fm = flatMeta(db, r.flat_id);
        return { ...c, resident_name: r.name || 'Unknown', flat_number: fm.flat_number, building_name: fm.building_name };
      });
  }

  function resolveComplaint(complaintId) {
    const db = loadDb();
    const c = db.complaints.find(x => x.complaint_id === Number(complaintId));
    if (!c) return;
    c.status = 'Resolved';
    const r = db.residents.find(x => x.resident_id === c.resident_id);
    if (r) notifyUser(db, r.userid, `Your complaint #${c.complaint_id} has been marked Resolved by Admin.`);
    saveDb(db);
    setFlash('success', `Complaint #${c.complaint_id} marked Resolved.`);
  }

  function getEventsData() {
    const db = loadDb();
    const societies = [...db.society].sort((a, b) => a.society_name.localeCompare(b.society_name));
    const events = [...db.events]
      .sort((a, b) => b.event_date.localeCompare(a.event_date))
      .map(ev => {
        const s = db.society.find(x => x.society_id === ev.society_id) || {};
        return { ...ev, society_name: s.society_name || '-' };
      });
    return { societies, events };
  }

  function addEvent(societyId, eventName, eventDate) {
    const db = loadDb();
    db.events.push({
      event_id: nextId(db.events, 'event_id'),
      society_id: Number(societyId),
      event_name: String(eventName || '').trim(),
      event_date: eventDate
    });
    saveDb(db);
    setFlash('success', 'Society event scheduled.');
  }

  function deleteEvent(eventId) {
    const db = loadDb();
    db.events = db.events.filter(e => e.event_id !== Number(eventId));
    saveDb(db);
    setFlash('success', 'Event removed.');
  }

  function getSecurityData() {
    const db = loadDb();
    const logs = [...db.security_logs]
      .sort((a, b) => b.log_id - a.log_id)
      .map(l => {
        const r = db.residents.find(x => x.resident_id === l.resident_id) || {};
        const fm = flatMeta(db, r.flat_id);
        return { ...l, resident_name: r.name || 'Unknown', flat_number: fm.flat_number, building_name: fm.building_name };
      });
    return { residents: getResidentSelectList(), logs };
  }

  function logGateEntry(residentId) {
    const db = loadDb();
    db.security_logs.push({
      log_id: nextId(db.security_logs, 'log_id'),
      resident_id: Number(residentId),
      entry_time: nowDateTime(),
      exit_time: null
    });
    saveDb(db);
    setFlash('success', 'Gate entry recorded.');
  }

  function logGateExit(logId) {
    const db = loadDb();
    const l = db.security_logs.find(x => x.log_id === Number(logId) && !x.exit_time);
    if (l) {
      l.exit_time = nowDateTime();
      saveDb(db);
      setFlash('success', 'Gate exit timestamp recorded.');
    }
  }

  function getNotificationsForUser(userid) {
    const db = loadDb();
    return [...db.notifications]
      .filter(n => n.user_id === Number(userid))
      .sort((a, b) => b.created_at.localeCompare(a.created_at) || b.notification_id - a.notification_id);
  }

  function markAllNotificationsRead(userid) {
    const db = loadDb();
    db.notifications.forEach(n => {
      if (n.user_id === Number(userid)) n.status = 'read';
    });
    saveDb(db);
    setFlash('success', 'All notifications marked as read.');
  }

  function broadcastNotification(message) {
    const db = loadDb();
    const msg = String(message || '').trim();
    if (!msg) return;
    db.users.forEach(u => notifyUser(db, u.userid, msg));
    saveDb(db);
    setFlash('success', 'Broadcast sent to all users.');
  }

  // Resident panel queries & mutations
  function getCurrentResidentRecord(db, userid) {
    const res = db.residents.find(r => r.userid === Number(userid));
    if (!res) return null;
    return { ...res, ...flatMeta(db, res.flat_id) };
  }

  function getResidentDashboard(userid) {
    const db = loadDb();
    const resident = getCurrentResidentRecord(db, userid);
    if (!resident) return { resident: null };
    const resId = resident.resident_id;
    const dueTotal = db.payments
      .filter(p => p.resident_id === resId && p.status === 'Pending')
      .reduce((s, p) => s + Number(p.amount), 0);
    const bookingCount = db.bookings.filter(b => b.resident_id === resId && (b.status === 'Pending' || b.status === 'Accepted')).length;
    const complaintCount = db.complaints.filter(c => c.resident_id === resId && c.status === 'Pending').length;
    const events = db.events
      .filter(ev => ev.society_id === resident.society_id)
      .sort((a, b) => a.event_date.localeCompare(b.event_date));
    const logs = [...db.security_logs]
      .filter(l => l.resident_id === resId)
      .sort((a, b) => b.log_id - a.log_id)
      .slice(0, 5);
    return { resident, dueTotal, bookingCount, complaintCount, events, logs };
  }

  function getResidentPayments(userid) {
    const db = loadDb();
    const res = db.residents.find(r => r.userid === Number(userid));
    if (!res) return [];
    const order = { Pending: 1, Paid: 2 };
    return db.payments
      .filter(p => p.resident_id === res.resident_id)
      .sort((a, b) => (order[a.status] || 9) - (order[b.status] || 9) || a.payment_date.localeCompare(b.payment_date))
      .map(p => {
        const txn = db.transactions.find(t => t.payment_id === p.payment_id);
        return {
          ...p,
          transaction_id: txn ? txn.transaction_id : null,
          transaction_date: txn ? txn.transaction_date : null,
          method: txn ? txn.method : null
        };
      });
  }

  function payResidentInvoice(userid, paymentId, method) {
    const db = loadDb();
    const res = db.residents.find(r => r.userid === Number(userid));
    if (!res) return;
    const p = db.payments.find(x => x.payment_id === Number(paymentId) && x.resident_id === res.resident_id && x.status === 'Pending');
    if (!p) return;
    p.status = 'Paid';
    db.transactions.push({
      transaction_id: nextId(db.transactions, 'transaction_id'),
      payment_id: p.payment_id,
      transaction_date: todayStr(),
      method: method || 'bKash'
    });
    notifyUser(db, userid, `Payment confirmed: ${p.payment_name} (BDT ${p.amount}) via ${method}.`);
    saveDb(db);
    setFlash('success', 'Payment successful! Transaction receipt generated.');
  }

  function getResidentBookingsData(userid) {
    const db = loadDb();
    const res = db.residents.find(r => r.userid === Number(userid));
    const facilities = [...db.facilities].sort((a, b) => a.facility_name.localeCompare(b.facility_name));
    const myBookings = res
      ? [...db.bookings]
          .filter(bk => bk.resident_id === res.resident_id)
          .sort((a, b) => b.booking_id - a.booking_id)
          .map(bk => {
            const fc = db.facilities.find(f => f.facility_id === bk.facility_id) || {};
            return { ...bk, facility_name: fc.facility_name || '-' };
          })
      : [];
    return { resident: res, facilities, myBookings };
  }

  function requestBooking(userid, facilityId, bookingDate) {
    const db = loadDb();
    const res = db.residents.find(r => r.userid === Number(userid));
    if (!res) {
      setFlash('danger', 'No resident flat profile assigned yet.');
      return;
    }
    const fid = Number(facilityId);
    const conflict = db.bookings.some(b => b.facility_id === fid && b.booking_date === bookingDate && b.status === 'Accepted');
    if (conflict) {
      setFlash('danger', `That facility is already booked and Accepted for ${bookingDate}. Pick another date.`);
      return;
    }
    db.bookings.push({
      booking_id: nextId(db.bookings, 'booking_id'),
      resident_id: res.resident_id,
      facility_id: fid,
      booking_date: bookingDate,
      status: 'Pending'
    });
    db.user_roles
      .filter(ur => ur.role === 'admin')
      .forEach(ur => notifyUser(db, ur.userid, `New facility booking request from ${res.name} for ${bookingDate}.`));
    saveDb(db);
    setFlash('success', 'Booking request submitted (Status: Pending).');
  }

  function cancelResidentBooking(userid, bookingId) {
    const db = loadDb();
    const res = db.residents.find(r => r.userid === Number(userid));
    if (!res) return;
    const bk = db.bookings.find(b => b.booking_id === Number(bookingId) && b.resident_id === res.resident_id && b.status === 'Pending');
    if (bk) {
      bk.status = 'Cancelled';
      saveDb(db);
      setFlash('success', 'Pending booking cancelled.');
    }
  }

  function getResidentComplaints(userid) {
    const db = loadDb();
    const res = db.residents.find(r => r.userid === Number(userid));
    if (!res) return { resident: null, complaints: [] };
    const complaints = [...db.complaints]
      .filter(c => c.resident_id === res.resident_id)
      .sort((a, b) => b.complaint_id - a.complaint_id);
    return { resident: res, complaints };
  }

  function submitComplaint(userid, details) {
    const db = loadDb();
    const res = db.residents.find(r => r.userid === Number(userid));
    const txt = String(details || '').trim();
    if (!res || !txt) return;
    db.complaints.push({
      complaint_id: nextId(db.complaints, 'complaint_id'),
      resident_id: res.resident_id,
      complaint_details: txt,
      date_logged: todayStr(),
      status: 'Pending'
    });
    db.user_roles
      .filter(ur => ur.role === 'admin')
      .forEach(ur => notifyUser(db, ur.userid, `New complaint logged by ${res.name}.`));
    saveDb(db);
    setFlash('success', 'Complaint submitted to Society Management.');
  }

  function getResidentEventsAndStaff() {
    const db = loadDb();
    const events = [...db.events]
      .sort((a, b) => a.event_date.localeCompare(b.event_date))
      .map(ev => {
        const s = db.society.find(x => x.society_id === ev.society_id) || {};
        return { ...ev, society_name: s.society_name || '-' };
      });
    const staff = db.staff
      .map(st => {
        const b = db.buildings.find(x => x.building_id === st.building_id) || {};
        const s = db.society.find(x => x.society_id === b.society_id) || {};
        return { ...st, building_name: b.building_name || '-', society_name: s.society_name || '-' };
      })
      .sort((a, b) => a.society_name.localeCompare(b.society_name) || a.building_name.localeCompare(b.building_name));
    return { events, staff };
  }

  function getResidentProfileData(userid) {
    const db = loadDb();
    const resident = getCurrentResidentRecord(db, userid);
    if (!resident) return { resident: null, contacts: [] };
    const contacts = [...db.contacts]
      .filter(c => c.resident_id === resident.resident_id)
      .sort((a, b) => b.contact_id - a.contact_id);
    return { resident, contacts };
  }

  function updateResidentProfile(userid, { name, contact, email }) {
    const db = loadDb();
    const res = db.residents.find(r => r.userid === Number(userid));
    const user = db.users.find(u => u.userid === Number(userid));
    if (!res || !user) return;
    res.name = String(name || '').trim();
    res.contact = String(contact || '').trim() || null;
    res.email = String(email || '').trim() || null;
    user.name = res.name;
    user.contact = res.contact;
    user.email = res.email;
    const session = getSession();
    if (session && session.userid === user.userid) {
      session.name = res.name;
      localStorage.setItem(SESSION_KEY, JSON.stringify(session));
    }
    saveDb(db);
    setFlash('success', 'Profile updated across user & resident records.');
  }

  function addContact(userid, contactName, phone) {
    const db = loadDb();
    const res = db.residents.find(r => r.userid === Number(userid));
    if (!res) return;
    db.contacts.push({
      contact_id: nextId(db.contacts, 'contact_id'),
      resident_id: res.resident_id,
      contact_name: String(contactName || '').trim(),
      phone: String(phone || '').trim()
    });
    saveDb(db);
    setFlash('success', 'Emergency / guardian contact added.');
  }

  function deleteContact(userid, contactId) {
    const db = loadDb();
    const res = db.residents.find(r => r.userid === Number(userid));
    if (!res) return;
    db.contacts = db.contacts.filter(c => !(c.contact_id === Number(contactId) && c.resident_id === res.resident_id));
    saveDb(db);
    setFlash('success', 'Contact removed.');
  }

  global.SDMSStore = {
    todayStr,
    resetDemoData,
    setFlash,
    popFlash,
    getSession,
    logout,
    login,
    quickLogin,
    registerUser,
    requestOtp,
    verifyOtp,
    requireAdmin,
    requireResident,
    getUnreadNotificationCount,
    getAllFlatOptions,
    getAdminDashboard,
    getPropertiesData,
    addSociety,
    addBuilding,
    addFlat,
    getAccountsAndResidents,
    assignResident,
    toggleUserRole,
    getStaffData,
    addStaff,
    deleteStaff,
    getAdminPaymentsData,
    createInvoice,
    markPaymentPaid,
    getAdminBookingsData,
    addFacility,
    updateBookingStatus,
    getAdminComplaints,
    resolveComplaint,
    getEventsData,
    addEvent,
    deleteEvent,
    getSecurityData,
    logGateEntry,
    logGateExit,
    getNotificationsForUser,
    markAllNotificationsRead,
    broadcastNotification,
    getResidentDashboard,
    getResidentPayments,
    payResidentInvoice,
    getResidentBookingsData,
    requestBooking,
    cancelResidentBooking,
    getResidentComplaints,
    submitComplaint,
    getResidentEventsAndStaff,
    getResidentProfileData,
    updateResidentProfile,
    addContact,
    deleteContact
  };
})(window);
