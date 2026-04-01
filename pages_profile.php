<?php 
// include('config.php'); // config.php is already included in index.php

// 1. Get ID from session. Fallback to the current ID 5 if session isn't set.
$admin_id = $_SESSION['admin_id'] ?? 5; 

// 2. Fetch data using the correct columns 'nama' and 'profile_image'
$res = mysqli_query($conn, "SELECT * FROM admin_profile WHERE id = '$admin_id'");
$user = mysqli_fetch_assoc($res);

// 3. AUTO-FIX: If no data found for this ID, fetch the most recent admin
if (!$user) {
    $backup_res = mysqli_query($conn, "SELECT * FROM admin_profile ORDER BY id DESC LIMIT 1");
    $user = mysqli_fetch_assoc($backup_res);
}

// 4. Image Logic with Cache Buster
$current_img = (!empty($user['profile_image']) && file_exists('uploads/'.$user['profile_image'])) 
               ? 'uploads/'.$user['profile_image'].'?v='.time() 
               : 'https://ui-avatars.com/api/?name='.urlencode($user['nama'] ?? 'Admin').'&background=a855f7&color=fff&bold=true';

// FIX: Check if date exists and is not 0000-00-00
if (!empty($user['tarikh_sertai']) && $user['tarikh_sertai'] != '0000-00-00 00:00:00') {
    $date_joined = date("d M Y", strtotime($user['tarikh_sertai']));
} else {
    $date_joined = "Not Set"; 
}
?>

<div class="mb-8 flex justify-between items-end">
    <div>
        <h2 class="text-2xl font-bold text-white tracking-wide">Admin Profile</h2>
        <p class="text-gray-500 text-sm mt-1">Manage your personal details and account settings</p>
    </div>
    <button onclick="toggleEditForm()" class="bg-blue-500/10 hover:bg-blue-500/20 text-blue-400 border border-blue-500/20 px-4 py-2.5 rounded-xl text-xs font-semibold transition-all flex items-center gap-2 shadow-sm">
        <i class="fas fa-pencil-alt"></i> Edit Profile
    </button>
</div>

<div class="space-y-6">
    <div id="profileView" class="bg-[#16181d] rounded-2xl border border-white/5 overflow-hidden shadow-2xl relative group transition-all">
        
        <div class="absolute -top-20 -right-20 w-48 h-48 bg-blue-500/10 blur-3xl rounded-full pointer-events-none"></div>

        <div class="h-32 bg-gradient-to-r from-[#0b0c10] to-[#111216] border-b border-white/5 relative">
            <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAiIGhlaWdodD0iMjAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGNpcmNsZSBjeD0iMSIgY3k9IjEiIHI9IjEiIGZpbGw9InJnYmEoMjU1LDI1NSwyNTUsMC4wMykiLz48L3N2Zz4=')] opacity-50"></div>
        </div>
        
        <div class="px-8 pb-8 -mt-16 flex flex-col items-center relative z-10">
            <div class="relative">
                <div class="w-32 h-32 bg-[#0b0c10] rounded-full border-4 border-[#16181d] overflow-hidden shadow-xl">
                    <img id="display_img" src="<?= $current_img ?>" class="w-full h-full object-cover">
                </div>
                <div class="absolute -bottom-2 -right-2 bg-blue-500 text-white text-[10px] font-black px-2.5 py-1 rounded-lg shadow-[0_0_15px_rgba(59,130,246,0.5)] border-2 border-[#16181d] uppercase tracking-tighter">
                    Root
                </div>
            </div>
            
            <div class="mt-4 text-center">
                <h3 class="text-2xl font-bold text-white tracking-tight notranslate"><?= htmlspecialchars($user['nama'] ?? 'Unknown Admin') ?></h3>
                <span class="inline-block mt-2 bg-white/5 border border-white/10 text-gray-400 px-3 py-1 rounded-md text-[10px] font-bold tracking-widest uppercase shadow-sm notranslate">
                    DATABASE ID: <?= htmlspecialchars($user['id'] ?? 'N/A') ?>
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-8 w-full border-t border-white/5 pt-8">
                <div class="flex flex-col items-center p-5 bg-[#0b0c10] rounded-xl border border-white/5">
                    <i class="fas fa-envelope text-gray-600 mb-2.5 text-lg"></i>
                    <p class="text-[9px] font-bold text-gray-500 uppercase tracking-widest mb-1">Email Address</p>
                    <p class="text-gray-200 text-sm font-medium notranslate"><?= htmlspecialchars($user['email'] ?? 'No email provided') ?></p>
                </div>
                
                <div class="flex flex-col items-center p-5 bg-[#0b0c10] rounded-xl border border-white/5">
                    <i class="fas fa-phone-alt text-gray-600 mb-2.5 text-lg"></i>
                    <p class="text-[9px] font-bold text-gray-500 uppercase tracking-widest mb-1">Phone Number</p>
                    <p class="text-gray-200 text-sm font-medium"><?= htmlspecialchars($user['telefon'] ?? 'Not set') ?></p>
                </div>
                
                <div class="flex flex-col items-center p-5 bg-[#0b0c10] rounded-xl border border-white/5 relative overflow-hidden">
                    <div class="absolute -right-4 -bottom-4 w-16 h-16 bg-blue-500/10 blur-xl rounded-full"></div>
                    <i class="fas fa-calendar-check text-blue-400/60 mb-2.5 text-lg"></i>
                    <p class="text-[9px] font-bold text-gray-500 uppercase tracking-widest mb-1">Joined Date</p>
                    <p class="text-blue-400 text-sm font-semibold"><?= $date_joined ?></p>
                </div>
            </div>
        </div>
    </div>

    <div id="editForm" class="hidden">
        <div class="bg-[#16181d] rounded-2xl p-8 border border-white/5 shadow-2xl relative">
            <h3 class="text-lg font-semibold text-white mb-6 flex items-center">
                <div class="w-8 h-8 bg-blue-500/10 text-blue-400 rounded-lg flex items-center justify-center mr-3"><i class="fas fa-user-edit"></i></div>
                Edit Personal Details
            </h3>
            
            <form action="update_profile.php" method="POST" enctype="multipart/form-data" class="space-y-5">
                <input type="hidden" name="id" value="<?= $admin_id ?>">
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    
                    <div class="md:col-span-2 bg-[#0b0c10] p-4 rounded-xl border border-white/5 flex items-center gap-4">
                        <div class="w-14 h-14 rounded-full overflow-hidden shrink-0 border border-white/10">
                            <img src="<?= $current_img ?>" class="w-full h-full object-cover">
                        </div>
                        <div class="flex-1">
                            <label class="text-xs font-medium text-gray-400 mb-1 block">Change Profile Photo</label>
                            <input type="file" name="profile_img" onchange="previewImage(this)" class="w-full text-xs text-gray-400 file:mr-4 file:py-1.5 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-white/5 file:text-white hover:file:bg-white/10 transition-all cursor-pointer">
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-xs font-medium text-gray-400 mb-1.5">Full Name</label>
                        <input type="text" name="nama" value="<?= htmlspecialchars($user['nama'] ?? '') ?>" class="w-full bg-[#0b0c10] border border-white/5 rounded-xl p-3 text-sm text-white outline-none focus:border-blue-500 transition-colors">
                    </div>
                    
                    <div>
                        <label class="block text-xs font-medium text-gray-400 mb-1.5">Email Address</label>
                        <input type="email" name="email" value="<?= htmlspecialchars($user['email'] ?? '') ?>" class="w-full bg-[#0b0c10] border border-white/5 rounded-xl p-3 text-sm text-white outline-none focus:border-blue-500 transition-colors">
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-xs font-medium text-gray-400 mb-1.5">Phone Number</label>
                        <input type="text" name="telefon" value="<?= htmlspecialchars($user['telefon'] ?? '') ?>" class="w-full bg-[#0b0c10] border border-white/5 rounded-xl p-3 text-sm text-white outline-none focus:border-blue-500 transition-colors">
                    </div>

                    <div class="md:col-span-2 pt-4 border-t border-white/5 mt-2">
                        <label class="block text-[10px] font-bold text-rose-400 uppercase tracking-widest mb-2">Security: Change Password</label>
                        <div class="relative">
                            <i class="fas fa-lock absolute left-4 top-3.5 text-gray-600"></i>
                            <input type="password" name="new_password" id="new_password" oninput="checkStrength()" placeholder="Leave blank to keep current password" class="w-full bg-[#0b0c10] border border-white/5 rounded-xl p-3 pl-11 text-sm text-white outline-none focus:border-rose-500 transition-all">
                        </div>
                        
                        <div class="mt-3 px-1">
                            <div class="flex justify-between items-center mb-1">
                                <span id="strength-text" class="text-[9px] font-bold uppercase tracking-tighter text-gray-600">Strength: None</span>
                                <span id="strength-percent" class="text-[9px] text-gray-600">0%</span>
                            </div>
                            <div class="h-1 w-full bg-white/5 rounded-full overflow-hidden">
                                <div id="strength-bar" class="h-full w-0 transition-all duration-500 bg-gray-600"></div>
                            </div>
                        </div>
                        <p class="text-[10px] text-gray-500 mt-2 ml-1 italic">*Use 8+ characters with mixed letters and numbers.</p>
                    </div>
                </div>

                <div class="flex gap-3 pt-6 border-t border-white/5">
                    <button type="button" onclick="toggleEditForm()" class="flex-1 bg-white/5 hover:bg-white/10 text-white py-2.5 rounded-xl text-sm font-medium transition-colors">Cancel</button>
                    <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-500 text-white py-2.5 rounded-xl text-sm font-medium shadow-lg shadow-blue-500/20 transition-colors">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function toggleEditForm() {
    const form = document.getElementById('editForm');
    form.classList.toggle('hidden');
    
    if (!form.classList.contains('hidden')) {
        setTimeout(() => {
            form.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }, 100);
    }
}

function previewImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('display_img').src = e.target.result;
            input.parentElement.previousElementSibling.firstElementChild.src = e.target.result;
        }
        reader.readAsDataURL(input.files[0]);
    }
}

function checkStrength() {
    const password = document.getElementById('new_password').value;
    const bar = document.getElementById('strength-bar');
    const text = document.getElementById('strength-text');
    const percent = document.getElementById('strength-percent');
    
    let strength = 0;

    if (password.length === 0) {
        bar.style.width = '0%';
        bar.className = 'h-full transition-all duration-500 bg-gray-600';
        text.innerText = 'Strength: None';
        text.className = 'text-[9px] font-bold uppercase tracking-tighter text-gray-600';
        percent.innerText = '0%';
        return;
    }

    if (password.length >= 8) strength += 25;
    if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength += 25;
    if (password.match(/\d/)) strength += 25;
    if (password.match(/[^a-zA-Z\d]/)) strength += 25;

    bar.style.width = strength + '%';
    percent.innerText = strength + '%';

    if (strength <= 25) {
        bar.className = 'h-full bg-rose-500 shadow-[0_0_10px_rgba(244,63,94,0.5)]';
        text.innerText = 'Strength: Weak';
        text.className = 'text-[9px] font-bold uppercase tracking-tighter text-rose-500';
    } else if (strength <= 50) {
        bar.className = 'h-full bg-orange-500 shadow-[0_0_10px_rgba(249,115,22,0.5)]';
        text.innerText = 'Strength: Medium';
        text.className = 'text-[9px] font-bold uppercase tracking-tighter text-orange-500';
    } else if (strength <= 75) {
        bar.className = 'h-full bg-blue-500 shadow-[0_0_10px_rgba(59,130,246,0.5)]';
        text.innerText = 'Strength: Good';
        text.className = 'text-[9px] font-bold uppercase tracking-tighter text-blue-500';
    } else {
        bar.className = 'h-full bg-emerald-500 shadow-[0_0_10px_rgba(16,185,129,0.5)]';
        text.innerText = 'Strength: Strong';
        text.className = 'text-[9px] font-bold uppercase tracking-tighter text-emerald-500';
    }
}
</script>