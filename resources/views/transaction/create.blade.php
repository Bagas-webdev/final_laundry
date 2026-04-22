@extends('adminlte::page')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('transaction.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Pelanggan</label>
                <select name="customer_id" class="form-control" required>
                    <option value="">-- Choose Customer --</option>
                    @foreach($customers as $p)
                        <option value="{{ $p->id }}">{{ $p->namcu }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Layanan</label>
                <select name="service_id" class="form-control" required>
                    <option value="">-- Choose Service--</option>
                    @foreach($services as $l)
                        <option value="{{ $l->id }}">{{ $l->namser }} - Rp{{ number_format($l->price) }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Weight (Kg)</label>
                <input type="number" name="weight" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status" class="form-control" required>
                    <option value="Waiting for Payment">Waiting for Payment</option>
                    <option value="Processing">Processing</option>
                    <option value="Processed">Processed</option>
                    <option value="Returned">Returned</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Save</button>
            <a href="{{ route('transaction.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@stop
