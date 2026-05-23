<?php
class Database {
    protected $conn;

    public function __construct() {
        $this->conn = new mysqli("localhost", "root", "", "db_inventaris");
        if ($this->conn->connect_error) {
            die("Koneksi Database Gagal: " . $this->conn->connect_error);
        }
    }

    public function tambahLog($aktivitas) {
        $stmt = $this->conn->prepare("INSERT INTO logs (aktivitas) VALUES (?)");
        $stmt->bind_param("s", $aktivitas);
        return $stmt->execute();
    }
}

class Auth extends Database {
    public function login($username, $password) {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE username = ? AND password = ?");
        $stmt->bind_param("ss", $username, $password);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        return false;
    }
}

    class Barang extends Database {
    protected $nama_barang;
    private $stok; 

    public function __construct() {
        parent::__construct(); 
        }

    public function setStok($stok) { 
        if ($stok >= 0) {
            $this->stok = $stok; 
        } else {
            $this->stok = 0;
        }
    }
    
    public function getStok() { 
        return $this->stok; 
    }
}

class BarangKelontong extends Barang {

    public function tambahBarang($kode, $nama, $stok, $harga) {
        $this->setStok($stok); 
        $stok_aman = $this->getStok(); 
        
        $stmt = $this->conn->prepare("INSERT INTO products (kode_barang, nama_barang, stok, harga) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssid", $kode, $nama, $stok_aman, $harga);
        
        $success = $stmt->execute();
        if ($success) {
            $this->tambahLog("Produk baru ditambahkan: " . $nama . " (" . $kode . ") dengan stok awal " . $stok_aman);
        }
        return $success;
    }

    public function tampilkanSemua() {
        $result = $this->conn->query("SELECT * FROM products ORDER BY id DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function tampilkanSatuBarang($id) {
        $stmt = $this->conn->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function editBarang($id, $kode, $nama, $stok, $harga) {
        $this->setStok($stok);
        $stok_final = $this->getStok();
        
        $stmt = $this->conn->prepare("UPDATE products SET kode_barang=?, nama_barang=?, stok=?, harga=? WHERE id=?");
        $stmt->bind_param("ssidi", $kode, $nama, $stok_final, $harga, $id);
        
        $success = $stmt->execute();
        if ($success) {
            $this->tambahLog("Data produk " . $nama . " (" . $kode . ") diperbarui. Stok saat ini: " . $stok_final);
        }
        return $success;
    }

    public function hapusBarang($id) {
        $barang = $this->tampilkanSatuBarang($id);
        if ($barang) {
            $nama = $barang['nama_barang'];
            $kode = $barang['kode_barang'];
            
            $stmt = $this->conn->prepare("DELETE FROM products WHERE id=?");
            $stmt->bind_param("i", $id);
            $success = $stmt->execute();
            
            if ($success) {
                $this->tambahLog("Produk dihapus dari sistem: " . $nama . " (" . $kode . ")");
            }
            return $success;
        }
        return false;
    }

    public function tampilkanLog() {
        $result = $this->conn->query("SELECT * FROM logs ORDER BY waktu DESC LIMIT 5");
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
?>