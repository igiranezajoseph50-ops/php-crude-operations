<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$student_count = 0;
$teacher_count = 0;
$admin_count = 0;
$total_users = 0;

$count_students = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role='student'");
if ($count_students) {
    $row = $count_students->fetch_assoc();
    $student_count = $row['total'];
}

$count_teachers = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role='teacher'");
if ($count_teachers) {
    $row = $count_teachers->fetch_assoc();
    $teacher_count = $row['total'];
}

$count_admins = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role='admin'");
if ($count_admins) {
    $row = $count_admins->fetch_assoc();
    $admin_count = $row['total'];
}

$count_users = $conn->query("SELECT COUNT(*) AS total FROM users");
if ($count_users) {
    $row = $count_users->fetch_assoc();
    $total_users = $row['total'];
}

$students = $conn->query("SELECT * FROM users WHERE role='student' ORDER BY id DESC");
$teachers = $conn->query("SELECT * FROM users WHERE role='teacher' OR role='admin' ORDER BY id DESC");
$recent_users = $conn->query("SELECT * FROM users ORDER BY id DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ACADEMIA // ADMIN CONSOLE</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=VT323&display=swap');

    body {
      font-family: 'VT323', monospace;
      background: #0a0a0a;
      color: #00f0ff;
    }

    .cyber-grid {
      background-image:
        linear-gradient(rgba(0, 240, 255, 0.08) 1px, transparent 1px),
        linear-gradient(90deg, rgba(0, 240, 255, 0.08) 1px, transparent 1px);
      background-size: 50px 50px;
    }

    .neon-text {
      text-shadow: 0 0 10px #00f0ff, 0 0 20px #00f0ff, 0 0 40px #ff00aa;
    }

    .sidebar { background: linear-gradient(to bottom, #111827, #0a0a0a); }

    .nav-item { transition: all 0.2s; cursor: pointer; }
    .nav-item:hover, .nav-item.active {
      background: rgba(0, 240, 255, 0.1);
      color: #ff00aa;
      border-left: 4px solid #ff00aa;
    }

    .stat-card { transition: all 0.3s; }
    .stat-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 0 25px rgba(0, 240, 255, 0.4);
    }

    .data-row:hover { background: rgba(255, 0, 170, 0.1) !important; }

    .scanline {
      position: fixed; top: 0; left: 0; width: 100%; height: 100%;
      background: linear-gradient(to bottom, transparent 50%, rgba(0, 255, 80, 0.03) 50%);
      background-size: 100% 4px;
      pointer-events: none;
      animation: scan 8s linear infinite;
      z-index: 9999; opacity: 0.12;
    }

    @keyframes scan {
      0% { transform: translateY(-100%); }
      100% { transform: translateY(300%); }
    }

    .page { display: none; }
    .page.active { display: block; }

    .progress-bar {
      height: 6px;
      background: #1a1a2e;
      border-radius: 3px;
      overflow: hidden;
    }
    .progress-fill {
      height: 100%;
      border-radius: 3px;
      background: linear-gradient(90deg, #00f0ff, #ff00aa);
    }

    .badge-live   { background: #14532d; color: #4ade80; }
    .badge-review { background: #713f12; color: #fbbf24; }
    .badge-draft  { background: #1e1b4b; color: #a78bfa; }
    .badge-closed { background: #450a0a; color: #f87171; }

    input[type="text"], input[type="email"], input[type="number"], select, textarea {
      background: #0a0a0a;
      border: 1px solid rgba(0,240,255,0.3);
      color: #00f0ff;
      padding: 8px 12px;
      font-family: 'VT323', monospace;
      font-size: 1rem;
      width: 100%;
      outline: none;
    }
    input:focus, select:focus, textarea:focus {
      border-color: #ff00aa;
      box-shadow: 0 0 8px rgba(255,0,170,0.3);
    }
    select option { background: #0a0a0a; }

    .toggle {
      position: relative; display: inline-block;
      width: 44px; height: 24px;
    }
    .toggle input { opacity: 0; width: 0; height: 0; }
    .slider {
      position: absolute; cursor: pointer;
      top:0; left:0; right:0; bottom:0;
      background: #1a1a2e;
      border: 1px solid rgba(0,240,255,0.3);
      border-radius: 24px;
      transition: .3s;
    }
    .slider:before {
      position: absolute; content: "";
      height: 16px; width: 16px;
      left: 3px; bottom: 3px;
      background: #00f0ff;
      border-radius: 50%;
      transition: .3s;
    }
    input:checked + .slider { background: rgba(255,0,170,0.2); border-color: #ff00aa; }
    input:checked + .slider:before { transform: translateX(20px); background: #ff00aa; }

    ::-webkit-scrollbar { width: 6px; }
    ::-webkit-scrollbar-track { background: #0a0a0a; }
    ::-webkit-scrollbar-thumb { background: rgba(0,240,255,0.3); border-radius: 3px; }
  </style>
</head>
<body class="cyber-grid min-h-screen flex relative">

<div class="scanline"></div>

<!-- SIDEBAR -->
<div class="w-72 sidebar border-r border-cyan-500/30 h-screen fixed flex flex-col z-40">
  <div class="p-6 border-b border-cyan-500/30 flex items-center gap-3">
    <div class="w-10 h-10 bg-gradient-to-br from-cyan-400 to-pink-500 rounded flex items-center justify-center text-black font-bold text-3xl rotate-12">A</div>
    <div>
      <span class="text-3xl tracking-widest neon-text">ACADEMIA</span>
      <span class="block text-xs text-pink-400 tracking-widest">ADMIN CONSOLE v1.0.0</span>
    </div>
  </div>

  <div class="flex-1 px-4 py-8 space-y-2 overflow-y-auto">
    <div onclick="showPage('dashboard')" class="nav-item active flex items-center gap-3 px-6 py-4 text-lg rounded" id="nav-dashboard">
      <i class="fa-solid fa-gauge"></i><span>DASHBOARD</span>
    </div>
    <div onclick="showPage('courses')" class="nav-item flex items-center gap-3 px-6 py-4 text-lg rounded" id="nav-courses">
      <i class="fa-solid fa-book-open"></i><span>COURSE MANAGEMENT</span>
    </div>
    <div onclick="showPage('students')" class="nav-item flex items-center gap-3 px-6 py-4 text-lg rounded" id="nav-students">
      <i class="fa-solid fa-users"></i><span>STUDENTS</span>
    </div>
    <div onclick="showPage('staff')" class="nav-item flex items-center gap-3 px-6 py-4 text-lg rounded" id="nav-staff">
      <i class="fa-solid fa-chalkboard-user"></i><span>STAFF PORTAL</span>
    </div>
    <div onclick="showPage('analytics')" class="nav-item flex items-center gap-3 px-6 py-4 text-lg rounded" id="nav-analytics">
      <i class="fa-solid fa-chart-line"></i><span>ANALYTICS</span>
    </div>
    <div onclick="showPage('audit')" class="nav-item flex items-center gap-3 px-6 py-4 text-lg rounded" id="nav-audit">
      <i class="fa-solid fa-shield-halved"></i><span>AUDIT LOGS</span>
    </div>
    <div onclick="showPage('settings')" class="nav-item flex items-center gap-3 px-6 py-4 text-lg rounded" id="nav-settings">
      <i class="fa-solid fa-gear"></i><span>SYSTEM SETTINGS</span>
    </div>
  </div>

	  <div class="p-6 border-t border-cyan-500/30">
	    <div class="flex items-center gap-3">
	      <div class="w-10 h-10 bg-pink-600 rounded-full flex items-center justify-center text-white font-bold">AD</div>
	      <div>
	        <div class="text-sm">Welcome back, <span class="text-cyan-300">PRINCIPAL_01</span></div>
	        <div class="text-xs text-green-400">● ONLINE</div>
	      </div>
	    </div>
	    <a href="logout.php" class="mt-4 block text-center border border-red-500/50 py-2 text-red-400 hover:bg-red-950/30 transition-all text-sm">LOGOUT</a>
	    <a href="create_user.php" class="mt-2 block text-center border border-green-500/50 py-2 text-green-400 hover:bg-green-950/30 transition-all text-sm">CREATE USER</a>
	    <a href="update.php" class="mt-2 block text-center border border-cyan-500/50 py-2 text-cyan-400 hover:bg-cyan-950/30 transition-all text-sm">EDIT PROFILE</a>
	    <a href="delete.php" class="mt-2 block text-center border border-red-600 py-2 text-red-500 hover:bg-red-950/30 transition-all text-sm">DELETE ACCOUNT</a>
	  </div>
	</div>

<!-- MAIN CONTENT -->
<div class="flex-1 ml-72">

  <!-- TOP BAR -->
  <header class="bg-black/90 border-b border-cyan-500/30 px-8 py-5 flex items-center justify-between sticky top-0 z-50">
    <div class="flex items-center gap-6">
      <h1 class="text-4xl neon-text tracking-wider" id="page-title">ADMIN DASHBOARD</h1>
      <div class="px-4 py-1 bg-green-900/30 text-green-400 text-sm rounded-full border border-green-400/30 flex items-center gap-2">
        <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>SYSTEM STABLE
      </div>
    </div>
    <div class="flex items-center gap-8">
      <div class="flex items-center gap-2 text-sm">
        <i class="fa-solid fa-clock"></i>
        <span id="current-time"></span>
      </div>
	      <div class="flex items-center gap-6 text-2xl">
		        <i class="fa-solid fa-bell hover:text-pink-400 cursor-pointer"></i>
		        <i class="fa-solid fa-magnifying-glass hover:text-pink-400 cursor-pointer"></i>
		      </div>
	      <a href="create_user.php" class="border border-green-500/50 px-4 py-2 text-green-400 hover:bg-green-950/30 transition-all text-sm">CREATE USER</a>
	      <a href="update.php" class="border border-cyan-500/50 px-4 py-2 text-cyan-400 hover:bg-cyan-950/30 transition-all text-sm">EDIT PROFILE</a>
	      <a href="logout.php" class="border border-red-500/50 px-4 py-2 text-red-400 hover:bg-red-950/30 transition-all text-sm">LOGOUT</a>
	    </div>
	  </header>

  <div class="p-8">

    <!-- ============================================================ -->
    <!-- PAGE: DASHBOARD -->
    <!-- ============================================================ -->
    <div id="page-dashboard" class="page active">
      <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-10">
        <div class="stat-card bg-zinc-950 border border-cyan-400/30 p-6 rounded-xl">
	          <div class="flex justify-between">
	            <div><div class="text-cyan-400 text-sm">TOTAL STUDENTS</div><div class="text-5xl font-bold mt-2"><?php echo $student_count; ?></div></div>
	            <i class="fa-solid fa-user-graduate text-5xl text-cyan-400/30"></i>
	          </div>
	          <div class="text-green-400 text-sm mt-4">Fetched from users table</div>
	        </div>
	        <div class="stat-card bg-zinc-950 border border-pink-400/30 p-6 rounded-xl">
	          <div class="flex justify-between">
	            <div><div class="text-pink-400 text-sm">TEACHERS</div><div class="text-5xl font-bold mt-2"><?php echo $teacher_count; ?></div></div>
	            <i class="fa-solid fa-chalkboard text-5xl text-pink-400/30"></i>
	          </div>
	          <div class="text-green-400 text-sm mt-4">Active staff accounts</div>
	        </div>
	        <div class="stat-card bg-zinc-950 border border-purple-400/30 p-6 rounded-xl">
	          <div class="flex justify-between">
	            <div><div class="text-purple-400 text-sm">ADMINS</div><div class="text-5xl font-bold mt-2"><?php echo $admin_count; ?></div></div>
	            <i class="fa-solid fa-file-pen text-5xl text-purple-400/30"></i>
	          </div>
	          <div class="text-green-400 text-sm mt-4">System managers</div>
	        </div>
	        <div class="stat-card bg-zinc-950 border border-amber-400/30 p-6 rounded-xl">
	          <div class="flex justify-between">
	            <div><div class="text-amber-400 text-sm">TOTAL USERS</div><div class="text-5xl font-bold mt-2"><?php echo $total_users; ?></div></div>
	            <i class="fa-solid fa-server text-5xl text-amber-400/30"></i>
	          </div>
	          <div class="text-green-400 text-sm mt-4">All registered accounts</div>
	        </div>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 bg-zinc-950 border border-cyan-500/30 rounded-xl p-6">
	          <div class="flex justify-between mb-6">
	            <h2 class="text-2xl">RECENT USERS</h2>
	            <a href="create_user.php" class="text-xs border border-cyan-400 px-4 py-2 hover:bg-cyan-900/30">+ CREATE USER</a>
	          </div>
	          <table class="w-full">
	            <thead><tr class="border-b border-cyan-500/30 text-left text-sm text-gray-400">
	              <th class="pb-3">USER ID</th><th class="pb-3">NAME</th><th class="pb-3">USERNAME</th><th class="pb-3">ROLE</th><th class="pb-3">EMAIL</th>
	            </tr></thead>
	            <tbody class="text-sm divide-y divide-cyan-500/10">
	              <?php
	              if ($recent_users && $recent_users->num_rows > 0) {
	                  while ($row = $recent_users->fetch_assoc()) {
	              ?>
	              <tr class="data-row h-14">
	                <td class="text-gray-400">#USR-<?php echo $row['id']; ?></td>
	                <td class="font-medium"><?php echo $row['firstname'] . " " . $row['lastname']; ?></td>
	                <td class="text-cyan-300"><?php echo $row['username']; ?></td>
	                <td><span class="px-3 py-1 badge-live text-xs rounded"><?php echo strtoupper($row['role']); ?></span></td>
	                <td class="text-pink-400"><?php echo $row['email']; ?></td>
	              </tr>
	              <?php
	                  }
	              } else {
	              ?>
	              <tr class="data-row h-14"><td colspan="5" class="text-gray-400">No users found.</td></tr>
	              <?php } ?>
	            </tbody>
	          </table>
        </div>

        <div class="space-y-8">
          <div class="bg-zinc-950 border border-cyan-500/30 rounded-xl p-6">
            <h3 class="text-xl mb-6 flex items-center gap-3"><span class="text-green-400">●</span> SYSTEM STATUS</h3>
            <div class="space-y-6">
              <div class="flex justify-between"><span>MAIN PORTAL</span><span class="text-green-400">99.96% UPTIME</span></div>
              <div class="flex justify-between"><span>AI TUTOR MODULE</span><span class="text-green-400">OPTIMAL</span></div>
              <div class="flex justify-between"><span>PAYMENT GATEWAY</span><span class="text-green-400">CONNECTED</span></div>
            </div>
          </div>
          <div class="bg-zinc-950 border border-pink-500/30 rounded-xl p-6">
            <h3 class="text-xl mb-6 neon-text">QUICK COMMANDS</h3>
            <div class="grid grid-cols-2 gap-4 text-center">
              <button onclick="alert('Announcement sent to all students!')" class="bg-black border border-pink-500 py-6 hover:bg-pink-950/30 transition-all">ANNOUNCE</button>
              <button onclick="alert('Maintenance mode activated!')" class="bg-black border border-cyan-500 py-6 hover:bg-cyan-950/30 transition-all">MAINTENANCE</button>
            </div>
          </div>
          <div class="bg-zinc-950 border border-cyan-500/30 rounded-xl p-6">
            <h3 class="text-xl mb-4">LIVE ACTIVITY LOG</h3>
	            <div class="space-y-3 text-xs max-h-80 overflow-y-auto font-mono" id="activity-log">
	              <div class="text-green-400">Users table connected successfully</div>
	              <div class="text-cyan-400"><?php echo $student_count; ?> student account(s) loaded</div>
	              <div class="text-pink-400"><?php echo $teacher_count; ?> teacher account(s) loaded</div>
	              <div class="text-amber-400"><?php echo $admin_count; ?> admin account(s) loaded</div>
	              <div class="text-green-400"><?php echo $total_users; ?> total user record(s) found</div>
	            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- ============================================================ -->
    <!-- PAGE: COURSE MANAGEMENT -->
    <!-- ============================================================ -->
    <div id="page-courses" class="page">
      <div class="flex justify-between items-center mb-8">
        <div class="flex gap-4">
          <input type="text" placeholder="SEARCH COURSES..." style="width:280px">
          <select style="width:160px">
            <option>ALL STATUS</option>
            <option>ACTIVE</option>
            <option>REVIEW</option>
            <option>DRAFT</option>
            <option>CLOSED</option>
          </select>
        </div>
        <button onclick="alert('Course creation form coming soon!')" class="border border-pink-500 text-pink-400 px-6 py-2 hover:bg-pink-950/30 transition-all text-lg">+ NEW COURSE</button>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 mb-8">
        <!-- Course Cards -->
        <div class="bg-zinc-950 border border-cyan-500/30 rounded-xl p-6 stat-card">
          <div class="flex justify-between items-start mb-4">
            <div class="w-12 h-12 bg-cyan-900/40 border border-cyan-500/30 rounded-lg flex items-center justify-center"><i class="fa-solid fa-square-root-variable text-cyan-400 text-xl"></i></div>
            <span class="px-3 py-1 badge-live text-xs rounded">ACTIVE</span>
          </div>
          <h3 class="text-xl mb-1">Advanced Mathematics</h3>
          <div class="text-gray-400 text-sm mb-4">Instructor from database</div>
          <div class="flex justify-between text-sm mb-2"><span>Enrollment</span><span class="text-cyan-400">312 / 350</span></div>
          <div class="progress-bar mb-4"><div class="progress-fill" style="width:89%"></div></div>
          <div class="flex justify-between text-xs text-gray-500">
            <span><i class="fa-solid fa-clock mr-1"></i>Mon / Wed / Fri</span>
            <span><i class="fa-solid fa-location-dot mr-1"></i>Room A-204</span>
          </div>
          <div class="flex gap-2 mt-4">
            <button class="flex-1 border border-cyan-500/50 py-2 text-sm hover:bg-cyan-900/30 transition-all">EDIT</button>
            <button class="flex-1 border border-pink-500/50 py-2 text-sm hover:bg-pink-900/30 transition-all text-pink-400">VIEW</button>
          </div>
        </div>

        <div class="bg-zinc-950 border border-cyan-500/30 rounded-xl p-6 stat-card">
          <div class="flex justify-between items-start mb-4">
            <div class="w-12 h-12 bg-purple-900/40 border border-purple-500/30 rounded-lg flex items-center justify-center"><i class="fa-solid fa-atom text-purple-400 text-xl"></i></div>
            <span class="px-3 py-1 badge-live text-xs rounded">ACTIVE</span>
          </div>
          <h3 class="text-xl mb-1">Quantum Physics 101</h3>
          <div class="text-gray-400 text-sm mb-4">Instructor from database</div>
          <div class="flex justify-between text-sm mb-2"><span>Enrollment</span><span class="text-cyan-400">198 / 200</span></div>
          <div class="progress-bar mb-4"><div class="progress-fill" style="width:99%"></div></div>
          <div class="flex justify-between text-xs text-gray-500">
            <span><i class="fa-solid fa-clock mr-1"></i>Tue / Thu</span>
            <span><i class="fa-solid fa-location-dot mr-1"></i>Lab C-01</span>
          </div>
          <div class="flex gap-2 mt-4">
            <button class="flex-1 border border-cyan-500/50 py-2 text-sm hover:bg-cyan-900/30 transition-all">EDIT</button>
            <button class="flex-1 border border-pink-500/50 py-2 text-sm hover:bg-pink-900/30 transition-all text-pink-400">VIEW</button>
          </div>
        </div>

        <div class="bg-zinc-950 border border-cyan-500/30 rounded-xl p-6 stat-card">
          <div class="flex justify-between items-start mb-4">
            <div class="w-12 h-12 bg-amber-900/40 border border-amber-500/30 rounded-lg flex items-center justify-center"><i class="fa-solid fa-scale-balanced text-amber-400 text-xl"></i></div>
            <span class="px-3 py-1 badge-review text-xs rounded">REVIEW</span>
          </div>
          <h3 class="text-xl mb-1">Digital Ethics: Mod 3</h3>
          <div class="text-gray-400 text-sm mb-4">Instructor from database</div>
          <div class="flex justify-between text-sm mb-2"><span>Enrollment</span><span class="text-cyan-400">74 / 120</span></div>
          <div class="progress-bar mb-4"><div class="progress-fill" style="width:62%"></div></div>
          <div class="flex justify-between text-xs text-gray-500">
            <span><i class="fa-solid fa-clock mr-1"></i>Wed / Fri</span>
            <span><i class="fa-solid fa-location-dot mr-1"></i>Room B-110</span>
          </div>
          <div class="flex gap-2 mt-4">
            <button class="flex-1 border border-cyan-500/50 py-2 text-sm hover:bg-cyan-900/30 transition-all">EDIT</button>
            <button class="flex-1 border border-amber-500/50 py-2 text-sm hover:bg-amber-900/30 transition-all text-amber-400">REVIEW</button>
          </div>
        </div>

        <div class="bg-zinc-950 border border-cyan-500/30 rounded-xl p-6 stat-card">
          <div class="flex justify-between items-start mb-4">
            <div class="w-12 h-12 bg-pink-900/40 border border-pink-500/30 rounded-lg flex items-center justify-center"><i class="fa-solid fa-robot text-pink-400 text-xl"></i></div>
            <span class="px-3 py-1 badge-draft text-xs rounded">DRAFT</span>
          </div>
          <h3 class="text-xl mb-1">Intro to Robotics</h3>
          <div class="text-gray-400 text-sm mb-4">Instructor from database</div>
          <div class="flex justify-between text-sm mb-2"><span>Enrollment</span><span class="text-cyan-400">0 / 40</span></div>
          <div class="progress-bar mb-4"><div class="progress-fill" style="width:0%"></div></div>
          <div class="flex justify-between text-xs text-gray-500">
            <span><i class="fa-solid fa-clock mr-1"></i>TBD</span>
            <span><i class="fa-solid fa-location-dot mr-1"></i>Lab D-03</span>
          </div>
          <div class="flex gap-2 mt-4">
            <button class="flex-1 border border-cyan-500/50 py-2 text-sm hover:bg-cyan-900/30 transition-all">EDIT</button>
            <button class="flex-1 border border-green-500/50 py-2 text-sm hover:bg-green-900/30 transition-all text-green-400">PUBLISH</button>
          </div>
        </div>

        <div class="bg-zinc-950 border border-cyan-500/30 rounded-xl p-6 stat-card">
          <div class="flex justify-between items-start mb-4">
            <div class="w-12 h-12 bg-green-900/40 border border-green-500/30 rounded-lg flex items-center justify-center"><i class="fa-solid fa-dna text-green-400 text-xl"></i></div>
            <span class="px-3 py-1 badge-live text-xs rounded">ACTIVE</span>
          </div>
          <h3 class="text-xl mb-1">Biology & Life Sciences</h3>
          <div class="text-gray-400 text-sm mb-4">Instructor from database</div>
          <div class="flex justify-between text-sm mb-2"><span>Enrollment</span><span class="text-cyan-400">156 / 180</span></div>
          <div class="progress-bar mb-4"><div class="progress-fill" style="width:87%"></div></div>
          <div class="flex justify-between text-xs text-gray-500">
            <span><i class="fa-solid fa-clock mr-1"></i>Mon / Thu</span>
            <span><i class="fa-solid fa-location-dot mr-1"></i>Lab B-02</span>
          </div>
          <div class="flex gap-2 mt-4">
            <button class="flex-1 border border-cyan-500/50 py-2 text-sm hover:bg-cyan-900/30 transition-all">EDIT</button>
            <button class="flex-1 border border-pink-500/50 py-2 text-sm hover:bg-pink-900/30 transition-all text-pink-400">VIEW</button>
          </div>
        </div>

        <div class="bg-zinc-950 border border-cyan-500/30 rounded-xl p-6 stat-card">
          <div class="flex justify-between items-start mb-4">
            <div class="w-12 h-12 bg-red-900/40 border border-red-500/30 rounded-lg flex items-center justify-center"><i class="fa-solid fa-landmark text-red-400 text-xl"></i></div>
            <span class="px-3 py-1 badge-closed text-xs rounded">CLOSED</span>
          </div>
          <h3 class="text-xl mb-1">World History: 20th C</h3>
          <div class="text-gray-400 text-sm mb-4">Instructor from database</div>
          <div class="flex justify-between text-sm mb-2"><span>Enrollment</span><span class="text-cyan-400">88 / 88</span></div>
          <div class="progress-bar mb-4"><div class="progress-fill" style="width:100%"></div></div>
          <div class="flex justify-between text-xs text-gray-500">
            <span><i class="fa-solid fa-clock mr-1"></i>Term Ended</span>
            <span><i class="fa-solid fa-location-dot mr-1"></i>Room A-101</span>
          </div>
          <div class="flex gap-2 mt-4">
            <button class="flex-1 border border-cyan-500/50 py-2 text-sm hover:bg-cyan-900/30 transition-all">ARCHIVE</button>
            <button class="flex-1 border border-pink-500/50 py-2 text-sm hover:bg-pink-900/30 transition-all text-pink-400">GRADES</button>
          </div>
        </div>
      </div>
    </div>

    <!-- ============================================================ -->
    <!-- PAGE: STUDENTS -->
    <!-- ============================================================ -->
    <div id="page-students" class="page">
      <div class="flex justify-between items-center mb-8">
        <div class="flex gap-4">
          <input type="text" placeholder="SEARCH BY NAME / ID..." style="width:280px">
          <select style="width:140px">
            <option>ALL GRADES</option>
            <option>GRADE 9</option>
            <option>GRADE 10</option>
            <option>GRADE 11</option>
            <option>GRADE 12</option>
          </select>
          <select style="width:140px">
            <option>ALL STATUS</option>
            <option>ACTIVE</option>
            <option>SUSPENDED</option>
            <option>GRADUATED</option>
          </select>
        </div>
        <button onclick="alert('Student registration form!')" class="border border-pink-500 text-pink-400 px-6 py-2 hover:bg-pink-950/30 transition-all text-lg">+ ENROLL STUDENT</button>
      </div>

      <div class="bg-zinc-950 border border-cyan-500/30 rounded-xl p-6 mb-8">
        <table class="w-full">
          <thead><tr class="border-b border-cyan-500/30 text-left text-sm text-gray-400">
            <th class="pb-3">STUDENT ID</th>
            <th class="pb-3">NAME</th>
	            <th class="pb-3">ROLE</th>
	            <th class="pb-3">USERNAME</th>
	            <th class="pb-3">EMAIL</th>
            <th class="pb-3">STATUS</th>
            <th class="pb-3 text-right">ACTIONS</th>
          </tr></thead>
	          <tbody class="text-sm divide-y divide-cyan-500/10">
	            <?php
	            if ($students && $students->num_rows > 0) {
	                while ($row = $students->fetch_assoc()) {
	            ?>
	            <tr class="data-row h-14">
	              <td class="text-gray-400">#STU-<?php echo $row['id']; ?></td>
	              <td class="font-medium"><?php echo $row['firstname'] . " " . $row['lastname']; ?></td>
	              <td>Student</td>
	              <td><?php echo $row['username']; ?></td>
	              <td class="text-green-400"><?php echo $row['email']; ?></td>
	              <td><span class="px-3 py-1 badge-live text-xs rounded">ACTIVE</span></td>
	              <td class="text-right"><a href="update.php" class="text-cyan-400 hover:text-cyan-300">EDIT</a></td>
	            </tr>
	            <?php
	                }
	            } else {
	            ?>
	            <tr class="data-row h-14">
	              <td colspan="7" class="text-gray-400">No student users found.</td>
	            </tr>
	            <?php } ?>
	          </tbody>
        </table>
      </div>

      <!-- Student Stats Row -->
      <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        <div class="bg-zinc-950 border border-cyan-400/30 p-5 rounded-xl">
          <div class="text-cyan-400 text-sm mb-1">AVG GPA</div>
          <div class="text-4xl font-bold">3.41</div>
          <div class="text-green-400 text-xs mt-2">↑ 0.12 from last term</div>
        </div>
        <div class="bg-zinc-950 border border-green-400/30 p-5 rounded-xl">
          <div class="text-green-400 text-sm mb-1">GRADUATION RATE</div>
          <div class="text-4xl font-bold">94.2%</div>
          <div class="text-green-400 text-xs mt-2">↑ 1.4% YoY</div>
        </div>
        <div class="bg-zinc-950 border border-amber-400/30 p-5 rounded-xl">
          <div class="text-amber-400 text-sm mb-1">AT-RISK STUDENTS</div>
          <div class="text-4xl font-bold">87</div>
          <div class="text-red-400 text-xs mt-2">↑ 5 flagged this week</div>
        </div>
        <div class="bg-zinc-950 border border-pink-400/30 p-5 rounded-xl">
          <div class="text-pink-400 text-sm mb-1">SCHOLARSHIPS</div>
          <div class="text-4xl font-bold">342</div>
          <div class="text-green-400 text-xs mt-2">$1.2M awarded total</div>
        </div>
      </div>
    </div>

    <!-- ============================================================ -->
    <!-- PAGE: STAFF PORTAL -->
    <!-- ============================================================ -->
    <div id="page-staff" class="page">
      <div class="flex justify-between items-center mb-8">
        <div class="flex gap-4">
          <input type="text" placeholder="SEARCH STAFF..." style="width:280px">
          <select style="width:160px">
            <option>ALL DEPARTMENTS</option>
            <option>SCIENCES</option>
            <option>MATHEMATICS</option>
            <option>HUMANITIES</option>
            <option>ARTS</option>
            <option>ADMINISTRATION</option>
          </select>
        </div>
        <button onclick="alert('Add staff member!')" class="border border-pink-500 text-pink-400 px-6 py-2 hover:bg-pink-950/30 transition-all text-lg">+ ADD STAFF</button>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 mb-8">
	        <?php
	        if ($teachers && $teachers->num_rows > 0) {
	            while ($row = $teachers->fetch_assoc()) {
	                $initials = strtoupper(substr($row['firstname'], 0, 1) . substr($row['lastname'], 0, 1));
	        ?>
	        <div class="bg-zinc-950 border border-cyan-500/30 rounded-xl p-6 stat-card">
	          <div class="flex items-center gap-4 mb-4">
	            <div class="w-14 h-14 bg-cyan-900/60 rounded-full flex items-center justify-center text-2xl font-bold text-cyan-300 border border-cyan-500/40"><?php echo $initials; ?></div>
	            <div>
	              <div class="text-xl"><?php echo $row['firstname'] . " " . $row['lastname']; ?></div>
	              <div class="text-gray-400 text-sm"><?php echo strtoupper($row['role']); ?></div>
	              <span class="px-2 py-0.5 badge-live text-xs rounded mt-1 inline-block">ACTIVE</span>
	            </div>
	          </div>
	          <div class="space-y-2 text-sm border-t border-cyan-500/20 pt-4">
	            <div class="flex justify-between"><span class="text-gray-400">USER ID</span><span class="text-cyan-400">#USR-<?php echo $row['id']; ?></span></div>
	            <div class="flex justify-between"><span class="text-gray-400">USERNAME</span><span class="text-cyan-400"><?php echo $row['username']; ?></span></div>
	            <div class="flex justify-between"><span class="text-gray-400">ROLE</span><span class="text-green-400"><?php echo strtoupper($row['role']); ?></span></div>
	            <div class="flex justify-between"><span class="text-gray-400">EMAIL</span><span class="text-pink-400 text-xs"><?php echo $row['email']; ?></span></div>
	          </div>
	          <div class="flex gap-2 mt-4">
	            <a href="update.php" class="flex-1 border border-cyan-500/50 py-2 text-sm hover:bg-cyan-900/30 text-center">EDIT</a>
	            <a href="create_user.php" class="flex-1 border border-pink-500/50 py-2 text-sm hover:bg-pink-900/30 text-pink-400 text-center">ADD USER</a>
	          </div>
	        </div>
	        <?php
	            }
	        } else {
	        ?>
	        <div class="bg-zinc-950 border border-cyan-500/30 rounded-xl p-6 stat-card">
	          <div class="text-gray-400 text-lg">No staff users found.</div>
	          <a href="create_user.php" class="mt-4 block border border-pink-500/50 py-2 text-sm hover:bg-pink-900/30 text-pink-400 text-center">CREATE STAFF USER</a>
	        </div>
	        <?php } ?>
      </div>

      <!-- Staff Summary -->
      <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        <div class="bg-zinc-950 border border-cyan-400/30 p-5 rounded-xl">
          <div class="text-cyan-400 text-sm mb-1">TOTAL STAFF</div>
          <div class="text-4xl font-bold">148</div>
          <div class="text-green-400 text-xs mt-2">12 new this semester</div>
        </div>
        <div class="bg-zinc-950 border border-green-400/30 p-5 rounded-xl">
          <div class="text-green-400 text-sm mb-1">FULL-TIME</div>
          <div class="text-4xl font-bold">112</div>
          <div class="text-gray-400 text-xs mt-2">75.7% of total</div>
        </div>
        <div class="bg-zinc-950 border border-amber-400/30 p-5 rounded-xl">
          <div class="text-amber-400 text-sm mb-1">PART-TIME</div>
          <div class="text-4xl font-bold">36</div>
          <div class="text-gray-400 text-xs mt-2">24.3% of total</div>
        </div>
        <div class="bg-zinc-950 border border-pink-400/30 p-5 rounded-xl">
          <div class="text-pink-400 text-sm mb-1">AVG RATING</div>
          <div class="text-4xl font-bold">4.7</div>
          <div class="text-green-400 text-xs mt-2">↑ 0.2 this term</div>
        </div>
      </div>
    </div>

    <!-- ============================================================ -->
    <!-- PAGE: ANALYTICS -->
    <!-- ============================================================ -->
    <div id="page-analytics" class="page">
      <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-8">
        <div class="stat-card bg-zinc-950 border border-cyan-400/30 p-6 rounded-xl">
          <div class="text-cyan-400 text-sm">PASS RATE</div>
          <div class="text-5xl font-bold mt-2">91.4%</div>
          <div class="text-green-400 text-sm mt-4">↑ 2.1% vs last term</div>
        </div>
        <div class="stat-card bg-zinc-950 border border-pink-400/30 p-6 rounded-xl">
          <div class="text-pink-400 text-sm">AVG ATTENDANCE</div>
          <div class="text-5xl font-bold mt-2">87.2%</div>
          <div class="text-red-400 text-sm mt-4">↓ 1.3% this week</div>
        </div>
        <div class="stat-card bg-zinc-950 border border-green-400/30 p-6 rounded-xl">
          <div class="text-green-400 text-sm">ASSIGNMENTS DONE</div>
          <div class="text-5xl font-bold mt-2">78.9%</div>
          <div class="text-green-400 text-sm mt-4">↑ 4.5% improvement</div>
        </div>
        <div class="stat-card bg-zinc-950 border border-amber-400/30 p-6 rounded-xl">
          <div class="text-amber-400 text-sm">REVENUE (TERM)</div>
          <div class="text-5xl font-bold mt-2">$4.2M</div>
          <div class="text-green-400 text-sm mt-4">↑ 8.3% YoY</div>
        </div>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <!-- Grade Distribution -->
        <div class="bg-zinc-950 border border-cyan-500/30 rounded-xl p-6">
          <h3 class="text-xl mb-6">GRADE DISTRIBUTION</h3>
          <div class="space-y-4">
            <div>
              <div class="flex justify-between text-sm mb-1"><span>A (90-100%)</span><span class="text-green-400">3,241 students · 22.5%</span></div>
              <div class="progress-bar"><div class="progress-fill" style="width:22.5%"></div></div>
            </div>
            <div>
              <div class="flex justify-between text-sm mb-1"><span>B (80-89%)</span><span class="text-cyan-400">4,890 students · 34.0%</span></div>
              <div class="progress-bar"><div class="progress-fill" style="width:34%"></div></div>
            </div>
            <div>
              <div class="flex justify-between text-sm mb-1"><span>C (70-79%)</span><span class="text-amber-400">3,914 students · 27.2%</span></div>
              <div class="progress-bar"><div class="progress-fill" style="width:27.2%"></div></div>
            </div>
            <div>
              <div class="flex justify-between text-sm mb-1"><span>D (60-69%)</span><span class="text-orange-400">1,580 students · 11.0%</span></div>
              <div class="progress-bar"><div class="progress-fill" style="width:11%"></div></div>
            </div>
            <div>
              <div class="flex justify-between text-sm mb-1"><span>F (Below 60%)</span><span class="text-red-400">757 students · 5.3%</span></div>
              <div class="progress-bar"><div class="progress-fill" style="width:5.3%"></div></div>
            </div>
          </div>
        </div>

        <!-- Department Performance -->
        <div class="bg-zinc-950 border border-cyan-500/30 rounded-xl p-6">
          <h3 class="text-xl mb-6">DEPARTMENT PERFORMANCE</h3>
          <div class="space-y-4">
            <div>
              <div class="flex justify-between text-sm mb-1"><span>SCIENCES</span><span class="text-green-400">94.1% pass rate</span></div>
              <div class="progress-bar"><div class="progress-fill" style="width:94.1%"></div></div>
            </div>
            <div>
              <div class="flex justify-between text-sm mb-1"><span>MATHEMATICS</span><span class="text-cyan-400">89.3% pass rate</span></div>
              <div class="progress-bar"><div class="progress-fill" style="width:89.3%"></div></div>
            </div>
            <div>
              <div class="flex justify-between text-sm mb-1"><span>HUMANITIES</span><span class="text-green-400">96.2% pass rate</span></div>
              <div class="progress-bar"><div class="progress-fill" style="width:96.2%"></div></div>
            </div>
            <div>
              <div class="flex justify-between text-sm mb-1"><span>TECHNOLOGY</span><span class="text-amber-400">82.7% pass rate</span></div>
              <div class="progress-bar"><div class="progress-fill" style="width:82.7%"></div></div>
            </div>
            <div>
              <div class="flex justify-between text-sm mb-1"><span>ARTS</span><span class="text-green-400">98.0% pass rate</span></div>
              <div class="progress-bar"><div class="progress-fill" style="width:98%"></div></div>
            </div>
          </div>
        </div>
      </div>

      <!-- Monthly enrollment bar chart (CSS) -->
      <div class="bg-zinc-950 border border-cyan-500/30 rounded-xl p-6">
        <h3 class="text-xl mb-6">MONTHLY ENROLLMENT TREND</h3>
        <div class="flex items-end gap-3 h-40">
          <div class="flex flex-col items-center gap-2 flex-1">
            <div class="w-full bg-gradient-to-t from-cyan-600 to-pink-600 rounded-t" style="height:55%"></div>
            <span class="text-xs text-gray-400">JAN</span>
          </div>
          <div class="flex flex-col items-center gap-2 flex-1">
            <div class="w-full bg-gradient-to-t from-cyan-600 to-pink-600 rounded-t" style="height:62%"></div>
            <span class="text-xs text-gray-400">FEB</span>
          </div>
          <div class="flex flex-col items-center gap-2 flex-1">
            <div class="w-full bg-gradient-to-t from-cyan-600 to-pink-600 rounded-t" style="height:70%"></div>
            <span class="text-xs text-gray-400">MAR</span>
          </div>
          <div class="flex flex-col items-center gap-2 flex-1">
            <div class="w-full bg-gradient-to-t from-cyan-600 to-pink-600 rounded-t" style="height:68%"></div>
            <span class="text-xs text-gray-400">APR</span>
          </div>
          <div class="flex flex-col items-center gap-2 flex-1">
            <div class="w-full bg-gradient-to-t from-cyan-600 to-pink-600 rounded-t" style="height:80%"></div>
            <span class="text-xs text-gray-400">MAY</span>
          </div>
          <div class="flex flex-col items-center gap-2 flex-1">
            <div class="w-full bg-gradient-to-t from-cyan-600 to-pink-600 rounded-t" style="height:40%"></div>
            <span class="text-xs text-gray-400">JUN</span>
          </div>
          <div class="flex flex-col items-center gap-2 flex-1">
            <div class="w-full bg-gradient-to-t from-cyan-600 to-pink-600 rounded-t" style="height:30%"></div>
            <span class="text-xs text-gray-400">JUL</span>
          </div>
          <div class="flex flex-col items-center gap-2 flex-1">
            <div class="w-full bg-gradient-to-t from-cyan-600 to-pink-600 rounded-t" style="height:88%"></div>
            <span class="text-xs text-gray-400">AUG</span>
          </div>
          <div class="flex flex-col items-center gap-2 flex-1">
            <div class="w-full bg-gradient-to-t from-cyan-600 to-pink-600 rounded-t" style="height:95%"></div>
            <span class="text-xs text-gray-400">SEP</span>
          </div>
          <div class="flex flex-col items-center gap-2 flex-1">
            <div class="w-full bg-gradient-to-t from-cyan-600 to-pink-600 rounded-t" style="height:91%"></div>
            <span class="text-xs text-gray-400">OCT</span>
          </div>
          <div class="flex flex-col items-center gap-2 flex-1">
            <div class="w-full bg-gradient-to-t from-cyan-600 to-pink-600 rounded-t" style="height:85%"></div>
            <span class="text-xs text-gray-400">NOV</span>
          </div>
          <div class="flex flex-col items-center gap-2 flex-1">
            <div class="w-full bg-gradient-to-t from-cyan-600 to-pink-600 rounded-t" style="height:73%"></div>
            <span class="text-xs text-gray-400">DEC</span>
          </div>
        </div>
      </div>
    </div>

    <!-- ============================================================ -->
    <!-- PAGE: AUDIT LOGS -->
    <!-- ============================================================ -->
    <div id="page-audit" class="page">
      <div class="flex justify-between items-center mb-8">
        <div class="flex gap-4">
          <input type="text" placeholder="FILTER LOGS..." style="width:280px">
          <select style="width:160px">
            <option>ALL EVENTS</option>
            <option>LOGIN</option>
            <option>DATA CHANGE</option>
            <option>PAYMENT</option>
            <option>SECURITY</option>
            <option>SYSTEM</option>
          </select>
          <select style="width:140px">
            <option>TODAY</option>
            <option>THIS WEEK</option>
            <option>THIS MONTH</option>
            <option>ALL TIME</option>
          </select>
        </div>
        <button onclick="alert('Log exported!')" class="border border-cyan-500 text-cyan-400 px-6 py-2 hover:bg-cyan-950/30 transition-all text-lg">↓ EXPORT LOGS</button>
      </div>

      <!-- Security Stats -->
      <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-zinc-950 border border-green-400/30 p-5 rounded-xl">
          <div class="text-green-400 text-sm mb-1">LOGINS TODAY</div>
          <div class="text-4xl font-bold">9,241</div>
          <div class="text-green-400 text-xs mt-2">All authenticated</div>
        </div>
        <div class="bg-zinc-950 border border-red-400/30 p-5 rounded-xl">
          <div class="text-red-400 text-sm mb-1">FAILED LOGINS</div>
          <div class="text-4xl font-bold">14</div>
          <div class="text-amber-400 text-xs mt-2">3 accounts locked</div>
        </div>
        <div class="bg-zinc-950 border border-amber-400/30 p-5 rounded-xl">
          <div class="text-amber-400 text-sm mb-1">DATA CHANGES</div>
          <div class="text-4xl font-bold">382</div>
          <div class="text-gray-400 text-xs mt-2">All admin-verified</div>
        </div>
        <div class="bg-zinc-950 border border-cyan-400/30 p-5 rounded-xl">
          <div class="text-cyan-400 text-sm mb-1">SYSTEM ALERTS</div>
          <div class="text-4xl font-bold">2</div>
          <div class="text-red-400 text-xs mt-2">Needs review</div>
        </div>
      </div>

      <div class="bg-zinc-950 border border-cyan-500/30 rounded-xl p-6">
        <h3 class="text-xl mb-4">REAL-TIME EVENT LOG</h3>
        <div class="font-mono text-sm space-y-3 max-h-96 overflow-y-auto">
          <div class="flex gap-4 border-b border-cyan-500/10 pb-3">
            <span class="text-gray-500 shrink-0">09:41:22</span>
            <span class="px-2 py-0.5 badge-live text-xs rounded h-fit shrink-0">LOGIN</span>
            <span>PRINCIPAL_01 logged in from 196.25.XX.XX</span>
          </div>
          <div class="flex gap-4 border-b border-cyan-500/10 pb-3">
            <span class="text-gray-500 shrink-0">09:39:14</span>
            <span class="px-2 py-0.5 bg-blue-900 text-blue-400 text-xs rounded h-fit shrink-0">DATA</span>
            <span>Course data panel ready for database connection</span>
          </div>
          <div class="flex gap-4 border-b border-cyan-500/10 pb-3">
            <span class="text-gray-500 shrink-0">09:35:07</span>
            <span class="px-2 py-0.5 bg-purple-900 text-purple-400 text-xs rounded h-fit shrink-0">PAYMENT</span>
	            <span><?php echo $total_users; ?> user record(s) currently available in the database</span>
          </div>
          <div class="flex gap-4 border-b border-cyan-500/10 pb-3">
            <span class="text-gray-500 shrink-0">09:31:55</span>
            <span class="px-2 py-0.5 badge-closed text-xs rounded h-fit shrink-0">SECURITY</span>
	            <span class="text-red-400"><?php echo $admin_count; ?> admin account(s) registered</span>
          </div>
          <div class="flex gap-4 border-b border-cyan-500/10 pb-3">
            <span class="text-gray-500 shrink-0">09:28:40</span>
            <span class="px-2 py-0.5 badge-live text-xs rounded h-fit shrink-0">LOGIN</span>
	            <span><?php echo $_SESSION['username']; ?> is currently logged in</span>
          </div>
          <div class="flex gap-4 border-b border-cyan-500/10 pb-3">
            <span class="text-gray-500 shrink-0">09:24:11</span>
            <span class="px-2 py-0.5 bg-blue-900 text-blue-400 text-xs rounded h-fit shrink-0">DATA</span>
	            <span>Student table loaded: <span class="text-cyan-400"><?php echo $student_count; ?></span> student account(s)</span>
          </div>
          <div class="flex gap-4 border-b border-cyan-500/10 pb-3">
            <span class="text-gray-500 shrink-0">09:20:03</span>
            <span class="px-2 py-0.5 bg-amber-900 text-amber-400 text-xs rounded h-fit shrink-0">SYSTEM</span>
	            <span class="text-amber-400">Teacher table loaded: <?php echo $teacher_count; ?> teacher account(s)</span>
          </div>
          <div class="flex gap-4 border-b border-cyan-500/10 pb-3">
            <span class="text-gray-500 shrink-0">09:17:48</span>
            <span class="px-2 py-0.5 bg-purple-900 text-purple-400 text-xs rounded h-fit shrink-0">PAYMENT</span>
            <span>Scholarship disbursement $4,800 processed for STU-0412</span>
          </div>
          <div class="flex gap-4 pb-3">
            <span class="text-gray-500 shrink-0">09:12:19</span>
            <span class="px-2 py-0.5 badge-live text-xs rounded h-fit shrink-0">LOGIN</span>
            <span>Staff account data loaded from users table</span>
          </div>
        </div>
      </div>
    </div>

    <!-- ============================================================ -->
    <!-- PAGE: SYSTEM SETTINGS -->
    <!-- ============================================================ -->
    <div id="page-settings" class="page">
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Left: Settings Sections -->
        <div class="lg:col-span-2 space-y-8">

          <!-- General Settings -->
          <div class="bg-zinc-950 border border-cyan-500/30 rounded-xl p-6">
            <h3 class="text-xl mb-6 text-cyan-400">// GENERAL SETTINGS</h3>
            <div class="space-y-5">
              <div>
                <label class="block text-sm text-gray-400 mb-1">INSTITUTION NAME</label>
                <input type="text" value="ACADEMIA CYBER HIGH">
              </div>
              <div class="grid grid-cols-2 gap-4">
                <div>
                  <label class="block text-sm text-gray-400 mb-1">ACADEMIC YEAR</label>
                  <select><option>2025 - 2026</option><option>2026 - 2027</option></select>
                </div>
                <div>
                  <label class="block text-sm text-gray-400 mb-1">CURRENT TERM</label>
                  <select><option>TERM 2</option><option>TERM 1</option><option>TERM 3</option></select>
                </div>
              </div>
              <div>
                <label class="block text-sm text-gray-400 mb-1">ADMIN EMAIL</label>
                <input type="email" value="admin@academia.edu">
              </div>
              <div>
                <label class="block text-sm text-gray-400 mb-1">TIMEZONE</label>
                <select>
                  <option>UTC+2 (SAST - South Africa)</option>
                  <option>UTC+0 (GMT)</option>
                  <option>UTC-5 (EST)</option>
                </select>
              </div>
            </div>
          </div>

          <!-- Notification Settings -->
          <div class="bg-zinc-950 border border-cyan-500/30 rounded-xl p-6">
            <h3 class="text-xl mb-6 text-cyan-400">// NOTIFICATIONS</h3>
            <div class="space-y-5">
              <div class="flex justify-between items-center">
                <div><div class="text-sm">EMAIL ALERTS</div><div class="text-xs text-gray-400">Send system alerts to admin email</div></div>
                <label class="toggle"><input type="checkbox" checked><span class="slider"></span></label>
              </div>
              <div class="flex justify-between items-center border-t border-cyan-500/10 pt-4">
                <div><div class="text-sm">STUDENT ENROLMENT ALERTS</div><div class="text-xs text-gray-400">Notify when new student registers</div></div>
                <label class="toggle"><input type="checkbox" checked><span class="slider"></span></label>
              </div>
              <div class="flex justify-between items-center border-t border-cyan-500/10 pt-4">
                <div><div class="text-sm">PAYMENT NOTIFICATIONS</div><div class="text-xs text-gray-400">Alert on every transaction</div></div>
                <label class="toggle"><input type="checkbox" checked><span class="slider"></span></label>
              </div>
              <div class="flex justify-between items-center border-t border-cyan-500/10 pt-4">
                <div><div class="text-sm">SECURITY BREACH ALERTS</div><div class="text-xs text-gray-400">Immediate alert on suspicious activity</div></div>
                <label class="toggle"><input type="checkbox" checked><span class="slider"></span></label>
              </div>
              <div class="flex justify-between items-center border-t border-cyan-500/10 pt-4">
                <div><div class="text-sm">WEEKLY ANALYTICS REPORT</div><div class="text-xs text-gray-400">Automated summary every Monday</div></div>
                <label class="toggle"><input type="checkbox"><span class="slider"></span></label>
              </div>
            </div>
          </div>

          <!-- Academic Settings -->
          <div class="bg-zinc-950 border border-cyan-500/30 rounded-xl p-6">
            <h3 class="text-xl mb-6 text-cyan-400">// ACADEMIC CONFIG</h3>
            <div class="space-y-5">
              <div class="grid grid-cols-2 gap-4">
                <div>
                  <label class="block text-sm text-gray-400 mb-1">MIN PASS GRADE (%)</label>
                  <input type="number" value="50">
                </div>
                <div>
                  <label class="block text-sm text-gray-400 mb-1">MAX CLASS SIZE</label>
                  <input type="number" value="40">
                </div>
              </div>
              <div>
                <label class="block text-sm text-gray-400 mb-1">GRADING SCALE</label>
                <select>
                  <option>PERCENTAGE (0-100%)</option>
                  <option>GPA (0.0 - 4.0)</option>
                  <option>LETTER (A-F)</option>
                </select>
              </div>
              <div class="flex justify-between items-center border-t border-cyan-500/10 pt-4">
                <div><div class="text-sm">ALLOW LATE SUBMISSIONS</div><div class="text-xs text-gray-400">Students can submit after deadline</div></div>
                <label class="toggle"><input type="checkbox" checked><span class="slider"></span></label>
              </div>
              <div class="flex justify-between items-center border-t border-cyan-500/10 pt-4">
                <div><div class="text-sm">AI TUTOR MODULE</div><div class="text-xs text-gray-400">Enable AI-powered student assistance</div></div>
                <label class="toggle"><input type="checkbox" checked><span class="slider"></span></label>
              </div>
            </div>
          </div>

          <div class="flex gap-4">
            <button onclick="alert('Settings saved successfully!')" class="border border-green-500 text-green-400 px-8 py-3 hover:bg-green-950/30 transition-all text-lg">✓ SAVE CHANGES</button>
            <button onclick="alert('Settings reset to defaults!')" class="border border-gray-500 text-gray-400 px-8 py-3 hover:bg-gray-900/30 transition-all text-lg">↺ RESET DEFAULTS</button>
          </div>
        </div>

        <!-- Right: System Info -->
        <div class="space-y-6">
          <div class="bg-zinc-950 border border-cyan-500/30 rounded-xl p-6">
            <h3 class="text-xl mb-4 neon-text">SYSTEM INFO</h3>
            <div class="space-y-3 text-sm">
              <div class="flex justify-between border-b border-cyan-500/10 pb-2"><span class="text-gray-400">VERSION</span><span>v1.0.0</span></div>
              <div class="flex justify-between border-b border-cyan-500/10 pb-2"><span class="text-gray-400">DATABASE</span><span class="text-green-400">CONNECTED</span></div>
              <div class="flex justify-between border-b border-cyan-500/10 pb-2"><span class="text-gray-400">STORAGE USED</span><span>48.2 GB / 200 GB</span></div>
              <div class="flex justify-between border-b border-cyan-500/10 pb-2"><span class="text-gray-400">UPTIME</span><span class="text-green-400">99.96%</span></div>
              <div class="flex justify-between border-b border-cyan-500/10 pb-2"><span class="text-gray-400">LAST BACKUP</span><span>2h ago</span></div>
              <div class="flex justify-between"><span class="text-gray-400">SERVER NODES</span><span>7 active</span></div>
            </div>
          </div>

          <div class="bg-zinc-950 border border-cyan-500/30 rounded-xl p-6">
            <h3 class="text-xl mb-4">STORAGE USAGE</h3>
            <div class="space-y-3">
              <div><div class="flex justify-between text-sm mb-1"><span>Student Records</span><span>18.4 GB</span></div><div class="progress-bar"><div class="progress-fill" style="width:38%"></div></div></div>
              <div><div class="flex justify-between text-sm mb-1"><span>Course Materials</span><span>22.1 GB</span></div><div class="progress-bar"><div class="progress-fill" style="width:46%"></div></div></div>
              <div><div class="flex justify-between text-sm mb-1"><span>Assignments</span><span>5.8 GB</span></div><div class="progress-bar"><div class="progress-fill" style="width:12%"></div></div></div>
              <div><div class="flex justify-between text-sm mb-1"><span>Audit Logs</span><span>1.9 GB</span></div><div class="progress-bar"><div class="progress-fill" style="width:4%"></div></div></div>
            </div>
          </div>

          <div class="bg-zinc-950 border border-red-500/30 rounded-xl p-6">
            <h3 class="text-xl mb-4 text-red-400">DANGER ZONE</h3>
            <div class="space-y-3">
              <button onclick="alert('Backup initiated!')" class="w-full border border-amber-500/50 py-3 text-amber-400 hover:bg-amber-950/30 transition-all text-sm">↓ MANUAL BACKUP</button>
              <button onclick="confirm('Clear ALL session data?') && alert('Sessions cleared!')" class="w-full border border-red-500/50 py-3 text-red-400 hover:bg-red-950/30 transition-all text-sm">✕ CLEAR ALL SESSIONS</button>
              <button onclick="confirm('Factory reset? This cannot be undone!') && alert('Reset cancelled for your safety!')" class="w-full border border-red-600 py-3 text-red-500 hover:bg-red-950/30 transition-all text-sm">⚠ FACTORY RESET</button>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div><!-- end p-8 -->
</div><!-- end main content -->

<script>
  const pages = ['dashboard','courses','students','staff','analytics','audit','settings'];
  const titles = {
    dashboard: 'ADMIN DASHBOARD',
    courses: 'COURSE MANAGEMENT',
    students: 'STUDENT REGISTRY',
    staff: 'STAFF PORTAL',
    analytics: 'ANALYTICS',
    audit: 'AUDIT LOGS',
    settings: 'SYSTEM SETTINGS'
  };

  function showPage(id) {
    pages.forEach(p => {
      document.getElementById('page-' + p).classList.remove('active');
      document.getElementById('nav-' + p).classList.remove('active');
    });
    document.getElementById('page-' + id).classList.add('active');
    document.getElementById('nav-' + id).classList.add('active');
    document.getElementById('page-title').textContent = titles[id];
    window.scrollTo(0, 0);
  }

  // Live clock
  const timeEl = document.getElementById('current-time');
  setInterval(() => {
    timeEl.textContent = new Date().toLocaleTimeString('en-US', { hour12: false });
  }, 1000);

  console.log('%cACADEMIA ADMIN CONSOLE CONNECTED', 'color: #ff00aa; font-size: 14px;');
</script>
</body>
</html>
