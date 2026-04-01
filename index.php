<?php 
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

include('config.php'); 
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

// 1. Get ID from session
$admin_id_session = $_SESSION['admin_id'] ?? 1; 

// 2. Fetch data using the correct column 'nama' as per your database
$query_header = mysqli_query($conn, "SELECT * FROM admin_profile WHERE id = '$admin_id_session'");
$admin_data = mysqli_fetch_assoc($query_header);

// 3. AUTO-FIX: If the ID is not found in DB (prevents null offset errors)
if (!$admin_data) {
    $backup_query = mysqli_query($conn, "SELECT * FROM admin_profile ORDER BY id DESC LIMIT 1");
    $admin_data = mysqli_fetch_assoc($backup_query);
    if ($admin_data) {
        $_SESSION['admin_id'] = $admin_data['id'];
        $_SESSION['admin_name'] = $admin_data['nama'];
    }
}

// 4. Final variable assignment for the UI
$display_name = $admin_data['nama'] ?? 'Admin User';
$header_img = (!empty($admin_data['profile_image']) && file_exists('uploads/'.$admin_data['profile_image'])) 
    ? 'uploads/'.$admin_data['profile_image'].'?v='.time() 
    : 'https://ui-avatars.com/api/?name='.urlencode($display_name).'&background=a855f7&color=fff&bold=true';

function timeAgo($timestamp) {
    if(!$timestamp) return "Just now";
    $time_ago = strtotime($timestamp);
    $current_time = time();
    $time_difference = $current_time - $time_ago;
    $seconds = $time_difference;
    $minutes = round($seconds / 60);           
    $hours = round($seconds / 3600);           
    $days = round($seconds / 86400);           

    if($seconds <= 60) return "Just now";
    else if($minutes <= 60) return "$minutes mins";
    else if($hours <= 24) return "$hours hours";
    else if($days <= 7) return "$days days";
    else return date('d M Y', $time_ago);
}
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UPTM ADMIN | Command Center</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        * { font-family: 'Inter', sans-serif; transition: all 0.2s ease; }
        
        /* HIDE GOOGLE TRANSLATE UGLY BAR & LOGO */
        .goog-te-banner-frame, #goog-gt-tt, .skiptranslate { display: none !important; }
        body { top: 0px !important; position: static !important; background-color: #0b0c10; color: #e2e8f0; }
        
        .sidebar-bg { background-color: #111216; border-right: 1px solid rgba(255,255,255,0.05); }
        .header-bg { background-color: rgba(11, 12, 16, 0.8); backdrop-filter: blur(12px); border-bottom: 1px solid rgba(255,255,255,0.05); }
        .nav-link { color: #8b92a5; }
        .nav-link:hover { background-color: rgba(255,255,255,0.03); color: #fff; }
        .nav-link-active { 
            background: linear-gradient(90deg, rgba(168, 85, 247, 0.1) 0%, transparent 100%);
            color: #fff !important; 
            border-left: 3px solid #a855f7;
        }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-thumb { background: #2d3748; border-radius: 10px; }
    </style>

<script>
    // FUNGSI TRANSLATE BARU (Sapu Bersih Guna Enjin Google)
    function changeLanguage(langCode) {
        // Simpan pilihan dalam browser
        localStorage.setItem('selectedLang', langCode);
        
        // Tembak cookie Google Translate supaya dia auto-tukar
        document.cookie = "googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;"; // Clear lama
        if (langCode !== 'en') {
            document.cookie = `googtrans=/en/${langCode}; path=/;`; // Set baru
        }
        
        // Reload page supaya Google Translate sapu semua kotak tengah
        window.location.reload();
    }

    function googleTranslateElementInit() {
        new google.translate.TranslateElement({ 
            pageLanguage: 'en', 
            includedLanguages: 'en,ms', 
            autoDisplay: false 
        }, 'google_translate_element');
    }

    function toggleSettings() {
        document.getElementById('settings-panel').classList.toggle('translate-x-full');
        document.getElementById('settings-overlay').classList.toggle('hidden');
    }

    function confirmReset() {
        if (confirm("WARNING: All data will be deleted permanently. Proceed?")) {
            window.location.href = "pages_proses_reset.php";
        }
    }

    function liveSearch() {
        const searchTerm = document.getElementById('systemSearch').value.toLowerCase();
        const items = document.querySelectorAll('.content-card, .news-card, tr'); 
        items.forEach(item => {
            const text = item.innerText.toLowerCase();
            item.style.display = text.includes(searchTerm) ? '' : 'none';
        });
    }

    document.addEventListener("DOMContentLoaded", () => {
        // Semak bahasa apa yang aktif sekarang untuk serlahkan butang
        const savedLang = localStorage.getItem('selectedLang') || 'en';
        
        // --- LOGIC LOADING SCREEN ---
        const loaderText = document.getElementById('loading-text');
        if (savedLang === 'ms') {
            loaderText.innerText = "INITIALIZING SYSTEM..."; // Change to Malay if you prefer: "MEMUATKAN SISTEM..."
        }

        // Hilangkan loading screen lepas 1.5 saat (Bagi Google Translate siap kerja)
        setTimeout(() => {
            const loader = document.getElementById('page-loader');
            loader.style.opacity = '0';
            setTimeout(() => {
                loader.style.display = 'none';
                document.getElementById('real-content').classList.remove('hidden');
            }, 500); // Masa untuk animasi fade out
        }, 1500); // 1.5 saat delay
        // -----------------------------
        
        document.querySelectorAll('[id^="btn-"]').forEach(btn => {
            btn.className = "p-4 rounded-xl bg-white/5 border border-white/5 text-gray-500 font-bold hover:bg-white/10 transition-all flex flex-col items-center justify-center";
        });
        const activeBtn = document.getElementById('btn-' + savedLang);
        if(activeBtn) {
            activeBtn.className = "p-4 rounded-xl bg-purple-500/10 border border-purple-500/30 text-purple-400 font-bold shadow-sm transition-all flex flex-col items-center justify-center";
        }
        
    });
</script>
</head>
<body class="flex h-screen overflow-hidden text-sm relative">

    <div id="page-loader" class="fixed inset-0 z-[9999] flex flex-col items-center justify-center transition-opacity duration-500" style="background-color: #0b0c10;">
        <div class="w-12 h-12 border-4 border-purple-500/30 border-t-purple-500 rounded-full animate-spin mb-4"></div>
        <p id="loading-text" class="text-purple-400 font-bold tracking-[0.2em] text-xs animate-pulse">INITIALIZING...</p>
    </div>

    <div id="settings-overlay" onclick="toggleSettings()" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-[200]"></div>
    
    <aside id="settings-panel" class="fixed right-0 top-0 h-full w-80 bg-[#16181d] z-[210] translate-x-full p-8 border-l border-white/5 transition-transform duration-300 shadow-2xl">
        <div class="flex justify-between items-center mb-10">
            <h2 class="text-lg font-semibold text-white">System Settings</h2>
            <button onclick="toggleSettings()" class="text-gray-400 hover:text-white"><i class="fas fa-times"></i></button>
        </div>
        
        <div id="google_translate_element" style="display:none;"></div>
        
        <div class="grid grid-cols-2 gap-4 mb-10">
            <button onclick="changeLanguage('en')" id="btn-en" class="p-4 rounded-xl">
                <i class="fas fa-globe-americas mb-2 text-xl"></i><span class="text-[10px] font-bold uppercase tracking-widest">English</span>
            </button>
            <button onclick="changeLanguage('ms')" id="btn-ms" class="p-4 rounded-xl">
                <i class="fas fa-language mb-2 text-xl"></i><span class="text-[10px] font-bold uppercase tracking-widest">B. Melayu</span>
            </button>
        </div>
        <div class="pt-6 border-t border-white/5">
            <p class="text-[10px] font-bold text-gray-600 uppercase tracking-widest mb-4">Maintenance Zone</p>
            <button onclick="confirmReset()" class="w-full py-3 rounded-lg bg-red-500/10 border border-red-500/20 text-red-400 hover:bg-red-500 hover:text-white transition-colors text-xs font-semibold uppercase tracking-widest">
                Factory Reset Database
            </button>
        </div>
    </aside>

    <aside class="sidebar-bg w-64 flex flex-col h-screen py-6 px-4 shrink-0 z-50 relative">
        <div class="flex items-center gap-3 mb-10 px-4">
            <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center overflow-hidden p-1 shadow-lg">
                <img src="assets/uptm_logo.png" alt="UPTM Logo" class="w-full h-full object-contain">
            </div>
            <h1 class="text-lg font-bold text-white tracking-wide">UPTM<span class="text-purple-500 font-normal italic">Admin</span></h1>
        </div>
        <nav class="flex-1 space-y-1">
            <a href="?page=dashboard" class="flex items-center px-4 py-3 rounded-xl transition-all nav-link <?= $page == 'dashboard' ? 'nav-link-active' : '' ?>">
                <i class="fas fa-th-large w-6"></i> <span class="ml-2">Dashboard Overview</span>
            </a>
            <p class="px-4 pt-6 pb-2 text-[10px] uppercase tracking-widest text-gray-600 font-semibold">Management</p>
            <a href="?page=news" class="flex items-center px-4 py-3 rounded-xl transition-all nav-link <?= $page == 'news' ? 'nav-link-active' : '' ?>">
                <i class="fas fa-bullhorn w-6"></i> <span class="ml-2">Uni News</span>
            </a>
            <a href="?page=content" class="flex items-center px-4 py-3 rounded-xl transition-all nav-link <?= $page == 'content' ? 'nav-link-active' : '' ?>">
                <i class="fas fa-folder-open w-6"></i> <span class="ml-2">System Content</span>
            </a>
            <a href="?page=satisfaction" class="flex items-center px-4 py-3 rounded-xl transition-all nav-link <?= $page == 'satisfaction' ? 'nav-link-active' : '' ?>">
                <i class="fas fa-chart-line w-6"></i> <span class="ml-2">Satisfaction Analysis</span>
            </a>
            <p class="px-4 pt-6 pb-2 text-[10px] uppercase tracking-widest text-gray-600 font-semibold">Security</p>
            <a href="?page=profile" class="flex items-center px-4 py-3 rounded-xl transition-all nav-link <?= $page == 'profile' ? 'nav-link-active' : '' ?>">
                <i class="fas fa-user-shield w-6"></i> <span class="ml-2">Admin Profile</span>
            </a>
            <a href="#" onclick="toggleSettings()" class="flex items-center px-4 py-3 rounded-xl transition-all nav-link">
                <i class="fas fa-sliders-h w-6"></i> <span class="ml-2">System Settings</span>
            </a>
        </nav>
        <div class="mt-auto pt-4 border-t border-white/5">
            <a href="logout.php" class="flex items-center px-4 py-3 rounded-xl text-rose-400/80 hover:bg-rose-500/10 hover:text-rose-400 transition-all">
                <i class="fas fa-power-off w-6"></i> <span class="ml-2">Log out</span>
            </a>
        </div>
    </aside>

    <div class="flex-1 flex flex-col relative overflow-hidden">
        <header class="h-20 px-8 flex justify-between items-center header-bg shrink-0 z-40">
            <div>
                <?php if (in_array($page, ['news', 'content'])): ?>
                    <div class="bg-[#16181d] border border-white/5 rounded-xl px-4 py-2.5 flex items-center w-96 text-gray-400 focus-within:border-purple-500/50 transition-all">
                        <i class="fas fa-search text-xs mr-3"></i>
                        <input type="text" id="systemSearch" oninput="liveSearch()" placeholder="Search <?= $page ?> logs..." class="bg-transparent border-none outline-none w-full text-xs text-white">
                    </div>
                <?php else: ?>
                    <div class="flex items-center gap-2 text-gray-500">
                        <i class="fas fa-shield-alt text-xs"></i>
                        <span class="text-[10px] font-bold uppercase tracking-widest">UPTM Secure Session</span>
                    </div>
                <?php endif; ?>
            </div>
            <div class="flex items-center gap-6">
                <div class="flex items-center gap-3 pl-4 border-l border-white/10 cursor-pointer group" onclick="window.location.href='?page=profile'">
                    <div class="text-right">
                        <p class="text-sm font-semibold text-gray-200"><?= htmlspecialchars($display_name) ?></p>
                        <p class="text-[10px] text-gray-500">Master Root</p>
                    </div>
                    <img src="<?= $header_img ?>" class="w-10 h-10 rounded-full border-2 border-white/5 group-hover:border-purple-500/50 transition-all object-cover">
                </div>
            </div>
        </header>

        <main class="p-8 overflow-y-auto h-full scroll-smooth">
            <div id="real-content" class="hidden">
                <?php 
                $file = "pages_$page.php";
                include(file_exists($file) ? $file : 'pages_dashboard.php');
                ?>
            </div>
        </main>
    </div>

    <script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
</body>
</html>