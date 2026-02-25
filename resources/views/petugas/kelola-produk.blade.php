@extends('petugas.dashboard')

@section('content')

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
.product-card {
    width:230px;
    background:#fff;
    border-radius:18px;
    padding:12px;
    position:relative;
    color:#000;
    box-shadow: 0 8px 20px rgba(0,0,0,0.4);
}

.product-card img {
    width:100%;
    height:180px;
    object-fit:cover;
    border-radius:14px;
}

.action-btn {
    position:absolute;
    top:10px;
    right:10px;
    display:flex;
    gap:10px;
}

.action-btn button {
    border:none;
    background:none;
    font-size:18px;
}
</style>

{{-- ================= HEADER (INI NOMOR 3) ================= --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="m-0">KELOLA PRODUK</h3>

    <button class="btn btn-primary rounded-circle fs-4 px-3"
            data-bs-toggle="modal"
            data-bs-target="#tambahProdukModal">
        <i class="bi bi-plus"></i>
    </button>
</div>
{{-- ======================================================== --}}

{{-- ================= LIST PRODUK ================= --}}
<div class="d-flex gap-4 flex-wrap">

@foreach ($produks as $produk)
<div class="product-card">

    <img src="{{ asset('storage/'.$produk->gambar) }}">

    <div class="mt-2">
        <small class="text-muted">{{ $produk->nama }}</small>

        <p class="fw-bold mb-1">{{ $produk->nama }}</p>

        <small>{!! nl2br(e($produk->deskripsi)) !!}</small>

        <strong class="d-block mt-1">
            Rp{{ number_format($produk->harga,0,',','.') }}
        </strong>
    </div>

    <div class="action-btn">

        {{-- HAPUS --}}
        <form action="{{ route('petugas.produk.destroy', $produk->id) }}"
              method="POST"
              onsubmit="return confirm('Yakin hapus produk ini?')">
            @csrf
            @method('DELETE')
            <button>
                <i class="bi bi-trash-fill text-danger"></i>
            </button>
        </form>

        {{-- EDIT --}}
        <button data-bs-toggle="modal"
                data-bs-target="#editProdukModal{{ $produk->id }}">
            <i class="bi bi-pencil-square text-primary"></i>
        </button>

    </div>
</div>

{{-- ================= MODAL EDIT ================= --}}
<div class="modal fade" id="editProdukModal{{ $produk->id }}">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark text-white">

            <div class="modal-header">
                <h5>Edit Produk</h5>
                <button class="btn-close btn-close-white"
                        data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('petugas.produk.update', $produk->id) }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="modal-body">
                    <input name="nama"
                           class="form-control mb-2"
                           value="{{ $produk->nama }}">

                    <input name="harga"
                           class="form-control mb-2"
                           value="{{ $produk->harga }}">

                    <textarea name="deskripsi"
                              class="form-control mb-2"
                              rows="4">{{ $produk->deskripsi }}</textarea>

                    <div class="mb-2">
                        <img src="{{ asset('storage/'.$produk->gambar) }}"
                             alt="gambar-{{ $produk->id }}"
                             style="width:100%;height:160px;object-fit:cover;border-radius:10px;" />
                    </div>

                    <input type="file"
                           id="file-input-{{ $produk->id }}"
                           name="gambar"
                           class="form-control"
                           onchange="showPreview(this, '{{ $produk->id }}')">

                    <div class="mt-2">
                        <small id="file-name-{{ $produk->id }}" class="text-muted">No file chosen</small>
                        <div class="mt-2">
                            <img id="preview-{{ $produk->id }}" src="" alt="preview" style="display:none;width:100%;height:150px;object-fit:cover;border-radius:8px;" />
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary">Update</button>
                </div>
            </form>

        </div>
    </div>
</div>
{{-- ======================================================== --}}

@endforeach
</div>

{{-- ================= MODAL TAMBAH ================= --}}
<div class="modal fade" id="tambahProdukModal">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark text-white">

            <div class="modal-header">
                <h5>Tambah Produk</h5>
                <button class="btn-close btn-close-white"
                        data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('petugas.produk.store') }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf

                <div class="modal-body">
                    <input name="nama"
                           class="form-control mb-2"
                           placeholder="Nama Produk">

                    <input name="harga"
                           class="form-control mb-2"
                           placeholder="Harga">

                    <textarea name="deskripsi"
                              class="form-control mb-2"
                              rows="4"
                              placeholder="OS, RAM, Storage, dll"></textarea>

                    <input type="file"
                           name="gambar"
                           class="form-control">
                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary">Simpan</button>
                </div>
            </form>

        </div>
    </div>
</div>
{{-- ======================================================== --}}

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
function showPreview(input, id) {
    const fileNameEl = document.getElementById('file-name-' + id);
    const previewEl = document.getElementById('preview-' + id);

    if (input.files && input.files[0]) {
        fileNameEl.textContent = input.files[0].name;
        const reader = new FileReader();
        reader.onload = function(e) {
            previewEl.src = e.target.result;
            previewEl.style.display = 'block';
        }
        reader.readAsDataURL(input.files[0]);
    } else {
        fileNameEl.textContent = 'No file chosen';
        previewEl.src = '';
        previewEl.style.display = 'none';
    }
}
</script>

@endsection