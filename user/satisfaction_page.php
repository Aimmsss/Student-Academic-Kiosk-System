<div class="max-w-2xl mx-auto py-10 animate-in fade-in zoom-in duration-500">
    <div class="text-center mb-10">
        <div class="w-20 h-20 bg-yellow-100 text-yellow-500 rounded-[2.5rem] flex items-center justify-center mx-auto mb-6 text-3xl shadow-xl shadow-yellow-200/30 animate-bounce">
            <i class="fas fa-star"></i>
        </div>
        <h2 class="text-3xl font-black text-gray-900 tracking-tight uppercase italic">User Satisfaction</h2>
        <p class="text-gray-400 text-sm mt-2 font-medium tracking-wide">Help us improve the quality of the UPTM Kiosk with your feedback.</p>
    </div>

    <div class="bg-white p-10 rounded-[3.5rem] shadow-2xl shadow-blue-500/5 border border-gray-100 relative overflow-hidden">
        <div class="absolute -top-24 -left-24 w-48 h-48 bg-yellow-50 rounded-full blur-3xl opacity-60"></div>

        <?php if(isset($_GET['status']) && $_GET['status'] == 'success'): ?>
            <div class="mb-8 p-4 bg-emerald-500 text-white rounded-2xl text-center font-black uppercase text-[10px] tracking-widest animate-in slide-in-from-top-4 shadow-lg shadow-emerald-500/20">
                <i class="fas fa-check-circle mr-2"></i> Thank you! Your feedback has been recorded.
            </div>
        <?php endif; ?>

        <form action="?page=satisfaction" method="POST" class="space-y-10 relative z-10">
            <div class="text-center">
                <label class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] block mb-8">How was your experience today?</label>
                
                <div class="flex justify-center gap-3">
                    <?php 
                    $emojis = ['😠', '🙁', '😐', '🙂', '🤩'];
                    $labels = ['Poor', 'Fair', 'Good', 'Great', 'Excel!'];
                    for($i=1; $i<=5; $i++): 
                    ?>
                    <label class="cursor-pointer group flex-1">
                        <input type="radio" name="rating" value="<?= $i ?>" class="hidden peer" required>
                        <div class="w-full py-6 bg-gray-50 rounded-[2rem] flex flex-col items-center justify-center border-2 border-transparent 
                                    peer-checked:border-blue-500 peer-checked:bg-blue-50 peer-checked:shadow-xl peer-checked:shadow-blue-500/10 
                                    peer-checked:-translate-y-2 transition-all duration-300 hover:bg-gray-100 group-active:scale-95">
                            <span class="text-2xl group-hover:scale-125 transition-transform duration-300 peer-checked:scale-125">
                                <?= $emojis[$i-1] ?>
                            </span>
                            <span class="text-[9px] font-black text-gray-400 mt-2 uppercase tracking-tighter peer-checked:text-blue-600">
                                <?= $labels[$i-1] ?>
                            </span>
                        </div>
                    </label>
                    <?php endfor; ?>
                </div>
            </div>

            <div class="space-y-3">
                <label class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] block ml-4">Your Comments</label>
                <textarea name="komen" rows="4" placeholder="What do you think about this portal? Your feedback helps Gemma learn!" 
                    class="w-full bg-gray-50 border-2 border-gray-50 rounded-[2.5rem] p-8 text-sm focus:outline-none focus:border-blue-500 focus:bg-white transition-all shadow-inner resize-none" required></textarea>
            </div>

            <button type="submit" name="hantar_feedback" class="w-full bg-[#1a1f2b] text-white py-6 rounded-[2rem] font-black uppercase tracking-[0.2em] hover:bg-blue-600 shadow-xl shadow-blue-600/20 transition-all active:scale-95 flex items-center justify-center gap-3 group">
                Submit Feedback 
                <i class="fas fa-paper-plane text-[10px] group-hover:translate-x-1 group-hover:-translate-y-1 transition-transform"></i>
            </button>
        </form>

        <?php
        if(isset($_POST['hantar_feedback'])){
            $rating = mysqli_real_escape_string($conn, $_POST['rating']);
            $komen = mysqli_real_escape_string($conn, $_POST['komen']);
            
            $sql = "INSERT INTO user_satisfaction (rating, komen) VALUES ('$rating', '$komen')";
            
            if(mysqli_query($conn, $sql)){
                echo "<script>
                    window.location.href='?page=satisfaction&status=success';
                </script>";
            }
        }
        ?>
    </div>
</div>