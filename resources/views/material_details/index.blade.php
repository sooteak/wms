@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Material Details</h1>

    {{-- 成功信息 --}}
    @if(session('success'))
        <div class="alert alert-success text-center">
            {{ session('success') }}
        </div>
    @endif

    {{-- 上传 CSV 表单 --}}
    <form action="{{ route('material-details.import') }}" method="POST" enctype="multipart/form-data" class="mb-3">
        @csrf
        <div class="form-group">
            <label for="file">Upload CSV</label>
            <input type="file" name="file" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary mt-2">Import</button>
    </form>

    {{-- 显示表格 --}}
    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>Code</th>
                <th>Name</th>
                <th>Description</th>
                <th>UOM</th>
            </tr>
        </thead>
        <tbody>
            @foreach($details as $detail)
                <tr>
                    <td>{{ $detail->code }}</td>
                    <td>{{ $detail->name }}</td>
                    <td>{{ $detail->description }}</td>
                    <td>{{ $detail->uom }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
