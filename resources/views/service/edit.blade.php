@extends('adminlte::page')

@section('title', 'Edit Service')

@section('content_header')
    <h1>Edit Service</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('service.update', $service->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="namser">Name Service</label>
                    <input type="text" name="namser" class="form-control" id="namser" value="{{ $service->namser }}" required>
                </div>

                <div class="form-group">
                    <label for="price">Price</label>
                    <input type="text" name="price" class="form-control" id="price" value="{{ $service->price }}">
                </div>

                <div class="form-group">
                    <label for="unit">Unit</label>
                    <input type="text" name="unit" class="form-control" id="unit" value="{{ $service->unit }}">
                </div>

                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('service.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
@stop
