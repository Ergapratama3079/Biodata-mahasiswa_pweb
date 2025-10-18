<?php
require_once __DIR__ . '/../models/Mahasiswa.php';
require_once __DIR__ . '/../config/database.php';

class MahasiswaController {
    protected $model;
    public function __construct(){
        $db = new Database();
        $this->model = new Mahasiswa($db->connectDB());
    }

    public function createForm(){
        session_start();
        if (empty($_SESSION['user'])) header('Location: index.php');
        include __DIR__ . '/../views/form_mahasiswa.php';
    }

    public function storeAction(){
        header('Content-Type: application/json');
        $db = new Database();
        $conn = $db->connectDB();
        $mhs = new Mahasiswa($conn);

        $fotoPath = null;
        if (!empty($_FILES['foto']['tmp_name'])) {
            $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
            $fname = uniqid('foto_').'.'.$ext;
            move_uploaded_file($_FILES['foto']['tmp_name'], __DIR__."/../assets/uploads/foto/".$fname);
            $fotoPath = "assets/uploads/foto/".$fname;
        }

        $ttdPath = null;
        if (!empty($_POST['ttd_data'])) {
            $data = explode(',', $_POST['ttd_data']);
            $fileData = base64_decode($data[1]);
            $fname = uniqid('ttd_').'.png';
            file_put_contents(__DIR__."/../assets/uploads/ttd/".$fname, $fileData);
            $ttdPath = "assets/uploads/ttd/".$fname;
        }

        $data = [
            'nama'=>$_POST['nama'],
            'nim'=>$_POST['nim'],
            'tanggal_lahir'=>$_POST['tanggal'],
            'provinsi'=>$_POST['provinsi'],
            'kabupaten'=>$_POST['kabupaten'],
            'kecamatan'=>$_POST['kecamatan'],
            'alamat'=>$_POST['alamat'],
            'jurusan'=>$_POST['jurusan'],
            'matkul'=>$_POST['matkul'],
            'gender'=>$_POST['gender'],
            'hobi'=>implode(', ', $_POST['hobi'] ?? []),
            'foto'=>$fotoPath,
            'ttd'=>$ttdPath
        ];

        $id = $mhs->insert($data);
        echo json_encode(['ok'=>true, 'redirect'=>"index.php?action=showMahasiswa&id=".$id]);
    }

    public function showAction(){
        $id = $_GET['id'];
        $data = $this->model->find($id);
        include __DIR__ . '/../views/hasil_mahasiswa.php';
    }
}
?>
