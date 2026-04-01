<?php 
// Include database configuration at the very top of your index.php file:
require_once('../config.php');

function getStatus($id) {
    return ($id % 2 == 0) ? "Just now" : "1 hour ago";
}

$page = isset($_GET['page']) ? $_GET['page'] : 'home';

// Logic to save Satisfaction feedback
if(isset($_POST['hantar_feedback'])){
    $rating = mysqli_real_escape_string($conn, $_POST['rating']);
    
    // Using 'komen' because that is the name in your HTML <textarea name="komen">
    $komen_text = mysqli_real_escape_string($conn, $_POST['komen']); 
    
    // Database column is 'komen' and 'tarikh_hantar' based on your database structure
    $query = "INSERT INTO user_satisfaction (rating, komen, tarikh_hantar) 
              VALUES ('$rating', '$komen_text', NOW())";
    
    if(mysqli_query($conn, $query)){
        header("Location: ?page=satisfaction&status=success");
        exit();
    } else {
        echo "Database Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UPTM - Student Portal</title> 
    <script src="../assets/tailwind.js"></script>
    <link rel="stylesheet" href="../assets/css/all.min.css">
<style>
    /* --- CORE FEATURES (DON'T TOUCH) --- */
    @keyframes float3d { 0%, 100% { transform: translateY(0) rotateY(15deg); } 50% { transform: translateY(-15px) rotateY(-15deg); } }
    .robot-3d { animation: float3d 4s ease-in-out infinite; perspective: 1000px; }
    .chat-container::-webkit-scrollbar { width: 4px; }
    .chat-container::-webkit-scrollbar-thumb { background: #e5e7eb; border-radius: 10px; }
    .glass-input { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(10px); }
    .modal-active { display: flex !important; animation: fadeIn 0.3s ease-out; }
    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    .line-clamp-3 { display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

    /* VOICE ANIMATION */
    @keyframes pulse-red { 0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7); } 70% { transform: scale(1.1); box-shadow: 0 0 0 10px rgba(239, 68, 68, 0); } 100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); } }
    .mic-active { animation: pulse-red 1.5s infinite; background-color: #ef4444 !important; color: white !important; }

    /* --- MOBILE RESPONSIVE (LIGHT MODE DEFAULT) --- */
    @media (max-width: 768px) {
        /* 1. Reset Sidebars */
        aside.w-20 { display: none !important; }
        aside.w-85 { display: block !important; width: 0 !important; padding: 0 !important; border: none !important; background: none !important; overflow: visible !important; }
        aside.w-85 .desktop-only-content { display: none !important; }

        /* Floating Robot */
        aside.w-85 .mt-auto.flex.flex-col.items-center {
            display: flex !important; position: fixed !important; bottom: 150px !important; right: 15px !important; z-index: 200 !important; transform: scale(0.5) !important; pointer-events: none !important;
        }
        aside.w-85 .mt-auto .mb-4 { display: none !important; }

        /* 2. Main Layout (Force Light Colors Here) */
        main { width: 100vw !important; height: 100vh !important; background-color: #ffffff !important; }
        header { padding: 12px 15px !important; background-color: rgba(255, 255, 255, 0.95) !important; border-bottom: 1px solid #f3f4f6 !important; }
        header p { display: none !important; }
        header h1 { font-size: 1.1rem !important; color: #111827 !important; } /* Force dark text in light mode */

        #chatWindow { padding-bottom: 180px !important; background-color: #f8fafc !important; }

        /* 3. Input Bar (Light Mode) */
        .absolute.bottom-0.left-0.right-0.p-8.bg-gradient-to-t {
            background-color: #ffffff !important; 
            background-image: none !important;
            position: fixed !important; bottom: 65px !important; padding: 12px 15px !important; z-index: 50 !important; border-top: 1px solid #f3f4f6 !important;
        }

        /* 4. Auto-chat Buttons (Light Mode) */
        .flex.gap-2.mb-4.overflow-x-auto { margin-bottom: 8px !important; padding-bottom: 2px !important; }
        .flex.gap-2.mb-4.overflow-x-auto button {
            background: #ffffff !important; color: #475569 !important; border: 1px solid #e2e8f0 !important; font-size: 8px !important; padding: 4px 10px !important; border-radius: 20px !important;
        }

        /* 5. Input Box (Light Mode) */
        input#userInput {
            background: #ffffff !important; border: 1px solid #e2e8f0 !important; color: #1f2937 !important; height: 50px !important; border-radius: 15px !important; padding-right: 110px !important; font-size: 13px !important;
        }

        /* 6. Mic & Send Buttons */
        .absolute.right-4.top-3 { top: 50% !important; transform: translateY(-50%) !important; right: 10px !important; display: flex !important; gap: 6px !important; align-items: center !important; height: auto !important; }
        #voiceBtn, button[onclick="sendMessage()"] { width: 38px !important; height: 38px !important; min-width: 38px !important; border-radius: 12px !important; display: flex !important; align-items: center !important; justify-content: center !important; margin: 0 !important; padding: 0 !important; }
        #voiceBtn i, button[onclick="sendMessage()"] i { font-size: 13px !important; }
        #voiceBtn { background-color: #f3f4f6 !important; color: #6b7280 !important; }

        /* 7. Nav Bar (Remains Dark) */
        #mobile-nav { display: flex !important; position: fixed !important; bottom: 0 !important; left: 0 !important; right: 0 !important; height: 65px !important; background: #1a1f2b !important; border-top: 1px solid rgba(255,255,255,0.1) !important; z-index: 100 !important; padding-bottom: env(safe-area-inset-bottom); }
    }
</style>
</head>
<body class="bg-[#f3f7fa] h-screen flex overflow-hidden font-sans">

    <div id="toast-container" class="fixed top-5 right-5 z-[9999] flex flex-col gap-3 pointer-events-none"></div>

    <aside class="w-20 bg-[#1a1f2b] flex flex-col items-center py-8 gap-8 border-r border-gray-800 shrink-0">
        <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white font-black shadow-lg shadow-blue-600/20">U</div>
        <nav class="flex flex-col gap-6 text-gray-500">
            <a href="index.php" class="<?= $page == 'home' ? 'text-blue-500 bg-blue-500/10' : 'hover:text-white' ?> p-3 rounded-xl transition-all" title="Home">
                <i class="fas fa-home text-xl"></i>
            </a>
            <a href="?page=news" class="<?= $page == 'news' ? 'text-blue-500 bg-blue-500/10' : 'hover:text-white' ?> p-3 rounded-xl transition-all" title="University News">
                <i class="fas fa-newspaper text-xl"></i>
            </a>
            <a href="?page=resources" class="<?= $page == 'resources' ? 'text-blue-500 bg-blue-500/10' : 'hover:text-white' ?> p-3 rounded-xl transition-all" title="Digital Resources">
                <i class="fas fa-folder-open text-xl"></i>
            </a>
            <a href="?page=satisfaction" class="<?= $page == 'satisfaction' ? 'text-blue-500 bg-blue-500/10' : 'hover:text-white' ?> p-3 rounded-xl transition-all" title="Satisfaction Survey">
                <i class="fas fa-comment-alt text-xl"></i>
            </a>
            <button onclick="openSettings()" class="hover:text-white transition-all mt-auto pb-4" title="Settings">
                <i class="fas fa-cog text-xl hover:rotate-90 transition-transform duration-500"></i>
            </button>
        </nav>
    </aside>

    <main class="flex-1 flex flex-col bg-[#f8fafc] overflow-hidden relative z-0">
        <header class="px-8 py-6 border-b border-gray-100 flex justify-between items-center bg-white/80 backdrop-blur-md sticky top-0 z-20">
            <div>
                <h1 class="text-2xl font-black text-gray-900 tracking-tight uppercase">UPTM Chat Assistant</h1>
                <p class="text-gray-400 text-[10px] uppercase tracking-[0.2em] font-bold">Trusted • Caring • Resilient • Respected</p>
            </div>
            <div class="flex items-center gap-3">
                <span class="bg-blue-50 px-4 py-1.5 rounded-full text-[10px] font-black text-blue-600 border border-blue-100 uppercase tracking-widest">Active Student</span>
                
                <div class="relative group">
                    <div class="relative cursor-pointer p-2 hover:bg-gray-100 rounded-xl transition-all" id="notif-dropdown-btn">
                        <i class="fas fa-bell text-gray-400 text-xl"></i>
                        <span id="notif-badge" class="absolute top-1 right-1 bg-red-500 text-white text-[9px] font-black rounded-full px-1.5 py-0.5 hidden border-2 border-white">0</span>
                    </div>

                    <div id="notif-dropdown" class="absolute right-0 mt-4 w-80 bg-white rounded-[2rem] shadow-[0_20px_50px_rgba(0,0,0,0.15)] border border-gray-100 hidden flex-col overflow-hidden z-50 animate-in slide-in-from-top-4 duration-300">
                        <div class="p-5 bg-[#1a1f2b] text-white flex justify-between items-center">
                            <h4 class="text-[10px] font-black uppercase tracking-[0.2em]">Latest Updates</h4>
                            <i class="fas fa-circle-check text-blue-400 text-xs"></i>
                        </div>
                        <div class="p-2">
                            <div class="bg-[#f8fafc] p-5 rounded-[1.5rem] border border-gray-100 hover:bg-white hover:shadow-md transition-all duration-300">
                                <div class="flex items-start gap-3">
                                    <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white shrink-0 shadow-lg shadow-blue-200">
                                        <i class="fas fa-bullhorn text-sm"></i>
                                    </div>
                                    <div class="flex-1 overflow-hidden">
                                        <h3 id="drop-title" class="text-xs font-black text-gray-900 uppercase truncate mb-1 italic">No New Updates</h3>
                                        <p id="drop-desc" class="text-[11px] text-gray-500 leading-relaxed line-clamp-3">Check back later for official campus announcements.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="p-4 text-center border-t border-gray-50">
                            <button onclick="window.location.href='?page=news'" class="text-[10px] font-black text-blue-600 uppercase tracking-widest hover:text-[#1a1f2b] transition-colors">
                                View News Center <i class="fas fa-chevron-right ml-2 text-[8px]"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <?php if ($page == 'home'): ?>
            <div class="absolute inset-0 flex items-center justify-center pointer-events-none z-0 mt-10">
                <img src="../assets/uptm_logo.png" alt="UPTM Logo" class="w-64 h-64 object-contain opacity-[0.10]">
            </div>
        <?php endif; ?>

        <div id="chatWindow" class="flex-1 p-8 overflow-y-auto chat-container space-y-10 bg-transparent pb-48 relative z-10">
            <?php if ($page == 'home'): ?>
                
                <div id="chatPlaceholder" class="h-full flex flex-col items-center justify-center pointer-events-none mt-10">
                    <h2 class="text-2xl font-black text-gray-400 opacity-50 tracking-[0.2em] uppercase">Start a Conversation</h2>
                </div>

            <?php elseif ($page == 'news'): ?>
                <div class="mb-10">
                    <h2 class="text-3xl font-black text-gray-900 tracking-tight">University News</h2>
                    <p class="text-gray-500 text-sm mt-1">Stay updated with official announcements and events.</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <?php
                    $news_res = @mysqli_query($conn, "SELECT * FROM contents ORDER BY id DESC");
                    if($news_res):
                    while($news = mysqli_fetch_assoc($news_res)):
                        
                        // LOGIK BARU: Pecahkan koma, ambil gambar pertama sahaja
                        $senarai_gambar = explode(",", $news['gambar']);
                        $gambar_pertama = trim($senarai_gambar[0]);
                        
                        $imgFile = !empty($gambar_pertama) ? "../uploads/" . $gambar_pertama : 'https://via.placeholder.com/400x200?text=No+Image';
                        $kategori_text = !empty($news['kategori']) ? trim($news['kategori']) : 'GENERAL';
                    ?>
                    <div class="bg-white rounded-[2.5rem] border border-gray-100 overflow-hidden shadow-sm hover:shadow-xl transition-all duration-500 group flex flex-col">
                        <div class="h-48 overflow-hidden bg-gray-200 relative">
                            <img src="<?= $imgFile ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                            <span class="absolute top-4 left-4 bg-blue-600 text-white text-[9px] font-black px-3 py-1 rounded-full uppercase shadow-lg shadow-blue-500/20">
                                <?= htmlspecialchars($kategori_text) ?>
                            </span>
                        </div>
                        <div class="p-6 flex-1 flex flex-col">
                            <h3 class="font-black text-gray-900 mb-3 leading-tight uppercase text-sm tracking-tight"><?= htmlspecialchars($news['tajuk']) ?></h3>
                            <p class="text-gray-500 text-xs leading-relaxed line-clamp-3 mb-6"><?= htmlspecialchars(strip_tags($news['penerangan'])) ?></p>
                            <div class="mt-auto pt-4 border-t border-gray-50 flex justify-between items-center text-[9px] text-gray-400 font-bold uppercase">
                                <span><i class="far fa-calendar-alt mr-1"></i> <?= date('d M Y', strtotime($news['tarikh_kemaskini'])) ?></span>
                                <button onclick="openNewsModal('<?= htmlspecialchars($news['tajuk'], ENT_QUOTES) ?>', '<?= htmlspecialchars($news['penerangan'], ENT_QUOTES) ?>', '<?= $imgFile ?>')" class="text-blue-600 hover:translate-x-1 transition-transform font-black">View More <i class="fas fa-chevron-right text-[7px] ml-1"></i></button>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; endif; ?>
                </div>
            <?php elseif ($page == 'resources'): ?>
                <div class="mb-10">
                    <h2 class="text-3xl font-black text-gray-900 tracking-tight">Digital Academic Resources</h2>
                    <p class="text-gray-500 text-sm mt-1">Download official campus media and documents.</p>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    <?php
                    $gallery_res = @mysqli_query($conn, "SELECT gambar FROM contents WHERE gambar IS NOT NULL AND gambar != '' ORDER BY id DESC");
                    if($gallery_res && mysqli_num_rows($gallery_res) > 0):
                        while($g = mysqli_fetch_assoc($gallery_res)):
                            
                            // LOGIK BARU: Looping untuk paparkan semua gambar dalam array koma
                            $senarai_gambar_res = explode(",", $g['gambar']);
                            foreach($senarai_gambar_res as $img_item):
                                $img_item = trim($img_item);
                                if(empty($img_item)) continue;
                                $imgPath = "../uploads/" . $img_item;
                    ?>
                        <div class="group relative aspect-square bg-gray-100 rounded-[2.5rem] overflow-hidden border border-gray-100 shadow-sm hover:shadow-2xl transition-all duration-500">
                            <img src="<?= $imgPath ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex items-end justify-center pb-6">
                                <a href="<?= $imgPath ?>" download class="bg-white text-gray-900 px-6 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-blue-600 hover:text-white transition-all transform translate-y-4 group-hover:translate-y-0">
                                    Download File
                                </a>
                            </div>
                        </div>
                    <?php 
                            endforeach;
                        endwhile; else: 
                    ?>
                        <div class="col-span-full text-center py-20 bg-gray-50 rounded-[3rem] border-2 border-dashed border-gray-200">
                            <p class="text-gray-400 font-bold uppercase text-[10px] tracking-widest">No resources available</p>
                        </div>
                    <?php endif; ?>
                </div>

            <?php elseif ($page == 'satisfaction'): ?>
                <div class="max-w-2xl mx-auto py-10 w-full">
                    <div class="bg-white p-10 rounded-[3rem] shadow-2xl border border-gray-100">
                        <h2 class="text-2xl font-black text-gray-900 mb-2 uppercase italic text-center">Satisfaction Survey</h2>
                        
                        <form action="" method="POST" class="space-y-6" onsubmit="handleSurveySubmit(event)">
                            
                            <div class="flex justify-center gap-4 mb-8" onmouseleave="resetStars()">
                                <?php for($i=1; $i<=5; $i++): ?>
                                
                                <label class="cursor-pointer group" onmouseenter="hoverStars(<?= $i ?>)">
                                    <input type="radio" name="rating" value="<?= $i ?>" class="hidden" onchange="setRating(<?= $i ?>)" required>
                                    
                                    <div id="star-box-<?= $i ?>" class="w-12 h-12 bg-gray-50 rounded-2xl flex items-center justify-center text-gray-300 transition-all duration-300 shadow-sm">
                                        <i class="fas fa-star"></i>
                                    </div>
                                </label>
                                
                                <?php endfor; ?>
                            </div>
                            
                            <textarea name="komen" placeholder="Tell us about your experience..." class="w-full p-6 bg-gray-50 border-2 border-gray-100 rounded-[2rem] focus:outline-none focus:border-blue-500 transition-all text-sm h-40" required></textarea>
                            <button type="submit" name="hantar_feedback" class="w-full bg-[#1a1f2b] text-white py-5 rounded-[2rem] font-black uppercase tracking-widest hover:bg-blue-600 transition-all shadow-lg active:scale-95">Send Feedback</button>
                        </form>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <?php if($page == 'home'): ?>
        <div class="absolute bottom-0 left-0 right-0 p-8 bg-gradient-to-t from-[#f8fafc] via-[#f8fafc] to-transparent z-20 pointer-events-none">
            <div class="max-w-4xl mx-auto pointer-events-auto">
                <div class="relative group">
                    <input type="text" id="userInput" placeholder="Type your message for Gemma AI..." class="w-full glass-input border-2 border-white shadow-2xl rounded-[2rem] py-6 px-10 pr-32 text-sm focus:outline-none focus:border-blue-500 transition-all text-gray-800">
                    <div class="absolute right-4 top-3 flex gap-2">
                        <button id="voiceBtn" onclick="startVoiceRecognition()" class="w-12 h-12 bg-gray-100 text-gray-500 rounded-2xl hover:bg-red-50 hover:text-red-500 transition-all" title="Voice Search">
                            <i class="fas fa-microphone"></i>
                        </button>
                        <button onclick="sendMessage()" class="w-12 h-12 bg-blue-600 text-white rounded-2xl shadow-lg shadow-blue-600/30 hover:scale-110 active:scale-95 transition-all">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </main>

    <aside class="w-85 bg-[#f3f7fa] border-l border-gray-100 p-8 flex flex-col gap-8 overflow-y-auto shrink-0 mobile-aside-fix z-30">
        <div class="desktop-only-content space-y-8">
            <div class="bg-gradient-to-br from-blue-600 to-blue-700 p-6 rounded-[2.5rem] text-white shadow-2xl shadow-blue-600/20 relative overflow-hidden">
                <div class="flex items-center gap-4 relative z-10">
                    <div class="w-12 h-12 bg-white/20 rounded-2xl flex items-center justify-center border border-white/30 backdrop-blur-md"><i class="fas fa-bolt"></i></div>
                    <div>
                        <h4 class="font-black text-sm tracking-tight">AI Assistant</h4>
                        <p class="text-[10px] text-blue-100 font-bold flex items-center gap-1.5"><span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span> SYSTEM ONLINE</p>
                    </div>
                </div>
            </div>

            <div class="space-y-4">
                <div class="flex justify-between items-center px-2">
                    <h5 class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Recent Activity</h5>
                    <span class="flex h-2 w-2 relative">
                        <span class="animate-ping absolute inline-flex h-2 w-2 rounded-full bg-red-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-red-500"></span>
                    </span>
                </div>
                <div class="space-y-3">
                    <?php
                    $act_res = @mysqli_query($conn, "SELECT * FROM activities ORDER BY id DESC LIMIT 3");
                    if($act_res && mysqli_num_rows($act_res) > 0):
                        while($act = mysqli_fetch_assoc($act_res)):
                    ?>
                    <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm hover:translate-x-1 transition-transform">
                        <div class="flex gap-3">
                            <div class="w-8 h-8 bg-blue-50 text-blue-600 rounded-lg flex items-center justify-center shrink-0">
                                <i class="fas fa-bullhorn text-xs"></i>
                            </div>
                            <div>
                                <p class="text-[11px] font-black text-gray-800 uppercase leading-tight"><?= htmlspecialchars($act['aktiviti']) ?></p>
                                <p class="text-[9px] text-gray-400 mt-1 line-clamp-1"><?= htmlspecialchars($act['keterangan']) ?></p>
                                <p class="text-[8px] text-blue-500 font-bold mt-2 uppercase tracking-tighter"><i class="far fa-clock mr-1"></i> <?= htmlspecialchars($act['masa_lalu']) ?></p>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; endif; ?>
                </div>
            </div>

            <div class="space-y-4">
                <h5 class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] ml-2">Smart Portals</h5>
                <button onclick="autoChat('Exam Timetable')" class="w-full flex items-center justify-between p-5 bg-white rounded-[1.5rem] border border-gray-100 shadow-sm hover:border-blue-500 transition-all group">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 bg-purple-50 text-purple-600 rounded-xl flex items-center justify-center group-hover:bg-purple-600 group-hover:text-white transition-all">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <span class="text-xs font-black text-gray-700 uppercase tracking-tighter">Exam Timetable</span>
                    </div>
                    <i class="fas fa-chevron-right text-[10px] text-gray-300"></i>
                </button>
            </div>
        </div>

        <?php if($page == 'home'): ?>
        <div class="mt-auto flex flex-col items-center">
             <div class="mb-4 bg-white px-5 py-3 rounded-2xl shadow-xl border border-gray-50 text-[11px] font-bold text-gray-700 relative animate-bounce text-center">Need help? <br> <span class="text-blue-600">Ask me anything!</span><div class="absolute -bottom-1 right-1/2 translate-x-1/2 w-3 h-3 bg-white rotate-45 border-b border-r border-gray-50"></div></div>
            
            <div class="robot-3d cursor-pointer hover:scale-110 transition-all duration-500" onclick="focusChat()">
                <div class="w-[90px] h-[80px] bg-white rounded-[35%] shadow-2xl flex items-center justify-center border border-gray-100" style="background-color: #ffffff !important; border-color: #f3f4f6 !important;">
                    <div id="robot-face" class="w-16 h-10 bg-[#1a1f2b] rounded-xl flex items-center justify-center gap-2.5 transition-colors duration-500" style="background-color: #1a1f2b !important;">
                        <div id="eye-l" class="w-2.5 h-2.5 bg-blue-400 rounded-full shadow-[0_0_10px_#3b82f6] animate-pulse transition-all duration-500"></div>
                        <div id="eye-r" class="w-2.5 h-2.5 bg-blue-400 rounded-full shadow-[0_0_10px_#3b82f6] animate-pulse transition-all duration-500"></div>
                    </div>
                </div>
                <div class="w-16 h-8 bg-gray-200 rounded-[20px_20px_40px_40px] mx-auto -mt-2 shadow-inner" style="background-color: #e5e7eb !important;"></div>
            </div>
        </div>
        <?php endif; ?>
    </aside>

    <div id="success-modal" class="fixed inset-0 z-[9999] hidden items-center justify-center p-4 bg-[#1a1f2b]/60 backdrop-blur-md">
        <div class="bg-white w-full max-w-sm rounded-[3rem] p-10 text-center shadow-2xl animate-in zoom-in-95 duration-300">
            <div class="w-20 h-20 bg-emerald-100 text-emerald-500 rounded-[2rem] flex items-center justify-center mx-auto mb-6 text-3xl">
                <i class="fas fa-heart"></i>
            </div>
            <h2 class="text-2xl font-black text-gray-900 uppercase italic mb-2">Thank You!</h2>
            <p class="text-gray-500 text-xs leading-relaxed mb-8">Your feedback helps us become the best assistant for UPTM students.</p>
            <button onclick="closeSuccessModal()" class="w-full bg-[#1a1f2b] text-white py-4 rounded-2xl font-black uppercase tracking-widest hover:bg-blue-600 transition-all">
                Back to Home
            </button>
        </div>
    </div>

    <div id="newsModal" class="fixed inset-0 z-[100] hidden items-center justify-center p-4 bg-black/60 backdrop-blur-sm">
        <div class="bg-white w-full max-w-2xl rounded-[2.5rem] overflow-hidden shadow-2xl transform transition-all animate-in zoom-in-95 duration-300 relative flex flex-col max-h-[90vh]">
            <button onclick="closeNewsModal()" class="absolute top-4 right-4 w-10 h-10 bg-gray-800/60 hover:bg-gray-900 backdrop-blur-md text-white rounded-full flex items-center justify-center z-50 transition-colors shadow-lg">
                <i class="fas fa-times"></i>
            </button>
            <div class="w-full bg-gray-50 flex items-center justify-center p-6 border-b border-gray-100">
                <img id="modalImg" src="" class="max-w-full max-h-[50vh] object-contain rounded-xl shadow-sm">
            </div>
            <div class="p-8 overflow-y-auto">
                <h2 id="modalTitle" class="text-2xl font-black text-gray-900 mb-4 tracking-tight uppercase"></h2>
                <p id="modalDesc" class="text-gray-500 leading-relaxed text-sm whitespace-pre-line italic"></p>
            </div>
        </div>
    </div>

    <div id="settingsModal" class="fixed inset-0 z-[1000] hidden items-center justify-center p-4 bg-[#1a1f2b]/60 backdrop-blur-md">
        <div class="bg-white w-full max-w-sm rounded-[3rem] p-8 shadow-2xl animate-in zoom-in-95 duration-300">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-black text-gray-900 uppercase tracking-tight"><i class="fas fa-sliders-h mr-2 text-blue-600"></i> Settings</h3>
                <button onclick="closeSettings()" class="text-gray-400 hover:text-red-500 transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <div class="space-y-6">
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-2xl border border-gray-100">
                    <div>
                        <p class="text-sm font-black text-gray-800">Dark Mode</p>
                        <p class="text-[10px] text-gray-500 font-bold uppercase">Eye-friendly theme</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" id="darkModeToggle" class="sr-only peer" onchange="toggleDarkMode()">
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                    </label>
                </div>

                <div class="p-4 bg-gray-50 rounded-2xl border border-gray-100">
                    <p class="text-sm font-black text-gray-800 mb-3">Text Size (Accessibility)</p>
                    <div class="flex gap-2">
                        <button onclick="changeTextSize('small')" class="flex-1 bg-white border border-gray-200 py-2 rounded-xl text-xs font-bold text-gray-600 hover:border-blue-500 hover:text-blue-600 transition-all">A-</button>
                        <button onclick="changeTextSize('normal')" class="flex-1 bg-blue-50 border border-blue-200 py-2 rounded-xl text-xs font-black text-blue-600 transition-all">A</button>
                        <button onclick="changeTextSize('large')" class="flex-1 bg-white border border-gray-200 py-2 rounded-xl text-sm font-black text-gray-600 hover:border-blue-500 hover:text-blue-600 transition-all">A+</button>
                    </div>
                </div>

                <button onclick="clearChatSession()" class="w-full flex items-center justify-center gap-2 bg-red-50 text-red-500 py-4 rounded-2xl font-black uppercase tracking-widest hover:bg-red-500 hover:text-white transition-all">
                    <i class="fas fa-trash-alt"></i> Clear Chat Session
                </button>
            </div>
        </div>
    </div>

    <div id="mobile-nav" class="md:hidden hidden justify-around items-center">
        <a href="index.php" class="<?= $page == 'home' ? 'text-blue-500' : 'text-gray-400' ?> flex flex-col items-center justify-center flex-1">
            <i class="fas fa-home text-xl"></i>
            <span class="text-[10px] font-bold mt-1 uppercase tracking-tighter">Home</span>
        </a>
        <a href="?page=news" class="<?= $page == 'news' ? 'text-blue-500' : 'text-gray-400' ?> flex flex-col items-center justify-center flex-1">
            <i class="fas fa-newspaper text-xl"></i>
            <span class="text-[10px] font-bold mt-1 uppercase tracking-tighter">News</span>
        </a>
        <a href="?page=resources" class="<?= $page == 'resources' ? 'text-blue-500' : 'text-gray-400' ?> flex flex-col items-center justify-center flex-1">
            <i class="fas fa-folder-open text-xl"></i>
            <span class="text-[10px] font-bold mt-1 uppercase tracking-tighter">Files</span>
        </a>
        <a href="?page=satisfaction" class="<?= $page == 'satisfaction' ? 'text-blue-500' : 'text-gray-400' ?> flex flex-col items-center justify-center flex-1">
            <i class="fas fa-comment-alt text-xl"></i>
            <span class="text-[10px] font-bold mt-1 uppercase tracking-tighter">Survey</span>
        </a>
        <button onclick="openSettings()" class="text-gray-400 flex flex-col items-center justify-center flex-1">
            <i class="fas fa-cog text-xl"></i>
            <span class="text-[10px] font-bold mt-1 uppercase tracking-tighter">Menu</span>
        </button>
    </div>

    <style>
        /* Prevent JS chat box from stretching */
        .message-bubble { max-width: 80% !important; word-break: break-word; }
        #chatWindow .flex-1.shadow-sm { flex: 0 1 auto !important; width: fit-content; }
    </style>

    <script src="../assets/confetti.js"></script>
    <script>
        let lastCheckedId = 0; 

        // --- FUNGSI TYPING EFFECT ---
        function typeWriter(element, text, speed = 15) {
            let i = 0;
            let isTag = false;
            element.innerHTML = "";
            
            function type() {
                if (i < text.length) {
                    let char = text.charAt(i);
                    if (char === '<') isTag = true;
                    if (char === '>') isTag = false;
                    
                    element.innerHTML = text.substring(0, i + 1);
                    i++;
                    
                    let currentSpeed = isTag ? 0 : speed; 
                    setTimeout(type, currentSpeed);
                    
                    const chatWindow = document.getElementById('chatWindow');
                    chatWindow.scrollTo({ top: chatWindow.scrollHeight });
                }
            }
            type();
        }

        // --- 1. DARK MODE LOGIC ---
        function applyDarkModeStyle(isDark) {
            let styleTag = document.getElementById('darkModeStyles');
            if (isDark) {
                if (!styleTag) {
                    styleTag = document.createElement('style');
                    styleTag.id = 'darkModeStyles';
                    styleTag.innerHTML = `
                        body, main, aside { background-color: #0f172a !important; border-color: #1e293b !important; }
                        #chatWindow { background-color: transparent !important; border-color: #1e293b !important; }
                        header { background-color: rgba(15, 23, 42, 0.9) !important; border-bottom-color: #1e293b !important; }
                        [class*="bg-white"], [class*="bg-gray-50"], [class*="bg-[#f8fafc]"], [class*="bg-[#f3f7fa]"] { background-color: #1e293b !important; border-color: #334155 !important; }
                        [class*="text-gray-900"], [class*="text-gray-800"], [class*="text-gray-700"], [class*="text-gray-600"] { color: #f8fafc !important; }
                        [class*="text-gray-500"], [class*="text-gray-400"] { color: #cbd5e1 !important; }
                        .bg-gradient-to-t { background-image: linear-gradient(to top, #0f172a 40%, rgba(15,23,42,0)) !important; }
                        input, textarea { background-color: #0f172a !important; color: #ffffff !important; border-color: #334155 !important; }
                        [class*="border-gray-50"], [class*="border-gray-100"], [class*="border-white"] { border-color: #334155 !important; }
                        .bg-blue-600 { background-color: #2563eb !important; border-color: transparent !important; }
                        main > div.absolute > img { opacity: 0.05 !important; }
                        @media (max-width: 768px) {
                            main { background-color: #0f172a !important; }
                            #chatWindow { background-color: transparent !important; }
                            header { background-color: rgba(15, 23, 42, 0.98) !important; border-bottom-color: #1e293b !important; }
                            header h1 { color: #f8fafc !important; }
                            .absolute.bottom-0.left-0.right-0.p-8.bg-gradient-to-t { background-color: #0f172a !important; border-top-color: #1e293b !important; }
                            input#userInput { background: #1e293b !important; border-color: #334155 !important; color: #f8fafc !important; }
                            #voiceBtn { background-color: #334155 !important; color: #94a3b8 !important; }
                        }
                    `;
                    document.head.appendChild(styleTag);
                }
            } else {
                if (styleTag) styleTag.remove();
            }
        }

        function toggleDarkMode() {
            const isDark = document.getElementById('darkModeToggle').checked;
            localStorage.setItem('uptm_dark_mode', isDark); 
            applyDarkModeStyle(isDark);
        }

        // --- 2. ACCESSIBILITY TEXT SIZE LOGIC ---
        function applyTextSize(size) {
            if (size === 'small') document.documentElement.style.fontSize = '14px';
            else if (size === 'large') document.documentElement.style.fontSize = '20px';
            else document.documentElement.style.fontSize = '16px'; 
        }

        function changeTextSize(size) {
            localStorage.setItem('uptm_text_size', size); 
            applyTextSize(size);
            triggerToast("Accessibility", `Display size set to ${size.toUpperCase()}`);
        }

        // --- 3. SATISFACTION STAR RATING LOGIC ---
        let selectedRating = 0;
        function hoverStars(rating) {
            for (let i = 1; i <= 5; i++) {
                let box = document.getElementById(`star-box-${i}`);
                if (!box) continue;
                if (i <= rating) {
                    box.classList.remove('bg-gray-50', 'text-gray-300');
                    box.classList.add('bg-yellow-400', 'text-white', 'scale-110', 'shadow-[0_0_15px_rgba(250,204,21,0.6)]');
                } else {
                    box.classList.add('bg-gray-50', 'text-gray-300');
                    box.classList.remove('bg-yellow-400', 'text-white', 'scale-110', 'shadow-[0_0_15px_rgba(250,204,21,0.6)]');
                }
            }
        }
        function resetStars() { hoverStars(selectedRating); }
        function setRating(rating) { selectedRating = rating; hoverStars(rating); }

        function handleSurveySubmit(event) {
            event.preventDefault(); 
            const formElement = event.target;
            const formData = new FormData(formElement);
            formData.append('hantar_feedback', '1'); 
            fetch(window.location.href, { method: 'POST', body: formData }).catch(err => console.error("Survey Error:", err));
            const modal = document.getElementById('success-modal');
            if(modal) { modal.classList.remove('hidden'); modal.classList.add('flex'); }
            confetti({ particleCount: 200, spread: 120, origin: { y: 0.6 }, colors: ['#3b82f6', '#fbbf24', '#10b981', '#ef4444', '#8b5cf6'] });
            setRobotMood('success');
        }

        // --- 5. INITIALIZATION ON PAGE LOAD & MEMORY LOGIC ---
        document.addEventListener("DOMContentLoaded", function() {
            const savedDarkMode = localStorage.getItem('uptm_dark_mode') === 'true'; 
            if (savedDarkMode) {
                const toggleBtn = document.getElementById('darkModeToggle');
                if (toggleBtn) toggleBtn.checked = true; 
                applyDarkModeStyle(true); 
            }
            const savedTextSize = localStorage.getItem('uptm_text_size') || 'normal';
            applyTextSize(savedTextSize);
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('status') === 'success') {
                const modal = document.getElementById('success-modal');
                if(modal) { modal.classList.remove('hidden'); modal.classList.add('flex'); }
                confetti({ particleCount: 150, spread: 70, origin: { y: 0.6 }, colors: ['#3b82f6', '#fbbf24', '#10b981'] });
                setRobotMood('success');
            }
            const inputField = document.getElementById("userInput");
            if(inputField) {
                inputField.addEventListener("keypress", function(event) {
                    if (event.key === "Enter") { event.preventDefault(); sendMessage(); }
                });
            }

            // LOAD CHAT HISTORY FROM SESSION STORAGE
            if (document.getElementById('chatPlaceholder')) {
                let savedChat = sessionStorage.getItem('uptm_chat_history');
                if (savedChat) {
                    document.getElementById('chatPlaceholder').style.display = 'none';
                    document.getElementById('chatWindow').insertAdjacentHTML('beforeend', savedChat);
                    document.getElementById('chatWindow').scrollTo({ top: document.getElementById('chatWindow').scrollHeight });
                }
            }
        });

        // --- 6. CORE FEATURES ---
        function closeSuccessModal() { window.location.href = 'index.php'; }
        const notifBtn = document.getElementById('notif-dropdown-btn');
        const notifDrop = document.getElementById('notif-dropdown');
        notifBtn.addEventListener('click', (e) => { e.stopPropagation(); notifDrop.classList.toggle('hidden'); });
        document.addEventListener('click', (e) => { if (!notifDrop.contains(e.target)) notifDrop.classList.add('hidden'); });

        function setRobotMood(state) {
            const eyeL = document.getElementById('eye-l');
            const eyeR = document.getElementById('eye-r');
            if(!eyeL || !eyeR) return;
            eyeL.className = "w-2.5 h-2.5 rounded-full animate-pulse transition-all duration-500";
            eyeR.className = "w-2.5 h-2.5 rounded-full animate-pulse transition-all duration-500";
            if (state === 'thinking') {
                eyeL.classList.add('bg-blue-400', 'shadow-[0_0_10px_#3b82f6]'); eyeR.classList.add('bg-blue-400', 'shadow-[0_0_10px_#3b82f6]');
            } else if (state === 'success') {
                eyeL.classList.add('bg-emerald-400', 'shadow-[0_0_15px_#34d399]', 'scale-110'); eyeR.classList.add('bg-emerald-400', 'shadow-[0_0_15px_#34d399]', 'scale-110');
            } else if (state === 'not_found') {
                eyeL.classList.add('bg-orange-400', 'shadow-[0_0_10px_#fb923c]'); eyeR.classList.add('bg-orange-400', 'shadow-[0_0_10px_#fb923c]');
            } else if (state === 'error') {
                eyeL.classList.add('bg-red-500', 'shadow-[0_0_10px_#ef4444]'); eyeR.classList.add('bg-red-500', 'shadow-[0_0_10px_#ef4444]');
            }
        }

        function checkUpdates() {
            fetch('check_notif.php')
                .then(res => res.json())
                .then(data => {
                    const badge = document.getElementById('notif-badge');
                    const dropTitle = document.getElementById('drop-title');
                    const dropDesc = document.getElementById('drop-desc');
                    if(badge && data.total_count > 0) { badge.innerText = data.total_count; badge.classList.remove('hidden'); }
                    if(data.id > 0) { if(dropTitle) dropTitle.innerText = data.tajuk; if(dropDesc) dropDesc.innerText = data.penerangan; }
                    if(data && data.id > lastCheckedId) { if(lastCheckedId !== 0) triggerToast(data.tajuk, data.penerangan); lastCheckedId = data.id; }
                }).catch(err => console.log("Notification Error: ", err)); 
        }

        function triggerToast(title, desc) {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            toast.className = "bg-white border-l-4 border-blue-600 shadow-2xl p-5 rounded-2xl w-80 animate-in slide-in-from-right-full duration-500 pointer-events-auto cursor-pointer";
            toast.innerHTML = `<div class="flex items-start gap-3"><div class="bg-blue-50 p-2 rounded-xl text-blue-600"><i class="fas fa-bell"></i></div><div class="flex-1"><h4 class="text-sm font-black text-gray-900 uppercase tracking-tight">${title}</h4><p class="text-xs text-gray-500 line-clamp-2 mt-1 italic">${desc}</p></div><button onclick="this.parentElement.parentElement.remove()" class="text-gray-300 hover:text-gray-900"><i class="fas fa-times text-xs"></i></button></div>`;
            container.appendChild(toast);
            setTimeout(() => { if(toast) { toast.classList.replace('slide-in-from-right-full', 'slide-out-to-right-full'); setTimeout(() => toast.remove(), 500); } }, 10000);
        }
        setInterval(checkUpdates, 5000);

        function startVoiceRecognition() {
            const userInput = document.getElementById('userInput');
            const voiceBtn = document.getElementById('voiceBtn');
            if (!('webkitSpeechRecognition' in window)) { alert("Browser not supported."); return; }
            const recognition = new webkitSpeechRecognition();
            recognition.lang = 'en-US';
            recognition.onstart = () => { userInput.placeholder = "Listening..."; voiceBtn.classList.add('mic-active'); setRobotMood('thinking'); };
            recognition.onresult = (event) => { userInput.value = event.results[0][0].transcript; voiceBtn.classList.remove('mic-active'); setTimeout(() => sendMessage(), 500); };
            recognition.onerror = () => { voiceBtn.classList.remove('mic-active'); setRobotMood('error'); };
            recognition.onend = () => voiceBtn.classList.remove('mic-active');
            recognition.start();
        }

        function autoChat(message) { const input = document.getElementById('userInput'); if(input) { input.value = message; sendMessage(); } }

        function openNewsModal(title, desc, img) {
            document.getElementById('modalTitle').innerText = title;
            let txt = document.createElement("textarea"); txt.innerHTML = desc; document.getElementById('modalDesc').innerHTML = txt.value;
            document.getElementById('modalImg').src = img;
            document.getElementById('newsModal').classList.remove('hidden'); document.getElementById('newsModal').classList.add('flex');
        }
        function closeNewsModal() { document.getElementById('newsModal').classList.add('hidden'); document.getElementById('newsModal').classList.remove('flex'); }
        function openSettings() { document.getElementById('settingsModal').classList.remove('hidden'); document.getElementById('settingsModal').classList.add('flex'); }
        function closeSettings() { document.getElementById('settingsModal').classList.add('hidden'); document.getElementById('settingsModal').classList.remove('flex'); }

        function clearChatSession() {
            triggerToast("Privacy Guard", "Erasing chat data...");
            sessionStorage.removeItem('uptm_chat_history'); // Delete memory
            setTimeout(() => {
                window.location.href = 'index.php';
            }, 1500);
        }

        // --- FUNGSI SEND MESSAGE BARU DENGAN LOADER & TYPING EFFECT ---
        function sendMessage() {
            const input = document.getElementById('userInput');
            const chatWindow = document.getElementById('chatWindow');
            const placeholder = document.getElementById('chatPlaceholder');
            if (!input || input.value.trim() === "") return;
            
            const userText = input.value.trim(); 
            input.value = ""; 
            setRobotMood('thinking');
            
            if (placeholder) { placeholder.style.display = 'none'; }
            
            // 1. PAPAR MESEJ USER
            const userDiv = `<div class="flex gap-4 max-w-4xl ml-auto flex-row-reverse animate-in slide-in-from-right-4 mb-4 relative z-10 w-full"><div class="w-12 h-12 bg-blue-600 rounded-2xl flex-shrink-0 flex items-center justify-center text-white border-2 border-white shadow-md"><i class="fas fa-user text-lg"></i></div><div class="bg-blue-600 text-white p-7 rounded-[2.5rem] rounded-tr-none shadow-sm flex-1 message-bubble"><p class="text-sm font-bold uppercase tracking-tight">${userText}</p></div></div>`;
            chatWindow.insertAdjacentHTML('beforeend', userDiv); 
            chatWindow.scrollTo({ top: chatWindow.scrollHeight, behavior: 'smooth' });
            sessionStorage.setItem('uptm_chat_history', (sessionStorage.getItem('uptm_chat_history') || '') + userDiv);

            // 2. PAPAR LOADER "THINKING..." SEMENTARA TUNGGU AI
            const loaderId = 'loader-' + Date.now();
            const loaderDiv = `<div id="${loaderId}" class="flex gap-4 max-w-4xl animate-in slide-in-from-left-4 mb-4 relative z-10 w-full"><div class="w-12 h-12 bg-[#1a1f2b] rounded-2xl flex-shrink-0 flex items-center justify-center text-blue-400 border-2 border-white shadow-md"><i class="fas fa-robot text-lg"></i></div><div class="bg-white p-5 rounded-[2.5rem] rounded-tl-none border border-gray-100 flex-1 shadow-sm text-gray-900 message-bubble flex items-center gap-2 w-fit"><span class="flex h-2 w-2 relative"><span class="animate-ping absolute inline-flex h-2 w-2 rounded-full bg-blue-400 opacity-75"></span><span class="relative inline-flex rounded-full h-2 w-2 bg-blue-500"></span></span><span class="text-xs font-bold text-gray-400 italic">Gemma is thinking...</span></div></div>`;
            chatWindow.insertAdjacentHTML('beforeend', loaderDiv);
            chatWindow.scrollTo({ top: chatWindow.scrollHeight, behavior: 'smooth' });

            let formData = new FormData(); 
            formData.append('message', userText);
            
            fetch('chat_logic.php', { method: 'POST', body: formData })
            .then(res => res.json())
            .then(data => {
                // 3. BUANG LOADER BILA JAWAPAN DAH SAMPAI
                const loaderEl = document.getElementById(loaderId);
                if (loaderEl) loaderEl.remove();
                
                // LOGIK BARU: Pastikan chatbot AI ambil gambar PERTAMA sahaja kalau data.gambar ada banyak koma
                let imageHtml = "";
                if (data.gambar && data.gambar.trim() !== "") {
                    let gambarPertamaBot = data.gambar.split(',')[0].trim();
                    imageHtml = `<img src="../uploads/${gambarPertamaBot}" onclick="window.open(this.src, '_blank')" class="w-full max-h-[400px] object-contain rounded-xl mb-4 border border-gray-200 shadow-sm cursor-pointer hover:shadow-md transition-all bg-gray-50" title="Click to view full image" onerror="this.style.display='none'">`;
                }

                if (data.status === 'success') setRobotMood('success'); else setRobotMood('not_found');
                
                // 4. BINA KOTAK MESEJ BOT
                const msgId = 'bot-msg-' + Date.now();
                const botDiv = `<div class="flex gap-4 max-w-4xl animate-in slide-in-from-left-4 mb-4 relative z-10 w-full"><div class="w-12 h-12 bg-[#1a1f2b] rounded-2xl flex-shrink-0 flex items-center justify-center text-blue-400 border-2 border-white shadow-md"><i class="fas fa-robot text-lg"></i></div><div class="bg-white p-7 rounded-[2.5rem] rounded-tl-none border border-gray-100 flex-1 shadow-sm text-gray-900 message-bubble">${imageHtml}<p id="${msgId}" class="text-gray-600 text-sm leading-relaxed"></p></div></div>`;
                
                chatWindow.insertAdjacentHTML('beforeend', botDiv); 
                
                // 5. PANGGIL FUNGSI MENAIP
                const pElement = document.getElementById(msgId);
                typeWriter(pElement, data.reply, 15); 
                
                // 6. SIMPAN DALAM MEMORY
                const fullBotDivForMemory = `<div class="flex gap-4 max-w-4xl animate-in slide-in-from-left-4 mb-4 relative z-10 w-full"><div class="w-12 h-12 bg-[#1a1f2b] rounded-2xl flex-shrink-0 flex items-center justify-center text-blue-400 border-2 border-white shadow-md"><i class="fas fa-robot text-lg"></i></div><div class="bg-white p-7 rounded-[2.5rem] rounded-tl-none border border-gray-100 flex-1 shadow-sm text-gray-900 message-bubble">${imageHtml}<p class="text-gray-600 text-sm leading-relaxed">${data.reply}</p></div></div>`;
                sessionStorage.setItem('uptm_chat_history', (sessionStorage.getItem('uptm_chat_history') || '') + fullBotDivForMemory);
                
                setTimeout(() => setRobotMood('thinking'), 4000);
            }).catch(err => { 
                console.error("Chat Error:", err); 
                const loaderEl = document.getElementById(loaderId);
                if (loaderEl) loaderEl.remove();
                setRobotMood('error'); 
            });
        }
        function focusChat() { const input = document.getElementById('userInput'); if(input) input.focus(); }
    </script>
</body>
</html>