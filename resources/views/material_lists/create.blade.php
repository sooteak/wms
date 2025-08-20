@extends('layouts.app')

@section('content')
    <h2>Create Material List</h2>

    <form action="{{ route('material-lists.store') }}" method="POST">
        @csrf

        @if ($detail)
            <div class="mb-3">
                <label>Code</label>
                <input type="text" class="form-control" value="{{ $detail->code }}" disabled>
            </div>
            <div class="mb-3">
                <label>Name</label>
                <input type="text" class="form-control" value="{{ $detail->name }}" disabled>
            </div>
            <div class="mb-3">
                <label>UOM</label>
                <input type="text" class="form-control" value="{{ $detail->uom }}" disabled>
            </div>

            <input type="hidden" name="material_detail_id" value="{{ $detail->id }}">
        @endif

        <div class="mb-3">
            <label>Batch No</label>
            <input type="text" name="batch_no" class="form-control @error('batch_no') is-invalid @enderror"
                value="{{ old('batch_no') }}" required>
            @error('batch_no')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label>Quantity</label>
            <input type="number" name="qty" class="form-control @error('qty') is-invalid @enderror"
                value="{{ old('qty') }}" min="1" required>
            @error('qty')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="generate_barcode" name="generate_barcode" value="1"
                checked>
            <label class="form-check-label" for="generate_barcode">Generate Barcode?</label>
        </div>


        <button type="submit" class="btn btn-primary">Save</button>
    </form>
@endsection
