@extends('layouts.app')

@section('content')
<h2>Create Container</h2>

<form action="{{ route('containers.store') }}" method="POST">
    @csrf
    <p>Container Code will be generated automatically.</p>
    <button type="submit" class="btn btn-success">Create</button>
</form>
@endsection
