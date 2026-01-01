<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SlotBot Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/dark.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <style>
        /* --- 1. MOTION ENGINE (The "Alive" Feel) --- */
        
        /* Smooth Fade In */
        .fade-in { animation: fadeInUp 0.5s cubic-bezier(0.2, 0.8, 0.2, 1) forwards; opacity: 0; transform: translateY(15px); }
        @keyframes fadeInUp { to { opacity: 1; transform: translateY(0); } }

        /* Staggered Delays (Cascading effect) */
        .delay-100 { animation-delay: 100ms; }
        .delay-200 { animation-delay: 200ms; }
        .delay-300 { animation-delay: 300ms; }

        /* Background Breathing Animation (Ken Burns Effect) */
        @keyframes breathe { 
            0% { transform: scale(1); } 
            100% { transform: scale(1.1); } 
        }
        .bg-animate { animation: breathe 20s infinite alternate ease-in-out; }

        /* --- 2. GLASS MATERIAL --- */
        .glass {
            background: rgba(20, 20, 30, 0.7); /* Darker tint for contrast */
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.3);
        }
        .sidebar-glass {
            background: rgba(10, 10, 15, 0.85);
            backdrop-filter: blur(20px);
            border-right: 1px solid rgba(255, 255, 255, 0.05);
        }

        /* --- 3. UI TWEAKS --- */
        .sidebar { transition: width 0.4s cubic-bezier(0.25, 1, 0.5, 1); }
        .sidebar-text { transition: opacity 0.2s; white-space: nowrap; }
        .sidebar-closed .sidebar-text { opacity: 0; pointer-events: none; display: none; }
        .sidebar-closed { width: 80px; }
        .sidebar-open { width: 260px; }
        .sidebar-closed #profile-btn { padding-left: 0; padding-right: 0; justify-content: center; }

        /* Calendar Overrides */
        .flatpickr-calendar { background: #1f2937 !important; border: 1px solid #374151 !important; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.5) !important; }
        .flatpickr-day.selected { background: #6366f1 !important; border-color: #6366f1 !important; }
        .flatpickr-confirm-btn { background-color: #6366f1; color: white; padding: 10px; width: 100%; border: none; font-weight: bold; cursor: pointer; margin-top: 5px; }
        .flatpickr-confirm-btn:hover { background-color: #4f46e5; }
    </style>
</head>
<body class="bg-gray-950 text-white font-sans antialiased h-screen flex overflow-hidden selection:bg-indigo-500 selection:text-white">

    <div class="fixed top-0 left-0 w-full h-full overflow-hidden -z-10 bg-black">
        <div class="absolute inset-0 bg-cover bg-center bg-no-repeat bg-animate opacity-60" 
             style="background-image: url('https://images.unsplash.com/photo-1598488035139-bdbb2231ce04?q=80&w=2070&auto=format&fit=crop');">
        </div>
        <div class="absolute inset-0 bg-gradient-to-t from-gray-950 via-gray-950/80 to-gray-900/60"></div>
    </div>

    <div id="auth-screen" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm">
        <div class="w-full max-w-md glass p-8 rounded-2xl shadow-2xl fade-in">
            <h1 class="text-4xl font-extrabold text-center mb-2 text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-cyan-400">SlotBot 🤖</h1>
            <p class="text-center text-gray-400 mb-8 text-sm tracking-wide">STUDIO BOOKING OS</p>

            <div id="login-form">
                <div id="login-error" class="hidden mb-4 p-3 bg-red-500/10 border border-red-500/50 rounded-lg text-red-300 text-sm text-center"></div>
                <input type="email" id="l-email" placeholder="Email Address" class="w-full p-3 mb-4 bg-gray-900/50 rounded-lg border border-gray-600 text-white placeholder-gray-500 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none transition" value="sriyut@example.com">
                <input type="password" id="l-password" placeholder="Password" class="w-full p-3 mb-6 bg-gray-900/50 rounded-lg border border-gray-600 text-white placeholder-gray-500 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none transition" value="password123">
                <button onclick="login()" title="Sign in" class="w-full bg-gradient-to-r from-indigo-600 to-blue-600 hover:from-indigo-500 hover:to-blue-500 text-white font-bold py-3 rounded-lg shadow-lg shadow-indigo-500/20 transition-all hover:scale-[1.02]">Login</button>
                <p class="text-center text-sm text-gray-400 mt-4">New here? <button onclick="toggleAuth('register')" class="text-indigo-400 hover:text-indigo-300 font-medium transition">Create Account</button></p>
            </div>

            <div id="register-form" class="hidden">
                <div id="reg-error" class="hidden mb-4 p-3 bg-red-500/10 border border-red-500/50 rounded-lg text-red-300 text-sm text-center"></div>
                <input type="text" id="r-name" placeholder="Full Name" class="w-full p-3 mb-4 bg-gray-900/50 rounded-lg border border-gray-600 text-white placeholder-gray-500 focus:border-indigo-500 outline-none transition">
                <input type="email" id="r-email" placeholder="Email Address" class="w-full p-3 mb-4 bg-gray-900/50 rounded-lg border border-gray-600 text-white placeholder-gray-500 focus:border-indigo-500 outline-none transition">
                <input type="password" id="r-password" placeholder="Password" class="w-full p-3 mb-6 bg-gray-900/50 rounded-lg border border-gray-600 text-white placeholder-gray-500 focus:border-indigo-500 outline-none transition">
                <button onclick="register()" title="Sign up" class="w-full bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white font-bold py-3 rounded-lg shadow-lg shadow-emerald-500/20 transition-all hover:scale-[1.02]">Register</button>
                <p class="text-center text-sm text-gray-400 mt-4">Have an account? <button onclick="toggleAuth('login')" class="text-indigo-400 hover:text-indigo-300 font-medium transition">Login</button></p>
            </div>
        </div>
    </div>

    <div id="dashboard-screen" class="flex w-full hidden">
        
        <aside id="sidebar" class="sidebar sidebar-open sidebar-glass flex flex-col justify-between z-40 relative shadow-2xl">
            <div>
                <div id="profile-btn" onclick="switchTab('profile')" title="View Profile" class="p-6 border-b border-gray-700/50 flex items-center gap-4 cursor-pointer hover:bg-white/5 transition duration-300 group">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-lg font-bold shrink-0 shadow-lg group-hover:scale-110 transition">
                        <span id="avatar-initial">U</span>
                    </div>
                    <div class="sidebar-text">
                        <h3 class="font-bold text-white truncate group-hover:text-indigo-300 transition" id="sidebar-name">User</h3>
                        <p class="text-xs text-gray-400" id="sidebar-role">Member</p>
                    </div>
                </div>

                <nav class="p-4 space-y-2">
                    <button onclick="switchTab('booking')" title="Book Slot" class="w-full flex items-center gap-4 p-3 text-gray-400 hover:bg-white/5 hover:text-white rounded-xl transition-all duration-300 group">
                        <i data-lucide="calendar-plus" class="group-hover:text-indigo-400 transition"></i> <span class="sidebar-text font-medium">Book Slot</span>
                    </button>
                    <button onclick="switchTab('my-bookings')" title="My Bookings" class="w-full flex items-center gap-4 p-3 text-gray-400 hover:bg-white/5 hover:text-white rounded-xl transition-all duration-300 group">
                        <i data-lucide="list" class="group-hover:text-indigo-400 transition"></i> <span class="sidebar-text font-medium">My Bookings</span>
                    </button>
                    <button id="admin-tab-btn" onclick="switchTab('admin')" title="Admin Panel" class="hidden w-full flex items-center gap-4 p-3 text-red-400 hover:bg-red-500/10 hover:text-red-300 rounded-xl transition-all duration-300 border border-transparent hover:border-red-500/20">
                        <i data-lucide="shield-alert"></i> <span class="sidebar-text font-bold">Admin Panel</span>
                    </button>
                </nav>
            </div>

            <div class="p-4 border-t border-gray-700/50">
                <button onclick="toggleSidebar()" title="Collapse" class="w-full flex items-center gap-4 p-3 text-gray-400 hover:text-white mb-2 transition">
                    <i data-lucide="panel-left"></i> <span class="sidebar-text text-sm">Collapse</span>
                </button>
                <button onclick="logout()" title="Logout" class="w-full flex items-center gap-4 p-3 bg-red-500/10 text-red-400 hover:bg-red-500/20 rounded-xl transition duration-300 border border-transparent hover:border-red-500/30">
                    <i data-lucide="log-out"></i> <span class="sidebar-text font-medium">Logout</span>
                </button>
            </div>
        </aside>

        <main class="flex-1 overflow-y-auto p-8 relative scroll-smooth">
            
            <div id="view-booking" class="max-w-xl mx-auto fade-in">
                <h2 class="text-3xl font-bold mb-8 flex items-center gap-3 text-transparent bg-clip-text bg-gradient-to-r from-white to-gray-400">
                    <i data-lucide="calendar-plus" class="text-indigo-400"></i> New Booking
                </h2>
                <div class="glass p-8 rounded-2xl shadow-xl border border-gray-700/50">
                    <div id="booking-message" class="hidden mb-6 p-4 rounded-xl text-sm text-center font-medium shadow-inner"></div>
                    
                    <label class="block text-indigo-300 text-xs uppercase font-bold mb-2 tracking-wider">Start Time (9 AM - 9 PM)</label>
                    <input type="text" id="start" class="w-full p-4 mb-6 bg-gray-900/50 rounded-xl border border-gray-600 text-white focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none transition" placeholder="Select Start...">
                    
                    <label class="block text-indigo-300 text-xs uppercase font-bold mb-2 tracking-wider">End Time (9 AM - 9 PM)</label>
                    <input type="text" id="end" class="w-full p-4 mb-8 bg-gray-900/50 rounded-xl border border-gray-600 text-white focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none transition" placeholder="Select End...">
                    
                    <button onclick="checkAndBook()" title="Confirm Booking" class="w-full bg-gradient-to-r from-indigo-600 to-indigo-500 hover:from-indigo-500 hover:to-indigo-400 text-white font-bold py-4 rounded-xl shadow-lg shadow-indigo-500/30 transition-all hover:scale-[1.02] flex justify-center items-center gap-2">
                        <span>+</span> Confirm Booking
                    </button>
                </div>
            </div>

            <div id="view-my-bookings" class="hidden max-w-5xl mx-auto fade-in">
                <h2 class="text-3xl font-bold mb-8 flex items-center gap-3 text-transparent bg-clip-text bg-gradient-to-r from-white to-gray-400">
                    <i data-lucide="list" class="text-indigo-400"></i> My Bookings
                </h2>
                <div class="glass rounded-2xl overflow-hidden shadow-xl border border-gray-700/50">
                    <table class="w-full text-left">
                        <thead class="bg-gray-800/50 text-gray-400 text-xs uppercase tracking-wider border-b border-gray-700/50">
                            <tr><th class="p-6 font-semibold">Start</th><th class="p-6 font-semibold">End</th><th class="p-6 font-semibold">Status</th><th class="p-6 text-right font-semibold">Action</th></tr>
                        </thead>
                        <tbody id="my-bookings-list" class="divide-y divide-gray-700/30 text-sm"></tbody>
                    </table>
                    <div id="no-bookings" class="hidden p-12 text-center text-gray-500">You have no upcoming bookings.</div>
                </div>
            </div>

            <div id="view-admin" class="hidden max-w-6xl mx-auto fade-in">
                <h2 class="text-3xl font-bold mb-8 flex items-center gap-3 text-red-400">
                    <i data-lucide="shield-alert"></i> Admin Command
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div onclick="showAdminUsers()" class="glass p-6 rounded-2xl cursor-pointer hover:bg-white/5 transition-all hover:-translate-y-1 hover:border-indigo-500/50 border border-transparent group delay-100 fade-in">
                        <h3 class="text-gray-400 text-xs uppercase font-bold tracking-widest group-hover:text-white transition">Total Users</h3>
                        <p class="text-4xl font-extrabold text-white mt-3" id="stat-users">-</p>
                    </div>
                    <div onclick="showAdminBookings('all')" class="glass p-6 rounded-2xl cursor-pointer hover:bg-white/5 transition-all hover:-translate-y-1 hover:border-indigo-500/50 border border-transparent group delay-200 fade-in">
                        <h3 class="text-gray-400 text-xs uppercase font-bold tracking-widest group-hover:text-white transition">Total Bookings</h3>
                        <p class="text-4xl font-extrabold text-indigo-400 mt-3 shadow-indigo-500/50" id="stat-bookings">-</p>
                    </div>
                    <div onclick="showAdminBookings('upcoming')" class="glass p-6 rounded-2xl cursor-pointer hover:bg-white/5 transition-all hover:-translate-y-1 hover:border-green-500/50 border border-transparent group delay-300 fade-in">
                        <h3 class="text-gray-400 text-xs uppercase font-bold tracking-widest group-hover:text-white transition">Active Upcoming</h3>
                        <p class="text-4xl font-extrabold text-green-400 mt-3" id="stat-active">-</p>
                    </div>
                </div>

                <div id="admin-bookings-container" class="glass rounded-2xl overflow-hidden shadow-2xl border border-gray-700/50 delay-100 fade-in">
                    <div class="p-5 bg-gray-800/30 border-b border-gray-700/50 font-bold text-gray-300 flex justify-between items-center">
                        <span id="admin-table-title">System Bookings</span>
                        <span class="text-xs font-normal text-gray-500 flex items-center gap-3 px-3 py-1 bg-gray-900/50 rounded-full border border-gray-700">
                            <span>✅ Done</span> <span>🔥 Active</span> <span>⏳ Pending</span>
                        </span>
                    </div>
                    <table class="w-full text-left">
                        <thead class="bg-gray-800/50 text-gray-400 text-xs uppercase tracking-wider border-b border-gray-700/50">
                            <tr><th class="p-5">User</th><th class="p-5">Start</th><th class="p-5">End</th><th class="p-5 text-center">Status</th><th class="p-5 text-right">Action</th></tr>
                        </thead>
                        <tbody id="admin-bookings-list" class="divide-y divide-gray-700/30 text-sm"></tbody>
                    </table>
                </div>

                <div id="admin-users-container" class="hidden glass rounded-2xl overflow-hidden shadow-2xl border border-gray-700/50">
                    <div class="p-5 bg-gray-800/30 border-b border-gray-700/50 font-bold text-gray-300">Registered Users</div>
                    <table class="w-full text-left">
                        <thead class="bg-gray-800/50 text-gray-400 text-xs uppercase tracking-wider border-b border-gray-700/50">
                            <tr><th class="p-5">ID</th><th class="p-5">Name</th><th class="p-5">Email</th><th class="p-5">Role</th><th class="p-5">Joined</th></tr>
                        </thead>
                        <tbody id="admin-users-list" class="divide-y divide-gray-700/30 text-sm"></tbody>
                    </table>
                </div>
            </div>

            <div id="view-profile" class="hidden max-w-xl mx-auto fade-in">
                <h2 class="text-3xl font-bold mb-8 flex items-center gap-3 text-transparent bg-clip-text bg-gradient-to-r from-white to-gray-400">
                    <i data-lucide="user-cog" class="text-indigo-400"></i> Profile Settings
                </h2>
                <div class="glass p-8 rounded-2xl shadow-xl border border-gray-700/50">
                    <div id="profile-message" class="hidden mb-6 p-4 rounded-xl text-sm text-center font-medium shadow-inner"></div>
                    
                    <label class="block text-indigo-300 text-xs uppercase font-bold mb-2 tracking-wider">Full Name</label>
                    <input type="text" id="p-name" class="w-full p-4 mb-6 bg-gray-900/50 rounded-xl border border-gray-600 text-white focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none transition">
                    
                    <label class="block text-indigo-300 text-xs uppercase font-bold mb-2 tracking-wider">Email Address</label>
                    <input type="email" id="p-email" class="w-full p-4 mb-6 bg-gray-900/50 rounded-xl border border-gray-600 text-white focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none transition">
                    
                    <div class="my-6 border-t border-gray-700/50"></div>
                    <p class="text-xs text-gray-500 mb-4">Leave password blank if you don't want to change it.</p>

                    <label class="block text-indigo-300 text-xs uppercase font-bold mb-2 tracking-wider">New Password</label>
                    <input type="password" id="p-password" class="w-full p-4 mb-6 bg-gray-900/50 rounded-xl border border-gray-600 text-white focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none transition" placeholder="********">
                    
                    <label class="block text-indigo-300 text-xs uppercase font-bold mb-2 tracking-wider">Confirm Password</label>
                    <input type="password" id="p-password_confirmation" class="w-full p-4 mb-8 bg-gray-900/50 rounded-xl border border-gray-600 text-white focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none transition" placeholder="********">

                    <button onclick="updateProfile()" title="Save Changes" class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white font-bold py-4 rounded-xl shadow-lg shadow-indigo-500/30 transition-all hover:scale-[1.02]">Save Changes</button>
                </div>
            </div>

        </main>
    </div>

    <script>
        lucide.createIcons();
        let token = localStorage.getItem('api_token');
        let userName = localStorage.getItem('user_name') || 'User';
        let isAdmin = localStorage.getItem('is_admin') === 'true'; 
        let bookedSlots = [];
        let allAdminBookings = []; 

        if (token) { initDashboard(); }

        // --- SIDEBAR & NAV ---
        function toggleSidebar() { const sb = document.getElementById('sidebar'); sb.classList.toggle('sidebar-open'); sb.classList.toggle('sidebar-closed'); }

        async function switchTab(tabId) {
            ['booking', 'my-bookings', 'admin', 'profile'].forEach(id => {
                const el = document.getElementById('view-'+id);
                el.classList.add('hidden');
                el.classList.remove('fade-in'); 
            });
            const active = document.getElementById('view-' + tabId);
            active.classList.remove('hidden');
            void active.offsetWidth; // Trigger reflow to restart animation
            active.classList.add('fade-in');

            if (tabId === 'my-bookings') loadMyBookings();
            if (tabId === 'admin') loadAdminStats(); 
            if (tabId === 'profile') loadProfileData(); 
        }

        async function initDashboard() {
            document.getElementById('auth-screen').classList.add('hidden');
            document.getElementById('dashboard-screen').classList.remove('hidden');
            document.getElementById('sidebar-name').innerText = userName;
            document.getElementById('avatar-initial').innerText = userName.charAt(0).toUpperCase();
            if (isAdmin) {
                document.getElementById('admin-tab-btn').classList.remove('hidden');
                document.getElementById('sidebar-role').innerText = "Administrator";
                document.getElementById('sidebar-role').classList.add('text-red-400', 'font-bold');
            }
            try {
                const res = await fetch('/api/bookings');
                const data = await res.json();
                bookedSlots = data.map(b => ({ from: b.start, to: b.end }));
                initFlatpickr();
            } catch (e) {}
        }

        // --- PROFILE LOGIC ---
        async function loadProfileData() {
            try {
                const res = await fetch('/api/user', { headers: { 'Authorization': `Bearer ${token}` } });
                const user = await res.json();
                document.getElementById('p-name').value = user.name;
                document.getElementById('p-email').value = user.email;
            } catch (e) { console.error(e); }
        }

        async function updateProfile() {
            const name = document.getElementById('p-name').value;
            const email = document.getElementById('p-email').value;
            const password = document.getElementById('p-password').value;
            const password_confirmation = document.getElementById('p-password_confirmation').value;
            const msg = document.getElementById('profile-message');

            try {
                const res = await fetch('/api/profile', {
                    method: 'PUT',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'Authorization': `Bearer ${token}` },
                    body: JSON.stringify({ name, email, password, password_confirmation })
                });
                const data = await res.json();
                if (res.ok) {
                    showMsg(msg, "✅ Profile Updated!", "emerald");
                    localStorage.setItem('user_name', name);
                    document.getElementById('sidebar-name').innerText = name;
                    document.getElementById('avatar-initial').innerText = name.charAt(0).toUpperCase();
                } else {
                    showMsg(msg, `❌ ${data.message || 'Error'}`, "red");
                }
            } catch (e) { showMsg(msg, "❌ System Error", "red"); }
        }

        // --- ADMIN LOGIC ---
        async function loadAdminStats() {
            try {
                const statRes = await fetch('/api/admin/stats', { headers: { 'Authorization': `Bearer ${token}` } });
                const stats = await statRes.json();
                document.getElementById('stat-users').innerText = stats.total_users;
                document.getElementById('stat-bookings').innerText = stats.total_bookings;
                document.getElementById('stat-active').innerText = stats.active_bookings;
                showAdminBookings('all');
            } catch (e) { console.error(e); }
        }

        async function showAdminBookings(filterType) {
            document.getElementById('admin-bookings-container').classList.remove('hidden');
            document.getElementById('admin-users-container').classList.add('hidden');
            const list = document.getElementById('admin-bookings-list');
            list.innerHTML = '<tr><td colspan="5" class="p-6 text-center text-gray-500">Scanning Database...</td></tr>';
            document.getElementById('admin-table-title').innerText = filterType === 'upcoming' ? "Active Upcoming Bookings" : "All System Bookings";

            try {
                const res = await fetch('/api/admin/bookings', { headers: { 'Authorization': `Bearer ${token}` } });
                allAdminBookings = await res.json();
                let displayData = allAdminBookings;
                if (filterType === 'upcoming') { displayData = allAdminBookings.filter(b => new Date(b.start_time) > new Date()); }
                list.innerHTML = '';
                if(displayData.length === 0) { list.innerHTML = '<tr><td colspan="5" class="p-8 text-center text-gray-500">No bookings found in this category.</td></tr>'; return; }

                displayData.forEach(b => {
                    const opts = { month: 'short', day: 'numeric', hour: 'numeric', minute: '2-digit', hour12: true };
                    const start = new Date(b.start_time).toLocaleString('en-US', opts);
                    const end = new Date(b.end_time).toLocaleString('en-US', opts);
                    const now = new Date();
                    
                    // --- UPDATED STATUS LOGIC (EMOJIS ONLY) ---
                    let statusIcon = '';
                    if (new Date(b.end_time) < now) { 
                        statusIcon = '<span class="text-xl" title="Done">✅</span>'; 
                    } else if (new Date(b.start_time) > now) { 
                        statusIcon = '<span class="text-xl" title="Pending">⏳</span>'; 
                    } else { 
                        statusIcon = '<span class="text-xl animate-pulse" title="Active">🔥</span>'; 
                    }

                    list.innerHTML += `
                        <tr class="hover:bg-gray-700/20 transition group border-b border-gray-700/30 last:border-0">
                            <td class="p-5 font-bold text-white flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-gray-700 to-gray-800 border border-gray-600 flex items-center justify-center text-xs shadow-lg group-hover:scale-110 transition">${b.user.name.charAt(0)}</div>${b.user.name}
                            </td>
                            <td class="p-5 text-gray-400 font-mono text-xs">${start}</td>
                            <td class="p-5 text-gray-400 font-mono text-xs">${end}</td>
                            <td class="p-5 text-center">${statusIcon}</td>
                            <td class="p-5 text-right">
                                <button onclick="adminDelete(${b.id})" title="Delete" class="text-gray-500 hover:text-red-400 transition hover:bg-red-500/10 p-2 rounded"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
                            </td>
                        </tr>`;
                });
                lucide.createIcons();
            } catch (e) { console.error(e); }
        }

        async function showAdminUsers() {
            document.getElementById('admin-bookings-container').classList.add('hidden');
            document.getElementById('admin-users-container').classList.remove('hidden');
            const list = document.getElementById('admin-users-list');
            list.innerHTML = '<tr><td colspan="5" class="p-6 text-center">Loading Users...</td></tr>';
            try {
                const res = await fetch('/api/admin/users', { headers: { 'Authorization': `Bearer ${token}` } });
                const users = await res.json();
                list.innerHTML = '';
                users.forEach(u => {
                    const role = (u.is_admin) ? '<span class="text-red-400 font-bold text-xs bg-red-900/20 px-2 py-1 rounded border border-red-500/20">ADMIN</span>' : '<span class="text-gray-500 text-xs bg-gray-800 px-2 py-1 rounded">MEMBER</span>';
                    list.innerHTML += `
                        <tr class="hover:bg-gray-700/20 transition border-b border-gray-700/30 last:border-0">
                            <td class="p-5 text-gray-500 font-mono">#${u.id}</td>
                            <td class="p-5 font-bold text-white">${u.name}</td>
                            <td class="p-5 text-gray-400">${u.email}</td>
                            <td class="p-5">${role}</td>
                            <td class="p-5 text-gray-500 text-xs">${new Date(u.created_at).toLocaleDateString()}</td>
                        </tr>`;
                });
            } catch(e) { list.innerHTML = '<tr><td colspan="5" class="p-4 text-center text-red-400">Error fetching users</td></tr>'; }
        }

        async function adminDelete(id) { if(!confirm("⚠️ Permanent Delete? This cannot be undone.")) return; await fetch(`/api/admin/bookings/${id}`, { method: 'DELETE', headers: { 'Authorization': `Bearer ${token}` } }); showAdminBookings('all'); }

        // --- STANDARD BOOKING LOGIC ---
        async function loadMyBookings() {
            const list = document.getElementById('my-bookings-list'); list.innerHTML = '<tr><td colspan="4" class="p-8 text-center text-gray-400 animate-pulse">Loading Records...</td></tr>';
            try {
                const res = await fetch('/api/my-bookings', { headers: { 'Authorization': `Bearer ${token}` } }); const bookings = await res.json(); list.innerHTML = '';
                if (bookings.length === 0) document.getElementById('no-bookings').classList.remove('hidden');
                else { 
                    document.getElementById('no-bookings').classList.add('hidden'); 
                    bookings.forEach(b => { 
                        const opts = { month: 'short', day: 'numeric', year: 'numeric', hour: 'numeric', minute: '2-digit', hour12: true }; 
                        list.innerHTML += `
                            <tr class="hover:bg-gray-700/20 transition border-b border-gray-700/30 last:border-0">
                                <td class="p-6 font-medium text-white">${new Date(b.start_time).toLocaleString('en-US', opts)}</td>
                                <td class="p-6 text-gray-400">${new Date(b.end_time).toLocaleString('en-US', opts)}</td>
                                <td class="p-6"><span class="bg-emerald-900/30 border border-emerald-500/30 text-emerald-400 px-3 py-1 rounded-full text-xs font-bold tracking-wide shadow-emerald-500/10 shadow-lg">CONFIRMED</span></td>
                                <td class="p-6 text-right"><button onclick="cancelBooking(${b.id})" title="Cancel Reservation" class="text-gray-500 hover:text-red-400 transition underline decoration-gray-600 hover:decoration-red-400 text-xs offset-4">Cancel</button></td>
                            </tr>`; 
                    }); 
                }
            } catch (e) {}
        }
        async function cancelBooking(id) { if(confirm("Cancel this booking?")) { await fetch(`/api/bookings/${id}`, { method: 'DELETE', headers: { 'Authorization': `Bearer ${token}` } }); loadMyBookings(); } }

        // --- AUTH & SETUP ---
        function toggleAuth(v) { 
            const loginF = document.getElementById('login-form');
            const regF = document.getElementById('register-form');
            if(v === 'login') { regF.classList.add('hidden'); loginF.classList.remove('hidden'); loginF.parentElement.classList.add('fade-in'); }
            else { loginF.classList.add('hidden'); regF.classList.remove('hidden'); regF.parentElement.classList.add('fade-in'); }
        }
        async function login() { auth('/api/login', { email: document.getElementById('l-email').value, password: document.getElementById('l-password').value }); }
        async function register() { auth('/api/register', { name: document.getElementById('r-name').value, email: document.getElementById('r-email').value, password: document.getElementById('r-password').value }); }
        async function auth(url, body) { try { const res = await fetch(url, { method: 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' }, body: JSON.stringify(body) }); const data = await res.json(); if (res.ok) { token = data.token; userName = data.user.name; isAdmin = (data.user.is_admin === true || data.user.is_admin === 1); localStorage.setItem('api_token', token); localStorage.setItem('user_name', userName); localStorage.setItem('is_admin', isAdmin); initDashboard(); } else showMsg(document.getElementById(url.includes('login') ? 'login-error' : 'reg-error'), data.message || 'Error', 'red'); } catch (e) { alert('System Error'); } }
        function logout() { localStorage.clear(); location.reload(); }
        
        // --- CALENDAR CONFIG ---
        function initFlatpickr() {
            const config = { 
                enableTime: true, dateFormat: "Y-m-d H:i", minDate: "today", time_24hr: true, 
                disable: bookedSlots, theme: "dark", minTime: "09:00", maxTime: "21:00", 
                onReady: function(d,s,i){ 
                    const b=document.createElement("button"); b.className="flatpickr-confirm-btn"; b.innerText="Set Time"; b.onclick=function(){i.close()}; 
                    i.calendarContainer.appendChild(b); 
                    if(i.hourElement) attachScrubber(i.hourElement,i,'h'); 
                    if(i.minuteElement) attachScrubber(i.minuteElement,i,'m'); 
                } 
            };
            flatpickr("#start", config);
            flatpickr("#end", config);
        }
        function attachScrubber(el, inst, type) { let startY; el.addEventListener("mousedown", (e) => { e.preventDefault(); startY = e.clientY; const move = (e) => { const d = startY - e.clientY; if(Math.abs(d)>10) { let date = inst.selectedDates[0] || new Date(); const dir = d > 0 ? 1 : -1; type==='h'?date.setHours(date.getHours()+dir):date.setMinutes(date.getMinutes()+(dir*5)); inst.setDate(date, true); startY=e.clientY; } }; const up = () => { document.removeEventListener("mousemove", move); document.removeEventListener("mouseup", up); }; document.addEventListener("mousemove", move); document.addEventListener("mouseup", up); }); }
        
        async function checkAndBook() {
            const s = document.getElementById('start').value, e = document.getElementById('end').value, m = document.getElementById('booking-message'); m.className = "hidden";
            if(!s || !e) { showMsg(m, "Please select both Start and End times", "red"); return; }
            const res = await fetch('/api/bookings', { method: 'POST', headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'Authorization': `Bearer ${token}`}, body: JSON.stringify({start_time: s, end_time: e}) });
            const d = await res.json();
            if(res.ok) showMsg(m, "✅ Booking Confirmed!", "emerald"); else showMsg(m, `❌ ${d.message || 'Slot Unavailable'}`, "red");
        }
        function showMsg(el, msg, color) { 
            el.innerHTML = msg; 
            el.className = `mb-6 p-4 rounded-xl text-sm text-center font-bold shadow-lg border animate-pulse ${color === 'red' ? 'bg-red-500/10 border-red-500/50 text-red-300' : 'bg-emerald-500/10 border-emerald-500/50 text-emerald-300'}`; 
            el.classList.remove('hidden'); 
        }
    </script>
</body>
</html>