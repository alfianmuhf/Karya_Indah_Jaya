@extends('layouts.admin')

@section('header_title', 'Daftar Transaksi')

@section('content')
    <div style="background: white; border-radius: 16px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); overflow: hidden;">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="background: #f8f9fa; border-bottom: 2px solid #eee;">
                    <th style="padding: 15px; font-weight: 600;">No</th>
                    <th style="padding: 15px; font-weight: 600;">Tanggal</th>
                    <th style="padding: 15px; font-weight: 600;">Nama Pembeli</th>
                    <th style="padding: 15px; font-weight: 600;">Barang</th>
                    <th style="padding: 15px; font-weight: 600;">Jml</th>
                    <th style="padding: 15px; font-weight: 600;">Total</th>
                    <th style="padding: 15px; font-weight: 600;">Status</th>
                    <th style="padding: 15px; font-weight: 600;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksis as $index => $t)
                <tr style="border-bottom: 1px solid #eee;">
                    <td style="padding: 15px;">{{ $index + 1 }}</td>
                    <td style="padding: 15px;">{{ \Carbon\Carbon::parse($t->tanggal_pesanan)->format('d/m/Y') }}</td>
                    <td style="padding: 15px;">{{ $t->nama_pembeli }}</td>
                    <td style="padding: 15px;">{{ $t->barang->nama_barang ?? '-' }}</td>
                    <td style="padding: 15px;">{{ $t->jumlah_pesanan }}</td>
                    <td style="padding: 15px;">Rp. {{ number_format($t->total_pembayaran, 0, ',', '.') }}</td>
                    <td style="padding: 15px;">
                        @if($t->status_pembayaran)
                            <span style="background: #dcfce7; color: #166534; padding: 5px 10px; border-radius: 20px; font-size: 0.8rem; font-weight: 600;">Lunas</span>
                        @else
                            <span style="background: #fee2e2; color: #991b1b; padding: 5px 10px; border-radius: 20px; font-size: 0.8rem; font-weight: 600;">Hutang</span>
                        @endif
                    </td>
                    <td style="padding: 15px;">
                        <div style="display: flex; gap: 8px;">
                            <a href="{{ route('admin.transaksi.show', $t->id_transaksi) }}" class="btn btn-purple" style="padding: 8px;" title="Lihat Detail">
                                <i class="fas fa-eye"></i> Detail
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="padding: 30px; text-align: center; color: #666;">Belum ada data transaksi.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
