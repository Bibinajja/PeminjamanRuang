<?php
class Ruangan {
    private $conn;
    private $table_name = "ruangan";

    public $id_ruangan;
    public $nama_ruangan;
    public $kapasitas;
    public $lokasi;
    public $keterangan;
    public $status;

    public function __construct($db){
        $this->conn = $db;
    }

    public function readAll(){
        $query = "SELECT * FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function updateStatus($status){
        $query = "UPDATE " . $this->table_name . " 
                  SET status = :status 
                  WHERE id_ruangan = :id_ruangan";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id_ruangan', $this->id_ruangan);
        return $stmt->execute();
    }
}

?>
