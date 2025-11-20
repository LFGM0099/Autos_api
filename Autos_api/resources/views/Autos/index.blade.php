<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Autos</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-8">
        <h1 class="text-4xl font-bold mb-8 text-center">Autos Disponibles</h1>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($autos as $auto)
                <a href="{{ route('autos.show', $auto['id']) }}">
                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition">
                        <img src="{{ $auto['image'] }}" class="w-full h-48 object-cover">
                        <div class="p-4 text-center">
                            <h2 class="text-xl font-semibold">{{ $auto['name'] }}</h2>
                            <p class="text-gray-600">{{ $auto['brand'] }} - {{ $auto['year'] }}</p>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</body>
</html>
