@extends('layouts.admin')

@section('content')
    <div class="container mt-3">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-cart-plus me-2"></i>Tambah Penjualan</h5>
            </div>
            <div class="card-body">

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('kasir.penjualan.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Nama Barang</label>
                        <select name="barang_id" class="form-select" id="barangSelect">
                            <option value="">-- Pilih Barang --</option>
                            @foreach ($barangs as $barang)
                                <option value="{{ $barang->id }}" data-harga="{{ $barang->harga }}"
                                    data-stok="{{ $barang->stok }}" {{ old('barang_id') == $barang->id ? 'selected' : '' }}>
                                    {{ $barang->nama_barang }} - Rp {{ number_format($barang->harga, 0, ',', '.') }}
                                    (Stok: {{ $barang->stok }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Harga Satuan</label>
                        <input type="text" class="form-control" id="hargaSatuan" readonly placeholder="Otomatis terisi">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jumlah</label>
                        <input type="number" name="jumlah" class="form-control" id="jumlahInput" min="1"
                            value="{{ old('jumlah', 1) }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Total Harga</label>
                        <input type="text" class="form-control" id="totalHarga" readonly placeholder="Otomatis terisi">
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Simpan
                        </button>
                        <a href="{{ route('kasir.penjualan.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            const barangSelect = document.getElementById('barangSelect');
            const hargaSatuan = document.getElementById('hargaSatuan');
            const jumlahInput = document.getElementById('jumlahInput');
            const totalHarga = document.getElementById('totalHarga');

            function formatRupiah(angka) {
                return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            }

            function hitungTotal() {
                const harga = parseInt(barangSelect.selectedOptions[0]?.dataset.harga || 0);
                const jumlah = parseInt(jumlahInput.value || 0);
                hargaSatuan.value = formatRupiah(harga);
                totalHarga.value = formatRupiah(harga * jumlah);
            }

            barangSelect.addEventListener('change', hitungTotal);
            jumlahInput.addEventListener('input', hitungTotal);

            // Trigger saat load jika ada old value
            hitungTotal();
        </script>
    @endpush

@endsection
