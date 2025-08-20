@extends('layouts.app')

@section('content')
    <h2>Edit Material Detail</h2>

    <form action="{{ route('material-details.update', $detail->id) }}" method="POST">
        @csrf
        @method('PUT')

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
        <div class="mb-3">
            <label>Description</label>
            <input type="text" name="description" class="form-control" value="{{ $detail->description }}">
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
    </form>
@endsection
