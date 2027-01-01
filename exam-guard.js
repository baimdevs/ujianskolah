// exam-guard.js - Deteksi Mutakhir untuk CEB CBT EXAM & Exam Browser
(function () {
  // 1. Kata kunci User-Agent (tambahkan string unik CEB CBT EXAM jika perlu)
  const ALLOWED_KEYWORDS = [
    "ceb",
    "cebcbt",
    "ceb cbt",
    "cbt",
    "exam",
    "exambro",
    "exambrowser",
    "seb",
    "safeexambrowser",
    "lockdownbrowser",
    "examview",
    "android cbt"
  ];

  // 2. Deteksi apakah dibuka di dalam WebView Android/iOS (umumnya dipakai CEB CBT EXAM)
  // Ubah ke false jika tidak ingin mengizinkan WebView aplikasi lain (seperti WhatsApp/IG)
  const ALLOW_ANDROID_WEBVIEW = true;

  // 3. Blokir browser umum yang jelas bukan Exam Browser (kecuali ada keyword Exam/CEB)
  const BLOCKED_IN_APP = [
    "whatsapp",
    "instagram",
    "fban",
    "fbav",
    "tiktok",
    "telegram",
    "line/"
  ];

  // 4. Bypass pengujian (ubah ke false saat ujian berlangsung!)
  const ALLOW_DEV_BYPASS = true;
  const params = new URLSearchParams(window.location.search);
  if (ALLOW_DEV_BYPASS && params.get("dev") === "1") {
    return;
  }

  // 5. Opsional: Jika CEB CBT EXAM disetting membuka URL khusus misal login.html?from=ceb
  const hasExamParam = params.get("from") === "ceb";

  const rawUA = navigator.userAgent || "";
  const ua = rawUA.toLowerCase();

  const matchesKeyword = ALLOWED_KEYWORDS.some((kw) => ua.includes(kw));
  const isBlockedInApp = BLOCKED_IN_APP.some((kw) => ua.includes(kw));

  // Ciri khas Android WebView: ada "; wv)" atau "version/x.x" tanpa browser penuh
  const isAndroidWV = /\bwv\b/.test(ua) || (ua.includes("android") && ua.includes("version/") && !ua.includes("opr/"));

  // Cek apakah ada object JS bridge bawaan aplikasi Exam/WebView
  const hasNativeBridge = Boolean(
    window.Android ||
    window.ExamBrowser ||
    window.CEB ||
    window.CBT ||
    window.webkit?.messageHandlers
  );

  // Lolos jika: ada param ?from=ceb, ATAU ada keyword, ATAU ada bridge, ATAU WebView (selama bukan sosmed)
  const isAllowed =
    hasExamParam ||
    matchesKeyword ||
    hasNativeBridge ||
    (ALLOW_ANDROID_WEBVIEW && isAndroidWV && !isBlockedInApp);

  if (!isAllowed) {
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
            max-width: 460px; width: 100%; background: #fff; padding: 28px;
            border-radius: 12px; border: 1px solid #e2e8f0;
            text-align: center; box-shadow: 0 4px 12px rgba(0,0,0,0.06);
          }
          h1 { color: #dc2626; font-size: 1.35rem; margin-bottom: 10px; }
          p { color: #475569; font-size: 0.92rem; line-height: 1.5; }
          .ua-box {
            margin-top: 14px; padding: 10px; background: #f8fafc;
            border: 1px solid #e2e8f0; border-radius: 8px;
            font-size: 0.72rem; color: #475569; word-break: break-all;
            text-align: left; font-family: monospace;
          }
          button {
            margin-top: 12px; padding: 8px 14px; border: none;
            border-radius: 8px; background: #2563eb; color: #fff;
            font-weight: 600; cursor: pointer; font-size: 0.85rem;
          }
        </style>
      </head>
      <body>
        <div class="box">
          <h1>Akses Diblokir</h1>
          <p>Halaman ujian ini <b>hanya dapat dibuka melalui aplikasi CEB CBT EXAM</b>. Tutup browser ini dan buka kembali lewat aplikasi Exam.</p>
          <div class="ua-box" id="uaText">${rawUA}</div>
          <button onclick="navigator.clipboard.writeText(document.getElementById('uaText').textContent).then(()=>alert('User-Agent disalin!'))">
            Salin User-Agent
          </button>
        </div>
      </body>
      </html>
    `);
    document.close();
  }
})();
