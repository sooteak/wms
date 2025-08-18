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
                <label class="form-label">Specification</label>
                <input type="text" name="spec" value="{{ $material->spec }}" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Unit</label>
                <input type="text" name="unit" value="{{ $material->unit }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Batch No</label>
                <input type="text" name="batch_no" value="{{ $material->batch_no }}" class="form-control">
            </div>

            {{-- <form action="{{ route('materials.update', $material->id) }}" method="POST">
                @csrf
                @method('PUT')
                <!-- your input fields -->

                <button type="button" class="btn btn-primary"
                    onclick="showConfirm('Do you want to update this material?', function() {
            document.querySelector('form').submit();
        });">
                    Update
                </button>
            </form>
            <a href="{{ route('materials.index') }}" class="btn btn-secondary">Back</a>
        </form> --}}
        <div class="d-flex gap-2">
    <button type="button" class="btn btn-primary"
        onclick="showConfirm('Do you want to update this material?', function() {
            document.querySelector('form').submit();
        });">
        Update
    </button>
    <a href="{{ route('materials.index') }}" class="btn btn-secondary">Back</a>
</div>


    </div>
@endsection
