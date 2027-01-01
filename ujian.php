<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ruang Ujian - Ujian Sekolah</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="topbar">
    <div class="topbar-inner">
      <div>
        <h2 id="infoMapel">Ujian Sekolah</h2>
        <div class="text-muted" id="infoMurid">Memuat data peserta...</div>
      </div>
      <div class="flex">
        <span class="badge badge-info" id="timerBadge">00:00</span>
        <button id="btnLogout" class="btn btn-outline btn-sm">Keluar</button>
      </div>
    </div>
  </header>

  <main class="container">
    <div id="alertBox" class="alert"></div>

    <div class="card mb-2" id="examCard">
      <div id="soalContainer">
        <p class="text-muted">Memuat soal ujian dari server...</p>
      </div>

      <div class="mt-2" id="submitWrap" style="display:none;">
        <button id="btnSubmit" class="btn btn-success btn-block">Selesai & Kirim Jawaban</button>
      </div>
    </div>

    <div class="card text-center" id="doneCard" style="display:none;">
      <h2>Ujian Selesai</h2>
      <p class="text-muted mt-1">Jawaban Anda telah tersimpan ke server Firebase.</p>
      <div class="stat-value mt-2" id="finalScore">Nilai: 0</div>
      <button onclick="window.location.href='login.php'" class="btn btn-primary mt-2">Kembali ke Login</button>
    </div>
  </main>

  <script type="module">
    import { db, ref, get, set, child } from "./firebase-config.js";

    const raw = sessionStorage.getItem("ujian_murid");
    if (!raw) {
      window.location.href = "login.php";
    }

    const session = JSON.parse(raw);
    document.getElementById("infoMapel").textContent = `${session.mapel} (${session.sesi})`;
    document.getElementById("infoMurid").textContent = `${session.nama} | NISN: ${session.nisn} | Kelas: ${session.kelas}`;

    const soalContainer = document.getElementById("soalContainer");
    const submitWrap = document.getElementById("submitWrap");
    const btnSubmit = document.getElementById("btnSubmit");
    const timerBadge = document.getElementById("timerBadge");
    const alertBox = document.getElementById("alertBox");

    let daftarSoal = [];
    let timerInterval = null;

    function showAlert(msg, type = "info") {
      alertBox.textContent = msg;
      alertBox.className = `alert show alert-${type}`;
    }

    document.getElementById("btnLogout").addEventListener("click", () => {
      if (confirm("Keluar dari ruang ujian?")) {
        sessionStorage.removeItem("ujian_murid");
        window.location.href = "login.php";
      }
    });

    function startTimer(minutes) {
      let remaining = minutes * 60;
      function tick() {
        const m = Math.floor(remaining / 60).toString().padStart(2, "0");
        const s = (remaining % 60).toString().padStart(2, "0");
        timerBadge.textContent = `${m}:${s}`;
        if (remaining <= 0) {
          clearInterval(timerInterval);
          kirimJawaban(true);
        }
        remaining--;
      }
      tick();
      timerInterval = setInterval(tick, 1000);
    }

    async function loadSoal() {
      try {
        const snap = await get(child(ref(db), "soal"));
        const all = snap.exists() ? snap.val() : {};
        daftarSoal = Object.entries(all)
          .map(([id, val]) => ({ id, ...val }))
          .filter(s => !s.mapel || s.mapel === session.mapel);

        if (daftarSoal.length === 0) {
          soalContainer.innerHTML = `<p class="text-muted">Belum ada soal untuk mata pelajaran <b>${session.mapel}</b>. Hubungi admin.</p>`;
          return;
        }

        soalContainer.innerHTML = daftarSoal.map((s, idx) => `
          <div style="margin-bottom: 20px; padding-bottom: 16px; border-bottom: 1px solid #e2e8f0;">
            <p style="font-weight: 600; margin-bottom: 10px;">${idx + 1}. ${s.pertanyaan}</p>
            ${["A", "B", "C", "D"].map(opt => s[`opsi_${opt}`] ? `
              <label class="option-item">
                <input type="radio" name="q_${s.id}" value="${opt}">
                <span><b>${opt}.</b> ${s[`opsi_${opt}`]}</span>
              </label>
            ` : "").join("")}
          </div>
        `).join("");

        submitWrap.style.display = "block";
        startTimer(session.durasi || 60);
      } catch (err) {
        console.error(err);
        showAlert("Gagal memuat soal dari Firebase.", "error");
      }
    }

    async function kirimJawaban(auto = false) {
      if (!auto && !confirm("Yakin ingin mengirim jawaban dan mengakhiri ujian?")) return;
      clearInterval(timerInterval);
      btnSubmit.disabled = true;

      let benar = 0;
      const jawaban = {};
      daftarSoal.forEach(s => {
        const checked = document.querySelector(`input[name="q_${s.id}"]:checked`);
        const val = checked ? checked.value : "";
        jawaban[s.id] = val;
        if (val && s.kunci && val.toUpperCase() === s.kunci.toUpperCase()) {
          benar++;
        }
      });

      const nilai = daftarSoal.length > 0 ? Math.round((benar / daftarSoal.length) * 100) : 0;
      const key = `${session.nisn}_${Date.now()}`;

      try {
        await set(ref(db, `hasil_ujian/${key}`), {
          nisn: session.nisn,
          nama: session.nama,
          kelas: session.kelas,
          mapel: session.mapel,
          sesi: session.sesi,
          token: session.token,
          benar,
          total_soal: daftarSoal.length,
          nilai,
          waktu_selesai: new Date().toISOString()
        });

        sessionStorage.removeItem("ujian_murid");
        document.getElementById("examCard").style.display = "none";
        document.getElementById("doneCard").style.display = "block";
        document.getElementById("finalScore").textContent = `Nilai: ${nilai} (${benar}/${daftarSoal.length})`;
      } catch (err) {
        console.error(err);
        showAlert("Gagal menyimpan hasil ke Firebase.", "error");
        btnSubmit.disabled = false;
      }
    }

    btnSubmit.addEventListener("click", () => kirimJawaban(false));

    // Peringatan ringan saat pindah tab
    document.addEventListener("visibilitychange", () => {
      if (document.hidden && submitWrap.style.display === "block") {
        showAlert("Peringatan: Anda terdeteksi meninggalkan halaman ujian.", "error");
      }
    });

    loadSoal();
  </script>
</body>
</html>
