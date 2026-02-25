@extends('petugas.dashboard')

@section('content')

<style>
.chat-container {
    max-width: 600px;
}

.chat-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.chat-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 15px;
    background: #111;
    border: 1px solid #333;
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.3s;
}

.chat-item:hover {
    background: #1a1a1a;
    border-color: #0066ff;
    transform: translateX(5px);
}

.chat-avatar {
    width: 50px;
    height: 50px;
    min-width: 50px;
    border-radius: 50%;
    background: #333;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    color: #0066ff;
}

.chat-avatar img {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    object-fit: cover;
}

.chat-content {
    flex: 1;
    min-width: 0;
}

.chat-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 5px;
}

.chat-name {
    font-weight: bold;
    color: #fff;
}

.chat-time {
    font-size: 12px;
    color: #999;
}

.chat-status {
    display: inline-block;
    padding: 3px 8px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: bold;
}

.status-baru {
    background: #ff4444;
    color: white;
}

.status-diproses {
    background: #ffd000;
    color: #000;
}

.status-selesai {
    background: #00ff4c;
    color: #000;
}

.chat-preview {
    font-size: 13px;
    color: #aaa;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.page-title {
    margin-bottom: 20px;
}

.page-title h2 {
    margin: 0;
}

.empty-state {
    text-align: center;
    padding: 40px 20px;
    color: #aaa;
}

.empty-state i {
    font-size: 48px;
    margin-bottom: 15px;
    display: block;
}
</style>

<div class="page-title">
    <h2>KELOLA LAPORAN</h2>
    <p style="color: #aaa; margin-top: 5px;">Total: {{ $laporans->count() }} laporan</p>
</div>

@if($laporans->isEmpty())
    <div class="empty-state">
        <i class="bi bi-chat-left"></i>
        <p>Tidak ada laporan</p>
    </div>
@else
<div class="chat-container">
    <div class="chat-list">
        @foreach($laporans as $laporan)
        <a href="{{ route('petugas.laporan.show', $laporan->id) }}" style="text-decoration: none; color: inherit;">
            <div class="chat-item">
                <div class="chat-avatar">
                    @if($laporan->user->profile_image)
                        <img src="{{ asset('storage/' . $laporan->user->profile_image) }}" alt="{{ $laporan->user->name }}">
                    @else
                        <img src="{{ asset('images/logo.png') }}" alt="logo">
                    @endif
                </div>

                <div class="chat-content">
                    <div class="chat-header">
                        <span class="chat-name">{{ $laporan->user->name }}</span>
                        <span class="chat-time">{{ $laporan->created_at->diffForHumans() }}</span>
                    </div>
                    <div style="margin-bottom: 8px;">
                        <span class="chat-status {{ 'status-' . $laporan->status }}">
                            {{ ucfirst($laporan->status) }}
                        </span>
                    </div>
                    <div class="chat-preview" title="{{ $laporan->isi }}">
                        {{ $laporan->getExcerpt(80) }}
                    </div>
                </div>
            </div>
        </a>
        @endforeach
    </div>
</div>
@endif

@endsection
