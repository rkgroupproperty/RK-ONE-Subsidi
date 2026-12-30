@extends('admin.layout_admin')

@section('content')
<style>
  @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&family=JetBrains+Mono:wght@500;700&display=swap');

  :root {
    --dash-bg: #f8fafc;
    --dash-surface: #ffffff;
    --dash-surface-glass: rgba(255, 255, 255, 0.88);
    --dash-card-border: rgba(226, 232, 240, 0.9);
    --dash-text-main: #0f172a;
    --dash-text-muted: #64748b;
    --dash-text-light: #94a3b8;
    
    /* Neon & Tech Accents */
    --neon-blue: #2563eb;
    --neon-blue-glow: rgba(37, 99, 235, 0.18);
    --neon-cyan: #06b6d4;
    --neon-cyan-glow: rgba(6, 182, 212, 0.18);
    --neon-purple: #7c3aed;
    --neon-purple-glow: rgba(124, 58, 237, 0.18);
    --neon-emerald: #10b981;
    --neon-emerald-glow: rgba(16, 185, 129, 0.18);
    --neon-amber: #f59e0b;
    --neon-amber-glow: rgba(245, 158, 11, 0.18);
    --neon-rose: #f43f5e;
    --neon-rose-glow: rgba(244, 63, 94, 0.18);

    --dash-radius-lg: 20px;
    --dash-radius-md: 14px;
    --dash-radius-sm: 10px;
    --dash-shadow-sm: 0 2px 8px -1px rgba(15, 23, 42, 0.04);
    --dash-shadow-md: 0 10px 25px -3px rgba(15, 23, 42, 0.05), 0 4px 10px -2px rgba(15, 23, 42, 0.02);
    --dash-shadow-glow: 0 12px 30px -4px rgba(99, 102, 241, 0.12);
  }

  * { box-sizing: border-box; }

  .dashboard-shell {
    margin: 0;
    font-family: "Plus Jakarta Sans", -apple-system, BlinkMacSystemFont, sans-serif;
    background: #f8fafc;
    color: var(--dash-text-main);
    width: 100%;
    min-height: 100vh;
    padding: 22px 26px 36px;
    letter-spacing: -0.015em;
  }

  .dashboard-wrap {
    max-width: 1520px;
    margin: 0 auto;
  }

  /* Clean Executive Header */
  .topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 16px;
    margin-bottom: 18px;
    padding: 2px 0;
  }

  .title-hub {
    display: flex;
    flex-direction: column;
    gap: 4px;
  }

  .title-hub .greeting-badge {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    font-size: 10.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: #475569;
    background: #ffffff;
    padding: 4px 11px;
    border-radius: 9999px;
    width: fit-content;
    border: 1px solid #e2e8f0;
  }

  .pulse-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #10b981;
    display: inline-block;
  }

  .title-hub h1 {
    margin: 2px 0 0;
    font-size: 24px;
    font-weight: 800;
    line-height: 1.25;
    color: #0f172a;
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
  }

  .title-hub p {
    margin: 0;
    color: #64748b;
    font-size: 13px;
  }

  .top-actions {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
    justify-content: flex-end;
  }

  .btn-futuristic-sync {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: #ffffff !important;
    border: none;
    border-radius: 12px;
    padding: 10px 18px;
    font-size: 13px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    box-shadow: 0 4px 14px rgba(16, 185, 129, 0.28);
    transition: all 0.25s ease;
    text-decoration: none !important;
    position: relative;
    overflow: hidden;
  }

  .btn-futuristic-sync::after {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: linear-gradient(60deg, transparent, rgba(255,255,255,0.2), transparent);
    transform: rotate(30deg);
    transition: all 0.6s ease;
    opacity: 0;
  }

  .btn-futuristic-sync:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(16, 185, 129, 0.42);
  }

  .btn-futuristic-sync:hover::after {
    opacity: 1;
    transform: rotate(30deg) translate(20%, 20%);
  }

  .icon-pill-btn, .date-pill-btn {
    background: var(--dash-surface);
    border: 1px solid var(--dash-card-border);
    color: #475569;
    border-radius: 12px;
    min-height: 42px;
    padding: 0 16px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    font-weight: 600;
    box-shadow: var(--dash-shadow-sm);
    transition: all 0.2s ease;
  }

  .icon-pill-btn {
    width: 42px;
    padding: 0;
    justify-content: center;
    cursor: pointer;
  }

  .icon-pill-btn:hover {
    background: #f1f5f9;
    border-color: #cbd5e1;
    color: #1e293b;
    transform: translateY(-1px);
  }

  .date-pill-btn {
    cursor: default;
    background: rgba(255, 255, 255, 0.9);
  }

  /* Filter Periode Bar - Clean Hairline */
  .periode-filter-container {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 10px 16px;
    margin-bottom: 18px;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
  }

  .filter-label-group {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
  }

  .filter-label-group .indicator {
    font-size: 11.5px;
    font-weight: 700;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    display: inline-flex;
    align-items: center;
    gap: 6px;
  }

  .filter-pill-nav {
    display: inline-flex;
    flex-wrap: wrap;
    background: #f1f5f9;
    padding: 3px;
    border-radius: 10px;
    gap: 2px;
  }

  .filter-pill-nav .pill-btn {
    border: none;
    background: transparent;
    color: #475569;
    padding: 6px 13px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.18s ease;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    cursor: pointer;
  }

  .filter-pill-nav .pill-btn:hover {
    color: #0f172a;
    background: rgba(255, 255, 255, 0.65);
  }

  .filter-pill-nav .pill-btn.active {
    background: #ffffff;
    color: #0f172a;
    font-weight: 700;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.08);
  }

  .active-filter-badge {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 9999px;
    padding: 5px 12px;
    font-size: 11.5px;
    color: #334155;
    display: inline-flex;
    align-items: center;
    gap: 6px;
  }

  /* 4 KPI Metric Cards - Minimalist Clean */
  .kpi-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 14px;
    margin-bottom: 18px;
  }

  .kpi-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 18px 18px;
    display: flex;
    align-items: center;
    gap: 14px;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
    min-height: 102px;
    min-width: 0;
    position: relative;
    overflow: hidden;
    transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
  }

  .kpi-card::before {
    display: none;
  }

  .kpi-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px -4px rgba(15, 23, 42, 0.06);
    border-color: #cbd5e1;
  }

  .kpi-card.kpi-clickable {
    cursor: pointer;
    text-decoration: none !important;
    color: inherit;
  }

  .kpi-card.kpi-clickable:hover {
    border-color: #f59e0b;
    box-shadow: 0 10px 22px -6px rgba(245, 158, 11, 0.25);
  }

  .kpi-click-hint {
    margin-top: 6px;
    font-size: 11px;
    font-weight: 700;
    color: #d97706;
    display: inline-flex;
    align-items: center;
    gap: 4px;
  }

  .kpi-icon-box {
    width: 46px;
    height: 46px;
    border-radius: 12px;
    display: grid;
    place-items: center;
    font-size: 18px;
    flex: 0 0 auto;
  }

  .kpi-icon-box.blue {
    background: #eff6ff;
    color: #2563eb;
    border: 1px solid #dbeafe;
  }
  .kpi-icon-box.green {
    background: #ecfdf5;
    color: #059669;
    border: 1px solid #d1fae5;
  }
  .kpi-icon-box.orange {
    background: #fffbeb;
    color: #d97706;
    border: 1px solid #fef3c7;
  }
  .kpi-icon-box.purple {
    background: #f5f3ff;
    color: #6d28d9;
    border: 1px solid #ede9fe;
  }
  .kpi-icon-box.red {
    background: #fff1f2;
    color: #e11d48;
    border: 1px solid #ffe4e6;
  }

  .kpi-info {
    min-width: 0;
    flex: 1;
  }

  .kpi-title {
    font-size: 11px;
    font-weight: 700;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    margin-bottom: 4px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  .kpi-num {
    font-size: clamp(20px, 1.45vw, 24px);
    font-weight: 800;
    line-height: 1.15;
    margin-bottom: 3px;
    color: #0f172a !important;
    letter-spacing: -0.02em;
  }

  .kpi-num.money {
    font-size: clamp(16px, 1.15vw, 20px);
    letter-spacing: -0.03em;
  }

  .kpi-desc {
    font-size: 11.5px;
    color: #64748b;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  /* Clean Panel Cards */
  .panel {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
    margin-bottom: 18px;
    overflow: hidden;
    transition: box-shadow 0.2s ease;
  }

  .panel-body {
    padding: 20px 22px;
  }

  .section-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 14px;
    margin-bottom: 16px;
  }

  .section-head h2 {
    margin: 0;
    font-size: 15.5px;
    font-weight: 800;
    letter-spacing: -0.015em;
    color: #0f172a;
    display: inline-flex;
    align-items: center;
    gap: 8px;
  }

  .section-head h2 span {
    color: #64748b;
    font-size: 12.5px;
    font-weight: 500;
  }

  /* Pipeline Penjualan - Ultra Clean Cards */
  .pipeline-track {
    display: grid;
    grid-template-columns: repeat(8, minmax(112px, 1fr));
    gap: 10px;
    overflow-x: auto;
    padding: 2px 2px 6px;
  }

  .pipeline-node {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 14px 12px 12px;
    text-align: left;
    position: relative;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    min-height: 128px;
    text-decoration: none !important;
    transition: all 0.2s ease;
  }

  .pipeline-node:hover {
    background: #ffffff;
    transform: translateY(-2px);
    box-shadow: 0 8px 18px -4px rgba(15, 23, 42, 0.08);
    border-color: #cbd5e1;
  }

  .pipeline-node-top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 6px;
    margin-bottom: 10px;
  }

  .pipeline-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    flex-shrink: 0;
    margin-top: 4px;
  }

  .pipeline-node h3 {
    margin: 0;
    font-size: 12px;
    font-weight: 700;
    color: #475569;
    line-height: 1.3;
    min-height: 30px;
    display: flex;
    flex-direction: column;
    justify-content: flex-start;
    align-items: flex-start;
    text-align: left;
  }

  .pipeline-node .count-display {
    font-size: 27px;
    font-weight: 800;
    letter-spacing: -0.03em;
    color: #0f172a;
    line-height: 1.1;
    margin-bottom: 10px;
  }

  .pipeline-action-link {
    display: inline-flex;
    align-items: center;
    justify-content: space-between;
    width: 100%;
    padding-top: 8px;
    border-top: 1px solid #e2e8f0;
    font-size: 11px;
    font-weight: 600;
    color: #64748b;
    transition: color 0.15s ease;
  }

  .pipeline-node:hover .pipeline-action-link {
    color: #0f172a;
  }

  /* Subtle dot-only color coding (no loud borders) */
  .p-booking .pipeline-dot { background: #f43f5e; }
  .p-marketing .pipeline-dot { background: #0284c7; }
  .p-admin .pipeline-dot { background: #0891b2; }
  .p-bank .pipeline-dot { background: #10b981; }
  .p-sp3k .pipeline-dot { background: #f59e0b; }
  .p-ppjb .pipeline-dot { background: #ec4899; }
  .p-akad .pipeline-dot { background: #7c3aed; }
  .p-bast .pipeline-dot { background: #3b82f6; }

  .p-booking:hover { border-color: #fda4af; }
  .p-marketing:hover { border-color: #7dd3fc; }
  .p-admin:hover { border-color: #67e8f9; }
  .p-bank:hover { border-color: #6ee7b7; }
  .p-sp3k:hover { border-color: #fcd34d; }
  .p-ppjb:hover { border-color: #f9a8d4; }
  .p-akad:hover { border-color: #c4b5fd; }
  .p-bast:hover { border-color: #93c5fd; }

  /* =========================================================
     COLORFUL EXECUTIVE REDESIGN (Ref 2 + Ref 3 + Ref 4)
     ========================================================= */
  .exec-hero-banner {
    background: linear-gradient(135deg, #ffffff 0%, #f0fdf4 55%, #ecfeff 100%);
    border: 1px solid #bbf7d0;
    border-radius: 20px;
    padding: 20px 24px;
    margin-bottom: 16px;
    box-shadow: 0 10px 28px -8px rgba(16, 185, 129, 0.14);
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 18px;
    flex-wrap: wrap;
    position: relative;
    overflow: hidden;
  }

  .exec-hero-banner::after {
    content: '';
    position: absolute;
    right: -60px;
    top: -60px;
    width: 220px;
    height: 220px;
    background: radial-gradient(circle, rgba(16, 185, 129, 0.14) 0%, transparent 70%);
    pointer-events: none;
  }

  .portal-komersil-luxury .exec-hero-banner {
    background: linear-gradient(135deg, #ffffff 0%, #eff6ff 55%, #fefce8 100%) !important;
    border-color: #bae6fd !important;
    box-shadow: 0 10px 28px -8px rgba(2, 132, 199, 0.14) !important;
  }

  .exec-hero-left {
    display: flex;
    align-items: center;
    gap: 16px;
    min-width: 0;
  }

  .exec-hero-avatar {
    width: 56px;
    height: 56px;
    border-radius: 16px;
    background: linear-gradient(135deg, #059669 0%, #0d9488 100%);
    color: #ffffff;
    display: grid;
    place-items: center;
    font-size: 20px;
    font-weight: 800;
    flex: 0 0 auto;
    box-shadow: 0 8px 20px -4px rgba(5, 150, 105, 0.4);
  }

  .portal-komersil-luxury .exec-hero-avatar {
    background: linear-gradient(135deg, #0284c7 0%, #f59e0b 100%);
    box-shadow: 0 8px 20px -4px rgba(2, 132, 199, 0.35);
  }

  .exec-hero-title {
    margin: 0;
    font-size: 22px;
    font-weight: 800;
    color: #0f172a;
    line-height: 1.25;
  }

  .exec-hero-sub {
    margin: 3px 0 8px;
    font-size: 13px;
    color: #475569;
  }

  .exec-hero-pills {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
  }

  .hero-status-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 11px;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 9999px;
  }

  .hero-status-pill.emerald { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
  .hero-status-pill.blue { background: #dbeafe; color: #1d4ed8; border: 1px solid #bfdbfe; }
  .hero-status-pill.amber { background: #fef3c7; color: #b45309; border: 1px solid #fde68a; }
  .hero-status-pill.violet { background: #ede9fe; color: #6d28d9; border: 1px solid #ddd6fe; }

  .exec-hero-actions {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
    z-index: 1;
  }

  .hero-action-btn {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 9px 15px;
    border-radius: 12px;
    font-size: 12.5px;
    font-weight: 700;
    text-decoration: none !important;
    transition: all 0.2s ease;
  }

  .hero-action-btn.primary {
    background: linear-gradient(135deg, #059669 0%, #10b981 100%);
    color: #ffffff !important;
    box-shadow: 0 6px 16px -4px rgba(16, 185, 129, 0.45);
  }
  .hero-action-btn.primary:hover { transform: translateY(-2px); box-shadow: 0 8px 20px -4px rgba(16, 185, 129, 0.55); }

  .hero-action-btn.soft {
    background: #ffffff;
    color: #1e293b !important;
    border: 1px solid #cbd5e1;
  }
  .hero-action-btn.soft:hover { border-color: #10b981; color: #059669 !important; transform: translateY(-1px); }

  /* Rich KPI Grid (Ref 2 + Ref 3) */
  .rich-kpi-grid {
    display: grid;
    grid-template-columns: 1.25fr 1fr 1fr 1fr;
    gap: 14px;
    margin-bottom: 16px;
  }

  .kpi-rich-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 18px;
    padding: 18px 18px 16px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    gap: 10px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 4px 16px -6px rgba(15, 23, 42, 0.06);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    text-decoration: none !important;
    color: inherit;
    min-width: 0;
  }

  .kpi-rich-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 26px -8px rgba(15, 23, 42, 0.12);
  }

  .kpi-rich-card.hero-emerald {
    background: linear-gradient(145deg, #064e3b 0%, #065f46 55%, #047857 100%) !important;
    border: none !important;
    color: #ffffff !important;
    box-shadow: 0 14px 30px -8px rgba(4, 120, 87, 0.45) !important;
  }

  .kpi-rich-card.accent-amber {
    background: linear-gradient(160deg, #ffffff 0%, #fffbeb 100%) !important;
    border: 1px solid #fde68a !important;
  }
  .kpi-rich-card.accent-indigo {
    background: linear-gradient(160deg, #ffffff 0%, #f5f3ff 100%) !important;
    border: 1px solid #ddd6fe !important;
  }
  .kpi-rich-card.accent-cyan {
    background: linear-gradient(160deg, #ffffff 0%, #ecfeff 100%) !important;
    border: 1px solid #a5f3fc !important;
  }

  .kpi-rich-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 8px;
  }

  .kpi-rich-label {
    font-size: 12px;
    font-weight: 700;
    color: #475569;
    display: flex;
    align-items: center;
    gap: 6px;
  }

  .hero-emerald .kpi-rich-label { color: rgba(255, 255, 255, 0.88) !important; }

  .kpi-pill-badge {
    font-size: 10.5px;
    font-weight: 700;
    padding: 3px 9px;
    border-radius: 9999px;
    white-space: nowrap;
  }

  .kpi-rich-val {
    font-size: clamp(22px, 1.7vw, 28px);
    font-weight: 900;
    letter-spacing: -0.03em;
    line-height: 1.15;
    color: #0f172a;
  }

  .hero-emerald .kpi-rich-val { color: #ffffff !important; }

  .kpi-sub-meta {
    font-size: 11.5px;
    color: #64748b;
  }

  .hero-emerald .kpi-sub-meta { color: rgba(236, 253, 245, 0.8) !important; }

  .kpi-mini-segbar {
    display: flex;
    height: 7px;
    border-radius: 999px;
    overflow: hidden;
    background: rgba(255, 255, 255, 0.16);
    gap: 2px;
  }

  .kpi-mini-list {
    display: flex;
    flex-direction: column;
    gap: 4px;
    margin-top: 2px;
    font-size: 11.5px;
  }

  .kpi-mini-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 6px;
  }

  .dot-ind {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    display: inline-block;
    margin-right: 5px;
  }

  /* Full-Width Progress Strip (Ref 2) */
  .unit-progress-strip {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 18px;
    padding: 18px 22px;
    margin-bottom: 18px;
    box-shadow: 0 4px 16px -6px rgba(15, 23, 42, 0.05);
  }

  .strip-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 14px;
  }

  .strip-grid {
    display: grid;
    grid-template-columns: 1.55fr 1fr;
    gap: 24px;
    align-items: center;
  }

  .strip-stats-row {
    display: flex;
    align-items: baseline;
    gap: 22px;
    flex-wrap: wrap;
    margin-bottom: 10px;
  }

  .strip-stat-num {
    font-size: 24px;
    font-weight: 900;
    color: #0f172a;
    line-height: 1.1;
  }

  .strip-stat-lbl {
    font-size: 11.5px;
    font-weight: 600;
    color: #64748b;
    display: flex;
    align-items: center;
    gap: 5px;
    margin-top: 2px;
  }

  .strip-stacked-bar {
    height: 11px;
    border-radius: 999px;
    background: #f1f5f9;
    overflow: hidden;
    display: flex;
    gap: 2px;
  }

  .strip-stock-cards {
    display: flex;
    flex-direction: column;
    gap: 8px;
  }

  .strip-proj-row {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 12px;
  }

  /* Bento 3-Col Charts + Action Queue (Ref 2) */
  .bento-3col {
    display: grid;
    grid-template-columns: 1fr 1fr 1.05fr;
    gap: 16px;
    margin-bottom: 18px;
  }

  .bento-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 18px;
    padding: 18px 20px;
    box-shadow: 0 4px 18px -6px rgba(15, 23, 42, 0.06);
    display: flex;
    flex-direction: column;
    min-width: 0;
  }

  .action-queue-list {
    display: flex;
    flex-direction: column;
    gap: 9px;
    margin-top: 4px;
  }

  .action-queue-item {
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 10px 12px;
    border-radius: 12px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    transition: all 0.2s ease;
  }

  .action-queue-item:hover {
    background: #ffffff;
    border-color: #cbd5e1;
    transform: translateX(3px);
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.05);
  }

  .aq-icon {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    display: grid;
    place-items: center;
    font-size: 14px;
    flex: 0 0 auto;
  }
  .aq-rose { background: #ffe4e6; color: #e11d48; }
  .aq-blue { background: #dbeafe; color: #2563eb; }
  .aq-cyan { background: #cffafe; color: #0891b2; }
  .aq-emerald { background: #d1fae5; color: #059669; }
  .aq-amber { background: #fef3c7; color: #d97706; }

  .aq-btn {
    padding: 5px 12px;
    border-radius: 8px;
    font-size: 11px;
    font-weight: 700;
    background: #059669;
    color: #ffffff !important;
    text-decoration: none !important;
    white-space: nowrap;
    transition: background 0.15s ease;
  }
  .aq-btn:hover { background: #047857; }

  /* Bento Row 2: Glowing Multi-Line Wave Chart (Ref 4) + Quick Actions & Donut (Ref 3) */
  .bento-wave-row {
    display: grid;
    grid-template-columns: 1.6fr 1fr;
    gap: 16px;
    margin-bottom: 18px;
  }

  .wave-dark-card {
    background: linear-gradient(145deg, #0f172a 0%, #1e293b 55%, #172554 100%) !important;
    border: 1px solid rgba(56, 189, 248, 0.22) !important;
    border-radius: 20px;
    padding: 20px 22px;
    color: #f8fafc !important;
    box-shadow: 0 18px 36px -12px rgba(15, 23, 42, 0.55) !important;
    display: flex;
    flex-direction: column;
    min-width: 0;
  }

  .wave-legend-pills {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-bottom: 12px;
  }

  .wave-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 10px;
    border-radius: 9999px;
    background: rgba(255, 255, 255, 0.07);
    border: 1px solid rgba(255, 255, 255, 0.12);
    font-size: 11px;
    font-weight: 700;
    color: #e2e8f0;
  }

  /* Quick Actions Colorful Tiles (Ref 3) */
  .quick-actions-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 10px;
    margin-bottom: 16px;
  }

  .qa-tile {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    gap: 8px;
    padding: 14px 8px;
    border-radius: 14px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    text-decoration: none !important;
    transition: all 0.2s ease;
  }

  .qa-tile:hover {
    background: #ffffff;
    transform: translateY(-3px);
    box-shadow: 0 10px 20px -6px rgba(15, 23, 42, 0.1);
    border-color: #cbd5e1;
  }

  .qa-tile-icon {
    width: 40px;
    height: 40px;
    border-radius: 12px;
    display: grid;
    place-items: center;
    font-size: 16px;
    color: #ffffff;
    box-shadow: 0 6px 14px -4px rgba(0, 0, 0, 0.2);
  }

  .qa-tile span {
    font-size: 11.5px;
    font-weight: 700;
    color: #1e293b;
    line-height: 1.25;
  }

  /* Colorful Pipeline Top Accents */
  .pipeline-node {
    border-top: 3px solid transparent;
  }
  .p-booking { border-top-color: #f43f5e; background: linear-gradient(180deg, #fff1f2 0%, #ffffff 42%); }
  .p-marketing { border-top-color: #0284c7; background: linear-gradient(180deg, #f0f9ff 0%, #ffffff 42%); }
  .p-admin { border-top-color: #0891b2; background: linear-gradient(180deg, #ecfeff 0%, #ffffff 42%); }
  .p-bank { border-top-color: #10b981; background: linear-gradient(180deg, #ecfdf5 0%, #ffffff 42%); }
  .p-sp3k { border-top-color: #f59e0b; background: linear-gradient(180deg, #fffbeb 0%, #ffffff 42%); }
  .p-ppjb { border-top-color: #ec4899; background: linear-gradient(180deg, #fdf2f8 0%, #ffffff 42%); }
  .p-akad { border-top-color: #7c3aed; background: linear-gradient(180deg, #f5f3ff 0%, #ffffff 42%); }
  .p-bast { border-top-color: #3b82f6; background: linear-gradient(180deg, #eff6ff 0%, #ffffff 42%); }

  /* Bank Grid Split */
  .bank-analytics-grid {
    display: grid;
    grid-template-columns: 1fr 1.35fr;
    gap: 18px;
    align-items: center;
  }

  @media (max-width: 1300px) {
    .rich-kpi-grid { grid-template-columns: repeat(2, 1fr); }
    .bento-3col { grid-template-columns: 1fr 1fr; }
    .bento-wave-row { grid-template-columns: 1fr; }
    .strip-grid { grid-template-columns: 1fr; }
  }

  @media (max-width: 900px) {
    .bento-3col { grid-template-columns: 1fr; }
    .bank-analytics-grid { grid-template-columns: 1fr; }
  }

  @media (max-width: 640px) {
    .rich-kpi-grid { grid-template-columns: 1fr; }
    .quick-actions-grid { grid-template-columns: repeat(2, 1fr); }
  }

  /* Dark Mode Compatibility for New Executive Cards */
  body.dark-mode .exec-hero-banner {
    background: linear-gradient(135deg, #0f172a 0%, #111827 60%, #064e3b 100%) !important;
    border-color: #1f2937 !important;
  }
  body.dark-mode .exec-hero-title,
  body.dark-mode .strip-stat-num,
  body.dark-mode .kpi-rich-val,
  body.dark-mode .qa-tile span {
    color: #f8fafc !important;
  }
  body.dark-mode .exec-hero-sub,
  body.dark-mode .kpi-rich-label,
  body.dark-mode .kpi-sub-meta {
    color: #94a3b8 !important;
  }
  body.dark-mode .kpi-rich-card:not(.hero-emerald),
  body.dark-mode .unit-progress-strip,
  body.dark-mode .bento-card,
  body.dark-mode .qa-tile,
  body.dark-mode .action-queue-item,
  body.dark-mode .hero-action-btn.soft {
    background: #111827 !important;
    border-color: #1f2937 !important;
    color: #e2e8f0 !important;
  }
  body.dark-mode .p-booking,
  body.dark-mode .p-marketing,
  body.dark-mode .p-admin,
  body.dark-mode .p-bank,
  body.dark-mode .p-sp3k,
  body.dark-mode .p-ppjb,
  body.dark-mode .p-akad,
  body.dark-mode .p-bast {
    background: #111827 !important;
  }

  /* Modern Projects Table */
  .projects-table-wrap {
    overflow-x: auto;
    border-radius: var(--dash-radius-md);
    border: 1px solid #e2e8f0;
  }

  .projects-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    min-width: 880px;
  }

  .projects-table th {
    padding: 13px 12px;
    background: #f8fafc;
    color: #475569;
    font-size: 11.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    border-bottom: 1px solid #e2e8f0;
    text-align: center;
  }

  .projects-table th:first-child {
    text-align: left;
    padding-left: 18px;
  }

  .projects-table td {
    padding: 14px 12px;
    border-bottom: 1px solid #f1f5f9;
    text-align: center;
    vertical-align: middle;
    font-size: 13px;
    background: #ffffff;
    transition: background 0.15s ease;
  }

  .projects-table tr:hover td {
    background: #f8fafc;
  }

  .projects-table td:first-child {
    text-align: left;
    padding-left: 18px;
  }

  .project-item-group {
    display: flex;
    align-items: center;
    gap: 12px;
  }

  .project-avatar-badge {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    background: #f1f5f9;
    color: #334155;
    display: grid;
    place-items: center;
    font-size: 14px;
    flex: 0 0 auto;
    border: 1px solid #e2e8f0;
  }

  .project-name-text {
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 2px;
    font-size: 13.5px;
  }

  .project-tag-pill {
    display: inline-flex;
    padding: 1px 6px;
    border-radius: 5px;
    background: #f1f5f9;
    color: #475569;
    font-size: 10.5px;
    font-weight: 700;
    margin-right: 6px;
  }

  .table-metric-badge {
    font-weight: 700;
    font-size: 14px;
    color: #334155 !important;
    transition: color 0.15s ease;
    display: inline-block;
  }

  .table-metric-badge:hover {
    color: #2563eb !important;
  }

  .projects-table tr.table-total td {
    background: #f8fafc !important;
    font-weight: 900;
    color: #0f172a;
    border-top: 2px solid #cbd5e1;
    font-size: 13.5px;
  }

  /* Resume Proyek Modern Tabs & Cards */
  .resume-tab-btn {
    padding: 8px 18px;
    font-size: 12px;
    font-weight: 700;
    border: 1px solid #e2e8f0;
    background: #ffffff;
    color: #475569;
    border-radius: 9999px;
    cursor: pointer;
    transition: all 0.2s ease;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.03);
  }

  .resume-tab-btn:hover {
    background: #f1f5f9;
    color: #1e293b;
    border-color: #cbd5e1;
  }

  .resume-tab-btn.active {
    background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%);
    border-color: transparent;
    color: #ffffff;
    box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
  }

  .resume-kpi-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 14px;
    margin-bottom: 18px;
  }

  .resume-kpi-box {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: var(--dash-radius-md);
    padding: 16px;
    transition: all 0.2s ease;
    position: relative;
    overflow: hidden;
  }

  .resume-kpi-box:hover {
    transform: translateY(-2px);
    box-shadow: var(--dash-shadow-sm);
  }

  .resume-proc-grid {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 12px;
  }

  .resume-proc-card {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 14px 12px;
    text-align: center;
    transition: all 0.2s ease;
  }

  .resume-proc-card:hover {
    background: #ffffff;
    border-color: #cbd5e1;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.04);
  }

  /* Bottom Grid 2 Columns */
  .bottom-grid-2col {
    display: grid;
    grid-template-columns: 1.4fr 1fr;
    gap: 18px;
    margin-bottom: 22px;
  }

  .chart-canvas-box {
    height: 320px;
    position: relative;
  }

  /* Leaderboard Marketing & Bank Lists */
  .marketing-list, .bank-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
    max-height: 350px;
    overflow-y: auto;
    padding-right: 4px;
  }

  .marketing-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 14px;
    background: #f8fafc;
    border: 1px solid #f1f5f9;
    border-radius: 12px;
    transition: all 0.2s ease;
    text-decoration: none !important;
    color: inherit;
  }

  .marketing-item:hover {
    background: #ffffff;
    border-color: #cbd5e1;
    transform: translateX(4px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
  }

  .rank-badge {
    width: 26px;
    height: 26px;
    border-radius: 50%;
    background: #e2e8f0;
    color: #475569;
    display: grid;
    place-items: center;
    font-size: 11px;
    font-weight: 800;
  }

  .rank-badge.top-1 { background: #fef08a; color: #854d0e; }
  .rank-badge.top-2 { background: #e2e8f0; color: #334155; }
  .rank-badge.top-3 { background: #fed7aa; color: #9a3412; }

  .user-avatar-initials {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: linear-gradient(135deg, #c7d2fe 0%, #a5b4fc 100%);
    color: #3730a3;
    display: grid;
    place-items: center;
    font-weight: 800;
    font-size: 13px;
    flex: 0 0 auto;
  }

  .bank-item-row {
    display: grid;
    grid-template-columns: 28px 1fr 90px 60px;
    align-items: center;
    gap: 12px;
    padding: 10px 14px;
    background: #f8fafc;
    border: 1px solid #f1f5f9;
    border-radius: 12px;
    transition: all 0.2s ease;
  }

  .bank-item-row:hover {
    background: #ffffff;
    border-color: #cbd5e1;
    transform: translateX(4px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
  }

  /* Table Sumber Matrix (YoY 2026 vs 2025) */
  .table-sumber-matrix {
    width: 100%;
    font-size: 12px;
    border-collapse: collapse;
  }

  .table-sumber-matrix th {
    background: #f8fafc;
    padding: 10px 8px;
    font-weight: 700;
    font-size: 11px;
    color: #475569;
    border: 1px solid #e2e8f0;
    text-align: center;
    white-space: nowrap;
  }

  .table-sumber-matrix td {
    padding: 9px 8px;
    border: 1px solid #e2e8f0;
    text-align: center;
    color: #334155;
    background: #ffffff;
  }

  .table-sumber-matrix tr:hover td {
    background: #f8fafc;
  }

  .table-sumber-matrix .total-row td {
    background: #eff6ff !important;
    font-weight: 800;
    border-top: 2px solid #bfdbfe;
  }

  /* Responsiveness */
  @media (max-width: 1300px) {
    .kpi-grid { grid-template-columns: repeat(3, 1fr); }
    .bottom-grid-2col { grid-template-columns: 1fr; }
  }

  @media (max-width: 992px) {
    .kpi-grid { grid-template-columns: repeat(2, 1fr); }
    .resume-kpi-grid { grid-template-columns: repeat(2, 1fr); }
    .resume-proc-grid { grid-template-columns: repeat(2, 1fr); }
  }

  @media (max-width: 640px) {
    .dashboard-shell { padding: 14px; }
    .topbar { flex-direction: column; align-items: flex-start; }
    .kpi-grid { grid-template-columns: 1fr; }
    .resume-kpi-grid { grid-template-columns: 1fr; }
    .resume-proc-grid { grid-template-columns: 1fr; }
    .panel-body { padding: 16px; }
  }

  /* Dark Mode Ultra-Clean High-Tech */
  body.dark-mode .dashboard-shell {
    background: #090d16;
    color: #e2e8f0;
  }

  body.dark-mode .panel,
  body.dark-mode .kpi-card,
  body.dark-mode .periode-filter-container,
  body.dark-mode .pipeline-node,
  body.dark-mode .resume-kpi-box,
  body.dark-mode .marketing-item,
  body.dark-mode .bank-item-row {
    background: #111827 !important;
    border-color: #1f2937 !important;
    color: #e2e8f0 !important;
  }

  body.dark-mode .title-hub h1,
  body.dark-mode .kpi-num,
  body.dark-mode .project-name-text,
  body.dark-mode .pipeline-node h3,
  body.dark-mode .pipeline-node .count-display,
  body.dark-mode .section-head h2 {
    color: #f1f5f9 !important;
  }

  body.dark-mode .pipeline-action-link {
    border-top-color: #1f2937 !important;
    color: #94a3b8 !important;
  }

  body.dark-mode .pipeline-node:hover .pipeline-action-link {
    color: #f8fafc !important;
  }

  body.dark-mode .projects-table th {
    background: #0f172a !important;
    color: #94a3b8 !important;
    border-color: #1f2937 !important;
  }

  body.dark-mode .projects-table td {
    background: #111827 !important;
    border-color: #1f2937 !important;
    color: #cbd5e1 !important;
  }

  body.dark-mode .projects-table tr.table-total td {
    background: #1e293b !important;
    color: #f1f5f9 !important;
  }

  body.dark-mode .resume-proc-card {
    background: #0f172a !important;
    border-color: #1f2937 !important;
    color: #e2e8f0 !important;
  }

  body.dark-mode .table-sumber-matrix th {
    background: #0f172a !important;
    border-color: #1f2937 !important;
    color: #94a3b8 !important;
  }

  body.dark-mode .table-sumber-matrix td {
    background: #111827 !important;
    border-color: #1f2937 !important;
    color: #e2e8f0 !important;
  }

  body.dark-mode .table-sumber-matrix .total-row td {
    background: #1e1b4b !important;
  }

  body.dark-mode .filter-pill-nav {
    background: #1e293b;
  }

  body.dark-mode .filter-pill-nav .pill-btn {
    color: #94a3b8;
  }

  body.dark-mode .filter-pill-nav .pill-btn.active {
    background: #334155;
    color: #60a5fa;
  }

  /* ========================================================
     PREMIUM SOFT-BRIGHT THEME (PORTAL KOMERSIL)
     Cerah, Soft, Bersih, dan Sangat Jelas
     ======================================================== */
  .portal-komersil-luxury {
    background: radial-gradient(circle at 10% 8%, rgba(2, 132, 199, 0.05) 0%, transparent 45%),
                radial-gradient(circle at 90% 92%, rgba(217, 119, 6, 0.04) 0%, transparent 45%),
                linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%) !important;
    color: #1e293b !important;
  }

  .portal-komersil-luxury .topbar .greeting-badge {
    background: linear-gradient(135deg, #fef3c7, #fef9c3) !important;
    border: 1px solid #fde68a !important;
    color: #b45309 !important;
    font-weight: 800 !important;
    letter-spacing: 0.08em !important;
    box-shadow: 0 2px 6px rgba(245, 158, 11, 0.12) !important;
  }

  .portal-komersil-luxury .topbar h1 {
    color: #0f172a !important;
    text-shadow: none !important;
  }

  .portal-komersil-luxury .topbar p {
    color: #64748b !important;
  }

  /* Soft-Bright Stat KPI Cards */
  .portal-komersil-luxury .kpi-card {
    background: #ffffff !important;
    border: 1px solid #e2e8f0 !important;
    border-top: 3px solid #0284c7 !important;
    box-shadow: 0 4px 16px -2px rgba(15, 23, 42, 0.05) !important;
  }

  .portal-komersil-luxury .kpi-card.kpi-blue { border-top-color: #2563eb !important; }
  .portal-komersil-luxury .kpi-card.kpi-green { border-top-color: #10b981 !important; }
  .portal-komersil-luxury .kpi-card.kpi-orange { border-top-color: #f59e0b !important; }
  .portal-komersil-luxury .kpi-card.kpi-purple { border-top-color: #7c3aed !important; }

  .portal-komersil-luxury .kpi-title {
    color: #64748b !important;
    font-size: 12px !important;
    letter-spacing: 0.04em !important;
  }

  .portal-komersil-luxury .kpi-desc {
    color: #475569 !important;
  }

  /* Soft-Bright Panels (Pipeline & Tables) */
  .portal-komersil-luxury .panel {
    background: #ffffff !important;
    border: 1px solid #e2e8f0 !important;
    box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.06) !important;
    border-radius: 16px !important;
  }

  .portal-komersil-luxury .panel h2 {
    color: #0f172a !important;
  }

  .portal-komersil-luxury .panel h2 span {
    color: #64748b !important;
  }

  .portal-komersil-luxury .pipeline-node {
    background: #f8fafc !important;
    border: 1px solid #e2e8f0 !important;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04) !important;
  }

  .portal-komersil-luxury .pipeline-node:hover {
    background: #ffffff !important;
    border-color: #0284c7 !important;
    box-shadow: 0 6px 16px rgba(2, 132, 199, 0.12) !important;
  }

  .portal-komersil-luxury .pipeline-node h3 {
    color: #334155 !important;
  }

  .portal-komersil-luxury .pipeline-node .count-display {
    color: #0f172a !important;
  }

  .portal-komersil-luxury .projects-table th {
    background: #f1f5f9 !important;
    color: #334155 !important;
    border-color: #e2e8f0 !important;
    font-weight: 700 !important;
  }

  .portal-komersil-luxury .projects-table td {
    background: #ffffff !important;
    color: #1e293b !important;
    border-color: #f1f5f9 !important;
  }

  .portal-komersil-luxury .projects-table tr.table-total td {
    background: #e2e8f0 !important;
    color: #0f172a !important;
    font-weight: 800 !important;
  }

  .portal-komersil-luxury .project-name-text {
    color: #0f172a !important;
  }

  .portal-komersil-luxury .periode-filter-container {
    background: #ffffff !important;
    border: 1px solid #e2e8f0 !important;
    box-shadow: 0 4px 16px -2px rgba(15, 23, 42, 0.05) !important;
  }

  .portal-komersil-luxury .filter-pill-nav {
    background: #f1f5f9 !important;
    border: 1px solid #e2e8f0 !important;
  }

  .portal-komersil-luxury .filter-pill-nav .pill-btn {
    color: #64748b !important;
  }

  .portal-komersil-luxury .filter-pill-nav .pill-btn:hover {
    color: #0f172a !important;
    background: rgba(0, 0, 0, 0.04) !important;
  }

  .portal-komersil-luxury .filter-pill-nav .pill-btn.active {
    background: #0284c7 !important;
    color: #ffffff !important;
    box-shadow: 0 2px 8px rgba(2, 132, 199, 0.3) !important;
  }

  .portal-komersil-luxury .icon-pill-btn,
  .portal-komersil-luxury .date-pill-btn {
    background: #ffffff !important;
    border-color: #cbd5e1 !important;
    color: #334155 !important;
  }

  .portal-komersil-luxury .icon-pill-btn:hover,
  .portal-komersil-luxury .date-pill-btn:hover {
    background: #f8fafc !important;
    border-color: #0284c7 !important;
    color: #0284c7 !important;
  }

  .portal-komersil-luxury .marketing-item,
  .portal-komersil-luxury .bank-item-row,
  .portal-komersil-luxury .resume-kpi-box {
    background: #f8fafc !important;
    border-color: #e2e8f0 !important;
    color: #1e293b !important;
  }

  .portal-komersil-luxury .table-sumber-matrix th {
    background: #f1f5f9 !important;
    color: #334155 !important;
    border-color: #e2e8f0 !important;
  }

  .portal-komersil-luxury .table-sumber-matrix td {
    background: #ffffff !important;
    color: #1e293b !important;
    border-color: #f1f5f9 !important;
  }

  .portal-komersil-luxury .table-sumber-matrix .total-row td {
    background: #f8fafc !important;
    color: #0f172a !important;
    font-weight: 800 !important;
  }

  .portal-komersil-luxury .resume-proc-card {
    background: #ffffff !important;
    border-color: #e2e8f0 !important;
    color: #1e293b !important;
  }
</style>

<div class="content-wrapper">
  <main class="dashboard-shell {{ ($current_app_type ?? session('app_type', 'subsidi')) === 'komersil' ? 'portal-komersil-luxury' : '' }}">
    <div class="dashboard-wrap">

      @php
        $isKomersilPortal = ($current_app_type ?? session('app_type', 'subsidi')) === 'komersil';
        $isMarketingDashboard = !empty($marketingScope);
        $scopeMode = $marketingScope['mode'] ?? null;
        $isAdminBerkasMode = $scopeMode === 'admin_berkas';
        $scopeCol = $marketingScope['column'] ?? null;
        $scopeId = ($isMarketingDashboard && $scopeCol) ? (int) ($marketingScope['id'] ?? 0) : null;
        $scopeParams = ($isMarketingDashboard && $scopeCol) ? [$scopeCol => $scopeId] : [];
        $userDisplayName = $isMarketingDashboard ? ($marketingScope['nama'] ?? ($username ?? 'User')) : ($username ?? 'Admin');
        $userInitials = strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $userDisplayName), 0, 2) ?: 'AD');
        $bookingDetailParams = ['periode' => $summaryMetrics['periode_filter'] ?? 'bulan_ini'];
        if (($summaryMetrics['periode_filter'] ?? '') === 'pilih_bulan') {
            $bookingDetailParams['bulan'] = $summaryMetrics['filter_bulan'] ?? Carbon\Carbon::now()->month;
            $bookingDetailParams['tahun'] = $summaryMetrics['filter_tahun'] ?? Carbon\Carbon::now()->year;
        } elseif (($summaryMetrics['periode_filter'] ?? '') === 'custom') {
            $bookingDetailParams['start_date'] = $summaryMetrics['custom_start'] ?? '';
            $bookingDetailParams['end_date'] = $summaryMetrics['custom_end'] ?? '';
        }
        $pctTerjualTotal = $unitProgressSummary['pct_terjual'] ?? (!empty($summaryMetrics['total_unit']) ? round((($summaryMetrics['unit_terjual'] ?? 0) / $summaryMetrics['total_unit']) * 100, 1) : 0);
        $pctProsesTotal = $unitProgressSummary['pct_proses'] ?? 0;
        $pctReadyTotal = $unitProgressSummary['pct_ready'] ?? 0;
        $bookingGrowth = $bookingVsAkadChart['growth_pct'] ?? 0;
      @endphp

      <!-- COLORFUL EXECUTIVE HERO BANNER (Ref 3 Style) -->
      <header class="exec-hero-banner">
        <div class="exec-hero-left">
          <div class="exec-hero-avatar">{{ $userInitials }}</div>
          <div style="min-width:0">
            <h1 class="exec-hero-title">Selamat Datang, {{ $userDisplayName }}</h1>
            <p class="exec-hero-sub">
              @if($isAdminBerkasMode)
                Dashboard pemberkasan &amp; konsumen yang dikelola <strong>{{ $marketingScope['nama'] ?? $userDisplayName }}</strong> ({{ $isKomersilPortal ? 'Portal Komersil' : 'Portal Subsidi' }}) &middot; <strong>{{ $summaryMetrics['label_periode'] ?? 'Bulan Ini' }}</strong>
              @elseif($isMarketingDashboard)
                Dashboard kinerja &amp; konsumen pribadi <strong>{{ $marketingScope['nama'] ?? $userDisplayName }}</strong> ({{ $isKomersilPortal ? 'Portal Komersil' : 'Portal Subsidi' }}) &middot; <strong>{{ $summaryMetrics['label_periode'] ?? 'Bulan Ini' }}</strong>
              @else
                Ringkasan penjualan, pipeline &amp; stok unit <strong>{{ $isKomersilPortal ? 'Perumahan Komersil' : 'Perumahan Subsidi' }}</strong> &middot; <strong>{{ $summaryMetrics['label_periode'] ?? 'Bulan Ini' }}</strong>
              @endif
            </p>
            <div class="exec-hero-pills">
              <span class="hero-status-pill {{ $isKomersilPortal ? 'blue' : 'emerald' }}">
                <span class="pulse-dot" style="background:{{ $isKomersilPortal ? '#0284c7' : '#10b981' }}"></span>
                {{ $isMarketingDashboard ? ($marketingScope['badge'] ?? 'PERSONAL') : ($isKomersilPortal ? 'PORTAL KOMERSIL' : 'PORTAL SUBSIDI') }}
              </span>
              @if($isMarketingDashboard)
                <span class="hero-status-pill violet">
                  <i class="fa-solid fa-users"></i> {{ $marketingPerformance['total_konsumen_all'] ?? 0 }} {{ $isAdminBerkasMode ? 'Total Berkas Dikelola' : 'Total Konsumen Saya' }}
                </span>
              @else
                <span class="hero-status-pill violet">
                  <i class="fa-solid fa-city"></i> {{ $summaryMetrics['jumlah_project'] ?? 0 }} Perumahan Aktif
                </span>
              @endif
              <span class="hero-status-pill amber">
                <i class="fa-regular fa-calendar-days"></i> {{ Carbon\Carbon::now('Asia/Jakarta')->translatedFormat('d F Y') }}
              </span>
            </div>
          </div>
        </div>

        <div class="exec-hero-actions">
          <a href="{{ route('siteplan-penjualan.index') }}" class="hero-action-btn soft">
            <i class="fa-solid fa-map-location-dot text-primary"></i> Buka Siteplan
          </a>
          <a href="{{ $isKomersilPortal ? route('booking.komersil') : route('booking.subsidi') }}" target="_blank" class="hero-action-btn primary">
            <i class="fa-solid fa-plus-circle"></i> Input Booking Baru
          </a>
        </div>
      </header>

      <!-- FILTER PERIODE BAR -->
      <section class="periode-filter-container">
        <div class="filter-label-group">
          <span class="indicator"><i class="fa-solid fa-sliders text-primary"></i> Filter Periode:</span>
          
          <nav class="filter-pill-nav">
            <a href="{{ route('beranda.index', ['periode' => 'bulan_ini']) }}" class="pill-btn {{ ($summaryMetrics['periode_filter'] ?? 'bulan_ini') === 'bulan_ini' ? 'active' : '' }}">
              Bulan Ini
            </a>
            <a href="{{ route('beranda.index', ['periode' => 'bulan_kemarin']) }}" class="pill-btn {{ ($summaryMetrics['periode_filter'] ?? '') === 'bulan_kemarin' ? 'active' : '' }}">
              Bulan Kemarin
            </a>
            <button type="button" class="pill-btn {{ ($summaryMetrics['periode_filter'] ?? '') === 'pilih_bulan' ? 'active' : '' }}" data-toggle="collapse" data-target="#collapsePilihBulan">
              <i class="fa-regular fa-calendar"></i> Pilih Bulan <i class="fa-solid fa-angle-down ml-1"></i>
            </button>
            <button type="button" class="pill-btn {{ ($summaryMetrics['periode_filter'] ?? '') === 'custom' ? 'active' : '' }}" data-toggle="collapse" data-target="#collapseCustomTanggal">
              <i class="fa-regular fa-calendar-days"></i> Custom Tanggal <i class="fa-solid fa-angle-down ml-1"></i>
            </button>
            <a href="{{ route('beranda.index', ['periode' => 'semua']) }}" class="pill-btn {{ ($summaryMetrics['periode_filter'] ?? '') === 'semua' ? 'active' : '' }}">
              Semua Waktu
            </a>
          </nav>
        </div>

        <div>
          <span class="active-filter-badge">
            <i class="fa-solid fa-clock-rotate-left"></i> Aktif: <strong>{{ $summaryMetrics['label_periode'] ?? 'Bulan Ini' }}</strong>
          </span>
        </div>
      </section>

      <!-- Collapse: Pilih Bulan & Tahun -->
      <div class="collapse {{ ($summaryMetrics['periode_filter'] ?? '') === 'pilih_bulan' ? 'show' : '' }} mb-3" id="collapsePilihBulan">
        <div class="panel p-3" style="margin-bottom:0">
          <form action="{{ route('beranda.index') }}" method="GET" class="form-inline d-flex flex-wrap align-items-center gap-2">
            <input type="hidden" name="periode" value="pilih_bulan">
            <label class="mr-2 font-weight-bold text-sm text-secondary">Bulan:</label>
            <select name="bulan" class="form-control form-control-sm mr-3" style="width:140px;border-radius:8px">
              @foreach($availableMonths as $num => $nama)
                <option value="{{ $num }}" {{ ($summaryMetrics['filter_bulan'] ?? Carbon\Carbon::now()->month) == $num ? 'selected' : '' }}>
                  {{ $nama }}
                </option>
              @endforeach
            </select>

            <label class="mr-2 font-weight-bold text-sm text-secondary">Tahun:</label>
            <select name="tahun" class="form-control form-control-sm mr-3" style="width:110px;border-radius:8px">
              @foreach($availableYears as $year)
                <option value="{{ $year }}" {{ ($summaryMetrics['filter_tahun'] ?? Carbon\Carbon::now()->year) == $year ? 'selected' : '' }}>
                  {{ $year }}
                </option>
              @endforeach
            </select>

            <button type="submit" class="btn btn-sm btn-primary px-3" style="border-radius:8px">
              <i class="fa-solid fa-magnifying-glass mr-1"></i> Terapkan
            </button>
          </form>
        </div>
      </div>

      <!-- Collapse: Custom Rentang Tanggal -->
      <div class="collapse {{ ($summaryMetrics['periode_filter'] ?? '') === 'custom' ? 'show' : '' }} mb-3" id="collapseCustomTanggal">
        <div class="panel p-3" style="margin-bottom:0">
          <form action="{{ route('beranda.index') }}" method="GET" class="form-inline d-flex flex-wrap align-items-center gap-2">
            <input type="hidden" name="periode" value="custom">
            <label class="mr-2 font-weight-bold text-sm text-secondary">Dari Tanggal:</label>
            <input type="date" name="start_date" value="{{ $summaryMetrics['custom_start'] ?? Carbon\Carbon::now()->startOfMonth()->toDateString() }}" class="form-control form-control-sm mr-3" style="border-radius:8px" required>

            <label class="mr-2 font-weight-bold text-sm text-secondary">Sampai Tanggal:</label>
            <input type="date" name="end_date" value="{{ $summaryMetrics['custom_end'] ?? Carbon\Carbon::now()->endOfMonth()->toDateString() }}" class="form-control form-control-sm mr-3" style="border-radius:8px" required>

            <button type="submit" class="btn btn-sm btn-primary px-3" style="border-radius:8px">
              <i class="fa-solid fa-magnifying-glass mr-1"></i> Terapkan
            </button>
          </form>
        </div>
      </div>

      @if($isMarketingDashboard)
        <!-- 4 PERSONAL MARKETING PERFORMANCE KPI CARDS -->
        <section class="rich-kpi-grid">
          <!-- Card 1: Total Konsumen Saya (All Time + Sparkline 6 Bln) -->
          <article class="kpi-rich-card hero-emerald">
            <div class="kpi-rich-top">
              <span class="kpi-rich-label"><i class="fa-solid fa-users"></i> Total Konsumen Saya</span>
              <span class="kpi-pill-badge" style="background:rgba(255,255,255,0.16);color:#ecfdf5">
                {{ $bookingGrowth >= 0 ? '↗ +' : '↘ ' }}{{ $bookingGrowth }}% vs bln lalu
              </span>
            </div>

            <div style="display:flex;align-items:flex-end;justify-content:space-between;gap:12px">
              <div>
                <div class="kpi-rich-val">{{ $marketingPerformance['total_konsumen_all'] ?? 0 }} <small style="font-size:13px;font-weight:700;opacity:0.85">Konsumen</small></div>
                <div class="kpi-sub-meta">Terverifikasi Total: <strong>{{ $marketingPerformance['total_verif_all'] ?? 0 }} Org</strong></div>
              </div>
              <div style="width:125px;height:48px;flex:0 0 auto">
                <canvas id="sparklineBooking"></canvas>
              </div>
            </div>

            <div>
              <div class="kpi-mini-segbar">
                <div style="width:{{ max(8, $marketingPerformance['pct_akad_all'] ?? 0) }}%;background:#34d399;border-radius:999px" title="Sudah Akad"></div>
                <div style="width:{{ max(6, $marketingPerformance['pct_proses_all'] ?? 0) }}%;background:#fbbf24;border-radius:999px" title="Sedang Proses"></div>
                <div style="width:{{ max(4, $marketingPerformance['pct_belum_verif_all'] ?? 0) }}%;background:#f87171;border-radius:999px" title="Belum Verifikasi"></div>
              </div>
              <div class="kpi-mini-row" style="margin-top:6px;font-size:10.5px;color:rgba(236,253,245,0.9)">
                <span><span class="dot-ind" style="background:#34d399"></span>Akad {{ $marketingPerformance['sudah_akad_all'] ?? 0 }}</span>
                <span><span class="dot-ind" style="background:#fbbf24"></span>Proses {{ $marketingPerformance['sedang_proses_all'] ?? 0 }}</span>
                <span><span class="dot-ind" style="background:#f87171"></span>Hold {{ $marketingPerformance['belum_verif_all'] ?? 0 }}</span>
              </div>
            </div>
          </article>

          <!-- Card 2: Booking Terverifikasi Saya (Periode Filter) -->
          <a href="{{ route('beranda.detail-booking-terverifikasi', $bookingDetailParams) }}" class="kpi-rich-card accent-amber kpi-clickable" title="Klik untuk melihat data konsumen Anda & download">
            <div class="kpi-rich-top">
              <span class="kpi-rich-label"><i class="fa-solid fa-receipt text-warning"></i> Booking Saya</span>
              <span class="kpi-pill-badge" style="background:#fef3c7;color:#b45309">Sesuai Filter</span>
            </div>
            <div>
              <div class="kpi-rich-val" style="color:#b45309">{{ $marketingPerformance['total_verif_periode'] ?? 0 }} <small style="font-size:13px;font-weight:700;color:#92400e">Konsumen</small></div>
              <div class="kpi-sub-meta">{{ $summaryMetrics['label_periode'] ?? 'Bulan Ini' }}</div>
            </div>
            <div style="margin-top:2px">
              <div style="height:6px;background:#fef3c7;border-radius:999px;overflow:hidden;margin-bottom:6px">
                <div style="width:{{ min(100, max(12, ($marketingPerformance['total_verif_periode'] ?? 0) * 6)) }}%;height:100%;background:linear-gradient(90deg,#f59e0b,#f97316);border-radius:999px"></div>
              </div>
              <div class="kpi-click-hint" style="margin-top:0">Lihat Detail &amp; Download <i class="fa-solid fa-arrow-right"></i></div>
            </div>
          </a>

          <!-- Card 3: Sedang On Proses (Personal) -->
          <article class="kpi-rich-card accent-cyan">
            <div class="kpi-rich-top">
              <span class="kpi-rich-label"><i class="fa-solid fa-spinner" style="color:#0891b2"></i> Sedang On Proses</span>
              <span class="kpi-pill-badge" style="background:#cffafe;color:#0e7490">{{ $marketingPerformance['pct_proses_all'] ?? 0 }}% Aktif</span>
            </div>
            <div>
              <div class="kpi-rich-val" style="color:#0e7490">{{ $marketingPerformance['sedang_proses_all'] ?? 0 }} <small style="font-size:13px;font-weight:700;color:#0891b2">Konsumen</small></div>
              <div class="kpi-sub-meta">Masuk di {{ $summaryMetrics['label_periode'] ?? 'Periode' }}: <strong>{{ $marketingPerformance['sedang_proses_periode'] ?? 0 }} Org</strong></div>
            </div>
            <div class="kpi-mini-list">
              <div class="kpi-mini-row">
                <span style="color:#64748b"><span class="dot-ind" style="background:#0284c7"></span>Pemberkasan / Admin</span>
                <strong style="color:#0f172a">{{ ($pipelineCounts['marketing'] ?? 0) + ($pipelineCounts['sppr'] ?? 0) }} Org</strong>
              </div>
              <div class="kpi-mini-row">
                <span style="color:#64748b"><span class="dot-ind" style="background:#10b981"></span>Proses Bank / SP3K</span>
                <strong style="color:#0f172a">{{ ($pipelineCounts['wawancara'] ?? 0) + ($pipelineCounts['acc_bank'] ?? 0) }} Org</strong>
              </div>
            </div>
          </article>

          <!-- Card 4: Sudah Akad / Closing (Periode & Total) -->
          <article class="kpi-rich-card accent-indigo">
            <div class="kpi-rich-top">
              <span class="kpi-rich-label"><i class="fa-solid fa-house-circle-check" style="color:#7c3aed"></i> Sudah Akad / Closing</span>
              <span class="kpi-pill-badge" style="background:#ede9fe;color:#6d28d9">{{ $marketingPerformance['pct_akad_all'] ?? 0 }}% Closing</span>
            </div>
            <div>
              <div class="kpi-rich-val" style="color:#4c1d95">{{ $marketingPerformance['sudah_akad_all'] ?? 0 }} <small style="font-size:13px;font-weight:700;color:#6d28d9">Total Akad</small></div>
              <div class="kpi-sub-meta">Pada {{ $summaryMetrics['label_periode'] ?? 'Periode' }}: <strong style="color:#6d28d9">{{ $marketingPerformance['sudah_akad_periode'] ?? 0 }} Akad</strong></div>
            </div>
            <div class="kpi-mini-list">
              <div style="height:7px;background:#ede9fe;border-radius:999px;overflow:hidden;margin-bottom:3px">
                <div style="width:{{ $marketingPerformance['pct_akad_all'] ?? 0 }}%;height:100%;background:linear-gradient(90deg,#7c3aed,#ec4899);border-radius:999px"></div>
              </div>
              <div class="kpi-mini-row">
                <span style="color:#64748b"><span class="dot-ind" style="background:#7c3aed"></span>Akad 6 Bln Terakhir</span>
                <strong style="color:#6d28d9">{{ $bookingVsAkadChart['total_akad'] ?? 0 }} Unit</strong>
              </div>
            </div>
          </article>
        </section>

        <!-- PERSONAL MARKETING PROGRESS STRIP -->
        <section class="unit-progress-strip">
          <div class="strip-header">
            <div style="display:flex;align-items:center;gap:8px">
              <i class="fa-solid fa-user-check text-success"></i>
              <strong style="font-size:14.5px;color:#0f172a">Ringkasan Kinerja Konsumen Saya &middot; {{ $marketingScope['nama'] ?? $userDisplayName }}</strong>
            </div>
            <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
              <span class="hero-status-pill" style="background:#ffe4e6;color:#e11d48;border:1px solid #fecdd3">
                {{ $marketingPerformance['belum_verif_all'] ?? 0 }} Belum Verifikasi
              </span>
              <span class="hero-status-pill amber">
                {{ $pipelineCounts['acc_bank'] ?? 0 }} SP3K Siap Akad
              </span>
              <span class="hero-status-pill emerald">
                Konversi Akad: {{ $marketingPerformance['pct_akad_all'] ?? 0 }}%
              </span>
            </div>
          </div>

          <div class="strip-grid">
            <div>
              <div class="strip-stats-row">
                <div>
                  <div class="strip-stat-num">{{ $marketingPerformance['total_konsumen_all'] ?? 0 }}</div>
                  <div class="strip-stat-lbl">Total Konsumen</div>
                </div>
                <div>
                  <div class="strip-stat-num" style="color:#059669">{{ $marketingPerformance['sudah_akad_all'] ?? 0 }}</div>
                  <div class="strip-stat-lbl"><span class="dot-ind" style="background:#10b981"></span>Sudah Akad ({{ $marketingPerformance['pct_akad_all'] ?? 0 }}%)</div>
                </div>
                <div>
                  <div class="strip-stat-num" style="color:#d97706">{{ $marketingPerformance['sedang_proses_all'] ?? 0 }}</div>
                  <div class="strip-stat-lbl"><span class="dot-ind" style="background:#f59e0b"></span>Sedang Proses ({{ $marketingPerformance['pct_proses_all'] ?? 0 }}%)</div>
                </div>
                <div>
                  <div class="strip-stat-num" style="color:#e11d48">{{ $marketingPerformance['belum_verif_all'] ?? 0 }}</div>
                  <div class="strip-stat-lbl"><span class="dot-ind" style="background:#f43f5e"></span>Belum Verif ({{ $marketingPerformance['pct_belum_verif_all'] ?? 0 }}%)</div>
                </div>
              </div>

              <div class="strip-stacked-bar">
                <div style="width:{{ $marketingPerformance['pct_akad_all'] ?? 0 }}%;background:linear-gradient(90deg,#10b981,#059669);border-radius:999px" title="Sudah Akad"></div>
                <div style="width:{{ $marketingPerformance['pct_proses_all'] ?? 0 }}%;background:linear-gradient(90deg,#f59e0b,#fbbf24);border-radius:999px" title="Sedang Proses"></div>
                <div style="width:{{ $marketingPerformance['pct_belum_verif_all'] ?? 0 }}%;background:linear-gradient(90deg,#f43f5e,#fb7185);border-radius:999px" title="Belum Verif"></div>
              </div>
            </div>

            <div class="strip-stock-cards">
              @foreach($projectStats as $pStat)
                <div class="strip-proj-row">
                  <span style="min-width:125px;font-weight:700;color:#334155;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $pStat['kode'] ?: $pStat['nama'] }}</span>
                  <div style="flex:1;height:8px;background:#f1f5f9;border-radius:999px;overflow:hidden">
                    @php
                      $mktProjTotal = max(1, ($pStat['terjual'] + $pStat['booking'] + $pStat['marketing'] + $pStat['sppr'] + $pStat['wawancara'] + $pStat['acc_bank'] + $pStat['ppjb']));
                      $mktProjPct = round(($pStat['terjual'] / $mktProjTotal) * 100);
                    @endphp
                    <div style="width:{{ $mktProjPct }}%;height:100%;background:linear-gradient(90deg,#10b981,#06b6d4);border-radius:999px"></div>
                  </div>
                  <span style="min-width:70px;text-align:right;font-weight:800;color:#059669">{{ $pStat['terjual'] }} Akad</span>
                </div>
              @endforeach
            </div>
          </div>
        </section>
      @else
        <!-- 4 RICH COLORFUL KPI CARDS (Ref 2 + Ref 3 Style, Non-Keuangan) -->
        <section class="rich-kpi-grid">
          <!-- Card 1: Hero Emerald Card - Total Kapasitas & Proyek Aktif -->
          <article class="kpi-rich-card hero-emerald">
            <div class="kpi-rich-top">
              <span class="kpi-rich-label"><i class="fa-solid fa-city"></i> Total Kapasitas &amp; Proyek</span>
              <span class="kpi-pill-badge" style="background:rgba(255,255,255,0.16);color:#ecfdf5">
                {{ $summaryMetrics['jumlah_project'] ?? 0 }} Perumahan Aktif
              </span>
            </div>

            <div style="display:flex;align-items:flex-end;justify-content:space-between;gap:12px">
              <div>
                <div class="kpi-rich-val">{{ $summaryMetrics['total_unit'] ?? 0 }} <small style="font-size:13px;font-weight:700;opacity:0.85">Unit</small></div>
                <div class="kpi-sub-meta">Sedang On Proses: <strong>{{ $unitProgressSummary['proses'] ?? 0 }} Unit</strong> ({{ $pctProsesTotal }}%)</div>
              </div>
              <div style="width:125px;height:48px;flex:0 0 auto">
                <canvas id="sparklineUnitStatus"></canvas>
              </div>
            </div>

            <div>
              <div class="kpi-mini-segbar">
                <div style="width:{{ max(8, $pctTerjualTotal) }}%;background:#34d399;border-radius:999px" title="Terjual {{ $pctTerjualTotal }}%"></div>
                <div style="width:{{ max(6, $pctProsesTotal) }}%;background:#fbbf24;border-radius:999px" title="On Proses {{ $pctProsesTotal }}%"></div>
                <div style="width:{{ max(6, $pctReadyTotal) }}%;background:#38bdf8;border-radius:999px" title="Ready {{ $pctReadyTotal }}%"></div>
              </div>
              <div class="kpi-mini-row" style="margin-top:6px;font-size:10.5px;color:rgba(236,253,245,0.9)">
                <span><span class="dot-ind" style="background:#34d399"></span>Terjual {{ $summaryMetrics['unit_terjual'] ?? 0 }}</span>
                <span><span class="dot-ind" style="background:#fbbf24"></span>Proses {{ $unitProgressSummary['proses'] ?? 0 }}</span>
                <span><span class="dot-ind" style="background:#38bdf8"></span>Ready {{ $summaryMetrics['unit_ready'] ?? 0 }}</span>
              </div>
            </div>
          </article>

          <!-- Card 2: Booking Terverifikasi (Clickable Detail + Download) -->
          <a href="{{ route('beranda.detail-booking-terverifikasi', $bookingDetailParams) }}" class="kpi-rich-card accent-amber kpi-clickable" title="Klik untuk melihat data lengkap & download">
            <div class="kpi-rich-top">
              <span class="kpi-rich-label"><i class="fa-solid fa-receipt text-warning"></i> Booking Terverifikasi</span>
              <span class="kpi-pill-badge" style="background:#fef3c7;color:#b45309">Klik Detail</span>
            </div>
            <div>
              <div class="kpi-rich-val" style="color:#b45309">{{ $summaryMetrics['booking_customer_bulan_ini'] ?? 0 }} <small style="font-size:13px;font-weight:700;color:#92400e">Customer</small></div>
              <div class="kpi-sub-meta">{{ $summaryMetrics['label_periode'] ?? ($summaryMetrics['nama_bulan_ini'] ?? 'Bulan Ini') }}</div>
            </div>
            <div style="margin-top:2px">
              <div style="height:6px;background:#fef3c7;border-radius:999px;overflow:hidden;margin-bottom:6px">
                <div style="width:{{ min(100, max(12, ($summaryMetrics['booking_customer_bulan_ini'] ?? 0) * 3)) }}%;height:100%;background:linear-gradient(90deg,#f59e0b,#f97316);border-radius:999px"></div>
              </div>
              <div class="kpi-click-hint" style="margin-top:0">Lihat Detail &amp; Download <i class="fa-solid fa-arrow-right"></i></div>
            </div>
          </a>

          <!-- Card 3: Unit Terjual & Realisasi -->
          <article class="kpi-rich-card accent-indigo">
            <div class="kpi-rich-top">
              <span class="kpi-rich-label"><i class="fa-solid fa-house-circle-check" style="color:#7c3aed"></i> Unit Terjual</span>
              <span class="kpi-pill-badge" style="background:#ede9fe;color:#6d28d9">{{ $pctTerjualTotal }}% Terjual</span>
            </div>
            <div>
              <div class="kpi-rich-val" style="color:#4c1d95">{{ $summaryMetrics['unit_terjual'] ?? 0 }} <small style="font-size:13px;font-weight:700;color:#6d28d9">Unit</small></div>
              <div class="kpi-sub-meta">Dari total <strong>{{ $summaryMetrics['total_unit'] ?? 0 }} unit</strong> kapasitas siteplan</div>
            </div>
            <div class="kpi-mini-list">
              <div style="height:7px;background:#ede9fe;border-radius:999px;overflow:hidden;margin-bottom:3px">
                <div style="width:{{ $pctTerjualTotal }}%;height:100%;background:linear-gradient(90deg,#7c3aed,#ec4899);border-radius:999px"></div>
              </div>
              <div class="kpi-mini-row">
                <span style="color:#64748b"><span class="dot-ind" style="background:#7c3aed"></span>Akad ({{ $summaryMetrics['label_periode'] ?? 'Periode' }})</span>
                <strong style="color:#6d28d9">{{ $pipelineCounts['akad'] ?? 0 }} Unit</strong>
              </div>
            </div>
          </article>

          <!-- Card 4: Unit Siap Dijual (Ready Stok per Project) -->
          <article class="kpi-rich-card accent-cyan">
            <div class="kpi-rich-top">
              <span class="kpi-rich-label"><i class="fa-solid fa-cubes" style="color:#0891b2"></i> Siap Dijual (Ready)</span>
              <span class="kpi-pill-badge" style="background:#cffafe;color:#0e7490">{{ $pctReadyTotal }}% Sisa</span>
            </div>
            <div>
              <div class="kpi-rich-val" style="color:#0e7490">{{ $summaryMetrics['unit_ready'] ?? 0 }} <small style="font-size:13px;font-weight:700;color:#0891b2">Unit</small></div>
              <div class="kpi-sub-meta">Siap dipasarkan di {{ $summaryMetrics['jumlah_project'] ?? 0 }} lokasi</div>
            </div>
            <div class="kpi-mini-list">
              @foreach(collect($unitProgressSummary['project_stocks'] ?? [])->take(3) as $ps)
                <div class="kpi-mini-row">
                  <span style="color:#475569;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $ps['nama'] }}</span>
                  <strong style="color:#0f172a">{{ $ps['ready'] }} unit</strong>
                </div>
              @endforeach
            </div>
          </article>
        </section>

        <!-- FULL-WIDTH UNIT & PROGRESS STRIP (Ref 2 Style) -->
        <section class="unit-progress-strip">
          <div class="strip-header">
            <div style="display:flex;align-items:center;gap:8px">
              <i class="fa-solid fa-layer-group text-success"></i>
              <strong style="font-size:14.5px;color:#0f172a">Progres Ketersediaan &amp; Realisasi Unit Perumahan</strong>
            </div>
            <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
              <span class="hero-status-pill" style="background:#ffe4e6;color:#e11d48;border:1px solid #fecdd3">
                {{ $pipelineCounts['booking'] ?? 0 }} Booking Belum Verif
              </span>
              <span class="hero-status-pill amber">
                {{ $pipelineCounts['acc_bank'] ?? 0 }} SP3K Terbit
              </span>
              <span class="hero-status-pill emerald">
                {{ $summaryMetrics['jumlah_project'] ?? 0 }} Perumahan Aktif
              </span>
            </div>
          </div>

          <div class="strip-grid">
            <div>
              <div class="strip-stats-row">
                <div>
                  <div class="strip-stat-num">{{ $unitProgressSummary['total_unit'] ?? ($summaryMetrics['total_unit'] ?? 0) }}</div>
                  <div class="strip-stat-lbl">Total Unit</div>
                </div>
                <div>
                  <div class="strip-stat-num" style="color:#059669">{{ $unitProgressSummary['terjual'] ?? 0 }}</div>
                  <div class="strip-stat-lbl"><span class="dot-ind" style="background:#10b981"></span>Terjual ({{ $pctTerjualTotal }}%)</div>
                </div>
                <div>
                  <div class="strip-stat-num" style="color:#d97706">{{ $unitProgressSummary['proses'] ?? 0 }}</div>
                  <div class="strip-stat-lbl"><span class="dot-ind" style="background:#f59e0b"></span>On Proses ({{ $pctProsesTotal }}%)</div>
                </div>
                <div>
                  <div class="strip-stat-num" style="color:#0284c7">{{ $unitProgressSummary['ready'] ?? 0 }}</div>
                  <div class="strip-stat-lbl"><span class="dot-ind" style="background:#0ea5e9"></span>Ready Stok ({{ $pctReadyTotal }}%)</div>
                </div>
              </div>

              <div class="strip-stacked-bar">
                <div style="width:{{ $pctTerjualTotal }}%;background:linear-gradient(90deg,#10b981,#059669);border-radius:999px" title="Terjual {{ $pctTerjualTotal }}%"></div>
                <div style="width:{{ $pctProsesTotal }}%;background:linear-gradient(90deg,#f59e0b,#fbbf24);border-radius:999px" title="On Proses {{ $pctProsesTotal }}%"></div>
                <div style="width:{{ $pctReadyTotal }}%;background:linear-gradient(90deg,#38bdf8,#0284c7);border-radius:999px" title="Ready {{ $pctReadyTotal }}%"></div>
              </div>
            </div>

            <div class="strip-stock-cards">
              @foreach(collect($unitProgressSummary['project_stocks'] ?? [])->take(3) as $ps)
                <div class="strip-proj-row">
                  <span style="min-width:125px;font-weight:700;color:#334155;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $ps['nama'] }}</span>
                  <div style="flex:1;height:8px;background:#f1f5f9;border-radius:999px;overflow:hidden">
                    <div style="width:{{ $ps['persentase_terjual'] }}%;height:100%;background:linear-gradient(90deg,#10b981,#06b6d4);border-radius:999px"></div>
                  </div>
                  <span style="min-width:44px;text-align:right;font-weight:800;color:#059669">{{ $ps['persentase_terjual'] }}%</span>
                </div>
              @endforeach
            </div>
          </div>
        </section>
      @endif

      <!-- BENTO ROW 1: BOOKING VS AKAD + KOMPOSISI PIPELINE + TINDAK LANJUT (Ref 2 Style) -->
      <section class="bento-3col">
        <!-- Chart 1: Booking dan Akad 6 Bulan -->
        <article class="bento-card">
          <div class="section-head" style="margin-bottom:10px">
            <h2 style="font-size:14.5px"><i class="fa-solid fa-chart-simple text-success"></i> Booking dan Akad <span>&middot; 6 Bulan</span></h2>
            <span class="hero-status-pill emerald">{{ $bookingVsAkadChart['conversion_pct'] ?? 0 }}% Akad</span>
          </div>
          <div style="height:225px;position:relative">
            <canvas id="bookingVsAkadChart"></canvas>
          </div>
          <div style="display:flex;justify-content:space-between;align-items:center;margin-top:10px;padding-top:8px;border-top:1px solid #f1f5f9;font-size:11.5px;color:#64748b">
            <span>Total 6 bln: <strong>{{ $bookingVsAkadChart['total_booking'] ?? 0 }} Booking</strong></span>
            <span>Realisasi: <strong style="color:#6d28d9">{{ $bookingVsAkadChart['total_akad'] ?? 0 }} Akad</strong></span>
          </div>
        </article>

        <!-- Chart 2: Komposisi Status Pipeline (Colorful Doughnut) -->
        <article class="bento-card">
          <div class="section-head" style="margin-bottom:10px">
            <h2 style="font-size:14.5px"><i class="fa-solid fa-chart-pie text-primary"></i> Komposisi Pipeline</h2>
            <span class="hero-status-pill blue">Live Status</span>
          </div>
          <div style="height:225px;position:relative">
            <canvas id="pipelineDonutChart"></canvas>
          </div>
          <div style="display:flex;justify-content:space-between;align-items:center;margin-top:10px;padding-top:8px;border-top:1px solid #f1f5f9;font-size:11.5px;color:#64748b">
            <span>Total Alur Aktif: <strong>{{ array_sum($pipelineDonutChart['data'] ?? []) }}</strong></span>
            <span>Fokus: <strong class="text-primary">SP3K &rarr; Akad</strong></span>
          </div>
        </article>

        <!-- Action Center: Perlu Tindak Lanjut (Ref 2 Menunggu Keputusan Anda) -->
        <article class="bento-card">
          <div class="section-head" style="margin-bottom:8px">
            <h2 style="font-size:14.5px"><i class="fa-solid fa-bolt text-warning"></i> Perlu Tindak Lanjut</h2>
            <span class="hero-status-pill amber">{{ collect($tindakLanjutItems ?? [])->sum('count') }} Antrean</span>
          </div>
          <div class="action-queue-list">
            @foreach($tindakLanjutItems ?? [] as $aq)
              <div class="action-queue-item">
                <div class="aq-icon aq-{{ $aq['badge_color'] }}">
                  <i class="fa-solid {{ $aq['icon'] }}"></i>
                </div>
                <div style="flex:1;min-width:0">
                  <div style="font-size:12.5px;font-weight:800;color:#0f172a;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $aq['title'] }}</div>
                  <div style="font-size:11px;color:#64748b">{{ $aq['count'] }} data aktif &middot; {{ $aq['sub'] }}</div>
                </div>
                <a href="{{ $aq['url'] }}" class="aq-btn">{{ $aq['btn'] }}</a>
              </div>
            @endforeach
          </div>
        </article>
      </section>

      <!-- BENTO ROW 2: GLOWING MULTI-LINE WAVE CHART (Ref 4) + AKSI CEPAT (Ref 3) -->
      <section class="bento-wave-row">
        <!-- Ref 4 Glowing Smooth Wave Chart -->
        <article class="wave-dark-card">
          <div class="section-head" style="margin-bottom:8px;flex-wrap:wrap">
            <div>
              <h2 style="color:#f8fafc !important;font-size:15.5px">
                <i class="fa-solid fa-wave-square" style="color:#38bdf8"></i> Tren Penjualan per Project &amp; Akad ({{ $projectTrendChart['year'] ?? date('Y') }})
              </h2>
              <span style="font-size:11.5px;color:#94a3b8">Kurva perbandingan performa booking terverifikasi per perumahan vs akad kredit</span>
            </div>
            <span class="hero-status-pill" style="background:rgba(56,189,248,0.16);color:#38bdf8;border:1px solid rgba(56,189,248,0.35)">
              Smooth Spline View
            </span>
          </div>

          <div class="wave-legend-pills">
            @foreach($projectTrendChart['series'] ?? [] as $ser)
              <span class="wave-pill">
                <span class="dot-ind" style="background:{{ $ser['color'] }};box-shadow:0 0 8px {{ $ser['color'] }}"></span>
                {{ $ser['short_name'] }}: <strong>{{ $ser['total'] }}</strong>
              </span>
            @endforeach
            <span class="wave-pill">
              <span class="dot-ind" style="background:#facc15;box-shadow:0 0 8px #facc15"></span>
              Akad Kredit: <strong>{{ array_sum($projectTrendChart['akad_series'] ?? []) }}</strong>
            </span>
          </div>

          <div style="height:265px;position:relative;flex:1">
            <canvas id="projectWaveChart"></canvas>
          </div>
        </article>

        <!-- Ref 3 Aksi Cepat Colorful Grid -->
        <article class="bento-card" style="justify-content:space-between">
          <div>
            <div class="section-head" style="margin-bottom:12px">
              <h2 style="font-size:15px"><i class="fa-solid fa-rocket text-primary"></i> Aksi Cepat Menu Utama</h2>
              <span class="hero-status-pill violet">Shortcut</span>
            </div>

            <div class="quick-actions-grid">
              @if($isAdminBerkasMode)
                <a href="{{ route('proses-admin.index') }}" class="qa-tile">
                  <div class="qa-tile-icon" style="background:linear-gradient(135deg,#06b6d4,#0284c7)"><i class="fa-solid fa-file-signature"></i></div>
                  <span>Proses Admin</span>
                </a>
                <a href="{{ route('proses-bank.index') }}" class="qa-tile">
                  <div class="qa-tile-icon" style="background:linear-gradient(135deg,#10b981,#059669)"><i class="fa-solid fa-building-columns"></i></div>
                  <span>Proses Bank</span>
                </a>
                <a href="{{ route('sp3k.index') }}" class="qa-tile">
                  <div class="qa-tile-icon" style="background:linear-gradient(135deg,#f59e0b,#ea580c)"><i class="fa-solid fa-file-circle-check"></i></div>
                  <span>SP3K Terbit</span>
                </a>
                <a href="{{ route('akad.index') }}" class="qa-tile">
                  <div class="qa-tile-icon" style="background:linear-gradient(135deg,#8b5cf6,#7c3aed)"><i class="fa-solid fa-handshake"></i></div>
                  <span>Akad Kredit</span>
                </a>
                <a href="{{ route('customer.index', $scopeParams) }}" class="qa-tile">
                  <div class="qa-tile-icon" style="background:linear-gradient(135deg,#3b82f6,#6366f1)"><i class="fa-solid fa-users"></i></div>
                  <span>Konsumen Saya</span>
                </a>
                <a href="{{ route('beranda.index', ['periode' => 'semua']) }}" class="qa-tile">
                  <div class="qa-tile-icon" style="background:linear-gradient(135deg,#f43f5e,#db2777)"><i class="fa-solid fa-layer-group"></i></div>
                  <span>Total Semua</span>
                </a>
              @elseif($isMarketingDashboard)
                <a href="{{ $isKomersilPortal ? route('booking.komersil') : route('booking.subsidi') }}" target="_blank" class="qa-tile">
                  <div class="qa-tile-icon" style="background:linear-gradient(135deg,#3b82f6,#6366f1)"><i class="fa-solid fa-plus"></i></div>
                  <span>Input Booking</span>
                </a>
                <a href="{{ route('siteplan-penjualan.index') }}" class="qa-tile">
                  <div class="qa-tile-icon" style="background:linear-gradient(135deg,#10b981,#059669)"><i class="fa-solid fa-map"></i></div>
                  <span>Siteplan Unit</span>
                </a>
                <a href="{{ route('customer.index', $scopeParams) }}" class="qa-tile">
                  <div class="qa-tile-icon" style="background:linear-gradient(135deg,#06b6d4,#0284c7)"><i class="fa-solid fa-users"></i></div>
                  <span>Konsumen Saya</span>
                </a>
                <a href="{{ route('customer.index', array_merge($scopeParams, ['id_status_progres' => 11])) }}" class="qa-tile">
                  <div class="qa-tile-icon" style="background:linear-gradient(135deg,#f59e0b,#ea580c)"><i class="fa-solid fa-folder-open"></i></div>
                  <span>Pemberkasan</span>
                </a>
                <a href="{{ route('customer.index', array_merge($scopeParams, ['id_status_progres' => 3])) }}" class="qa-tile">
                  <div class="qa-tile-icon" style="background:linear-gradient(135deg,#8b5cf6,#7c3aed)"><i class="fa-solid fa-handshake"></i></div>
                  <span>Sudah Akad</span>
                </a>
                <a href="{{ route('beranda.index', ['periode' => 'semua']) }}" class="qa-tile">
                  <div class="qa-tile-icon" style="background:linear-gradient(135deg,#f43f5e,#db2777)"><i class="fa-solid fa-layer-group"></i></div>
                  <span>Total Semua</span>
                </a>
              @else
                <a href="{{ $isKomersilPortal ? route('booking.komersil') : route('booking.subsidi') }}" target="_blank" class="qa-tile">
                  <div class="qa-tile-icon" style="background:linear-gradient(135deg,#3b82f6,#6366f1)"><i class="fa-solid fa-plus"></i></div>
                  <span>Input Booking</span>
                </a>
                <a href="{{ route('siteplan-penjualan.index') }}" class="qa-tile">
                  <div class="qa-tile-icon" style="background:linear-gradient(135deg,#10b981,#059669)"><i class="fa-solid fa-map"></i></div>
                  <span>Siteplan Unit</span>
                </a>
                <a href="{{ route('proses-admin.index') }}" class="qa-tile">
                  <div class="qa-tile-icon" style="background:linear-gradient(135deg,#06b6d4,#0284c7)"><i class="fa-solid fa-file-signature"></i></div>
                  <span>Proses Admin</span>
                </a>
                <a href="{{ route('proses-bank.index') }}" class="qa-tile">
                  <div class="qa-tile-icon" style="background:linear-gradient(135deg,#8b5cf6,#7c3aed)"><i class="fa-solid fa-building-columns"></i></div>
                  <span>Proses Bank</span>
                </a>
                <a href="{{ route('sp3k.index') }}" class="qa-tile">
                  <div class="qa-tile-icon" style="background:linear-gradient(135deg,#f59e0b,#ea580c)"><i class="fa-solid fa-file-circle-check"></i></div>
                  <span>SP3K Terbit</span>
                </a>
                <a href="{{ route('customer.index') }}" class="qa-tile">
                  <div class="qa-tile-icon" style="background:linear-gradient(135deg,#f43f5e,#db2777)"><i class="fa-solid fa-users"></i></div>
                  <span>Data Customer</span>
                </a>
              @endif
            </div>
          </div>

          <div style="background:linear-gradient(135deg,#f8fafc,#eff6ff);border:1px solid #dbeafe;border-radius:14px;padding:12px 14px;display:flex;justify-content:space-between;align-items:center;gap:10px">
            <div>
              <div style="font-size:11.5px;font-weight:800;color:#1e3a8a">Rekap Booking Periode Aktif</div>
              <div style="font-size:11px;color:#475569">Export laporan Excel / PDF data terverifikasi</div>
            </div>
            <a href="{{ route('beranda.detail-booking-terverifikasi', $bookingDetailParams) }}" class="aq-btn" style="background:#2563eb">
              Buka <i class="fa-solid fa-arrow-right ml-1"></i>
            </a>
          </div>
        </article>
      </section>

      <!-- PIPELINE PENJUALAN -->
      <section class="panel">
        <div class="panel-body">
          <div class="section-head">
            <h2>
              <i class="fa-solid fa-timeline text-primary"></i> Pipeline Penjualan <span>&middot; Monitoring Alur Konsumen</span>
            </h2>
          </div>

          @php
            $akadUrlParams = [];
            $currentPeriodeFilter = $summaryMetrics['periode_filter'] ?? 'bulan_ini';
            if ($currentPeriodeFilter === 'bulan_kemarin') {
                $akadUrlParams = ['filter' => 'bulan_kemarin'];
            } elseif ($currentPeriodeFilter === 'pilih_bulan') {
                $akadUrlParams = ['filter' => 'pilih_bulan', 'bulan' => $summaryMetrics['filter_bulan'] ?? Carbon\Carbon::now()->month, 'tahun' => $summaryMetrics['filter_tahun'] ?? Carbon\Carbon::now()->year];
            } elseif ($currentPeriodeFilter === 'custom') {
                $akadUrlParams = ['filter' => 'custom', 'start_date' => $summaryMetrics['custom_start'] ?? '', 'end_date' => $summaryMetrics['custom_end'] ?? ''];
            } elseif ($currentPeriodeFilter === 'semua') {
                $akadUrlParams = ['filter' => 'semua'];
            } else {
                $akadUrlParams = ['filter' => 'bulan_ini'];
            }
          @endphp

          <div class="pipeline-track">
            <a class="pipeline-node p-booking" href="{{ $isMarketingDashboard ? route('customer.index', array_merge($scopeParams, ['id_status_progres' => 2])) : route('pengajuan-hold.index') }}">
              <div class="pipeline-node-top">
                <h3>Booking Belum di Verifikasi</h3>
                <span class="pipeline-dot"></span>
              </div>
              <div class="count-display">{{ $pipelineCounts['booking'] ?? 0 }}</div>
              <span class="pipeline-action-link">{{ $isMarketingDashboard ? 'Konsumen Saya' : 'Buka Menu' }} <i class="fa-solid fa-arrow-right"></i></span>
            </a>

            <a class="pipeline-node p-marketing" href="{{ route('customer.index', array_merge($scopeParams, ['id_status_progres' => 11])) }}">
              <div class="pipeline-node-top">
                <h3>Pemberkasan Marketing</h3>
                <span class="pipeline-dot"></span>
              </div>
              <div class="count-display">{{ $pipelineCounts['marketing'] ?? 0 }}</div>
              <span class="pipeline-action-link">{{ $isMarketingDashboard ? 'Konsumen Saya' : 'Buka Menu' }} <i class="fa-solid fa-arrow-right"></i></span>
            </a>

            <a class="pipeline-node p-admin" href="{{ $isMarketingDashboard ? route('customer.index', array_merge($scopeParams, ['id_status_progres' => 10])) : route('proses-admin.index') }}">
              <div class="pipeline-node-top">
                <h3>Proses Admin</h3>
                <span class="pipeline-dot"></span>
              </div>
              <div class="count-display">{{ $pipelineCounts['sppr'] ?? 0 }}</div>
              <span class="pipeline-action-link">{{ $isMarketingDashboard ? 'Konsumen Saya' : 'Buka Menu' }} <i class="fa-solid fa-arrow-right"></i></span>
            </a>

            <a class="pipeline-node p-bank" href="{{ $isMarketingDashboard ? route('customer.index', array_merge($scopeParams, ['id_status_progres' => 7])) : route('proses-bank.index') }}">
              <div class="pipeline-node-top">
                <h3>Proses Bank</h3>
                <span class="pipeline-dot"></span>
              </div>
              <div class="count-display">{{ $pipelineCounts['wawancara'] ?? 0 }}</div>
              <span class="pipeline-action-link">{{ $isMarketingDashboard ? 'Konsumen Saya' : 'Buka Menu' }} <i class="fa-solid fa-arrow-right"></i></span>
            </a>

            <a class="pipeline-node p-sp3k" href="{{ $isMarketingDashboard ? route('customer.index', array_merge($scopeParams, ['id_status_progres' => 4])) : route('sp3k.index') }}">
              <div class="pipeline-node-top">
                <h3>SP3K Terbit</h3>
                <span class="pipeline-dot"></span>
              </div>
              <div class="count-display">{{ $pipelineCounts['acc_bank'] ?? 0 }}</div>
              <span class="pipeline-action-link">{{ $isMarketingDashboard ? 'Konsumen Saya' : 'Buka Menu' }} <i class="fa-solid fa-arrow-right"></i></span>
            </a>

            <a class="pipeline-node p-ppjb" href="{{ $isMarketingDashboard ? route('customer.index', array_merge($scopeParams, ['id_status_progres' => 6])) : route('ppjb.index') }}">
              <div class="pipeline-node-top">
                <h3>PPJB <small style="font-size: 10px; font-weight: 500; color: #94a3b8;">(Opsional)</small></h3>
                <span class="pipeline-dot"></span>
              </div>
              <div class="count-display">{{ $pipelineCounts['ppjb'] ?? 0 }}</div>
              <span class="pipeline-action-link">{{ $isMarketingDashboard ? 'Konsumen Saya' : 'Buka Menu' }} <i class="fa-solid fa-arrow-right"></i></span>
            </a>

            <a class="pipeline-node p-akad" href="{{ $isMarketingDashboard ? route('customer.index', array_merge($scopeParams, ['id_status_progres' => 3])) : route('akad.index', $akadUrlParams) }}">
              <div class="pipeline-node-top">
                <h3>Akad Kredit <small style="font-size: 10px; font-weight: 500; color: #7c3aed;">{{ ($currentPeriodeFilter === 'semua') ? 'Semua' : ($summaryMetrics['label_periode'] ?? 'Periode') }}</small></h3>
                <span class="pipeline-dot"></span>
              </div>
              <div class="count-display">{{ $pipelineCounts['akad'] ?? 0 }}</div>
              <span class="pipeline-action-link">{{ $isMarketingDashboard ? 'Konsumen Saya' : 'Buka Menu' }} <i class="fa-solid fa-arrow-right"></i></span>
            </a>

            <a class="pipeline-node p-bast" href="{{ $isMarketingDashboard ? route('customer.index', array_merge($scopeParams, ['id_status_progres' => 5])) : route('bast.index') }}">
              <div class="pipeline-node-top">
                <h3>BAST</h3>
                <span class="pipeline-dot"></span>
              </div>
              <div class="count-display">{{ $pipelineCounts['bast'] ?? 0 }}</div>
              <span class="pipeline-action-link">{{ $isMarketingDashboard ? 'Konsumen Saya' : 'Buka Menu' }} <i class="fa-solid fa-arrow-right"></i></span>
            </a>
          </div>
        </div>
      </section>

      <!-- STATISTIK PER PROJECT TABLE -->
      <section class="panel">
        <div class="panel-body">
          <div class="section-head">
            <h2>
              <i class="fa-solid fa-table-list text-primary"></i> Statistik per Project / Perumahan
            </h2>
          </div>

          <div class="projects-table-wrap">
            <table class="projects-table">
              <thead>
                <tr>
                  <th>Project / Perumahan</th>
                  <th>Booking</th>
                  <th>Pemberkasan Marketing</th>
                  <th>Proses Admin</th>
                  <th>Proses Bank</th>
                  <th>SP3K</th>
                  <th>PPJB</th>
                  <th>Akad</th>
                  <th>BAST</th>
                  <th style="background:#f1f5f9;color:#0f172a">Total Terjual</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($projectStats as $project)
                  <tr>
                    <td>
                      <div class="project-item-group">
                        <div class="project-avatar-badge">
                          <i class="fa-solid fa-building"></i>
                        </div>
                        <div>
                          <div class="project-name-text">{{ $project['nama'] }}</div>
                          <div style="font-size:11px;color:#64748b">
                            <span class="project-tag-pill">{{ $project['kode'] }}</span>{{ $project['total_unit'] }} Unit Kapasitas
                          </div>
                        </div>
                      </div>
                    </td>
                    <td><a href="{{ route('customer.index', array_merge(['id_lokasi' => $project['id'], 'id_status_progres' => 2], $scopeParams)) }}" style="text-decoration:none"><span class="table-metric-badge" style="color:#e11d48">{{ $project['booking'] }}</span></a></td>
                    <td><a href="{{ route('customer.index', array_merge(['id_lokasi' => $project['id'], 'id_status_progres' => 11], $scopeParams)) }}" style="text-decoration:none"><span class="table-metric-badge" style="color:#0284c7">{{ $project['marketing'] }}</span></a></td>
                    <td><a href="{{ route('customer.index', array_merge(['id_lokasi' => $project['id'], 'id_status_progres' => 10], $scopeParams)) }}" style="text-decoration:none"><span class="table-metric-badge" style="color:#0891b2">{{ $project['sppr'] }}</span></a></td>
                    <td><a href="{{ route('customer.index', array_merge(['id_lokasi' => $project['id'], 'id_status_progres' => 7], $scopeParams)) }}" style="text-decoration:none"><span class="table-metric-badge" style="color:#059669">{{ $project['wawancara'] }}</span></a></td>
                    <td><a href="{{ route('customer.index', array_merge(['id_lokasi' => $project['id'], 'id_status_progres' => 4], $scopeParams)) }}" style="text-decoration:none"><span class="table-metric-badge" style="color:#d97706">{{ $project['acc_bank'] }}</span></a></td>
                    <td><a href="{{ route('customer.index', array_merge(['id_lokasi' => $project['id'], 'id_status_progres' => 6], $scopeParams)) }}" style="text-decoration:none"><span class="table-metric-badge" style="color:#db2777">{{ $project['ppjb'] }}</span></a></td>
                    <td><a href="{{ route('customer.index', array_merge(['id_lokasi' => $project['id'], 'id_status_progres' => 3], $scopeParams)) }}" style="text-decoration:none"><span class="table-metric-badge" style="color:#6d28d9">{{ $project['akad'] }}</span></a></td>
                    <td><a href="{{ route('customer.index', array_merge(['id_lokasi' => $project['id'], 'id_status_progres' => 5], $scopeParams)) }}" style="text-decoration:none"><span class="table-metric-badge" style="color:#1d4ed8">{{ $project['bast'] }}</span></a></td>
                    <td style="background:#f8fafc"><a href="{{ route('customer.index', array_merge(['id_lokasi' => $project['id']], $scopeParams)) }}" style="text-decoration:none"><span class="table-metric-badge" style="color:#0f172a;font-size:16px">{{ $project['terjual'] }}</span></a></td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="10" class="text-center text-muted py-4">Belum ada data project terdaftar.</td>
                  </tr>
                @endforelse

                <tr class="table-total">
                  <td>Total Keseluruhan</td>
                  <td style="color:#e11d48">{{ $projectTotals['booking'] ?? 0 }}</td>
                  <td style="color:#0284c7">{{ $projectTotals['marketing'] ?? 0 }}</td>
                  <td style="color:#0891b2">{{ $projectTotals['sppr'] ?? 0 }}</td>
                  <td style="color:#059669">{{ $projectTotals['wawancara'] ?? 0 }}</td>
                  <td style="color:#d97706">{{ $projectTotals['acc_bank'] ?? 0 }}</td>
                  <td style="color:#db2777">{{ $projectTotals['ppjb'] ?? 0 }}</td>
                  <td style="color:#6d28d9">{{ $projectTotals['akad'] ?? 0 }}</td>
                  <td style="color:#1d4ed8">{{ $projectTotals['bast'] ?? 0 }}</td>
                  <td style="color:#2563eb;font-size:17px">{{ $projectTotals['terjual'] ?? 0 }}</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </section>

      @if(!$isMarketingDashboard)
      <!-- RESUME TIAP PROYEK (Executive Project Resume) -->
      <section class="panel">
        <div class="panel-body">
          <div class="section-head" style="flex-wrap:wrap;gap:12px">
            <div>
              <h2>
                <i class="fa-solid fa-chart-pie text-primary"></i> Resume Tiap Proyek
              </h2>
              <span style="font-size:12px;color:#64748b">Ringkasan unit, realisasi penjualan, sisa stok, dan rincian progres fisik perumahan</span>
            </div>

            <div class="project-resume-tabs" style="display:flex;gap:8px;flex-wrap:wrap">
              @foreach($projectResumes as $key => $res)
                <button type="button" class="resume-tab-btn {{ $loop->first ? 'active' : '' }}" data-target="resume-pane-{{ $key }}">
                  <i class="fa-solid {{ $key == 'all' ? 'fa-layer-group' : 'fa-city' }}"></i> {{ $res['short_name'] }}
                </button>
              @endforeach
            </div>
          </div>

          @foreach($projectResumes as $key => $res)
            <div id="resume-pane-{{ $key }}" class="resume-pane" style="{{ $loop->first ? '' : 'display:none;' }}">
              <!-- Header info banner -->
              <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:14px 18px;margin-bottom:16px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px">
                <div>
                  <h4 style="margin:0;font-size:15px;font-weight:800;color:#0f172a">
                    {{ $res['nama'] }} <span class="badge badge-light border px-2 py-1 ml-1" style="font-size:11px;color:#334155">{{ $res['badge'] }}</span>
                  </h4>
                  <small style="color:#64748b">{{ $res['catatan'] }}</small>
                </div>
                <div style="display:flex;gap:14px;align-items:center">
                  <div style="text-align:right">
                    <span style="font-size:11px;color:#64748b;font-weight:700;display:block">Realisasi Terjual</span>
                    <strong style="font-size:17px;color:#059669">{{ $res['persentase_terjual'] }}%</strong>
                  </div>
                  <div style="width:130px;height:8px;background:#e2e8f0;border-radius:99px;overflow:hidden">
                    <div style="width:{{ $res['persentase_terjual'] }}%;height:100%;background:#10b981;border-radius:99px"></div>
                  </div>
                </div>
              </div>

              <!-- 4 Utama KPI Box -->
              <div class="resume-kpi-grid">
                <div class="resume-kpi-box" style="border-left:4px solid #3b82f6">
                  <div style="display:flex;justify-content:space-between;align-items:center">
                    <span style="font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase">Total Unit</span>
                    <i class="fa-solid fa-cubes text-primary" style="font-size:16px;opacity:0.8"></i>
                  </div>
                  <div style="font-size:24px;font-weight:900;color:#1e293b;margin-top:6px">{{ $res['total_unit'] }} <small style="font-size:12px;font-weight:600;color:#64748b">Unit</small></div>
                  <span style="font-size:11px;color:#64748b">Kapasitas Siteplan Peta</span>
                </div>

                <div class="resume-kpi-box" style="border-left:4px solid #10b981">
                  <div style="display:flex;justify-content:space-between;align-items:center">
                    <span style="font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase">Total Terjual</span>
                    <span class="badge badge-success px-2 py-1" style="font-size:10px">{{ $res['persentase_terjual'] }}%</span>
                  </div>
                  <div style="font-size:24px;font-weight:900;color:#10b981;margin-top:6px">{{ $res['total_terjual'] }} <small style="font-size:12px;font-weight:600;color:#64748b">Unit</small></div>
                  <span style="font-size:11px;color:#64748b">KPR Akad ({{ $res['kpr_akad'] }}) · Cash ({{ $res['terjual_cash'] }})</span>
                </div>

                <div class="resume-kpi-box" style="border-left:4px solid #f59e0b">
                  <div style="display:flex;justify-content:space-between;align-items:center">
                    <span style="font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase">Sedang On Proses</span>
                    <span class="badge badge-warning px-2 py-1" style="font-size:10px">{{ $res['persentase_proses'] }}%</span>
                  </div>
                  <div style="font-size:24px;font-weight:900;color:#d97706;margin-top:6px">{{ $res['on_proses'] }} <small style="font-size:12px;font-weight:600;color:#64748b">Unit</small></div>
                  <span style="font-size:11px;color:#64748b">Fisik 80%-100%: <strong>{{ $res['total_fisik_proses'] }} Unit</strong></span>
                </div>

                <div class="resume-kpi-box" style="border-left:4px solid #ef4444">
                  <div style="display:flex;justify-content:space-between;align-items:center">
                    <span style="font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase">Sisa Unit Ready</span>
                    <span class="badge badge-danger px-2 py-1" style="font-size:10px">{{ $res['persentase_sisa'] }}%</span>
                  </div>
                  <div style="font-size:24px;font-weight:900;color:#dc2626;margin-top:6px">{{ $res['sisa_unit'] }} <small style="font-size:12px;font-weight:600;color:#64748b">Unit</small></div>
                  <span style="font-size:11px;color:#64748b">Siap Dipasarkan / Booking</span>
                </div>
              </div>

              <!-- Rincian Unit On Proses & Progres Fisik -->
              <div style="margin-top:14px">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px">
                  <span style="font-size:12px;font-weight:800;color:#334155;text-transform:uppercase;letter-spacing:0.05em">
                    <i class="fa-solid fa-list-check mr-1 text-primary"></i> Rincian Unit Proses & Kesiapan Bangunan (80% - 100%)
                  </span>
                  <span style="font-size:11.5px;color:#64748b">Total Unit Proses: <strong>{{ $res['total_unit_proses'] }} Unit</strong> | Fisik Siap: <strong>{{ $res['total_fisik_proses'] }} Unit</strong></span>
                </div>

                <div class="resume-proc-grid">
                  @foreach($res['proses_items'] as $item)
                    <div class="resume-proc-card">
                      <div style="font-size:11px;font-weight:700;color:#64748b;margin-bottom:4px;display:flex;align-items:center;justify-content:center;gap:5px">
                        <i class="fa-solid {{ $item['icon'] }}" style="color:{{ $item['color'] }}"></i>
                        <span>{{ $item['label'] }}</span>
                      </div>
                      <div style="font-size:22px;font-weight:900;color:#1e293b;margin:4px 0">
                        {{ $item['unit'] }} <small style="font-size:11px;font-weight:600;color:#64748b">Unit</small>
                      </div>
                      <div style="font-size:10.5px;font-weight:700;color:#15803d;background:#dcfce7;border-radius:6px;padding:3px 8px;display:inline-block">
                        Fisik 80-100%: <strong>{{ $item['fisik'] }}</strong>
                      </div>
                    </div>
                  @endforeach
                </div>
              </div>

            </div>
          @endforeach
        </div>
      </section>
      @endif

      <!-- BOTTOM GRID: GRAFIK PENJUALAN BULANAN & LEADERBOARD / KONSUMEN SAYA -->
      <section class="bottom-grid-2col">
        <!-- Grafik Penjualan Bulanan -->
        <article class="panel" style="margin-bottom:0">
          <div class="panel-body">
            <div class="section-head">
              <h2><i class="fa-solid fa-chart-column text-primary"></i> Grafik Penjualan Bulanan</h2>
              <div style="display:flex;gap:10px;align-items:center">
                <div>
                  <label style="font-size:11px;font-weight:700;color:#64748b;margin-bottom:2px;display:block">Tahun</label>
                  <select id="filterTahun" class="form-control form-control-sm" style="width:105px;border-radius:8px">
                    @foreach($availableYears as $year)
                      <option value="{{ $year }}" {{ $year == $currentYear ? 'selected' : '' }}>{{ $year }}</option>
                    @endforeach
                  </select>
                </div>
                <div>
                  <label style="font-size:11px;font-weight:700;color:#64748b;margin-bottom:2px;display:block">Status</label>
                  <select id="filterStatus" class="form-control form-control-sm" style="width:165px;border-radius:8px">
                    <option value="semua" selected>Semua Status</option>
                    <option value="marketing">Pemberkasan Marketing</option>
                    <option value="sppr">Proses Admin</option>
                    <option value="wawancara">Proses Bank</option>
                    <option value="sp3k">SP3K</option>
                    <option value="akad">Akad</option>
                  </select>
                </div>
              </div>
            </div>

            <div class="chart-canvas-box">
              <canvas id="salesChart"></canvas>
            </div>
          </div>
        </article>

        @if($isMarketingDashboard)
          <!-- Daftar Konsumen Saya (Khusus Role Marketing - Tanpa Data Marketing Lain) -->
          <article class="panel" style="margin-bottom:0">
            <div class="panel-body">
              <div class="section-head" style="margin-bottom:10px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px">
                <div>
                  <h2 style="margin:0"><i class="fa-solid fa-address-book text-success"></i> Daftar Konsumen Saya</h2>
                  <span style="font-size:11px;color:#64748b">Periode: <strong>{{ $summaryMetrics['label_periode'] ?? 'Bulan Ini' }}</strong> ({{ count($marketingPerformance['konsumen_list'] ?? []) }} data)</span>
                </div>
                <div class="btn-group btn-group-sm" role="group" style="background:#f1f5f9;padding:2px;border-radius:8px">
                  <button type="button" class="btn btn-sm font-weight-bold btn-primary mkt-cust-tab" data-filter="all" style="border-radius:6px;font-size:11px;padding:4px 9px">Semua</button>
                  <button type="button" class="btn btn-sm font-weight-bold btn-light mkt-cust-tab" data-filter="proses" style="border-radius:6px;font-size:11px;padding:4px 9px;color:#64748b">Proses</button>
                  <button type="button" class="btn btn-sm font-weight-bold btn-light mkt-cust-tab" data-filter="akad" style="border-radius:6px;font-size:11px;padding:4px 9px;color:#64748b">Akad</button>
                  <button type="button" class="btn btn-sm font-weight-bold btn-light mkt-cust-tab" data-filter="belum_verif" style="border-radius:6px;font-size:11px;padding:4px 9px;color:#64748b">Hold</button>
                </div>
              </div>

              <div class="marketing-list" id="myMarketingCustomersList" style="max-height:330px">
                @forelse($marketingPerformance['konsumen_list'] ?? [] as $mc)
                  <div class="marketing-item my-cust-row" data-group="{{ $mc['status_group'] }}" style="justify-content:space-between">
                    <div style="display:flex;align-items:center;gap:10px;min-width:0;flex:1">
                      <span class="user-avatar-initials" style="width:34px;height:34px;font-size:12px">{{ strtoupper(substr($mc['nama'], 0, 1)) }}</span>
                      <div style="min-width:0">
                        <div style="font-size:13px;font-weight:800;color:#0f172a;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $mc['nama'] }}</div>
                        <div style="font-size:11px;color:#64748b">
                          <strong>{{ $mc['lokasi'] }}</strong> &middot; Blok {{ $mc['blok'] }} &middot; {{ $mc['tanggal'] }}
                        </div>
                      </div>
                    </div>
                    <div style="text-align:right;flex-shrink:0">
                      @php
                        $grp = $mc['status_group'];
                        $badgeBg = $grp === 'akad' ? '#dcfce7' : ($grp === 'belum_verif' ? '#ffe4e6' : '#dbeafe');
                        $badgeFg = $grp === 'akad' ? '#15803d' : ($grp === 'belum_verif' ? '#be123c' : '#1d4ed8');
                      @endphp
                      <span style="display:inline-block;font-size:10.5px;font-weight:800;padding:4px 9px;border-radius:8px;background:{{ $badgeBg }};color:{{ $badgeFg }}">
                        {{ $mc['status_label'] }}
                      </span>
                    </div>
                  </div>
                @empty
                  <div class="text-muted text-center py-4">Belum ada konsumen Anda pada periode {{ $summaryMetrics['label_periode'] ?? 'ini' }}.</div>
                @endforelse
              </div>
            </div>
          </article>
        @else
        <!-- Leaderboard Marketing -->
        <article class="panel" style="margin-bottom:0">
          <div class="panel-body">
            @php
              $totalMktBulan = collect($marketingStatsBulan ?? $marketingStats)->sum('jumlah');
              $totalMktAll = collect($marketingStatsAll ?? $marketingStats)->sum('jumlah');
              $periodeFilterMkt = $summaryMetrics['periode_filter'] ?? 'bulan_ini';
              $btnMktPeriodLabel = $periodeFilterMkt === 'bulan_ini'
                  ? 'Bulan Ini'
                  : ($periodeFilterMkt === 'bulan_kemarin'
                      ? 'Bulan Kemarin'
                      : ($periodeFilterMkt === 'semua' ? 'Periode Aktif' : 'Sesuai Filter'));
            @endphp
            <div class="section-head" style="margin-bottom:12px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px">
              <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
                <h2 style="margin:0"><i class="fa-solid fa-trophy text-warning"></i> Penjualan Marketing</h2>
                <span id="mktTotalBadge" data-total-bulan="{{ $totalMktBulan }}" data-total-semua="{{ $totalMktAll }}" style="font-size:11px;font-weight:800;color:#1d4ed8;background:#eff6ff;border:1px solid #bfdbfe;padding:3px 9px;border-radius:999px">
                  Total: {{ $totalMktBulan }} Unit
                </span>
              </div>
              <div class="btn-group btn-group-sm" role="group" style="background:#f1f5f9;padding:2px;border-radius:8px">
                <button type="button" class="btn btn-sm font-weight-bold btn-primary" id="btnMktBulan" onclick="switchMarketingFilter('bulan')" style="border-radius:6px;font-size:11px;padding:4px 10px">
                  {{ $btnMktPeriodLabel }}
                </button>
                <button type="button" class="btn btn-sm font-weight-bold btn-light" id="btnMktSemua" onclick="switchMarketingFilter('semua')" style="border-radius:6px;font-size:11px;padding:4px 10px;color:#64748b">
                  Semua
                </button>
                <button type="button" class="btn btn-sm font-weight-bold btn-light" id="btnMktCustom" onclick="toggleMktCustomFilter()" style="border-radius:6px;font-size:11px;padding:4px 10px;color:#64748b">
                  <i class="fa-solid fa-sliders"></i> Custom Filter
                </button>
              </div>
            </div>

            <!-- Panel Custom Filter Marketing -->
            <div id="mktCustomFilterPanel" style="display:none;background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:12px;margin-bottom:14px">
              <div style="display:flex;gap:12px;align-items:center;margin-bottom:10px">
                <label style="font-size:11px;font-weight:700;color:#334155;margin:0;cursor:pointer">
                  <input type="radio" name="mktFilterMode" value="date" checked onchange="switchMktCustomMode('date')"> Rentang Tanggal
                </label>
                <label style="font-size:11px;font-weight:700;color:#334155;margin:0;cursor:pointer">
                  <input type="radio" name="mktFilterMode" value="month" onchange="switchMktCustomMode('month')"> Rentang Bulan
                </label>
              </div>

              <!-- Form Rentang Tanggal -->
              <div id="mktDateInputs" style="display:flex;gap:8px;align-items:flex-end;flex-wrap:wrap">
                <div style="flex:1;min-width:120px">
                  <span style="font-size:10px;font-weight:700;color:#64748b;display:block;margin-bottom:3px">Dari Tanggal:</span>
                  <input type="date" id="mktStartDate" class="form-control form-control-sm" style="font-size:11.5px;border-radius:6px" value="{{ date('Y-m-01') }}">
                </div>
                <div style="flex:1;min-width:120px">
                  <span style="font-size:10px;font-weight:700;color:#64748b;display:block;margin-bottom:3px">Sampai Tanggal:</span>
                  <input type="date" id="mktEndDate" class="form-control form-control-sm" style="font-size:11.5px;border-radius:6px" value="{{ date('Y-m-d') }}">
                </div>
                <button type="button" class="btn btn-sm btn-primary" onclick="applyMktCustomFilter()" style="border-radius:6px;font-size:11px;font-weight:700;padding:5px 12px">
                  <i class="fa-solid fa-check mr-1"></i> Terapkan
                </button>
              </div>

              <!-- Form Rentang Bulan -->
              <div id="mktMonthInputs" style="display:none;gap:8px;align-items:flex-end;flex-wrap:wrap">
                <div style="flex:1;min-width:130px">
                  <span style="font-size:10px;font-weight:700;color:#64748b;display:block;margin-bottom:3px">Dari Bulan:</span>
                  <div style="display:flex;gap:4px">
                    <select id="mktStartMonth" class="form-control form-control-sm" style="font-size:11px">
                      @foreach($availableMonths as $mNum => $mName)
                        <option value="{{ $mNum }}" {{ $mNum == 1 ? 'selected' : '' }}>{{ $mName }}</option>
                      @endforeach
                    </select>
                    <select id="mktStartYear" class="form-control form-control-sm" style="font-size:11px;width:75px">
                      @foreach($availableYears as $yr)
                        <option value="{{ $yr }}" {{ $yr == $currentYear ? 'selected' : '' }}>{{ $yr }}</option>
                      @endforeach
                    </select>
                  </div>
                </div>
                <div style="flex:1;min-width:130px">
                  <span style="font-size:10px;font-weight:700;color:#64748b;display:block;margin-bottom:3px">Sampai Bulan:</span>
                  <div style="display:flex;gap:4px">
                    <select id="mktEndMonth" class="form-control form-control-sm" style="font-size:11px">
                      @foreach($availableMonths as $mNum => $mName)
                        <option value="{{ $mNum }}" {{ $mNum == Carbon\Carbon::now()->month ? 'selected' : '' }}>{{ $mName }}</option>
                      @endforeach
                    </select>
                    <select id="mktEndYear" class="form-control form-control-sm" style="font-size:11px;width:75px">
                      @foreach($availableYears as $yr)
                        <option value="{{ $yr }}" {{ $yr == $currentYear ? 'selected' : '' }}>{{ $yr }}</option>
                      @endforeach
                    </select>
                  </div>
                </div>
                <button type="button" class="btn btn-sm btn-primary" onclick="applyMktCustomFilter()" style="border-radius:6px;font-size:11px;font-weight:700;padding:5px 12px">
                  <i class="fa-solid fa-check mr-1"></i> Terapkan
                </button>
              </div>
            </div>

            <div id="mktCustomActiveLabel" style="display:none;margin-bottom:8px;font-size:11.5px;color:#2563eb;font-weight:700">
              <i class="fa-solid fa-filter"></i> <span id="mktFilterText">Filter Kustom Aktif</span>
            </div>

            <!-- List Custom AJAX -->
            <div class="marketing-list" id="mktListCustom" style="display:none;"></div>

            <!-- List Bulan Ini / Periode Aktif (Default) -->
            <div class="marketing-list" id="mktListBulan">
              @forelse ($marketingStatsBulan ?? $marketingStats as $index => $marketing)
                <a href="{{ $marketing['url'] ?? (($marketing['id'] ?? 0) > 0 ? route('beranda.detail-customer-marketing', $marketing['id']) : route('customer.index')) }}" class="marketing-item">
                  <span class="rank-badge {{ $index == 0 ? 'top-1' : ($index == 1 ? 'top-2' : ($index == 2 ? 'top-3' : '')) }}">{{ $index + 1 }}</span>
                  <span class="user-avatar-initials">{{ $marketing['inisial'] }}</span>
                  <div style="flex:1;min-width:0">
                    <div style="font-size:13px;font-weight:800;color:#0f172a;margin-bottom:2px">{{ $marketing['nama'] }}</div>
                    <div style="color:#64748b;font-size:11px">{{ ($marketing['id'] ?? 0) > 0 ? ($marketing['kode'] . ' · Marketing') : 'Non Marketing / Kantor' }}</div>
                  </div>
                  <div style="color:#2563eb;font-weight:900;font-size:13px;background:rgba(37,99,235,0.08);padding:4px 10px;border-radius:8px">
                    {{ $marketing['jumlah'] }} Unit
                  </div>
                </a>
              @empty
                <div class="text-muted text-center py-4">Belum ada penjualan marketing pada periode ini.</div>
              @endforelse
            </div>

            <!-- List Semua Waktu -->
            <div class="marketing-list" id="mktListSemua" style="display:none;">
              @forelse ($marketingStatsAll ?? $marketingStats as $index => $marketing)
                <a href="{{ $marketing['url'] ?? (($marketing['id'] ?? 0) > 0 ? route('beranda.detail-customer-marketing', $marketing['id']) : route('customer.index')) }}" class="marketing-item">
                  <span class="rank-badge {{ $index == 0 ? 'top-1' : ($index == 1 ? 'top-2' : ($index == 2 ? 'top-3' : '')) }}">{{ $index + 1 }}</span>
                  <span class="user-avatar-initials">{{ $marketing['inisial'] }}</span>
                  <div style="flex:1;min-width:0">
                    <div style="font-size:13px;font-weight:800;color:#0f172a;margin-bottom:2px">{{ $marketing['nama'] }}</div>
                    <div style="color:#64748b;font-size:11px">{{ ($marketing['id'] ?? 0) > 0 ? ($marketing['kode'] . ' · Marketing') : 'Non Marketing / Kantor' }}</div>
                  </div>
                  <div style="color:#10b981;font-weight:900;font-size:13px;background:rgba(16,185,129,0.08);padding:4px 10px;border-radius:8px">
                    {{ $marketing['jumlah'] }} Unit
                  </div>
                </a>
              @empty
                <div class="text-muted text-center py-4">Belum ada data marketing.</div>
              @endforelse
            </div>
          </div>
        </article>
        @endif
      </section>

      @if(!$isMarketingDashboard)
      <!-- STATISTIK PENGGUNAAN BANK (Visual Chart + Daftar Bank) -->
      <section class="panel">
        <div class="panel-body">
          <div class="section-head" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px">
            <h2><i class="fa-solid fa-building-columns text-primary"></i> Statistik Penggunaan Bank</h2>
            <span style="font-size:11.5px;color:#64748b"><i class="fa-solid fa-mouse-pointer mr-1 text-primary"></i> Klik nama bank untuk melihat data konsumen</span>
          </div>

          <div class="bank-analytics-grid">
            <div style="height:245px;position:relative">
              <canvas id="bankUsageChart"></canvas>
            </div>
            <div class="bank-list" style="max-height:260px">
              @forelse ($bankStats as $index => $bank)
                <a href="{{ route('beranda.detail-customer-bank', $bank['id']) }}" class="bank-item-row" style="text-decoration:none !important;color:inherit;cursor:pointer;">
                  <span class="rank-badge {{ $index === 0 ? 'top-1' : ($index === 1 ? 'top-2' : ($index === 2 ? 'top-3' : '')) }}">{{ $index + 1 }}</span>
                  <div style="min-width:0">
                    <div style="font-size:13.5px;font-weight:800;color:#0f172a;display:flex;align-items:center;gap:6px">
                      <span>{{ $bank['nama'] }}</span>
                      <i class="fa-solid fa-arrow-up-right-from-square text-primary" style="font-size:11px;opacity:0.7"></i>
                    </div>
                    <div style="height:4px;background:#e2e8f0;border-radius:999px;overflow:hidden;margin-top:4px;max-width:190px">
                      <div style="width:{{ min(100, $bank['persentase']) }}%;height:100%;background:linear-gradient(90deg,#3b82f6,#06b6d4);border-radius:999px"></div>
                    </div>
                  </div>
                  <div style="color:#0f172a;font-weight:800;font-size:13px;text-align:right">{{ $bank['jumlah'] }} Nasabah</div>
                  <div style="text-align:right">
                    <span class="badge badge-primary px-2 py-1 font-weight-bold" style="font-size:11px;border-radius:6px">{{ $bank['persentase'] }}%</span>
                  </div>
                </a>
              @empty
                <div class="text-muted text-center py-4">Belum ada penggunaan bank.</div>
              @endforelse
            </div>
          </div>
        </div>
      </section>

      <!-- GRAFIK ADMIN PEMBERKASAN -->
      <section class="panel">
        <div class="panel-body">
          <div class="section-head">
            <h2><i class="fa-solid fa-user-tie text-primary"></i> Grafik Admin Pemberkasan</h2>
            <div style="display:flex;gap:10px;align-items:center">
              <div>
                <label style="font-size:11px;font-weight:700;color:#64748b;margin-bottom:2px;display:block">Tahun</label>
                <select id="filterTahunAdmin" class="form-control form-control-sm" style="width:105px;border-radius:8px">
                  @foreach($availableYears as $year)
                    <option value="{{ $year }}" {{ $year == $currentYear ? 'selected' : '' }}>{{ $year }}</option>
                  @endforeach
                </select>
              </div>
              <div>
                <label style="font-size:11px;font-weight:700;color:#64748b;margin-bottom:2px;display:block">Status</label>
                <select id="filterStatusAdmin" class="form-control form-control-sm" style="width:150px;border-radius:8px">
                  <option value="semua" selected>Semua</option>
                  <option value="wawancara">Proses Bank</option>
                  <option value="sp3k">SP3K</option>
                  <option value="akad">Akad</option>
                </select>
              </div>
            </div>
          </div>

          <div class="chart-canvas-box" style="height:350px">
            <canvas id="adminPemberkasanChart"></canvas>
          </div>
        </div>
      </section>
      @endif

      <!-- REKAP DP & GRAFIK SUMBER PROSPEK (DINAMIS PER TAHUN & PERBANDINGAN YOY) -->
      <section class="panel">
        <div class="panel-body">
          <div class="section-head" style="flex-wrap:wrap;gap:12px">
            <div>
              <h2 id="spSectionTitle"><i class="fa-solid fa-bullhorn text-primary"></i> Rekap DP & Grafik Sumber Prospek (Tahun {{ $sumberTahun ?? 2026 }})</h2>
              <span id="spSectionSubtitle" style="font-size:12px;color:#64748b">Analisis kanal promosi efektif dan performa sumber prospek tahun {{ $sumberTahun ?? 2026 }} vs {{ $sumberCompareTahun ?? 2025 }}</span>
            </div>

            @php
              $selectedSumberBulan = $sumberBulan ?? 'semua';
              $selectedSumberTahun = $sumberTahun ?? 2026;
              $selectedCompareTahun = $sumberCompareTahun ?? ($selectedSumberTahun - 1);
              $sumberYearsList = $availableSumberYears ?? collect([2026, 2025, 2024]);
            @endphp
            <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
              <!-- Filter Tahun -->
              <div style="display:flex;align-items:center;gap:5px">
                <label style="font-size:12px;font-weight:700;color:#475569;margin:0">Tahun:</label>
                <select id="filterTahunSumber" class="form-control form-control-sm" style="width:95px;height:36px;border-radius:8px">
                  @foreach ($sumberYearsList as $yrOpt)
                    <option value="{{ $yrOpt }}" {{ (int)$selectedSumberTahun === (int)$yrOpt ? 'selected' : '' }}>{{ $yrOpt }}</option>
                  @endforeach
                </select>
              </div>

              <!-- Filter Tahun Pembanding -->
              <div style="display:flex;align-items:center;gap:5px">
                <label style="font-size:12px;font-weight:700;color:#475569;margin:0">Bandingkan:</label>
                <select id="filterCompareSumber" class="form-control form-control-sm" style="width:95px;height:36px;border-radius:8px">
                  @foreach ($sumberYearsList as $yrOpt)
                    <option value="{{ $yrOpt }}" {{ (int)$selectedCompareTahun === (int)$yrOpt ? 'selected' : '' }}>{{ $yrOpt }}</option>
                  @endforeach
                </select>
              </div>

              <!-- Filter Bulan -->
              <div style="display:flex;align-items:center;gap:5px">
                <label style="font-size:12px;font-weight:700;color:#475569;margin:0">Bulan:</label>
                <select id="filterBulanSumber" class="form-control form-control-sm" style="width:165px;height:36px;border-radius:8px">
                  <option value="semua" {{ $selectedSumberBulan === 'semua' ? 'selected' : '' }}>Semua Bulan (YTD)</option>
                  @foreach ([1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'] as $mVal => $mText)
                    <option value="{{ $mVal }}" {{ (string)$selectedSumberBulan === (string)$mVal ? 'selected' : '' }}>{{ $mText }}</option>
                  @endforeach
                </select>
              </div>

              <!-- View Switcher Toggle -->
              <div class="btn-group" role="group" style="box-shadow:0 1px 3px rgba(0,0,0,0.06);border-radius:8px;overflow:hidden">
                <button type="button" class="btn btn-sm btn-primary" id="btnToggleChart" style="padding:6px 14px;font-size:12px;font-weight:700">
                  <i class="fa-solid fa-chart-column mr-1"></i> Grafik Batang
                </button>
                <button type="button" class="btn btn-sm btn-outline-primary" id="btnToggleTable" style="padding:6px 14px;font-size:12px;font-weight:700">
                  <i class="fa-solid fa-table-cells mr-1"></i> Tabel Rekap
                </button>
              </div>
            </div>
          </div>

          @php
            $yoyPositive = ($yoySummary['growth'] ?? 0) >= 0;
            $yoySign = ($yoySummary['growth'] ?? 0) > 0 ? '+' : '';
            $yoyColor = $yoyPositive ? '#10b981' : '#dc2626';
            $yoyIcon = $yoyPositive ? 'fa-arrow-trend-up' : 'fa-arrow-trend-down';
          @endphp
          <!-- Highlight Metric Badges -->
          <div style="display:grid;grid-template-columns:repeat(4, 1fr);gap:12px;margin-bottom:18px">
            <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:12px 16px">
              <span style="font-size:10.5px;font-weight:700;color:#64748b;text-transform:uppercase">Total Prospek (Periode)</span>
              <div style="font-size:22px;font-weight:900;color:#0f172a" id="spBadgeTotal">{{ $yoySummary['total_main'] ?? $yoySummary['total_2026'] }} <small style="font-size:11px;font-weight:600;color:#64748b">Unit</small></div>
              <span style="font-size:10.5px;color:#10b981;font-weight:700" id="spBadgeLabel">Tahun {{ $selectedSumberTahun }} (Semua Bulan)</span>
            </div>
            <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:12px 16px">
              <span style="font-size:10.5px;font-weight:700;color:#64748b;text-transform:uppercase">Sumber Tertinggi</span>
              <div style="font-size:18px;font-weight:900;color:#2563eb" id="spBadgeTop">-</div>
              <span style="font-size:10.5px;color:#64748b">Penyumbang Terbesar</span>
            </div>
            <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:12px 16px">
              <span style="font-size:10.5px;font-weight:700;color:#64748b;text-transform:uppercase">Rata-rata per Bulan</span>
              <div style="font-size:22px;font-weight:900;color:#059669" id="spBadgeRata">{{ $yoySummary['rata_main'] ?? $yoySummary['rata_2026'] }} <small style="font-size:11px;font-weight:600;color:#64748b">Unit/Bln</small></div>
              <span style="font-size:10.5px;color:#64748b" id="spBadgeRataSub">Tahun {{ $selectedSumberTahun }} (12 Bulan)</span>
            </div>
            <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:12px 16px">
              <span style="font-size:10.5px;font-weight:700;color:#64748b;text-transform:uppercase" id="spBadgeYoyTitle">Pertumbuhan YoY (vs {{ $selectedCompareTahun }})</span>
              <div style="font-size:22px;font-weight:900;color:{{ $yoyColor }}" id="spBadgeYoyMain">{{ $yoySign }}{{ $yoySummary['growth'] }} <small style="font-size:11px;font-weight:600;color:{{ $yoyColor }}">({{ $yoySign }}{{ $yoySummary['growth_pct'] }}%)</small></div>
              <span style="font-size:10.5px;color:{{ $yoyColor }};font-weight:700" id="spBadgeYoySub"><i class="fa-solid {{ $yoyIcon }} mr-1"></i> {{ $yoySummary['total_compare'] ?? $yoySummary['total_2025'] }} ({{ $selectedCompareTahun }}) &rarr; {{ $yoySummary['total_main'] ?? $yoySummary['total_2026'] }} ({{ $selectedSumberTahun }})</span>
            </div>
          </div>

          <!-- Chart View Container -->
          <div id="wrapperChartSumber" class="chart-canvas-box" style="height:350px">
            <canvas id="sumberProspekChart"></canvas>
          </div>

          <!-- Table View Container -->
          <div id="wrapperTableSumber" style="display:none;overflow-x:auto;margin-top:10px">
            <table class="table-sumber-matrix">
              <thead>
                <tr style="background:#e0f2fe">
                  <th rowspan="2" style="width:36px">NO</th>
                  <th rowspan="2" style="text-align:left;min-width:160px">MARKETING / SUMBER</th>
                  <th colspan="12" style="background:#bae6fd;color:#0369a1">BULAN TAHUN <span id="spTblYearHeader">{{ $selectedSumberTahun }}</span></th>
                  <th rowspan="2" style="background:#fed7aa;color:#9a3412">TOTAL</th>
                  <th rowspan="2" style="background:#fef08a;color:#854d0e">RATA-RATA</th>
                  <th colspan="4" style="background:#fbcfe8;color:#9d174d">YEAR ON YEAR (<span id="spTblCompareRange">{{ $selectedCompareTahun }} vs {{ $selectedSumberTahun }}</span>)</th>
                </tr>
                <tr>
                  <th>JAN</th><th>FEB</th><th>MAR</th><th>APR</th><th>MEI</th><th>JUN</th>
                  <th>JUL</th><th>AUG</th><th>SEP</th><th>OKT</th><th>NOV</th><th>DES</th>
                  <th style="background:#fdf2f8" id="spTblColCompare">{{ $selectedCompareTahun }}</th>
                  <th style="background:#fdf2f8" id="spTblColMain">{{ $selectedSumberTahun }}</th>
                  <th style="background:#fdf2f8">GROWTH</th>
                  <th style="background:#fdf2f8">RATA-RATA</th>
                </tr>
              </thead>
              <tbody id="spTableBody">
                @php $no = 1; @endphp
                @foreach($sumberMatrix as $srcName => $data)
                  <tr>
                    <td>{{ $no++ }}</td>
                    <td style="text-align:left;font-weight:700">
                      {{ $srcName }}
                    </td>
                    <td>{{ $data['jan'] ?: '-' }}</td>
                    <td>{{ $data['feb'] ?: '-' }}</td>
                    <td>{{ $data['mar'] ?: '-' }}</td>
                    <td>{{ $data['apr'] ?: '-' }}</td>
                    <td>{{ $data['mei'] ?: '-' }}</td>
                    <td>{{ $data['jun'] ?: '-' }}</td>
                    <td style="{{ $data['jul'] > 0 ? 'background:#f0fdf4;font-weight:700' : '' }}">{{ $data['jul'] ?: '-' }}</td>
                    <td>{{ $data['aug'] ?: '-' }}</td>
                    <td>{{ $data['sep'] ?: '-' }}</td>
                    <td>{{ $data['okt'] ?: '-' }}</td>
                    <td>{{ $data['nov'] ?: '-' }}</td>
                    <td>{{ $data['des'] ?: '-' }}</td>
                    <td style="font-weight:800;color:#0f172a;background:#fff7ed">{{ $data['y_main'] ?? $data['y2026'] }}</td>
                    <td style="font-weight:700;color:#0f172a;background:#fefce8">{{ number_format($data['rata_rata'], 1) }}</td>
                    <td>{{ $data['y_compare'] ?? $data['y2025'] }}</td>
                    <td style="font-weight:700">{{ $data['y_main'] ?? $data['y2026'] }}</td>
                    <td style="font-weight:800;color:{{ $data['growth'] >= 0 ? '#10b981' : '#dc2626' }}">
                      {{ $data['growth'] > 0 ? '+' : '' }}{{ $data['growth'] }}
                    </td>
                    <td style="font-weight:700;color:{{ $data['growth_rata'] >= 0 ? '#10b981' : '#dc2626' }}">
                      {{ $data['growth_rata'] > 0 ? '+' : '' }}{{ number_format($data['growth_rata'], 1) }}
                    </td>
                  </tr>
                @endforeach
                <tr class="total-row">
                  <td colspan="2" style="text-align:center;font-weight:900">TOTAL</td>
                  @foreach(range(1, 12) as $m)
                    <td style="font-weight:900;color:#1d4ed8">{{ $monthlyTotals[$m] ?? 0 }}</td>
                  @endforeach
                  <td style="font-weight:900;color:#c2410c;background:#fed7aa">{{ $yoySummary['total_main'] ?? $yoySummary['total_2026'] }}</td>
                  <td style="font-weight:900;color:#854d0e;background:#fef08a">{{ $yoySummary['rata_main'] ?? $yoySummary['rata_2026'] }}</td>
                  <td style="font-weight:900">{{ $yoySummary['total_compare'] ?? $yoySummary['total_2025'] }}</td>
                  <td style="font-weight:900">{{ $yoySummary['total_main'] ?? $yoySummary['total_2026'] }}</td>
                  <td style="font-weight:900;color:{{ $yoyColor }}">{{ $yoySign }}{{ $yoySummary['growth'] }}</td>
                  <td style="font-weight:900;color:{{ $yoyColor }}">{{ $yoySummary['growth_rata'] > 0 ? '+' : '' }}{{ $yoySummary['growth_rata'] }}</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </section>

    </div>
  </main>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    let salesChart;
    const labelsBulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

    // Custom Glowing Wave + Endpoint Marker Plugin (Ref 4 Style)
    const glowingWavePlugin = {
        id: 'glowingWavePlugin',
        beforeDatasetDraw(chart, args) {
            if (chart.canvas.id !== 'projectWaveChart') return;
            const ctx = chart.ctx;
            ctx.save();
            ctx.shadowColor = args.meta.dataset.options.borderColor || '#38bdf8';
            ctx.shadowBlur = 12;
            ctx.shadowOffsetX = 0;
            ctx.shadowOffsetY = 3;
        },
        afterDatasetDraw(chart, args) {
            if (chart.canvas.id !== 'projectWaveChart') return;
            const ctx = chart.ctx;
            ctx.restore();

            const pts = args.meta.data || [];
            if (pts.length > 0) {
                const lastPt = pts[pts.length - 1];
                const col = args.meta.dataset.options.borderColor || '#ffffff';
                ctx.save();
                ctx.beginPath();
                ctx.arc(lastPt.x, lastPt.y, 5.5, 0, Math.PI * 2);
                ctx.fillStyle = '#ffffff';
                ctx.shadowColor = col;
                ctx.shadowBlur = 14;
                ctx.fill();
                ctx.lineWidth = 2;
                ctx.strokeStyle = col;
                ctx.stroke();
                ctx.restore();
            }
        }
    };
    if (typeof Chart !== 'undefined') {
        Chart.register(glowingWavePlugin);
    }

    function initExecutiveCharts() {
        const baData = @json($bookingVsAkadChart ?? ['labels' => [], 'booking' => [], 'akad' => []]);
        const pipeData = @json($pipelineDonutChart ?? ['labels' => [], 'data' => []]);
        const waveData = @json($projectTrendChart ?? ['labels' => [], 'series' => [], 'akad_series' => []]);
        const bankRaw = @json($bankStats ?? []);

        // 1. Hero Sparkline (Personal Role) & Unit Status Mini Bar (Admin / Manager)
        const spkEl = document.getElementById('sparklineBooking');
        if (spkEl && baData.labels && baData.labels.length) {
            const sCtx = spkEl.getContext('2d');
            const sGrad = sCtx.createLinearGradient(0, 0, 0, 48);
            sGrad.addColorStop(0, 'rgba(110, 231, 183, 0.5)');
            sGrad.addColorStop(1, 'rgba(110, 231, 183, 0.0)');
            new Chart(sCtx, {
                type: 'line',
                data: {
                    labels: baData.labels,
                    datasets: [{
                        data: baData.booking,
                        borderColor: '#6ee7b7',
                        borderWidth: 2.5,
                        backgroundColor: sGrad,
                        fill: true,
                        tension: 0.45,
                        pointRadius: 0,
                        pointHoverRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false }, tooltip: { enabled: true } },
                    scales: { x: { display: false }, y: { display: false, beginAtZero: true } }
                }
            });
        }

        const spkUnitEl = document.getElementById('sparklineUnitStatus');
        if (spkUnitEl) {
            const uCtx = spkUnitEl.getContext('2d');
            const uStocks = @json($unitProgressSummary['project_stocks'] ?? []);
            new Chart(uCtx, {
                type: 'bar',
                data: {
                    labels: uStocks.length ? uStocks.map(p => p.nama) : ['Terjual', 'Proses', 'Ready'],
                    datasets: [
                        {
                            label: 'Terjual',
                            data: uStocks.length ? uStocks.map(p => p.terjual) : [{{ $summaryMetrics['unit_terjual'] ?? 0 }}],
                            backgroundColor: '#34d399',
                            borderRadius: 4
                        },
                        {
                            label: 'Ready',
                            data: uStocks.length ? uStocks.map(p => p.ready) : [{{ $summaryMetrics['unit_ready'] ?? 0 }}],
                            backgroundColor: '#38bdf8',
                            borderRadius: 4
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false }, tooltip: { enabled: true } },
                    scales: { x: { display: false }, y: { display: false, beginAtZero: true } }
                }
            });
        }

        // 2. Booking vs Akad 6 Bulan (Ref 2 Rounded Stacked/Grouped Bar)
        const baEl = document.getElementById('bookingVsAkadChart');
        if (baEl) {
            const bCtx = baEl.getContext('2d');
            new Chart(bCtx, {
                type: 'bar',
                data: {
                    labels: baData.labels || [],
                    datasets: [
                        {
                            label: 'Booking Terverifikasi',
                            data: baData.booking || [],
                            backgroundColor: '#10b981',
                            borderRadius: 6,
                            barPercentage: 0.65,
                        },
                        {
                            label: 'Akad Kredit',
                            data: baData.akad || [],
                            backgroundColor: '#6366f1',
                            borderRadius: 6,
                            barPercentage: 0.65,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { boxWidth: 10, usePointStyle: true, font: { family: 'Plus Jakarta Sans', size: 11, weight: '700' } }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(15, 23, 42, 0.92)',
                            padding: 10,
                            cornerRadius: 8
                        }
                    },
                    scales: {
                        y: { beginAtZero: true, ticks: { stepSize: 1, precision: 0 }, grid: { color: 'rgba(226, 232, 240, 0.6)' } },
                        x: { grid: { display: false }, ticks: { font: { family: 'Plus Jakarta Sans', size: 11, weight: '700' } } }
                    }
                }
            });
        }

        // 3. Komposisi Pipeline Doughnut
        const pdEl = document.getElementById('pipelineDonutChart');
        if (pdEl) {
            const pdCtx = pdEl.getContext('2d');
            new Chart(pdCtx, {
                type: 'doughnut',
                data: {
                    labels: pipeData.labels || [],
                    datasets: [{
                        data: pipeData.data || [],
                        backgroundColor: ['#f43f5e', '#0284c7', '#06b6d4', '#10b981', '#f59e0b', '#ec4899', '#7c3aed', '#3b82f6'],
                        borderWidth: 2,
                        borderColor: '#ffffff',
                        hoverOffset: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '62%',
                    plugins: {
                        legend: {
                            position: 'right',
                            labels: { boxWidth: 10, usePointStyle: true, font: { family: 'Plus Jakarta Sans', size: 10.5, weight: '600' } }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(15, 23, 42, 0.92)',
                            padding: 10,
                            cornerRadius: 8
                        }
                    }
                }
            });
        }

        // 4. Glowing Multi-Line Wave Chart (Ref 4 Style)
        const wEl = document.getElementById('projectWaveChart');
        if (wEl) {
            const wCtx = wEl.getContext('2d');
            const waveDatasets = [];
            (waveData.series || []).forEach(function(ser) {
                const grad = wCtx.createLinearGradient(0, 0, 0, 260);
                grad.addColorStop(0, ser.fillTop || 'rgba(56, 189, 248, 0.25)');
                grad.addColorStop(1, 'rgba(15, 23, 42, 0)');
                waveDatasets.push({
                    label: ser.short_name || ser.name,
                    data: ser.data || [],
                    borderColor: ser.color || '#06b6d4',
                    backgroundColor: grad,
                    borderWidth: 2.8,
                    fill: true,
                    tension: 0.44,
                    pointRadius: 2.5,
                    pointHoverRadius: 6,
                    pointBackgroundColor: ser.color || '#06b6d4',
                });
            });

            if (waveData.akad_series) {
                const aGrad = wCtx.createLinearGradient(0, 0, 0, 260);
                aGrad.addColorStop(0, 'rgba(250, 204, 21, 0.24)');
                aGrad.addColorStop(1, 'rgba(15, 23, 42, 0)');
                waveDatasets.push({
                    label: 'Akad Kredit',
                    data: waveData.akad_series,
                    borderColor: '#facc15',
                    backgroundColor: aGrad,
                    borderWidth: 2.6,
                    borderDash: [5, 4],
                    fill: true,
                    tension: 0.44,
                    pointRadius: 2.5,
                    pointHoverRadius: 6,
                    pointBackgroundColor: '#facc15',
                });
            }

            new Chart(wCtx, {
                type: 'line',
                data: {
                    labels: waveData.labels || labelsBulan,
                    datasets: waveDatasets
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: 'rgba(15, 23, 42, 0.95)',
                            borderColor: 'rgba(56, 189, 248, 0.35)',
                            borderWidth: 1,
                            padding: 12,
                            cornerRadius: 10,
                            titleFont: { family: 'Plus Jakarta Sans', weight: 'bold' },
                            bodyFont: { family: 'Plus Jakarta Sans' }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { stepSize: 2, precision: 0, color: '#94a3b8', font: { family: 'Plus Jakarta Sans', size: 11 } },
                            grid: { color: 'rgba(148, 163, 184, 0.14)' }
                        },
                        x: {
                            ticks: { color: '#cbd5e1', font: { family: 'Plus Jakarta Sans', size: 11, weight: '700' } },
                            grid: { color: 'rgba(148, 163, 184, 0.08)' }
                        }
                    }
                }
            });
        }

        // 5. Statistik Penggunaan Bank Visual Chart
        const bkEl = document.getElementById('bankUsageChart');
        if (bkEl && bankRaw && bankRaw.length) {
            const bkCtx = bkEl.getContext('2d');
            new Chart(bkCtx, {
                type: 'polarArea',
                data: {
                    labels: bankRaw.map(b => b.nama),
                    datasets: [{
                        data: bankRaw.map(b => b.jumlah),
                        backgroundColor: [
                            'rgba(59, 130, 246, 0.78)',
                            'rgba(16, 185, 129, 0.78)',
                            'rgba(245, 158, 11, 0.78)',
                            'rgba(139, 92, 246, 0.78)',
                            'rgba(244, 63, 94, 0.78)',
                            'rgba(6, 182, 212, 0.78)'
                        ],
                        borderColor: '#ffffff',
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { boxWidth: 10, usePointStyle: true, font: { family: 'Plus Jakarta Sans', size: 11, weight: '600' } }
                        }
                    },
                    scales: {
                        r: { ticks: { display: false }, grid: { color: 'rgba(148, 163, 184, 0.2)' } }
                    }
                }
            });
        }
    }

    function initChart(data) {
        const ctx = document.getElementById('salesChart').getContext('2d');
        if (salesChart) salesChart.destroy();

        // Create sleek gradient fill
        const gradient = ctx.createLinearGradient(0, 0, 0, 300);
        gradient.addColorStop(0, 'rgba(59, 130, 246, 0.9)');
        gradient.addColorStop(1, 'rgba(99, 102, 241, 0.25)');

        salesChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labelsBulan,
                datasets: [{
                    label: 'Penjualan',
                    data: data,
                    backgroundColor: gradient,
                    borderColor: '#3b82f6',
                    borderWidth: 1.5,
                    borderRadius: 8,
                    barPercentage: 0.55,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                onClick: function(evt, elements) {
                    if (elements.length > 0) {
                        var index = elements[0].index;
                        var bulan = index + 1;
                        var tahun = $('#filterTahun').val();
                        var status = $('#filterStatus').val();
                        var url = '{{ route("beranda.detail-grafik") }}?tahun=' + tahun + '&bulan=' + bulan + '&status=' + status;
                        window.open(url, '_blank');
                    }
                },
                onHover: function(evt, elements) {
                    evt.native.target.style.cursor = elements.length > 0 ? 'pointer' : 'default';
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: 'rgba(15, 23, 42, 0.9)',
                        titleFont: { family: 'Plus Jakarta Sans', weight: 'bold' },
                        bodyFont: { family: 'Plus Jakarta Sans' },
                        padding: 10,
                        cornerRadius: 8,
                        callbacks: {
                            label: function(ctx) {
                                return ctx.parsed.y + ' unit terjual';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1, precision: 0, font: { family: 'Plus Jakarta Sans' } },
                        grid: { color: 'rgba(226, 232, 240, 0.7)' }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { font: { family: 'Plus Jakarta Sans', weight: '600' } }
                    }
                }
            }
        });
    }

    function loadChartData() {
        const tahun = $('#filterTahun').val();
        const status = $('#filterStatus').val();

        $.ajax({
            url: '{{ route("beranda.chart-data") }}',
            type: 'GET',
            data: { tahun: tahun, status: status },
            success: function(response) {
                initChart(response.data);
            }
        });
    }

    $(document).ready(function() {
        $('#filterTahun').select2({
            theme: "bootstrap4",
            minimumResultsForSearch: Infinity,
        });
        $('#filterStatus').select2({
            theme: "bootstrap4",
            minimumResultsForSearch: Infinity,
        });
        $('#filterTahunAdmin').select2({
            theme: "bootstrap4",
            minimumResultsForSearch: Infinity,
        });
        $('#filterStatusAdmin').select2({
            theme: "bootstrap4",
            minimumResultsForSearch: Infinity,
        });
        $('#filterTahunSumber').select2({
            theme: "bootstrap4",
            minimumResultsForSearch: Infinity,
        });
        $('#filterCompareSumber').select2({
            theme: "bootstrap4",
            minimumResultsForSearch: Infinity,
        });
        $('#filterBulanSumber').select2({
            theme: "bootstrap4",
            minimumResultsForSearch: Infinity,
        });

        // Resume Proyek Tabs
        $(document).on('click', '.resume-tab-btn', function() {
            $('.resume-tab-btn').removeClass('active');
            $(this).addClass('active');
            var target = $(this).data('target');
            $('.resume-pane').hide();
            $('#' + target).fadeIn(200);
        });

        // Sumber Prospek Toggle Chart / Table
        $('#btnToggleChart').on('click', function() {
            $(this).removeClass('btn-outline-primary').addClass('btn-primary');
            $('#btnToggleTable').removeClass('btn-primary').addClass('btn-outline-primary');
            $('#wrapperChartSumber').show();
            $('#wrapperTableSumber').hide();
        });

        $('#btnToggleTable').on('click', function() {
            $(this).removeClass('btn-outline-primary').addClass('btn-primary');
            $('#btnToggleChart').removeClass('btn-primary').addClass('btn-outline-primary');
            $('#wrapperChartSumber').hide();
            $('#wrapperTableSumber').fadeIn(200);
        });

        initExecutiveCharts();
        loadChartData();

        $('#filterTahun, #filterStatus').on('change', function() {
            loadChartData();
        });

        if (document.getElementById('adminPemberkasanChart')) {
            loadAdminPemberkasanChart();
            $('#filterTahunAdmin, #filterStatusAdmin').on('change', function() {
                loadAdminPemberkasanChart();
            });
        }

        $(document).on('click', '.mkt-cust-tab', function() {
            const filter = $(this).data('filter');
            $('.mkt-cust-tab').removeClass('btn-primary').addClass('btn-light').css('color', '#64748b');
            $(this).removeClass('btn-light').addClass('btn-primary').css('color', '#fff');
            if (filter === 'all') {
                $('.my-cust-row').show();
            } else {
                $('.my-cust-row').hide();
                $('.my-cust-row[data-group="' + filter + '"]').show();
            }
        });

        loadSumberProspekChart();
        $('#filterTahunSumber').on('change', function() {
            const newYear = parseInt($(this).val(), 10);
            const autoCompare = String(newYear - 1);
            if ($('#filterCompareSumber option[value="' + autoCompare + '"]').length > 0) {
                $('#filterCompareSumber').val(autoCompare).trigger('change.select2');
            }
            loadSumberProspekChart();
        });
        $('#filterCompareSumber, #filterBulanSumber').on('change', function() {
            loadSumberProspekChart();
        });
    });

    let sumberProspekChart;
    const spGradients = [
        '#3b82f6', '#ef4444', '#10b981', '#f59e0b',
        '#8b5cf6', '#ec4899', '#06b6d4', '#eab308', '#6366f1'
    ];

    function loadSumberProspekChart() {
        const tahun = $('#filterTahunSumber').val();
        const compareTahun = $('#filterCompareSumber').val();
        const bulan = $('#filterBulanSumber').val();
        $.ajax({
            url: '{{ route("beranda.sumber-prospek-data") }}',
            type: 'GET',
            data: { tahun: tahun, compare_tahun: compareTahun, bulan: bulan },
            success: function(response) {
                renderSumberProspekChart(response.labels, response.data);
                updateSumberProspekSummaryAndTable(response);
            }
        });
    }

    function updateSumberProspekSummaryAndTable(response) {
        const tahun = response.tahun || $('#filterTahunSumber').val();
        const compareTahun = response.compare_tahun || $('#filterCompareSumber').val();
        const yoy = response.yoy_summary || {};

        $('#spSectionTitle').html('<i class="fa-solid fa-bullhorn text-primary"></i> Rekap DP & Grafik Sumber Prospek (Tahun ' + tahun + ')');
        $('#spSectionSubtitle').text('Analisis kanal promosi efektif dan performa sumber prospek tahun ' + tahun + ' vs ' + compareTahun);

        if (response.total !== undefined) {
            $('#spBadgeTotal').html(response.total + ' <small style="font-size:11px;font-weight:600;color:#64748b">Unit</small>');
        }
        if (response.top_source !== undefined) {
            $('#spBadgeTop').text(response.top_source);
        }
        if (response.periode_label !== undefined) {
            $('#spBadgeLabel').text(response.periode_label);
        }

        if (yoy.rata_main !== undefined) {
            $('#spBadgeRata').html(yoy.rata_main + ' <small style="font-size:11px;font-weight:600;color:#64748b">Unit/Bln</small>');
            $('#spBadgeRataSub').text('Tahun ' + tahun + ' (12 Bulan)');
        }

        if (yoy.growth !== undefined) {
            const isPos = parseFloat(yoy.growth) >= 0;
            const sign = parseFloat(yoy.growth) > 0 ? '+' : '';
            const clr = isPos ? '#10b981' : '#dc2626';
            const iconCls = isPos ? 'fa-arrow-trend-up' : 'fa-arrow-trend-down';

            $('#spBadgeYoyTitle').text('Pertumbuhan YoY (vs ' + compareTahun + ')');
            $('#spBadgeYoyMain')
                .css('color', clr)
                .html(sign + yoy.growth + ' <small style="font-size:11px;font-weight:600;color:' + clr + '">(' + sign + yoy.growth_pct + '%)</small>');
            $('#spBadgeYoySub')
                .css('color', clr)
                .html('<i class="fa-solid ' + iconCls + ' mr-1"></i> ' + yoy.total_compare + ' (' + compareTahun + ') &rarr; ' + yoy.total_main + ' (' + tahun + ')');
        }

        // Sync Tabel Rekap headers & rows dynamically
        if (response.matrix && response.monthly_totals) {
            $('#spTblYearHeader').text(tahun);
            $('#spTblCompareRange').text(compareTahun + ' vs ' + tahun);
            $('#spTblColCompare').text(compareTahun);
            $('#spTblColMain').text(tahun);

            const mKeys = ['jan', 'feb', 'mar', 'apr', 'mei', 'jun', 'jul', 'aug', 'sep', 'okt', 'nov', 'des'];
            let tbodyHtml = '';
            let no = 1;
            Object.keys(response.matrix).forEach(function(srcName) {
                const row = response.matrix[srcName];
                const g = parseFloat(row.growth || 0);
                const gr = parseFloat(row.growth_rata || 0);
                const gColor = g >= 0 ? '#10b981' : '#dc2626';
                const grColor = gr >= 0 ? '#10b981' : '#dc2626';
                const gSign = g > 0 ? '+' : '';
                const grSign = gr > 0 ? '+' : '';

                tbodyHtml += '<tr>';
                tbodyHtml += '<td>' + (no++) + '</td>';
                tbodyHtml += '<td style="text-align:left;font-weight:700">' + srcName + '</td>';
                mKeys.forEach(function(mk) {
                    const val = parseInt(row[mk] || 0, 10);
                    const hl = (mk === 'jul' && val > 0) ? 'background:#f0fdf4;font-weight:700' : '';
                    tbodyHtml += '<td style="' + hl + '">' + (val > 0 ? val : '-') + '</td>';
                });
                tbodyHtml += '<td style="font-weight:800;color:#0f172a;background:#fff7ed">' + (row.y_main ?? 0) + '</td>';
                tbodyHtml += '<td style="font-weight:700;color:#0f172a;background:#fefce8">' + Number(row.rata_rata || 0).toFixed(1) + '</td>';
                tbodyHtml += '<td>' + (row.y_compare ?? 0) + '</td>';
                tbodyHtml += '<td style="font-weight:700">' + (row.y_main ?? 0) + '</td>';
                tbodyHtml += '<td style="font-weight:800;color:' + gColor + '">' + gSign + g + '</td>';
                tbodyHtml += '<td style="font-weight:700;color:' + grColor + '">' + grSign + gr.toFixed(1) + '</td>';
                tbodyHtml += '</tr>';
            });

            const totPos = parseFloat(yoy.growth || 0) >= 0;
            const totClr = totPos ? '#10b981' : '#dc2626';
            const totSign = parseFloat(yoy.growth || 0) > 0 ? '+' : '';
            const totRataSign = parseFloat(yoy.growth_rata || 0) > 0 ? '+' : '';

            tbodyHtml += '<tr class="total-row">';
            tbodyHtml += '<td colspan="2" style="text-align:center;font-weight:900">TOTAL</td>';
            for (let m = 1; m <= 12; m++) {
                tbodyHtml += '<td style="font-weight:900;color:#1d4ed8">' + (response.monthly_totals[m] ?? 0) + '</td>';
            }
            tbodyHtml += '<td style="font-weight:900;color:#c2410c;background:#fed7aa">' + (yoy.total_main ?? 0) + '</td>';
            tbodyHtml += '<td style="font-weight:900;color:#854d0e;background:#fef08a">' + (yoy.rata_main ?? 0) + '</td>';
            tbodyHtml += '<td style="font-weight:900">' + (yoy.total_compare ?? 0) + '</td>';
            tbodyHtml += '<td style="font-weight:900">' + (yoy.total_main ?? 0) + '</td>';
            tbodyHtml += '<td style="font-weight:900;color:' + totClr + '">' + totSign + (yoy.growth ?? 0) + '</td>';
            tbodyHtml += '<td style="font-weight:900;color:' + totClr + '">' + totRataSign + (yoy.growth_rata ?? 0) + '</td>';
            tbodyHtml += '</tr>';

            $('#spTableBody').html(tbodyHtml);
        }
    }

    function renderSumberProspekChart(labels, data) {
        const ctx = document.getElementById('sumberProspekChart').getContext('2d');
        if (sumberProspekChart) sumberProspekChart.destroy();

        sumberProspekChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Jumlah',
                    data: data,
                    backgroundColor: spGradients.slice(0, labels.length),
                    borderWidth: 0,
                    borderRadius: 8,
                    barPercentage: 0.6,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: 'rgba(15, 23, 42, 0.9)',
                        titleFont: { family: 'Plus Jakarta Sans', weight: 'bold' },
                        bodyFont: { family: 'Plus Jakarta Sans' },
                        padding: 10,
                        cornerRadius: 8,
                        callbacks: {
                            label: function(ctx) {
                                return ctx.parsed.y + ' data prospek';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1, precision: 0, font: { family: 'Plus Jakarta Sans' } },
                        grid: { color: 'rgba(226, 232, 240, 0.7)' }
                    },
                    x: {
                        grid: { display: false },
                        ticks: {
                            maxRotation: 45,
                            minRotation: 0,
                            font: { family: 'Plus Jakarta Sans', size: 11, weight: '600' }
                        }
                    }
                }
            }
        });
    }

    let adminPemberkasanChart;
    const apPalette = [
        '#3b82f6', '#ef4444', '#10b981', '#f59e0b',
        '#8b5cf6', '#ec4899', '#06b6d4', '#eab308'
    ];

    function loadAdminPemberkasanChart() {
        const tahun = $('#filterTahunAdmin').val();
        const status = $('#filterStatusAdmin').val();

        $.ajax({
            url: '{{ route("beranda.admin-pemberkasan-data") }}',
            type: 'GET',
            data: { tahun: tahun, status: status },
            success: function(response) {
                renderAdminPemberkasanChart(response.labels, response.data, response.ids);
            }
        });
    }

    function renderAdminPemberkasanChart(labels, data, ids) {
        const ctx = document.getElementById('adminPemberkasanChart').getContext('2d');
        if (adminPemberkasanChart) adminPemberkasanChart.destroy();

        adminPemberkasanChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Jumlah',
                    data: data,
                    backgroundColor: apPalette.slice(0, labels.length),
                    borderWidth: 0,
                    borderRadius: 8,
                    barPercentage: 0.6,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                onClick: function(evt, elements) {
                    if (elements.length > 0) {
                        var index = elements[0].index;
                        var id = ids[index];
                        if (id) {
                            window.location.href = '{{ route("beranda.detail-customer-admin-pemberkasan", "__ID__") }}'.replace('__ID__', id);
                        }
                    }
                },
                onHover: function(evt, elements) {
                    evt.native.target.style.cursor = elements.length > 0 ? 'pointer' : 'default';
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: 'rgba(15, 23, 42, 0.9)',
                        titleFont: { family: 'Plus Jakarta Sans', weight: 'bold' },
                        bodyFont: { family: 'Plus Jakarta Sans' },
                        padding: 10,
                        cornerRadius: 8,
                        callbacks: {
                            label: function(ctx) {
                                return ctx.parsed.y + ' unit ditangani';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1, precision: 0, font: { family: 'Plus Jakarta Sans' } },
                        grid: { color: 'rgba(226, 232, 240, 0.7)' }
                    },
                    x: {
                        grid: { display: false },
                        ticks: {
                            maxRotation: 45,
                            minRotation: 0,
                            font: { family: 'Plus Jakarta Sans', size: 11, weight: '600' }
                        }
                    }
                }
            }
        });
    }
    function toggleMktCustomFilter() {
        $('#mktCustomFilterPanel').slideToggle(200);
    }

    function switchMktCustomMode(mode) {
        if (mode === 'date') {
            $('#mktDateInputs').css('display', 'flex');
            $('#mktMonthInputs').hide();
        } else {
            $('#mktDateInputs').hide();
            $('#mktMonthInputs').css('display', 'flex');
        }
    }

    function switchMarketingFilter(mode) {
        $('#mktCustomFilterPanel').slideUp(150);
        $('#mktCustomActiveLabel').hide();
        $('#mktListCustom').hide();

        if (mode === 'bulan') {
            $('#mktListBulan').fadeIn(150);
            $('#mktListSemua').hide();
            $('#btnMktBulan').removeClass('btn-light').addClass('btn-primary active').css('color', '#fff');
            $('#btnMktSemua, #btnMktCustom').removeClass('btn-primary active').addClass('btn-light').css('color', '#64748b');
            $('#mktTotalBadge').text('Total: ' + ($('#mktTotalBadge').data('total-bulan') || 0) + ' Unit');
        } else if (mode === 'semua') {
            $('#mktListBulan').hide();
            $('#mktListSemua').fadeIn(150);
            $('#btnMktSemua').removeClass('btn-light').addClass('btn-primary active').css('color', '#fff');
            $('#btnMktBulan, #btnMktCustom').removeClass('btn-primary active').addClass('btn-light').css('color', '#64748b');
            $('#mktTotalBadge').text('Total: ' + ($('#mktTotalBadge').data('total-semua') || 0) + ' Unit');
        }
    }

    function applyMktCustomFilter() {
        var mode = $('input[name="mktFilterMode"]:checked').val();
        var params = {};
        var labelText = '';

        if (mode === 'date') {
            var sDate = $('#mktStartDate').val();
            var eDate = $('#mktEndDate').val();
            if (!sDate || !eDate) {
                alert('Silakan pilih tanggal mulai dan tanggal akhir.');
                return;
            }
            params = {
                filter_type: 'custom_date',
                start_date: sDate,
                end_date: eDate
            };
            labelText = 'Rentang Tanggal: ' + sDate + ' s/d ' + eDate;
        } else {
            var sm = $('#mktStartMonth').val();
            var sy = $('#mktStartYear').val();
            var em = $('#mktEndMonth').val();
            var ey = $('#mktEndYear').val();
            params = {
                filter_type: 'custom_month',
                start_month: sm,
                start_year: sy,
                end_month: em,
                end_year: ey
            };
            labelText = 'Rentang Bulan: ' + $('#mktStartMonth option:selected').text() + ' ' + sy + ' s/d ' + $('#mktEndMonth option:selected').text() + ' ' + ey;
        }

        $('#btnMktCustom').removeClass('btn-light').addClass('btn-primary active').css('color', '#fff');
        $('#btnMktBulan, #btnMktSemua').removeClass('btn-primary active').addClass('btn-light').css('color', '#64748b');
        $('#mktListBulan, #mktListSemua').hide();
        $('#mktListCustom').html('<div class="text-center py-4"><i class="fa-solid fa-spinner fa-spin text-primary"></i> Memuat data marketing...</div>').show();

        $.ajax({
            url: '{{ route("beranda.marketing-stats") }}',
            data: params,
            dataType: 'json',
            success: function(resp) {
                if (resp.status === 'success' && resp.data && resp.data.length > 0) {
                    var html = '';
                    var customTotal = 0;
                    resp.data.forEach(function(item, idx) {
                        customTotal += parseInt(item.jumlah || 0, 10);
                        var rankClass = idx === 0 ? 'top-1' : (idx === 1 ? 'top-2' : (idx === 2 ? 'top-3' : ''));
                        var color = idx === 0 ? '#f59e0b' : (idx === 1 ? '#64748b' : (idx === 2 ? '#b45309' : '#2563eb'));
                        var subLabel = (item.id && parseInt(item.id, 10) > 0) ? (item.kode + ' · Marketing') : 'Non Marketing / Kantor';
                        html += '<a href="' + item.url + '" class="marketing-item">';
                        html += '  <span class="rank-badge ' + rankClass + '">' + (idx + 1) + '</span>';
                        html += '  <span class="user-avatar-initials">' + item.inisial + '</span>';
                        html += '  <div style="flex:1;min-width:0">';
                        html += '    <div style="font-size:13px;font-weight:800;color:#0f172a;margin-bottom:2px">' + item.nama + '</div>';
                        html += '    <div style="color:#64748b;font-size:11px">' + subLabel + '</div>';
                        html += '  </div>';
                        html += '  <div style="color:' + color + ';font-weight:900;font-size:13px;background:rgba(37,99,235,0.08);padding:4px 10px;border-radius:8px">';
                        html += '    ' + item.jumlah + ' Unit';
                        html += '  </div>';
                        html += '</a>';
                    });
                    $('#mktListCustom').html(html);
                    $('#mktTotalBadge').text('Total: ' + customTotal + ' Unit');
                    $('#mktFilterText').text(labelText);
                    $('#mktCustomActiveLabel').fadeIn(150);
                } else {
                    $('#mktListCustom').html('<div class="text-muted text-center py-4">Tidak ada data penjualan marketing pada rentang ini.</div>');
                    $('#mktTotalBadge').text('Total: 0 Unit');
                    $('#mktFilterText').text(labelText);
                    $('#mktCustomActiveLabel').fadeIn(150);
                }
            },
            error: function() {
                $('#mktListCustom').html('<div class="text-danger text-center py-4">Gagal memuat filter marketing.</div>');
            }
        });
    }
</script>
@endpush
@endsection
