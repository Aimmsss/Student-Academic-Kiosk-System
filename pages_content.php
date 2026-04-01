<?php include('config.php'); ?>

<div class="flex justify-between items-center mb-8">
    <div>
        <h2 class="text-2xl font-bold text-white tracking-wide">Content Management</h2>
        <p class="text-gray-500 text-sm mt-1">Update and manage your OACS portal information</p>
    </div>
    <button onclick="document.getElementById('modalTambahContent').classList.remove('hidden')" 
            class="bg-purple-600 hover:bg-purple-500 text-white px-5 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-purple-500/20 transition-all active:scale-95 flex items-center">
        <i class="fas fa-plus mr-2"></i> Add Content
    </button>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <?php
    $query = "SELECT * FROM contents ORDER BY id DESC";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        while($row = mysqli_fetch_assoc($result)) {
            // CATEGORY LOGIC & COLOR MAPPING
            $raw_category = strtoupper($row['kategori'] ?? 'GENERAL');
            
            if ($raw_category == 'PENTING' || $raw_category == 'IMPORTANT') {
                $badgeClass = "bg-rose-500/10 text-rose-400 border border-rose-500/20";
                $display_category = "IMPORTANT";
            } else {
                $badgeClass = "bg-blue-500/10 text-blue-400 border border-blue-500/20";
                $display_category = "GENERAL";
            }
            ?>
            <div class="content-card bg-[#16181d] rounded-2xl overflow-hidden border border-white/5 hover:border-purple-500/30 transition-all group relative flex flex-col">
                
                <div class="absolute -top-10 -right-10 w-32 h-32 bg-purple-500/10 blur-3xl rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none"></div>

                <div class="h-48 bg-[#0b0c10] overflow-hidden relative shrink-0">
                    <?php if(!empty($row['gambar'])): 
                        // Pecahkan string gambar dan ambil gambar yang PERTAMA sahaja untuk thumbnail
                        $senarai_gambar = explode(",", $row['gambar']);
                        $gambar_pertama = trim($senarai_gambar[0]);
                    ?>
                        <img src="uploads/<?= htmlspecialchars($gambar_pertama) ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 opacity-90 group-hover:opacity-100">
                    <?php else: ?>
                        <div class="flex flex-col items-center justify-center h-full text-gray-600 text-xs font-medium bg-[#0f111a]">
                            <i class="fas fa-image text-2xl mb-2 text-gray-700"></i> No Preview Available
                        </div>
                    <?php endif; ?>
                </div>

                <div class="p-6 flex-1 flex flex-col relative z-10">
                    <div class="flex justify-between items-start mb-3 gap-3">
                        <div>
                            <h3 class="font-semibold text-white text-lg leading-tight"><?= htmlspecialchars($row['tajuk']) ?></h3>
                            <p class="text-[10px] text-purple-400 font-bold mt-1 tracking-widest uppercase">
                                DATE: <?= date('d M Y', strtotime($row['tarikh_kemaskini'] ?? date('Y-m-d'))) ?>
                            </p>
                        </div>
                        <span class="<?= $badgeClass ?> text-[10px] px-2.5 py-1 rounded-md uppercase font-bold tracking-widest shrink-0">
                            <?= htmlspecialchars($display_category) ?>
                        </span>
                    </div>
                    
                    <p class="text-sm text-gray-400 leading-relaxed mb-4 line-clamp-2 italic">
                        "<?= htmlspecialchars(strip_tags($row['penerangan'])) ?>"
                    </p>
                    
                    <button onclick='openViewModal(<?= json_encode($row) ?>)' class="text-purple-400 text-xs font-semibold hover:text-purple-300 transition-colors mb-6 text-left w-max">
                        Read Full Content...
                    </button>
                    
                    <div class="pt-4 border-t border-white/5 flex justify-between items-center mt-auto">
                        <a href="pages_proses_hapus_content.php?id=<?= $row['id'] ?>" 
                           onclick="return confirm('Are you sure you want to delete this content? This action cannot be undone.')"
                           class="w-8 h-8 flex items-center justify-center rounded-lg text-red-400/80 hover:bg-red-500/10 hover:text-red-400 transition-all">
                            <i class="fas fa-trash-alt"></i>
                        </a>

                        <button onclick='openEditModal(<?= json_encode($row) ?>)' 
                                class="flex items-center text-blue-400 hover:text-blue-300 text-xs font-semibold transition-colors px-3 py-1.5 rounded-lg hover:bg-blue-500/10">
                            <i class="fas fa-edit mr-2"></i> Edit Content
                        </button>
                    </div>
                </div>
            </div>
            <?php
        }
    } else {
        echo '<div class="col-span-1 md:col-span-2 text-center py-20 bg-[#16181d] rounded-2xl border border-dashed border-white/10">
                <i class="fas fa-folder-open text-4xl text-gray-600 mb-4 block"></i>
                <h3 class="text-white font-medium mb-1">No Content Available</h3>
                <p class="text-gray-500 text-sm">Your information directory is currently empty. Please add content to populate the kiosk.</p>
              </div>';
    }
    ?>
</div>

<div id="modalTambahContent" class="fixed inset-0 bg-black/60 backdrop-blur-sm hidden z-[100] flex items-center justify-center p-4">
    <div class="bg-[#16181d] p-8 rounded-2xl w-full max-w-md border border-white/5 shadow-2xl relative">
        <h3 class="text-white font-semibold text-lg mb-6 flex items-center">
            <div class="w-8 h-8 bg-purple-500/10 text-purple-400 rounded-lg flex items-center justify-center mr-3"><i class="fas fa-plus"></i></div> 
            Add New Content
        </h3>
        
        <form action="pages_proses_tambah_content.php" method="POST" enctype="multipart/form-data" class="space-y-4">
            <div>
                <label class="block text-xs font-medium text-gray-400 mb-1.5">Content Title</label>
                <input type="text" name="tajuk" placeholder="Enter title (e.g. Campus Map)" required class="w-full bg-[#0b0c10] border border-white/5 rounded-xl p-3 text-sm text-white outline-none focus:border-purple-500 transition-colors">
            </div>
            
            <div>
                <label class="block text-xs font-medium text-gray-400 mb-1.5">Category</label>
                <select name="kategori" class="w-full bg-[#0b0c10] border border-white/5 rounded-xl p-3 text-sm text-white outline-none focus:border-purple-500 appearance-none">
                    <option value="GENERAL">GENERAL</option>
                    <option value="IMPORTANT">IMPORTANT</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-400 mb-1.5">Description</label>
                <textarea name="penerangan" placeholder="Provide detailed information here..." rows="4" required class="w-full bg-[#0b0c10] border border-white/5 rounded-xl p-3 text-sm text-white outline-none focus:border-purple-500 transition-colors resize-none"></textarea>
            </div>
            
            <div>
                <label class="block text-xs font-medium text-gray-400 mb-1.5">Cover Image(s)</label>
                <input type="file" name="gambar[]" multiple accept="image/*" class="w-full text-xs text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-white/5 file:text-white hover:file:bg-white/10 transition-all cursor-pointer">
            </div>
            
            <div class="flex space-x-3 pt-6 border-t border-white/5">
                <button type="button" onclick="document.getElementById('modalTambahContent').classList.add('hidden')" class="flex-1 bg-white/5 hover:bg-white/10 text-white py-2.5 rounded-xl text-sm font-medium transition-colors">Cancel</button>
                <button type="submit" class="flex-1 bg-purple-600 hover:bg-purple-500 text-white py-2.5 rounded-xl text-sm font-medium shadow-lg shadow-purple-500/20 transition-colors">Save Content</button>
            </div>
        </form>
    </div>
</div>

<div id="modalEditContent" class="fixed inset-0 bg-black/60 backdrop-blur-sm hidden z-[100] flex items-center justify-center p-4">
    <div class="bg-[#16181d] p-8 rounded-2xl w-full max-w-md border border-white/5 shadow-2xl relative">
        <h3 class="text-white font-semibold text-lg mb-6 flex items-center">
            <div class="w-8 h-8 bg-blue-500/10 text-blue-400 rounded-lg flex items-center justify-center mr-3"><i class="fas fa-edit"></i></div> 
            Edit Content Details
        </h3>
        
        <form action="pages_proses_edit_content.php" method="POST" enctype="multipart/form-data" class="space-y-4">
            <input type="hidden" name="id" id="edit_id">
            
            <div>
                <label class="block text-xs font-medium text-gray-400 mb-1.5">Content Title</label>
                <input type="text" name="tajuk" id="edit_tajuk" required class="w-full bg-[#0b0c10] border border-white/5 rounded-xl p-3 text-sm text-white outline-none focus:border-blue-500 transition-colors">
            </div>
            
            <div>
                <label class="block text-xs font-medium text-gray-400 mb-1.5">Category</label>
                <select name="kategori" id="edit_kategori" class="w-full bg-[#0b0c10] border border-white/5 rounded-xl p-3 text-sm text-white outline-none focus:border-blue-500 appearance-none">
                    <option value="GENERAL">GENERAL</option>
                    <option value="IMPORTANT">IMPORTANT</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-400 mb-1.5">Description</label>
                <textarea name="penerangan" id="edit_penerangan" rows="4" required class="w-full bg-[#0b0c10] border border-white/5 rounded-xl p-3 text-sm text-white outline-none focus:border-blue-500 transition-colors resize-none"></textarea>
            </div>
            
            <div>
                <label class="block text-xs font-medium text-gray-400 mb-1.5">Update Image(s) (Optional)</label>
                <input type="file" name="gambar[]" multiple accept="image/*" class="w-full text-xs text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-white/5 file:text-white hover:file:bg-white/10 transition-all cursor-pointer">
            </div>
            
            <div class="flex space-x-3 pt-6 border-t border-white/5">
                <button type="button" onclick="document.getElementById('modalEditContent').classList.add('hidden')" class="flex-1 bg-white/5 hover:bg-white/10 text-white py-2.5 rounded-xl text-sm font-medium transition-colors">Cancel</button>
                <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-500 text-white py-2.5 rounded-xl text-sm font-medium shadow-lg shadow-blue-500/20 transition-colors">Update Content</button>
            </div>
        </form>
    </div>
</div>

<div id="modalViewContent" class="fixed inset-0 bg-black/80 backdrop-blur-md hidden z-[110] flex items-center justify-center p-4">
    <div class="bg-[#16181d] rounded-2xl w-full max-w-3xl border border-white/5 overflow-hidden shadow-2xl flex flex-col max-h-[90vh]">
        
        <div class="overflow-y-auto flex-1 flex flex-col relative">
            
            <div id="view_image_wrapper" class="relative w-full bg-[#0b0c10]" style="display: none;">
                <div id="view_image_gallery" class="flex flex-col w-full">
                    </div>
                <div class="absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-[#16181d] to-transparent pointer-events-none"></div>
            </div>
            
            <div class="p-8 text-white relative z-10 -mt-4">
                <div class="flex justify-between items-start mb-6 gap-4 border-b border-white/10 pb-4">
                    <h3 id="view_tajuk" class="font-bold text-2xl leading-tight"></h3>
                    <span id="view_kategori_badge" class="text-[10px] px-2.5 py-1 rounded-md font-bold uppercase tracking-widest shrink-0 border"></span>
                </div>
                
                <div id="view_penerangan" class="text-gray-300 text-sm leading-relaxed whitespace-pre-wrap space-y-4"></div>
            </div>

        </div>
        
        <div class="p-5 border-t border-white/5 bg-[#111216] shrink-0">
            <button onclick="document.getElementById('modalViewContent').classList.add('hidden')" 
                    class="w-full bg-white/5 hover:bg-white/10 text-white py-3 rounded-xl font-medium transition-colors">
                Close Preview
            </button>
        </div>
    </div>
</div>

<script>
function openEditModal(data) {
    const modal = document.getElementById('modalEditContent');
    if(modal) {
        document.getElementById('edit_id').value = data.id;
        document.getElementById('edit_tajuk').value = data.tajuk;
        
        const tempDiv = document.createElement("div");
        tempDiv.innerHTML = data.penerangan;
        document.getElementById('edit_penerangan').value = tempDiv.textContent || tempDiv.innerText || "";
        
        let kat = (data.kategori || 'GENERAL').toUpperCase();
        if(kat === 'UMUM') kat = 'GENERAL';
        if(kat === 'PENTING') kat = 'IMPORTANT';
        document.getElementById('edit_kategori').value = kat;
        
        modal.classList.remove('hidden');
    }
}

function openViewModal(data) {
    document.getElementById('view_tajuk').innerText = data.tajuk;
    document.getElementById('view_penerangan').innerHTML = data.penerangan;
    
    // Logik baru untuk paparkan banyak gambar
    const imgWrapper = document.getElementById('view_image_wrapper');
    const imgGallery = document.getElementById('view_image_gallery');
    
    // Clear gallery setiap kali modal buka
    imgGallery.innerHTML = '';
    
    if (data.gambar && data.gambar.trim() !== '') {
        // Pecahkan koma
        const images = data.gambar.split(',');
        
        // Loop setiap gambar dan buat tag <img>
        images.forEach(function(imgName) {
            const trimmedName = imgName.trim();
            if (trimmedName) {
                const imgEl = document.createElement('img');
                imgEl.src = 'uploads/' + trimmedName;
                imgEl.className = 'w-full h-auto object-contain opacity-95 border-b border-white/5'; // style seakan asal
                imgGallery.appendChild(imgEl);
            }
        });
        
        imgWrapper.style.display = 'block';
    } else {
        imgWrapper.style.display = 'none';
    }
    
    const badge = document.getElementById('view_kategori_badge');
    let kat = (data.kategori || 'GENERAL').toUpperCase();
    if(kat === 'UMUM') kat = 'GENERAL';
    if(kat === 'PENTING') kat = 'IMPORTANT';
    
    badge.innerText = kat;
    badge.className = "text-[10px] px-2.5 py-1 rounded-md font-bold uppercase tracking-widest shrink-0 " + 
                     (kat === 'IMPORTANT' ? 'bg-rose-500/10 text-rose-400 border-rose-500/20' : 'bg-blue-500/10 text-blue-400 border-blue-500/20');

    document.getElementById('modalViewContent').classList.remove('hidden');
}
</script>