<h2>Container: {{ $container->serial_no }}</h2>
<a href="{{ route('containers.index') }}">⬅ Back</a>

<form method="POST" action="{{ route('containers.details.store', $container->id) }}">
    @csrf
    <select name="material_id">
        @foreach(\App\Models\Material::all() as $material)
            <option value="{{ $material->id }}">{{ $material->name }} ({{ $material->code }})</option>
        @endforeach
    </select>
    <input type="number" name="qty" placeholder="Qty" required>
    <input type="text" name="location" placeholder="Location">
    <button type="submit">Add</button>
</form>

<table border="1" cellpadding="5">
    <tr>
        <th>Material</th>
        <th>Qty</th>
        <th>Location</th>
        <th>Action</th>
    </tr>
    @foreach($container->details as $detail)
        <tr>
            <td>{{ $detail->material->name }} ({{ $detail->material->code }})</td>
            <td>{{ $detail->qty }}</td>
            <td>{{ $detail->location ?? '-' }}</td>
            <td>
                <form method="POST" action="{{ route('containers.details.destroy', $detail->id) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit">❌ Delete</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>
