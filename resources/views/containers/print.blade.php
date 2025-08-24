<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Print Containers</title>
    <style>
        body { font-family: sans-serif; }
        .container-box {
            border: 1px solid #000;
            padding: 10px;
            margin: 10px;
            display: inline-block;
            width: 200px;
            text-align: center;
        }
        img {
            margin-top: 5px;
            width: 120px;
            height: 120px;
        }
    </style>
</head>
<body>
    <h3>Container Labels</h3>

    @foreach($containers as $container)
        <div class="container-box">
            <strong>{{ $container->serial_no }}</strong><br>
            <small>{{ $container->location }}</small><br>
            @if($container->qrcode)
                <img src="data:image/png;base64,{{ $container->qrcode }}">
            @else
                No QR
            @endif
        </div>
    @endforeach
</body>
</html>
