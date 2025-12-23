@extends('admin.template')

@section('content')
<div class="white-box">
    <h3 class="box-title m-b-0">Daftar Pengajuan Event Guest</h3>
    <div class="table-responsive mt-3">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Pengaju</th>
                    <th>Event</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pengajuan as $row)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        <b>{{ $row->nama_pengaju }}</b><br>
                        <small>{{ $row->wa_pengaju }}</small>
                    </td>
                    <td>
                        {{ $row->nama_event }}<br>
                        <span class="badge bg-info">{{ $row->kategori }}</span>
                    </td>
                    <td>{{ $row->tanggal }}</td>
                    <td>
                        @if($row->status == 'pending')
                            <span class="badge bg-warning text-dark">Menunggu</span>
                        @elseif($row->status == 'diterima')
                            <span class="badge bg-success">Diterima</span>
                        @else
                            <span class="badge bg-danger">Ditolak</span>
                        @endif
                    </td>
                    <td>
                        @if($row->status == 'pending')
                            <a href="{{ route('admin.pengajuan.approve', $row->id) }}" class="btn btn-success btn-sm" onclick="return confirm('Setujui event ini?')"><i class="fas fa-check"></i> Terima</a>
                            <a href="{{ route('admin.pengajuan.reject', $row->id) }}" class="btn btn-danger btn-sm" onclick="return confirm('Tolak event ini?')"><i class="fas fa-times"></i> Tolak</a>
                        @else
                            <button class="btn btn-secondary btn-sm" disabled>Selesai</button>
                        @endif
                        
                        <form action="{{ route('admin.pengajuan.destroy', $row->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-outline-danger btn-sm" onclick="return confirm('Hapus data ini?')"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection