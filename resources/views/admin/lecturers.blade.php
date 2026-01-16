@extends('layouts.app')

@section('title', 'Kelola Kuota Dosen')

@push('css')
    <link rel="stylesheet" href="{{ asset('css/admin-users.css') }}">
    
    {{-- CSS Khusus untuk Modal agar rapi dan tidak merusak desain lain --}}
    <style>
        /* Header Container agar Judul di Kiri & Tombol di Kanan */
        .page-header-flex {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        /* Styling Modal Custom */
        .custom-modal-overlay {
            display: none; /* Tersembunyi secara default */
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.5); /* Layar gelap transparan */
            z-index: 9999;
            justify-content: center;
            align-items: center;
        }

        /* Kotak Putih Modal */
        .custom-modal-box {
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            width: 500px;
            max-width: 90%;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            position: relative;
        }

        .custom-modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }

        .custom-modal-title { font-size: 1.25rem; font-weight: bold; color: #333; }
        .close-btn { background: none; border: none; font-size: 1.5rem; cursor: pointer; color: #666; }
        
        /* Form Styling agar seragam */
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 500; color: #444; }
        .form-control-custom {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
        }
        
        /* Tombol di Modal */
        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 20px;
        }
        .btn-cancel { background: #f3f4f6; color: #333; border: 1px solid #ddd; }
        .btn-save { background: #2563eb; color: white; border: none; }
        .btn-custom { padding: 8px 16px; border-radius: 6px; cursor: pointer; font-weight: 500; }
        .btn-primary-custom { background-color: #2563eb; color: white; border: none; text-decoration: none; padding: 10px 20px; border-radius: 6px; display: inline-block; }
    </style>
@endpush

@section('content')

{{-- 1. HEADER HALAMAN --}}
<div class="page-header page-header-flex">
    <div>
        <h1>Kelola Kuota Dosen</h1>
        <p>Atur kuota bimbingan untuk setiap dosen</p>
    </div>
    
    {{-- Tombol Tambah Dosen --}}
    <button type="button" class="btn-primary-custom" onclick="openModal()">
        + Tambah Dosen Baru
    </button>
</div>

{{-- 2. PESAN SUKSES --}}
@if(session('success'))
<div style="background: #d1fae5; color: #065f46; padding: 10px; border-radius: 6px; margin-bottom: 20px;">
    {{ session('success') }}
</div>
@endif

{{-- 3. TABEL DOSEN (Struktur Asli Kamu) --}}
<div class="card">
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Dosen</th>
                    <th>NIP</th>
                    <th>Keahlian</th>
                    <th>Kuota Terpakai</th>
                    <th>Total Kuota</th>
                    <th>Sisa Slot</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($lecturers as $lecturer)
                <tr>
                    <td>
                        {{-- Class asli kamu: user-cell --}}
                        <div class="user-cell">
                            <div class="avatar-sm">{{ substr($lecturer->user->name ?? '?', 0, 1) }}</div>
                            <span class="font-medium">{{ $lecturer->user->name ?? 'User Deleted' }}</span>
                        </div>
                    </td>
                    <td>{{ $lecturer->nip }}</td>
                    <td>
                        <span class="text-sm text-light">{{ Str::limit($lecturer->expertise, 50) }}</span>
                    </td>
                    <td>{{ $lecturer->used_quota }}</td>
                    <td>
                        <span class="font-medium">{{ $lecturer->quota }}</span>
                    </td>
                    <td>
                        <span class="badge badge-{{ $lecturer->available_quota > 0 ? 'success' : 'danger' }}">
                            {{ $lecturer->available_quota }} Slot
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('admin.lecturers.quota', $lecturer->id) }}" class="btn btn-sm btn-outline">
                            Atur Kuota
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 20px;">Belum ada data dosen.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="pagination-container">
        {{ $lecturers->links() }}
    </div>
</div>

{{-- 4. MODAL FORM TAMBAH DOSEN (Custom) --}}
<div id="modalTambah" class="custom-modal-overlay">
    <div class="custom-modal-box">
        <div class="custom-modal-header">
            <span class="custom-modal-title">Tambah Dosen Baru</span>
            <button type="button" class="close-btn" onclick="closeModal()">&times;</button>
        </div>
        
        <form action="{{ route('admin.lecturers.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Nama Lengkap & Gelar</label>
                <input type="text" name="name" class="form-control-custom" placeholder="Cth: Dr. Marshall, M.Kom" required>
            </div>
            
            <div class="form-group">
                <label>Email Kampus</label>
                <input type="email" name="email" class="form-control-custom" placeholder="nama@widyatama.ac.id" required>
            </div>

            <div class="form-group">
                <label>NIP</label>
                <input type="text" name="nip" class="form-control-custom" required>
            </div>

            <div class="form-group">
                <label>Keahlian (Expertise)</label>
                <input type="text" name="expertise" class="form-control-custom" placeholder="Cth: AI, Web Programming" required>
            </div>

            <div class="form-group">
                <label>Kuota Bimbingan</label>
                <input type="number" name="quota" class="form-control-custom" value="10" min="1" required>
                <small style="color: #666; font-size: 12px;">Password default akun ini: <b>password123</b></small>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-custom btn-cancel" onclick="closeModal()">Batal</button>
                <button type="submit" class="btn-custom btn-save">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- 5. SCRIPT JAVASCRIPT MANUAL (Agar modal jalan tanpa Bootstrap luar) --}}
<script>
    function openModal() {
        document.getElementById('modalTambah').style.display = 'flex';
    }

    function closeModal() {
        document.getElementById('modalTambah').style.display = 'none';
    }

    // Tutup modal jika user klik area gelap di luar kotak
    window.onclick = function(event) {
        var modal = document.getElementById('modalTambah');
        if (event.target == modal) {
            modal.style.display = "none";
        }
    }
</script>

@endsection