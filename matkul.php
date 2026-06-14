<?php
// 202432071 – Hashfi Hawali Ramadhan
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi Mata Kuliah Laboratorium</title>
</head>
<body>

    <h2>Informasi Mata Kuliah Laboratorium</h2>
    <p>Nama: Hashfi Hawali Ramadhan</p>
    <p>Nim: 202432071</p>

    <form action="" method="POST">
        <label for="matkul">Nama Mata Kuliah :</label><br>
        <input type="text" name="matkul" id="matkul" placeholder="Contoh: Data Warehouse" value="<?php echo isset($_POST['matkul']) ? htmlspecialchars($_POST['matkul']) : ''; ?>">
        <br><br>
        <input type="submit" name="cari" value="Cari">
    </form>

    <br>

    <?php
    // Memproses data form ketika tombol submit ditekan
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['cari'])) {
        
        // Menangkap data input, menghapus spasi di awal/akhir, dan mengubah ke huruf kecil
        $input_mentah = $_POST['matkul'];
        $pencarian = strtolower(trim($input_mentah));

        // Variabel penampung data hasil pencarian
        $laboratorium = "";
        $nama_matkul = "";
        $kode = "";
        $sks = "";
        $deskripsi = "";
        $ditemukan = false;

        // Struktur logika percabangan IF / ELSEIF / ELSE untuk 8 mata kuliah
        if ($pencarian == "data warehouse") {
            $laboratorium = "Information Retrieval Laboratory";
            $nama_matkul = "Data Warehouse";
            $kode = "IR-101";
            $sks = "3 SKS";
            $deskripsi = "Mempelajari arsitektur, pemodelan data, ETL (Extract Transform Load), dan pengumpulan data untuk kebutuhan analisis bisnis korporasi.";
            $ditemukan = true;
        } 
        elseif ($pencarian == "data mining") {
            $laboratorium = "Information Retrieval Laboratory";
            $nama_matkul = "Data Mining";
            $kode = "IR-102";
            $sks = "3 SKS";
            $deskripsi = "Mempelajari teknik ekstraksi pola, klasifikasi, klastering, dan asosiasi pengetahuan berharga dari sekumpulan data yang besar.";
            $ditemukan = true;
        } 
        elseif ($pencarian == "pengantar big data") {
            $laboratorium = "Information Retrieval Laboratory";
            $nama_matkul = "Pengantar Big Data";
            $kode = "IR-103";
            $sks = "3 SKS";
            $deskripsi = "Mempelajari konsep dasar 5V (Velocity, Volume, Variety, Veracity, Value), arsitektur Hadoop, dan ekosistem pemrosesan data skala besar.";
            $ditemukan = true;
        } 
        elseif ($pencarian == "pemrograman mobile") {
            $laboratorium = "Information Retrieval Laboratory";
            $nama_matkul = "Pemrograman Mobile";
            $kode = "IR-104";
            $sks = "3 SKS";
            $deskripsi = "Mempelajari pengembangan aplikasi perangkat bergerak (mobile apps) baik secara native maupun cross-platform untuk Android dan iOS.";
            $ditemukan = true;
        } 
        elseif ($pencarian == "pemrograman visual") {
            $laboratorium = "Software Engineering Laboratory";
            $nama_matkul = "Pemrograman Visual";
            $kode = "SEL-101";
            $sks = "3 SKS";
            $deskripsi = "Mempelajari pembuatan program berbasis antarmuka grafis (GUI) menggunakan komponen komponen visual kontrol terintegrasi.";
            $ditemukan = true;
        } 
        elseif ($pencarian == "rekayasa perangkat lunak") {
            $laboratorium = "Software Engineering Laboratory";
            $nama_matkul = "Rekayasa Perangkat Lunak";
            $kode = "SEL-102";
            $sks = "3 SKS";
            $deskripsi = "Mempelajari siklus hidup pengembangan perangkat lunak (SDLC), analisis kebutuhan, pemodelan UML, pengujian, dan manajemen proyek.";
            $ditemukan = true;
        } 
        elseif ($pencarian == "pemrograman web") {
            $laboratorium = "Software Engineering Laboratory";
            $nama_matkul = "Pemrograman Web";
            $kode = "SEL-103";
            $sks = "3 SKS";
            $deskripsi = "Mempelajari pengembangan aplikasi berbasis web. Mencakup HTML, CSS, PHP, dan koneksi ke database.";
            $ditemukan = true;
        } 
        elseif ($pencarian == "basis data") {
            $laboratorium = "Software Engineering Laboratory";
            $nama_matkul = "Basis Data";
            $kode = "SEL-104";
            $sks = "3 SKS";
            $deskripsi = "Mempelajari perancangan model data relasional, Entity-Relationship Diagram (ERD), teknik normalisasi data, dan implementasi kueri SQL.";
            $ditemukan = true;
        } 
        else {
            $ditemukan = false;
        }

        // Menampilkan output berdasarkan status pencarian
        if ($ditemukan) {
            echo "<fieldset>";
            echo "<legend>Hasil Pencarian</legend>";
            echo "Laboratorium : " . $laboratorium . "<br>";
            echo "Nama Mata Kuliah : " . $nama_matkul . "<br>";
            echo "Kode : " . $kode . "<br>";
            echo "SKS : " . $sks . "<br>";
            echo "Deskripsi : " . $deskripsi . "<br>";
            echo "</fieldset>";
        } else {
            echo "<fieldset>";
            echo "<legend>Hasil Pencarian</legend>";
            echo "Mata kuliah \"" . htmlspecialchars($input_mentah) . "\" tidak ditemukan.";
            echo "</fieldset>";
        }
    }
    ?>

</body>
</html>