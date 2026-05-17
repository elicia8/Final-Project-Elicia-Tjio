<form action="{{ $action }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="mb-3">
        <label for="kategori" class="form-label">Kategori Barang</label><br>
        <input type="text" name="kategori" class="form-control" value="{{ old('kategori', $barang->kategori ?? '') }}">
    </div>

    <div class="mb-3">
        <label for="nama" class="form-label">Nama Barang</label><br>
        <input type="text" name="nama" class="form-control" value="{{ old('nama', $barang->nama ?? '') }}">
    </div>

    <div class="mb-3">
        <label for="harga" class="form-label">Harga Barang</label><br>
        Rp. <input type="number" name="harga" class="form-control" value="{{ old('harga', $barang->harga ?? '') }}">
    </div>

    <div class="mb-3">
        <label for="jumlah" class="form-label">Jumlah Barang</label><br>
        <input type="number" name="jumlah" class="form-control" value="{{ old('jumlah', $barang->jumlah ?? '') }}">
    </div>

    <div class="mb-3">
        <label for="foto" class="form-label">Foto Barang</label><br>
        <input type="file" name="foto" class="form-control">
    </div>

    <button class="btn {{ $barang ? 'btn-warning' : 'btn-primary' }}"
        type="submit">{{ $barang ? 'Update' : 'Submit' }}</button>
    <a class="btn btn-secondary" href="{{ route('admin.dashboard') }}">Cancel</a>
</form>
