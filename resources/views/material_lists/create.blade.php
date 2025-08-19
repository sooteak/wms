@extends('layouts.app')

@section('content')
    <h2>Create Material List</h2>

    <form action="{{ route('material-lists.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="material_detail_id" class="form-label">Material</label>
            <select name="material_detail_id" id="material_detail_id" class="form-control" required>
                <option value="">-- Select Material --</option>
                @foreach ($details as $detail)
                    <option value="{{ $detail->id }}">{{ $detail->code }} - {{ $detail->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="batch_no" class="form-label">Batch No</label>
            <input type="text" name="batch_no" id="batch_no" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="qty" class="form-label">Quantity</label>
            <input type="number" name="qty" id="qty" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="barcode" class="form-label">Barcode</label>
            <input type="text" name="barcode" id="barcode" class="form-control">
        </div>

        <button type="submit" class="btn btn-success">Save</button>
        <a href="{{ route('material-lists.index') }}" class="btn btn-secondary">Back</a>
    </form>
@endsection
