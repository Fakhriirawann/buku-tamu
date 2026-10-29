@extends('admin.template')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="white-box">
                <h3 class="box-title">Daftar Transaksi</h3>
                <div class="table-responsive">
                    <table id="dataTables" class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Order ID</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Nomor</th>
                                <th>Tanggal</th>
                                <th>Jam</th>
                                <th>Produk</th>
                                <th>Kategori</th>
                                <th>Jumlah</th>
                                <th>Total</th>
                                <th>Catatan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($transaksi as $t)
                                <tr class="align-middle">
                                    <td>{{ $loop->iteration }}</td>
                                    <td class="text-nowrap">{{ $t->order_id }}</td>
                                    <td class="text-nowrap">{{ $t->nama }}</td>
                                    <td class="text-nowrap">{{ $t->email }}</td>
                                    <td class="text-nowrap">{{ $t->nomor }}</td>
                                    <td class="text-nowrap">{{ $t->tanggal->format('d/m/Y') }}</td>
                                    <td class="text-nowrap">{{ $t->jam }}</td>
                                    <td class="text-nowrap">{{ optional($t->produk)->namaproduk ?? '-' }}</td>
                                    <td class="text-nowrap">{{ optional($t->kategori)->namakategori ?? '-' }}</td>
                                    <td class="text-nowrap">{{ $t->jumlah }}</td>
                                    <td class="text-nowrap">{{ rupiah($t->total) }}</td>
                                    <td class="text-wrap" style="min-width: 350px">
                                        {{ $t->note }}
                                    </td>
                                    <td class="text-nowrap">
                                        @if ($t->status == 'pending')
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        @elseif ($t->status == 'success')
                                            <span class="badge bg-success">Sukses</span>
                                        @elseif ($t->status == 'failed')
                                            <span class="badge bg-danger">Gagal</span>
                                        @else
                                            <span class="badge bg-secondary">{{ ucfirst($t->status) }}</span>
                                        @endif
                                    </td>
                                    <td class="text-nowrap">
                                        <a href="{{ url(sprintf('midtrans/callback/?order_id=%s&is_admin=%s', $t->order_id, 'admin')) }}"
                                            class="btn btn-info btn-sm">
                                            <i class="fas fa-sync"></i> Cek Pembayaran
                                        </a>

                                        @if (hasPermission('order', 'delete'))
                                            <form id="delete-form-{{ $t->id }}"
                                                action="{{ route('superadmin.order.destroy', $t->id) }}" method="POST"
                                                style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="btn btn-danger btn-sm text-white"
                                                    onclick="confirmDelete({{ $t->id }})">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
