@extends('layouts.app')

@section('title', 'Manajemen Crew')
@section('page-title', 'Manajemen Crew')

@section('content')

<div class="crew-management">

    <div style="margin-bottom: 24px;">
        <h2 style="margin-bottom: 6px;">Manajemen Crew Studio</h2>
        <p style="color: #777; margin: 0;">
            Kelola daftar nama crew berdasarkan studio.
        </p>
    </div>

    @if(session('success'))
        <div style="padding: 12px 16px; background: #e8f7ee; color: #187443; border-radius: 8px; margin-bottom: 18px;">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div style="padding: 12px 16px; background: #fdecec; color: #b42318; border-radius: 8px; margin-bottom: 18px;">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- PILIH STUDIO --}}
    <div style="background: white; padding: 20px; border-radius: 12px; margin-bottom: 20px;">
        <form method="GET" action="{{ route('management.crews.index') }}">

            <label for="studio" style="display: block; font-weight: 600; margin-bottom: 8px;">
                Pilih Studio
            </label>

            <select
                name="studio"
                id="studio"
                onchange="this.form.submit()"
                style="width: 100%; max-width: 400px; padding: 11px; border: 1px solid #ddd; border-radius: 8px;"
            >
                @foreach($studios as $namaStudio)
                    <option
                        value="{{ $namaStudio }}"
                        {{ $studio === $namaStudio ? 'selected' : '' }}
                    >
                        {{ $namaStudio }}
                    </option>
                @endforeach
            </select>

        </form>
    </div>

    {{-- TAMBAH CREW --}}
    <div style="background: white; padding: 20px; border-radius: 12px; margin-bottom: 20px;">

        <h3 style="margin-top: 0;">Tambah Crew</h3>

        <form
            method="POST"
            action="{{ route('management.crews.store') }}"
            style="display: flex; gap: 10px; flex-wrap: wrap;"
        >
            @csrf

            <input type="hidden" name="studio" value="{{ $studio }}">

            <input
                type="text"
                name="nama_crew"
                value="{{ old('nama_crew') }}"
                placeholder="Masukkan nama crew"
                maxlength="100"
                required
                style="flex: 1; min-width: 220px; padding: 11px; border: 1px solid #ddd; border-radius: 8px;"
            >

            <button
                type="submit"
                style="padding: 11px 22px; border: none; border-radius: 8px; background: #1769aa; color: white; cursor: pointer;"
            >
                + Tambah Crew
            </button>

        </form>

    </div>

    {{-- DAFTAR CREW --}}
    <div style="background: white; padding: 20px; border-radius: 12px;">

        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 18px;">
            <div>
                <h3 style="margin: 0;">Daftar Crew</h3>
                <p style="color: #777; margin: 5px 0 0;">
                    {{ $studio }}
                </p>
            </div>

            <span style="background: #edf4fc; color: #1769aa; padding: 7px 12px; border-radius: 20px; font-size: 13px;">
                {{ $crews->count() }} Crew
            </span>
        </div>

        <div style="overflow-x: auto;">

            <table style="width: 100%; border-collapse: collapse;">

                <thead>
                    <tr style="background: #f5f7fa;">
                        <th style="padding: 13px; text-align: left; border-bottom: 1px solid #eee; width: 60px;">
                            No
                        </th>

                        <th style="padding: 13px; text-align: left; border-bottom: 1px solid #eee;">
                            Nama Crew
                        </th>

                        <th style="padding: 13px; text-align: center; border-bottom: 1px solid #eee; width: 220px;">
                            Aksi
                        </th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($crews as $index => $crew)

                        <tr>
                            <td style="padding: 13px; border-bottom: 1px solid #eee;">
                                {{ $index + 1 }}
                            </td>

                            <td style="padding: 13px; border-bottom: 1px solid #eee;">
                                <strong>{{ $crew->nama_crew }}</strong>
                            </td>

                            <td style="padding: 13px; border-bottom: 1px solid #eee;">

                                <div style="display: flex; justify-content: center; gap: 8px; flex-wrap: wrap;">

                                    <button
                                        type="button"
                                        onclick="document.getElementById('edit-crew-{{ $crew->id }}').style.display = 'block'"
                                        style="padding: 7px 12px; border: none; border-radius: 6px; background: #fff3cd; color: #856404; cursor: pointer;"
                                    >
                                        Edit
                                    </button>

                                    <form
                                        method="POST"
                                        action="{{ route('management.crews.destroy', $crew->id) }}"
                                        onsubmit="return confirm('Yakin ingin menghapus crew ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            style="padding: 7px 12px; border: none; border-radius: 6px; background: #fdecec; color: #b42318; cursor: pointer;"
                                        >
                                            Hapus
                                        </button>
                                    </form>

                                </div>

                                {{-- FORM EDIT --}}
                                <div
                                    id="edit-crew-{{ $crew->id }}"
                                    style="display: none; margin-top: 12px; text-align: left;"
                                >

                                    <form
                                        method="POST"
                                        action="{{ route('management.crews.update', $crew->id) }}"
                                    >
                                        @csrf
                                        @method('PUT')

                                        <input
                                            type="hidden"
                                            name="studio"
                                            value="{{ $studio }}"
                                        >

                                        <input
                                            type="text"
                                            name="nama_crew"
                                            value="{{ $crew->nama_crew }}"
                                            required
                                            maxlength="100"
                                            style="width: 100%; box-sizing: border-box; padding: 9px; border: 1px solid #ddd; border-radius: 6px; margin-bottom: 8px;"
                                        >

                                        <button
                                            type="submit"
                                            style="padding: 7px 12px; border: none; border-radius: 6px; background: #1769aa; color: white; cursor: pointer;"
                                        >
                                            Simpan
                                        </button>

                                        <button
                                            type="button"
                                            onclick="document.getElementById('edit-crew-{{ $crew->id }}').style.display = 'none'"
                                            style="padding: 7px 12px; border: none; border-radius: 6px; background: #eee; cursor: pointer;"
                                        >
                                            Batal
                                        </button>

                                    </form>

                                </div>

                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="3" style="padding: 25px; text-align: center; color: #888;">
                                Belum ada crew untuk studio ini.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
