@extends('layouts.admin')

@section('header_title', 'Detail Transaksi')

@section('content')
    <div style="background: white; padding: 30px; border-radius: 16px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); max-width: 600px;">
        <div style="margin-bottom: 30px; padding-bottom: 20px; border-bottom: 1px solid #eee;">
            <h2 style="margin-bottom: 15px; color: var(--text-dark);">Informasi Pembeli</h2>
            <table style="width: 100%; border-collapse: collapse;">
                <tr><td style="padding: 8px 0; font-weight: 500; width: 150px;">Nama</td><td style="padding: 8px 0;">: {{ $transaksi->nama_pembeli }}</td></tr>
                <tr><td style="padding: 8px 0; font-weight: 500;">Telepon</td><td style="padding: 8px 0;">: {{ $transaksi->telephone }}</td></tr>
                <tr><td style="padding: 8px 0; font-weight: 500;">Alamat</td><td style="padding: 8px 0;">: {{ $transaksi->alamat }}</td></tr>
                <tr><td style="padding: 8px 0; font-weight: 500;">Tanggal Pesanan</td><td style="padding: 8px 0;">: {{ \Carbon\Carbon::parse($transaksi->tanggal_pesanan)->format('d F Y') }}</td></tr>
            </table>
        </div>

        <div style="margin-bottom: 30px; padding-bottom: 20px; border-bottom: 1px solid #eee;">
            <h2 style="margin-bottom: 15px; color: var(--text-dark);">Detail Pesanan</h2>
            <table style="width: 100%; border-collapse: collapse;">
                <tr><td style="padding: 8px 0; font-weight: 500; width: 150px;">Barang</td><td style="padding: 8px 0;">: {{ $transaksi->barang->nama_barang ?? 'Barang telah dihapus' }}</td></tr>
                <tr><td style="padding: 8px 0; font-weight: 500;">Jumlah</td><td style="padding: 8px 0;">: {{ $transaksi->jumlah_pesanan }} {{ $transaksi->barang->satuan ?? '' }}</td></tr>
                <tr><td style="padding: 8px 0; font-weight: 500;">Total Pembayaran</td><td style="padding: 8px 0; font-weight: 700; font-size: 1.1rem;">: Rp. {{ number_format($transaksi->total_pembayaran, 0, ',', '.') }}</td></tr>
            </table>
        </div>

        <div style="margin-bottom: 30px;">
            <h2 style="margin-bottom: 15px; color: var(--text-dark);">Status Pembayaran</h2>
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="padding: 8px 0; font-weight: 500; width: 150px;">Status</td>
                    <td style="padding: 8px 0;">:
                        @if($transaksi->status_pembayaran)
                            <span style="background: #dcfce7; color: #166534; padding: 5px 10px; border-radius: 20px; font-weight: 600;">Lunas</span>
                        @else
                            <span style="background: #fee2e2; color: #991b1b; padding: 5px 10px; border-radius: 20px; font-weight: 600;">Belum Lunas</span>
                        @endif
                    </td>
                </tr>
                @if(!$transaksi->status_pembayaran)
                <tr>
                    <td style="padding: 8px 0; font-weight: 500;">Sisa Hutang</td>
                    <td style="padding: 8px 0; color: #ef4444; font-weight: 700;">: Rp. {{ number_format($transaksi->hutang, 0, ',', '.') }}</td>
                </tr>
                @endif
            </table>
        </div>

        <div style="display: flex; gap: 15px;">
            <a href="{{ route('admin.transaksi.index') }}" class="btn" style="background: #e5e7eb; color: #374151;"><i class="fas fa-arrow-left"></i> Kembali</a>
            <div style="flex: 1;"></div>
            @if(!$transaksi->status_pembayaran)
                <button type="button" class="btn btn-green" style="background: #10b981; color: white;" onclick="openBayarModal()"><i class="fas fa-money-bill-wave"></i> Pelunasan</button>
            @endif
            <a href="{{ route('admin.transaksi.edit', $transaksi->id_transaksi) }}" class="btn btn-blue"><i class="fas fa-edit"></i> Edit</a>
            <button type="button" class="btn btn-red" onclick="openDeleteModal()"><i class="fas fa-trash"></i> Hapus</button>
        </div>
    </div>

    <!-- Bayar Modal -->
    <div class="modal-overlay" id="bayarModal">
        <div class="modal-content">
            <button class="modal-close" onclick="closeBayarModal()">&times;</button>
            <h2 class="modal-title">Pelunasan Pembayaran / Cicilan</h2>
            <p style="margin-bottom: 25px; color: var(--text-gray);">
                Sisa hutang saat ini: <strong style="color: #ef4444;">Rp. {{ number_format($transaksi->hutang, 0, ',', '.') }}</strong>
            </p>
            
            <form action="{{ route('admin.transaksi.bayarHutang', $transaksi->id_transaksi) }}" method="POST">
                @csrf
                @method('PATCH')
                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 500;">Nominal Pembayaran (Rp)</label>
                    <input type="number" name="nominal_bayar" required min="1" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 1.1rem;" placeholder="Masukkan jumlah bayar...">
                </div>
                <div style="display: flex; gap: 10px; justify-content: flex-end;">
                    <button type="button" class="btn" style="background: #e5e7eb; color: #374151;" onclick="closeBayarModal()">Batal</button>
                    <button type="submit" class="btn" style="background: #10b981; color: white;">Simpan Pembayaran</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Custom Delete Modal -->
    <div class="modal-overlay" id="deleteModal">
        <div class="modal-content">
            <button class="modal-close" onclick="closeDeleteModal()">&times;</button>
            <h2 class="modal-title">Konfirmasi Hapus</h2>
            <p style="margin-bottom: 25px; color: var(--text-gray);">Apakah Anda yakin ingin menghapus transaksi ini?</p>
            
            <form action="{{ route('admin.transaksi.destroy', $transaksi->id_transaksi) }}" method="POST">
                @csrf
                @method('DELETE')
                <div style="display: flex; gap: 10px; justify-content: flex-end;">
                    <button type="button" class="btn" style="background: #e5e7eb; color: #374151;" onclick="closeDeleteModal()">Tidak</button>
                    <button type="submit" class="btn btn-red">Ya, Hapus</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function openDeleteModal() {
        document.getElementById('deleteModal').classList.add('active');
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').classList.remove('active');
    }

    function openBayarModal() {
        document.getElementById('bayarModal').classList.add('active');
    }

    function closeBayarModal() {
        document.getElementById('bayarModal').classList.remove('active');
    }
</script>
@endpush
