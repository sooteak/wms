@extends('layouts.app')

@section('content')
    <h2>Material Lists</h2>

    <a href="{{ route('material-lists.create') }}" class="btn btn-primary mb-3">Create</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Barcode</th>
                <th>Material Code</th>
                <th>Name</th>
                <th>Batch No</th>
                <th>Quantity</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($lists as $list)
                <tr>
                    <td>{{ $list->barcode }}</td>
                    <td>{{ $list->detail->code }}</td>
                    <td>{{ $list->detail->name }}</td>
                    <td>{{ $list->batch_no }}</td>
                    <td>{{ $list->qty }}</td>
                    <td>{{ $list->created_at->format('Y-m-d H:i') }}</td>
                    <td>
                        <a href="{{ route('material-lists.edit', $list->id) }}" class="btn btn-warning btn-sm">Edit</a>

                        <form action="{{ route('material-lists.destroy', $list->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"
                                onclick="return confirm('Are you sure you want to delete this item?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
