<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Murid - Ujian Sekolah</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="auth-wrapper">
    <div class="card auth-card">
      <div class="brand">
        <h1>UJIAN SEKOLAH</h1>
        <p>Portal Login Murid &bull; Masukkan NISN & Token Ujian</p>
      </div>

      <div id="alertBox" class="alert"></div>

      <form id="loginForm">
        <div class="form-group">
          <label for="nisn">NISN</label>
          <input type="text" id="nisn" name="nisn" placeholder="Contoh: 0081234567" required autocomplete="off">
        </div>

        <div class="form-group">
          <label for="token">Token Ujian</label>
          <input type="text" id="token" name="token" placeholder="Masukkan token dari pengawas/admin" required autocomplete="off" style="text-transform: uppercase;">
        </div>

        <button type="submit" id="btnLogin" class="btn btn-primary btn-block">Masuk Ujian</button>
      </form>

      <div class="mt-2 text-center">
        <p class="text-muted">Token diperbarui berkala oleh admin.</p>
        <p class="mt-1"><a href="admin.php" class="text-muted" style="text-decoration: underline;">Masuk sebagai Admin</a></p>
      </div>
    </div>
  </div>

  <script type="module">
    import { db, ref, get, child } from "./firebase-config.js";

    const form = document.getElementById("loginForm");
    const alertBox = document.getElementById("alertBox");
    const btnLogin = document.getElementById("btnLogin");

    function showAlert(msg, type = "error") {
      alertBox.textContent = msg;
      alertBox.className = `alert show alert-${type}`;
    }

    form.addEventListener("submit", async (e) => {
      e.preventDefault();
      const nisn = document.getElementById("nisn").value.trim();
      const inputToken = document.getElementById("token").value.trim().toUpperCase();

      if (!nisn || !inputToken) {
        showAlert("NISN dan Token wajib diisi.");
        return;
      }

      btnLogin.disabled = true;
      btnLogin.textContent = "Memverifikasi...";

      try {
        const dbRef = ref(db);

        // 1. Cek apakah NISN ada dan terverifikasi di admin
        const siswaSnap = await get(child(dbRef, `siswa_terverifikasi/${nisn}`));
        if (!siswaSnap.exists()) {
          showAlert("NISN tidak ditemukan atau belum terdaftar oleh admin.");
          btnLogin.disabled = false;
          btnLogin.textContent = "Masuk Ujian";
          return;
        }

        const siswa = siswaSnap.val();
        if (siswa.terverifikasi === false) {
          showAlert("NISN Anda belum diverifikasi oleh admin.");
          btnLogin.disabled = false;
          btnLogin.textContent = "Masuk Ujian";
          return;
        }

        // 2. Cek token aktif dari ujian_aktif / token_aktif
        const tokenSnap = await get(child(dbRef, "ujian_aktif"));
        if (!tokenSnap.exists()) {
          showAlert("Belum ada sesi ujian atau token aktif dari admin.");
          btnLogin.disabled = false;
          btnLogin.textContent = "Masuk Ujian";
          return;
        }

        const ujianAktif = tokenSnap.val();
        const serverToken = (ujianAktif.token || "").toString().toUpperCase();

        if (!ujianAktif.aktif) {
          showAlert("Sesi ujian saat ini sedang ditutup oleh admin.");
          btnLogin.disabled = false;
          btnLogin.textContent = "Masuk Ujian";
          return;
        }

        if (inputToken !== serverToken) {
          showAlert("Token ujian salah atau sudah diperbarui. Cek kembali ke pengawas.");
          btnLogin.disabled = false;
          btnLogin.textContent = "Masuk Ujian";
          return;
        }

        // 3. Cek kesesuaian kelas (jika admin membatasi kelas tertentu)
        if (ujianAktif.kelas && ujianAktif.kelas !== "SEMUA" && siswa.kelas !== ujianAktif.kelas) {
          showAlert(`Sesi ini khusus untuk kelas ${ujianAktif.kelas}. Kelas Anda: ${siswa.kelas}.`);
          btnLogin.disabled = false;
          btnLogin.textContent = "Masuk Ujian";
          return;
        }

        // 4. Simpan sesi murid di sessionStorage & lanjut ke ujian.php
        const sessionData = {
          nisn: nisn,
          nama: siswa.nama || "Murid",
          kelas: siswa.kelas || "-",
          mapel: ujianAktif.mapel || "Umum",
          sesi: ujianAktif.sesi || "Sesi 1",
          durasi: parseInt(ujianAktif.durasi || 60, 10),
          token: serverToken,
          loginTime: Date.now()
        };

        sessionStorage.setItem("ujian_murid", JSON.stringify(sessionData));
        showAlert("Verifikasi berhasil! Mengalihkan ke ruang ujian...", "success");
        setTimeout(() => {
          window.location.href = "ujian.php";
        }, 600);

      } catch (err) {
        console.error(err);
        showAlert("Gagal terhubung ke database Firebase. Periksa koneksi & aturan RTDB.");
        btnLogin.disabled = false;
        btnLogin.textContent = "Masuk Ujian";
      }
    });
  </script>
</body>
</html>
