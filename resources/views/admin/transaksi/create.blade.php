@extends('layouts.admin')

@section('header_title', 'Tambah Transaksi Baru')

@section('content')
    <div style="background: white; padding: 30px; border-radius: 16px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); max-width: 800px;">
        <form action="{{ route('admin.transaksi.store') }}" method="POST" id="transaksiForm">
            @csrf
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div>
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 500;">Tanggal Pesanan</label>
                        <input type="date" name="tanggal_pesanan" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;" value="{{ date('Y-m-d') }}">
                        @error('tanggal_pesanan') <span style="color: red; font-size: 0.8rem;">{{ $message }}</span> @enderror
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 500;">Nama Pembeli</label>
                        <input type="text" name="nama_pembeli" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;" value="{{ old('nama_pembeli') }}">
                        @error('nama_pembeli') <span style="color: red; font-size: 0.8rem;">{{ $message }}</span> @enderror
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 500;">Nomor Telepon</label>
                        <input type="text" name="telephone" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;" value="{{ old('telephone') }}">
                        @error('telephone') <span style="color: red; font-size: 0.8rem;">{{ $message }}</span> @enderror
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 500;">Alamat</label>
                        <textarea name="alamat" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; min-height: 100px;">{{ old('alamat') }}</textarea>
                        @error('alamat') <span style="color: red; font-size: 0.8rem;">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div>
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 500;">Pilih Barang</label>
                        <select name="id_barang" id="id_barang" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;" onchange="updateBarangInfo()">
                            <option value="">-- Pilih Barang --</option>
                            @foreach($barangs as $barang)
                                <option value="{{ $barang->id_barang }}" data-harga="{{ $barang->harga_barang }}" data-gambar="{{ asset('storage/' . $barang->gambar) }}">
                                    {{ $barang->nama_barang }} - Rp. {{ number_format($barang->harga_barang, 0, ',', '.') }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_barang') <span style="color: red; font-size: 0.8rem;">{{ $message }}</span> @enderror
                    </div>

                    <!-- Preview Gambar -->
                    <div id="preview_container" style="display: none; margin-bottom: 20px; text-align: center;">
                        <img id="preview_gambar" src="" alt="Preview" style="max-width: 100%; height: 180px; object-fit: cover; border-radius: 12px; border: 2px solid #a855f7;">
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 500;">Jumlah Pesanan</label>
                        <input type="number" id="jumlah_pesanan" name="jumlah_pesanan" required min="1" style="width: 150px; padding: 12px; border: 1px solid #ddd; border-radius: 8px;" value="{{ old('jumlah_pesanan', 1) }}" oninput="calculateTotal()">
                        @error('jumlah_pesanan') <span style="color: red; font-size: 0.8rem;">{{ $message }}</span> @enderror
                    </div>

                    <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                        <div style="font-size: 0.9rem; color: #666; margin-bottom: 5px;">Total Pembayaran</div>
                        <div style="font-size: 1.5rem; font-weight: 700; color: #1e293b;" id="display_total">Rp. 0</div>
                        <input type="hidden" id="total_pembayaran_hidden" value="0">
                    </div>

                    <div style="margin-bottom: 30px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 500;">Nominal Pembayaran (Rp)</label>
                        <input type="number" id="nominal_pembayaran" name="nominal_pembayaran" required min="0" style="width: 100%; padding: 12px; border: 2px solid #3b82f6; border-radius: 8px; font-size: 1.1rem;" value="{{ old('nominal_pembayaran') }}" oninput="calculateKembalian()">
                        <div id="status_pembayaran_text" style="margin-top: 8px; font-weight: 600;"></div>
                        @error('nominal_pembayaran') <span style="color: red; font-size: 0.8rem;">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <div style="display: flex; gap: 15px; border-top: 1px solid #eee; padding-top: 20px;">
                <a href="{{ route('admin.transaksi.index') }}" class="btn" style="background: #e5e7eb; color: #374151;">Batal</a>
                <button type="submit" class="btn btn-blue" style="flex: 1;"><i class="fas fa-check"></i> Simpan Transaksi</button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    function updateBarangInfo() {
        const select = document.getElementById('id_barang');
        const selectedOption = select.options[select.selectedIndex];
        
        // Update Image
        const previewContainer = document.getElementById('preview_container');
        const previewGambar = document.getElementById('preview_gambar');
        if(selectedOption.value) {
            const imgSrc = selectedOption.getAttribute('data-gambar');
            if(imgSrc && imgSrc !== window.location.origin + '/storage/') {
                previewGambar.src = imgSrc;
                previewContainer.style.display = 'block';
            } else {
                previewContainer.style.display = 'none';
            }
        } else {
            previewContainer.style.display = 'none';
        }

        calculateTotal();
    }

    function calculateTotal() {
        const select = document.getElementById('id_barang');
        const selectedOption = select.options[select.selectedIndex];
        const qty = parseInt(document.getElementById('jumlah_pesanan').value) || 0;
        
        let harga = 0;
        if(selectedOption.value) {
            harga = parseInt(selectedOption.getAttribute('data-harga')) || 0;
        }

        const total = harga * qty;
        document.getElementById('total_pembayaran_hidden').value = total;
        document.getElementById('display_total').innerText = 'Rp. ' + new Intl.NumberFormat('id-ID').format(total);
        
        calculateKembalian();
    }

    function calculateKembalian() {
        const total = parseInt(document.getElementById('total_pembayaran_hidden').value) || 0;
        const bayar = parseInt(document.getElementById('nominal_pembayaran').value) || 0;
        const statusText = document.getElementById('status_pembayaran_text');

        if (bayar >= total && total > 0) {
            const kembalian = bayar - total;
            statusText.innerHTML = `<span style="color: #10b981;">Lunas</span> (Kembalian: Rp. ${new Intl.NumberFormat('id-ID').format(kembalian)})`;
        } else if (bayar > 0 && bayar < total) {
            const hutang = total - bayar;
            statusText.innerHTML = `<span style="color: #ef4444;">Belum Lunas</span> (Hutang: Rp. ${new Intl.NumberFormat('id-ID').format(hutang)})`;
        } else {
            statusText.innerHTML = '';
        }
    }
</script>
@endpush
