@extends('adminlte::page')

@section('title', 'Edit Customer')

@section('content_header')
    <h1>Edit Customer</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('customer.update', $customer->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="namcu">Name Customer</label>
                    <input type="text" name="namcu" class="form-control" id="namcu" value="{{ $customer->namcu }}" required>
                </div>

                <div class="form-group">
                    <label for="numphone">Number Phone</label>
                    <input type="text" name="numphone" class="form-control" id="numphone" value="{{ $customer->numphone }}">
                </div>

                <div class="form-group">
                    <label for="address">Address</label>
                    <input type="text" name="address" class="form-control" id="address" value="{{ $customer->address }}">
                </div>

                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('customer.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
@stop
