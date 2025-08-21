@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Material List</h2>
        {{-- @if (session('import_results'))
            <div class="alert alert-info">
                <ul>
                    @foreach (session('import_results') as $result)
                        <li>{{ $result }}</li>
                    @endforeach
                </ul>
            </div>
        @endif --}}

        <!-- CSV 上传表单 -->
        <!-- CSV Upload -->
        <form action="{{ route('materials.import') }}" method="POST" enctype="multipart/form-data" class="mb-3">
            @csrf
            <div class="mb-3">
                <label for="file">Upload CSV</label>
                <input type="file" name="file" class="form-control" accept=".csv" required>
            </div>
            <button type="submit" class="btn btn-primary">Import CSV</button>
        </form>


        <table class="table table-bordered">
            <tr>
                <th>Serial No</th>
                <th>Code</th>
                <th>Name</th>
                <th>Description</th>
                <th>QTY</th>
                <th>UOM</th>
                <th>Last Updated</th>
                <th>Actions</th>
            </tr>
            @foreach ($materials as $index => $m)
                <tr>
                    <td>{{ $materials->firstItem() + $index }}</td>
                    <td>{{ $m->material_code }}</td>
                    <td>{{ $m->name }}</td>
                    <td>{{ $m->description }}</td>
                    <td>{{ $m->qty }}</td>
                    <td>{{ $m->uom }}</td>
                    <td>{{ $m->updated_at->format('Y-m-d H:i') }}</td>
                    <td>
                        <!-- Edit -->
                        <a href="{{ route('materials.edit', $m->id) }}" class="btn btn-warning btn-sm">✏️</a>

                        <!-- Delete -->
                        <form action="{{ route('materials.destroy', $m->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"
                                onclick="return confirm('Are you sure you want to delete this detail?')">🗑️</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
        {{ $materials->links() }}

    </div>
@endsection
