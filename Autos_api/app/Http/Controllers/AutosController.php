<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AutosController extends Controller
{
    // Capa 1: lista de autos
    public function index()
    {
        // Simulamos API de datos
        $autos = $this->getAutosData();

        // Simulamos API de imágenes
        foreach ($autos as &$auto) {
            $auto['image'] = $this->getAutoImage($auto['id']);
        }

        return view('Autos.index', compact('autos'));
    }

    // Capa 2: detalles de auto
    public function show($id)
    {
        $autos = $this->getAutosData();
        $auto = $autos[$id - 1] ?? null;

        if (!$auto) {
            abort(404);
        }

        $auto['image'] = $this->getAutoImage($id);

        return view('Autos.show', compact('auto'));
    }

    // Capa 3: info extra
    public function info($id)
    {
        $info_extra = [
            1 => ['history' => 'El Mustang fue lanzado en 1964 y es un ícono americano.', 'places' => ['Detroit', 'Michigan']],
            2 => ['history' => 'Honda Civic es un sedán japonés muy popular desde 1972.', 'places' => ['Tokyo', 'Ohio']],
            3 => ['history' => 'Corvette, deportivo americano de lujo, desde 1953.', 'places' => ['Bowling Green']],
            4 => ['history' => 'Chevrolet Camaro, rival del Mustang, desde 1966.', 'places' => ['Detroit']],
        ];

        $info = $info_extra[$id] ?? ['history' => 'No hay información', 'places' => []];

        return view('Autos.info', compact('info'));
    }

    // Función auxiliar: datos de autos
    private function getAutosData()
    {
        return [
            ['id' => 1, 'name' => 'Mustang', 'brand' => 'Ford', 'year' => 1964, 'engine' => 'V8 5.0'],
            ['id' => 2, 'name' => 'Civic', 'brand' => 'Honda', 'year' => 1972, 'engine' => 'I4 2.0'],
            ['id' => 3, 'name' => 'Corvette', 'brand' => 'Chevrolet', 'year' => 1953, 'engine' => 'V8 6.2'],
            ['id' => 4, 'name' => 'Camaro', 'brand' => 'Chevrolet', 'year' => 1966, 'engine' => 'V8 6.2'],
        ];
    }

    // Función auxiliar: imágenes de autos (simulada como API)
    private function getAutoImage($id)
    {
        $images = [
            1 => asset('images/mustang.png'),
            2 => asset('images/civic.jpg'),
            3 => asset('images/corvette.jpg'),
            4 => asset('images/camaro.jpg'),
        ];

        return $images[$id] ?? asset('images/placeholder.jpg');
    }
}
