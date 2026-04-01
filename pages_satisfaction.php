<?php 
include('config.php'); 

// 1. Get statistical data
$query_stats = "SELECT 
    AVG(rating) as purata, 
    COUNT(*) as jumlah 
    FROM user_satisfaction";

$res_stats = mysqli_query($conn, $query_stats);
$stats = mysqli_fetch_assoc($res_stats);

// Logic for fresh system (prevent division by zero)
$jumlah = (int)$stats['jumlah'];
$purata = ($jumlah > 0) ? round($stats['purata'], 1) : 0;
$peratus_kepuasan = ($jumlah > 0) ? ($purata / 5) * 100 : 0;
?>

<div class="mb-8">
    <h2 class="text-2xl font-bold text-white tracking-wide flex items-center gap-3">
        User Satisfaction Analysis
    </h2>
    <p class="text-gray-500 text-sm mt-1">Real-time tracking of user feedback and system performance</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-10">
    
    <div class="bg-[#16181d] p-8 rounded-2xl border border-white/5 text-center relative overflow-hidden group">
        <div class="absolute -top-10 -right-10 w-32 h-32 bg-yellow-500/10 blur-3xl rounded-full group-hover:bg-yellow-500/20 transition-all"></div>
        
        <h3 class="text-gray-500 text-[10px] uppercase font-bold tracking-widest mb-4">Average Score</h3>
        <div class="text-6xl font-semibold text-white mb-3 tracking-tighter"><?= number_format($purata, 1) ?></div>
        
        <div class="flex justify-center text-yellow-500 text-lg mb-4 gap-1 drop-shadow-sm">
            <?php 
            for($i=1; $i<=5; $i++) {
                if ($i <= round($purata)) {
                    echo '<i class="fas fa-star text-yellow-400"></i>';
                } else {
                    echo '<i class="far fa-star text-gray-700"></i>';
                }
            }
            ?>
        </div>
        <p class="text-gray-500 text-[10px] font-medium uppercase tracking-widest">
            <span class="text-white font-bold"><?= $jumlah ?></span> Total Feedbacks
        </p>
    </div>

    <div class="bg-[#16181d] p-8 rounded-2xl border border-white/5 lg:col-span-2 flex flex-col justify-center relative overflow-hidden">
        <div class="absolute -bottom-10 -left-10 w-48 h-48 bg-blue-500/5 blur-3xl rounded-full"></div>

        <div class="relative z-10">
            <div class="flex justify-between items-end mb-4">
                <div>
                    <h3 class="text-white font-semibold text-lg">Satisfaction Index</h3>
                    <p class="text-gray-500 text-xs mt-1">Based on global rating averages</p>
                </div>
                <span class="text-blue-400 font-bold text-3xl tracking-tighter"><?= round($peratus_kepuasan) ?>%</span>
            </div>
            
            <div class="w-full bg-[#0b0c10] h-3 rounded-full overflow-hidden border border-white/5">
                <div class="bg-gradient-to-r from-blue-600 to-indigo-400 h-full rounded-full transition-all duration-1000 relative" style="width: <?= $peratus_kepuasan ?>%">
                    <div class="absolute top-0 right-0 bottom-0 w-10 bg-gradient-to-l from-white/20 to-transparent"></div>
                </div>
            </div>
            
            <div class="mt-5 flex items-center gap-2 text-[10px] text-gray-500 font-medium uppercase tracking-widest">
                <i class="fas fa-sync-alt text-blue-500/50"></i> Data updates automatically upon new submissions
            </div>
        </div>
    </div>
</div>

<div>
    <h3 class="text-lg font-semibold text-white mb-6 flex items-center gap-2">
        <i class="fas fa-history text-gray-500"></i> Recent Feedbacks
    </h3>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        <?php
        $res_komen = mysqli_query($conn, "SELECT * FROM user_satisfaction ORDER BY tarikh_hantar DESC LIMIT 6");
        
        if ($res_komen && mysqli_num_rows($res_komen) > 0) {
            while($k = mysqli_fetch_assoc($res_komen)) {
                ?>
                <div class="bg-[#16181d] p-6 rounded-2xl border border-white/5 hover:border-white/10 transition-colors flex flex-col h-full">
                    <div class="flex justify-between items-start mb-4">
                        <div class="bg-yellow-500/10 border border-yellow-500/20 text-yellow-500 text-[10px] px-2.5 py-1 rounded-md font-bold flex items-center gap-1">
                            <?= $k['rating'] ?> <i class="fas fa-star text-[8px]"></i>
                        </div>
                        <span class="text-[10px] text-gray-500 font-medium tracking-wide">
                            <?= date('d M Y', strtotime($k['tarikh_hantar'])) ?>
                        </span>
                    </div>
                    <p class="text-gray-300 text-sm leading-relaxed italic font-medium flex-1">
                        "<?= htmlspecialchars($k['komen']) ?>"
                    </p>
                </div>
                <?php 
            }
        } else {
            // Fresh State / Empty State (Dark Premium)
            for($i=0; $i<3; $i++) {
                echo '<div class="bg-[#0b0c10]/50 p-8 rounded-2xl border border-dashed border-white/5 flex flex-col items-center justify-center text-center h-full min-h-[160px]">
                        <i class="far fa-comment-dots text-gray-700 text-2xl mb-2"></i>
                        <p class="text-gray-600 text-xs font-medium uppercase tracking-widest">Awaiting Feedback</p>
                      </div>';
            }
        }
        ?>
    </div>
</div>