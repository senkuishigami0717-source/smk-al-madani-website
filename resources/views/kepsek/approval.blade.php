@extends('layouts.dashboard')

@section('content')
    <div class="admin-card">
        <div class="admin-card-header">
            <h3>Berita Menunggu Approval</h3>
            @if ($berita->isNotEmpty())
                <span class="status-badge warning">{{ $berita->count() }} menunggu</span>
            @endif
        </div>

        <div id="approvalList">
            @forelse ($berita as $item)
                <div class="pesan-item">
                    <div class="pesan-avatar" style="background: linear-gradient(135deg, #581c87, #9333ea)">
                        <i class="fas fa-newspaper"></i>
                    </div>
                    <div class="pesan-content">
                        <div class="pesan-header">
                            <div>
                                <h4>{{ $item->judul }}</h4>
                                <p class="pesan-contact"><i class="fas fa-calendar-alt"></i> {{ $item->tanggal_label }} • {{ $item->kategori }}</p>
                            </div>
                            <span class="status-badge warning">MENUNGGU</span>
                        </div>
                        <p class="pesan-body">{{ $item->ringkasan_text }}</p>
                        <div class="pesan-footer">
                            <span class="pesan-time">Penulis: {{ $item->penulis ?: 'Admin' }}</span>
                            <div class="admin-actions">
                                <form action="{{ route('kepsek.approval.approve', $item) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="admin-btn-edit" style="width: auto; padding: 0 12px; gap: 6px; background: #dcfce7; color: #16a34a" title="Setujui">
                                        <i class="fas fa-check"></i> Setujui
                                    </button>
                                </form>
                                <form action="{{ route('kepsek.approval.reject', $item) }}" method="POST" data-confirm="Yakin tolak & hapus berita ini?">
                                    @csrf
                                    <button type="submit" class="admin-btn-del" title="Tolak"><i class="fas fa-times"></i> Tolak</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <p class="empty-state">
                    <i class="fas fa-check-circle"></i>
                    Semua berita sudah di-approve
                </p>
            @endforelse
        </div>
    </div>
@endsection
