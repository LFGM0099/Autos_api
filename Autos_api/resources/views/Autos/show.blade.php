<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $auto['name'] }}</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-8">
        <a href="{{ route('autos.index') }}" class="text-blue-600 underline">⬅ Volver</a>

        <div class="mt-6 flex flex-col md:flex-row gap-6">
            <img src="{{ $auto['image'] }}" class="w-full md:w-1/3 rounded shadow-lg">
            <div class="text-lg space-y-2">
                <h1 class="text-3xl font-bold">{{ $auto['name'] }}</h1>
                <p><strong>Marca:</strong> {{ $auto['brand'] }}</p>
                <p><strong>Año:</strong> {{ $auto['year'] }}</p>
                <p><strong>Motor:</strong> {{ $auto['engine'] }}</p>

                <a href="{{ route('autos.info', $auto['id']) }}" class="mt-4 inline-block bg-blue-600 text-white px-4 py-2 rounded">
                    Ver información extra
                </a>
            </div>
        </div>
    </div>
</body>
</html>
