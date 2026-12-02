@extends('layouts.app')

@section('title', 'Laporan Logbook')

@section('page-title', 'Laporan Logbook')

@section('content')

<style>

      .report-heading {

            display: flex;

            justify-content: space-between;

            align-items: center;

            gap: 16px;

            flex-wrap: wrap;

            margin-bottom: 24px;

      }

      .report-heading h1 {

            margin: 0 0 7px;

            color: #183b50;

            font-size: 25px;

      }

      .report-heading p {

            margin: 0;

            color: #718096;

            font-size: 13px;

      }

      .report-filter-grid {

            display: grid;

            grid-template-columns: repeat(4, minmax(0, 1fr));

            gap: 18px;

            align-items: end;

      }

      .report-filter-actions {

            display: flex;

            gap: 8px;

            flex-wrap: wrap;

      }

      .report-summary {

            margin-bottom: 24px;

      }

      .report-section {

            margin-top: 26px;

      }

      .report-section-header {

            display: flex;

            justify-content: space-between;

            align-items: center;

            gap: 12px;

            flex-wrap: wrap;

            margin-bottom: 18px;

      }

      .report-section-header h3 {

            margin: 0 0 6px;

            color: #183b50;

            font-size: 18px;

      }

      .report-section-header p {

            margin: 0;

            color: #718096;

            font-size: 12px;

      }

      .report-table-scroll {

            overflow-x: auto;

            width: 100%;

      }

      .report-data-table {

            width: 100%;

            border-collapse: collapse;

            font-size: 12px;

      }

      .report-data-table th {

            padding: 14px;

            text-align: left;

            white-space: nowrap;

            color: #60717e;

            background: #f7fafb;

            font-size: 10px;

            letter-spacing: .4px;

      }

      .report-data-table td {

            padding: 14px;

            border-top: 1px solid #edf1f3;

            color: #334155;

            vertical-align: top;

      }

      .report-data-table tbody tr:hover {

            background: #fbfdfd;

      }

      .report-status {

            display: inline-block;

            padding: 6px 10px;

            border-radius: 20px;

            font-size: 10px;

            font-weight: 700;

            white-space: nowrap;

      }

      .report-status-good {

            background: #e8f6ed;

            color: #237443;

      }

      .report-status-bad {

            background: #ffebeb;

            color: #b83232;

      }

      .report-status-neutral {

            background: #edf2f7;

            color: #526171;

      }

      .report-muted {

            margin-top: 5px;

            color: #82909b;

            font-size: 11px;

            line-height: 1.6;

      }

      .report-empty {

            padding: 28px 16px !important;

            text-align: center;

            color: #718096 !important;

            line-height: 1.8;

      }

      .report-signature {

            width: 90px;

            height: 75px;

            object-fit: contain;

            padding: 4px;

            background: #f8fafb;

            border: 1px solid #e5eaed;

            border-radius: 7px;

            cursor: pointer;

      }

      .report-signature-link {

            display: inline-block;

      }

      .signature-empty {

            color: #9aa5b1;

            font-size: 11px;

      }

      @media (max-width: 800px) {

            .report-filter-grid {

                  grid-template-columns: 1fr;

            }

      }

      .report-print-meta { display: none; }

      /* Tampilan cetak: sederhana, rapi, dan fokus pada data */

.report-topline,

.report-tvri-logo,

.report-print-datetime,

.report-approval {

    display: none;

}

@media print {

    .report-topline {

        display: flex !important;

        align-items: center;

        justify-content: space-between;

        width: 100%;

        min-height: 62px;

        margin: 0 0 8px;

        overflow: visible !important;

    }

    .report-tvri-logo {

        display: flex !important;

        align-items: center;

        justify-content: flex-start;

        flex: 0 0 auto;

        width: max-content;

        min-width: 112px;

        height: 58px;

        margin: -8px 0 0;

        padding: 0 5px 3px 0;

        overflow: visible !important;

        color: #093266;

        font-family: Arial, Helvetica, sans-serif;

        font-weight: 900;

        font-size: 43px;

        letter-spacing: -4px;

        line-height: 1;

        white-space: nowrap;

    }

    .report-tvri-tv {

        display: inline-block;

        line-height: 1;

        transform: scaleX(1.04);

        transform-origin: left center;

    }

    .report-print-datetime {

        display: block !important;

        text-align: right;

        color: #1f2937;

        font-size: 8pt;

        line-height: 1.5;

    }

    .report-tvri-ri {

        display: inline-flex;

        flex: 0 0 43px;

        align-items: center;

        justify-content: center;

        box-sizing: border-box;

        width: 43px;

        height: 43px;

        margin: 0 0 0 5px;

        border-radius: 50%;

        background: #093266;

        color: #fff;

        font-family: Arial, Helvetica, sans-serif;

        font-size: 21px;

        font-weight: 900;

        letter-spacing: -1px;

        line-height: 1;

    }

    .report-approval {

        display: flex !important;

        justify-content: space-between;

        align-items: flex-start;

        margin: 22px 8px 0;

        break-inside: avoid;

        page-break-inside: avoid;

        color: #1f2937;

        font-size: 9pt;

    }

    .report-approval-space {

        flex: 1;

    }

    .report-approval-sign {

        width: 220px;

        text-align: center;

        line-height: 1.35;

    }

    .report-approval-sign p {

        margin: 0 0 2px;

    }

    .report-approval-image {

        display: block;

        width: 125px;

        height: 58px;

        object-fit: contain;

        margin: 4px auto;

    }

    .report-approval-blank {

        height: 66px;

    }

    .report-approval-sign strong {

        display: inline-block;

        min-width: 150px;

        padding-top: 3px;

        border-top: 1px solid #333;

        text-decoration: underline;

    }

}

@media print {

            @page {

                  size: A4 landscape;

                  margin: 10mm;

            }

            html, body {

                  background: #ffffff !important;

                  color: #172b3a !important;

                  font-family: Arial, Helvetica, sans-serif !important;

                  font-size: 9pt !important;

                  -webkit-print-color-adjust: exact;

                  print-color-adjust: exact;

            }

            body * {

                  visibility: hidden !important;

            }

            .report-print-area,

            .report-print-area * {

                  visibility: visible !important;

            }

            .report-print-area {

                  position: absolute !important;

                  inset: 0 auto auto 0 !important;

                  width: 100% !important;

                  margin: 0 !important;

                  padding: 0 !important;

                  background: #ffffff !important;

            }

            .sidebar,

            .app-sidebar,

            .topbar,

            .report-filter,

            .report-print-button,

            .report-filter-actions,

            .btn,

            form {

                  display: none !important;

            }

            .report-heading {

                  display: block !important;

                  margin: 0 0 12px !important;

                  padding: 0 0 8px !important;

                  border-bottom: 1.5px solid #183b50 !important;

            }

            .report-heading h1 {

                  margin: 0 0 4px !important;

                  color: #183b50 !important;

                  font-size: 18pt !important;

                  font-weight: 700 !important;

            }

            .report-heading p {

                  margin: 0 !important;

                  color: #526171 !important;

                  font-size: 8.5pt !important;

            }

            .report-print-meta {

                  display: flex !important;

                  justify-content: space-between !important;

                  gap: 12px !important;

                  margin: 0 0 10px !important;

                  padding: 6px 8px !important;

                  border: 1px solid #d7e0e5 !important;

                  color: #243746 !important;

                  font-size: 8pt !important;

            }

            /* Ringkasan Baik, Error, Rusak tetap ikut tercetak */

            .report-summary {

                  display: grid !important;

                  grid-template-columns: repeat(4, minmax(0, 1fr)) !important;

                  gap: 7px !important;

                  margin: 0 0 12px !important;

                  break-inside: avoid !important;

                  page-break-inside: avoid !important;

            }

            .report-summary .card,

            .report-section,

            .report-section .card {

                  background: #ffffff !important;

                  border: 1px solid #d7e0e5 !important;

                  border-radius: 4px !important;

                  box-shadow: none !important;

            }

            .report-summary .card {

                  padding: 9px 10px !important;

                  margin: 0 !important;

            }

            .report-summary .stat-icon {

                  display: none !important;

            }

            .report-summary p {

                  margin: 0 0 4px !important;

                  color: #526171 !important;

                  font-size: 8pt !important;

            }

            .report-summary h2 {

                  margin: 0 !important;

                  color: #183b50 !important;

                  font-size: 17pt !important;

            }

            .report-summary small {

                  color: #667785 !important;

                  font-size: 7pt !important;

            }

            .report-section {

                  margin: 0 0 12px !important;

                  padding: 10px !important;

                  break-inside: auto !important;

                  page-break-inside: auto !important;

            }

            .report-section-header {

                  display: block !important;

                  margin: 0 0 7px !important;

                  padding: 0 0 5px !important;

                  border-bottom: 1px solid #d7e0e5 !important;

            }

            .report-section-header h3 {

                  margin: 0 0 3px !important;

                  color: #183b50 !important;

                  font-size: 11pt !important;

            }

            .report-section-header p {

                  margin: 0 !important;

                  color: #526171 !important;

                  font-size: 7.5pt !important;

            }

            .report-table-scroll {

                  width: 100% !important;

                  overflow: visible !important;

            }

            .report-data-table {

                  width: 100% !important;

                  border-collapse: collapse !important;

                  table-layout: auto !important;

                  font-size: 7.5pt !important;

            }

            .report-data-table thead {

                  display: table-header-group !important;

            }

            .report-data-table tr {

                  break-inside: avoid !important;

                  page-break-inside: avoid !important;

            }

            .report-data-table th,

            .report-data-table td {

                  padding: 6px 7px !important;

                  border: 1px solid #cbd5dc !important;

                  color: #243746 !important;

                  text-align: left !important;

                  vertical-align: middle !important;

                  overflow-wrap: anywhere !important;

            }

            .report-data-table th {

                  background: #edf2f5 !important;

                  color: #183b50 !important;

                  font-size: 7pt !important;

                  font-weight: 700 !important;

                  letter-spacing: .2px !important;

            }

            .report-status {

                  padding: 2px 5px !important;

                  border: 1px solid #cbd5dc !important;

                  border-radius: 3px !important;

                  background: #ffffff !important;

                  color: #243746 !important;

                  font-size: 7pt !important;

                  font-weight: 700 !important;

            }

            .report-signature {

                  width: 48px !important;

                  height: 38px !important;

                  padding: 2px !important;

                  object-fit: contain !important;

            }

            .report-muted,

            .signature-empty {

                  color: #526171 !important;

                  font-size: 7pt !important;

            }

            .report-empty {

                  padding: 10px !important;

                  text-align: center !important;

            }

            /* Cetak hanya laporan pemeriksaan barang utama */

            .report-print-area > .report-section:not(.report-summary):not(.report-primary-table) {

                  display: none !important;

            }

            .report-print-area .report-primary-table {

                  display: block !important;

                  visibility: visible !important;

            }

            .report-print-area .report-primary-table * {

                  visibility: visible !important;

            }

            .report-print-area .report-primary-table ~ .report-section {

                  display: none !important;

            }

            /* Ringkasan tetap terlihat, bagian tambahan di luar tabel utama disembunyikan */

            .report-print-area .report-primary-table {

                  display: block !important;

                  margin-top: 0 !important;

            }

            /* Judul cetak mengikuti desain laporan pemeriksaan */

            .report-heading h1 {

                  font-size: 0 !important;

                  line-height: 1.2 !important;

            }

            .report-heading h1::after {

                  content: "LAPORAN PEMERIKSAAN KONDISI BARANG";

                  display: block;

                  font-size: 18pt;

                  line-height: 1.2;

                  color: #183b50 !important;

            }

            /* Cegah pemotongan tabel jika jumlah baris masih muat di satu halaman */

            .report-primary-table,

            .report-primary-table .report-table-scroll {

                  break-inside: auto !important;

                  page-break-inside: auto !important;

            }

            .report-primary-table .report-data-table {

                  font-size: 7pt !important;

            }

            .report-primary-table .report-data-table th,

            .report-primary-table .report-data-table td {

                  padding: 4px 5px !important;

            }

            a {

                  color: inherit !important;

                  text-decoration: none !important;

            }

      }


/* ===== REDESAIN HALAMAN LAPORAN ===== */
.report-print-area { min-width: 0; }
.report-heading { margin-bottom: 18px !important; }
.report-heading h1 { font-size: 25px !important; letter-spacing: -.4px; }
.report-hero {
    position: relative; display:flex; align-items:center; justify-content:space-between;
    min-height:176px; margin:0 0 20px; padding:28px 32px; overflow:hidden;
    border-radius:18px; color:#fff;
    background:linear-gradient(105deg,#075c55 0%,#087d70 52%,#103e42 100%);
    box-shadow:0 10px 25px rgba(12,94,83,.14);
}
.report-hero:before,.report-hero:after { content:""; position:absolute; border-radius:50%; background:rgba(255,255,255,.06); }
.report-hero:before { width:260px;height:260px;right:150px;top:-145px; }
.report-hero:after { width:190px;height:190px;right:20px;bottom:-130px; }
.report-hero-copy { position:relative; z-index:2; }
.report-hero-tag { display:inline-block; padding:6px 12px; border-radius:30px; background:rgba(74,220,175,.24); color:#c9fff0; font-size:10px; font-weight:800; letter-spacing:1px; }
.report-hero h2 { margin:13px 0 7px; color:#fff; font-size:27px; font-weight:800; letter-spacing:-.5px; }
.report-hero p { margin:0; color:rgba(255,255,255,.84); font-size:13px; line-height:1.65; }
.report-hero-art { position:absolute; right:8%; top:50%; width:260px; height:130px; transform:translateY(-50%); opacity:.75; }
.camera-body { position:absolute; width:145px;height:74px;right:28px;top:18px;background:linear-gradient(145deg,#203d40,#071f25);border:4px solid #5b8580;border-radius:13px;box-shadow:0 13px 22px rgba(0,0,0,.22); }
.camera-body:before { content:"";position:absolute;left:-36px;top:15px;width:38px;height:42px;background:#173238;border-radius:8px 0 0 8px;border:3px solid #60827d; }
.camera-body span { position:absolute;right:13px;top:10px;width:12px;height:12px;border-radius:3px;background:#a7c8c0; }
.camera-body i { position:absolute;left:42px;top:13px;width:44px;height:44px;border-radius:50%;background:radial-gradient(circle at 35% 35%,#9dbab2 0 8%,#385c5a 10% 30%,#10272c 34% 65%,#6e938a 68% 74%,#142d30 78%);border:4px solid #779890; }
.camera-lens { position:absolute;right:0;top:31px;width:62px;height:48px;border-radius:0 12px 12px 0;background:#1a3438;border:3px solid #70938c; }
.camera-tripod { position:absolute;right:94px;top:91px;width:7px;height:38px;background:#385a59;transform:skew(-8deg); }
.report-filter { border:1px solid #e5edef !important; border-radius:17px !important; padding:22px 22px 20px !important; box-shadow:0 5px 18px rgba(28,61,70,.045) !important; }
.report-filter .card-title { margin:0 0 18px !important; font-size:17px !important; color:#183b50 !important; }
.report-filter-grid { grid-template-columns:1.15fr 1fr 1fr 1fr auto !important; gap:14px !important; }
.report-filter .form-group label { display:block; margin-bottom:8px; font-size:12px; font-weight:700; color:#294455; }
.report-filter .form-control { min-height:45px; border:1px solid #dce6e9; border-radius:10px; background:#fff; }
.report-filter-actions { align-items:end; padding-bottom:1px; }
.report-filter-actions .btn { min-height:44px; border-radius:10px; white-space:nowrap; }
.report-filter-actions .btn:first-child,.report-print-button { background:#078579 !important; border-color:#078579 !important; color:#fff !important; }
.report-print-button { padding:12px 20px !important; border-radius:10px !important; font-weight:700 !important; }
.report-summary { display:grid !important; grid-template-columns:repeat(4,minmax(0,1fr)); gap:16px !important; margin:20px 0 18px !important; }
.report-summary .stat-card { position:relative; min-height:135px; padding:20px 20px 17px !important; overflow:hidden; border:1px solid #e7edef !important; border-radius:16px !important; box-shadow:0 5px 15px rgba(28,61,70,.05) !important; }
.report-summary .stat-card:after { content:"";position:absolute;width:115px;height:70px;right:-25px;bottom:-34px;border-radius:50%;background:currentColor;opacity:.045; }
.report-summary .stat-icon { width:48px;height:48px;display:flex;align-items:center;justify-content:center;border-radius:14px;font-size:24px;font-weight:800;margin-bottom:12px; }
.report-summary .stat-card p { margin:0 0 7px !important; color:#647787; font-size:12px !important; }
.report-summary .stat-card h2 { margin:0 !important; color:#172f40; font-size:29px !important; font-weight:800; }
.report-summary .stat-card small { display:block;margin-top:6px;color:#82919a;font-size:10px; }
.report-summary .stat-card:nth-child(1) { background:linear-gradient(135deg,#f1fbfb,#e4f6f7) !important; color:#078579; }
.report-summary .stat-card:nth-child(1) .stat-icon { background:#d4f1ef;color:#078579; }
.report-summary .stat-card:nth-child(2) { background:linear-gradient(135deg,#f4fcf6,#e9f8ed) !important; color:#20a464; }
.report-summary .stat-card:nth-child(2) .stat-icon { background:#d8f4e2;color:#20a464; }
.report-summary .stat-card:nth-child(3) { background:linear-gradient(135deg,#fffdf6,#fff6df) !important; color:#e8a21b; }
.report-summary .stat-card:nth-child(3) .stat-icon { background:#fff0c8;color:#e8a21b; }
.report-summary .stat-card:nth-child(4) { background:linear-gradient(135deg,#fff8fa,#ffedf2) !important; color:#e84c70; }
.report-summary .stat-card:nth-child(4) .stat-icon { background:#ffdce6;color:#e84c70; }
.report-chart-panel { margin:0 0 20px; padding:21px 23px; border:1px solid #e6edef; border-radius:17px; background:#fff; box-shadow:0 5px 18px rgba(28,61,70,.045); }
.report-chart-heading { display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:18px; }
.report-chart-heading h3 { margin:0 0 5px;color:#183b50;font-size:17px; }
.report-chart-heading p { margin:0;color:#82909b;font-size:11px; }
.report-chart-total { padding:6px 10px;border-radius:20px;background:#eef8f6;color:#087d70;font-size:11px;font-weight:700; }
.report-chart-content { display:flex;align-items:center;justify-content:center;gap:42px;padding:5px 0 2px; }
.report-donut { width:178px;height:178px;display:grid;place-items:center;border-radius:50%;background:conic-gradient(#20a464 0 var(--baik),#f2b72f var(--baik) calc(var(--baik) + var(--error)),#ef476f calc(var(--baik) + var(--error)) 100%);position:relative; }
.report-donut:before { content:"";position:absolute;inset:17px;border-radius:50%;background:#fff; }
.report-donut-center { position:relative;z-index:1;display:flex;flex-direction:column;align-items:center; }
.report-donut-center strong { color:#172f40;font-size:27px;line-height:1.1; }
.report-donut-center span { margin-top:4px;color:#718096;font-size:11px; }
.report-chart-legend { width:min(260px,50%);display:grid;gap:13px; }
.report-chart-legend div { display:grid;grid-template-columns:12px 1fr auto;align-items:center;gap:10px;color:#526575;font-size:13px; }
.report-chart-legend strong { color:#1e3444;font-size:14px; }
.legend-dot { width:11px;height:11px;border-radius:4px; }
.legend-dot.good { background:#20a464; }.legend-dot.error { background:#f2b72f; }.legend-dot.damaged { background:#ef476f; }
.report-section { border:1px solid #e6edef !important;border-radius:16px !important;box-shadow:0 5px 18px rgba(28,61,70,.04) !important;padding:22px !important; }
.report-section-header h3 { font-size:17px !important; }
.report-data-table { font-size:12px !important; }
.report-data-table th { background:#f2f6f7 !important;color:#4c6472 !important;padding:13px 14px !important;border:0 !important; }
.report-data-table td { padding:13px 14px !important; }
.report-status { padding:5px 11px !important;font-size:11px !important;border:1px solid transparent; }
.report-status-good { background:#e2f7e9 !important;color:#168348 !important;border-color:#a8e5bd !important; }
.report-status-bad { background:#ffe8ed !important;color:#d52f50 !important;border-color:#ffb8c7 !important; }
.report-status-neutral { background:#fff4d9 !important;color:#a66a00 !important;border-color:#ffdc8a !important; }
@media(max-width:1100px) {
 .report-filter-grid { grid-template-columns:repeat(2,minmax(0,1fr)) !important; }
 .report-filter-actions { grid-column:1/-1; }
 .report-hero-art { right:2%;opacity:.35; }
}
@media(max-width:700px) {
 .report-summary { grid-template-columns:repeat(2,minmax(0,1fr)) !important; }
 .report-hero { padding:24px 20px;min-height:165px; }
 .report-hero h2 { font-size:22px; }
 .report-hero-art { display:none; }
 .report-filter-grid { grid-template-columns:1fr !important; }
 .report-chart-content { gap:20px; }
 .report-donut { width:140px;height:140px; }
 .report-chart-legend { width:auto; }
}
@media print {
 .report-hero,.report-chart-panel { display:none !important; }
}

</style>

<div class="report-print-area">

<div class="report-topline">

    <div class="report-tvri-logo" aria-label="Logo TVRI">

        <span class="report-tvri-tv">TV</span><span class="report-tvri-ri">RI</span>

    </div>

    <div class="report-print-datetime">

        <strong>Tanggal Cetak:</strong> {{ now('Asia/Jakarta')->format('d/m/Y') }}<br>

        <strong>Waktu Cetak:</strong> {{ now('Asia/Jakarta')->format('H:i') }} WIB

    </div>

</div>

<div class="page-heading report-heading">

      <div>

            <h1>Laporan Logbook</h1>

            <p>Rekap aktivitas dan hasil pemeriksaan kondisi barang seluruh studio.</p>

      </div>

      <button

            type="button"

            class="btn report-print-button"

            onclick="window.print()"

      >

            Cetak Laporan

      </button>

</div>


<div class="report-hero">
    <div class="report-hero-copy">
        <span class="report-hero-tag">LAPORAN SISTEM</span>
        <h2>Laporan Logbook Studio</h2>
        <p>Pantau, rekap, dan cetak laporan pemeriksaan barang<br class="desktop-break"> di seluruh studio sesuai periode yang dipilih.</p>
    </div>
    <div class="report-hero-art" aria-hidden="true">
        <div class="camera-lens"></div>
        <div class="camera-body"><span></span><i></i></div>
        <div class="camera-tripod"></div>
    </div>
</div>

<div class="report-print-meta">

      <span><strong>Studio:</strong>

            @switch(request('studio'))

                  @case('master_control_room') Studio Master Control Room @break

                  @case('berita') Studio Berita @break

                  @case('penyiaran') Studio Penyiaran @break

                  @default Semua Studio

            @endswitch

      </span>

      <span><strong>Periode:</strong>

            {{ request('tanggal_mulai') ? \Carbon\Carbon::parse(request('tanggal_mulai'))->format('d/m/Y') : 'Semua tanggal' }}

            sampai

            {{ request('tanggal_akhir') ? \Carbon\Carbon::parse(request('tanggal_akhir'))->format('d/m/Y') : 'Semua tanggal' }}

      </span>

</div>

{{-- FILTER LAPORAN --}}

<div class="card report-filter">

      <h3 class="card-title">Filter Laporan</h3>

      <form action="{{ route('reports.index') }}" method="GET">

            <div class="report-filter-grid">

                  <div class="form-group">

                        <label for="studio">Pilih Studio</label>

                        <select name="studio" id="studio" class="form-control">

    <option value="">Semua Studio</option>

    <option value="master_control_room"

        @selected(request('studio') === 'master_control_room')>

        Studio Master Control Room

    </option>

    <option value="berita"

        @selected(request('studio') === 'berita')>

        Studio Berita

    </option>

    <option value="penyiaran"

        @selected(request('studio') === 'penyiaran')>

        Studio Penyiaran

    </option>

</select>

                  </div>

                  <div class="form-group">

                    <label for="bulan_laporan">Cetak per Bulan</label>

                    <input type="month" id="bulan_laporan" name="bulan" class="form-control" value="{{ request('bulan') }}">

                </div>

                <div class="form-group">

                        <label for="tanggal_mulai">Tanggal Mulai</label>

                        <input

                              type="date"

                              id="tanggal_mulai"

                              name="tanggal_mulai"

                              class="form-control"

                              value="{{ request('tanggal_mulai') }}"

                        >

                  </div>

                  <div class="form-group">

                        <label for="tanggal_akhir">Tanggal Akhir</label>

                        <input

                              type="date"

                              id="tanggal_akhir"

                              name="tanggal_akhir"

                              class="form-control"

                              value="{{ request('tanggal_akhir') }}"

                        >

                  </div>

                  <div class="report-filter-actions">

                        <button type="submit" class="btn">

                              Terapkan Filter

                        </button>

                        <a href="{{ route('reports.index') }}" class="btn btn-outline">

                              Reset

                        </a>

                  </div>

            </div>

      </form>

</div>

{{-- RINGKASAN CHECKLIST --}}

<div class="dashboard-cards report-summary report-section">

      <div class="card stat-card">

            <div class="stat-icon">▤</div>

            <p>Total Pemeriksaan Barang</p>

            <h2>{{ $totalPemeriksaan }}</h2>

            <small>Catatan pemeriksaan sesuai filter</small>

      </div>

      <div class="card stat-card">

            <div class="stat-icon">✓</div>

            <p>Barang Kondisi Baik</p>

            <h2>{{ $totalKondisiBaik }}</h2>

            <small>Hasil pemeriksaan berkondisi baik</small>

      </div>

      <div class="card stat-card">

            <div class="stat-icon">⚠</div>

            <p>Barang Kondisi Error</p>

            <h2>{{ $totalKondisiError }}</h2>

            <small>Barang yang mengalami error</small>

      </div>

      <div class="card stat-card">

            <div class="stat-icon">!</div>

            <p>Barang Kondisi Rusak</p>

            <h2>{{ $totalKondisiRusak }}</h2>

            <small>Barang yang perlu ditindaklanjuti</small>

      </div>

</div>


<div class="report-chart-panel">
    <div class="report-chart-heading">
        <div>
            <h3>Grafik Kondisi Barang</h3>
            <p>Komposisi hasil pemeriksaan sesuai filter yang dipilih</p>
        </div>
        <span class="report-chart-total">{{ number_format($totalPemeriksaan) }} data</span>
    </div>
    <div class="report-chart-content">
        <div class="report-donut"
             style="--baik: {{ number_format($persentaseKondisiBaik, 2, '.', '') }}%; --error: {{ number_format($persentaseKondisiError, 2, '.', '') }}%; --rusak: {{ number_format($persentaseKondisiRusak, 2, '.', '') }}%;">
            <div class="report-donut-center">
                <strong>{{ number_format($totalPemeriksaan) }}</strong>
                <span>Barang</span>
            </div>
        </div>
        <div class="report-chart-legend">
            <div><span class="legend-dot good"></span><span>Baik</span><strong>{{ number_format($totalKondisiBaik) }}</strong></div>
            <div><span class="legend-dot error"></span><span>Error</span><strong>{{ number_format($totalKondisiError) }}</strong></div>
            <div><span class="legend-dot damaged"></span><span>Rusak</span><strong>{{ number_format($totalKondisiRusak) }}</strong></div>
        </div>
    </div>
</div>

{{-- TABEL LAPORAN PEMERIKSAAN BARANG --}}

<div class="card report-section report-primary-table">

      <div class="report-section-header">

            <div>

                  <h3>Laporan Pemeriksaan Kondisi Barang</h3>

                  <p>

                        Ditemukan {{ $totalPemeriksaan }} catatan pemeriksaan.
                        Jumlah dan persentase setiap nama barang dihitung berdasarkan seluruh data sesuai filter.

                  </p>

            </div>

      </div>

      @php
            // Rekap jumlah pemeriksaan berdasarkan nama barang sesuai filter aktif.
            $totalPemeriksaanBarang = $pemeriksaan->count();
            $rekapPersentaseBarang = $pemeriksaan->groupBy(function ($barisPemeriksaan) {
                  return trim((string) ($barisPemeriksaan->item->nama_barang ?? 'Barang tidak ditemukan'));
            });
      @endphp

      <div class="report-table-scroll">

            <table class="report-data-table">

                  <thead>

                        <tr>

                              <th>TANGGAL</th>

                              <th>STUDIO</th>

                              <th>NAMA BARANG</th>

                              <th>KONDISI</th>

                              <th>KETERANGAN BARANG</th>

<th>JUMLAH &amp; PERSENTASE BARANG</th>

</tr>

                  </thead>

                  <tbody>

                        @forelse ($pemeriksaan as $hasil)

                              <tr>

                                    <td>

                                          {{ \Carbon\Carbon::parse($hasil->tanggal_pemeriksaan)->format('d/m/Y') }}

                                    </td>

                                    <td>

                                          {{ $hasil->item->studio ?? 'Studio tidak diketahui' }}

                                    </td>

                                    <td>

                                          <strong>

                                                {{ $hasil->item->nama_barang ?? 'Barang tidak ditemukan' }}

                                          </strong>

                                    </td>

                                    <td>

                                          @if ($hasil->kondisi === 'Baik')

                                                <span class="report-status report-status-good">

                                                      Baik

                                                </span>

                                          @elseif ($hasil->kondisi === 'Rusak')

                                                <span class="report-status report-status-bad">

                                                      Rusak

                                                </span>

                                          @else

                                                <span class="report-status report-status-neutral">

                                                      {{ $hasil->kondisi }}

                                                </span>

                                          @endif

                                    </td>

                                    {{-- KETERANGAN KHUSUS BARANG / TROUBLE SHOOTING --}}

                                    <td>

                                          @if (!empty($hasil->catatan))

                                                {{ $hasil->catatan }}

                                          @else

                                                <span class="report-muted">Tidak ada catatan barang</span>

                                          @endif

                                    </td>

                                    <td>
                                          @php
                                                $namaBarangRekap = trim((string) ($hasil->item->nama_barang ?? 'Barang tidak ditemukan'));
                                                $jumlahPemeriksaanBarang = $rekapPersentaseBarang->get($namaBarangRekap, collect())->count();
                                                $persentasePemeriksaanBarang = $totalPemeriksaanBarang > 0
                                                      ? ($jumlahPemeriksaanBarang / $totalPemeriksaanBarang) * 100
                                                      : 0;
                                          @endphp
                                          <strong>{{ $jumlahPemeriksaanBarang }} kali</strong>
                                          <div class="report-muted">
                                                {{ number_format($persentasePemeriksaanBarang, 2, ',', '.') }}% dari seluruh pemeriksaan
                                          </div>
                                    </td>

                              </tr>

                        @empty

                              <tr>

                                    <td colspan="6" class="report-empty">

                                          Belum ada hasil pemeriksaan barang untuk filter ini.

                                          <br>

                                          Pastikan petugas sudah menyimpan checklist dari akun User.

                                    </td>

                              </tr>

                        @endforelse

                  </tbody>

            </table>

      </div>

</div>

{{-- SATU TANDA TANGAN DI BAGIAN BAWAH LAPORAN --}}

<div class="report-approval">

    <div class="report-approval-space"></div>

    <div class="report-approval-sign">

        <p>Mengetahui,</p>

        <p>Penanggung Jawab Studio</p>

        @php

            $pemeriksaPenandatangan = $pemeriksaan->first();

        @endphp

        @if ($pemeriksaPenandatangan && !empty($pemeriksaPenandatangan->foto_tanda_tangan))

            <img

                src="{{ asset('storage/' . $pemeriksaPenandatangan->foto_tanda_tangan) }}"

                alt="Tanda tangan petugas"

                class="report-approval-image"

            >

        @else

            <div class="report-approval-blank"></div>

        @endif

        <strong>{{ $pemeriksaPenandatangan->user->name ?? 'Petugas Pemeriksa' }}</strong>

    </div>

</div>

{{-- LAPORAN PENYELESAIAN CHECKLIST --}}

<div class="card report-section">

      <div class="report-section-header">

            <div>

                  <h3>Laporan Penyelesaian Checklist</h3>

                  <p>

                        Riwayat kepala studio yang menyimpan seluruh pemeriksaan

                        beserta waktu penyelesaiannya.

                  </p>

            </div>

      </div>

      <div class="report-table-scroll">

            <table class="report-data-table">

                  <thead>

                        <tr>

                              <th>TANGGAL</th>

                              <th>STUDIO</th>

                              <th>KEPALA STUDIO</th>

                              <th>WAKTU SUBMIT</th>

                              <th>STATUS</th>

                        </tr>

                  </thead>

                  <tbody>

                        @forelse ($laporanPenyelesaian as $laporan)

                              <tr>

                                    <td>

                                          {{ \Carbon\Carbon::parse($laporan->tanggal)->format('d/m/Y') }}

                                    </td>

                                    <td>{{ $laporan->studio }}</td>

                                    <td>

                                          <strong>

                                                {{ $laporan->nama_kepala_studio ?? 'Pengguna tidak ditemukan' }}

                                          </strong>

                                    </td>

                                    <td>

                                          {{ $laporan->waktu_submit

                                                ? $laporan->waktu_submit->format('H:i:s') . ' WIB'

                                                : '-' }}

                                    </td>

                                    <td>

                                          <span class="report-status report-status-good">

                                                Sudah Disubmit

                                          </span>

                                    </td>

                              </tr>

                        @empty

                              <tr>

                                    <td colspan="5" class="report-empty">

                                          Belum ada data penyelesaian checklist.

                                    </td>

                              </tr>

                        @endforelse

                  </tbody>

            </table>

      </div>

</div>

{{-- LAPORAN PERSONEL UNIT KERJA --}}

<div class="card report-section">

      <div class="report-section-header">

            <div>

                  <h3>Laporan Personel Unit Kerja</h3>

                  <p>

                        Daftar personel yang bertugas berdasarkan studio

                        dan tanggal pemeriksaan.

                  </p>

            </div>

      </div>

      <div class="report-table-scroll">

            <table class="report-data-table">

                  <thead>

                        <tr>

                              <th>TANGGAL</th>

                              <th>STUDIO</th>

                              <th>NAMA CREW</th>

                              <th>KETERANGAN / UNIT KERJA</th>

                        </tr>

                  </thead>

                  <tbody>

                        @forelse ($personelUnitKerja as $personel)

                              <tr>

                                    <td>

                                          {{ \Carbon\Carbon::parse($personel->tanggal)->format('d/m/Y') }}

                                    </td>

                                    <td>{{ $personel->studio }}</td>

                                    <td>

                                          <strong>{{ $personel->nama_crew }}</strong>

                                    </td>

                                    <td>

                                          @if (!empty($personel->keterangan))

                                                {{ $personel->keterangan }}

                                          @else

                                                <span class="report-muted">Belum diisi</span>

                                          @endif

                                    </td>

                              </tr>

                        @empty

                              <tr>

                                    <td colspan="4" class="report-empty">

                                          Belum ada data personel unit kerja untuk filter ini.

                                    </td>

                              </tr>

                        @endforelse

                  </tbody>

            </table>

      </div>

</div>



</div> {{-- akhir .report-print-area --}}

{{-- LAPORAN KETERANGAN HARI INI (GLOBAL) --}}

<div class="card report-section">

      <div class="report-section-header">

            <div>

                  <h3>Laporan Keterangan Hari Ini</h3>

                  <p>Keterangan umum kegiatan atau kondisi studio yang diisi petugas, terpisah dari catatan masing-masing barang.</p>

            </div>

      </div>

      <div class="report-table-scroll">

            <table class="report-data-table">

                  <thead>

                        <tr>

                              <th>TANGGAL</th>

                              <th>STUDIO</th>

                              <th>PETUGAS</th>

                              <th>KETERANGAN HARI INI</th>

                        </tr>

                  </thead>

                  <tbody>

                        @forelse ($laporanKeteranganHarian as $catatan)

                              <tr>

                                    <td>{{ \Carbon\Carbon::parse($catatan->tanggal)->format('d/m/Y') }}</td>

                                    <td>{{ $catatan->studio }}</td>

                                    <td><strong>{{ $catatan->user->name ?? 'Pengguna tidak ditemukan' }}</strong></td>

                                    <td>{{ $catatan->keterangan }}</td>

                              </tr>

                        @empty

                              <tr>

                                    <td colspan="4" class="report-empty">

                                          Belum ada keterangan harian untuk filter ini.

                                    </td>

                              </tr>

                        @endforelse

                  </tbody>

            </table>

      </div>

</div>

<script>

      document.addEventListener('DOMContentLoaded', function () {

            const bulan = document.getElementById('bulan_laporan');

        if (bulan) {

            bulan.addEventListener('change', function () {

                if (!this.value) return;

                const [year, month] = this.value.split('-').map(Number);

                const lastDay = new Date(year, month, 0).getDate();

                const mulai = document.getElementById('tanggal_mulai');

                const akhir = document.getElementById('tanggal_akhir');

                mulai.value = `${year}-${String(month).padStart(2, '0')}-01`;

                akhir.value = `${year}-${String(month).padStart(2, '0')}-${String(lastDay).padStart(2, '0')}`;

                mulai.form.submit();

            });

        }

        const tombolCetak = document.querySelector('.report-print-button');

            if (tombolCetak) {

                  tombolCetak.addEventListener('click', function () {

                        window.print();

                  });

            }

      });

</script>

@endsection
