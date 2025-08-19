@extends('layouts.app')

@section('content')
    <h2>Edit Material List</h2>

    <form action="{{ route('material-lists.update', $list->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="material_detail_id" class="form-label">Material</label>
            <select name="material_detail_id" id="material_detail_id" class="form-control" required disabled>
                <option value="{{ $list->detail->id }}">
                    {{ $list->detail->code }} - {{ $list->detail->name }}
                </option>
            </select>
        </div>

        <div class="mb-3">
            <label for="batch_no" class="form-label">Batch No</label>
            <input type="text" name="batch_no" id="batch_no" value="{{ $list->batch_no }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="qty" class="form-label">Quantity</label>
            <input type="number" name="qty" id="qty" value="{{ $list->qty }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="barcode" class="form-label">Barcode</label>
            <input type="text" name="barcode" id="barcode" value="{{ $list->barcode }}" class="form-control">
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('material-lists.index') }}" class="btn btn-secondary">Back</a>
    </form>
@endsection
