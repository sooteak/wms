@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Containers</h2>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- 创建新 container -->
    <form action="{{ route('containers.store') }}" method="POST" class="mb-4">
        @csrf
        <div class="row">
            <div class="col-md-4">
                <input type="text" name="location" class="form-control" placeholder="Enter location (e.g. A1)" required>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary">➕ Add Container</button>
            </div>
        </div>
    </form>

    <!-- Container 列表 -->
    <form id="printForm" method="POST" action="{{ route('containers.print') }}">
        @csrf
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>
                        <input type="button" id="selectAll" value="全选"> <!-- 全选 -->
                    </th>
                    <th>Serial No</th>
                    <th>QR Code</th>
                    <th>Location</th>
                    <th>Created At</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($containers as $container)
                <tr>
                    <td>
                        <input type="checkbox" name="selected[]" value="{{ $container->id }}">
                    </td>
                    <td>{{ $container->serial_no }}</td>
                    <td>
                        @if($container->qrcode)
                        <img src="data:image/png;base64,{{ $container->qrcode }}" alt="QR Code">
                        @else
                        No QR Code
                        @endif
                    </td>
                    <td>{{ $container->location ?? '-' }}</td>
                    <td>{{ $container->created_at }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <button type="submit" class="btn btn-success">🖨️ Print Selected</button>
    </form>
</div>

<script>
    document.getElementById('selectAll').addEventListener('change', function(e) {
        let checkboxes = document.querySelectorAll('input[name="selected[]"]');
        checkboxes.forEach(cb => cb.checked = e.target.checked);
    });
</script>
@endsection