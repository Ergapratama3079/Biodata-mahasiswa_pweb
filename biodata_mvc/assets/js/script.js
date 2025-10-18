document.addEventListener('DOMContentLoaded', function () {
    const provinsiSelect = document.getElementById('provinsi');
    const kabupatenSelect = document.getElementById('kabupaten');
    const kecamatanSelect = document.getElementById('kecamatan');
    const form = document.getElementById('mahasiswaForm');
    const signature = document.getElementById('signature');
    const ttdData = document.getElementById('ttd_data');
    const ctx = signature.getContext('2d');
    let drawing = false;
  
    // ======== 1. AMBIL DATA PROVINSI ==========
    fetch('https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json')
      .then(res => res.json())
      .then(data => {
        provinsiSelect.innerHTML = '<option value="">-- Pilih Provinsi --</option>';
        data.forEach(p => {
          const opt = document.createElement('option');
          opt.value = p.name;
          opt.textContent = p.name;
          provinsiSelect.appendChild(opt);
        });
      });
  
    // ======== 2. EVENT PROVINSI ==========
    provinsiSelect.addEventListener('change', function () {
      const [provId, provName] = this.value.split('|');
      kabupatenSelect.disabled = true;
      kecamatanSelect.disabled = true;
      kabupatenSelect.innerHTML = '<option value="">-- Loading... --</option>';
  
      fetch(`https://www.emsifa.com/api-wilayah-indonesia/api/regencies/${provId}.json`)
        .then(res => res.json())
        .then(data => {
          kabupatenSelect.innerHTML = '<option value="">-- Pilih Kabupaten --</option>';
          data.forEach(k => {
            const opt = document.createElement('option');
            opt.value = k.name;
            opt.textContent = k.name;
            kabupatenSelect.appendChild(opt);
          });
          kabupatenSelect.disabled = false;
        });
    });
  
    // ======== 3. EVENT KABUPATEN ==========
    kabupatenSelect.addEventListener('change', function () {
      const [kabId, kabName] = this.value.split('|');
      kecamatanSelect.disabled = true;
      kecamatanSelect.innerHTML = '<option value="">-- Loading... --</option>';
  
      fetch(`https://www.emsifa.com/api-wilayah-indonesia/api/districts/${kabId}.json`)
        .then(res => res.json())
        .then(data => {
          kecamatanSelect.innerHTML = '<option value="">-- Pilih Kecamatan --</option>';
          data.forEach(kec => {
            const opt = document.createElement('option');
            opt.value = kec.name;
            opt.textContent = kec.name;
            kecamatanSelect.appendChild(opt);
          });
          kecamatanSelect.disabled = false;
        });
    });
  
    // ======== TANDA TANGAN (SAFE, MOUSE + TOUCH, DPI AWARE) ==========
(function(){
  const canvas = document.getElementById('signature');
  const clearBtn = document.getElementById('clearSignature');
  const ttdField = document.getElementById('ttd_data');
  if (!canvas) return; // jika canvas nggak ada, keluar tanpa error

  // setup context & scale untuk devicePixelRatio supaya garis nggak blur
  const ctx = canvas.getContext('2d');
  function resizeCanvas() {
    const ratio = window.devicePixelRatio || 1;
    const w = canvas.clientWidth;
    const h = canvas.clientHeight;
    canvas.width = Math.floor(w * ratio);
    canvas.height = Math.floor(h * ratio);
    canvas.style.width = w + 'px';
    canvas.style.height = h + 'px';
    ctx.scale(ratio, ratio);
    ctx.lineWidth = 2;
    ctx.lineCap = 'round';
    ctx.strokeStyle = 'black';
  }
  // Inisialisasi ukuran
  resizeCanvas();
  // Resize saat window berubah ukuran
  window.addEventListener('resize', () => {
    // simpan gambar sementara, resize, lalu restore supaya resize tidak menghapus coretan
    const data = canvas.toDataURL();
    resizeCanvas();
    const img = new Image();
    img.onload = () => ctx.drawImage(img, 0, 0, canvas.clientWidth, canvas.clientHeight);
    img.src = data;
  });

  let drawing = false;
  let lastX = 0;
  let lastY = 0;
  // helper untuk posisi mouse/touch relatif ke canvas (CSS pixels)
  function getPosFromMouse(e) {
    const rect = canvas.getBoundingClientRect();
    return { x: e.clientX - rect.left, y: e.clientY - rect.top };
  }
  function getPosFromTouch(t) {
    const rect = canvas.getBoundingClientRect();
    return { x: t.clientX - rect.left, y: t.clientY - rect.top };
  }

  // MOUSE
  canvas.addEventListener('pointerdown', (e) => {
    // gunakan pointer events (menggabungkan mouse & touch)
    drawing = true;
    const p = getPosFromMouse(e);
    lastX = p.x; lastY = p.y;
    // mulai path but do not draw until move — prevents single-click dot
    ctx.beginPath();
    e.preventDefault();
  });
  canvas.addEventListener('pointermove', (e) => {
    if (!drawing) return;
    const p = getPosFromMouse(e);
    ctx.beginPath();
    ctx.moveTo(lastX, lastY);
    ctx.lineTo(p.x, p.y);
    ctx.stroke();
    lastX = p.x; lastY = p.y;
    e.preventDefault();
  });
  function stopDrawing() {
    if (!drawing) return;
    drawing = false;
    ctx.beginPath();
    // update hidden input (ttd_data) when finished
    if (ttdField) ttdField.value = canvas.toDataURL('image/png');
  }
  canvas.addEventListener('pointerup', stopDrawing);
  canvas.addEventListener('pointercancel', stopDrawing);
  canvas.addEventListener('pointerleave', stopDrawing);

  // For old browsers that don't support pointer events, fallback to mouse/touch:
  // (pointer events supported widely; these fallbacks are defensive)
  canvas.addEventListener('mousedown', (e)=>{ if(!e.isPrimary) return; drawing=true; const p=getPosFromMouse(e); lastX=p.x; lastY=p.y; e.preventDefault();});
  canvas.addEventListener('mousemove', (e)=>{ if(!drawing) return; const p=getPosFromMouse(e); ctx.beginPath(); ctx.moveTo(lastX,lastY); ctx.lineTo(p.x,p.y); ctx.stroke(); lastX=p.x; lastY=p.y; e.preventDefault();});
  canvas.addEventListener('mouseup', stopDrawing);
  canvas.addEventListener('mouseleave', stopDrawing);

  canvas.addEventListener('touchstart', (e)=>{ e.preventDefault(); if(e.touches.length>0){ drawing=true; const p=getPosFromTouch(e.touches[0]); lastX=p.x; lastY=p.y; }});
  canvas.addEventListener('touchmove', (e)=>{ e.preventDefault(); if(!drawing) return; const p=getPosFromTouch(e.touches[0]); ctx.beginPath(); ctx.moveTo(lastX,lastY); ctx.lineTo(p.x,p.y); ctx.stroke(); lastX=p.x; lastY=p.y; });
  canvas.addEventListener('touchend', (e)=>{ stopDrawing(); });

  // tombol hapus
  if (clearBtn) {
    clearBtn.addEventListener('click', () => {
      ctx.clearRect(0,0,canvas.width,canvas.height);
      if (ttdField) ttdField.value = '';
    });
  }
})();

  
    document.getElementById('clearSignature').addEventListener('click', () => {
      ctx.clearRect(0, 0, signature.width, signature.height);
    });
  
    // ======== 5. SUBMIT FORM ==========
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      ttdData.value = signature.toDataURL('image/png');
      const formData = new FormData(form);
  
      fetch('index.php?action=storeMahasiswa', {
        method: 'POST',
        body: formData
      })
        .then(res => res.json())
        .then(data => {
          if (data.ok) {
            alert('Data berhasil disimpan!');
            window.location.href = data.redirect;
          } else {
            alert('Gagal menyimpan data.');
          }
        })
        .catch(err => alert('Terjadi error: ' + err.message));
    });
  });
  