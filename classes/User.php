<?php
class User
{
    private $conn;
    private $table_name = "users";

    public $id_user;
    public $nama_lengkap;
    public $email;
    public $no_hp;
    public $password;
    public $role;
    public $status;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // 🟢 REGISTER TANPA HASH PASSWORD
    public function register()
    {
        $query = "INSERT INTO " . $this->table_name . "
                  (nama_lengkap, email, no_hp, password, role, status)
                  VALUES(:nama_lengkap, :email, :no_hp, :password, :role, 'aktif')";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":nama_lengkap", $this->nama_lengkap);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":no_hp", $this->no_hp);
        $stmt->bindParam(":password", $this->password); // langsung simpan teks biasa
        $stmt->bindParam(":role", $this->role);
        return $stmt->execute();
    }

    // 🟢 LOGIN TANPA HASH PASSWORD
    public function login($email, $password)
    {
        $query = "SELECT * FROM " . $this->table_name . " 
                  WHERE email = :email AND password = :password 
                  LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":email", $email);
        $stmt->bindParam(":password", $password); // cocokkan teks biasa
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
        return false;
    }
    public function readAll()
    {
        $query = "SELECT * FROM users ORDER BY id_user ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function getById()
    {
        $query = "SELECT * FROM users WHERE id_user = :id_user";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id_user", $this->id_user);
        $stmt->execute();
        return $stmt;
    }

    public function update()
    {
        $query = "UPDATE users SET nama_lengkap=:nama_lengkap, email=:email, no_hp=:no_hp, password=:password, role=:role WHERE id_user=:id_user";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":nama_lengkap", $this->nama_lengkap);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":no_hp", $this->no_hp);
        $stmt->bindParam(":password", $this->password);
        $stmt->bindParam(":role", $this->role);
        $stmt->bindParam(":id_user", $this->id_user);
        return $stmt->execute();
    }

    public function delete()
    {
        $query = "DELETE FROM users WHERE id_user=:id_user";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id_user", $this->id_user);
        return $stmt->execute();
    }
}
