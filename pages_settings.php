<?php 
// Pastikan connection database ada jika perlu panggil info sistem secara dinamik
include('config.php'); 
?>

<div class="fixed inset-y-0 right-0 w-80 bg-[#1c2130] border-l border-gray-800 shadow-2xl z-[150] p-6 text-white overflow-y-auto">
    
    <div class="flex justify-between items-center mb-10">
        <h2 class="text-2xl font-bold italic notranslate" data-translate="set">Settings</h2>
        <button onclick="toggleSettings()" class="text-gray-400 hover:text-white transition-colors p-2">
            <i class="fas fa-times text-xl"></i>
        </button>
    </div>

    <div class="space-y-8">
        
        <div>
            <label class="block text-[10px] font-bold text-blue-500 uppercase mb-4 tracking-[0.2em]">Language / Bahasa</label>
            
            <div id="google_translate_element" style="position: absolute; opacity: 0; pointer-events: none; z-index: -1;"></div>
            
            <div class="grid grid-cols-2 gap-3">
                <button onclick="changeLanguage('en')" id="btn-en" 
                    class="bg-gray-900 border border-gray-800 text-gray-400 py-3 rounded-xl text-[10px] font-bold hover:border-blue-500 transition-all tracking-widest uppercase notranslate">
                    ENGLISH
                </button>
                <button onclick="changeLanguage('ms')" id="btn-ms" 
                    class="bg-gray-900 border border-gray-800 text-gray-400 py-3 rounded-xl text-[10px] font-bold hover:border-blue-500 transition-all tracking-widest uppercase notranslate">
                    B. MELAYU
                </button>
            </div>
        </div>

        <hr class="border-gray-800/50">

        <div>
            <label class="block text-[10px] font-bold text-gray-500 uppercase mb-4 tracking-[0.2em]">System Information</label>
            <div class="bg-gray-900/40 p-5 rounded-2xl border border-gray-800 space-y-3">
                <div class="flex justify-between items-center text-[11px]">
                    <span class="text-gray-500 font-medium">Version</span>
                    <span class="text-blue-400 font-mono font-bold italic">2.0.4-Stable</span>
                </div>
                <div class="flex justify-between items-center text-[11px]">
                    <span class="text-gray-500 font-medium">Database</span>
                    <span class="text-green-400 font-mono italic">Connected</span>
                </div>
                <div class="flex justify-between items-center text-[11px]">
                    <span class="text-gray-500 font-medium">ID Admin</span>
                    <span class="text-white font-mono uppercase tracking-tighter">ADM-2025-001</span>
                </div>
            </div>
        </div>

        <hr class="border-gray-800/50">

        <div>
            <label class="block text-[10px] font-bold text-red-500 uppercase mb-3 tracking-[0.2em]">Danger Zone</label>
            <p class="text-[9px] text-gray-600 mb-4 leading-relaxed italic">
                *Memadamkan semua data konten (news & activities) secara kekal dari pangkalan data.
            </p>
            <button onclick="confirmReset()" 
                class="w-full bg-red-600/10 border border-red-600/20 text-red-500 py-4 rounded-xl text-[10px] font-black hover:bg-red-600 hover:text-white transition-all tracking-[0.2em] flex items-center justify-center gap-2 group">
                <i class="fas fa-exclamation-triangle group-hover:animate-pulse"></i> RESET TO DEFAULT
            </button>
        </div>

    </div>
</div>

<script type="text/javascript">
    // 1. Check saved language on load & Update UI
    document.addEventListener("DOMContentLoaded", () => {
        const savedLang = localStorage.getItem('selectedLang') || 'en';
        updateButtonUI(savedLang);
    });

    // 2. Change Language Logic (Sync dengan index.php)
    function changeLanguage(langCode) {
        // Panggil applyManualTranslation yang ada kat index.php
        if (typeof applyManualTranslation === "function") {
            applyManualTranslation(langCode);
        }

        // Trigger Google Translate
        const googleSelect = document.querySelector('select.goog-te-combo');
        if (googleSelect) {
            googleSelect.value = langCode;
            googleSelect.dispatchEvent(new Event('change'));
            localStorage.setItem('selectedLang', langCode);
            updateButtonUI(langCode);
        }
    }

    // 3. UI Update for Buttons
    function updateButtonUI(langCode) {
        const btnEn = document.getElementById('btn-en');
        const btnMs = document.getElementById('btn-ms');
        
        if (!btnEn || !btnMs) return;

        const activeClass = "bg-blue-600 border border-blue-500 text-white py-3 rounded-xl text-[10px] font-bold transition-all tracking-widest shadow-lg shadow-blue-900/20";
        const inactiveClass = "bg-gray-900 border border-gray-800 text-gray-400 py-3 rounded-xl text-[10px] font-bold hover:border-blue-500 transition-all tracking-widest";
        
        if (langCode === 'en') {
            btnEn.className = activeClass;
            btnMs.className = inactiveClass;
        } else {
            btnMs.className = activeClass;
            btnEn.className = inactiveClass;
        }
    }

    // 4. Reset Function (Kekal panggil fail reset kau)
    function confirmReset() {
        if (confirm("AMARAN: Semua data dalam table 'contents', 'news' dan 'activities' akan dipadamkan. Teruskan?")) {
            if (confirm("PENGESAHAN TERAKHIR: Anda akan kehilangan semua data. Klik OK untuk Reset.")) {
                window.location.href = "pages_proses_reset.php";
            }
        }
    }
</script>

<style>
    /* Sembunyikan Google Translate punya bar */
    .goog-te-banner-frame.skiptranslate, 
    .goog-te-gadget-icon, 
    #goog-gt-tt, 
    .goog-te-balloon-frame { 
        display: none !important; 
    }
    body { top: 0px !important; }
    .goog-tooltip { display: none !important; }
    .goog-text-highlight { background-color: transparent !important; box-shadow: none !important; }
</style>