<?php
class Peminjaman {
    private $conn; // PDO connection instance (di-inject lewat konstruktor)
    private $table_name = "peminjaman"; // nama tabel di database

    public $id_peminjaman; // properti publik merepresentasikan kolom tabel
    public $id_user;
    public $id_ruangan;
    public $tanggal_pinjam;
    public $tanggal_selesai;
    public $waktu_mulai;
    public $waktu_selesai;
    public $keperluan;
    public $status;

    public function __construct($db){
        $this->conn = $db; // simpan objek PDO yang diteruskan dari luar (dependency injection)
    }

    public function create(){
        $query = "INSERT INTO " . $this->table_name . "
                  (id_user, id_ruangan, tanggal_pinjam, tanggal_selesai, waktu_mulai, waktu_selesai, keperluan, status)
                  VALUES (:id_user, :id_ruangan, :tanggal_pinjam, :tanggal_selesai, :waktu_mulai, :waktu_selesai, :keperluan, :status)"; // SQL dengan placeholder
        $stmt = $this->conn->prepare($query); // prepare statement untuk keamanan/performa
        $stmt->bindParam(":id_user", $this->id_user); // bind parameter ke nilai properti
        $stmt->bindParam(":id_ruangan", $this->id_ruangan);
        $stmt->bindParam(":tanggal_pinjam", $this->tanggal_pinjam);
        $stmt->bindParam(":tanggal_selesai", $this->tanggal_selesai);
        $stmt->bindParam(":waktu_mulai", $this->waktu_mulai);
        $stmt->bindParam(":waktu_selesai", $this->waktu_selesai);
        $stmt->bindParam(":keperluan", $this->keperluan);
        $stmt->bindParam(":status", $this->status);
        return $stmt->execute(); // eksekusi statement, kembalikan boolean sukses/gagal
    }

    public function updateStatus($id, $status) {
        $query = "UPDATE " . $this->table_name . " 
                  SET status = :status 
                  WHERE id_peminjaman = :id"; // update kolom status untuk id tertentu
        $stmt = $this->conn->prepare($query); // prepare untuk menghindari SQL injection
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id', $id);
        return $stmt->execute(); // kembalikan hasil eksekusi
    }

    public function markAsSelesai($id) {
        return $this->updateStatus($id, 'selesai'); // helper: set status 'selesai'
    }

    public function getByUser($id_user) {
        $query = "SELECT p.*, r.nama_ruangan 
                  FROM " . $this->table_name . " p
                  JOIN ruangan r ON p.id_ruangan = r.id_ruangan
                  WHERE p.id_user = :id_user
                  ORDER BY p.tanggal_pinjam DESC"; // ambil peminjaman milik user, terbaru dulu
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id_user", $id_user);
        $stmt->execute();
        return $stmt; // kembalikan PDOStatement, pemanggil dapat fetch() hasilnya
    }

    public function readAll() {
        $query = "SELECT p.*, u.nama_lengkap AS nama, r.nama_ruangan
                  FROM " . $this->table_name . " p
                  JOIN users u ON p.id_user = u.id_user
                  JOIN ruangan r ON p.id_ruangan = r.id_ruangan
                  ORDER BY p.id_peminjaman DESC"; // ambil semua peminjaman dengan info user & ruangan
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt; // kembalikan PDOStatement untuk fetch semua baris
    }

    public function readByStatus($status){
        $query = "SELECT p.*, u.nama_lengkap, r.nama_ruangan 
                  FROM peminjaman p
                  JOIN users u ON p.id_user = u.id_user
                  JOIN ruangan r ON p.id_ruangan = r.id_ruangan
                  WHERE p.status = :status
                  ORDER BY p.tanggal_pinjam DESC"; // ambil menurut status (mis. pending/disetujui/selesai)
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':status', $status);
        $stmt->execute();
        return $stmt; // kembalikan PDOStatement
    }
}

?>
