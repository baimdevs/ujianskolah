<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panel Admin - Ujian Sekolah</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <!-- Login Overlay Admin -->
  <div id="adminLoginWrap" class="auth-wrapper">
    <div class="card auth-card">
      <div class="brand">
        <h1>ADMIN UJIAN SEKOLAH</h1>
        <p>Masukkan Admin Token untuk mengelola sistem</p>
      </div>
      <div id="loginAlert" class="alert"></div>
      <form id="adminLoginForm">
        <div class="form-group">
          <label for="adminTokenInput">Admin Token</label>
          <input type="password" id="adminTokenInput" placeholder="Masukkan token admin" required autocomplete="off">
        </div>
        <button type="submit" class="btn btn-primary btn-block">Masuk Panel Admin</button>
      </form>
      <div class="mt-2 text-center">
        <a href="login.php" class="text-muted" style="text-decoration: underline;">Kembali ke Login Murid</a>
      </div>
    </div>
  </div>

  <!-- Dashboard Admin -->
  <div id="adminDashboard" style="display:none;">
    <header class="topbar">
      <div class="topbar-inner">
        <div>
          <h2>Panel Admin Ujian Sekolah</h2>
          <div class="text-muted">Firebase Realtime Database Terhubung</div>
        </div>
        <div class="flex">
          <a href="login.php" class="btn btn-outline btn-sm" target="_blank">Buka Login Murid</a>
          <button id="btnAdminLogout" class="btn btn-danger btn-sm">Logout</button>
        </div>
      </div>
    </header>

    <main class="container">
      <div id="adminAlert" class="alert"></div>

      <!-- Ringkasan Cepat -->
      <div class="grid grid-3 mb-2">
        <div class="stat-card">
          <div class="stat-label">Token Ujian Aktif</div>
          <div class="stat-value" id="statToken">-</div>
        </div>
        <div class="stat-card">
          <div class="stat-label">Siswa Terverifikasi</div>
          <div class="stat-value" id="statSiswa">0</div>
        </div>
        <div class="stat-card">
          <div class="stat-label">Hasil Masuk</div>
          <div class="stat-value" id="statHasil">0</div>
        </div>
      </div>

      <!-- Navigasi Tab -->
      <div class="tabs">
        <button class="tab-btn active" data-tab="tab-token">Token & Sesi Aktif</button>
        <button class="tab-btn" data-tab="tab-siswa">Siswa Terverifikasi (NISN)</button>
        <button class="tab-btn" data-tab="tab-master">Mata Pelajaran, Kelas & Sesi</button>
        <button class="tab-btn" data-tab="tab-soal">Bank Soal</button>
        <button class="tab-btn" data-tab="tab-hasil">Hasil Ujian</button>
      </div>

      <!-- TAB 1: TOKEN & SESI AKTIF -->
      <section id="tab-token" class="tab-panel active">
        <div class="grid grid-2">
          <div class="card">
            <h3>Pengaturan Ujian & Token Aktif</h3>
            <p class="text-muted mb-2">Token ini digunakan murid di <code>login.php</code> dan dapat diperbarui berkala.</p>
            <form id="formUjianAktif">
              <div class="form-group">
                <label>Token Ujian</label>
                <div class="flex">
                  <input type="text" id="uaToken" style="flex:1; text-transform:uppercase; font-weight:700;" placeholder="Contoh: AB12CD" required>
                  <button type="button" id="btnGenToken" class="btn btn-outline">Acak Token</button>
                </div>
              </div>
              <div class="form-group">
                <label>Mata Pelajaran</label>
                <select id="uaMapel" required></select>
              </div>
              <div class="form-group">
                <label>Sesi</label>
                <select id="uaSesi" required></select>
              </div>
              <div class="form-group">
                <label>Target Kelas</label>
                <select id="uaKelas" required></select>
              </div>
              <div class="form-group">
                <label>Durasi (menit)</label>
                <input type="number" id="uaDurasi" value="60" min="1" required>
              </div>
              <div class="form-group">
                <label>Status Sesi</label>
                <select id="uaAktif">
                  <option value="true">AKTIF (Murid Bisa Masuk)</option>
                  <option value="false">NONAKTIF (Ditutup)</option>
                </select>
              </div>
              <button type="submit" class="btn btn-primary btn-block">Simpan & Update Token ke Firebase</button>
            </form>
          </div>

          <div class="card">
            <h3>Status Token Saat Ini</h3>
            <div class="token-display" id="liveTokenBox">------</div>
            <p class="text-center text-muted" id="liveTokenInfo">Belum ada sesi aktif.</p>
            <hr style="border:none; border-top:1px solid #e2e8f0; margin:16px 0;">
            <div class="form-group">
              <label>Update Token Otomatis Berkala (Opsional)</label>
              <div class="flex">
                <input type="number" id="autoMinutes" value="15" min="1" style="width:100px;">
                <span class="text-muted">menit sekali</span>
                <button type="button" id="btnToggleAuto" class="btn btn-outline btn-sm">Aktifkan Auto-Token</button>
              </div>
              <p class="text-muted mt-1" id="autoStatus">Auto-token nonaktif.</p>
            </div>
          </div>
        </div>
      </section>

      <!-- TAB 2: SISWA TERVERIFIKASI (NISN) -->
      <section id="tab-siswa" class="tab-panel">
        <div class="grid grid-2">
          <div class="card">
            <h3>Tambah / Verifikasi Siswa</h3>
            <form id="formSiswa">
              <div class="form-group">
                <label>NISN</label>
                <input type="text" id="siswaNisn" placeholder="Contoh: 0081234567" required>
              </div>
              <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" id="siswaNama" placeholder="Nama murid" required>
              </div>
              <div class="form-group">
                <label>Kelas</label>
                <select id="siswaKelas" required></select>
              </div>
              <div class="form-group">
                <label>Status Verifikasi</label>
                <select id="siswaStatus">
                  <option value="true">Terverifikasi</option>
                  <option value="false">Belum Terverifikasi</option>
                </select>
              </div>
              <button type="submit" class="btn btn-primary btn-block">Simpan Siswa</button>
            </form>
          </div>
          <div class="card">
            <h3>Daftar Siswa Terverifikasi</h3>
            <div class="table-wrap">
              <table>
                <thead>
                  <tr>
                    <th>NISN</th>
                    <th>Nama</th>
                    <th>Kelas</th>
                    <th>Status</th>
                    <th>Aksi</th>
                  </tr>
                </thead>
                <tbody id="tbodySiswa"></tbody>
              </table>
            </div>
          </div>
        </div>
      </section>

      <!-- TAB 3: MASTER DATA -->
      <section id="tab-master" class="tab-panel">
        <div class="grid grid-3">
          <div class="card">
            <h3>Mata Pelajaran</h3>
            <form id="formMapel" class="mt-1">
              <div class="flex">
                <input type="text" id="inputMapel" placeholder="Misal: Matematika" required style="flex:1;">
                <button type="submit" class="btn btn-primary btn-sm">Tambah</button>
              </div>
            </form>
            <div class="table-wrap">
              <table><tbody id="tbodyMapel"></tbody></table>
            </div>
          </div>

          <div class="card">
            <h3>Kelas</h3>
            <form id="formKelas" class="mt-1">
              <div class="flex">
                <input type="text" id="inputKelas" placeholder="Misal: X-IPA-1" required style="flex:1;">
                <button type="submit" class="btn btn-primary btn-sm">Tambah</button>
              </div>
            </form>
            <div class="table-wrap">
              <table><tbody id="tbodyKelas"></tbody></table>
            </div>
          </div>

          <div class="card">
            <h3>Sesi</h3>
            <form id="formSesi" class="mt-1">
              <div class="flex">
                <input type="text" id="inputSesi" placeholder="Misal: Sesi 1" required style="flex:1;">
                <button type="submit" class="btn btn-primary btn-sm">Tambah</button>
              </div>
            </form>
            <div class="table-wrap">
              <table><tbody id="tbodySesi"></tbody></table>
            </div>
          </div>
        </div>
      </section>

      <!-- TAB 4: BANK SOAL -->
      <section id="tab-soal" class="tab-panel">
        <div class="grid grid-2">
          <div class="card">
            <h3>Tambah Soal Pilihan Ganda</h3>
            <form id="formSoal">
              <div class="form-group">
                <label>Mata Pelajaran</label>
                <select id="soalMapel" required></select>
              </div>
              <div class="form-group">
                <label>Pertanyaan</label>
                <textarea id="soalTanya" rows="3" required></textarea>
              </div>
              <div class="form-group"><label>Opsi A</label><input type="text" id="opsiA" required></div>
              <div class="form-group"><label>Opsi B</label><input type="text" id="opsiB" required></div>
              <div class="form-group"><label>Opsi C</label><input type="text" id="opsiC" required></div>
              <div class="form-group"><label>Opsi D</label><input type="text" id="opsiD" required></div>
              <div class="form-group">
                <label>Kunci Jawaban</label>
                <select id="soalKunci">
                  <option value="A">A</option>
                  <option value="B">B</option>
                  <option value="C">C</option>
                  <option value="D">D</option>
                </select>
              </div>
              <button type="submit" class="btn btn-primary btn-block">Simpan Soal</button>
            </form>
          </div>
          <div class="card">
            <h3>Daftar Soal</h3>
            <div class="table-wrap">
              <table>
                <thead><tr><th>Mapel</th><th>Pertanyaan</th><th>Kunci</th><th>Aksi</th></tr></thead>
                <tbody id="tbodySoal"></tbody>
              </table>
            </div>
          </div>
        </div>
      </section>

      <!-- TAB 5: HASIL UJIAN -->
      <section id="tab-hasil" class="tab-panel">
        <div class="card">
          <h3>Hasil Ujian Masuk (Realtime)</h3>
          <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th>NISN</th>
                  <th>Nama</th>
                  <th>Kelas</th>
                  <th>Mapel</th>
                  <th>Sesi</th>
                  <th>Benar</th>
                  <th>Nilai</th>
                  <th>Waktu</th>
                </tr>
              </thead>
              <tbody id="tbodyHasil"></tbody>
            </table>
          </div>
        </div>
      </section>
    </main>
  </div>

  <script type="module">
    import { db, ref, set, push, remove, update, onValue } from "./firebase-config.js";

    const ADMIN_TOKEN = "NYX13";
    let autoTimer = null;

    const adminLoginWrap = document.getElementById("adminLoginWrap");
    const adminDashboard = document.getElementById("adminDashboard");
    const adminAlert = document.getElementById("adminAlert");

    function showAlert(msg, type = "success") {
      adminAlert.textContent = msg;
      adminAlert.className = `alert show alert-${type}`;
      setTimeout(() => { adminAlert.className = "alert"; }, 3500);
    }

    function randomToken(len = 6) {
      const chars = "ABCDEFGHJKLMNPQRSTUVWXYZ23456789";
      let out = "";
      for (let i = 0; i < len; i++) out += chars[Math.floor(Math.random() * chars.length)];
      return out;
    }

    function initDashboard() {
      adminLoginWrap.style.display = "none";
      adminDashboard.style.display = "block";
      bindRealtimeListeners();
    }

    // Cek login session
    if (sessionStorage.getItem("admin_auth") === ADMIN_TOKEN) {
      initDashboard();
    }

    document.getElementById("adminLoginForm").addEventListener("submit", (e) => {
      e.preventDefault();
      const val = document.getElementById("adminTokenInput").value.trim();
      const loginAlert = document.getElementById("loginAlert");
      if (val === ADMIN_TOKEN) {
        sessionStorage.setItem("admin_auth", ADMIN_TOKEN);
        initDashboard();
      } else {
        loginAlert.textContent = "Admin Token salah!";
        loginAlert.className = "alert show alert-error";
      }
    });

    document.getElementById("btnAdminLogout").addEventListener("click", () => {
      sessionStorage.removeItem("admin_auth");
      if (autoTimer) clearInterval(autoTimer);
      window.location.reload();
    });

    // Navigasi Tabs
    document.querySelectorAll(".tab-btn").forEach(btn => {
      btn.addEventListener("click", () => {
        document.querySelectorAll(".tab-btn").forEach(b => b.classList.remove("active"));
        document.querySelectorAll(".tab-panel").forEach(p => p.classList.remove("active"));
        btn.classList.add("active");
        document.getElementById(btn.dataset.tab).classList.add("active");
      });
    });

    document.getElementById("btnGenToken").addEventListener("click", () => {
      document.getElementById("uaToken").value = randomToken(6);
    });

    // Simpan Ujian Aktif / Token
    document.getElementById("formUjianAktif").addEventListener("submit", async (e) => {
      e.preventDefault();
      const payload = {
        token: document.getElementById("uaToken").value.trim().toUpperCase(),
        mapel: document.getElementById("uaMapel").value,
        sesi: document.getElementById("uaSesi").value,
        kelas: document.getElementById("uaKelas").value,
        durasi: parseInt(document.getElementById("uaDurasi").value, 10) || 60,
        aktif: document.getElementById("uaAktif").value === "true",
        updated_at: new Date().toISOString()
      };
      await set(ref(db, "ujian_aktif"), payload);
      showAlert("Token & pengaturan sesi ujian berhasil diperbarui ke Firebase!");
    });

    // Auto-update token berkala
    document.getElementById("btnToggleAuto").addEventListener("click", () => {
      const btn = document.getElementById("btnToggleAuto");
      const status = document.getElementById("autoStatus");
      if (autoTimer) {
        clearInterval(autoTimer);
        autoTimer = null;
        btn.textContent = "Aktifkan Auto-Token";
        status.textContent = "Auto-token nonaktif.";
      } else {
        const mins = Math.max(1, parseInt(document.getElementById("autoMinutes").value, 10) || 15);
        autoTimer = setInterval(async () => {
          const newTok = randomToken(6);
          await update(ref(db, "ujian_aktif"), {
            token: newTok,
            updated_at: new Date().toISOString()
          });
          document.getElementById("uaToken").value = newTok;
          showAlert(`Token diperbarui otomatis: ${newTok}`, "info");
        }, mins * 60 * 1000);
        btn.textContent = "Matikan Auto-Token";
        status.textContent = `Aktif: token berganti otomatis setiap ${mins} menit (selama tab admin terbuka).`;
      }
    });

    // Tambah Siswa
    document.getElementById("formSiswa").addEventListener("submit", async (e) => {
      e.preventDefault();
      const nisn = document.getElementById("siswaNisn").value.trim();
      await set(ref(db, `siswa_terverifikasi/${nisn}`), {
        nisn,
        nama: document.getElementById("siswaNama").value.trim(),
        kelas: document.getElementById("siswaKelas").value,
        terverifikasi: document.getElementById("siswaStatus").value === "true"
      });
      e.target.reset();
      showAlert(`Siswa NISN ${nisn} berhasil disimpan.`);
    });

    // Master Mapel, Kelas, Sesi
    document.getElementById("formMapel").addEventListener("submit", async (e) => {
      e.preventDefault();
      const nama = document.getElementById("inputMapel").value.trim();
      if (!nama) return;
      await push(ref(db, "mata_pelajaran"), { nama });
      e.target.reset();
      showAlert("Mata pelajaran ditambahkan.");
    });

    document.getElementById("formKelas").addEventListener("submit", async (e) => {
      e.preventDefault();
      const nama = document.getElementById("inputKelas").value.trim();
      if (!nama) return;
      await push(ref(db, "kelas"), { nama });
      e.target.reset();
      showAlert("Kelas ditambahkan.");
    });

    document.getElementById("formSesi").addEventListener("submit", async (e) => {
      e.preventDefault();
      const nama = document.getElementById("inputSesi").value.trim();
      if (!nama) return;
      await push(ref(db, "sesi"), { nama });
      e.target.reset();
      showAlert("Sesi ditambahkan.");
    });

    // Tambah Soal
    document.getElementById("formSoal").addEventListener("submit", async (e) => {
      e.preventDefault();
      await push(ref(db, "soal"), {
        mapel: document.getElementById("soalMapel").value,
        pertanyaan: document.getElementById("soalTanya").value.trim(),
        opsi_A: document.getElementById("opsiA").value.trim(),
        opsi_B: document.getElementById("opsiB").value.trim(),
        opsi_C: document.getElementById("opsiC").value.trim(),
        opsi_D: document.getElementById("opsiD").value.trim(),
        kunci: document.getElementById("soalKunci").value
      });
      e.target.reset();
      showAlert("Soal berhasil ditambahkan.");
    });

    window.hapusData = async (path) => {
      if (confirm("Hapus data ini?")) {
        await remove(ref(db, path));
        showAlert("Data dihapus.", "info");
      }
    };

    function bindRealtimeListeners() {
      // Live Ujian Aktif
      onValue(ref(db, "ujian_aktif"), (snap) => {
        const d = snap.val();
        if (!d) return;
        document.getElementById("statToken").textContent = d.token || "-";
        document.getElementById("liveTokenBox").textContent = d.token || "------";
        document.getElementById("liveTokenInfo").textContent =
          `${d.mapel || "-"} | ${d.sesi || "-"} | Kelas: ${d.kelas || "SEMUA"} | Status: ${d.aktif ? "AKTIF" : "NONAKTIF"}`;
        if (!document.getElementById("uaToken").value) {
          document.getElementById("uaToken").value = d.token || "";
        }
      });

      // Live Mapel
      onValue(ref(db, "mata_pelajaran"), (snap) => {
        const data = snap.val() || {};
        const entries = Object.entries(data);
        const options = entries.map(([, v]) => `<option value="${v.nama}">${v.nama}</option>`).join("") || `<option value="Umum">Umum</option>`;
        document.getElementById("uaMapel").innerHTML = options;
        document.getElementById("soalMapel").innerHTML = options;
        document.getElementById("tbodyMapel").innerHTML = entries.map(([id, v]) =>
          `<tr><td>${v.nama}</td><td style="text-align:right;"><button class="btn btn-danger btn-sm" onclick="hapusData('mata_pelajaran/${id}')">Hapus</button></td></tr>`
        ).join("") || `<tr><td class="text-muted">Belum ada data</td></tr>`;
      });

      // Live Kelas
      onValue(ref(db, "kelas"), (snap) => {
        const data = snap.val() || {};
        const entries = Object.entries(data);
        const opts = entries.map(([, v]) => `<option value="${v.nama}">${v.nama}</option>`).join("");
        document.getElementById("uaKelas").innerHTML = `<option value="SEMUA">SEMUA KELAS</option>` + opts;
        document.getElementById("siswaKelas").innerHTML = opts || `<option value="X-1">X-1</option>`;
        document.getElementById("tbodyKelas").innerHTML = entries.map(([id, v]) =>
          `<tr><td>${v.nama}</td><td style="text-align:right;"><button class="btn btn-danger btn-sm" onclick="hapusData('kelas/${id}')">Hapus</button></td></tr>`
        ).join("") || `<tr><td class="text-muted">Belum ada data</td></tr>`;
      });

      // Live Sesi
      onValue(ref(db, "sesi"), (snap) => {
        const data = snap.val() || {};
        const entries = Object.entries(data);
        document.getElementById("uaSesi").innerHTML = entries.map(([, v]) => `<option value="${v.nama}">${v.nama}</option>`).join("") || `<option value="Sesi 1">Sesi 1</option>`;
        document.getElementById("tbodySesi").innerHTML = entries.map(([id, v]) =>
          `<tr><td>${v.nama}</td><td style="text-align:right;"><button class="btn btn-danger btn-sm" onclick="hapusData('sesi/${id}')">Hapus</button></td></tr>`
        ).join("") || `<tr><td class="text-muted">Belum ada data</td></tr>`;
      });

      // Live Siswa Terverifikasi
      onValue(ref(db, "siswa_terverifikasi"), (snap) => {
        const data = snap.val() || {};
        const entries = Object.entries(data);
        document.getElementById("statSiswa").textContent = entries.length;
        document.getElementById("tbodySiswa").innerHTML = entries.map(([id, s]) => `
          <tr>
            <td>${s.nisn}</td>
            <td>${s.nama}</td>
            <td>${s.kelas}</td>
            <td><span class="badge ${s.terverifikasi ? "badge-success" : "badge-danger"}">${s.terverifikasi ? "Terverifikasi" : "Pending"}</span></td>
            <td><button class="btn btn-danger btn-sm" onclick="hapusData('siswa_terverifikasi/${id}')">Hapus</button></td>
          </tr>
        `).join("") || `<tr><td colspan="5" class="text-muted text-center">Belum ada siswa</td></tr>`;
      });

      // Live Soal
      onValue(ref(db, "soal"), (snap) => {
        const data = snap.val() || {};
        const entries = Object.entries(data);
        document.getElementById("tbodySoal").innerHTML = entries.map(([id, s]) => `
          <tr>
            <td>${s.mapel}</td>
            <td>${s.pertanyaan}</td>
            <td><b>${s.kunci}</b></td>
            <td><button class="btn btn-danger btn-sm" onclick="hapusData('soal/${id}')">Hapus</button></td>
          </tr>
        `).join("") || `<tr><td colspan="4" class="text-muted text-center">Belum ada soal</td></tr>`;
      });

      // Live Hasil
      onValue(ref(db, "hasil_ujian"), (snap) => {
        const data = snap.val() || {};
        const entries = Object.entries(data);
        document.getElementById("statHasil").textContent = entries.length;
        document.getElementById("tbodyHasil").innerHTML = entries.reverse().map(([, h]) => `
          <tr>
            <td>${h.nisn}</td>
            <td>${h.nama}</td>
            <td>${h.kelas}</td>
            <td>${h.mapel}</td>
            <td>${h.sesi}</td>
            <td>${h.benar}/${h.total_soal}</td>
            <td><b>${h.nilai}</b></td>
            <td class="text-muted">${h.waktu_selesai ? new Date(h.waktu_selesai).toLocaleString("id-ID") : "-"}</td>
          </tr>
        `).join("") || `<tr><td colspan="8" class="text-muted text-center">Belum ada hasil ujian masuk</td></tr>`;
      });
    }
  </script>
</body>
</html>
