<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Alat Olahraga</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    @include('partials.navbar')

    <div class="display-container">

        <div class="header">
            <h1>Sports Equipment Rental</h1>
            <p>Daftar data alat olahraga yang tersedia.</p>
        </div>

        <div class="table-card">

            <div class="table-header">
                <div>
                    <h3>Daftar Alat</h3>
                    <p>Total {{ $alatList->count() }} alat olahraga</p>
                </div>

                <a href="{{ route('alat-olahraga.create') }}" class="btn-tambah">
                    + Tambah Alat
                </a>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Alat</th>
                        <th>Kategori Olahraga</th>
                        <th>Kondisi Alat</th>
                        <th>Tarif Sewa per Jam</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($alatList as $alat)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $alat->nama_alat }}</td>
                            <td>{{ $alat->kategori }}</td>
                            <td>{{ $alat->kondisi }}</td>
                            <td>Rp {{ number_format($alat->tarif, 0, ',', '.') }}</td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('alat-olahraga.edit', $alat) }}" class="btn-edit">
                                        Edit
                                    </a>

                                    <form action="{{ route('alat-olahraga.destroy', $alat) }}"
                                          method="post"
                                          onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-delete">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center;">
                                Belum ada data alat olahraga.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>

    </div>

</body>
</html>