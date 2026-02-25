@extends('petugas.dashboard')

@section('content')

<style>
.detail-container {
    max-width: 800px;
}

.back-button {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #0066ff;
    text-decoration: none;
    margin-bottom: 20px;
    font-weight: bold;
    transition: opacity 0.3s;
}

.back-button:hover {
    opacity: 0.8;
}

.chat-bubble-container {
    background: #111;
    border: 2px solid #333;
    border-radius: 18px;
    padding: 20px;
    margin-bottom: 20px;
}

.message-sender {
    display: flex;
    align-items: flex-end;
    gap: 10px;
    margin-bottom: 20px;
}

.sender-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #333;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
}

.sender-avatar img {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    object-fit: cover;
}

.message-bubble {
    flex: 1;
}

.bubble-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
}

.sender-name {
    font-weight: bold;
    color: #fff;
}

.send-time {
    font-size: 12px;
    color: #999;
}

.status-badge {
    display: inline-block;
    padding: 5px 12px;
    border-radius: 12px;
    font-size: 12px;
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

.bubble-content {
    background: #1a1a1a;
    padding: 15px;
    border-radius: 12px;
    border-left: 4px solid #0066ff;
    color: #fff;
    line-height: 1.6;
    word-wrap: break-word;
}

.info-section {
    background: #111;
    border: 1px solid #333;
    border-radius: 12px;
    padding: 20px;
    margin-top: 20px;
}

.info-row {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    border-bottom: 1px solid #333;
}

.info-row:last-child {
    border-bottom: none;
}

.info-label {
    color: #aaa;
    font-weight: bold;
}

.info-value {
    color: #fff;
    text-align: right;
}

.action-buttons {
    display: flex;
    gap: 10px;
    margin-top: 20px;
}

.btn-status {
    flex: 1;
    padding: 12px;
    border: none;
    border-radius: 8px;
    color: white;
    font-weight: bold;
    cursor: pointer;
    transition: opacity 0.3s;
}

.btn-status:hover:not(:disabled) {
    opacity: 0.8;
}

.btn-status:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

.btn-baru {
    background: #ff4444;
}

.btn-diproses {
    background: #ffd000;
    color: #000;
}

.btn-selesai {
    background: #00ff4c;
    color: #000;
}

.btn-back {
    background: #333;
    color: #fff;
}

.title {
    background: #1a1a1a;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 20px;
    border-left: 4px solid #0066ff;
}

.title h3 {
    margin: 0;
    color: #fff;
}

/* TANGGAPAN SECTION */
.tanggapan-section {
    margin-top: 30px;
    background: #111;
    border: 2px solid #333;
    border-radius: 18px;
    padding: 20px;
}

.tanggapan-title {
    color: #0066ff;
    font-size: 16px;
    font-weight: bold;
    margin-top: 0;
    margin-bottom: 15px;
}

.tanggapan-list {
    display: flex;
    flex-direction: column;
    gap: 15px;
    margin-bottom: 20px;
}

.tanggapan-item {
    background: #1a1a1a;
    padding: 15px;
    border-radius: 12px;
    border-left: 4px solid #00ff4c;
}

.tanggapan-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
}

.tanggapan-sender {
    font-weight: bold;
    color: #0066ff;
}

.tanggapan-time {
    font-size: 12px;
    color: #999;
}

.tanggapan-content {
    color: #fff;
    line-height: 1.5;
    word-wrap: break-word;
}

.empty-tanggapan {
    padding: 20px;
    text-align: center;
    color: #999;
    background: #0a0a0a;
    border-radius: 8px;
    margin-bottom: 20px;
}

.form-group {
    margin-bottom: 15px;
}

.form-group label {
    display: block;
    color: #aaa;
    font-weight: bold;
    margin-bottom: 8px;
}

.form-group textarea {
    width: 100%;
    background: #1a1a1a;
    border: 1px solid #333;
    border-radius: 8px;
    padding: 12px;
    color: #fff;
    font-family: inherit;
    font-size: 14px;
    resize: vertical;
    min-height: 100px;
}

.form-group textarea:focus {
    outline: none;
    border-color: #0066ff;
    box-shadow: 0 0 0 2px rgba(0, 102, 255, 0.2);
}

.btn-submit {
    background: #0066ff;
    color: white;
    border: none;
    padding: 12px 24px;
    border-radius: 8px;
    font-weight: bold;
    cursor: pointer;
    transition: opacity 0.3s;
}

.btn-submit:hover {
    opacity: 0.9;
}

.alert {
    padding: 12px 15px;
    border-radius: 8px;
    margin-bottom: 15px;
}

.alert-success {
    background: #00ff4c;
    color: #000;
    font-weight: bold;
}

.alert-error {
    background: #ff4444;
    color: white;
}
</style>

<div class="detail-container">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            @foreach($errors->all() as $error)
                {{ $error }}<br>
            @endforeach
        </div>
    @endif

    <a href="{{ route('petugas.laporan.index') }}" class="back-button">
        ← Kembali ke Daftar Laporan
    </a>

    <div class="title">
        <h3>{{ $laporan->judul }}</h3>
    </div>

    <div class="chat-bubble-container">
        <div class="message-sender">
            <div class="sender-avatar">
                @if($laporan->user->profile_image)
                    <img src="{{ asset('storage/' . $laporan->user->profile_image) }}" alt="{{ $laporan->user->name }}">
                @else
                    <img src="{{ asset('images/logo.png') }}" alt="logo">
                @endif
            </div>

            <div class="message-bubble" style="width: 100%;">
                <div class="bubble-header" style="width: 100%; margin-bottom: 10px;">
                    <div>
                        <div class="sender-name">{{ $laporan->user->name }}</div>
                        <div class="send-time">{{ $laporan->created_at->translatedFormat('d F Y H:i') }}</div>
                    </div>
                    <span class="status-badge {{ 'status-' . $laporan->status }}">
                        {{ ucfirst($laporan->status) }}
                    </span>
                </div>
            </div>
        </div>

        <div class="bubble-content">
            {{ $laporan->isi }}
        </div>
    </div>

    <div class="info-section">
        <h4 style="margin-top: 0; color: #0066ff;">Informasi Pelapor</h4>
        <div class="info-row">
            <span class="info-label">Nama</span>
            <span class="info-value">{{ $laporan->user->name }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Email</span>
            <span class="info-value">{{ $laporan->user->email }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">No. Handphone</span>
            <span class="info-value">{{ $laporan->user->nomor_handphone ?? '-' }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Tanggal Laporan</span>
            <span class="info-value">{{ $laporan->created_at->translatedFormat('d F Y') }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Status</span>
            <span class="info-value">
                <span class="status-badge {{ 'status-' . $laporan->status }}">
                    {{ ucfirst($laporan->status) }}
                </span>
            </span>
        </div>
    </div>

    <div class="action-buttons">
        <form action="{{ route('petugas.laporan.updateStatus', $laporan->id) }}" method="POST" style="flex: 1;">
            @csrf
            @method('PUT')
            <input type="hidden" name="status" value="baru">
            <button type="submit" class="btn-status btn-baru" {{ $laporan->status === 'baru' ? 'disabled' : '' }}>
                Tandai Baru
            </button>
        </form>

        <form action="{{ route('petugas.laporan.updateStatus', $laporan->id) }}" method="POST" style="flex: 1;">
            @csrf
            @method('PUT')
            <input type="hidden" name="status" value="diproses">
            <button type="submit" class="btn-status btn-diproses" {{ $laporan->status === 'diproses' ? 'disabled' : '' }}>
                Sedang Diproses
            </button>
        </form>

        <form action="{{ route('petugas.laporan.updateStatus', $laporan->id) }}" method="POST" style="flex: 1;">
            @csrf
            @method('PUT')
            <input type="hidden" name="status" value="selesai">
            <button type="submit" class="btn-status btn-selesai" {{ $laporan->status === 'selesai' ? 'disabled' : '' }}>
                Selesai
            </button>
        </form>
    </div>

    <!-- TANGGAPAN SECTION -->
    <div class="tanggapan-section">
        <h4 class="tanggapan-title">Tanggapan ({{ $laporan->tanggapans->count() }})</h4>

        @if($laporan->tanggapans->isEmpty())
            <div class="empty-tanggapan">
                <i class="bi bi-chat-dots"></i><br>
                Belum ada tanggapan
            </div>
        @else
            <div class="tanggapan-list">
                @foreach($laporan->tanggapans as $tanggapan)
                <div class="tanggapan-item">
                    <div class="tanggapan-header">
                        <span class="tanggapan-sender">Petugas</span>
                        <span class="tanggapan-time">{{ $tanggapan->created_at->diffForHumans() }}</span>
                    </div>
                    <div class="tanggapan-content">
                        {{ $tanggapan->isi }}
                    </div>
                </div>
                @endforeach
            </div>
        @endif

        <!-- FORM TAMBAH TANGGAPAN -->
        <form action="{{ route('petugas.tanggapan.store', $laporan->id) }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="isi">Tulis Tanggapan</label>
                <textarea id="isi" name="isi" placeholder="Ketik tanggapan anda di sini..." required></textarea>
                @error('isi')
                    <div style="color: #ff4444; font-size: 12px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn-submit">
                <i class="bi bi-send"></i> Kirim Tanggapan
            </button>
        </form>
    </div>
</div>

@endsection
