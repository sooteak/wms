@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Material List</h2>
        <a href="{{ route('materials.create') }}" class="btn btn-primary mb-3">Add Material</a>
        <table class="table table-bordered">
            <tr>
                <th>Serial No</th>
                <th>Code</th>
                <th>Name</th>
                <th>Specification</th>
                <th>Unit</th>
                <th>Batch No</th>
                <th>Last Updated</th>
                <th>Actions</th>
            </tr>
            @foreach ($materials as $index => $m)
                <tr>
                    <!-- Serial No with pagination support -->
                    <td>{{ $materials->firstItem() + $index }}</td>

                    <td>{{ $m->material_code }}</td>
                    <td>{{ $m->name }}</td>
                    <td>{{ $m->spec }}</td>
                    <td>{{ $m->unit }}</td>
                    <td>{{ $m->batch_no }}</td>
                    <td>{{ $m->updated_at->format('Y-m-d H:i') }}</td>
                    <td>
                        <a href="{{ route('materials.edit', $m->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('materials.destroy', $m->id) }}" method="POST" style="display:inline;"
                            onsubmit="return confirmAction('Are you sure you want to delete this material?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
        {{ $materials->links() }}
    </div>
@endsection
