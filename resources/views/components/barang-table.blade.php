<tr>
    <td scope="row">{{ $barang->id }}</td>
    <td>{{ $barang->kategori }}</td>
    <td>{{ $barang->nama }}</td>
    <td>{{ $barang->harga }}</td>
    <td>{{ $barang->jumlah }}</td>
    <td><img src="{{ asset('storage/' . $barang->foto) }}" alt="{{ $barang->nama }}" width="100">
    </td>
    <td>
        @auth
            @if (auth()->user()->role === 'admin')
                <a href="/admin/barang/edit/{{ $barang->id }}" class="btn btn-warning btn-sm">
                    Edit
                </a>

            <form action="/admin/barang/delete/{{ $barang->id }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm">
                    Delete
                </button>
            </form>
        @else
            <form action="/keranjang/tambah/{{ $barang->id }}" method="POST">
                @csrf
                <button class="btn btn-primary btn-sm">
                    + Keranjang
                </button>
            </form>
        @endif
    @endauth
</tr>
