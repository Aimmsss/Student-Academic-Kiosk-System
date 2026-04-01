<?php
header('Content-Type: application/json');
set_time_limit(0); 
include '../config.php';

if (isset($_POST['message'])) {
    $userMsg = mysqli_real_escape_string($conn, $_POST['message']);
    
    // ==========================================
    // 1. DATABASE RETRIEVAL (The 'R' in RAG)
    // ==========================================
    $query = "SELECT * FROM contents WHERE kategori LIKE '%$userMsg%' OR tajuk LIKE '%$userMsg%' OR penerangan LIKE '%$userMsg%' LIMIT 5";
    $result = @mysqli_query($conn, $query); 
    
    $dbContextArray = [];
    $imagesArray = [];

    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $dbContextArray[] = "Title: " . $row['tajuk'] . "\nDetails: " . $row['penerangan'];
            
            // LOGIK BARU: Pecahkan koma untuk multiple images
            if (!empty($row['gambar'])) {
                $gambarList = explode(',', $row['gambar']); // Potong koma
                foreach($gambarList as $img) {
                    $imgTrimmed = trim($img);
                    if(!empty($imgTrimmed)) {
                        $imagesArray[] = $imgTrimmed; // Masukkan satu-satu dalam array
                    }
                }
            }
        }
        $dbContext = implode("\n\n---\n\n", $dbContextArray);
    } else {
        $dbContext = "No specific information found in the database for this query.";
    }

    // ==========================================
    // 2. SYSTEM PROMPT (RAMAH TAPI PANTAS)
    // ==========================================
    $systemPrompt = "You are AI, a friendly, warm, and highly efficient AI Assistant for UPTM Academic Kiosk. 
    Database info: $dbContext
    
    INSTRUCTIONS FOR A FAST & FRIENDLY RESPONSE:
    1. Answer using ONLY the database info.
    2. Be warm and friendly, but keep it brief. Maximum 2 to 3 short sentences.
    3. You can start with a short cheerful greeting (e.g., 'Hai!', 'Boleh!', 'Sure!').
    4. If the info details are weird or unclear (like 'kkk'), just cheerfully mention the Title, point out that the image/document is provided above, and advise them to contact the MIM Helpdesk.
    5. DO NOT output raw formatting like '[Title:]' or 'Details:'. Speak like a natural, helpful human.";

    // ==========================================
    // 3. API CONFIGURATIONS (GROQ & OLLAMA)
    // ==========================================
    $apiKey = "XXXXXXXX"; 
    
    // Groq API Configuration (Online Mode)
    $dataGroq = [
        "model" => "llama-3.1-8b-instant", 
        "messages" => [
            ["role" => "system", "content" => $systemPrompt],
            ["role" => "user", "content" => $userMsg]
        ],
        "temperature" => 0.5, 
        "max_tokens" => 200 
    ];

    // Ollama API Configuration (Offline Mode - TURBO BOOSTED)
    $dataOllama = [
        "model" => "qwen2.5:1.5b", 
        "messages" => [
            ["role" => "system", "content" => $systemPrompt],
            ["role" => "user", "content" => $userMsg]
        ],
        "keep_alive" => -1, // 🔥 PAKSA AI SENTIASA HIDUP DALAM RAM (Takde loading lama masa mula-mula)
        "options" => [
            "num_ctx" => 512,       // 🔥 KECILKAN MEJA MEMORI (Jimat RAM, fikir pantas)
            "num_predict" => 120,   // 🔥 Ganti 'max_tokens' supaya Ollama faham
            "temperature" => 0.3    // 🔥 Rendahkan sikit emosi supaya tak bazir masa reka ayat berbunga
        ]
    ];

    // ==========================================
    // 4. EXECUTE GROQ FIRST (PLAN A)
    // ==========================================
    $ch = curl_init("https://api.groq.com/openai/v1/chat/completions");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($dataGroq));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Content-Type: application/json",
        "Authorization: Bearer " . $apiKey
    ]);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); 
    curl_setopt($ch, CURLOPT_TIMEOUT, 1); // Cuma tunggu 1 saat je kalau takde internet

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_errno($ch);
    curl_close($ch);

    $usedOffline = false;

    // ==========================================
    // 5. IF GROQ FAILS / NO INTERNET -> USE OLLAMA (PLAN B)
    // ==========================================
    if ($curlError || $httpCode != 200) {
        $usedOffline = true; 
        
        $ch2 = curl_init("http://127.0.0.1:11434/v1/chat/completions"); 
        curl_setopt($ch2, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch2, CURLOPT_POST, true);
        curl_setopt($ch2, CURLOPT_POSTFIELDS, json_encode($dataOllama));
        curl_setopt($ch2, CURLOPT_HTTPHEADER, [
            "Content-Type: application/json"
        ]);
        curl_setopt($ch2, CURLOPT_TIMEOUT, 40); 

        $response = curl_exec($ch2);
        $httpCode2 = curl_getinfo($ch2, CURLINFO_HTTP_CODE);
        $curlError2 = curl_error($ch2); 
        curl_close($ch2);

        if ($response === false || $httpCode2 != 200) {
            echo json_encode([
                'status' => 'error',
                'reply' => "Sistem Offline Gagal: AI tempatan terlalu sibuk atau tertutup. Punca: " . ($curlError2 ? $curlError2 : "HTTP $httpCode2"),
                'gambar' => ""
            ]);
            exit;
        }
    }

    // ==========================================
    // 6. JSON PARSING & UI RESPONSE
    // ==========================================
    $responseData = json_decode($response, true);
    $aiReply = $responseData['choices'][0]['message']['content'];
    
    if ($usedOffline) {
        $aiReply .= "\n\n*(Respon ini dijanakan secara Offline)*";
    }
    
    $aiReplyHtml = preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', $aiReply);
    $aiReplyHtml = nl2br($aiReplyHtml);

    $allImagesHtml = "";
    if (count($imagesArray) > 0) {
        $imagesArray = array_unique($imagesArray);
        foreach ($imagesArray as $img) {
            $imgClean = htmlspecialchars($img, ENT_QUOTES);
            $allImagesHtml .= "<img src='../uploads/{$imgClean}' onclick='window.open(this.src, \"_blank\")' class='w-full max-h-[400px] object-contain rounded-xl mb-4 border border-gray-200 shadow-sm cursor-pointer hover:shadow-md transition-all bg-gray-50' title='Click to view full image' onerror='this.style.display=\"none\"'>";
        }
    }

    $finalOutput = $allImagesHtml . $aiReplyHtml;

    // Output disatukan terus masuk reply (Javascript frontend tak perlu render gambar lagi)
    echo json_encode([
        'status' => 'success',
        'reply' => $finalOutput, 
        'gambar' => "" 
    ]);
} else {
    echo json_encode([
        'status' => 'error',
        'reply' => 'No message received.',
        'gambar' => ""
    ]);
}
?>