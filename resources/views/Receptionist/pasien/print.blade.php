<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: sans-serif;
            font-size: 9px;
        }
        .item {
            border-bottom: 1px dashed #000;
            margin-bottom: 6px;
            padding-bottom: 4px;
        }
    </style>
</head>
<body>

@foreach ($data as $d)
<div class="item">
    <strong>{{ $d->tanggal }}</strong><br>
    Keluhan: {{ $d->keluhan }}<br>
    Diagnosa: {{ $d->diagnosa }}<br>
    Tensi: {{ $d->tensi }}<br>
</div>
@endforeach

</body>
</html>
