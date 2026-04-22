@extends('adminlte::page')

@section('content')

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Data Transaction</h3>
        <div class="card-tools">
            @can('admin-only')
              <a href="{{ route('transaction.report') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-file"></i> Cetak PDF
            </a>
            @endcan
            <a href="{{ route('transaction.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Transaction
            </a>
        </div>
    </div>

    <div class="card-body pb-0">
        <form action="{{ route('transaction.index') }}" method="GET" class="mb-3">
            <div class="input-group">
                <input type="text" name="search" class="form-control" placeholder="Cari nama customer..." value="{{ request('search') }}">
                <div class="input-group-append">
                    <button class="btn btn-primary" type="submit">
                        <i class="fas fa-search"></i> Cari
                    </button>
                </div>
            </div>
        </form>

        {{-- Perbaikan Session Alert --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button class="close" type="button" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif
    </div>

    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
            <thead>
                <tr>
                    <th style="width: 10px">No</th>
                    <th>Name Customer</th>
                    <th>Service</th>
                    <th>Weight (Kg)</th>
                    <th>Total Price</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($transactions as $key => $transaction)
                    <tr>
                        <td>{{ $transactions->firstItem() + $key }}</td>
                        <td>{{ $transaction->customer->namcu }}</td>
                        <td>{{ $transaction->service->namser }}</td>
                        <td>{{ $transaction->weight }}</td>
                        <td>Rp{{ number_format($transaction->total_price, 0, ',', '.') }}</td>
                        <td>
                            @if($transaction->status == 'Waiting for Payment')
                                <span class="badge badge-warning">Waiting for Payment</span>
                            @elseif($transaction->status == 'Processing')
                                <span class="badge badge-info">Processing</span>
                            @elseif($transaction->status == 'Processed')
                                <span class="badge badge-primary">Processed</span>
                            @else
                                <span class="badge badge-success">Returned</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('transaction.struk', $transaction->id) }}" class="btn btn-secondary btn-sm" target="_blank" title="Cetak Struk">
                              <i class="fas fa-print"></i>
                            </a>
                            @can('admin-only')
                                <a href="{{ route('transaction.edit', $transaction->id) }}" class="btn btn-warning btn-sm" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                            <form action="{{ route('transaction.destroy', $transaction->id) }}" method="POST" style="display: inline-block;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" type="submit" onclick="return confirm('Apakah anda yakin ingin menghapus data ini?')" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">Data tidak ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card-footer clearfix">
        {{ $transactions->appends(request()->query())->links('pagination::bootstrap-4') }}
    </div>
</div>

@stop
