<?php
class Mahasiswa {
    private $conn;
    private $table = "mahasiswa";
    public function __construct($conn){
        $this->conn = $conn;
    }

    public function insert($data){
        $sql = "INSERT INTO {$this->table} 
        (nama,nim,tanggal_lahir,provinsi,kabupaten,kecamatan,alamat,jurusan,matkul,gender,hobi,foto,ttd)
        VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssssssssssss",
            $data['nama'],$data['nim'],$data['tanggal_lahir'],$data['provinsi'],$data['kabupaten'],$data['kecamatan'],
            $data['alamat'],$data['jurusan'],$data['matkul'],$data['gender'],$data['hobi'],$data['foto'],$data['ttd']
        );
        $stmt->execute();
        return $stmt->insert_id;
    }

    public function find($id){
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE id=? LIMIT 1");
        $stmt->bind_param("i",$id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
}
?>
