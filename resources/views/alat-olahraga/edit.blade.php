<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Alat Olahraga</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    @include('partials.navbar')

    <div class="display-container">

        <div class="header">
            <h1>Sports Equipment Rental</h1>
            <p>Kelola data alat olahraga, kondisi, dan tarif sewa.</p>
        </div>

        <div class="form-wrapper">

            <div class="form-page-header">
                <a href="{{ route('alat-olahraga.index') }}" class="link-back">← Kembali ke Daftar</a>
                <h3>Edit Alat</h3>
                <p>Ubah data untuk <strong>{{ $alat->nama_alat }}</strong>.</p>
            </div>

            <div class="form-card">

                @if ($errors->any())
                    <div class="alert-error" role="alert">
                        <strong>Data belum valid:</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('alat-olahraga.update', $alat) }}" method="post">
                    @csrf
                    @method('PUT')

                    <label for="nama_alat">Nama Alat</label>
                    <input
                        id="nama_alat"
                        name="nama_alat"
                        type="text"
                        value="{{ old('nama_alat', $alat->nama_alat) }}"
                        required
                    >

                    <div class="form-row">
                        <div>
                            <label for="kategori">Kategori Olahraga</label>
                            <select id="kategori" name="kategori" required>
                                @foreach (['Tenis', 'Futsal', 'Badminton', 'Renang', 'Basket', 'Lainnya'] as $kategori)
                                    <option value="{{ $kategori }}" @selected(old('kategori', $alat->kategori) === $kategori)>
                                        {{ $kategori }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="kondisi">Kondisi Alat</label>
                            <select id="kondisi" name="kondisi" required>
                                @foreach (['Baru', 'Baik', 'Perlu Perbaikan', 'Rusak'] as $kondisi)
                                    <option value="{{ $kondisi }}" @selected(old('kondisi', $alat->kondisi) === $kondisi)>
                                        {{ $kondisi }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <label for="tarif">Tarif Sewa per Jam</label>
                    <div class="price-input">
                        <span>Rp</span>
                        <input
                            id="tarif"
                            name="tarif"
                            type="number"
                            min="0"
                            step="1"
                            value="{{ old('tarif', $alat->tarif) }}"
                            required
                        >
                    </div>

                    <div class="form-actions">
                        <a href="{{ route('alat-olahraga.index') }}" class="btn-batal">Batal</a>
                        <button type="submit" class="btn-simpan">Simpan Perubahan</button>
                    </div>
                </form>

            </div>
        </div>

    </div>

</body>
</html>