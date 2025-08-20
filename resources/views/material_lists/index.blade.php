@extends('layouts.app')

@section('content')
    <h2>Material Lists</h2>

    <table class="table table-bordered">
        <thead>
            <tr>

                <th>Material Code</th>
                <th>Name</th>
                <th>Batch No</th>
                <th>Quantity</th>
                <th>Barcode</th>
                <th>Last Updated</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($lists as $list)
                <tr>
                    <td>{{ $list->detail->code }}</td>
                    <td>{{ $list->detail->name }}</td>
                    <td>{{ $list->batch_no }}</td>
                    <td>{{ $list->qty }}</td>
                    <td>{{ $list->barcode }}</td>
                    <td>{{ $list->updated_at->format('Y-m-d H:i:s') }}</td>
                    <td>
                        <a href="{{ route('material-lists.edit', $list->id) }}" class="btn btn-warning btn-sm">Edit</a>

                        <form action="{{ route('material-lists.destroy', $list->id) }}" method="POST"
                            style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"
                                onclick="return confirm('Are you sure you want to delete this item?');">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
