@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Add Material</h2>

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

        <form action="{{ route('materials.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Material Code</label>
                <input type="text" name="material_code" class="form-control" placeholder="Enter material code" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" name="name" class="form-control" placeholder="Enter material name" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Specification</label>
                <input type="text" name="spec" class="form-control" placeholder="Enter specification">
            </div>
            <div class="mb-3">
                <label class="form-label">Unit</label>
                <input type="text" name="unit" class="form-control" placeholder="Enter unit (e.g. kg, pcs)" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Batch No</label>
                <input type="text" name="batch_no" class="form-control" placeholder="Enter batch number">
            </div>
            <button type="button" class="btn btn-success"
                onclick="showConfirm('Do you want to save this material?', function() {
            document.querySelector('form').submit();
        });">
                Save
            </button>
            <a href="{{ route('materials.index') }}" class="btn btn-secondary">Back</a>
        </form>
    </div>
@endsection
