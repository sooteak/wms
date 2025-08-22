@extends('layouts.app')

@section('content')
<div class="container">
    <h1>📦 Dashboard</h1>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Material Code</th>
                <th>Name</th>
                <th>UOM</th>
                <th>Total Qty</th>
                <th>Place</th>
                <th>Last Updated</th>
                <th>Job Type</th>
                <th>History</th>
            </tr>
        </thead>
        <tbody>
            @foreach($materials as $material)
                <tr>
                    <td>{{ $material->material_code }}</td>
                    <td>{{ $material->name }}</td>
                    <td>{{ $material->uom }}</td>
                    <td>-</td> <!-- Total Qty 之后算 -->
                    <td>-</td> <!-- Place 之后加 -->
                    <td>{{ $material->updated_at }}</td>
                    <td>-</td> <!-- Job Type -->
                    <td>
                        <a href="#" class="btn btn-sm btn-info">View</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
