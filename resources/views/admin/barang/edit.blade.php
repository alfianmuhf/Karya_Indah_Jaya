@extends('layouts.admin')

@section('header_title', 'Edit Barang')

@section('content')
    <div style="background: white; padding: 30px; border-radius: 16px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); max-width: 600px;">
        <form action="{{ route('admin.barang.update', $barang->id_barang) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 500;">Nama Barang</label>
                <input type="text" name="nama_barang" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;" value="{{ old('nama_barang', $barang->nama_barang) }}">
                @error('nama_barang') <span style="color: red; font-size: 0.8rem;">{{ $message }}</span> @enderror
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 500;">Harga Barang (Rp)</label>
                <input type="number" name="harga_barang" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;" value="{{ old('harga_barang', $barang->harga_barang) }}">
                @error('harga_barang') <span style="color: red; font-size: 0.8rem;">{{ $message }}</span> @enderror
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 500;">Satuan</label>
                <input type="text" name="satuan" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;" value="{{ old('satuan', $barang->satuan) }}">
                @error('satuan') <span style="color: red; font-size: 0.8rem;">{{ $message }}</span> @enderror
            </div>

            <div style="margin-bottom: 30px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 500;">Gambar Barang (Opsional)</label>
                @if($barang->gambar)
                    <div style="margin-bottom: 10px;">
                        <img src="{{ asset('storage/' . $barang->gambar) }}" alt="preview" style="height: 100px; border-radius: 8px; object-fit: cover;">
                    </div>
                @endif
                <input type="file" name="gambar" accept="image/*" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px; background: #f9f9f9;">
                <small style="color: #666; display: block; margin-top: 5px;">Biarkan kosong jika tidak ingin mengubah gambar.</small>
                @error('gambar') <span style="color: red; font-size: 0.8rem;">{{ $message }}</span> @enderror
            </div>

            <div style="display: flex; gap: 15px;">
                <a href="{{ route('admin.barang.index') }}" class="btn" style="background: #e5e7eb; color: #374151;">Kembali</a>
                <button type="submit" class="btn btn-blue"><i class="fas fa-save"></i> Update Barang</button>
            </div>
        </form>
    </div>
@endsection
