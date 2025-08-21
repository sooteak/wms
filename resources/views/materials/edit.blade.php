@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Edit Material</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Whoops!</strong> There were some problems with your input.<br><br>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('materials.update', $material->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Material Code</label>
                <input type="text" name="material_code" value="{{ $material->material_code }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" name="name" value="{{ $material->name }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Description</label>
                <input type="text" name="description" value="{{ $material->description }}" class="form-control">
            </div>
            <div class="mb-3">
                <label for="qty">Quantity</label>
                <input type="number" name="qty" id="qty" class="form-control"
                    value="{{ old('qty', $material->qty ?? 1) }}" min="1" required>
            </div>
            <div class="mb-3">
                <label class="form-label">UOM</label>
                <input type="text" name="uom" value="{{ $material->uom }}" class="form-control" required>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary"
                    onclick="return confirm('Do you want to update this material?');">
                    Update
                </button>
                <a href="{{ route('materials.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </form>
    @endsection
