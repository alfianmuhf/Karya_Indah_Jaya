@extends('layouts.admin')

@section('header_title', 'Tambah Barang')

@section('content')
    <div style="background: white; padding: 30px; border-radius: 16px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); max-width: 600px;">
        <form action="{{ route('admin.barang.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 500;">Nama Barang</label>
                <input type="text" name="nama_barang" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;" value="{{ old('nama_barang') }}">
                @error('nama_barang') <span style="color: red; font-size: 0.8rem;">{{ $message }}</span> @enderror
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 500;">Harga Barang (Rp)</label>
                <input type="number" name="harga_barang" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;" value="{{ old('harga_barang') }}">
                @error('harga_barang') <span style="color: red; font-size: 0.8rem;">{{ $message }}</span> @enderror
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 500;">Satuan (Contoh: pcs, sak, meter)</label>
                <input type="text" name="satuan" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;" value="{{ old('satuan') }}">
                @error('satuan') <span style="color: red; font-size: 0.8rem;">{{ $message }}</span> @enderror
            </div>

            <div style="margin-bottom: 30px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 500;">Gambar Barang</label>
                <input type="file" name="gambar" required accept="image/*" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px; background: #f9f9f9;">
                @error('gambar') <span style="color: red; font-size: 0.8rem;">{{ $message }}</span> @enderror
            </div>

            <div style="display: flex; gap: 15px;">
                <a href="{{ route('admin.barang.index') }}" class="btn" style="background: #e5e7eb; color: #374151;">Kembali</a>
                <button type="submit" class="btn btn-blue"><i class="fas fa-save"></i> Simpan Barang</button>
            </div>
        </form>
    </div>
@endsection
