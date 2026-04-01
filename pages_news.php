<?php 
include('config.php'); 

// timeAgo() FUNCTION REMOVED FROM HERE AS IT IS DEFINED IN index.php
?>

<div class="mb-8">
    <h2 class="text-2xl font-bold text-white tracking-wide">University News</h2>
    <p class="text-gray-500 text-sm mt-1">Latest university news and official announcements</p>
</div>

<div class="space-y-5">
    <?php
    $query = "SELECT * FROM contents ORDER BY id DESC";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        while($row = mysqli_fetch_assoc($result)) {
            // DYNAMIC BADGE LOGIC & TRANSLATION
            $kat = strtoupper($row['kategori'] ?? 'GENERAL');
            
            if ($kat == 'PENTING' || $kat == 'IMPORTANT') {
                $katColor = 'bg-rose-500/10 text-rose-400 border border-rose-500/20';
                $katDisplay = 'IMPORTANT';
            } else {
                $katColor = 'bg-blue-500/10 text-blue-400 border border-blue-500/20';
                $katDisplay = 'GENERAL';
            }
            ?>
            <div class="news-card bg-[#16181d] rounded-2xl border border-white/5 overflow-hidden flex flex-col md:flex-row shadow-lg hover:border-blue-500/30 transition-all group relative">
                
                <div class="absolute -top-10 -right-10 w-32 h-32 bg-blue-500/10 blur-3xl rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none"></div>

                <div class="w-full md:w-64 h-48 md:h-auto overflow-hidden bg-[#0b0c10] shrink-0 relative z-10">
                    <?php if(!empty($row['gambar'])): 
                        // LOGIK BARU: Pecahkan koma, ambil gambar pertama sahaja
                        $senarai_gambar = explode(",", $row['gambar']);
                        $gambar_pertama = trim($senarai_gambar[0]);
                    ?>
                        <img src="uploads/<?= htmlspecialchars($gambar_pertama) ?>" class="w-full h-full object-cover opacity-90 group-hover:opacity-100 group-hover:scale-105 transition-transform duration-500">
                    <?php else: ?>
                        <div class="flex flex-col items-center justify-center h-full text-gray-700 text-xs font-medium">
                            <i class="fas fa-image text-2xl mb-2 text-gray-800"></i> No Image Available
                        </div>
                    <?php endif; ?>
                </div>

                <div class="p-6 flex-1 flex flex-col relative z-10">
                    <div class="flex items-center space-x-3 mb-3">
                        <span class="<?= $katColor ?> text-[10px] px-2.5 py-1 rounded-md font-bold uppercase tracking-widest">
                            <?= $katDisplay ?> NEWS
                        </span>
                        <span class="text-gray-500 text-[10px] font-medium">
                            <i class="far fa-clock mr-1"></i> <?= timeAgo($row['created_at'] ?? null) ?>
                        </span>
                    </div>
                    
                    <h3 class="text-white font-semibold text-xl mb-2 group-hover:text-blue-400 transition-colors leading-tight">
                        <?= htmlspecialchars($row['tajuk']) ?>
                    </h3>
                    
                    <p class="text-gray-400 text-sm leading-relaxed mb-4 line-clamp-2 italic">
                        "<?= htmlspecialchars(strip_tags($row['penerangan'])) ?>"
                    </p>

                    <div class="mt-auto">
                        <button onclick='openViewModal(<?= json_encode($row) ?>)' 
                                class="text-blue-400 text-xs font-semibold hover:text-blue-300 inline-flex items-center transition-colors px-3 py-1.5 -ml-3 rounded-lg hover:bg-blue-500/10">
                            Read Full Article <i class="fas fa-arrow-right ml-1.5 text-[10px]"></i>
                        </button>
                    </div>
                </div>
            </div>
            <?php
        }
    } else {
        // Empty State
        echo '<div class="text-center py-20 bg-[#16181d] rounded-2xl border border-dashed border-white/10">
                <i class="fas fa-newspaper text-5xl text-gray-700 mb-4 block"></i>
                <h3 class="text-white font-medium mb-1">No News Articles Found</h3>
                <p class="text-gray-500 text-sm">There are no announcements available at the moment.</p>
              </div>';
    }
    ?>
</div>

<div id="modalViewNews" class="fixed inset-0 bg-black/80 backdrop-blur-md hidden z-[110] flex items-center justify-center p-4">
    <div class="bg-[#16181d] rounded-2xl w-full max-w-3xl border border-white/5 overflow-hidden shadow-2xl flex flex-col max-h-[90vh]">
        
        <div class="overflow-y-auto flex-1 flex flex-col relative">
            
            <div id="view_image_wrapper_news" class="relative w-full bg-[#0b0c10]" style="display: none;">
                <div id="view_image_gallery_news" class="flex flex-col w-full">
                    </div>
                <div class="absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-[#16181d] to-transparent pointer-events-none"></div>
            </div>
            
            <div class="p-8 text-white relative z-10 -mt-4">
                <h3 id="view_tajuk" class="text-white font-bold text-2xl mb-6 leading-tight border-b border-white/10 pb-4"></h3>
                <div id="view_penerangan" class="text-gray-300 text-sm leading-relaxed whitespace-pre-wrap space-y-4"></div>
            </div>
        </div>
        
        <div class="p-5 border-t border-white/5 bg-[#111216] shrink-0">
            <button onclick="document.getElementById('modalViewNews').classList.add('hidden')" 
                    class="w-full bg-white/5 hover:bg-white/10 text-white py-3 rounded-xl font-medium transition-colors">
                Close Preview
            </button>
        </div>
    </div>
</div>

<script>
function openViewModal(data) {
    const modal = document.getElementById('modalViewNews');
    document.getElementById('view_tajuk').innerText = data.tajuk;
    document.getElementById('view_penerangan').innerHTML = data.penerangan;
    
    // Logik Javascript baru untuk support multiple images
    const imgWrapper = document.getElementById('view_image_wrapper_news');
    const imgGallery = document.getElementById('view_image_gallery_news');
    
    imgGallery.innerHTML = ''; // Clear imej lama
    
    if (data.gambar && data.gambar.trim() !== '') {
        // Pecahkan koma
        const images = data.gambar.split(',');
        
        // Loop setiap gambar dan buat tag <img>
        images.forEach(function(imgName) {
            const trimmedName = imgName.trim();
            if (trimmedName) {
                const imgEl = document.createElement('img');
                imgEl.src = 'uploads/' + trimmedName;
                imgEl.className = 'w-full h-auto object-contain opacity-95 border-b border-white/5'; 
                imgGallery.appendChild(imgEl);
            }
        });
        
        imgWrapper.style.display = 'block';
    } else {
        imgWrapper.style.display = 'none';
    }
    
    modal.classList.remove('hidden');
}
</script>