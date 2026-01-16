@extends('layouts.app')

@section('title', 'Notifikasi')

@section('content')
<div class="page-header" style="display:flex; justify-content:space-between; align-items:center; gap:20px;">
    <div>
        <h1>Notifikasi</h1>
        <p>Riwayat pemberitahuan sistem</p>
    </div>

    {{-- ✅ tandai semua --}}
    @if(auth()->user()->notifications()->unread()->count() > 0)
        <form action="{{ route('notif.readAll') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline btn-sm">
                Tandai semua sudah dibaca
            </button>
        </form>
    @endif
</div>

<div class="card">
    @if($notifications->count() > 0)
        <div class="notification-list">
            @foreach($notifications as $notif)
                @php
                    $isUnread = !$notif->is_read;
                    $typeText = strtoupper(str_replace('_', ' ', $notif->type));
                @endphp

                <div class="notification-item"
                     style="
                        padding:16px;
                        border-bottom:1px solid #eee;
                        {{ $isUnread ? 'background:#f4f8ff;' : '' }}
                     ">

                    <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:20px;">
                        <div>
                            <span class="badge badge-info">
                                {{ $typeText }}
                            </span>

                            {{-- ✅ klik notif -> open -> otomatis mark as read -> redirect --}}
                            <a href="{{ route('notif.open', $notif->id) }}"
                               style="display:block; margin-top:10px; font-weight:600; color:#002060;">
                                {{ $notif->message }}
                            </a>

                            @if($isUnread)
                                <small style="display:inline-block; margin-top:6px; color:#e67e22; font-weight:600;">
                                    • Belum dibaca
                                </small>
                            @endif
                        </div>

                        <div style="font-size:13px; color:#666; white-space:nowrap;">
                            {{ $notif->created_at->diffForHumans() }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div style="padding:16px;">
            {{ $notifications->links() }}
        </div>
    @else
        <div class="empty-state" style="padding:50px; text-align:center; color:#666;">
            Tidak ada notifikasi.
        </div>
    @endif
</div>
@endsection
