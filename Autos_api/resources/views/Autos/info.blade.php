<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Información Extra</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-8">
        <a href="{{ url()->previous() }}" class="text-blue-600 underline">⬅ Volver</a>

        <h1 class="text-3xl font-bold mb-4">Información del Auto</h1>

        <p><strong>Historia:</strong> {{ $info['history'] }}</p>

        <p class="mt-4"><strong>Lugares de producción:</strong></p>
        <ul class="list-disc pl-6">
            @foreach($info['places'] as $place)
                <li>{{ $place }}</li>
            @endforeach
        </ul>
    </div>
</body>
</html>
