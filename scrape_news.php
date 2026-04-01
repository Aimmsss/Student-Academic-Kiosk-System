<?php
set_time_limit(0); 
ob_implicit_flush(true);
ob_end_flush();

require 'simple_html_dom.php';
require 'config.php';

$target_url = 'https://www.uptm.edu.my/index.php/students/academic-calendar';

echo "<h3>🤖 Melancarkan Deep Scraper v4 (Fokus Gambar & Teks)...</h3><hr>";

function get_web_page($url) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); 
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/110.0.0.0 Safari/537.36'); 
    $result = curl_exec($ch);
    curl_close($ch);
    return $result;
}

$html_content = get_web_page($target_url);

if (!$html_content) {
    die("❌ Gagal tembus server UPTM.");
}

$html = new simple_html_dom();
$html->load($html_content);

$berita_count = 0;
$links_to_scrape = array();

echo "🔍 Sedang tapis link artikel...<br>";

foreach($html->find('#sp-component h2 a, #sp-component h3 a, .sppb-addon-article a') as $a) {
    $link = $a->href;
    
    if ($link == '#' || $link == '/' || strpos($link, 'javascript') !== false) continue;
    if (strpos($link, 'eps.uptm.edu.my') !== false || strpos($link, 'view_profile') !== false || strpos($link, 'faba') !== false) continue;

    if (strpos($link, 'http') === false) {
        $link = 'https://www.uptm.edu.my' . $link;
    }
    
    if(!in_array($link, $links_to_scrape)) {
        $links_to_scrape[] = $link;
    }
}

echo "Jumpa <b>" . count($links_to_scrape) . "</b> artikel. Mula menyedut:<br><br>";

// --- PASTIKAN FOLDER UPLOADS WUJUD ---
$upload_dir = '../uploads/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

// --- LEVEL 2: MASUK PAGE & SEDUT ---
foreach($links_to_scrape as $index => $url_dalam) {
    $bil = $index + 1;
    echo "[$bil] <a href='$url_dalam' target='_blank'>$url_dalam</a> ... ";
    
    if (ob_get_level() > 0) ob_flush(); flush();

    $inner_content = get_web_page($url_dalam);
    if(!$inner_content) {
        echo "<b><span style='color:red;'>❌ Gagal buka link</span></b><br>";
        continue;
    }

    $inner_html = new simple_html_dom();
    $inner_html->load($inner_content);

    $tajuk = '';
    $penerangan = '';
    $img_url = '';

    // 1. Tarik Tajuk
    if ($t = $inner_html->find('h1, h2[itemprop=name], .article-title, .sppb-title-heading', 0)) {
        $tajuk = trim(strip_tags($t->plaintext));
    }

    // 2. Tarik Teks
    if ($p = $inner_html->find('div[itemprop=articleBody], .item-page, .sppb-addon-text', 0)) {
        $penerangan = trim($p->innertext); 
        $penerangan = strip_tags($penerangan, '<p><a><br><ul><li><strong><b><i>'); 
    }
    if ($penerangan == '') {
        if ($p2 = $inner_html->find('.article-content', 0)) {
            $penerangan = strip_tags(trim($p2->innertext), '<p><a><br>');
        }
    }

    // 3. TARIK GAMBAR (RADAR DI-UPGRADE)
    // Kita cari gambar dalam kotak artikel sebenar dulu, bukan gambar merata
    if ($i = $inner_html->find('.item-image img, div[itemprop=articleBody] img, .article-content img', 0)) {
        $img_url = $i->src;
    } elseif ($i = $inner_html->find('img', 0)) { // Fallback kalau tak jumpa
        $img_url = $i->src;
    }

    if ($tajuk != '' && $penerangan != '') {
        $tajuk_bersih = mysqli_real_escape_string($conn, $tajuk);
        $penerangan_bersih = mysqli_real_escape_string($conn, ltrim($penerangan));
        $image_name = '';

        // --- DOWNLOAD GAMBAR ---
        if ($img_url != '') {
            // Betulkan URL kalau takde https://www.uptm.edu.my
            if (strpos($img_url, 'http') === false) {
                $img_url = ltrim($img_url, '/'); // buang slash kat depan kalau ada
                $img_url = 'https://www.uptm.edu.my/' . $img_url;
            }

            // Bersihkan nama fail supaya tak error
            $nama_fail_asal = basename(parse_url($img_url, PHP_URL_PATH));
            $image_name = time() . '_' . preg_replace('/[^A-Za-z0-9.\-_]/', '', $nama_fail_asal);
            
            $upload_path = $upload_dir . $image_name; 
            
            // Sedut gambar
            $image_data = get_web_page($img_url);
            if($image_data) {
                file_put_contents($upload_path, $image_data);
                $status_gambar = "🖼️(Gambar OK)";
            } else {
                $image_name = ''; 
                $status_gambar = "⚠️(Gagal download gambar)";
            }
        } else {
            $status_gambar = "📄(Tiada gambar)";
        }

        $kategori = 'News';
        $tarikh = date('Y-m-d H:i:s');

        $check = mysqli_query($conn, "SELECT id FROM contents WHERE tajuk = '$tajuk_bersih'");
        if(mysqli_num_rows($check) == 0) {
            $query = "INSERT INTO contents (tajuk, penerangan, kategori, gambar, tarikh_kemaskini) 
                      VALUES ('$tajuk_bersih', '$penerangan_bersih', '$kategori', '$image_name', '$tarikh')";
            
            if(mysqli_query($conn, $query)) {
                echo "<b><span style='color:green;'>✅ Berjaya! $status_gambar </span></b><br>";
                $berita_count++;
            }
        } else {
            echo "<b><span style='color:gray;'>⏭️ Skip (Dah ada)</span></b><br>";
        }
    } else {
        echo "<b><span style='color:orange;'>❌ Gagal jumpa teks/tajuk.</span></b><br>";
    }

    $inner_html->clear();
    unset($inner_html);
}

echo "<hr><h4>💥 MANTAP! $berita_count berita penuh masuk database.</h4>";
$html->clear(); 
unset($html);
?>