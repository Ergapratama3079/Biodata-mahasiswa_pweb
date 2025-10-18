<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Form Biodata Mahasiswa - Universitas Jember</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to bottom right, #b30000, #ffffff);
      min-height: 100vh;
      font-family: 'Poppins', sans-serif;
    }
    .card {
      max-width: 800px;
      margin: 40px auto;
      border-radius: 15px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }
    .card-header {
      background-color: #b30000;
      color: white;
      font-weight: bold;
      font-size: 20px;
      border-top-left-radius: 15px;
      border-top-right-radius: 15px;
    }
    label {
      font-weight: 600;
    }
    canvas {
      border: 1px solid #ccc;
      width: 100%;
      background: white;
      border-radius: 5px;
    }
    .btn-success {
      background-color: #b30000;
      border: none;
    }
    .btn-success:hover {
      background-color: #8c0000;
    }
  </style>
</head>
<body>

<div class="card">
  <div class="card-header text-center">
    FORM BIODATA MAHASISWA - UNIVERSITAS JEMBER
  </div>
  <div class="card-body">
    <div class="text-end mb-3">
      <a href="index.php?action=logout" class="btn btn-outline-dark btn-sm">Logout</a>
    </div>

    <form id="mahasiswaForm" enctype="multipart/form-data">
      <!-- NAMA / NIM / TTL -->
      <div class="mb-3">
        <label>Nama Lengkap</label>
        <input name="nama" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>NIM</label>
        <input name="nim" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Tanggal Lahir</label>
        <input type="date" name="tanggal" class="form-control" required>
      </div>

      <!-- ALAMAT -->
      <div class="mb-3">
        <label>Provinsi</label>
        <select name="provinsi" id="provinsi" class="form-select" required>
          <option value="">-- Pilih Provinsi --</option>
        </select>
      </div>

      <div class="mb-3">
        <label>Kabupaten / Kota</label>
        <select name="kabupaten" id="kabupaten" class="form-select" required disabled>
          <option value="">-- Pilih Kabupaten --</option>
        </select>
      </div>

      <div class="mb-3">
        <label>Kecamatan</label>
        <select name="kecamatan" id="kecamatan" class="form-select" required disabled>
          <option value="">-- Pilih Kecamatan --</option>
        </select>
      </div>

      <!-- JURUSAN & MATKUL -->
      <div class="mb-3">
        <label>Jurusan</label>
        <select name="jurusan" id="jurusan" class="form-select" required>
          <option value="">-- Pilih Jurusan --</option>
          <option>Informatika</option>
          <option>Sistem Informasi</option>
          <option>Teknik Elektro</option>
        </select>
      </div>

      <div class="mb-3">
        <label>Mata Kuliah</label>
        <select id="matkul" name="matkul" class="form-select" required>
          <option value="">-- Pilih Mata Kuliah --</option>
          <option value="Pemrograman Dasar">Pemrograman Dasar</option>
          <option value="Struktur Data">Struktur Data</option>
          <option value="Basis Data">Basis Data</option>
          <option value="Jaringan Komputer">Jaringan Komputer</option>
          <option value="Rekayasa Perangkat Lunak">Rekayasa Perangkat Lunak</option>
          <option value="Kecerdasan Buatan">Kecerdasan Buatan</option>
        </select>
      </div>

      <!-- GENDER / HOBI -->
      <div class="mb-3">
        <label>Jenis Kelamin</label>
        <select name="gender" class="form-select">
          <option value="Laki-Laki">Laki-Laki</option>
          <option value="Perempuan">Perempuan</option>
        </select>
      </div>

      <div class="mb-3">
        <label>Hobi</label><br>
        <div class="form-check form-check-inline">
          <input type="checkbox" class="form-check-input" name="hobi[]" value="Olahraga">
          <label class="form-check-label">Olahraga</label>
        </div>
        <div class="form-check form-check-inline">
          <input type="checkbox" class="form-check-input" name="hobi[]" value="Musik">
          <label class="form-check-label">Musik</label>
        </div>
        <div class="form-check form-check-inline">
          <input type="checkbox" class="form-check-input" name="hobi[]" value="Coding">
          <label class="form-check-label">Coding</label>
        </div>
      </div>

      <div class="mb-3">
        <label>Alamat Lengkap</label>
        <textarea name="alamat" class="form-control" rows="3"></textarea>
      </div>

      <!-- FOTO & TTD -->
      <div class="mb-3">
        <label>Upload Foto (jpg/png)</label>
        <input type="file" name="foto" id="foto" class="form-control" accept="image/*" required>
      </div>

      <div class="mb-3">
        <label>Tanda Tangan Digital</label>
        <canvas id="signature" height="180"></canvas>
        <div class="mt-2">
          <button type="button" id="clearSignature" class="btn btn-warning btn-sm">Hapus TTD</button>
        </div>
        <input type="hidden" name="ttd_data" id="ttd_data">
      </div>

      <div class="text-center mt-4">
        <button id="submitBtn" class="btn btn-success btn-lg">Simpan Biodata (AJAX)</button>
      </div>
    </form>
  </div>
</div>

<script src="assets/js/script.js"></script>
</body>
</html>
