@extends('layouts.app')

@section('content')
<h2>Edit Material List</h2>

<form action="{{ route('material-lists.update', $list->id) }}" method="POST">
    @csrf
    @method('PUT')

    <!-- Display uneditable Material Detail info -->
    <div class="mb-3">
        <label>Code</label>
        <input type="text" class="form-control" value="{{ $list->detail->code }}" disabled>
    </div>
    <div class="mb-3">
        <label>Name</label>
        <input type="text" class="form-control" value="{{ $list->detail->name }}" disabled>
    </div>
    <div class="mb-3">
        <label>UOM</label>
        <input type="text" class="form-control" value="{{ $list->detail->uom }}" disabled>
    </div>

    <!-- Editable fields -->
    <div class="mb-3">
        <label>Batch No</label>
        <input type="text" name="batch_no" class="form-control" value="{{ $list->batch_no }}" required>
    </div>
    <div class="mb-3">
        <label>Quantity</label>
        <input type="number" name="qty" class="form-control" value="{{ $list->qty }}" required>
    </div>

    <!-- Barcode option -->
    <div class="form-check mb-3">
        <input type="checkbox" name="generate_barcode" value="1" class="form-check-input" id="generateBarcode"
            {{ $list->barcode ? 'checked' : '' }}>
        <label class="form-check-label" for="generateBarcode">Generate Barcode?</label>
    </div>

    <button type="submit" class="btn btn-primary">Update</button>
</form>
@endsection
