@extends('adminlte::page')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Edit Transaction</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('transaction.update', $transaction->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Customer</label>
                <select name="customer_id" class="form-control" required>
                    @foreach($customers as $p)
                        <option value="{{ $p->id }}" {{ $transaction->customer_id == $p->id ? 'selected' : '' }}>
                            {{ $p->namcu }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Service</label>
                <select name="service_id" class="form-control" required>
                    @foreach($services as $l)
                        <option value="{{ $l->id }}" {{ $transaction->service_id == $l->id ? 'selected' : '' }}>
                            {{ $l->namser }} (Rp{{ number_format($l->price) }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Weight (Kg)</label>
                <input type="number" name="weight" class="form-control" value="{{ $transaction->weight }}" required>
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status" class="form-control" required>
                    <option value="Waiting for Payment" {{ $transaction->status == 'Waiting for Payment' ? 'selected' : '' }}>Waiting for Payment</option>
                    <option value="Processing" {{ $transaction->status == 'Processing' ? 'selected' : '' }}>Processing</option>
                    <option value="Processed" {{ $transaction->status == 'Processed' ? 'selected' : '' }}>Processed</option>
                    <option value="Returned" {{ $transaction->status == 'Returned' ? 'selected' : '' }}>Returned</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Update Data</button>
            <a href="{{ route('transaction.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@stop
