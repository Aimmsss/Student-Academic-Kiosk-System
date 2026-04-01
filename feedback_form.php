<?php
// feedback_form.php
include('config.php');

$message = "";

if (isset($_POST['hantar_rating'])) {
    $rating = $_POST['rating'];
    $komen = mysqli_real_escape_string($conn, $_POST['komen']);
    
    $query = "INSERT INTO user_satisfaction (rating, komen) VALUES ('$rating', '$komen')";
    
    if (mysqli_query($conn, $query)) {
        $message = "<div class='bg-green-600/20 text-green-400 p-3 rounded-lg text-sm mb-4 border border-green-600/30 text-center'>
                        Terima kasih! Maklum balas anda telah disimpan.
                    </div>";
    }
}
?>

<div class="max-w-md mx-auto bg-[#1c2130] p-8 rounded-2xl border border-gray-800 shadow-2xl">
    <div class="text-center mb-6">
        <h3 class="text-xl font-bold text-white mb-2">Bagaimana pengalaman anda?</h3>
        <p class="text-gray-400 text-sm">Bantu kami tingkatkan sistem OACS</p>
    </div>

    <?= $message ?>

    <form method="POST" class="space-y-6">
        <div class="flex justify-between items-center bg-[#0f111a] p-4 rounded-xl border border-gray-800">
            <?php 
            $emojis = [1 => '😡', 2 => '☹️', 3 => '😐', 4 => '🙂', 5 => '🤩'];
            foreach($emojis as $val => $emoji): 
            ?>
                <label class="text-center cursor-pointer group">
                    <input type="radio" name="rating" value="<?= $val ?>" required class="hidden peer">
                    <div class="text-3xl grayscale peer-checked:grayscale-0 peer-checked:scale-125 transition-all duration-300 hover:grayscale-0"><?= $emoji ?></div>
                    <span class="text-[10px] text-gray-500 peer-checked:text-blue-500 font-bold block mt-1"><?= $val ?></span>
                </label>
            <?php endforeach; ?>
        </div>

        <div>
            <label class="block text-xs text-gray-500 mb-2 uppercase font-bold">Komen Anda</label>
            <textarea name="komen" rows="3" required 
                class="w-full bg-[#0f111a] border border-gray-700 rounded-lg p-3 text-sm text-white focus:border-blue-500 outline-none transition-all"
                placeholder="Apa yang boleh kami perbaiki?"></textarea>
        </div>

        <button type="submit" name="hantar_rating" 
            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-xl shadow-lg shadow-blue-900/20 transition-all transform active:scale-95">
            Hantar Maklum Balas
        </button>
    </form>
</div>