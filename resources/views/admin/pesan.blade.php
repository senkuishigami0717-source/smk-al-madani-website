@extends('layouts.dashboard')

@section('content')
    <div class="admin-card">
        <div class="admin-card-header">
            <h3>Pesan Masuk dari Pengunjung</h3>
            @if ($pesanBaru > 0)
                <span class="status-badge danger">{{ $pesanBaru }} pesan baru</span>
            @endif
        </div>

        <div id="pesanList">
            @forelse ($pesan as $item)
                <div class="pesan-item {{ $item->status === 'baru' ? 'pesan-baru' : '' }}">
                    <div class="pesan-avatar">{{ $item->inisial }}</div>
                    <div class="pesan-content">
                        <div class="pesan-header">
                            <div>
                                <h4>{{ $item->nama }}</h4>
                                <p class="pesan-contact">{{ $item->email }} • {{ $item->telp }}</p>
                            </div>
                            <div class="pesan-meta">
                                @if ($item->status === 'baru')
                                    <span class="notif-dot"></span>
                                @endif
                                <span class="status-badge {{ $item->status === 'baru' ? 'danger' : 'success' }}">{{ strtoupper($item->status) }}</span>
                            </div>
                        </div>
                        <p class="pesan-subjek"><i class="fas fa-thumbtack"></i> {{ $item->subjek }}</p>
                        <p class="pesan-body">{{ $item->pesan }}</p>
                        <div class="pesan-footer">
                            <span class="pesan-time"><i class="fas fa-clock"></i> {{ $item->tanggal_label }}</span>
                            <div class="admin-actions">
                                @if ($item->status === 'baru')
                                    <form action="{{ route('admin.pesan.read', $item) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="admin-btn-edit" title="Tandai dibaca"><i class="fas fa-check"></i></button>
                                    </form>
                                @endif
                                <form action="{{ route('admin.pesan.destroy', $item) }}" method="POST" data-confirm="Yakin hapus pesan ini?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="admin-btn-del" title="Hapus pesan"><i class="fas fa-trash"></i></button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <p class="empty-state"><i class="fas fa-envelope-open-text"></i>Belum ada pesan masuk</p>
            @endforelse
        </div>
    </div>
@endsection
