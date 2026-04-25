@extends('layouts.admin')

@section('header_title', 'Daftar Barang')

@section('content')
    <div style="margin-bottom: 20px; display: flex; justify-content: flex-end;">
        <a href="{{ route('admin.barang.create') }}" class="btn btn-blue">
            <i class="fas fa-plus"></i> Tambah Barang
        </a>
    </div>

    <div class="grid-container">
        @forelse ($barangs as $barang)
            <div class="product-card {{ !$barang->status_barang ? 'not-ready' : '' }}">
                <div class="img-wrapper">
                    @if($barang->gambar)
                        <img src="{{ asset('storage/' . $barang->gambar) }}" alt="{{ $barang->nama_barang }}">
                    @else
                        Gambar
                    @endif
                </div>
                <h3 style="display: flex; align-items: center; justify-content: space-between;">
                    {{ $barang->nama_barang }} 
                    @if($barang->hapus_barang)
                        <span style="background: #fee2e2; color: #ef4444; font-size: 0.7rem; padding: 2px 6px; border-radius: 4px; white-space: nowrap;">Terhapus</span>
                    @endif
                </h3>
                <p>Rp. {{ number_format($barang->harga_barang, 0, ',', '.') }} / {{ $barang->satuan }}</p>
                
                <!-- Actions Container (z-index higher than overlay) -->
                <div class="actions" style="margin-bottom: 10px;">
                    <a href="{{ route('admin.barang.edit', $barang->id_barang) }}" class="btn-card-edit" style="{{ (!$barang->status_barang || $barang->hapus_barang) ? 'pointer-events: none; opacity: 0.5;' : '' }}">
                        <i class="fas fa-edit"></i>
                    </a>
                    @if($barang->hapus_barang)
                        <form action="{{ route('admin.barang.restore', $barang->id_barang) }}" method="POST" style="margin: 0;">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn" style="width: 100%; height: 100%; background-color: #3b82f6; color: white; border-radius: 8px; border: none; cursor: pointer;" title="Kembalikan Barang">
                                <i class="fas fa-undo"></i>
                            </button>
                        </form>
                    @else
                        <button type="button" class="btn-card-delete" onclick="openDeleteModal('{{ $barang->id_barang }}')">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    @endif
                </div>
                <div class="actions single">
                     <form action="{{ route('admin.barang.toggleStatus', $barang->id_barang) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn" {{ $barang->hapus_barang ? 'disabled' : '' }} style="width: 100%; background-color: {{ $barang->status_barang ? '#f59e0b' : '#10b981' }}; color: white; {{ $barang->hapus_barang ? 'opacity: 0.5; cursor: not-allowed;' : '' }}">
                            <i class="fas {{ $barang->status_barang ? 'fa-times' : 'fa-check' }}"></i> 
                            {{ $barang->status_barang ? 'Tandai Tidak Ready' : 'Tandai Ready' }}
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <p>Belum ada barang terdaftar.</p>
        @endforelse
    </div>

    <!-- Custom Delete Modal -->
    <div class="modal-overlay" id="deleteModal">
        <div class="modal-content">
            <button class="modal-close" onclick="closeDeleteModal()">&times;</button>
            <h2 class="modal-title">Konfirmasi Hapus</h2>
            <p style="margin-bottom: 25px; color: var(--text-gray);">Apakah Anda yakin ingin menghapus barang ini?</p>
            
            <form id="deleteForm" method="POST">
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
    function openDeleteModal(id) {
        const modal = document.getElementById('deleteModal');
        const form = document.getElementById('deleteForm');
        // Set the action URL dynamically
        form.action = `/admin/barang/${id}`;
        modal.classList.add('active');
    }

    function closeDeleteModal() {
        const modal = document.getElementById('deleteModal');
        modal.classList.remove('active');
    }
</script>
@endpush
