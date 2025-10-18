<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Hasil Mahasiswa</title>
  <link href="assets/css/style.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <div class="container py-4">
    <a href="index.php?action=formMahasiswa" class="btn btn-sm btn-outline-secondary mb-3">Kembali</a>
    <div class="card p-3">
      <h4>Hasil Input</h4>
      <?php if(!empty($data)): ?>
        <table class="table table-bordered">
          <tr><th>Nama</th><td><?=htmlspecialchars($data['nama'])?></td></tr>
          <tr><th>NIM</th><td><?=htmlspecialchars($data['nim'])?></td></tr>
          <tr><th>Tanggal Lahir</th><td><?=htmlspecialchars($data['tanggal_lahir'])?></td></tr>
          <tr><th>Prov/Kab/Kec</th><td><?=htmlspecialchars($data['provinsi']).' / '.htmlspecialchars($data['kabupaten']).' / '.htmlspecialchars($data['kecamatan'])?></td></tr>
          <tr><th>Alamat</th><td><?=nl2br(htmlspecialchars($data['alamat']))?></td></tr>
          <tr><th>Jurusan</th><td><?=htmlspecialchars($data['jurusan'])?></td></tr>
          <tr><th>Mata Kuliah</th><td><?=htmlspecialchars($data['matkul'])?></td></tr>
          <tr><th>Hobi</th><td><?=htmlspecialchars($data['hobi'])?></td></tr>
          <tr><th>Foto</th><td><?= $data['foto'] ? "<img src='".htmlspecialchars($data['foto'])."' width='200'>" : '-' ?></td></tr>
          <tr><th>Tanda Tangan</th><td><?= $data['ttd'] ? "<img src='".htmlspecialchars($data['ttd'])."' width='400'>" : '-' ?></td></tr>
        </table>

        <button id="printBtn" class="btn btn-primary">Print / Save as PDF</button>
      <?php else: ?>
        <p>Data tidak ditemukan.</p>
      <?php endif; ?>
    </div>
  </div>

  <script>
    document.getElementById('printBtn')?.addEventListener('click', ()=> window.print());
  </script>
</body>
</html>
