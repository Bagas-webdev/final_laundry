@extends('adminlte::page')

@section('title', 'Tambah Customer')

@section('content_header')
    <h1>Tambah Customer</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
             <form action="{{ route('customer.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label for="namcu">Name Customer</label>
                    <input type="text" name="namcu" class="form-control @error('namcu') is-invalid @enderror" id="namcu" required value="{{ old('namcu') }}">
                    @error('namcu')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="numphone">Number Phone</label>
                    <input type="text" name="numphone" class="form-control @error('numphone') is-invalid @enderror" id="numphone" required placeholder="Input you're phone number" value="{{ old('numphone') }}">
                    @error('numphone')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="address">Address</label>
                    <input type="text" name="address" class="form-control @error('address') is-invalid @enderror" id="address" required placeholder="Input you're address" value="{{ old('address') }}">
                    @error('address')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Save</button>
                <a href="{{ route('customer.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
@stop
