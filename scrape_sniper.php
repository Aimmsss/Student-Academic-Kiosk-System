<?php
set_time_limit(0); 
ob_implicit_flush(true);
ob_end_flush();

require 'simple_html_dom.php';
require 'config.php';

// TUKAR URL NI KE PAGE KALENDAR AKADEMIK UPTM
$target_url = 'https://www.uptm.edu.my/index.php/students/academic-calendar'; 

echo "<h3>🤖 Melancarkan Deep Scraper v9 (Anti-Tumpah / Clean HTML)...</h3><hr>";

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
$links_to_scrape = array($target_url); 

echo "🔍 Mula menganalisis page dan menyedut data...<br><br>";

$upload_dir = 'uploads/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

foreach($links_to_scrape as $index => $url_dalam) {
    $inner_content = get_web_page($url_dalam);
    if(!$inner_content) {
        echo "<b><span style=\"color:red;\">❌ Gagal buka link</span></b><br>";
        continue;
    }

    $inner_html = new simple_html_dom();
    $inner_html->load($inner_content);

    // ==========================================
    // 🌟 MODE KHAS: SISTEM TABS (MACAM KALENDAR)
    // ==========================================
    $tab_panes = $inner_html->find('.sppb-tab-pane');
    
    if (count($tab_panes) > 0) {
        echo "<i>Sistem Tabs dikesan! Terdapat " . count($tab_panes) . " jadual dalam page ni. Mula pecahkan...</i><br><br>";
        
        $tab_menus = $inner_html->find('ul.sppb-nav li');

        foreach($tab_panes as $idx => $pane) {
            $img_tag = $pane->find('img', 0);
            if (!$img_tag) continue; 
            
            $img_url = $img_tag->src;
            
            $tajuk = "Kalendar: Jadual " . ($idx + 1); 
            if (isset($tab_menus[$idx])) {
                $tajuk = "Kalendar Akademik: " . trim(strip_tags($tab_menus[$idx]->plaintext));
            }

            $a_tag = $pane->find('a', 0);
            $pdf_link = $a_tag ? $a_tag->href : '';
            if ($pdf_link && strpos($pdf_link, 'http') === false) {
                $pdf_link = 'https://www.uptm.edu.my/' . ltrim($pdf_link, '/');
            }

            // [FIXED] Guna double quotes dan escape (\") supaya tak break Admin Panel HTML
            $penerangan = "Sila rujuk jadual yang dilampirkan untuk maklumat lengkap sesi ini.";
            if ($pdf_link) {
                $penerangan .= "<br><br><a href=\"$pdf_link\" target=\"_blank\" class=\"text-blue-500 underline font-bold\">Muat Turun PDF Rasmi</a>";
            }

            simpanKeDatabase($conn, $tajuk, $penerangan, $img_url, $upload_dir);
        }
    } 
    // ==========================================
    // 🌟 MODE BIASA
    // ==========================================
    else {
        $tajuk = ''; $penerangan = ''; $img_url = '';

        if ($t = $inner_html->find('h1, h2[itemprop=name], .page-header h2, .article-title, .sppb-title-heading', 0)) {
            $tajuk = trim(strip_tags($t->plaintext));
        } elseif ($t = $inner_html->find('title', 0)) {
            $tajuk = trim(strip_tags($t->plaintext));
            $tajuk = str_replace(array(' - UPTM', ' | Universiti Poly-Tech Malaysia'), '', $tajuk);
        }

        if ($i = $inner_html->find('.item-image img, div[itemprop=articleBody] img, .article-content img, .sppb-addon-single-image-container img', 0)) {
            $img_url = $i->src;
        } elseif ($i = $inner_html->find('#sp-component img', 0)) {
            $img_url = $i->src;
        }

        if ($p = $inner_html->find('div[itemprop=articleBody], .item-page', 0)) {
            // [FIXED] Buang tanda single quote yang mungkin ada dalam teks berita
            $penerangan = trim(strip_tags($p->innertext, '<p><br><ul><li><strong><b><i>')); 
            $penerangan = str_replace("'", "&apos;", $penerangan);
        } 

        if ($tajuk != '' && ($penerangan != '' || $img_url != '')) {
            simpanKeDatabase($conn, $tajuk, $penerangan, $img_url, $upload_dir);
        } else {
            echo "<b><span style=\"color:orange;\">❌ Gagal (Data Tak Lengkap).</span></b><br>";
        }
    }

    $inner_html->clear();
    unset($inner_html);
}

function simpanKeDatabase($conn, $tajuk, $penerangan, $img_url, $upload_dir) {
    global $berita_count;
    
    // Pastikan tiada single quote yang boleh merosakkan JSON/HTML
    $tajuk_bersih = mysqli_real_escape_string($conn, str_replace("'", "&apos;", $tajuk));
    $penerangan_bersih = mysqli_real_escape_string($conn, $penerangan);
    
    $image_name = '';
    $status_gambar = "📄(Tiada gambar)";

    if ($img_url != '') {
        if (strpos($img_url, 'http') === false) {
            $img_url = 'https://www.uptm.edu.my/' . ltrim($img_url, '/');
        }
        $nama_fail_asal = basename(parse_url($img_url, PHP_URL_PATH));
        $image_name = time() . '_' . preg_replace('/[^A-Za-z0-9.\-_]/', '', $nama_fail_asal);
        $upload_path = $upload_dir . $image_name; 
        
        $image_data = get_web_page($img_url);
        if($image_data) {
            file_put_contents($upload_path, $image_data);
            $status_gambar = "🖼️(Gambar OK)";
        }
    }

    $kategori = 'Campus Info';
    $tarikh = date('Y-m-d H:i:s');

    $check = mysqli_query($conn, "SELECT id FROM contents WHERE tajuk = '$tajuk_bersih'");
    if(mysqli_num_rows($check) == 0) {
        $query = "INSERT INTO contents (tajuk, penerangan, kategori, gambar, tarikh_kemaskini) 
                  VALUES ('$tajuk_bersih', '$penerangan_bersih', '$kategori', '$image_name', '$tarikh')";
        if(mysqli_query($conn, $query)) {
            echo "<b><span style=\"color:green;\">✅ Berjaya! $status_gambar -> $tajuk </span></b><br>";
            $berita_count++;
        } else {
            echo "<b><span style=\"color:red;\">❌ Gagal Simpan DB</span></b><br>";
        }
    } else {
        echo "<b><span style=\"color:gray;\">⏭️ Skip (Dah ada) -> $tajuk</span></b><br>";
    }
}

echo "<hr><h4>💥 MANTAP! $berita_count data baru masuk database.</h4>";
$html->clear(); 
unset($html);
?>