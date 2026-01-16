@extends('layouts.app')

@section('title', 'Dashboard')

@push('css')
<style>
    .dashboard-header {
        background: linear-gradient(135deg, #002060 0%, #004080 100%);
        color: white;
        padding: 2rem;
        border-radius: 12px;
        margin-bottom: 2rem;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
    
    .dashboard-title {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .dashboard-subtitle {
        opacity: 0.9;
        font-size: 1.1rem;
    }

    .stat-card {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        border: 1px solid #eee;
        transition: transform 0.2s;
    }

    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    .stat-value {
        font-size: 2.5rem;
        font-weight: 700;
        color: #002060;
        margin-bottom: 0.5rem;
    }

    .stat-label {
        color: #666;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .table-container {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        overflow: hidden;
        border: 1px solid #eee;
    }

    .custom-table {
        width: 100%;
        border-collapse: collapse;
    }

    .custom-table th {
        background: #f8f9fa;
        padding: 1rem;
        text-align: left;
        font-weight: 600;
        color: #444;
        border-bottom: 2px solid #eee;
    }

    .custom-table td {
        padding: 1rem;
        border-bottom: 1px solid #eee;
        vertical-align: middle;
    }

    .custom-table tr:last-child td {
        border-bottom: none;
    }

    .badge {
        padding: 0.5rem 1rem;
        border-radius: 50px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .badge-success { background: #d4edda; color: #155724; }
    .badge-warning { background: #fff3cd; color: #856404; }
    .badge-danger { background: #f8d7da; color: #721c24; }
    .badge-info { background: #d1ecf1; color: #0c5460; }
    .badge-primary { background: #cce5ff; color: #004085; }

    .btn-action {
        padding: 0.5rem 1.5rem;
        border-radius: 6px;
        background: #002060;
        color: white;
        border: none;
        cursor: pointer;
        text-decoration: none;
        font-size: 0.9rem;
        display: inline-block;
    }
    
    .btn-action:disabled {
        background: #ccc;
        cursor: not-allowed;
    }

    .btn-action:hover:not(:disabled) {
        background: #003399;
    }

    /* Modal Styles */
    .modal-overlay {
        display: none;
        position: fixed;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background: rgba(0,0,0,0.5);
        z-index: 1000;
        justify-content: center;
        align-items: center;
    }

    .modal-content {
        background: white;
        padding: 2rem;
        border-radius: 12px;
        width: 100%;
        max-width: 500px;
        position: relative;
    }

    .close-modal {
        position: absolute;
        top: 1rem; right: 1rem;
        cursor: pointer;
        font-size: 1.5rem;
        color: #666;
    }

    .grid-4 {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }
</style>
@endpush

@section('content')
<div class="dashboard-header">
    <div class="dashboard-title">
        Selamat Datang, {{ auth()->user()->name }}
    </div>
    <div class="dashboard-subtitle">
        @if(auth()->user()->role == 'admin')
            Administrator Panel
        @elseif(auth()->user()->role == 'dosen')
            Panel Dosen Pembimbing | NIP: {{ auth()->user()->lecturer->nip ?? '-' }}
        @else
            Panel Mahasiswa | {{ auth()->user()->student->study_program ?? '' }}
        @endif
    </div>
</div>

{{-- ADMIN SECTION --}}
@if(auth()->user()->role == 'admin')
    <div class="grid-4">
        <div class="stat-card">
            <div class="stat-value">{{ $stats['total_users'] }}</div>
            <div class="stat-label">Total Users</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">{{ $stats['total_dosen'] }}</div>
            <div class="stat-label">Total Dosen</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">{{ $stats['total_mahasiswa'] }}</div>
            <div class="stat-label">Total Mahasiswa</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">{{ $stats['total_submissions'] }}</div>
            <div class="stat-label">Total Pengajuan</div>
        </div>
    </div>
@endif

{{-- DOSEN SECTION --}}
@if(auth()->user()->role == 'dosen')
    <div class="grid-4">
        <div class="stat-card">
            <div class="stat-value">{{ $lecturer->quota - $lecturer->used_quota }} / {{ $lecturer->quota }}</div>
            <div class="stat-label">Sisa Kuota Bimbingan</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">{{ $pendingSubmissions->count() }}</div>
            <div class="stat-label">Permintaan Masuk</div>
        </div>
    </div>

    <h3 class="mb-3">Permintaan Bimbingan Masuk</h3>
    <div class="table-container">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>Nama Mahasiswa</th>
                    <th>NIM</th>
                    <th>Topik Penelitian</th>
                    <th>Tanggal Pengajuan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pendingSubmissions as $submission)
                    <tr>
                        <td>{{ $submission->student->user->name }}</td>
                        <td>{{ $submission->student->nim }}</td>
                        <td>{{ $submission->research_topic }}</td>
                        <td>{{ $submission->created_at->format('d M Y') }}</td>
                        <td>
                            <form action="{{ route('dosen.requests.approve', $submission->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn-action" style="background: #28a745;">Terima</button>
                            </form>
                            {{-- Add Reject implementation later if needed --}}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">Belum ada permintaan bimbingan baru.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($approvedSubmissions->count() > 0)
        <h3 class="mt-5 mb-3">Mahasiswa Bimbingan Aktif</h3>
        <div class="table-container">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>NIM</th>
                        <th>Topik</th>
                        <th>Tanggal Diterima</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($approvedSubmissions as $sub)
                        <tr>
                            <td>{{ $sub->student->user->name }}</td>
                            <td>{{ $sub->student->nim }}</td>
                            <td>{{ $sub->research_topic }}</td>
                            <td>{{ $sub->approved_at ? \Carbon\Carbon::parse($sub->approved_at)->format('d M Y') : '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endif

{{-- MAHASISWA SECTION --}}
@if(auth()->user()->role == 'mahasiswa')
    {{-- Status Pengajuan Saya --}}
    @if($submissions->count() > 0)
        <div class="mb-5">
            <h3 class="mb-3">Status Pengajuan Saya</h3>
            <div class="table-container">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Dosen Dituju</th>
                            <th>Topik</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($submissions as $sub)
                            <tr>
                                <td>{{ $sub->lecturer->user->name }}</td>
                                <td>{{ $sub->research_topic }}</td>
                                <td>
                                    @if($sub->status == 'approved')
                                        <span class="badge badge-success">Diterima</span>
                                    @elseif($sub->status == 'rejected')
                                        <span class="badge badge-danger">Ditolak</span>
                                    @else
                                        <span class="badge badge-warning">Menunggu Konfirmasi</span>
                                    @endif
                                </td>
                                <td>{{ $sub->created_at->format('d M Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- Daftar Dosen & Kuota --}}
    <h3 class="mb-3">Daftar Kuota Dosen Pembimbing</h3>
    
    <div class="table-container">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>Nama Dosen</th>
                    <th>NIP</th>
                    <th>Bidang Keahlian</th>
                    <th>Sisa Kuota</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($lecturers as $dosen)
                    @php
                        $sisa = $dosen->quota - $dosen->used_quota;
                    @endphp
                    <tr>
                        <td>{{ $dosen->user->name }}</td>
                        <td>{{ $dosen->nip }}</td>
                        <td>{{ $dosen->expertise }}</td>
                        <td>
                            @if($sisa > 0)
                                <span class="badge badge-info">{{ $sisa }} dari {{ $dosen->quota }}</span>
                            @else
                                <span class="badge badge-danger">Penuh</span>
                            @endif
                        </td>
                        <td>
                            @if($sisa > 0)
                                @if(isset($canSubmitMore) && $canSubmitMore)
                                    <button class="btn-action" onclick="openApplicationModal('{{ $dosen->id }}', '{{ $dosen->user->name }}')">
                                        Ajukan Bimbingan
                                    </button>
                                @else
                                    <button class="btn-action" disabled title="Batas pengajuan tercapai">Batas Tercapai</button>
                                @endif
                            @else
                                <button class="btn-action" disabled>Penuh</button>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Modal Pengajuan --}}
    <div id="applicationModal" class="modal-overlay">
        <div class="modal-content">
            <span class="close-modal" onclick="closeApplicationModal()">&times;</span>
            <h3 class="mb-4">Ajukan Bimbingan</h3>
            <p>Dosen: <span id="modalDosenName" style="font-weight:bold"></span></p>
            
            <form action="{{ route('mahasiswa.submit') }}" method="POST">
                @csrf
                <input type="hidden" name="lecturer_id" id="modalLecturerId">
                <input type="hidden" name="priority" value="1"> 
                
                <div class="form-group mb-4">
                    <label for="research_topic" style="display:block; margin-bottom: 0.5rem; font-weight:600;">Judul Topik Pengajuan / Skripsi</label>
                    <textarea name="research_topic" id="research_topic" rows="4" class="form-control" style="width:100%; padding:0.8rem; border:1px solid #ddd; border-radius:6px;" required placeholder="Jelaskan secara singkat topik penelitian yang ingin Anda ajukan..."></textarea>
                </div>

                <button type="submit" class="btn-action w-100" style="width:100%">Kirim Pengajuan</button>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        function openApplicationModal(lecturerId, lecturerName) {
            document.getElementById('modalLecturerId').value = lecturerId;
            document.getElementById('modalDosenName').innerText = lecturerName;
            document.getElementById('applicationModal').style.display = 'flex';
        }

        function closeApplicationModal() {
            document.getElementById('applicationModal').style.display = 'none';
        }

        // Close on outside click
        window.onclick = function(event) {
            if (event.target == document.getElementById('applicationModal')) {
                closeApplicationModal();
            }
        }
    </script>
    @endpush
@endif

@endsection
