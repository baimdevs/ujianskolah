// exam-guard.js - Blokir akses jika tidak dibuka dari aplikasi Exam Browser
(function () {
  // Daftar kata kunci User-Agent Exam Browser yang diizinkan
  const ALLOWED_KEYWORDS = [
    "SEB",               // Safe Exam Browser
    "SafeExamBrowser",
    "ExamBrowser",
    "Exambro",
    "ExamView",
    "LockDownBrowser",
    "cbt"                // Tambahkan keyword custom sekolah jika ada
  ];

  // Mode uji coba: tambahkan ?dev=1 di URL jika ingin mengetes dari browser biasa
  // HAPUS atau ubah jadi false saat ujian berlangsung!
  const ALLOW_DEV_BYPASS = true;
  const params = new URLSearchParams(window.location.search);
  if (ALLOW_DEV_BYPASS && params.get("dev") === "1") {
    return;
  }

  const ua = (navigator.userAgent || "").toLowerCase();
  const isExamBrowser = ALLOWED_KEYWORDS.some((kw) =>
    ua.includes(kw.toLowerCase())
  );

  if (!isExamBrowser) {
    document.open();
    document.write(`
      <!DOCTYPE html>
      <html lang="id">
      <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Akses Diblokir</title>
        <style>
          body {
            margin: 0; min-height: 100vh; display: flex;
            align-items: center; justify-content: center;
            background: #f1f5f9; font-family: system-ui, sans-serif;
            padding: 20px; color: #0f172a;
          }
          .box {
            max-width: 440px; background: #fff; padding: 28px;
            border-radius: 12px; border: 1px solid #e2e8f0;
            text-align: center; box-shadow: 0 4px 12px rgba(0,0,0,0.06);
          }
          h1 { color: #dc2626; font-size: 1.4rem; margin-bottom: 10px; }
          p { color: #475569; font-size: 0.95rem; line-height: 1.5; }
          code {
            display: block; margin-top: 14px; padding: 10px;
            background: #f8fafc; border-radius: 8px;
            font-size: 0.75rem; color: #64748b; word-break: break-all;
          }
        </style>
      </head>
      <body>
        <div class="box">
          <h1>Akses Diblokir</h1>
          <p>Halaman ujian ini <b>hanya dapat dibuka melalui aplikasi Exam Browser</b> resmi. Silakan tutup browser ini dan buka kembali lewat aplikasi Exam.</p>
          <code>User-Agent terdeteksi:<br>${navigator.userAgent}</code>
        </div>
      </body>
      </html>
    `);
    document.close();
  }
})();
