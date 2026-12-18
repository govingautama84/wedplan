@extends('layouts.app')

@section('title', 'Profil Perusahaan WO — WedPlan')
@section('page_title', 'Profil Perusahaan Wedding Organizer')

@section('content')
    <div class="wedplan-card max-w-3xl p-6 sm:p-8">
        <form method="POST" action="{{ route('wo.profile.update') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="flex items-center gap-4 border-b border-[#EFE7DC] pb-4">
                @if($tenant->logo)
                    <img src="{{ asset('storage/' . $tenant->logo) }}" class="h-16 w-16 rounded-xl object-cover border border-[#E5D1B3]">
                @else
                    <div class="flex h-16 w-16 items-center justify-center rounded-xl bg-[#5C1E2B] font-display text-2xl font-bold text-[#E5D1B3]">
                        {{ strtoupper(substr($tenant->nama_perusahaan, 0, 2)) }}
                    </div>
                @endif
                <div>
                    <label class="block text-xs font-semibold text-[#43141F]">Logo Perusahaan (JPG/PNG/WEBP, maks 2MB)</label>
                    <input type="file" name="logo" class="mt-1 text-xs text-[#5E524D]">
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-[#43141F]">Nama Perusahaan WO</label>
                    <input type="text" name="nama_perusahaan" value="{{ old('nama_perusahaan', $tenant->nama_perusahaan) }}" required class="wedplan-input">
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-[#43141F]">Nama Pemilik</label>
                    <input type="text" name="nama_pemilik" value="{{ old('nama_pemilik', $tenant->nama_pemilik) }}" required class="wedplan-input">
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-[#43141F]">Nomor Telepon</label>
                    <input type="text" name="no_telepon" value="{{ old('no_telepon', $tenant->no_telepon) }}" required class="wedplan-input">
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-[#43141F]">Kota Operasional</label>
                    <input type="text" name="kota" value="{{ old('kota', $tenant->kota) }}" required class="wedplan-input" readonly>
                </div>
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-semibold text-[#43141F]">Alamat Lengkap</label>
                <textarea name="alamat" rows="2" required class="wedplan-input">{{ old('alamat', $tenant->alamat) }}</textarea>
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-semibold text-[#43141F]">Deskripsi Perusahaan</label>
                <textarea name="deskripsi" rows="4" class="wedplan-input">{{ old('deskripsi', $tenant->deskripsi) }}</textarea>
            </div>

            <button type="submit" class="wedplan-btn-primary">Simpan Perubahan Profil</button>
        </form>
    </div>
@endsection
