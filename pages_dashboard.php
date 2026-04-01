<?php 
include('config.php'); 

// 1. SET DEFAULT VALUES
// If the database is down, these will remain 0 so the page doesn't crash.
$count_news = 0;
$count_content = 0;
$count_sat = 0;

// 2. KIRA DATA DARI DATABASE SECARA REAL-TIME (ONLY IF DB IS ALIVE)
if ($conn) {
    // Update query untuk cover kategori baru (IMPORTANT) dan lama (News/PENTING)
    $count_news_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM contents WHERE kategori IN ('News', 'Berita', 'IMPORTANT', 'PENTING')");
    $count_news = $count_news_query ? mysqli_fetch_assoc($count_news_query)['total'] : 0;

    $count_content_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM contents");
    $count_content = $count_content_query ? mysqli_fetch_assoc($count_content_query)['total'] : 0;

    $res_sat = mysqli_query($conn, "SELECT COUNT(*) as total FROM user_satisfaction");
    $count_sat = ($res_sat) ? mysqli_fetch_assoc($res_sat)['total'] : 0;
}

// 3. LOGIK KESIHATAN SISTEM (SYSTEM HEALTH)
if ($conn && mysqli_ping($conn)) {
    $h_status = "Operational";
    $h_color = "emerald";
    $h_icon = "fa-check-circle";
    $h_desc = "Database Connected";
} else {
    $h_status = "System Error";
    $h_color = "red";
    $h_icon = "fa-exclamation-triangle";
    $h_desc = "Database Offline";
}
?>

<div class="mb-8">
    <h2 class="text-2xl font-bold text-white tracking-wide">Dashboard Overview</h2>
    <p class="text-gray-500 text-sm mt-1">Monitor key metrics and system performance</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-4 gap-5 mb-8">
    
    <div class="bg-[#16181d] border border-white/5 rounded-2xl p-6 relative overflow-hidden group">
        <div class="absolute -top-10 -right-10 w-32 h-32 bg-purple-500/10 blur-3xl rounded-full group-hover:bg-purple-500/20 transition-all"></div>
        
        <div class="flex items-center gap-3 mb-4">
            <div class="w-8 h-8 bg-white/5 rounded-lg flex items-center justify-center text-gray-400">
                <i class="fas fa-layer-group text-sm"></i>
            </div>
        </div>
        <p class="text-xs text-gray-500 font-medium mb-1">Total Content</p>
        <div class="flex items-end justify-between">
            <h3 class="text-3xl font-semibold text-white"><?= $count_content ?></h3>
            <span class="text-[10px] font-medium text-purple-400 bg-purple-400/10 px-2 py-0.5 rounded flex items-center gap-1">
                <i class="fas fa-database"></i> Database
            </span>
        </div>
    </div>

    <div class="bg-[#16181d] border border-white/5 rounded-2xl p-6 relative overflow-hidden group">
        <div class="absolute -top-10 -right-10 w-32 h-32 bg-blue-500/10 blur-3xl rounded-full group-hover:bg-blue-500/20 transition-all"></div>
        
        <div class="flex items-center gap-3 mb-4">
            <div class="w-8 h-8 bg-white/5 rounded-lg flex items-center justify-center text-gray-400">
                <i class="fas fa-bullhorn text-sm"></i>
            </div>
        </div>
        <p class="text-xs text-gray-500 font-medium mb-1">Important / News</p>
        <div class="flex items-end justify-between">
            <h3 class="text-3xl font-semibold text-white"><?= $count_news ?></h3>
            <span class="text-[10px] font-medium text-blue-400 bg-blue-400/10 px-2 py-0.5 rounded flex items-center gap-1">
                <i class="fas fa-broadcast-tower"></i> Live
            </span>
        </div>
    </div>

    <div class="bg-[#16181d] border border-white/5 rounded-2xl p-6 relative overflow-hidden group">
        <div class="absolute -top-10 -right-10 w-32 h-32 bg-pink-500/10 blur-3xl rounded-full group-hover:bg-pink-500/20 transition-all"></div>
        
        <div class="flex items-center gap-3 mb-4">
            <div class="w-8 h-8 bg-white/5 rounded-lg flex items-center justify-center text-gray-400">
                <i class="fas fa-comment-dots text-sm"></i>
            </div>
        </div>
        <p class="text-xs text-gray-500 font-medium mb-1">Feedback Received</p>
        <div class="flex items-end justify-between">
            <h3 class="text-3xl font-semibold text-white"><?= $count_sat ?></h3>
            <span class="text-[10px] font-medium text-pink-400 bg-pink-400/10 px-2 py-0.5 rounded flex items-center gap-1">
                <i class="fas fa-users"></i> Users
            </span>
        </div>
    </div>

    <div class="bg-[#16181d] border border-white/5 rounded-2xl p-6 relative overflow-hidden group">
        <div class="absolute -top-10 -right-10 w-32 h-32 bg-<?= $h_color ?>-500/5 blur-3xl rounded-full transition-all"></div>

        <div class="flex items-center gap-3 mb-4 relative z-10">
            <div class="w-8 h-8 bg-<?= $h_color ?>-500/10 rounded-lg flex items-center justify-center text-<?= $h_color ?>-400">
                <i class="fas <?= $h_icon ?> text-sm"></i>
            </div>
        </div>
        <p class="text-xs text-gray-500 font-medium mb-1 relative z-10">System Health</p>
        <div class="flex items-end justify-between relative z-10">
            <h3 class="text-2xl font-semibold text-white mt-1"><?= $h_status ?></h3>
        </div>
    </div>
</div>

<div class="flex items-center justify-between text-[11px] text-gray-500 mt-10 border-t border-white/5 pt-4">
    <div class="flex items-center gap-4">
        <span class="bg-<?= $h_color ?>-500/10 text-<?= $h_color ?>-400 px-3 py-1 rounded-md border border-<?= $h_color ?>-500/20 flex items-center gap-2">
            <i class="fas fa-server"></i> <?= $h_desc ?>
        </span>
        <span><i class="fas fa-sync-alt mr-1"></i> Last sync: <?= date('h:i A') ?></span>
    </div>
    <div class="flex items-center gap-4">
        <span><i class="fas fa-shield-alt text-emerald-400 mr-1"></i> Security Status: Secure</span>
        <span>OACS Admin v2.5</span>
    </div>
</div>