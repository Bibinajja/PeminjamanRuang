<?php
// buka tag PHP
class Database
{ // definisi kelas Database
    private $host = "localhost"; // alamat host database
    private $db_name = "db_peminjam"; // nama database
    private $username = "root"; // username koneksi DB
    private $password = ""; // password koneksi DB (kosong di lokal)
    public $conn; // properti publik untuk menyimpan objek koneksi (PDO)

    public function getConnection()
    { // method untuk mendapatkan koneksi PDO
        $this->conn = null; // inisialisasi / reset koneksi
        try { // mulai blok percobaan koneksi
            $this->conn = new PDO( // buat instance PDO
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name, // DSN: driver, host, dan nama DB
                $this->username, // username untuk PDO
                $this->password // password untuk PDO
            ); // akhir pembuatan PDO
            $this->conn->exec("set names utf8"); // atur charset koneksi ke UTF-8
        } catch (PDOException $exception) { // tangkap exception PDO jika gagal koneksi
            echo "Koneksi gagal: " . $exception->getMessage(); // tampilkan pesan kesalahan (jangan pakai di produksi)
        } // akhir blok catch
        return $this->conn; // kembalikan objek koneksi (atau null jika gagal)
    } // akhir method getConnection
} // akhir definisi kelas Database

// Penjelasan singkat (komentar di bawah kode):
// PDO:
// - PDO (PHP Data Objects) adalah layer abstraksi database di PHP yang menyediakan interface konsisten
//   untuk koneksi dan eksekusi query ke berbagai DBMS (MySQL, PostgreSQL, dll).
// - Membuat objek PDO (new PDO(...)) membuka koneksi dan menerima DSN, username, password.
// - Setelah berhasil, objek PDO digunakan untuk prepare(), execute(), query(), dsb.
//
// try { ... } catch (PDOException $exception) { ... } :
// - try: blok kode yang dijalankan yang mungkin melempar exception (mis. koneksi gagal).
// - catch(PDOException $e): menangkap exception khusus PDO agar aplikasi tidak crash.
// - Dengan catch kita bisa meng-handle error (mis. logging, fallback, atau menampilkan pesan).
//
// echo di catch:
// - echo menampilkan pesan kesalahan langsung ke output (browser/terminal).
// - Berguna untuk debugging lokal, tetapi berisiko membocorkan informasi sensitif di lingkungan produksi.
// - Di produksi sebaiknya gunakan logging (error_log, Monolog) dan tampilkan pesan generik ke user.
//
// return $this->conn:
// - Mengembalikan objek koneksi PDO jika berhasil, atau null jika gagal.
// - Pemanggil method ini akan menerima objek PDO untuk menjalankan query, atau harus mengecek null
//   untuk mengetahui apakah koneksi berhasil.
//
// Catatan keamanan & peningkatan:
// - Sertakan charset di DSN (mis. ;charset=utf8mb4) untuk menghindari masalah encoding.
// - Set opsi PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION agar PDO melempar exception saat error.
// - Jangan echo pesan exception di produksi; gunakan mekanisme logging dan tampilkan pesan aman ke user.
