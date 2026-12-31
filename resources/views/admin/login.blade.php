<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <!-- PWA Primary Meta Tags -->
  <link rel="manifest" href="{{ asset('manifest.json') }}">
  @php
      $logo = \App\Models\PengaturanMedia::where('jenis_data', 'Logo Login')->first();
      $konfigurasi = \App\Models\PengaturanProfil::first();
      $icon = \App\Models\PengaturanMedia::where('jenis_data', 'fav icon')->where('stt_aktif', 1)->first();
      $faviconPath = $icon && $icon->nama_file ? asset('config_media/' . $icon->nama_file) : asset('default/favicon.ico');
      $bgLogin = \App\Models\PengaturanMedia::where('jenis_data', 'Background login')->first();
      $bgImage = $bgLogin && $bgLogin->nama_file ? asset('config_media/' . $bgLogin->nama_file) : asset('bg-login-perumahan.png');

      $initialAppType = request('portal') ?? request('type') ?? session('app_type', 'subsidi');
      if (!in_array($initialAppType, ['subsidi', 'komersil'])) {
          $initialAppType = 'subsidi';
      }

      // Slide data khusus PORTAL SUBSIDI
      $slidesSubsidi = [
          [
              'image' => $bgImage,
              'badge' => 'HUNIAN SUBSIDI',
              'title' => 'Hunian Asri Subsidi Berkualitas',
              'subtitle' => 'Wujudkan rumah impian keluarga dengan angsuran terjangkau, lingkungan asri, dan fasilitas nyaman.',
          ],
          [
              'image' => 'https://subsidi.rkgroupproperti.com/config_media/ChatGPT%20Image%20Jul%2016,%202026,%2002_42_39%20PM.png',
              'badge' => 'RAMAH KELUARGA',
              'title' => 'Kehangatan Keluarga & Masa Depan',
              'subtitle' => 'Kawasan perumahan terpadu ramah keluarga dengan tata ruang hijau dan lingkungan aman.',
          ],
          [
              'image' => 'https://subsidi.rkgroupproperti.com/config_media/86721873-9c19-47f6-94a4-a64a3ca22888.jpg',
              'badge' => 'KPR FLPP / SUBSIDI',
              'title' => 'Kemudahan KPR Subsidi Terpercaya',
              'subtitle' => 'Proses kepemilikan rumah mudah dan cepat dengan pendampingan penuh dari tim profesional.',
          ],
          [
              'image' => 'https://subsidi.rkgroupproperti.com/config_media/WhatsApp%20Image%202025-08-05%20at%2011.55.27%20(1).webp',
              'badge' => 'BEBAS BANJIR',
              'title' => 'Komunitas Asri & Infrastruktur Siap Huni',
              'subtitle' => 'Lokasi strategis di BIR Tahap 2, BIR Tahap 4, dan Alzafa Residence Tahap 3 untuk kenyamanan jangka panjang.',
          ],
      ];

      // Slide data khusus PORTAL KOMERSIL (Visual & Copy Eksklusif Berbeda Total)
      $slidesKomersil = [
          [
              'image' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?q=80&w=1600&auto=format&fit=crop',
              'badge' => 'KOMERSIL EKSKLUSIF',
              'title' => 'Arsitektur Modern & Luxury Living',
              'subtitle' => 'Hunian komersil berkelas premium di The Ammaia Hills & Avana Hills dengan desain kontemporer elegan.',
          ],
          [
              'image' => 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?q=80&w=1600&auto=format&fit=crop',
              'badge' => 'THE AMMAIA HILLS',
              'title' => 'Kawasan Elit Prestisius & Privat',
              'subtitle' => 'Cluster one-gate system dengan keamanan 24 jam, row jalan lebar, serta material spesifikasi terbaik.',
          ],
          [
              'image' => 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?q=80&w=1600&auto=format&fit=crop',
              'badge' => 'AVANA HILLS',
              'title' => 'Investasi Properti Bernilai Tinggi',
              'subtitle' => 'Potensi capital gain optimal di lokasi komersil berkembang pesat dengan manajemen portofolio terpadu.',
          ],
          [
              'image' => asset('assets/siteplan/the_ammaia_hills.png'),
              'badge' => 'PRIME CLUSTER',
              'title' => 'Kemewahan Ruang & Kualitas Tanpa Kompromi',
              'subtitle' => 'Kelola pemasaran, pembiayaan, dan progres unit komersil secara real-time dalam satu sistem terintegrasi.',
          ],
      ];
  @endphp
  <meta name="theme-color" id="metaThemeColor" content="{{ $initialAppType === 'komersil' ? '#060a08' : '#064e3b' }}">
  <meta name="mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
  <meta name="apple-mobile-web-app-title" content="RK Property">
  <link rel="apple-touch-icon" href="{{ url('pwa-icon/192') }}">
  <link rel="icon" href="{{ $faviconPath }}" />
  <link rel="shortcut icon" href="{{ $faviconPath }}" />
  <title>{{ $konfigurasi->nama_perusahaan ?? 'RK Group Property' }} - Login Sistem</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,700;1,600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="{{ asset('templates/plugins/toastr/toastr.min.css') }}">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

  <style>
    :root {
      --subsidi-deep: #022c22;
      --subsidi-primary: #059669;
      --subsidi-bright: #10b981;
      --subsidi-soft: #ecfdf5;

      --komersil-deep: #050814;
      --komersil-card: #0b1120;
      --komersil-surface: #111827;
      --komersil-gold: #f59e0b;
      --komersil-gold-bright: #fbbf24;
      --komersil-blue: #3b82f6;
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    /* Utility classes (explicit because Bootstrap CSS is not loaded on login) */
    .d-none {
      display: none !important;
    }

    .spinner-border {
      display: inline-block;
      width: 1rem;
      height: 1rem;
      vertical-align: text-bottom;
      border: 0.16em solid currentColor;
      border-right-color: transparent;
      border-radius: 50%;
      animation: rkSpinner 0.75s linear infinite;
    }

    .spinner-border-sm {
      width: 0.95rem;
      height: 0.95rem;
      border-width: 0.15em;
    }

    @keyframes rkSpinner {
      to { transform: rotate(360deg); }
    }

    body {
      min-height: 100vh;
      font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
      position: relative;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 24px 16px;
      color: #111827;
      overflow-x: hidden;
      transition: background-color 0.75s cubic-bezier(0.4, 0, 0.2, 1), color 0.5s ease;
    }

    /* ========================================================
       2 KONTRAS ALAM LATAR BELAKANG
       ======================================================== */
    .bg-ambient-layer {
      position: fixed;
      inset: 0;
      z-index: 0;
      pointer-events: none;
      overflow: hidden;
      transition: all 0.75s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .bg-grid-pattern {
      position: fixed;
      inset: 0;
      z-index: 0;
      pointer-events: none;
      opacity: 0.22;
      transition: all 0.75s ease;
    }

    body.theme-subsidi .bg-grid-pattern {
      background-image:
        linear-gradient(to right, rgba(6, 78, 59, 0.04) 1px, transparent 1px),
        linear-gradient(to bottom, rgba(6, 78, 59, 0.04) 1px, transparent 1px);
      background-size: 40px 40px;
      opacity: 0.7;
    }

    body.theme-komersil .bg-grid-pattern {
      display: none;
    }

    .bg-ambient-photo {
      position: fixed;
      inset: -25px;
      z-index: 0;
      background-position: center center;
      background-size: cover;
      transform: scale(1.04);
      animation: ambientPulse 14s ease-in-out infinite alternate;
      transition: background-image 0.8s ease, filter 0.8s ease, opacity 0.8s ease;
    }

    @keyframes ambientPulse {
      0% { transform: scale(1.02) rotate(0deg); opacity: 0.65; }
      100% { transform: scale(1.06) rotate(0.8deg); opacity: 0.85; }
    }

    .ambient-orb {
      position: absolute;
      border-radius: 50%;
      filter: blur(90px);
      opacity: 0.55;
      animation: orbFloat 14s ease-in-out infinite alternate;
      transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .ambient-orb-1 {
      width: 520px;
      height: 520px;
      top: -150px;
      left: -120px;
    }

    .ambient-orb-2 {
      width: 560px;
      height: 560px;
      bottom: -160px;
      right: -120px;
      animation-delay: -6s;
    }

    @keyframes orbFloat {
      0% { transform: translate(0, 0) scale(1); }
      50% { transform: translate(40px, 45px) scale(1.08); }
      100% { transform: translate(-30px, 25px) scale(0.95); }
    }

    /* ---- TEMA 1: SUBSIDI (LUXURY & CLEAN — ALABASTER, DEEP EMERALD & CHAMPAGNE) ---- */
    body.theme-subsidi {
      background: #f2f5f3;
      color: #0f2922;
    }
    body.theme-subsidi .bg-ambient-layer {
      background:
        radial-gradient(circle at 14% 16%, rgba(16, 185, 129, 0.11) 0%, transparent 45%),
        radial-gradient(circle at 86% 84%, rgba(197, 155, 87, 0.12) 0%, transparent 48%),
        linear-gradient(145deg, #f8faf8 0%, #eff4f1 52%, #e8efeb 100%);
    }
    body.theme-subsidi .bg-ambient-photo {
      background-image: url('{{ $bgImage }}');
      filter: blur(42px) brightness(1.06) saturate(0.65);
      opacity: 0.08;
    }
    body.theme-subsidi .ambient-orb-1 {
      background: radial-gradient(circle, rgba(16, 185, 129, 0.22), rgba(5, 150, 105, 0.08));
      opacity: 0.6;
    }
    body.theme-subsidi .ambient-orb-2 {
      background: radial-gradient(circle, rgba(212, 175, 55, 0.18), rgba(16, 185, 129, 0.08));
      opacity: 0.6;
    }

    /* ---- TEMA 2: KOMERSIL (DARK OBSIDIAN + EMERALD NOTCHED SHOWCASE — GAMBAR 2 STYLE) ---- */
    body.theme-komersil {
      background: #060a08;
      color: #f8fafc;
    }
    body.theme-komersil .bg-ambient-layer {
      background:
        radial-gradient(circle at 52% 48%, rgba(45, 138, 94, 0.34) 0%, rgba(16, 56, 38, 0.18) 38%, transparent 72%),
        #060a08;
    }
    body.theme-komersil .bg-ambient-photo {
      opacity: 0;
    }
    body.theme-komersil .ambient-orb-1 {
      background: rgba(52, 168, 114, 0.22);
      opacity: 0.35;
    }
    body.theme-komersil .ambient-orb-2 {
      background: rgba(16, 86, 56, 0.25);
      opacity: 0.3;
    }

    /* ========================================================
       PORTAL WARP FLASH
       ======================================================== */
    .portal-warp-flash {
      position: fixed;
      inset: 0;
      z-index: 99999;
      pointer-events: none;
      opacity: 0;
      transform: scale(0.92);
    }
    .portal-warp-flash.active-warp-subsidi {
      background: radial-gradient(circle at center, rgba(52, 211, 153, 0.42), transparent 70%);
      animation: warpAnim 0.65s cubic-bezier(0.25, 1, 0.5, 1) forwards;
    }
    .portal-warp-flash.active-warp-komersil {
      background: radial-gradient(circle at center, rgba(220, 226, 236, 0.16), rgba(34, 39, 48, 0.5) 55%, transparent 78%);
      animation: warpAnim 0.65s cubic-bezier(0.25, 1, 0.5, 1) forwards;
    }
    @keyframes warpAnim {
      0% { opacity: 0; transform: scale(0.88); }
      35% { opacity: 1; transform: scale(1.02); }
      100% { opacity: 0; transform: scale(1.12); }
    }

    @keyframes cardSwitchPop {
      0% { transform: scale(0.985) translateY(4px); }
      50% { transform: scale(1.008) translateY(-2px); }
      100% { transform: scale(1) translateY(0); }
    }
    .login-container-card.switching {
      animation: cardSwitchPop 0.45s cubic-bezier(0.22, 1, 0.36, 1);
    }

    @keyframes formShake {
      0%, 100% { transform: translateX(0); }
      20% { transform: translateX(-7px); }
      40% { transform: translateX(7px); }
      60% { transform: translateX(-5px); }
      80% { transform: translateX(5px); }
    }
    .form-shake {
      animation: formShake 0.42s ease;
    }

    /* ========================================================
       MAIN CARD CONTAINER (KONTRAS PUTIH VS DARK LUXURY)
       ======================================================== */
    .login-container-card {
      width: 100%;
      max-width: 1080px;
      min-height: 640px;
      border-radius: 28px;
      overflow: hidden;
      display: flex;
      position: relative;
      z-index: 1;
      transition: background-color 0.6s ease, box-shadow 0.6s ease, border-color 0.6s ease;
    }

    body.theme-subsidi .login-container-card {
      background: #ffffff;
      box-shadow:
        0 32px 85px -20px rgba(10, 38, 30, 0.16),
        0 10px 28px -10px rgba(10, 38, 30, 0.07),
        0 0 0 1px rgba(15, 45, 36, 0.06);
      border: 1px solid rgba(255, 255, 255, 0.9);
    }

    body.theme-komersil .login-container-card {
      background: #080b09;
      border-radius: 26px;
      padding: 18px;
      gap: 18px;
      box-shadow:
        0 35px 90px -20px rgba(0, 0, 0, 0.85),
        0 0 0 1px rgba(255, 255, 255, 0.08);
      border: 1px solid rgba(255, 255, 255, 0.06);
    }

    /* Accent Ribbon Stripe di sisi atas card */
    .login-container-card::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 5px;
      z-index: 20;
      transition: background 0.6s ease;
    }
    body.theme-subsidi .login-container-card::before {
      height: 3px;
      background: linear-gradient(90deg, #064e3b 0%, #c59b57 50%, #059669 100%);
      opacity: 0.85;
    }
    body.theme-komersil .login-container-card::before {
      display: none;
    }

    /* ========================================================
       LEFT VISUAL PANEL
       ======================================================== */
    .visual-panel {
      flex: 1 1 48%;
      position: relative;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      padding: 36px 36px 34px;
      color: #ffffff;
      overflow: hidden;
      transition: background-color 0.7s ease;
    }

    body.theme-subsidi .visual-panel {
      background: #0d261f;
      padding: 0;
    }
    .subsidi-visual-wrap {
      padding: 36px 36px 34px;
    }

    body.theme-komersil .visual-panel {
      order: 2;
      flex: 1 1 49%;
      background: transparent;
      padding: 0;
      border: none;
      box-shadow: none;
      overflow: visible;
    }
    body.theme-komersil .subsidi-visual-wrap {
      display: none !important;
    }
    .komersil-showcase-wrap {
      display: none;
    }
    body.theme-komersil .komersil-showcase-wrap {
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      position: relative;
      height: 100%;
      min-height: 604px;
      background: linear-gradient(155deg, #43b97f 0%, #37aa72 58%, #2a9160 100%);
      border-radius: 22px;
      padding: 36px 26px 22px;
      color: #ffffff;
      overflow: hidden;
      box-shadow: 0 22px 50px rgba(0, 0, 0, 0.45);
    }
    .komersil-tr-notch {
      position: absolute;
      top: 0;
      right: 0;
      width: 68px;
      height: 54px;
      background: #080b09;
      border-bottom-left-radius: 24px;
      z-index: 4;
      pointer-events: none;
    }
    .komersil-tr-notch::before {
      content: "";
      position: absolute;
      top: 0;
      left: -20px;
      width: 20px;
      height: 20px;
      background: radial-gradient(circle at 0 100%, transparent 20px, #080b09 20.5px);
    }
    .komersil-tr-notch::after {
      content: "";
      position: absolute;
      bottom: -20px;
      right: 0;
      width: 20px;
      height: 20px;
      background: radial-gradient(circle at 0 100%, transparent 20px, #080b09 20.5px);
    }
    .komersil-starburst-bg {
      position: absolute;
      right: -35px;
      top: 235px;
      width: 270px;
      height: 270px;
      opacity: 0.2;
      pointer-events: none;
      z-index: 1;
    }
    .komersil-quote-section {
      position: relative;
      z-index: 3;
      padding: 0 8px;
    }
    .komersil-showcase-heading {
      font-size: 32px;
      font-weight: 800;
      line-height: 1.15;
      letter-spacing: -0.025em;
      color: #ffffff;
      margin-bottom: 10px;
      max-width: 340px;
    }
    .komersil-quote-mark {
      font-family: Georgia, serif;
      font-size: 46px;
      line-height: 0.7;
      font-weight: 900;
      color: #ffffff;
      margin: 8px 0 10px;
      display: block;
    }
    .komersil-showcase-quote {
      font-size: 13.5px;
      line-height: 1.6;
      color: rgba(255, 255, 255, 0.94);
      max-width: 360px;
      margin-bottom: 18px;
    }
    .komersil-author-block {
      margin-bottom: 20px;
    }
    .komersil-author-name {
      font-size: 14.5px;
      font-weight: 800;
      color: #ffffff;
      margin-bottom: 2px;
    }
    .komersil-author-role {
      font-size: 12px;
      font-weight: 500;
      color: rgba(255, 255, 255, 0.85);
    }
    .komersil-square-nav {
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .komersil-btn-sq {
      width: 38px;
      height: 36px;
      border-radius: 9px;
      border: none;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 13px;
      transition: transform 0.2s ease, opacity 0.2s ease;
    }
    .komersil-btn-sq:hover {
      transform: translateY(-1px);
    }
    .komersil-btn-sq-light {
      background: #ecfdf5;
      color: #0b110f;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
    }
    .komersil-btn-sq-dark {
      background: #0b110f;
      color: #ffffff;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.24);
    }
    .komersil-bottom-card-wrap {
      position: relative;
      z-index: 3;
      margin-top: 20px;
    }
    .komersil-bottom-card {
      position: relative;
      background: #ffffff;
      color: #0f172a;
      border-radius: 18px;
      padding: 20px 22px 18px;
      box-shadow: 0 14px 32px rgba(0, 0, 0, 0.18);
    }
    .komersil-bottom-cutout {
      position: absolute;
      top: 0;
      right: 0;
      width: 66px;
      height: 62px;
      background: #33a36d;
      border-bottom-left-radius: 26px;
      pointer-events: none;
    }
    .komersil-bottom-cutout::before {
      content: "";
      position: absolute;
      top: 0;
      left: -18px;
      width: 18px;
      height: 18px;
      background: radial-gradient(circle at 0 100%, transparent 18px, #33a36d 18.5px);
    }
    .komersil-bottom-cutout::after {
      content: "";
      position: absolute;
      bottom: -18px;
      right: 0;
      width: 18px;
      height: 18px;
      background: radial-gradient(circle at 0 100%, transparent 18px, #33a36d 18.5px);
    }
    .komersil-star-badge {
      position: absolute;
      top: 4px;
      right: 4px;
      width: 48px;
      height: 48px;
      border-radius: 50%;
      background: #ffffff;
      color: #090d0b;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.18);
      z-index: 5;
    }
    .komersil-bottom-title {
      font-size: 16.5px;
      font-weight: 800;
      line-height: 1.28;
      color: #0f172a;
      max-width: 245px;
      margin-bottom: 10px;
    }
    .komersil-bottom-footer {
      display: flex;
      align-items: flex-end;
      justify-content: space-between;
      gap: 12px;
    }
    .komersil-bottom-desc {
      font-size: 11.5px;
      line-height: 1.48;
      color: #475569;
      max-width: 235px;
    }
    .komersil-avatar-stack {
      display: flex;
      align-items: center;
      flex-shrink: 0;
    }
    .komersil-avatar-dot {
      width: 28px;
      height: 28px;
      border-radius: 50%;
      border: 2px solid #ffffff;
      margin-left: -9px;
      object-fit: cover;
      background: #e2e8f0;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 10px;
      font-weight: 800;
    }
    .komersil-avatar-dot:first-child {
      margin-left: 0;
    }
    .komersil-avatar-more {
      background: #0f172a;
      color: #ffffff;
    }

    .visual-slider-container {
      position: absolute;
      inset: 0;
      z-index: 0;
      overflow: hidden;
    }

    .visual-slide {
      position: absolute;
      inset: 0;
      background-size: cover;
      background-position: center center;
      background-repeat: no-repeat;
      opacity: 0;
      transform: scale(1.08);
      transition: opacity 1s cubic-bezier(0.4, 0, 0.2, 1), transform 6s cubic-bezier(0.25, 1, 0.5, 1);
    }

    .visual-slide.active {
      opacity: 1;
      transform: scale(1.0);
      z-index: 1;
    }

    .visual-slide::before {
      content: "";
      position: absolute;
      inset: 0;
      z-index: 1;
      transition: background 0.7s ease;
    }

    body.theme-subsidi .visual-slide::before {
      background:
        radial-gradient(circle at 25% 20%, rgba(197, 155, 87, 0.14) 0%, transparent 50%),
        linear-gradient(180deg, rgba(9, 28, 22, 0.48) 0%, rgba(9, 28, 22, 0.24) 38%, rgba(6, 22, 17, 0.74) 66%, rgba(4, 18, 14, 0.96) 100%);
    }

    body.theme-komersil .visual-slide {
      filter: grayscale(88%) contrast(1.04) brightness(0.68);
    }

    body.theme-komersil .visual-slide::before {
      background:
        radial-gradient(circle at 75% 20%, rgba(220, 226, 236, 0.08) 0%, transparent 50%),
        linear-gradient(180deg, rgba(28, 33, 41, 0.62) 0%, rgba(34, 39, 48, 0.42) 42%, rgba(24, 28, 35, 0.96) 100%);
    }

    .visual-content-top {
      position: relative;
      z-index: 3;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
      flex-wrap: wrap;
    }

    .visual-brand-badge {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      padding: 6px 14px 6px 8px;
      border-radius: 50px;
      backdrop-filter: blur(10px);
      transition: all 0.5s ease;
    }

    body.theme-subsidi .visual-brand-badge {
      background: rgba(255, 255, 255, 0.94);
      border: 1px solid rgba(255, 255, 255, 0.65);
      box-shadow: 0 8px 24px rgba(6, 28, 22, 0.16);
    }

    body.theme-komersil .visual-brand-badge {
      background: rgba(34, 39, 48, 0.92);
      border: 1px solid rgba(255, 255, 255, 0.06);
      box-shadow: 5px 5px 12px #14171d, -5px -5px 12px #303743;
    }

    .visual-brand-icon {
      width: 34px;
      height: 34px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 14px;
      overflow: hidden;
      flex-shrink: 0;
    }

    body.theme-subsidi .visual-brand-icon {
      background: linear-gradient(135deg, #064e3b, #065f46);
      color: #f8fafc;
      box-shadow: 0 2px 8px rgba(6, 78, 59, 0.28);
    }

    body.theme-komersil .visual-brand-icon {
      background: #222730;
      color: #dce2ec;
      box-shadow: inset 3px 3px 6px #15181f, inset -3px -3px 6px #2f3642;
      border: 1px solid rgba(255, 255, 255, 0.05);
    }

    .visual-brand-icon img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .visual-brand-name {
      font-size: 13.5px;
      font-weight: 800;
      letter-spacing: -0.01em;
    }

    body.theme-subsidi .visual-brand-name {
      color: #064e3b;
    }

    body.theme-komersil .visual-brand-name {
      color: #dce2ec;
    }

    .portal-tag-pill {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      padding: 6px 13px;
      border-radius: 50px;
      font-size: 11px;
      font-weight: 800;
      letter-spacing: 0.05em;
      text-transform: uppercase;
      backdrop-filter: blur(10px);
      transition: all 0.45s ease;
    }

    body.theme-subsidi .portal-tag-pill {
      background: rgba(10, 34, 27, 0.58);
      color: #f4f7f5;
      border: 1px solid rgba(255, 255, 255, 0.24);
      box-shadow: 0 6px 18px rgba(0, 0, 0, 0.18);
    }
    body.theme-subsidi .portal-tag-pill i {
      color: #d4af37;
    }

    body.theme-komersil .portal-tag-pill {
      background: #222730;
      color: #cfd6e3;
      border: 1px solid rgba(255, 255, 255, 0.06);
      box-shadow: 5px 5px 12px #14171d, -5px -5px 12px #303743;
    }

    .visual-center-emblem {
      position: relative;
      z-index: 3;
      margin: auto 0 18px;
    }

    .visual-content-bottom {
      position: relative;
      z-index: 3;
      max-width: 450px;
    }

    .slide-kicker {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-size: 11px;
      font-weight: 800;
      letter-spacing: 0.09em;
      text-transform: uppercase;
      padding: 4px 10px;
      border-radius: 6px;
      margin-bottom: 12px;
    }

    body.theme-subsidi .slide-kicker {
      background: rgba(255, 255, 255, 0.12);
      color: #f3e5c3;
      border: 1px solid rgba(212, 175, 55, 0.45);
      backdrop-filter: blur(8px);
    }

    body.theme-komersil .slide-kicker {
      background: rgba(34, 39, 48, 0.88);
      color: #c7d0df;
      border: 1px solid rgba(255, 255, 255, 0.06);
      box-shadow: 4px 4px 10px rgba(18, 21, 27, 0.75), -3px -3px 8px rgba(48, 55, 67, 0.45);
    }

    .text-slide-item {
      display: none;
      animation: fadeInSlide 0.65s ease forwards;
    }

    .text-slide-item.active {
      display: block;
    }

    .text-slide-item.active.no-anim {
      animation: none;
      opacity: 1;
      transform: none;
    }

    @keyframes fadeInSlide {
      from { opacity: 0; transform: translateY(12px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .visual-headline {
      font-size: 30px;
      font-weight: 800;
      line-height: 1.18;
      margin-bottom: 10px;
      color: #ffffff;
      letter-spacing: -0.02em;
      text-shadow: 0 2px 12px rgba(0, 0, 0, 0.55);
    }

    body.theme-komersil .visual-headline {
      font-family: 'Playfair Display', Georgia, serif;
      letter-spacing: -0.01em;
      font-size: 31px;
      color: #eef2f8;
      text-shadow: 0 2px 14px rgba(0, 0, 0, 0.6);
    }

    body.theme-komersil .visual-subtext {
      color: rgba(203, 213, 225, 0.82);
    }

    .visual-subtext {
      font-size: 13.5px;
      line-height: 1.55;
      color: rgba(255, 255, 255, 0.9);
      margin-bottom: 16px;
      text-shadow: 0 1px 6px rgba(0, 0, 0, 0.5);
    }

    .portal-projects-chips {
      display: flex;
      flex-wrap: wrap;
      gap: 7px;
      margin-bottom: 20px;
    }

    .project-chip {
      font-size: 11px;
      font-weight: 700;
      padding: 4px 10px;
      border-radius: 999px;
      backdrop-filter: blur(8px);
      display: inline-flex;
      align-items: center;
      gap: 5px;
    }

    body.theme-subsidi .visual-headline {
      font-family: 'Playfair Display', Georgia, serif;
      font-size: 31px;
      letter-spacing: -0.01em;
      color: #ffffff;
      text-shadow: 0 4px 18px rgba(0, 0, 0, 0.45);
    }

    body.theme-subsidi .project-chip {
      background: rgba(255, 255, 255, 0.11);
      border: 1px solid rgba(255, 255, 255, 0.22);
      color: #f1f5f3;
    }

    body.theme-komersil .project-chip {
      background: rgba(34, 39, 48, 0.9);
      border: 1px solid rgba(255, 255, 255, 0.055);
      color: #cfd6e3;
      box-shadow: 4px 4px 9px rgba(18, 21, 27, 0.7), -3px -3px 7px rgba(48, 55, 67, 0.45);
    }

    .slider-controls-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
    }

    .visual-indicators {
      display: flex;
      align-items: center;
      gap: 7px;
    }

    .slider-dot {
      width: 8px;
      height: 8px;
      background: rgba(255, 255, 255, 0.4);
      border-radius: 50%;
      cursor: pointer;
      transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .slider-dot:hover {
      background: rgba(255, 255, 255, 0.85);
      transform: scale(1.2);
    }

    .slider-dot.active {
      width: 30px;
      height: 8px;
      border-radius: 10px;
    }

    body.theme-subsidi .slider-dot.active {
      background: linear-gradient(90deg, #e2c275, #34d399);
      box-shadow: 0 0 12px rgba(212, 175, 55, 0.55);
    }

    body.theme-komersil .slider-dot {
      background: #222730;
      box-shadow: inset 2px 2px 4px #14171d, inset -2px -2px 4px #303743;
    }

    body.theme-komersil .slider-dot.active {
      background: #cbd5e1;
      box-shadow: 3px 3px 8px #14171d, -3px -3px 8px #303743;
    }

    .slider-nav-arrows {
      display: flex;
      gap: 6px;
    }

    .btn-slide-arrow {
      width: 30px;
      height: 30px;
      border-radius: 50%;
      border: 1px solid rgba(255, 255, 255, 0.28);
      background: rgba(255, 255, 255, 0.12);
      color: #ffffff;
      font-size: 11px;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      backdrop-filter: blur(6px);
      transition: all 0.25s ease;
    }

    .btn-slide-arrow:hover {
      background: rgba(255, 255, 255, 0.28);
      transform: scale(1.06);
    }

    body.theme-komersil .btn-slide-arrow {
      background: #222730;
      border: 1px solid rgba(255, 255, 255, 0.06);
      color: #cfd6e3;
      box-shadow: 4px 4px 9px #14171d, -4px -4px 9px #303743;
    }
    body.theme-komersil .btn-slide-arrow:hover {
      background: #262c36;
      color: #ffffff;
    }
    body.theme-komersil .btn-slide-arrow:active {
      box-shadow: inset 3px 3px 7px #14171d, inset -3px -3px 7px #303743;
    }

    /* ========================================================
       RIGHT FORM PANEL (KONTRAS PUTIH CERAH VS DARK OBSIDIAN)
       ======================================================== */
    .form-panel {
      flex: 1 1 52%;
      padding: 34px 44px 30px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      transition: background-color 0.6s ease, color 0.5s ease;
    }

    body.theme-subsidi .form-panel {
      background: #ffffff;
      color: #0f2922;
      padding: 36px 46px 32px;
    }

    body.theme-komersil .form-panel {
      order: 1;
      flex: 1 1 51%;
      background: transparent;
      color: #f8fafc;
      padding: 28px 34px 24px;
    }

    /* INTERACTIVE SEGMENTED PORTAL SWITCHER DI PALING ATAS FORM */
    .portal-switcher-segmented {
      position: relative;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 6px;
      padding: 5px;
      border-radius: 14px;
      margin-bottom: 18px;
      transition: all 0.45s ease;
    }

    body.theme-subsidi .portal-switcher-segmented {
      background: #f3f6f4;
      border: 1px solid #e3e9e5;
      border-radius: 13px;
      padding: 4px;
    }

    body.theme-komersil .portal-switcher-segmented {
      background: rgba(255, 255, 255, 0.04);
      border: 1px solid rgba(255, 255, 255, 0.08);
      box-shadow: none;
      padding: 4px;
      border-radius: 12px;
    }

    .seg-portal-btn {
      border: none;
      border-radius: 10px;
      padding: 10px 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      font-family: inherit;
      font-size: 13px;
      font-weight: 700;
      cursor: pointer;
      background: transparent;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      position: relative;
    }

    body.theme-subsidi .seg-portal-btn {
      color: #5b6b65;
    }

    body.theme-komersil .seg-portal-btn {
      color: #848e9f;
    }

    .seg-portal-btn:hover:not(.is-active) {
      transform: translateY(-1px);
    }

    body.theme-subsidi .seg-portal-btn:hover:not(.is-active) {
      background: rgba(5, 150, 105, 0.08);
    }

    body.theme-komersil .seg-portal-btn:hover:not(.is-active) {
      background: rgba(255, 255, 255, 0.025);
      color: #cbd5e1;
    }

    .seg-portal-btn.is-active[data-portal="subsidi"] {
      background: linear-gradient(135deg, #064e3b, #085f49);
      color: #ffffff;
      box-shadow: 0 6px 16px rgba(6, 78, 59, 0.24), inset 0 1px 0 rgba(255, 255, 255, 0.15);
    }
    .seg-portal-btn.is-active[data-portal="subsidi"] .seg-badge-dot {
      background: #e2c275;
    }

    .seg-portal-btn.is-active[data-portal="komersil"] {
      background: #3fb980;
      color: #ffffff;
      font-weight: 800;
      border: none;
      box-shadow: 0 4px 14px rgba(63, 185, 128, 0.35);
    }

    .seg-badge-dot {
      width: 7px;
      height: 7px;
      border-radius: 50%;
      background: currentColor;
      opacity: 0.9;
      animation: pulseDot 1.6s infinite;
    }

    @keyframes pulseDot {
      0%, 100% { transform: scale(1); opacity: 1; }
      50% { transform: scale(1.45); opacity: 0.45; }
    }

    /* BANNER KONFIRMASI PORTAL AKTIF */
    .active-portal-banner {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      padding: 11px 15px;
      border-radius: 12px;
      margin-bottom: 20px;
      transition: all 0.45s ease;
    }

    body.theme-subsidi .active-portal-banner {
      background: linear-gradient(135deg, #f9fbfa 0%, #f3f7f5 100%);
      border: 1px solid #e1e8e4;
      border-left: 3.5px solid #064e3b;
      border-radius: 13px;
    }

    body.theme-komersil .active-portal-banner {
      background: rgba(255, 255, 255, 0.035);
      border: 1px solid rgba(255, 255, 255, 0.08);
      border-left: 3px solid #3fb980;
      border-radius: 12px;
      box-shadow: none;
      padding: 9px 14px;
      margin-bottom: 16px;
    }

    .banner-left {
      display: flex;
      align-items: center;
      gap: 11px;
    }

    .banner-icon-box {
      width: 36px;
      height: 36px;
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 16px;
      flex-shrink: 0;
    }

    body.theme-subsidi .banner-icon-box {
      background: linear-gradient(135deg, #064e3b, #065f46);
      color: #f3e5c3;
      box-shadow: 0 4px 12px rgba(6, 78, 59, 0.18);
    }

    body.theme-komersil .banner-icon-box {
      background: rgba(63, 185, 128, 0.16);
      color: #5eead4;
      border: 1px solid rgba(63, 185, 128, 0.25);
      box-shadow: none;
    }

    .banner-label {
      font-size: 10px;
      font-weight: 800;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      margin-bottom: 2px;
    }

    body.theme-subsidi .banner-label {
      color: #6b7b75;
    }

    body.theme-komersil .banner-label {
      color: #8d97a8;
    }

    .banner-title {
      font-size: 13.5px;
      font-weight: 800;
      line-height: 1.25;
    }

    body.theme-subsidi .banner-title {
      color: #0f2922;
    }

    body.theme-komersil .banner-title {
      color: #e6ebf4;
    }

    .banner-pill-mode {
      font-size: 10.5px;
      font-weight: 800;
      padding: 4px 10px;
      border-radius: 999px;
      white-space: nowrap;
      text-transform: uppercase;
      letter-spacing: 0.05em;
    }

    body.theme-subsidi .banner-pill-mode {
      background: #064e3b;
      color: #f3e5c3;
      border: 1px solid rgba(197, 155, 87, 0.35);
      font-size: 9.5px;
      letter-spacing: 0.08em;
    }

    body.theme-komersil .banner-pill-mode {
      background: rgba(63, 185, 128, 0.18);
      color: #6ee7b7;
      border: 1px solid rgba(63, 185, 128, 0.28);
      box-shadow: none;
    }

    .form-header {
      margin-bottom: 22px;
    }

    .form-title {
      font-size: 22px;
      font-weight: 800;
      letter-spacing: -0.02em;
      margin-bottom: 5px;
      line-height: 1.25;
      transition: color 0.4s ease;
    }

    body.theme-subsidi .form-title {
      color: #0f2922;
      font-weight: 800;
      letter-spacing: -0.025em;
    }

    body.theme-komersil .form-title {
      color: #ffffff;
      font-size: 20px;
      text-shadow: none;
    }

    .form-subtitle {
      font-size: 13px;
      line-height: 1.45;
      transition: color 0.4s ease;
    }

    body.theme-subsidi .form-subtitle {
      color: #647470;
    }

    body.theme-komersil .form-subtitle {
      color: #8d97a8;
    }

    /* Form Inputs */
    .form-group-clean {
      margin-bottom: 16px;
      text-align: left;
    }

    .form-label-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 7px;
    }

    .form-label-clean {
      display: block;
      font-size: 12.5px;
      font-weight: 700;
      transition: color 0.4s ease;
    }

    body.theme-subsidi .form-label-clean {
      color: #2c3e37;
      font-size: 12px;
      letter-spacing: 0.01em;
    }

    body.theme-komersil .form-label-clean {
      color: #e2e8f0;
      font-weight: 600;
    }

    .capslock-indicator {
      font-size: 11px;
      font-weight: 700;
      color: #f59e0b;
      display: inline-flex;
      align-items: center;
      gap: 4px;
    }

    body.theme-komersil .capslock-indicator {
      color: #cbd5e1;
    }

    .input-icon-wrapper {
      position: relative;
      display: flex;
      align-items: center;
    }

    .input-leading-icon {
      position: absolute;
      left: 14px;
      font-size: 14px;
      pointer-events: none;
      transition: color 0.3s ease;
    }

    body.theme-subsidi .input-leading-icon {
      color: #7a8a84;
    }
    body.theme-subsidi .input-icon-wrapper:focus-within .input-leading-icon {
      color: #064e3b;
    }

    body.theme-komersil .input-leading-icon {
      color: #64748b;
    }

    .form-control-clean {
      width: 100%;
      height: 46px;
      padding: 10px 14px 10px 40px;
      font-size: 14px;
      font-family: inherit;
      border-radius: 11px;
      outline: none;
      transition: all 0.25s ease;
    }

    body.theme-subsidi .form-control-clean {
      color: #0f2922;
      background: #fafcfb;
      border: 1px solid #dce3df;
      border-radius: 12px;
    }

    body.theme-subsidi .form-control-clean::placeholder {
      color: #9ca8a3;
    }

    body.theme-subsidi .form-control-clean:focus {
      background: #ffffff;
      border-color: #064e3b;
      box-shadow: 0 0 0 3.5px rgba(6, 78, 59, 0.09), 0 4px 14px rgba(6, 78, 59, 0.06);
    }

    body.theme-subsidi .form-control-clean:-webkit-autofill,
    body.theme-subsidi .form-control-clean:-webkit-autofill:hover,
    body.theme-subsidi .form-control-clean:-webkit-autofill:focus {
      -webkit-text-fill-color: #0f2922 !important;
      box-shadow: 0 0 0 100px #fafcfb inset !important;
      transition: background-color 9999s ease-in-out 0s;
    }

    body.theme-komersil .form-control-clean {
      color: #0f172a;
      background: #ffffff;
      border: 1.5px solid #ffffff;
      border-radius: 12px;
      box-shadow: 0 4px 14px rgba(0, 0, 0, 0.22);
    }

    body.theme-komersil .form-control-clean::placeholder {
      color: #94a3b8;
    }

    body.theme-komersil .form-control-clean:focus {
      border-color: #3fb980;
      background: #ffffff;
      box-shadow: 0 0 0 3.5px rgba(63, 185, 128, 0.28);
    }

    body.theme-komersil .form-control-clean:-webkit-autofill,
    body.theme-komersil .form-control-clean:-webkit-autofill:hover,
    body.theme-komersil .form-control-clean:-webkit-autofill:focus {
      -webkit-text-fill-color: #0f172a !important;
      caret-color: #0f172a;
      box-shadow: 0 0 0 100px #ffffff inset !important;
      transition: background-color 9999s ease-in-out 0s;
    }

    .input-icon-wrapper .form-control-clean.has-toggle {
      padding-right: 44px;
    }

    .btn-toggle-pass {
      position: absolute;
      right: 12px;
      background: transparent;
      border: none;
      color: #94a3b8;
      cursor: pointer;
      font-size: 15px;
      padding: 6px;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: color 0.2s ease;
    }

    body.theme-subsidi .btn-toggle-pass:hover {
      color: #064e3b;
    }

    body.theme-komersil .btn-toggle-pass {
      color: #64748b;
    }

    body.theme-komersil .btn-toggle-pass:hover {
      color: #0f172a;
    }

    .form-options-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 20px;
      font-size: 13px;
    }

    .remember-wrap {
      display: flex;
      align-items: center;
      gap: 7px;
      cursor: pointer;
      user-select: none;
      font-weight: 500;
    }

    body.theme-subsidi .remember-wrap {
      color: #5b6b65;
    }

    body.theme-komersil .remember-wrap {
      color: #9ba5b7;
    }

    .remember-wrap input[type="checkbox"] {
      width: 16px;
      height: 16px;
      cursor: pointer;
    }

    body.theme-subsidi .remember-wrap input[type="checkbox"] {
      accent-color: #064e3b;
    }

    body.theme-komersil .remember-wrap input[type="checkbox"] {
      accent-color: #3fb980;
    }

    .link-muted {
      text-decoration: none;
      font-weight: 600;
      transition: color 0.2s ease;
    }

    body.theme-subsidi .link-muted {
      color: #065f46;
    }

    body.theme-subsidi .link-muted:hover {
      color: #022c22;
    }

    body.theme-komersil .link-muted {
      color: #cbd5e1;
      text-decoration: underline;
      text-underline-offset: 3px;
    }

    body.theme-komersil .link-muted:hover {
      color: #ffffff;
    }

    /* Submit Button */
    .btn-submit-clean {
      width: 100%;
      height: 50px;
      border: none;
      border-radius: 12px;
      font-size: 14.5px;
      font-weight: 800;
      letter-spacing: 0.01em;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      transition: all 0.3s ease;
    }

    body.theme-subsidi .btn-submit-clean {
      color: #ffffff;
      background: linear-gradient(135deg, #065f46 0%, #064e3b 55%, #04382a 100%);
      border-radius: 12px;
      box-shadow: 0 10px 24px -6px rgba(6, 78, 59, 0.38), inset 0 1px 0 rgba(255, 255, 255, 0.18);
    }
    body.theme-subsidi .btn-submit-clean:hover {
      background: linear-gradient(135deg, #047857 0%, #064e3b 100%);
      box-shadow: 0 14px 28px -6px rgba(6, 78, 59, 0.45), inset 0 1px 0 rgba(255, 255, 255, 0.22);
      transform: translateY(-1px);
    }

    body.theme-komersil .btn-submit-clean {
      color: #ffffff;
      background: linear-gradient(135deg, #42bd82 0%, #36a670 100%);
      border: none;
      border-radius: 12px;
      box-shadow: 0 10px 26px rgba(54, 166, 112, 0.34);
    }
    body.theme-komersil .btn-submit-clean:hover {
      background: linear-gradient(135deg, #49c98b 0%, #3cb379 100%);
      color: #ffffff;
      box-shadow: 0 14px 30px rgba(54, 166, 112, 0.44);
      transform: translateY(-1px);
    }
    body.theme-komersil .btn-submit-clean:active {
      transform: translateY(1px);
    }

    .btn-submit-clean:disabled {
      opacity: 0.78;
      cursor: not-allowed;
      transform: none !important;
    }

    /* Divider */
    .divider-clean {
      display: flex;
      align-items: center;
      margin: 20px 0 14px;
      font-size: 10.5px;
      font-weight: 800;
      letter-spacing: 0.08em;
      text-transform: uppercase;
    }

    body.theme-subsidi .divider-clean {
      color: #84948e;
      letter-spacing: 0.11em;
    }

    body.theme-komersil .divider-clean {
      color: #7c8698;
    }

    .divider-clean::before,
    .divider-clean::after {
      content: "";
      flex: 1;
      height: 1px;
    }

    body.theme-subsidi .divider-clean::before,
    body.theme-subsidi .divider-clean::after {
      background: #e3e9e5;
    }

    body.theme-komersil .divider-clean::before,
    body.theme-komersil .divider-clean::after {
      height: 2px;
      background: #1a1e26;
      box-shadow: 0 1px 0 rgba(255, 255, 255, 0.04);
    }

    .divider-clean span {
      padding: 0 12px;
    }

    /* Portal Cards Bottom Grid */
    .portal-buttons-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 10px;
      margin-bottom: 18px;
    }

    .btn-portal-item {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
      padding: 11px 13px;
      border-radius: 12px;
      font-family: inherit;
      font-size: 12.5px;
      font-weight: 700;
      cursor: pointer;
      transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
      text-align: left;
    }

    body.theme-subsidi .btn-portal-item {
      border: 1px solid #e3e9e5;
      background: #ffffff;
      color: #5b6b65;
      border-radius: 13px;
    }

    body.theme-subsidi .btn-portal-item:hover {
      background: #fafcfb;
      border-color: #cbd5d0;
    }

    body.theme-komersil .btn-portal-item {
      border: 1px solid rgba(255, 255, 255, 0.08);
      background: rgba(255, 255, 255, 0.03);
      color: #94a3b8;
      border-radius: 12px;
      box-shadow: none;
    }

    body.theme-komersil .btn-portal-item:hover {
      color: #ffffff;
      background: rgba(255, 255, 255, 0.06);
    }

    .portal-btn-left {
      display: flex;
      align-items: center;
      gap: 9px;
    }

    .portal-btn-meta {
      display: flex;
      flex-direction: column;
      line-height: 1.2;
    }

    .portal-btn-sub {
      font-size: 10px;
      font-weight: 500;
      opacity: 0.78;
      margin-top: 2px;
    }

    .btn-portal-item.active-subsidi {
      background: linear-gradient(135deg, #f8fcfa 0%, #eff7f3 100%) !important;
      border: 1.5px solid #065f46 !important;
      color: #0f2922 !important;
      font-weight: 800;
      box-shadow: 0 6px 18px rgba(6, 78, 59, 0.1);
    }

    .btn-portal-item.active-komersil {
      background: rgba(63, 185, 128, 0.14) !important;
      border: 1px solid rgba(63, 185, 128, 0.48) !important;
      color: #ffffff !important;
      font-weight: 800;
      box-shadow: none !important;
    }

    .portal-active-pill {
      font-size: 10px;
      padding: 3px 8px;
      border-radius: 999px;
      font-weight: 800;
      display: inline-flex;
      align-items: center;
      gap: 4px;
      flex-shrink: 0;
    }

    .active-subsidi .portal-active-pill {
      background: #064e3b;
      color: #f3e5c3;
    }

    .active-komersil .portal-active-pill {
      background: #3fb980;
      color: #ffffff;
      border: none;
      box-shadow: none;
    }

    .footer-clean {
      text-align: center;
      font-size: 12px;
      margin-top: 4px;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
    }

    body.theme-subsidi .footer-clean {
      color: #84948e;
    }

    body.theme-subsidi .footer-clean strong {
      color: #0f2922;
    }

    body.theme-subsidi .footer-shield {
      color: #065f46;
    }

    body.theme-komersil .footer-clean {
      color: #848e9f;
    }

    body.theme-komersil .footer-clean strong {
      color: #d0d7e3;
    }

    body.theme-komersil .footer-shield {
      color: #aeb7c6;
    }

    /* Responsive */
    @media (max-width: 900px) {
      body.theme-komersil .visual-panel {
        order: 1 !important;
      }
      body.theme-komersil .form-panel {
        order: 2 !important;
        padding: 26px 20px !important;
      }
      .login-container-card {
        flex-direction: column;
        max-width: 500px;
        min-height: auto;
      }
      .visual-panel {
        min-height: 270px;
        padding: 26px 22px;
        border-right: none !important;
      }
      .visual-headline {
        font-size: 24px !important;
      }
      .form-panel {
        padding: 26px 22px;
      }
      .portal-buttons-grid {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body class="theme-{{ $initialAppType }}">

  <!-- Sensasi Efek Flash Pindah Alam -->
  <div class="portal-warp-flash" id="warpFlash"></div>

  <!-- Dynamic Ambient Living Background Layers -->
  <div class="bg-ambient-layer">
    <div class="bg-ambient-photo"></div>
    <div class="bg-grid-pattern"></div>
    <div class="ambient-orb ambient-orb-1"></div>
    <div class="ambient-orb ambient-orb-2"></div>
  </div>

  <div class="login-container-card" id="loginCardContainer">

    <!-- LEFT / RIGHT VISUAL PANEL -->
    <section class="visual-panel" id="visualPanel">
      <!-- Mode Subsidi: Hero Photo Slider -->
      <div class="subsidi-visual-wrap" style="display:flex;flex-direction:column;justify-content:space-between;height:100%;position:relative;">
        <div class="visual-slider-container" id="visualSliderContainer"></div>

        <div class="visual-content-top">
          <div class="visual-brand-badge">
            <div class="visual-brand-icon">
              @if ($logo && $logo->nama_file)
                <img src="{{ asset('config_media/' . $logo->nama_file) }}" alt="Logo" onerror="this.onerror=null; this.parentElement.innerHTML='<i class=\'fas fa-home\'></i>';">
              @else
                <i class="fas fa-home" id="brandIcon"></i>
              @endif
            </div>
            <span class="visual-brand-name">{{ $konfigurasi->nama_perusahaan ?? 'RK Group Property' }}</span>
          </div>

          <div class="portal-tag-pill" id="portalTagPill">
            <i class="fas {{ $initialAppType === 'komersil' ? 'fa-crown' : 'fa-leaf' }}" id="portalTagIcon"></i>
            <span id="portalTagText">{{ $initialAppType === 'komersil' ? 'Komersil Eksklusif' : 'Hunian Subsidi' }}</span>
          </div>
        </div>

        <div class="visual-content-bottom">
          <div id="textSlideContainer"></div>

          <div class="portal-projects-chips" id="portalProjectsChips"></div>

          <div class="slider-controls-row">
            <div class="visual-indicators" id="visualIndicators"></div>
            <div class="slider-nav-arrows">
              <button type="button" class="btn-slide-arrow" onclick="prevSlide()" title="Slide Sebelumnya">
                <i class="fas fa-chevron-left"></i>
              </button>
              <button type="button" class="btn-slide-arrow" onclick="nextSlideManual()" title="Slide Berikutnya">
                <i class="fas fa-chevron-right"></i>
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Mode Komersil: Emerald Notched Showcase Card (Gambar 2 Style) -->
      <div class="komersil-showcase-wrap">
        <div class="komersil-tr-notch"></div>
        <svg class="komersil-starburst-bg" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M100 100 L60 15 M100 100 L140 15 M100 100 L185 55 M100 100 L195 100 M100 100 L185 145 M100 100 L140 185 M100 100 L60 185 M100 100 L15 145 M100 100 L5 100 M100 100 L15 55" stroke="#ffffff" stroke-width="1.6" stroke-linecap="round"/>
          <polygon points="100,12 114,78 175,38 124,90 190,108 122,116 164,172 108,128 84,188 90,122 25,154 78,108 15,76 82,88" stroke="#ffffff" stroke-width="1.3" fill="rgba(255,255,255,0.06)"/>
        </svg>

        <div class="komersil-quote-section">
          <h2 class="komersil-showcase-heading" id="komersilSlideHeading">Arsitektur Modern & Luxury Living.</h2>
          <span class="komersil-quote-mark">&ldquo;</span>
          <p class="komersil-showcase-quote" id="komersilSlideQuote">"Hunian komersil berkelas premium di The Ammaia Hills & Avana Hills dengan desain kontemporer elegan dan nilai investasi tinggi."</p>

          <div class="komersil-author-block">
            <div class="komersil-author-name" id="komersilSlideBadge">KOMERSIL EKSKLUSIF</div>
            <div class="komersil-author-role" id="komersilSlideSubRole">RK Group Property &bull; Prime Cluster</div>
          </div>

          <div class="komersil-square-nav">
            <button type="button" class="komersil-btn-sq komersil-btn-sq-light" onclick="prevKomersilCard()" title="Sebelumnya">
              <i class="fas fa-arrow-left"></i>
            </button>
            <button type="button" class="komersil-btn-sq komersil-btn-sq-dark" onclick="nextKomersilCard()" title="Berikutnya">
              <i class="fas fa-arrow-right"></i>
            </button>
          </div>
        </div>

        <div class="komersil-bottom-card-wrap">
          <div class="komersil-star-badge">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="#090d0b" xmlns="http://www.w3.org/2000/svg">
              <path d="M12 2C12.7 7.6 16.4 11.3 22 12C16.4 12.7 12.7 16.4 12 22C11.3 16.4 7.6 12.7 2 12C7.6 11.3 11.3 7.6 12 2Z"/>
            </svg>
          </div>
          <div class="komersil-bottom-card">
            <div class="komersil-bottom-cutout"></div>
            <div class="komersil-bottom-title">Kelola unit &amp; penjualan komersil lebih mudah</div>
            <div class="komersil-bottom-footer">
              <div class="komersil-bottom-desc">Monitoring stok, booking, hingga progres legal The Ammaia Hills &amp; Avana Hills secara real-time.</div>
              <div class="komersil-avatar-stack">
                <img class="komersil-avatar-dot" src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?q=80&w=120&auto=format&fit=crop" alt="Ammaia">
                <img class="komersil-avatar-dot" src="https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?q=80&w=120&auto=format&fit=crop" alt="Avana">
                <img class="komersil-avatar-dot" src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?q=80&w=120&auto=format&fit=crop" alt="Cluster">
                <span class="komersil-avatar-dot komersil-avatar-more">+2</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- RIGHT PANEL: Contrasting Dynamic Form -->
    <section class="form-panel">
      <div>
        <!-- Switcher Segmented Kontrol Interaktif Utama -->
        <div class="portal-switcher-segmented" role="tablist" aria-label="Pilih Portal Login">
          <button type="button"
            class="seg-portal-btn {{ $initialAppType === 'subsidi' ? 'is-active' : '' }}"
            id="segBtnSubsidi"
            data-portal="subsidi"
            onclick="setPortal('subsidi')">
            <i class="fas fa-home"></i>
            <span>SUBSIDI</span>
            <span class="seg-badge-dot {{ $initialAppType === 'subsidi' ? '' : 'd-none' }}" id="segDotSubsidi"></span>
          </button>
          <button type="button"
            class="seg-portal-btn {{ $initialAppType === 'komersil' ? 'is-active' : '' }}"
            id="segBtnKomersil"
            data-portal="komersil"
            onclick="setPortal('komersil')">
            <i class="fas fa-crown"></i>
            <span>KOMERSIL</span>
            <span class="seg-badge-dot {{ $initialAppType === 'komersil' ? '' : 'd-none' }}" id="segDotKomersil"></span>
          </button>
        </div>

        <!-- Banner Identitas Portal Aktif -->
        <div class="active-portal-banner" id="activePortalBanner">
          <div class="banner-left">
            <div class="banner-icon-box" id="bannerIconBox">
              <i class="fas {{ $initialAppType === 'komersil' ? 'fa-building' : 'fa-home' }}" id="bannerIcon"></i>
            </div>
            <div>
              <div class="banner-label" id="bannerLabel">Portal Sedang Aktif</div>
              <div class="banner-title" id="bannerTitle">
                {{ $initialAppType === 'komersil' ? 'Perumahan Komersil (Premium)' : 'Perumahan Subsidi (FLPP)' }}
              </div>
            </div>
          </div>
          <span class="banner-pill-mode" id="bannerPillMode">
            {{ $initialAppType === 'komersil' ? 'MODE KOMERSIL' : 'MODE SUBSIDI' }}
          </span>
        </div>

        <div class="form-header">
          <h2 class="form-title" id="formHeaderTitle">
            {{ $initialAppType === 'komersil' ? 'Manajemen Penjualan Komersil' : 'Manajemen Sistem Penjualan Subsidi' }}
          </h2>
          <p class="form-subtitle" id="formHeaderSubtitle">
            {{ $initialAppType === 'komersil' ? 'Masuk ke database & portofolio hunian komersil premium' : 'Masuk ke database & manajemen unit perumahan bersubsidi' }}
          </p>
        </div>

        <form id="loginForm" method="POST" action="{{ route('admin.loginPost') }}" novalidate>
          @csrf
          <input type="hidden" name="app_type" id="inputAppType" value="{{ $initialAppType }}">

          <div class="form-group-clean">
            <div class="form-label-row">
              <label class="form-label-clean" for="username">Email / Username</label>
            </div>
            <div class="input-icon-wrapper">
              <i class="fas fa-user input-leading-icon"></i>
              <input type="text" id="username" name="username" class="form-control-clean" placeholder="Masukkan username atau email" required autofocus autocomplete="username">
            </div>
          </div>

          <div class="form-group-clean">
            <div class="form-label-row">
              <label class="form-label-clean" for="password">Password</label>
              <span class="capslock-indicator d-none" id="capsLockWarning">
                <i class="fas fa-exclamation-triangle"></i> Caps Lock Aktif
              </span>
            </div>
            <div class="input-icon-wrapper">
              <i class="fas fa-lock input-leading-icon"></i>
              <input type="password" id="password" name="password" class="form-control-clean has-toggle" placeholder="••••••••••••" required autocomplete="current-password">
              <button type="button" class="btn-toggle-pass" id="btnTogglePassword" title="Tampilkan/Sembunyikan password">
                <i class="fas fa-eye" id="eyeIcon"></i>
              </button>
            </div>
          </div>

          <div class="form-options-row">
            <label class="remember-wrap">
              <input type="checkbox" id="remember" name="remember" checked>
              <span>Remember Me</span>
            </label>
            <a href="javascript:void(0)" onclick="hubungiAdmin()" class="link-muted">Lupa Password?</a>
          </div>

          <button type="submit" class="btn-submit-clean" id="loginBtn">
            <i class="fas {{ $initialAppType === 'komersil' ? 'fa-crown' : 'fa-sign-in-alt' }}" id="loginBtnIcon"></i>
            <span class="btn-text" id="loginBtnText">{{ $initialAppType === 'komersil' ? 'Login ke Portal Komersil' : 'Login ke Portal Subsidi' }}</span>
            <span class="spinner-border spinner-border-sm d-none" id="loginSpinner" role="status" aria-hidden="true"></span>
          </button>
        </form>

        <div class="divider-clean">
          <span>Ganti Portal Cepat</span>
        </div>

        <div class="portal-buttons-grid">
          <button type="button" class="btn-portal-item {{ $initialAppType === 'subsidi' ? 'active-subsidi' : '' }}" id="btnSelectSubsidi" onclick="setPortal('subsidi')">
            <div class="portal-btn-left">
              <i class="fas fa-home" style="color: #064e3b; font-size: 15px;"></i>
              <div class="portal-btn-meta">
                <span>Portal Subsidi</span>
                <span class="portal-btn-sub">BIR 2, BIR 4, Alzafa 3</span>
              </div>
            </div>
            <span class="portal-active-pill {{ $initialAppType === 'subsidi' ? '' : 'd-none' }}" id="pillSubsidi">
              <i class="fas fa-check"></i> Aktif
            </span>
          </button>

          <button type="button" class="btn-portal-item {{ $initialAppType === 'komersil' ? 'active-komersil' : '' }}" id="btnSelectKomersil" onclick="setPortal('komersil')">
            <div class="portal-btn-left">
              <i class="fas fa-crown" style="color: #f59e0b; font-size: 15px;"></i>
              <div class="portal-btn-meta">
                <span>Portal Komersil</span>
                <span class="portal-btn-sub">Ammaia Hills, Avana Hills</span>
              </div>
            </div>
            <span class="portal-active-pill {{ $initialAppType === 'komersil' ? '' : 'd-none' }}" id="pillKomersil">
              <i class="fas fa-check"></i> Aktif
            </span>
          </button>
        </div>
      </div>

      <div class="footer-clean">
        <i class="fas fa-shield-alt footer-shield" id="footerShield"></i> Dikelola Oleh <strong>Tim Marcom & Digital RK Group</strong>
      </div>
    </section>

  </div>

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script>
    if (typeof jQuery === 'undefined') {
      document.write('<script src="{{ asset('templates/plugins/jquery/jquery.min.js') }}"><\/script>');
    }
  </script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
  <script>
    if (typeof toastr === 'undefined') {
      document.write('<script src="{{ asset('templates/plugins/toastr/toastr.min.js') }}"><\/script>');
    }
  </script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <script>
    // Data Slide 2 ALAM yang kontras
    const portalSlidesData = {
      subsidi: @json($slidesSubsidi),
      komersil: @json($slidesKomersil)
    };

    const portalProjectsData = {
      subsidi: ['BIR Tahap 2', 'BIR Tahap 4', 'Alzafa Tahap 3'],
      komersil: ['The Ammaia Hills', 'Avana Hills']
    };

    // Preload gambar agar transisi antar portal mulus
    (function preloadImages() {
      const allImages = [...portalSlidesData.subsidi, ...portalSlidesData.komersil];
      allImages.forEach(item => {
        const img = new Image();
        img.src = item.image;
      });
    })();

    let currentPortal = "{{ $initialAppType }}";
    let currentSlideIndex = 0;
    let slideTimer = null;

    // Toggle Password Visibility
    const btnToggle = document.getElementById('btnTogglePassword');
    const passInput = document.getElementById('password');
    const eyeIcon = document.getElementById('eyeIcon');
    const capsWarning = document.getElementById('capsLockWarning');

    btnToggle.addEventListener('click', function() {
      if (passInput.type === 'password') {
        passInput.type = 'text';
        eyeIcon.className = 'fas fa-eye-slash';
      } else {
        passInput.type = 'password';
        eyeIcon.className = 'fas fa-eye';
      }
    });

    // Caps Lock Detection
    ['keyup', 'keydown'].forEach(evt => {
      passInput.addEventListener(evt, function(e) {
        if (e.getModifierState && e.getModifierState('CapsLock')) {
          capsWarning.classList.remove('d-none');
        } else {
          capsWarning.classList.add('d-none');
        }
      });
    });

    // Pindah Portal Interaktif
    function setPortal(type, skipAnimation = false) {
      if (!skipAnimation && currentPortal === type) return;

      if (!skipAnimation) {
        const warp = document.getElementById('warpFlash');
        warp.className = 'portal-warp-flash ' + (type === 'komersil' ? 'active-warp-komersil' : 'active-warp-subsidi');
        setTimeout(() => {
          warp.className = 'portal-warp-flash';
        }, 680);

        const card = document.getElementById('loginCardContainer');
        card.classList.remove('switching');
        void card.offsetWidth;
        card.classList.add('switching');
      }

      currentPortal = type;
      applyPortalTheme(type);

      // Sinkronkan URL ?portal= agar refresh halaman tetap mengingat portal aktif
      try {
        const url = new URL(window.location.href);
        url.searchParams.set('portal', type);
        url.searchParams.delete('type');
        window.history.replaceState({}, '', url.toString());
      } catch (e) {}
    }

    function applyPortalTheme(type) {
      document.body.className = 'theme-' + type;
      document.getElementById('inputAppType').value = type;

      const metaTheme = document.getElementById('metaThemeColor');
      if (metaTheme) {
        metaTheme.setAttribute('content', type === 'komersil' ? '#060a08' : '#064e3b');
      }

      const tagIcon = document.getElementById('portalTagIcon');
      const tagText = document.getElementById('portalTagText');

      const segBtnSubsidi = document.getElementById('segBtnSubsidi');
      const segBtnKomersil = document.getElementById('segBtnKomersil');
      const segDotSubsidi = document.getElementById('segDotSubsidi');
      const segDotKomersil = document.getElementById('segDotKomersil');

      const bannerIcon = document.getElementById('bannerIcon');
      const bannerTitle = document.getElementById('bannerTitle');
      const bannerPillMode = document.getElementById('bannerPillMode');

      const formTitle = document.getElementById('formHeaderTitle');
      const formSubtitle = document.getElementById('formHeaderSubtitle');

      const loginBtnIcon = document.getElementById('loginBtnIcon');
      const loginBtnText = document.getElementById('loginBtnText');

      const btnSubsidi = document.getElementById('btnSelectSubsidi');
      const btnKomersil = document.getElementById('btnSelectKomersil');
      const pillSubsidi = document.getElementById('pillSubsidi');
      const pillKomersil = document.getElementById('pillKomersil');

      if (type === 'komersil') {
        tagIcon.className = 'fas fa-crown';
        tagText.textContent = 'Komersil Eksklusif';

        segBtnKomersil.classList.add('is-active');
        segBtnSubsidi.classList.remove('is-active');
        segDotKomersil.classList.remove('d-none');
        segDotSubsidi.classList.add('d-none');

        bannerIcon.className = 'fas fa-building';
        bannerTitle.textContent = 'Perumahan Komersil (Premium)';
        bannerPillMode.textContent = 'MODE KOMERSIL';

        formTitle.textContent = 'Manajemen Penjualan Komersil';
        formSubtitle.textContent = 'Masuk ke database & portofolio hunian komersil premium';

        loginBtnIcon.className = 'fas fa-crown';
        loginBtnText.textContent = 'Login ke Portal Komersil';

        btnKomersil.className = 'btn-portal-item active-komersil';
        btnSubsidi.className = 'btn-portal-item';
        pillKomersil.classList.remove('d-none');
        pillSubsidi.classList.add('d-none');
      } else {
        tagIcon.className = 'fas fa-leaf';
        tagText.textContent = 'Hunian Subsidi';

        segBtnSubsidi.classList.add('is-active');
        segBtnKomersil.classList.remove('is-active');
        segDotSubsidi.classList.remove('d-none');
        segDotKomersil.classList.add('d-none');

        bannerIcon.className = 'fas fa-home';
        bannerTitle.textContent = 'Perumahan Subsidi (FLPP)';
        bannerPillMode.textContent = 'MODE SUBSIDI';

        formTitle.textContent = 'Manajemen Sistem Penjualan Subsidi';
        formSubtitle.textContent = 'Masuk ke database & manajemen unit perumahan bersubsidi';

        loginBtnIcon.className = 'fas fa-sign-in-alt';
        loginBtnText.textContent = 'Login ke Portal Subsidi';

        btnSubsidi.className = 'btn-portal-item active-subsidi';
        btnKomersil.className = 'btn-portal-item';
        pillSubsidi.classList.remove('d-none');
        pillKomersil.classList.add('d-none');
      }

      renderProjectChips(type);
      loadSlidesForPortal(type);
    }

    function renderProjectChips(type) {
      const container = document.getElementById('portalProjectsChips');
      const items = portalProjectsData[type] || [];
      const iconClass = type === 'komersil' ? 'fa-gem' : 'fa-map-marker-alt';
      container.innerHTML = items.map(name =>
        `<span class="project-chip"><i class="fas ${iconClass}"></i> ${name}</span>`
      ).join('');
    }

    function loadSlidesForPortal(type) {
      const slides = portalSlidesData[type] || portalSlidesData.subsidi;
      const sliderContainer = document.getElementById('visualSliderContainer');
      const textContainer = document.getElementById('textSlideContainer');
      const dotsContainer = document.getElementById('visualIndicators');

      sliderContainer.innerHTML = '';
      textContainer.innerHTML = '';
      dotsContainer.innerHTML = '';

      slides.forEach((slide, index) => {
        const slideEl = document.createElement('div');
        slideEl.className = 'visual-slide' + (index === 0 ? ' active' : '');
        slideEl.style.backgroundImage = `url('${slide.image}')`;
        sliderContainer.appendChild(slideEl);

        const textEl = document.createElement('div');
        textEl.className = 'text-slide-item' + (index === 0 ? ' active no-anim' : '');
        textEl.innerHTML = `
          <div class="slide-kicker"><i class="fas ${type === 'komersil' ? 'fa-crown' : 'fa-home'}"></i> ${slide.badge || ''}</div>
          <h1 class="visual-headline">${slide.title}</h1>
          <p class="visual-subtext">${slide.subtitle}</p>
        `;
        textContainer.appendChild(textEl);

        const dotEl = document.createElement('div');
        dotEl.className = 'slider-dot' + (index === 0 ? ' active' : '');
        dotEl.title = `Slide ${index + 1}`;
        dotEl.onclick = function() { goToSlide(index); };
        dotsContainer.appendChild(dotEl);
      });

      currentSlideIndex = 0;
      if (type === 'komersil') updateKomersilShowcase(0);
      resetSlideTimer();
    }

    function updateKomersilShowcase(idx) {
      const kSlides = portalSlidesData.komersil || [];
      if (!kSlides.length) return;
      const item = kSlides[idx % kSlides.length];
      const hEl = document.getElementById('komersilSlideHeading');
      const qEl = document.getElementById('komersilSlideQuote');
      const bEl = document.getElementById('komersilSlideBadge');
      if (hEl) hEl.textContent = item.title;
      if (qEl) qEl.textContent = '"' + item.subtitle + '"';
      if (bEl) bEl.textContent = item.badge || 'KOMERSIL EKSKLUSIF';
    }

    function nextKomersilCard() {
      const kSlides = portalSlidesData.komersil || [];
      if (!kSlides.length) return;
      currentSlideIndex = (currentSlideIndex + 1) % kSlides.length;
      updateKomersilShowcase(currentSlideIndex);
      resetSlideTimer();
    }

    function prevKomersilCard() {
      const kSlides = portalSlidesData.komersil || [];
      if (!kSlides.length) return;
      currentSlideIndex = (currentSlideIndex - 1 + kSlides.length) % kSlides.length;
      updateKomersilShowcase(currentSlideIndex);
      resetSlideTimer();
    }

    function showSlide(index) {
      const slides = document.querySelectorAll('.visual-slide');
      const textSlides = document.querySelectorAll('.text-slide-item');
      const dots = document.querySelectorAll('.slider-dot');
      const total = slides.length;

      if (!total) return;

      if (index >= total) index = 0;
      if (index < 0) index = total - 1;

      slides.forEach((s, i) => s.classList.toggle('active', i === index));
      textSlides.forEach((t, i) => t.classList.toggle('active', i === index));
      dots.forEach((d, i) => d.classList.toggle('active', i === index));
      if (currentPortal === 'komersil') {
        updateKomersilShowcase(index);
      }

      currentSlideIndex = index;
    }

    function nextSlide() {
      const slides = document.querySelectorAll('.visual-slide');
      if (slides.length) showSlide((currentSlideIndex + 1) % slides.length);
    }

    function nextSlideManual() {
      nextSlide();
      resetSlideTimer();
    }

    function prevSlide() {
      const slides = document.querySelectorAll('.visual-slide');
      if (slides.length) showSlide((currentSlideIndex - 1 + slides.length) % slides.length);
      resetSlideTimer();
    }

    function goToSlide(index) {
      showSlide(index);
      resetSlideTimer();
    }

    function resetSlideTimer() {
      if (slideTimer) clearInterval(slideTimer);
      slideTimer = setInterval(nextSlide, 4800);
    }

    // Pause autoplay saat hover pada panel visual
    const visualPanelEl = document.getElementById('visualPanel');
    if (visualPanelEl) {
      visualPanelEl.addEventListener('mouseenter', () => {
        if (slideTimer) clearInterval(slideTimer);
      });
      visualPanelEl.addEventListener('mouseleave', () => {
        resetSlideTimer();
      });
    }

    function hubungiAdmin() {
      Swal.fire({
        icon: 'info',
        title: 'Bantuan Akun',
        text: 'Silakan hubungi Administrator IT RK Group Properti untuk verifikasi akun atau pengaturan ulang password.',
        confirmButtonColor: currentPortal === 'komersil' ? '#d97706' : '#059669'
      });
    }

    // Ajax Form Submit
    $('#loginForm').on('submit', function(e) {
      e.preventDefault();

      const submitBtn = $('#loginBtn');
      const btnText = submitBtn.find('.btn-text');
      const spinner = $('#loginSpinner');
      const btnIcon = $('#loginBtnIcon');

      btnText.text('Memverifikasi...');
      btnIcon.addClass('d-none');
      spinner.removeClass('d-none');
      submitBtn.prop('disabled', true);

      $.ajax({
        url: $(this).attr('action'),
        method: 'POST',
        data: $(this).serialize(),
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
          toastr.success("Login berhasil! Mengalihkan ke dashboard...", "BERHASIL", {
            progressBar: true,
            timeOut: 1500,
            positionClass: "toast-top-right",
          });
          setTimeout(function() {
            window.location.href = response.redirect_url;
          }, 900);
        },
        error: function(xhr) {
          spinner.addClass('d-none');
          btnIcon.removeClass('d-none');
          btnText.text(currentPortal === 'komersil' ? 'Login ke Portal Komersil' : 'Login ke Portal Subsidi');
          submitBtn.prop('disabled', false);

          const formEl = document.getElementById('loginForm');
          formEl.classList.remove('form-shake');
          void formEl.offsetWidth;
          formEl.classList.add('form-shake');

          if (xhr.status === 422) {
            let errors = xhr.responseJSON.errors;
            let errorMsg = '';
            for (let field in errors) {
              errorMsg += errors[field].join('<br>') + '<br>';
            }
            toastr.error(errorMsg, "LOGIN GAGAL", {
              progressBar: true,
              timeOut: 4000,
              positionClass: "toast-top-right",
            });
          } else {
            toastr.error("Terjadi kesalahan pada sistem. Silakan coba lagi.", "ERROR", {
              progressBar: true,
              timeOut: 4000,
              positionClass: "toast-top-right",
            });
          }
        }
      });
    });

    // Inisialisasi awal saat halaman dibuka
    $(document).ready(function() {
      applyPortalTheme(currentPortal);
    });
  </script>
  <!-- PWA Service Worker Registration -->
  <script>
    if ('serviceWorker' in navigator) {
      window.addEventListener('load', function() {
        navigator.serviceWorker.register("{{ asset('sw.js') }}").catch(function(err) {
          console.warn('PWA ServiceWorker registration failed:', err);
        });
      });
    }
  </script>
</body>
</html>


