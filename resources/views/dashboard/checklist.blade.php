<!DOCTYPE html>



<html lang="id">



<head>



    <meta charset="UTF-8">



    <meta name="viewport" content="width=device-width, initial-scale=1.0">



    <title>Laporan Kegiatan | Logbook Studio</title>



   <link rel="icon" type="image/png"



      href="{{ asset('images/logbook-logo.png') }}?v=2">



    <style>



        * {



            box-sizing: border-box;



        }



        body {



            margin: 0;



            padding: 20px;



            font-family: "Segoe UI", Arial, sans-serif;



            background: #f7f6f0;



            color: #263d39;



        }



        .checklist-page {



            max-width: 1500px;



            margin: auto;



        }



        /* HEADER */



        .checklist-header {



            display: flex;



            justify-content: space-between;



            align-items: center;



            gap: 20px;



            margin-bottom: 22px;



        }



        .checklist-header h2 {



            margin: 0;



            font-size: 25px;



            font-weight: 700;



            color: #245b56;



        }



        .checklist-header p {



            margin: 6px 0 0;



            color: #788783;



            font-size: 13px;



        }



        .header-info {



            display: flex;



            align-items: center;



            justify-content: flex-end;



            gap: 10px;



            flex-shrink: 0;



        }



        .date-badge,



        .user-badge {



            display: inline-flex;



            align-items: center;



            gap: 8px;



            padding: 11px 16px;



            border-radius: 10px;



            font-size: 13px;



            font-weight: 600;



            white-space: nowrap;



            min-height: 42px;



        }



        .date-badge {



            background: #e8efea;



            color: #245b56;



        }



        .user-badge {



            background: #245b56;



            color: #fff;



        }



        /* ALERT */



        .checklist-alert {



            padding: 12px 16px;



            border-radius: 9px;



            margin-bottom: 18px;



            font-size: 13px;



        }



        .checklist-alert.success {



            position: fixed;



            top: 22px;



            left: 50%;



            transform: translateX(-50%);



            z-index: 9999;



            width: max-content;



            max-width: min(90vw, 520px);



            padding: 14px 22px;



            margin: 0;



            border: 1px solid #b9ddc2;



            border-radius: 12px;



            background: #e4f2e8;



            color: #28623c;



            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.14);



            text-align: center;



            opacity: 1;



            visibility: visible;



            transition: opacity .45s ease, transform .45s ease, visibility .45s ease;



        }



        .checklist-alert.success.hide {



            opacity: 0;



            visibility: hidden;



            transform: translate(-50%, -12px);



        }



        .checklist-alert.error {



            background: #fbe9e7;



            color: #a33c32;



        }



        /* POPUP KONFIRMASI DAN BERHASIL */



                .checklist-modal-backdrop {
            position: fixed !important;
            inset: 0 !important;
            width: 100vw !important;
            min-height: 100vh !important;
            z-index: 999999 !important;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            box-sizing: border-box;
            background: rgba(18, 32, 29, 0.42);
            -webkit-backdrop-filter: blur(7px);
            backdrop-filter: blur(7px);
        }



        .checklist-modal {



            width: 100%;



            max-width: 430px;



            padding: 30px 28px 26px;



            border-radius: 18px;



            background: #fff;



            box-shadow: 0 18px 60px rgba(0, 0, 0, 0.22);



            text-align: center;



            animation: checklistModalIn .2s ease-out;



        }



        .checklist-modal-icon {



            width: 58px;



            height: 58px;



            margin: 0 auto 15px;



            display: flex;



            align-items: center;



            justify-content: center;



            border-radius: 50%;



            font-size: 30px;



            font-weight: 700;



        }



        .success-icon {



            color: #24734d;



            background: #e5f5eb;



        }



        .question-icon {



            color: #245b56;



            background: #e8f1ee;



        }



        .checklist-modal h3 {



            margin: 0 0 9px;



            color: #173f3b;



            font-size: 20px;



            font-weight: 700;



        }



        .checklist-modal p {



            margin: 0;



            color: #687873;



            font-size: 14px;



            line-height: 1.6;



        }



        .checklist-modal-actions {



            display: flex;



            justify-content: center;



            gap: 12px;



            margin-top: 25px;



        }



        .checklist-modal-primary,



        .checklist-modal-secondary {



            min-width: 125px;



            padding: 11px 18px;



            border: 0;



            border-radius: 9px;



            font: inherit;



            font-size: 14px;



            font-weight: 700;



            cursor: pointer;



        }



        .checklist-modal-primary {



            color: #fff;



            background: #245b56;



        }



        .checklist-modal-primary:hover {



            background: #194944;



        }



        .checklist-modal-secondary {



            color: #34524c;



            background: #edf1ef;



        }



        .checklist-modal-secondary:hover {



            background: #e1e9e5;



        }



        @keyframes checklistModalIn {



            from { opacity: 0; transform: translateY(10px) scale(.98); }



            to { opacity: 1; transform: translateY(0) scale(1); }



        }



        /* LAYOUT */



        .checklist-layout {



            display: grid;



            grid-template-columns: minmax(300px, 0.9fr) minmax(0, 1.5fr);



            gap: 20px;



            align-items: start;



        }



        .checklist-card {



            background: #fff;



            border: 1px solid #e8ece8;



            border-radius: 14px;



            padding: 20px;



            box-shadow: 0 3px 12px rgba(30, 60, 50, 0.04);



            min-width: 0;



        }



        .card-heading {



            margin-bottom: 16px;



        }



        .card-heading h3 {



            margin: 0;



            color: #245b56;



            font-size: 17px;



            font-weight: 700;



        }



        .card-heading p {



            margin: 5px 0 0;



            font-size: 12px;



            color: #89948f;



        }



        /* TABEL PERSONEL */



        .crew-table {



            width: 100%;



            border-collapse: collapse;



            font-size: 13px;



        }



        .crew-table th {



            background: #edf3ef;



            color: #315c52;



            font-weight: 700;



            text-align: left;



            padding: 11px 8px;



        }



        .crew-table td {



            padding: 10px 8px;



            border-bottom: 1px solid #edf0ed;



            vertical-align: middle;



        }



        .crew-table th:first-child,



        .crew-table td:first-child {



            width: 35px;



            text-align: center;



        }



        .crew-table input {



            width: 100%;



            min-width: 80px;



            border: 1px solid #dce4de;



            border-radius: 7px;



            padding: 9px;



            font-size: 13px;



            outline: none;



        }



        .crew-table input:focus,



        .form-control:focus,



        .daily-note:focus {



            border-color: #6c9b8e;



            box-shadow: 0 0 0 3px rgba(108, 155, 142, 0.12);



        }



        /* KOLOM KIRI: PERSONEL DAN CREW PENGGANTI */
        .left-content {
            display: flex;
            flex-direction: column;
            gap: 16px;
            min-width: 0;
        }

        .left-content > .checklist-card {
            width: 100%;
            min-width: 0;
        }

        /* BAGIAN KANAN */



        .right-content {



            display: flex;



            flex-direction: column;



            gap: 20px;



            min-width: 0;



        }



        .item-form-grid {



            display: grid;



            grid-template-columns: 1.15fr 1fr 1.2fr;



            gap: 14px;



            align-items: stretch;



        }



        .troubleshooting-note {



            width: 100%;



            min-height: 92px;



            resize: vertical;



            border: 1px solid #dce4de;



            border-radius: 8px;



            padding: 11px;



            font-family: inherit;



            font-size: 13px;



            color: #344b44;



            outline: none;



            background: #fff;



        }



        .troubleshooting-note:focus {



            border-color: #6c9b8e;



            box-shadow: 0 0 0 3px rgba(108, 155, 142, 0.12);



        }



        .field-panel {



            background: #f8faf8;



            border: 1px solid #e8eee9;



            border-radius: 10px;



            padding: 15px;



            min-width: 0;



        }



        .field-panel label {



            display: block;



            font-size: 13px;



            font-weight: 700;



            color: #45665c;



            margin-bottom: 10px;



        }



        .form-control {



            width: 100%;



            border: 1px solid #dce4de;



            background: #fff;



            border-radius: 8px;



            padding: 11px;



            font-size: 13px;



            color: #344b44;



            outline: none;



        }



        .condition-options {



            display: flex;



            gap: 10px;



            flex-wrap: wrap;



        }



        .condition-option {



            display: flex;



            align-items: center;



            gap: 7px;



            padding: 10px 12px;



            background: #fff;



            border: 1px solid #dce4de;



            border-radius: 8px;



            font-size: 13px;



            cursor: pointer;



        }



        .condition-option input {



            accent-color: #39766a;



        }



        .condition-option:has(input:checked) {



            border-color: #6c9b8e;



            background: #edf5f0;



        }



        /* BARANG DIPERIKSA */



        .checked-items {



            margin-top: 18px;



            border-top: 1px solid #edf0ed;



            padding-top: 15px;



        }



        .checked-items h4 {



            margin: 0 0 10px;



            color: #45665c;



            font-size: 13px;



        }



        .checked-item-row {



            display: flex;



            justify-content: space-between;



            align-items: center;



            gap: 10px;



            padding: 9px 0;



            border-bottom: 1px solid #f0f2f0;



            font-size: 12px;



        }



        .condition-badge {



            padding: 4px 9px;



            border-radius: 20px;



            font-size: 11px;



            font-weight: 700;



            white-space: nowrap;



        }



        .condition-good {



            color: #28623c;



            background: #e4f2e8;



        }



        .condition-bad {



            color: #a33c32;



            background: #fbe9e7;



        }



        .condition-error {



            color: #8a5a00;



            background: #fff2cc;



        }



        .empty-state {



            color: #929c97;



            font-size: 12px;



            padding: 10px 0;



        }



        /* KETERANGAN */



        .daily-note {



            width: 100%;



            min-height: 125px;



            resize: vertical;



            border: 1px solid #dce4de;



            border-radius: 8px;



            padding: 12px;



            font-family: inherit;



            font-size: 13px;



            outline: none;



        }



        /* TOMBOL SIMPAN */



        .btn-submit {



            display: inline-flex;



            align-items: center;



            justify-content: center;



            border: none;



            background: #245b56;



            color: #fff;



            padding: 11px 18px;



            border-radius: 8px;



            font-size: 13px;



            font-weight: 600;



            cursor: pointer;



            margin-top: 14px;



            transition: 0.2s;



        }



        .btn-submit:hover {



            background: #194740;



        }



        .btn-submit:disabled {



            opacity: 0.5;



            cursor: not-allowed;



        }



        /* TOMBOL KEMBALI */



        .btn-back {



            display: flex;



            width: fit-content;



            align-items: center;



            justify-content: center;



            gap: 8px;



            margin-top: 10px;



            padding: 10px 16px;



            background: #f1f5f2;



            color: #245b56;



            border: 1px solid #dce8e0;



            border-radius: 8px;



            font-size: 13px;



            font-weight: 600;



            text-decoration: none;



            transition: 0.2s;



        }



        .btn-back:hover {



            background: #e3ede7;



            color: #194740;



        }



        /* KETERANGAN DAN TANDA TANGAN */



        .bottom-panels {



            display: grid;



            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);



            gap: 20px;



            align-items: stretch;



        }



        .bottom-panels > .checklist-card {



            min-width: 0;



        }



        .bottom-panels .daily-note {



            display: block;



            width: 100%;



            min-width: 0;



            min-height: 180px;



            padding: 12px;



            box-sizing: border-box;



            resize: vertical;



            border: 1px solid #dce4de;



            border-radius: 8px;



            font-family: inherit;



            font-size: 14px;



            line-height: 1.5;



            color: #344b44;



            background: #fff;



            outline: none;



        }



        .signature-space {



            min-height: 160px;



            display: flex;



            flex-direction: column;



            justify-content: flex-end;



            align-items: center;



        }



        .signature-name {



            font-size: 14px;



            font-weight: 700;



            color: #263d39;



            text-align: center;



            margin-bottom: 8px;



        }



        .signature-line {



            border-top: 1px solid #78837c;



            width: 75%;



            margin-bottom: 8px;



        }



        .signature-caption {



            text-align: center;



            color: #89948f;



            font-size: 12px;



        }



        .signature-upload {



    width: 100%;



    text-align: center;



    margin-bottom: 18px;



}



.signature-preview {



    width: 100%;



    max-width: 260px;



    height: 140px;



    object-fit: contain;



    display: none;



    margin: 0 auto 12px;



    border: 1px dashed #b9cbc1;



    border-radius: 10px;



    background: #f8faf8;



    padding: 8px;



}



.signature-placeholder {



    width: 100%;



    max-width: 260px;



    height: 140px;



    margin: 0 auto 12px;



    border: 1px dashed #b9cbc1;



    border-radius: 10px;



    display: flex;



    flex-direction: column;



    align-items: center;



    justify-content: center;



    gap: 8px;



    color: #89948f;



    background: #f8faf8;



    font-size: 12px;



}



.btn-upload {



    display: inline-block;



    padding: 10px 16px;



    border-radius: 8px;



    background: #245b56;



    color: white;



    font-size: 12px;



    font-weight: 600;



    cursor: pointer;



}



.btn-upload:hover {



    background: #194740;



}



.signature-upload input[type="file"] {



    display: none;



}



        /* SIMPAN SEMUA */



        .save-all-section {



            margin-top: 20px;



            padding: 20px;



            background: #fff;



            border: 1px solid #e8ece8;



            border-radius: 14px;



            box-shadow: 0 3px 12px rgba(30, 60, 50, 0.04);



            display: flex;



            justify-content: space-between;



            align-items: center;



            gap: 20px;



        }



        .save-all-info h3 {



            margin: 0;



            color: #245b56;



            font-size: 16px;



        }



        .save-all-info p {



            margin: 5px 0 0;



            color: #89948f;



            font-size: 12px;



        }



        .btn-save-all {



            display: inline-flex;



            align-items: center;



            justify-content: center;



            gap: 9px;



            border: none;



            background: #245b56;



            color: #fff;



            padding: 13px 22px;



            border-radius: 9px;



            font-size: 14px;



            font-weight: 700;



            cursor: pointer;



            white-space: nowrap;



            transition: 0.2s;



        }



        .btn-save-all:hover {



            background: #194740;



            transform: translateY(-1px);



        }



        /* RESPONSIVE */



        @media (max-width: 900px) {



            .checklist-layout {



                grid-template-columns: 1fr;



            }



        }



        @media (max-width: 700px) {



            .bottom-panels {



                grid-template-columns: 1fr;



            }



            .checklist-header {



                align-items: flex-start;



            }



            .save-all-section {



                align-items: stretch;



                flex-direction: column;



            }



            .btn-save-all {



                width: 100%;



            }



        }



        @media (max-width: 550px) {



            body {



                padding: 12px;



            }



            .item-form-grid {



                grid-template-columns: 1fr;



            }



            .checklist-card {



                padding: 15px;



            }



            .checklist-header {



                flex-direction: column;



            }



            .header-info {



                width: 100%;



                justify-content: flex-start;



                flex-wrap: wrap;



            }



            .date-badge,



            .user-badge {



                font-size: 12px;



                padding: 10px 12px;



            }



        }



        /* TABEL DATA & KONDISI PERALATAN */



        .equipment-table-wrap {



            width: 100%;



            overflow-x: auto;



            margin-top: 8px;



        }



        .equipment-table {



            width: 100%;



            min-width: 760px;



            border-collapse: collapse;



            table-layout: fixed;



            color: #263d39;



            font-size: 12px;



        }



        .equipment-table th {



            padding: 12px 9px;



            text-align: left;



            font-weight: 700;



            border-bottom: 1px solid #e8ece8;



            white-space: nowrap;



        }



        .equipment-table td {



            padding: 9px;



            border-bottom: 1px solid #edf0ed;



            vertical-align: middle;



        }



        .equipment-table tbody tr:last-child td {



            border-bottom: 0;



        }



        .equipment-table .number-col { width: 5%; }



        .equipment-table .name-col { width: 39%; }



        .equipment-table .condition-col { width: 10%; text-align: center; }



        .equipment-table .note-col { width: 26%; }



        .equipment-table .good-heading { color: #159447; text-align: center; }



        .equipment-table .error-heading { color: #e87522; text-align: center; }



        .equipment-table .bad-heading { color: #dc3545; text-align: center; }



        .equipment-radio {



            display: flex;



            justify-content: center;



            align-items: center;



            min-height: 24px;



            margin: 0;



            cursor: pointer;



        }



        .equipment-radio input {



            width: 16px;



            height: 16px;



            margin: 0;



            accent-color: #245b56;



            cursor: pointer;



        }



        .equipment-note {



            width: 100%;



            min-width: 100px;



            border: 0;



            border-radius: 7px;



            background: #f1f2f1;



            padding: 7px 9px;



            font: inherit;



            color: #344b44;



            outline: none;



        }



        .equipment-note:focus {



            background: #fff;



            border: 1px solid #6c9b8e;



            box-shadow: 0 0 0 3px rgba(108, 155, 142, 0.12);



        }



        .equipment-hint {



            margin: 14px 0 0;



            color: #89948f;



            font-size: 12px;



        }



        @media (max-width: 550px) {



            .equipment-table { min-width: 700px; }



        }



        /* ACCORDION BARANG */



        .equipment-group-row td { padding: 0 !important; border-bottom: 0 !important; }



        .equipment-group-toggle {



            width: 100%; display: flex; align-items: center; gap: 12px;



            padding: 13px 14px; border: 0; border-bottom: 1px solid #dfe9e5;



            background: #eaf2ee; color: #245b56; font: inherit; font-size: 13px;



            font-weight: 700; text-align: left; cursor: pointer; transition: background .15s ease;



        }



        .equipment-group-toggle:hover { background: #e1ece7; }



        .equipment-group-toggle.is-open { background: #e4efea; }



        .equipment-group-number { width: 28px; text-align: center; flex: 0 0 28px; color: #607a72; }



        .equipment-group-name { flex: 1; }



        .equipment-group-count { color: #788783; font-weight: 600; }



        .equipment-group-chevron {



            width: 9px; height: 9px; border-right: 2px solid #245b56; border-bottom: 2px solid #245b56;



            transform: rotate(45deg) translateY(-2px); transition: transform .18s ease; margin-right: 4px;



        }



        .equipment-group-toggle.is-open .equipment-group-chevron { transform: rotate(225deg) translateY(-2px); }



        .equipment-group-child[hidden] { display: none; }



        .equipment-group-child td:first-child { padding-left: 22px; }



        .equipment-group-child td:nth-child(2) { padding-left: 18px; }



        .equipment-group-child .sub-number { color: #788783; font-weight: 600; }



        @media print {



            .equipment-group-toggle { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }



        }



/\* Layout checklist berdampingan \*/

.checklist-layout {

    display:grid !important;

    grid-template-columns:minmax(330px,.82fr) minmax(0,1.55fr) !important;

    gap:18px !important;

    align-items:start !important;

}

.checklist-layout > .checklist-card,

.checklist-layout > .right-content { min-width:0; }

.right-content { display:flex; flex-direction:column; gap:16px; min-width:0; }

.right-content > .checklist-card { width:100%; box-sizing:border-box; }

.bottom-panels {

    display:grid;

    grid-template-columns:1fr 1fr;

    gap:16px;

    align-items:stretch;

}

.bottom-panels > .checklist-card { min-width:0; }

.crew-table { table-layout:fixed; }

/* Tabel Crew Pengganti: empat kolom proporsional, tanpa memaksa scroll horizontal. */
.replacement-table { width:100%; table-layout:fixed; }
.replacement-table th:nth-child(1), .replacement-table td:nth-child(1) { width:9%; }
.replacement-table th:nth-child(2), .replacement-table td:nth-child(2) { width:23%; }
.replacement-table th:nth-child(3), .replacement-table td:nth-child(3) { width:43%; }
.replacement-table th:nth-child(4), .replacement-table td:nth-child(4) { width:25%; }
.replacement-table td { overflow-wrap:anywhere; }
.replacement-table .crew-edit-details { margin-top:7px; }
.replacement-table .crew-edit-details summary { color:#197b58; cursor:pointer; font-size:12px; font-weight:700; }
.replacement-table .crew-edit-fields { display:grid; gap:7px; margin-top:8px; }
.replacement-table .crew-edit-fields input { width:100%; min-width:0; }
.replacement-table .crew-edit-fields button { width:100%; white-space:normal; padding:8px 10px; }

.add-equipment-card {

    padding:16px 18px;

    border:1px solid #e1ebe5;

    border-radius:12px;

    background:#fbfdfb;

}

.add-equipment-form {

    display:grid;

    grid-template-columns:minmax(0,1fr) auto;

    gap:10px;

    align-items:end;

}

.add-equipment-form label {

    display:block;

    margin-bottom:6px;

    color:#315c52;

    font-size:12px;

    font-weight:700;

}

.btn-add-equipment {

    min-height:40px;

    padding:10px 16px;

    border:0;

    border-radius:8px;

    background:#198754;

    color:#fff;

    font-size:13px;

    font-weight:700;

    cursor:pointer;

    white-space:nowrap;

}

.btn-add-equipment:hover { background:#146c43; }

.btn-save-all, .btn-submit, .btn-upload { background:#198754 !important; }

.btn-save-all:hover, .btn-submit:hover { background:#146c43 !important; }

@media(max-width:1050px) {

    .checklist-layout { grid-template-columns:minmax(280px,.85fr) minmax(0,1.35fr) !important; }

    .add-equipment-form { grid-template-columns:1fr 1fr; }

    .add-equipment-form .btn-add-equipment { grid-column:auto; }

}

@media(max-width:760px) {

    .checklist-layout { grid-template-columns:1fr !important; }

    .bottom-panels, .add-equipment-form { grid-template-columns:1fr; }

    .add-equipment-form .btn-add-equipment { grid-column:auto; width:100%; }

}



.top-add-equipment { width:100%; margin:0 0 18px; }

.top-add-equipment .add-equipment-card { width:100%; box-sizing:border-box; }

.save-all-right {

    display:flex !important;

    justify-content:flex-end !important;

    align-items:center !important;

    margin-top:14px !important;

    padding:0 !important;

    background:transparent !important;

    border:0 !important;

    box-shadow:none !important;

}

.save-all-right .btn-save-all { min-width:230px; background:#198754 !important; }

.save-all-right .btn-save-all:hover { background:#146c43 !important; }

@media(max-width:760px) { .save-all-right .btn-save-all { width:100%; } }



/\* Tombol simpan selalu rata kanan di bawah panel tanda tangan \*/

.right-content > .save-all-right {

    width:100% !important;

    box-sizing:border-box !important;

    display:flex !important;

    justify-content:flex-end !important;

    align-items:center !important;

    margin:14px 0 0 auto !important;

    padding:0 !important;

    background:transparent !important;

    border:0 !important;

    box-shadow:none !important;

}

.right-content > .save-all-right .btn-save-all {

    display:inline-flex !important;

    width:auto !important;

    min-width:230px;

    margin-left:auto !important;

    align-self:flex-end !important;

    justify-content:center !important;

    background:#198754 !important;

}

@media(max-width:760px) {

    .right-content > .save-all-right .btn-save-all {

        width:100% !important;

        min-width:0;

    }

}



/\* Tombol kembali ke dashboard: hijau dan terlihat seperti tombol \*/

.btn-back {

    display:inline-flex !important;

    align-items:center !important;

    justify-content:center !important;

    gap:9px !important;

    min-height:42px !important;

    padding:10px 18px !important;

    margin-top:10px !important;

    border:0 !important;

    border-radius:9px !important;

    background:#198754 !important;

    color:#fff !important;

    font-weight:700 !important;

    text-decoration:none !important;

    box-shadow:0 2px 5px rgba(25,135,84,.15) !important;

    transition:background .18s ease, transform .18s ease !important;

}

.btn-back:hover {

    background:#146c43 !important;

    color:#fff !important;

    text-decoration:none !important;

    transform:translateY(-1px);

}

.btn-back span { color:#fff !important; }



/\* Tombol simpan berada di bawah area tanda tangan, rata kanan dalam kartu tanda tangan \*/

.bottom-panels > .checklist-card:has(.signature-space) {

    display:flex;

    flex-direction:column;

}

.save-all-under-signature {

    display:flex !important;

    width:100% !important;

    justify-content:flex-end !important;

    align-items:center !important;

    margin:18px 0 0 auto !important;

    padding:0 !important;

    background:transparent !important;

    border:0 !important;

    box-shadow:none !important;

    box-sizing:border-box !important;

}

.save-all-under-signature .btn-save-all {

    display:inline-flex !important;

    width:auto !important;

    min-width:230px !important;

    margin-left:auto !important;

    justify-content:center !important;

    background:#198754 !important;

}

.save-all-under-signature .btn-save-all:hover {

    background:#146c43 !important;

}

@media(max-width:760px) {

    .save-all-under-signature .btn-save-all {

        width:100% !important;

        min-width:0 !important;

    }

}



/\* Rapikan kolom nomor: semua nomor berada pada satu garis dan posisi konsisten \*/

.equipment-table {

    table-layout: fixed !important;

}

.equipment-table th.number-col,

.equipment-table td:first-child {

    width: 58px !important;

    min-width: 58px !important;

    max-width: 58px !important;

    box-sizing: border-box !important;

    text-align: center !important;

    vertical-align: middle !important;

    padding-left: 6px !important;

    padding-right: 6px !important;

    white-space: nowrap !important;

}

.equipment-table .equipment-group-row td {

    padding: 0 !important;

}

.equipment-table .equipment-group-toggle {

    display: grid !important;

    grid-template-columns: 58px minmax(0, 1fr) auto 18px !important;

    align-items: center !important;

    column-gap: 10px !important;

    width: 100% !important;

    min-height: 48px !important;

    box-sizing: border-box !important;

    padding: 10px 14px 10px 0 !important;

    text-align: left !important;

}

.equipment-table .equipment-group-number {

    display: block !important;

    width: 58px !important;

    min-width: 58px !important;

    max-width: 58px !important;

    flex: none !important;

    box-sizing: border-box !important;

    text-align: center !important;

    padding: 0 !important;

    margin: 0 !important;

    line-height: 1.4 !important;

}

.equipment-table .equipment-group-name {

    min-width: 0 !important;

    text-align: left !important;

}

.equipment-table .equipment-group-count {

    white-space: nowrap !important;

}

.equipment-table .equipment-group-child td:first-child {

    width: 58px !important;

    min-width: 58px !important;

    max-width: 58px !important;

    text-align: center !important;

    padding: 12px 6px !important;

}

.equipment-table .equipment-group-child td:nth-child(2) {

    padding-left: 14px !important;

}

.equipment-table .equipment-group-child .sub-number {

    display: inline-block !important;

    min-width: 0 !important;

    text-align: center !important;

    font-variant-numeric: tabular-nums !important;

}

@media (max-width: 760px) {

    .equipment-table th.number-col,

    .equipment-table td:first-child,

    .equipment-table .equipment-group-number,

    .equipment-table .equipment-group-child td:first-child {

        width: 48px !important;

        min-width: 48px !important;

        max-width: 48px !important;

    }

    .equipment-table .equipment-group-toggle {

        grid-template-columns: 48px minmax(0, 1fr) auto 16px !important;

        column-gap: 7px !important;

    }

    .equipment-table .equipment-group-number {

        width: 48px !important;

        min-width: 48px !important;

        max-width: 48px !important;

    }

}



        /* TAMBAH UNIT KERJA */
        .add-crew-unit {
            margin: 0 0 16px;
            padding: 13px;
            border: 1px solid #e1ebe5;
            border-radius: 10px;
            background: #fbfdfb;
        }

        .add-crew-unit > label {
            display: block;
            margin-bottom: 7px;
            color: #315c52;
            font-size: 12px;
            font-weight: 700;
        }

        .add-crew-unit-form {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr) auto;
            gap: 8px;
            align-items: center;
        }

        .btn-add-crew-unit {
            min-height: 40px;
            padding: 9px 13px;
            border: 0;
            border-radius: 8px;
            background: #198754;
            color: #fff;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
        }

        .btn-add-crew-unit:hover {
            background: #146c43;
        }

        .add-crew-unit-hint {
            margin: 7px 0 0;
            color: #89948f;
            font-size: 11px;
        }

        @media (max-width: 550px) {
            .add-crew-unit-form {
                grid-template-columns: 1fr;
            }

            .btn-add-crew-unit {
                width: 100%;
            }
        }

        /* Layout dua kolom: personel + crew pengganti di kiri, data/peralatan di kanan */
        .checklist-layout {
            display: grid !important;
            grid-template-columns: minmax(330px, .82fr) minmax(0, 1.55fr) !important;
            gap: 18px !important;
            align-items: start !important;
        }

        .left-content {
            display: flex !important;
            flex-direction: column !important;
            gap: 16px !important;
            min-width: 0 !important;
        }

        .left-content > .checklist-card {
            width: 100% !important;
            margin-top: 0 !important;
        }

        .right-content {
            display: flex !important;
            flex-direction: column !important;
            gap: 16px !important;
            min-width: 0 !important;
        }

        @media (max-width: 760px) {
            .checklist-layout {
                grid-template-columns: 1fr !important;
            }
        }

</style>



</head>



<body>



<div class="checklist-page">



    {{-- HEADER --}}



    <div class="checklist-header">



        <div>



            <h2>Laporan Kegiatan</h2>



            <p>Pemeriksaan harian {{ $studio }}</p>



        </div>



        <div class="header-info">

            <a href="{{ url('/dashboard') }}" class="btn-back"><span>←</span> Kembali ke Dashboard</a>

            <div class="date-badge">
                <span>📅</span>
                {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }}
            </div>

            <div class="user-badge">



                <span>👤</span>



                {{ auth()->user()->name ?? 'Pengguna' }}



            </div>



        </div>



    </div>



    {{-- NOTIFIKASI --}}



    @if(session('success'))



        <div class="checklist-modal-backdrop" id="successModal" role="dialog" aria-modal="true" aria-labelledby="successModalTitle">



            <div class="checklist-modal">



                <div class="checklist-modal-icon success-icon">✓</div>



                <h3 id="successModalTitle">Berhasil Disimpan!</h3>



                <p>{{ session('success') }}</p>



                <button type="button" class="checklist-modal-primary" id="successModalClose">Oke</button>



            </div>



        </div>



    @endif



    @if($errors->any())



        <div class="checklist-alert error">



            <strong>Periksa kembali data yang dimasukkan:</strong>



            <ul style="margin: 6px 0 0 18px;">



                @foreach($errors->all() as $error)



                    <li>{{ $error }}</li>



                @endforeach



            </ul>



        </div>



    @endif



    {{-- POPUP KONFIRMASI SEBELUM MENYIMPAN --}}



    <div class="checklist-modal-backdrop" id="confirmSaveModal" style="display:none;" role="dialog" aria-modal="true" aria-labelledby="confirmSaveTitle">



        <div class="checklist-modal">



            <div class="checklist-modal-icon question-icon">?</div>



            <h3 id="confirmSaveTitle">Konfirmasi Penyimpanan</h3>



            <p>Apakah kamu yakin ingin menyimpan seluruh pemeriksaan?</p>



            <div class="checklist-modal-actions">



                <button type="button" class="checklist-modal-secondary" id="cancelSaveButton">Batal</button>



                <button type="button" class="checklist-modal-primary" id="confirmSaveButton">Ya, Simpan</button>



            </div>



        </div>



    </div>



<div class="top-add-equipment">

<section class="add-equipment-card">

                    <div class="card-heading">

                        <h3>Tambah Barang</h3>

                        <p>Tambahkan peralatan baru ke inventaris studio ini.</p>

                    </div>

                    <form id="addEquipmentForm" method="POST" action="{{ route('dashboard.checklist.items.store') }}"></form>

                    <input form="addEquipmentForm" type="hidden" name="\_token" value="{{ csrf_token() }}">

                    <input form="addEquipmentForm" type="hidden" name="studio" value="{{ $studio }}">

                    <div class="add-equipment-form">

                        <div>

                            <label for="nama_barang_baru">Nama Peralatan</label>

                            <input form="addEquipmentForm" class="form-control" id="nama_barang_baru" name="nama_barang" maxlength="255" required placeholder="Contoh: Monitor Studio">

                        </div>

<button form="addEquipmentForm" type="submit" class="btn-add-equipment">+ Tambah Barang</button>

                    </div>

                </section>

</div>



    {{-- FORM UTAMA --}}

{{-- Form terpisah untuk menambahkan unit kerja (di luar form utama agar tidak nested). --}}
<form id="addCrewUnitForm" method="POST" action="{{ route('dashboard.checklist.crew-units.store') }}">
    @csrf
    <input type="hidden" name="studio" value="{{ $studio }}">
    <input type="hidden" name="tanggal_crew" value="{{ old('tanggal_crew', $tanggalCrew) }}">
</form>

<form id="crewPersonnelForm" method="POST" action="{{ route('dashboard.checklist.crew') }}">
    @csrf
    <input type="hidden" name="studio" value="{{ $studio }}">
    <input type="hidden" id="crewPersonnelDate" name="tanggal_crew" value="{{ old('tanggal_crew', $tanggalCrew) }}">
</form>

<form id="checklistMainForm" action="{{ route('dashboard.checklist.all') }}"



      method="POST"



      enctype="multipart/form-data">



        @csrf



        <input type="hidden" name="studio" value="{{ $studio }}">



        <div class="checklist-layout">



                        <div class="left-content">

            {{-- PERSONEL UNIT KERJA --}}



            <section class="checklist-card">



                <div class="card-heading">



                    <h3>Personel Unit Kerja</h3>



                    <p>Nama crew dapat dijadwalkan untuk hari ini dan tanggal berikutnya. Pemeriksaan barang tetap diisi setiap hari.</p>



                </div>



                <div class="add-crew-unit">
                    <label for="nama_unit_kerja_baru">Tambah Unit Kerja</label>
                    <div class="add-crew-unit-form">
                        <input
                            form="addCrewUnitForm"
                            type="text"
                            id="nama_unit_kerja_baru"
                            name="nama_crew"
                            class="form-control"
                            maxlength="100"
                            required
                            pattern="[A-Za-zÀ-ÖØ-öø-ÿ .'-]+"
                            title="Nama unit kerja hanya boleh menggunakan huruf, spasi, titik, apostrof, atau tanda hubung."
                            placeholder="Contoh: Produksi"
                        >
                        <button form="addCrewUnitForm" type="submit" class="btn-add-crew-unit">
                            + Tambah Unit
                        </button>
                    </div>
                    <p class="add-crew-unit-hint">Unit kerja baru akan tersimpan khusus untuk {{ $studio }}.</p>
                </div>

                                <div id="crewForm" style="margin-bottom:14px;">

                    <div style="display:flex;align-items:end;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:12px;">
                        <div style="flex:1;min-width:180px;">
                            <label for="tanggal_crew" style="display:block;font-weight:700;color:#315c52;margin-bottom:8px;">Tanggal Personel Unit Kerja</label>
                            <input type="date" id="tanggal_crew" name="tanggal_crew" value="{{ old('tanggal_crew', $tanggalCrew) }}" required class="form-control" style="max-width:220px;">
                        </div>
                    </div>



                    <div style="overflow-x:auto;">



                        <table class="crew-table">



                            <thead><tr><th>No.</th><th>Unit Kerja</th><th>Nama Crew</th></tr></thead>



                            <tbody>



                                @foreach($crewList as $index => $crew)



                                    <tr>



                                        <td>{{ $index + 1 }}</td>



                                        <td>
                                            <div class="unit-name-inline">
                                                <span class="unit-name-label" id="unitLabel{{ $index }}">{{ $crew->nama_crew }}</span>
                                                <input type="text" id="unitInput{{ $index }}" form="updateCrewUnit{{ $index }}" name="nama_crew" value="{{ $crew->nama_crew }}" maxlength="100" required class="crew-unit-input unit-name-edit-input" style="display:none;font-weight:700;">
                                                <button type="button" class="crew-unit-name-edit" data-input="unitInput{{ $index }}" data-label="unitLabel{{ $index }}" data-form="updateCrewUnit{{ $index }}" title="Edit nama unit kerja" aria-label="Edit nama unit kerja">✎</button>
                                            </div>
                                        </td>



                                        <td>
                                            <div class="crew-inline-edit">
                                                <input
                                                    type="text"
                                                    id="crewInput{{ $index }}"
                                                    data-unit-name="{{ $crew->nama_crew }}"
                                                    name="crew[{{ $crew->nama_crew }}]"
                                                    value="{{ old('crew.' . $crew->nama_crew, '') }}"
                                                    autocomplete="off"
                                                    class="crew-unit-input crew-name-manual-input"
                                                    style="pointer-events:auto; cursor:text;"
                                                    >
                                            </div>
                                        </td>
                                    </tr>



                                @endforeach



                            </tbody>



                        </table>



                    </div>



                </div>



                <div style="display:flex;justify-content:flex-end;margin:12px 0;">
                    <button type="button" id="saveCrewPersonnelButton" class="btn-add-crew-unit" style="min-width:150px;">Simpan Nama Crew</button>
                </div>
                <p style="font-size:12px;color:#89948f;margin:0 0 12px;">Nama crew bisa langsung diketik pada kolom. Setelah selesai, tekan Simpan Nama Crew.</p>


            </section>

            {{-- CREW PENGGANTI --}}
            <section class="checklist-card">
                <div class="card-heading">
                    <h3>Crew Pengganti</h3>
                    <p>Daftar crew pengganti khusus {{ $studio }}. Data yang tampil hanya data hari ini.</p>
                </div>

                <div class="add-crew-unit-form" style="margin-bottom:16px;">
                    <input type="text" id="newReplacementUnit" class="form-control" maxlength="100" pattern="[A-Za-zÀ-ÖØ-öø-ÿ .'-]*" placeholder="Unit kerja">
                    <input type="text" id="newReplacementName" class="form-control" maxlength="100" pattern="[A-Za-zÀ-ÖØ-öø-ÿ .'-]+" placeholder="Nama crew pengganti">
                    <button type="button" id="addReplacementRowButton" class="btn-add-crew-unit">+ Tambah Crew</button>
                </div>
                <p style="font-size:12px;color:#89948f;margin:-6px 0 12px;">Crew pengganti baru akan tersimpan saat tombol Simpan Semua Pemeriksaan ditekan.</p>

                <div style="width:100%;min-width:0;">
                    <table class="crew-table replacement-table">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Unit Kerja</th>
                                <th>Nama Crew Pengganti</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        @forelse($crewPengganti as $index => $pengganti)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $pengganti->unit_kerja ?: '-' }}</td>
                                <td>{{ $pengganti->crew_pengganti }}</td>
                                <td>
                                    <details class="crew-edit-details">
                                        <summary>Edit data</summary>
                                        <div class="crew-edit-fields">
                                            <label>Unit Kerja
                                                <input form="checklistMainForm" type="text" name="crew_pengganti_existing[{{ $pengganti->id }}][unit_kerja]" value="{{ $pengganti->unit_kerja }}" class="form-control" maxlength="100" pattern="[A-Za-zÀ-ÖØ-öø-ÿ .'-]*">
                                            </label>
                                            <label>Nama Crew Pengganti
                                                <input form="checklistMainForm" type="text" name="crew_pengganti_existing[{{ $pengganti->id }}][nama_crew]" value="{{ $pengganti->crew_pengganti }}" class="form-control" maxlength="100" required pattern="[A-Za-zÀ-ÖØ-öø-ÿ .'-]+">
                                            </label>
                                            <small style="font-size:11px;color:#89948f;">Perubahan ikut tersimpan saat Simpan Semua Pemeriksaan.</small>
                                        </div>
                                    </details>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" style="text-align:center;color:#89948f;">Belum ada crew pengganti hari ini.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            </div> {{-- /.left-content --}}

            {{-- BAGIAN KANAN --}}



            <div class="right-content">



                {{-- DATA & BARANG PERALATAN --}}



                <section class="checklist-card">



                    <div class="card-heading">



                        <h3>Data &amp; Barang Peralatan</h3>



                        <p>Pilih kondisi masing-masing barang dan isi keterangan jika diperlukan.</p>



                    </div>



                    <div style="display:flex; justify-content:flex-end; margin: 4px 0 12px;">



                        <span style="font-size:12px; color:#788783;">Checklist pemeriksaan</span>



                    </div>



                    <div class="equipment-table-wrap">



                        <table class="equipment-table">



                            <thead>



                                <tr>



                                    <th class="number-col">No.</th>



                                    <th class="name-col">Nama Barang</th>



                                    <th class="condition-col good-heading">Baik</th>



                                    <th class="condition-col error-heading">Error</th>



                                    <th class="condition-col bad-heading">Rusak</th>



                                    <th class="note-col">Keterangan</th>



                                </tr>



                            </thead>



                            <tbody>



                                @php



                                    // Kelompokkan hanya barang yang memiliki nomor/varian di akhir nama.



                                    // Contoh: Microphone 1-6 => Microphone.



                                    // Lighting H01: 1-3 => Lighting H01.



                                    $groupedItems = $items

                                        // Kelompokkan berdasarkan nama model sebelum nomor unit setelah titik dua.

                                        // Contoh: Lighting H010: 1, Lighting H010: 2, Lighting H010: 3

                                        // menjadi satu popup bernama Lighting H010.

                                        // Lighting H011 menjadi grup terpisah.

                                        ->groupBy(function ($item) {

                                            $nama = trim((string) $item->nama_barang);



                                            if (preg_match('/^(.*?)\s*(?::|[-–—]|\\\\)?\s*(\d+)$/u', $nama, $matches)) {

                                                $namaDasar = trim($matches[1]);



                                                // Hanya kelompokkan nama yang memiliki nomor unit di akhir.

                                                // Berlaku untuk format "Lighting H010: 1", "Kamera 1",

                                                // "Monitor-2", dan variasi nomor unit sejenis.

                                                if ($namaDasar !== '') {

                                                    return $namaDasar;

                                                }

                                            }



                                            // Barang tanpa pola nomor unit tetap berdiri sendiri.

                                            return '\_\_single_item\_' . $item->id;

                                        })

                                        ->mapWithKeys(function ($groupItems, $groupKey) {

                                            if (str_starts_with((string) $groupKey, '\_\_single_item\_')) {

                                                $namaLengkap = trim((string) $groupItems->first()->nama_barang);



                                                return [$namaLengkap => $groupItems];

                                            }



                                            return [$groupKey => $groupItems];

                                        })

                                        ->sortKeysUsing(function ($a, $b) {

                                            $a = trim((string) $a);
                                            $b = trim((string) $b);

                                            // Urutkan berdasarkan angka di bagian akhir nama.
                                            // Contoh: H01, H02, ..., H09, H010, H011.
                                            // Ini mencegah H010 muncul sebelum H02.
                                            preg_match('/(\\d+)$/u', $a, $matchA);
                                            preg_match('/(\\d+)$/u', $b, $matchB);

                                            $hasNumberA = isset($matchA[1]);
                                            $hasNumberB = isset($matchB[1]);

                                            if ($hasNumberA && $hasNumberB) {
                                                $prefixA = trim(substr($a, 0, -strlen($matchA[1])));
                                                $prefixB = trim(substr($b, 0, -strlen($matchB[1])));

                                                $prefixCompare = strnatcasecmp($prefixA, $prefixB);

                                                if ($prefixCompare !== 0) {
                                                    return $prefixCompare;
                                                }

                                                $numberCompare = ((int) $matchA[1]) <=> ((int) $matchB[1]);

                                                if ($numberCompare !== 0) {
                                                    return $numberCompare;
                                                }

                                                // Jika angka sama, pertahankan urutan natural.
                                                return strnatcasecmp($a, $b);
                                            }

                                            // Nama tanpa angka tetap diurutkan secara natural.
                                            if ($hasNumberA !== $hasNumberB) {
                                                return $hasNumberA ? 1 : -1;
                                            }

                                            return strnatcasecmp($a, $b);

                                        })

                                        ->map(function ($groupItems) {



                                            return $groupItems



                                                ->sort(function ($itemA, $itemB) {

                                                    return strnatcasecmp(

                                                        (string) $itemA->nama_barang,

                                                        (string) $itemB->nama_barang

                                                    );

                                                })



                                                ->values();



                                        });



                                @endphp



                                @forelse($groupedItems as $groupName => $groupItems)



                                    @php



                                        $groupId = 'equipment-group-' . $loop->index;



                                        $jumlahDalamGrup = $groupItems->count();



                                    @endphp



                                    @if($jumlahDalamGrup === 1)



                                        {{-- Barang tunggal langsung ditampilkan, tidak dibuat popup. --}}



                                        @php



                                            $item = $groupItems->first();



                                            $kondisiTerpilih = old('pemeriksaan.' . $item->id . '.kondisi', '');



                                            $catatanBarang = old('pemeriksaan.' . $item->id . '.catatan', '');



                                        @endphp



                                        <tr>



                                            <td>{{ $loop->iteration }}</td>



                                            <td><strong>{{ $item->nama_barang }}</strong></td>



                                            @foreach(['Baik', 'Error', 'Rusak'] as $condition)



                                                <td class="condition-col">



                                                    <label class="equipment-radio" title="{{ $condition }}">



                                                        <input



                                                            type="radio"



                                                            name="pemeriksaan[{{ $item->id }}][kondisi]"



                                                            value="{{ $condition }}"



                                                            {{ $kondisiTerpilih === $condition ? 'checked' : '' }}



                                                            aria-label="{{ $item->nama_barang }} - {{ $condition }}"



                                                        >



                                                    </label>



                                                </td>



                                            @endforeach



                                            <td>



                                                <input



                                                    type="text"



                                                    class="equipment-note"



                                                    name="pemeriksaan[{{ $item->id }}][catatan]"



                                                    value="{{ $catatanBarang }}"



                                                    maxlength="1000"



                                                    placeholder="Isi..."



                                                    aria-label="Keterangan {{ $item->nama_barang }}"



                                                >



                                            </td>



                                        </tr>



                                    @else



                                        {{-- Hanya grup dengan lebih dari satu item yang menjadi accordion. --}}



                                        <tr class="equipment-group-row">



                                            <td colspan="6">



                                                <button



                                                    type="button"



                                                    class="equipment-group-toggle"



                                                    data-group-target="{{ $groupId }}"



                                                    aria-expanded="false"



                                                >



                                                    <span class="equipment-group-number">{{ $loop->iteration }}</span>



                                                    <span class="equipment-group-name">{{ $groupName }}</span>



                                                    <span class="equipment-group-count">({{ $jumlahDalamGrup }} Item)</span>



                                                    <span class="equipment-group-chevron" aria-hidden="true"></span>



                                                </button>



                                            </td>



                                        </tr>



                                        @foreach($groupItems as $childIndex => $item)



                                            @php



                                                $kondisiTerpilih = old('pemeriksaan.' . $item->id . '.kondisi', '');



                                                $catatanBarang = old('pemeriksaan.' . $item->id . '.catatan', '');



                                            @endphp



                                            <tr class="equipment-group-child" data-group-id="{{ $groupId }}" hidden>



                                                <td>



                                                    <span class="sub-number">{{ $loop->parent->iteration }}.{{ $childIndex + 1 }}</span>



                                                </td>



                                                <td><strong>{{ $item->nama_barang }}</strong></td>



                                                @foreach(['Baik', 'Error', 'Rusak'] as $condition)



                                                    <td class="condition-col">



                                                        <label class="equipment-radio" title="{{ $condition }}">



                                                            <input



                                                                type="radio"



                                                                name="pemeriksaan[{{ $item->id }}][kondisi]"



                                                                value="{{ $condition }}"



                                                                {{ $kondisiTerpilih === $condition ? 'checked' : '' }}



                                                                aria-label="{{ $item->nama_barang }} - {{ $condition }}"



                                                            >



                                                        </label>



                                                    </td>



                                                @endforeach



                                                <td>



                                                    <input



                                                        type="text"



                                                        class="equipment-note"



                                                        name="pemeriksaan[{{ $item->id }}][catatan]"



                                                        value="{{ $catatanBarang }}"



                                                        maxlength="1000"



                                                        placeholder="Isi..."



                                                        aria-label="Keterangan {{ $item->nama_barang }}"



                                                    >



                                                </td>



                                            </tr>



                                        @endforeach



                                    @endif



                                @empty



                                    <tr>



                                        <td colspan="6" style="text-align:center; color:#89948f; padding:18px;">



                                            Belum ada data peralatan untuk studio ini.



                                        </td>



                                    </tr>



                                @endforelse



                            </tbody>



                        </table>



                    </div>



                    <p class="equipment-hint">



                        * Semua barang dengan nama dasar yang sama dan nomor unit berbeda dikelompokkan dalam popup. Barang yang hanya satu tetap ditampilkan langsung.



                    </p>

                </section>

{{-- KETERANGAN DAN TANDA TANGAN --}}



                <div class="bottom-panels">



                    {{-- KETERANGAN HARI INI --}}



                    <section class="checklist-card">



                        <div class="card-heading">



                            <h3>Keterangan Hari Ini</h3>



                            <p>Catatan umum mengenai kegiatan atau hasil pemeriksaan hari ini.</p>



                        </div>



                        <textarea



                            name="keterangan"



                            class="daily-note"



                            placeholder="Tuliskan keterangan pemeriksaan hari ini..."



                        >{{ old('keterangan', '') }}</textarea>



                    </section>



                    {{-- TANDA TANGAN PETUGAS --}}



                    <section class="checklist-card">



                        <div class="card-heading">



                            <h3>Tanda Tangan Petugas</h3>



                            <p>Identitas petugas yang melakukan pemeriksaan.</p>



                        </div>



                        <div class="signature-space">



    <div class="signature-upload">



        <div



            class="signature-placeholder"



            id="signaturePlaceholder"



            style="display:flex;"



        >



            <span style="font-size: 30px;">📷</span>



            <span>Belum ada foto tanda tangan</span>



        </div>



        <img



            id="signaturePreview"



            class="signature-preview"



            alt="Preview tanda tangan petugas"



            src=""



            style="display:none;"



        >



        <label for="signaturePhoto" class="btn-upload">



            📁 Pilih Foto



        </label>



        <input



            type="file"



            name="foto_tanda_tangan"



            id="signaturePhoto"



            accept="image/jpeg,image/png,image/webp"



        >



    </div>



    <div class="signature-name">



        {{ auth()->user()->name ?? 'Petugas' }}



    </div>



    <div class="signature-line"></div>



    <div class="signature-caption">



        Nama jelas dan tanda tangan



    </div>



</div>



                        </div>



                            <div class="save-all-section save-all-under-signature">

                                <button type="submit" class="btn-save-all">

                                    <span>💾</span>

                                    Simpan Semua Pemeriksaan

                                </button>

                            </div>



</section>



                </div>

</div>



        </div>

</form>

{{-- Form update unit kerja ditempatkan di luar form checklist utama. --}}
@foreach($crewList as $index => $crew)
    <form id="updateCrewUnit{{ $index }}" method="POST" action="{{ route('dashboard.checklist.crew-units.update', ['id' => $crew->id]) }}" style="display:none;">
        @csrf
        @method('PUT')
        <input type="hidden" name="studio" value="{{ $studio }}">
        <input type="hidden" name="tanggal_crew" value="{{ old('tanggal_crew', $tanggalCrew) }}">
    </form>
@endforeach

</div>

<style>
/* Header: tombol kembali, tanggal, dan profil sejajar dengan tinggi seragam. */
.checklist-header .header-info { display:flex; align-items:center; justify-content:flex-end; gap:10px; flex-wrap:wrap; }
.checklist-header .header-info .btn-back,
.checklist-header .header-info .date-badge,
.checklist-header .header-info .user-badge { box-sizing:border-box; min-height:42px; height:42px; margin:0 !important; padding:0 14px !important; display:inline-flex; align-items:center; justify-content:center; border-radius:10px; white-space:nowrap; }
.checklist-header .header-info .btn-back { background:#e8efea !important; color:#245b56 !important; border:1px solid #dce7df !important; font-size:13px; font-weight:600; text-decoration:none; box-shadow:none !important; }
.checklist-header .header-info .btn-back span { color:#245b56 !important; }
.crew-inline-edit { display:flex; align-items:center; gap:6px; width:100%; min-width:0; }
.crew-inline-edit .crew-unit-input { flex:1 1 auto; min-width:0; width:100%; }
.crew-name-manual-input { pointer-events:auto !important; cursor:text !important; user-select:text !important; opacity:1 !important; }
.crew-name-manual-input:disabled, .crew-name-manual-input[readonly] { background:#fff !important; color:#263b35 !important; }
.crew-inline-icon, .crew-unit-name-edit { flex:0 0 28px; width:28px; height:32px; display:inline-flex; align-items:center; justify-content:center; border:0; border-radius:7px; background:transparent; color:#198754 !important; padding:0; cursor:pointer; font-size:22px; font-weight:700; line-height:1; }
.crew-inline-icon:hover, .crew-unit-name-edit:hover { background:#e8f3ed; }
/* Nama unit tampil sebagai teks; ikon selalu menempel tepat setelah teks. */
.unit-name-inline {
    display: inline-flex;
    align-items: center;
    justify-content: flex-start;
    gap: 7px;
    width: max-content;
    max-width: 100%;
    min-width: 0;
    vertical-align: middle;
    white-space: nowrap;
}
.unit-name-label {
    display: inline-block;
    max-width: min(240px, calc(100vw - 190px));
    font-weight: 700;
    color: #263b35;
    white-space: normal;
    overflow-wrap: anywhere;
    line-height: 1.35;
}
.unit-name-edit-input {
    flex: 0 1 220px;
    min-width: 90px;
    width: 220px;
    max-width: calc(100% - 35px);
}
.crew-table td { vertical-align: middle; }
.crew-table td:nth-child(2) { min-width: 0; }
.crew-unit-name-edit {
    flex: 0 0 25px;
    width: 25px;
    height: 28px;
    color: #168653 !important;
    font-size: 19px;
    line-height: 1;
    border-radius: 6px;
}
.crew-unit-name-edit:hover { background: #e7f3ec; }
@media(max-width:760px) { .checklist-header .header-info { justify-content:flex-start; gap:8px; } .checklist-header .header-info .btn-back, .checklist-header .header-info .date-badge, .checklist-header .header-info .user-badge { min-height:40px; height:40px; padding:0 11px !important; font-size:12px; } }
/* Kolom Nama Crew dibuat rata tengah agar tabel lebih seimbang. */
.crew-table th:nth-child(3) {
    text-align: center !important;
}
.crew-table td:nth-child(3) {
    text-align: center !important;
}
.crew-table td:nth-child(3) .crew-inline-edit {
    justify-content: center;
    width: 100%;
    margin: 0 auto;
}
.crew-table td:nth-child(3) .crew-name-manual-input {
    display: block;
    width: 86%;
    max-width: 270px;
    min-width: 0;
    margin: 0 auto;
    box-sizing: border-box;
    text-align: left;
}
@media (max-width: 600px) {
    .crew-table td:nth-child(3) .crew-name-manual-input {
        width: 94%;
        max-width: none;
    }
}

</style>

<script>



document.addEventListener('DOMContentLoaded', function () {



    const crewDate = document.getElementById('tanggal_crew');
    const crewPersonnelDate = document.getElementById('crewPersonnelDate');
    if (crewDate && crewPersonnelDate) {
        crewPersonnelDate.value = crewDate.value;
        crewDate.addEventListener('change', function () {
            crewPersonnelDate.value = crewDate.value;
        });
    }

    // Kirim data crew secara eksplisit melalui form tersendiri.
    // Ini menghindari konflik form karena tabel berada di dalam form checklist utama.
    const crewPersonnelForm = document.getElementById('crewPersonnelForm');
    const saveCrewPersonnelButton = document.getElementById('saveCrewPersonnelButton');
    if (crewPersonnelForm && saveCrewPersonnelButton) {
        saveCrewPersonnelButton.addEventListener('click', function () {
            crewPersonnelForm.querySelectorAll('.generated-crew-field').forEach(function (field) {
                field.remove();
            });

            document.querySelectorAll('.crew-name-manual-input').forEach(function (input) {
                const unitName = input.getAttribute('data-unit-name');
                if (!unitName) return;

                const hidden = document.createElement('input');
                hidden.type = 'hidden';
                hidden.className = 'generated-crew-field';
                hidden.name = 'crew[' + unitName + ']';
                hidden.value = input.value;
                crewPersonnelForm.appendChild(hidden);
            });

            const selectedDate = document.getElementById('tanggal_crew');
            const hiddenDate = document.getElementById('crewPersonnelDate');
            if (selectedDate && hiddenDate) hiddenDate.value = selectedDate.value;

            saveCrewPersonnelButton.disabled = true;
            saveCrewPersonnelButton.textContent = 'Menyimpan...';
            HTMLFormElement.prototype.submit.call(crewPersonnelForm);
        });
    }



    if (crewDate) {



        crewDate.addEventListener('change', function () {



            const url = new URL(window.location.href);



            url.searchParams.set('studio', @json($studio));



            url.searchParams.set('tanggal_crew', this.value);



            window.location.href = url.toString();



        });



    }



    // Sanitasi nama crew: izinkan huruf Unicode, spasi, titik, apostrof, dan tanda hubung.



    document.querySelectorAll('.crew-table input[type="text"]').forEach(function (input) {



        input.addEventListener('input', function () {



            this.value = this.value.replace(/[^\p{L}\s.'-]/gu, '');



        });



    });

    // Validasi checklist dan konfirmasi penyimpanan.

    // Crew pengganti baru hanya ditambahkan ke form; penyimpanan dilakukan bersama checklist utama.
    const addReplacementRowButton = document.getElementById('addReplacementRowButton');
    const newReplacementUnit = document.getElementById('newReplacementUnit');
    const newReplacementName = document.getElementById('newReplacementName');
    const replacementTableBody = document.querySelector('.replacement-table tbody');
    let replacementRowIndex = 0;

    if (addReplacementRowButton && replacementTableBody) {
        addReplacementRowButton.addEventListener('click', function () {
            const unit = (newReplacementUnit?.value || '').trim();
            const name = (newReplacementName?.value || '').trim();
            if (!name) {
                newReplacementName?.focus();
                alert('Isi nama crew pengganti terlebih dahulu.');
                return;
            }

            const emptyRow = replacementTableBody.querySelector('td[colspan="4"]');
            if (emptyRow) emptyRow.closest('tr')?.remove();

            const row = document.createElement('tr');
            row.innerHTML = `
                <td>Baru</td>
                <td><input form="checklistMainForm" type="hidden" name="crew_pengganti_baru[${replacementRowIndex}][unit_kerja]" value=""><span class="replacement-unit-label"></span></td>
                <td><input form="checklistMainForm" type="hidden" name="crew_pengganti_baru[${replacementRowIndex}][nama_crew]" value=""><span class="replacement-name-label"></span></td>
                <td><button type="button" class="btn-add-crew-unit remove-replacement-row">Hapus</button></td>`;
            row.querySelector('input[name$="[unit_kerja]"]').value = unit;
            row.querySelector('input[name$="[nama_crew]"]').value = name;
            row.querySelector('.replacement-unit-label').textContent = unit || '-';
            row.querySelector('.replacement-name-label').textContent = name;
            row.querySelector('.remove-replacement-row').addEventListener('click', () => row.remove());
            replacementTableBody.appendChild(row);
            replacementRowIndex++;
            newReplacementUnit.value = '';
            newReplacementName.value = '';
            newReplacementName.focus();
        });
    }

    const checklistForm = document.getElementById('checklistMainForm');

    const confirmModal = document.getElementById('confirmSaveModal');

    const cancelSaveButton = document.getElementById('cancelSaveButton');

    const confirmSaveButton = document.getElementById('confirmSaveButton');

    // Modal berhasil disimpan.
    const successModal = document.getElementById('successModal');
    const successModalClose = document.getElementById('successModalClose');

    // Pindahkan modal ke body agar posisinya selalu mengikuti viewport.
    if (confirmModal && confirmModal.parentElement !== document.body) {
        document.body.appendChild(confirmModal);
    }



    // Edit nama UNIT KERJA: ikon pensil membuka input; klik centang untuk menyimpan.
    document.querySelectorAll('.crew-unit-name-edit').forEach(function (button) {
        button.addEventListener('click', function () {
            const input = document.getElementById(button.dataset.input);
            const label = document.getElementById(button.dataset.label);
            const form = document.getElementById(button.dataset.form);
            if (!input || !label || !form) return;

            // Tampilan awal hanya teks. Klik pensil baru membuka kotak input.
            if (input.style.display === 'none' || !input.style.display) {
                input.style.display = 'block';
                label.style.display = 'none';
                input.focus();
                input.select();
                button.textContent = '✓';
                button.title = 'Simpan nama unit kerja';
                button.setAttribute('aria-label', 'Simpan nama unit kerja');
                return;
            }

            if (!input.value.trim()) {
                input.reportValidity();
                return;
            }

            input.value = input.value.trim();
            form.requestSubmit();
        });
    });


    if (checklistForm) {

        checklistForm.addEventListener('submit', function (event) {

            if (checklistForm.dataset.confirmed === 'yes') return;



            event.preventDefault();



            // Validasi manual diperlukan karena radio berada di dalam accordion.

            const groups = new Map();

            checklistForm.querySelectorAll('input[type="radio"][name^="pemeriksaan["]').forEach(function (radio) {

                if (!groups.has(radio.name)) groups.set(radio.name, []);

                groups.get(radio.name).push(radio);

            });



            for (const [name, radios] of groups.entries()) {

                if (!radios.some(function (radio) { return radio.checked; })) {

                    const row = radios[0].closest('.equipment-group-child');



                    if (row) {

                        const groupId = row.getAttribute('data-group-id');

                        document.querySelectorAll('.equipment-group-child[data-group-id="' + groupId + '"]').forEach(function (item) {

                            item.hidden = false;

                        });



                        const toggle = document.querySelector('.equipment-group-toggle[data-group-target="' + groupId + '"]');

                        if (toggle) {

                            toggle.setAttribute('aria-expanded', 'true');

                            toggle.classList.add('is-open');

                        }

                    }



                    radios[0].scrollIntoView({ behavior: 'smooth', block: 'center' });

                    alert('Masih ada kondisi barang yang belum dipilih. Silakan lengkapi semua kondisi yang ditampilkan.');

                    return;

                }

            }



            if (confirmModal) {

                confirmModal.style.display = 'flex';

            } else {

                checklistForm.dataset.confirmed = 'yes';

                checklistForm.submit();

            }

        });

    }



    if (cancelSaveButton && confirmModal) {

        cancelSaveButton.addEventListener('click', function () {

            confirmModal.style.display = 'none';

        });

    }



    if (confirmSaveButton && checklistForm && confirmModal) {

        confirmSaveButton.addEventListener('click', function () {

            if (!checklistForm.reportValidity()) return;



            confirmSaveButton.disabled = true;

            confirmSaveButton.textContent = 'Menyimpan...';

            checklistForm.dataset.confirmed = 'yes';

            confirmModal.style.display = 'none';

            checklistForm.submit();

        });

    }



    // Popup berhasil disimpan.



    if (successModal) {



        document.body.style.overflow = 'hidden';



        function closeSuccessModal() {



            successModal.remove();



            document.body.style.overflow = '';



        }



        if (successModalClose) {



            successModalClose.addEventListener('click', closeSuccessModal);



        }



        window.setTimeout(closeSuccessModal, 3000);



    }



    // Preview foto tanda tangan sebelum form dikirim.



    const signatureInput = document.getElementById('signaturePhoto');



    const signaturePreview = document.getElementById('signaturePreview');



    const signaturePlaceholder = document.getElementById('signaturePlaceholder');



    if (signatureInput && signaturePreview && signaturePlaceholder) {



        signatureInput.addEventListener('change', function () {



            const file = this.files && this.files[0];



            if (!file) {



                signaturePreview.removeAttribute('src');



                signaturePreview.style.display = 'none';



                signaturePlaceholder.style.display = 'flex';



                return;



            }



            const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];



            if (!allowedTypes.includes(file.type)) {



                alert('Pilih foto dengan format JPG, PNG, atau WEBP.');



                this.value = '';



                signaturePreview.removeAttribute('src');



                signaturePreview.style.display = 'none';



                signaturePlaceholder.style.display = 'flex';



                return;



            }



            const reader = new FileReader();



            reader.onload = function (event) {



                signaturePreview.src = event.target.result;



                signaturePreview.style.display = 'block';



                signaturePlaceholder.style.display = 'none';



            };



            reader.onerror = function () {



                alert('Foto tidak dapat dibaca. Silakan pilih foto lain.');



                signatureInput.value = '';



                signaturePreview.style.display = 'none';



                signaturePlaceholder.style.display = 'flex';



            };



            reader.readAsDataURL(file);



        });



    }



    // Popup per kelompok barang: klik judul untuk membuka/menutup daftar unit.
    // Listener dipasang langsung ke setiap tombol agar accordion tetap bekerja
    // walaupun ada elemen lain di halaman yang menggunakan event click.

    document.querySelectorAll('.equipment-group-toggle').forEach(function (button) {

        button.addEventListener('click', function (event) {

            event.preventDefault();
            event.stopPropagation();

            const targetId = this.getAttribute('data-group-target');
            if (!targetId) return;

            const currentlyOpen = this.getAttribute('aria-expanded') === 'true';

            document.querySelectorAll('.equipment-group-child[data-group-id="' + targetId + '"]').forEach(function (row) {
                row.hidden = currentlyOpen;
            });

            this.setAttribute('aria-expanded', currentlyOpen ? 'false' : 'true');
            this.classList.toggle('is-open', !currentlyOpen);

        });

    });



});



    </script>



</body>



</html>