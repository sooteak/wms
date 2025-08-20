@extends('layouts.app')

@section('content')
    <h2>Material Details</h2>

    <!-- 显示 CSV 导入结果 -->
    @if (session('import_results'))
        <div class="alert alert-info">
            <ul>
                @foreach (session('import_results') as $result)
                    <li>{{ $result }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- CSV 上传表单 -->
    <form action="{{ route('material-details.import') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label>Upload CSV</label>
            <input type="file" name="file" class="form-control" accept=".csv" required>
        </div>
        <button type="submit" class="btn btn-primary">Import CSV</button>
    </form>

    <!-- Material Details 表格 -->
    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>Code</th>
                <th>Name</th>
                <th>Description</th>
                <th>UOM</th>
                <th>Action</th> <!-- 保留 ➕ -->
            </tr>
        </thead>
        <tbody>
            @foreach ($details as $detail)
                <tr>
                    <td>{{ $detail->code }}</td>
                    <td>{{ $detail->name }}</td>
                    <td>{{ $detail->description }}</td>
                    <td>{{ $detail->uom }}</td>
                    <td>
                        <!-- 跳转到 material-lists.create -->
                        <a href="{{ route('material-lists.create', ['detail_id' => $detail->id]) }}"
                            class="btn btn-success btn-sm">
                            ➕
                        </a>

                        <!-- Edit -->
                        <a href="{{ route('material-details.edit', $detail->id) }}" class="btn btn-warning btn-sm">
                            ✏️
                        </a>

                        <!-- Delete -->
                        <form action="{{ route('material-details.destroy', $detail->id) }}" method="POST"
                            style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"
                                onclick="return confirm('Are you sure you want to delete this detail?')">🗑️</button>
                        </form>
                    </td>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
