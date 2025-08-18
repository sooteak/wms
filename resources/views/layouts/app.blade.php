<!DOCTYPE html>
<html>
<head>
    <title>WMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        @yield('content')
    </div>

    <script>
        function showConfirm(message, onConfirm) {
            if (confirm(message)) {
                onConfirm();
            }
        }
    </script>
    @include('components.confirm')

</body>
</html>
