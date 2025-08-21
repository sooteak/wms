@extends('layouts.app')

@section('content')
<h2>Container List</h2>

<a href="{{ route('containers.create') }}" class="btn btn-primary mb-3">➕ New Container</a>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Container Code</th>
            <th>Created At</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($containers as $container)
        <tr>
            <td>{{ $container->id }}</td>
            <td>{{ $container->container_code }}</td>
            <td>{{ $container->created_at }}</td>
            <td>
                <form action="{{ route('containers.destroy', $container->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
