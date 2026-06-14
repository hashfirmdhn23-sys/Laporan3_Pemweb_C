// Hashfi Hawali Ramadhan - 202432071

/**
 * Event handling saat seluruh halaman selesai dimuat.
 * Menampilkan pesan sambutan hangat di atas formulir.
 */
window.onload = function() {
    const welcomeBanner = document.getElementById('welcome-banner');
    if (welcomeBanner) {
        welcomeBanner.classList.remove('hidden');
    }
};

/**
 * Menghitung nilai akhir berbasis bobot yang ditentukan.
 * @param {number} tugas - Nilai komponen Tugas (30%)
 * @param {number} uts - Nilai komponen UTS (30%)
 * @param {number} uas - Nilai komponen UAS (40%)
 * @returns {number} Hasil nilai akhir kumulatif
 */
function hitungNilaiAkhir(tugas, uts, uas) {
    return (tugas * 0.3) + (uts * 0.3) + (uas * 0.4);
}

/**
 * Menentukan representasi huruf (Grade) berdasarkan nilai akhir yang didapat.
 * @param {number} nilai - Nilai akhir kuantitatif
 * @returns {string} Karakter Grade (A/B/C/D/E)
 */
function tentukanGrade(nilai) {
    if (nilai >= 80) return 'A';
    if (nilai >= 70) return 'B';
    if (nilai >= 60) return 'C';
    if (nilai >= 50) return 'D';
    return 'E';
}

/**
 * Memvalidasi masukan data angka yang dimasukkan pengguna.
 * @param {string} nilai - Nilai mentah dari input form
 * @param {string} nama - Nama label field komponen nilai
 * @returns {string|null} Pesan galat jika tidak valid, atau null jika valid.
 */
function validasiInput(nilai, nama) {
    if (nilai === "" || nilai === null) {
        return `Nilai ${nama} tidak boleh kosong!`;
    }
    
    const angka = Number(nilai);
    if (isNaN(angka)) {
        return `Nilai ${nama} harus berupa angka valid!`;
    }
    
    if (angka < 0 || angka > 100) {
        return `Nilai ${nama} harus berada di dalam rentang rentang angka 0 sampai 100!`;
    }
    
    return null; // Validasi sukses terpenuhi
}

// Menghubungkan logika pemrosesan ke tombol kalkulasi menggunakan Event Listener
const btnHitung = document.getElementById('btn-hitung');

if (btnHitung) {
    btnHitung.addEventListener('click', function() {
        // Mengambil elemen input penampung data
        const rawTugas = document.getElementById('input-tugas').value;
        const rawUts = document.getElementById('input-uts').value;
        const rawUas = document.getElementById('input-uas').value;
        
        // Element Box Penampil Status UI
        const errorBox = document.getElementById('error-box');
        const resultBox = document.getElementById('result-box');
        
        // 1. Jalankan Siklus Validasi Data Masukan
        const errTugas = validasiInput(rawTugas, 'Tugas');
        if (errTugas) return tampilkanError(errTugas);
        
        const errUts = validasiInput(rawUts, 'UTS');
        if (errUts) return tampilkanError(errUts);
        
        const errUas = validasiInput(rawUas, 'UAS');
        if (errUas) return tampilkanError(errUas);
        
        // Bersihkan kotak error jika lolos tahap validasi data
        errorBox.classList.add('hidden');
        
        // Konversi tipe data string masukan menjadi numerik
        const nilaiTugas = parseFloat(rawTugas);
        const nilaiUts = parseFloat(rawUts);
        const nilaiUas = parseFloat(rawUas);
        
        // Debugging logs internal console web browser
        console.log("=== Log Debugging Input Mentah ===");
        console.log("Nilai Input Tugas :", nilaiTugas);
        console.log("Nilai Input UTS   :", nilaiUts);
        console.log("Nilai Input UAS   :", nilaiUas);
        
        // 2. Eksekusi Perhitungan & Klasifikasi Penilaian Huruf
        const nilaiAkhir = hitungNilaiAkhir(nilaiTugas, nilaiUts, nilaiUas);
        const hurufGrade = tentukanGrade(nilaiAkhir);
        
        console.log("=== Log Debugging Hasil Akhir ===");
        console.log("Kalkulasi Nilai Akhir :", nilaiAkhir.toFixed(2));
        console.log("Klasifikasi Grade     :", hurufGrade);
        
        // 3. Render Output Hasil Perhitungan Ke Visual DOM Interface
        document.getElementById('display-score').innerText = nilaiAkhir.toFixed(1);
        
        const displayGrade = document.getElementById('display-grade');
        const containerGrade = document.getElementById('display-grade-container');
        
        displayGrade.innerText = hurufGrade;
        
        // Atur penamaan class CSS pembungkus kotak grade secara dinamis
        containerGrade.className = 'result-grade'; // Reset class dasar
        containerGrade.classList.add(`grade-${hurufGrade}`); // Sematkan class warna responsif baru
        
        // Memunculkan blok ringkasan hasil kalkulasi ke user
        resultBox.classList.remove('hidden');
    });
}

/**
 * Membantu merender notifikasi teks pesan error secara visual ke area UI.
 * @param {string} pesan - Untaian teks deskripsi kesalahan masukan data
 */
function tampilkanError(pesan) {
    const errorBox = document.getElementById('error-box');
    const resultBox = document.getElementById('result-box');
    
    errorBox.innerText = `⚠️ ${pesan}`;
    errorBox.classList.remove('hidden');
    
    // Pastikan card lama disembunyikan agar visual tetap rapih
    resultBox.classList.add('hidden');
}