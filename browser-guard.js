// browser-guard.js - Lapor Perangkat & Blokir Penuh (Realtime via Firebase)
import { db, ref, set, onValue } from "./firebase-config.js";

function deteksiBrowser(ua) {
  const s = ua.toLowerCase();
  if (s.includes("edg/")) return "Edge";
  if (s.includes("opr/") || s.includes("opera")) return "Opera";
  if (s.includes("firefox")) return "Firefox";
  if (s.includes("samsungbrowser")) return "Samsung Browser";
  if (s.includes("ucbrowser")) return "UC Browser";
  if (s.includes("chrome") && !s.includes("edg/")) return "Chrome";
  if (s.includes("safari") && !s.includes("chrome")) return "Safari";
  return "Lainnya / WebView";
}

function buatIdPerangkat(ua) {
  let hash = 0;
  for (let i = 0; i < ua.length; i++) {
    hash = ((hash << 5) - hash) + ua.charCodeAt(i);
    hash |= 0;
  }
  return "dev_" + Math.abs(hash).toString(36);
}

function kunciPenuh(alasan, detail) {
  // Hentikan interaksi & kosongkan konten utama agar tidak bisa di-inspect/bypass ringan
  try { window.stop(); } catch (e) {}
  document.body.innerHTML = "";
  const overlay = document.createElement("div");
  overlay.id = "examBlockOverlay";
  overlay.innerHTML = `
    <div class="box">
      <h1>Akses Diblokir</h1>
      <p>${alasan}</p>
      <p style="margin-top:10px;font-size:0.8rem;color:#94a3b8;">${detail}</p>
    </div>
  `;
  document.body.appendChild(overlay);
  document.body.style.overflow = "hidden";
}

export function aktifkanGuardBrowser() {
  const ua = navigator.userAgent || "Unknown";
  const uaLower = ua.toLowerCase();
  const browser = deteksiBrowser(ua);
  const devId = buatIdPerangkat(ua);

  // 1. Lapor ke Firebase log_akses
  set(ref(db, `log_akses/${devId}`), {
    devId,
    browser,
    platform: navigator.platform || "-",
    user_agent: ua,
    terakhir_akses: new Date().toISOString()
  }).catch(() => {});

  // 2. Pantau daftar blokir secara REALTIME (jika admin memblokir saat murid sedang buka, langsung terkunci!)
  onValue(ref(db, "blokir_browser"), (snap) => {
    if (!snap.exists()) return;
    const daftar = Object.values(snap.val());
    const cocok = daftar.find((item) => {
      const pola = (item.pola || "").toLowerCase().trim();
      return pola && uaLower.includes(pola);
    });

    if (cocok) {
      kunciPenuh(
        `Akses dari browser <b>${browser}</b> diblokir oleh admin.`,
        `Gunakan aplikasi Exam resmi. (Aturan: ${cocok.pola})`
      );
    }
  });
}
