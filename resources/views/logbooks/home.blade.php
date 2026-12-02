@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin-dashboard.css') }}?v=1">
@endpush

@section('title', 'Dashboard Admin - Logbook Studio')
@section('page-title', 'Dashboard')

@section('content')
<div class="admin-dashboard">

    {{-- JUDUL DAN TANGGAL --}}
    <div class="dashboard-heading">
        <div>
            <h1>Dashboard</h1>
            <p>Ringkasan kondisi inventaris dan pemeriksaan seluruh studio.</p>
        </div>
        <div class="dashboard-date">
            {{ \Carbon\Carbon::parse($hariIni)->locale('id')->translatedFormat('l, d F Y') }}
        </div>
    </div>

    {{-- BANNER SELAMAT DATANG --}}
    <section class="welcome-banner">
        <div class="welcome-copy">
            <span class="eyebrow">Broadcast Management System</span>
            <h2>Selamat Datang, Admin! 👋</h2>
            <p>Pantau kondisi peralatan dan hasil pemeriksaan harian dari seluruh studio dalam satu dashboard.</p>
        </div>
        <div class="welcome-brand" aria-label="TVRI">
            <span>TVRI</span>
            <small>LOGBOOK STUDIO</small>
        </div>
    </section>

    {{-- STATISTIK HARI INI --}}
    <section class="stats-grid" aria-label="Ringkasan kondisi barang hari ini">

        <article class="stat-card total">
            <div class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m12 3 9 5-9 5-9-5 9-5Z"/>
                    <path d="m3 8 9 5 9-5M3 8v10l9 5 9-5V8M12 13v10"/>
                </svg>
            </div>
            <div>
                <div class="stat-label">Total Barang</div>
                <div class="stat-value">{{ $totalBarang }}</div>
                <div class="stat-note">Seluruh inventaris tiga studio</div>
            </div>
        </article>

        <article class="stat-card good">
            <div class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="m8 12 2.5 2.5L16 9"/>
                </svg>
            </div>
            <div>
                <div class="stat-label">Barang Baik</div>
                <div class="stat-value">{{ $totalBaik }}</div>
                <div class="stat-note">Hasil pemeriksaan hari ini</div>
            </div>
        </article>

        <article class="stat-card error">
            <div class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 2v10"/>
                    <path d="M6.2 5.8a8 8 0 1 0 11.6 0"/>
                </svg>
            </div>
            <div>
                <div class="stat-label">Barang Error</div>
                <div class="stat-value">{{ $totalError }}</div>
                <div class="stat-note">Hasil pemeriksaan hari ini</div>
            </div>
        </article>

        <article class="stat-card damaged">
            <div class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 3 22 20H2L12 3Z"/>
                    <path d="M12 9v5M12 17h.01"/>
                </svg>
            </div>
            <div>
                <div class="stat-label">Barang Rusak</div>
                <div class="stat-value">{{ $totalRusak }}</div>
                <div class="stat-note">Hasil pemeriksaan hari ini</div>
            </div>
        </article>

    </section>

    {{-- RINGKASAN PER STUDIO --}}
    <section class="section-panel">
        <div class="section-heading">
            <div>
                <h2 class="section-title">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 5h16v16H4z"/>
                        <path d="M8 3v4M16 3v4M4 10h16"/>
                    </svg>
                    Ringkasan Per Studio
                </h2>
                <p class="section-subtitle">Jumlah kondisi barang berdasarkan pemeriksaan hari ini.</p>
            </div>
            <span class="section-kicker">PEMERIKSAAN HARI INI</span>
        </div>

        <div class="studio-grid">
            @forelse ($ringkasanStudio as $studio)
                <article class="studio-summary-card">
                    <div class="studio-photo">
                        <div class="studio-photo-fallback">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <rect x="3" y="3" width="18" height="18" rx="2"/>
                                <circle cx="8.5" cy="8.5" r="1.5"/>
                                <path d="m21 15-5-5L5 21"/>
                            </svg>
                            <span>Foto {{ $studio->nama }}</span>
                        </div>

                        <img
                            src="{{ asset('images/studios/' . $studio->slug . '.jpeg') }}"
                            alt="Foto {{ $studio->nama }}"
                            onerror="this.closest('.studio-photo').classList.add('photo-missing'); this.remove();"
                        >

                        <span class="studio-code">{{ $studio->kode }}</span>
                    </div>

                    <div class="studio-card-body">
                        <h3>{{ $studio->nama }}</h3>

                        <div class="studio-counts">
                            <span class="studio-count total">
                                Barang <strong>{{ $studio->total_barang }}</strong>
                            </span>
                            <span class="studio-count good">
                                Baik <strong>{{ $studio->baik }}</strong>
                            </span>
                            <span class="studio-count error">
                                Error <strong>{{ $studio->error }}</strong>
                            </span>
                            <span class="studio-count damaged">
                                Rusak <strong>{{ $studio->rusak }}</strong>
                            </span>
                        </div>

                        <div class="studio-card-bottom">
                            <span class="studio-progress-text">
                                {{ $studio->sudah_diperiksa }} dari {{ $studio->total_barang }} barang diperiksa hari ini
                            </span>
                            <a
                                href="{{ route('items.index', ['studio' => $studio->database]) }}"
                                class="studio-open"
                            >
                                Buka Studio <span aria-hidden="true">→</span>
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="empty-studio">Belum ada data studio yang dapat ditampilkan.</div>
            @endforelse
        </div>
    </section>

    {{-- STATUS CHECKLIST HARI INI --}}
    <section class="section-panel">
        <div class="section-heading">
            <div>
                <h2 class="section-title">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="5" y="4" width="14" height="17" rx="2"/>
                        <path d="M9 4V2h6v2M9 10h6M9 14h6M9 18h3"/>
                    </svg>
                    Status Checklist Hari Ini
                </h2>
                <p class="section-subtitle">Jumlah barang yang sudah dan belum diperiksa hari ini.</p>
            </div>
        </div>

        <div class="checklist-overview">
            <div class="checklist-summary">
                <div class="checklist-chip">
                    <span class="dot"></span>
                    <div>
                        <strong>{{ $totalSudahDiperiksa }}</strong>
                        <span>Barang sudah diperiksa</span>
                    </div>
                </div>

                <div class="checklist-chip pending">
                    <span class="dot"></span>
                    <div>
                        <strong>{{ $totalBelumDiperiksa }}</strong>
                        <span>Barang belum diperiksa</span>
                    </div>
                </div>
            </div>

            <div class="checklist-note">
                <strong>{{ $totalStudioSelesai }} studio selesai</strong> dari
                {{ $ringkasanStudio->count() }} studio.
                @if ($totalStudioBelumSelesai > 0)
                    Masih ada {{ $totalStudioBelumSelesai }} studio yang belum menyelesaikan pemeriksaan hari ini.
                @else
                    Seluruh studio telah menyelesaikan pemeriksaan hari ini.
                @endif
            </div>
        </div>
    </section>

</div>
@endsection
