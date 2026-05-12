<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Articulo;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Carbon;

class ArticuloController extends Controller
{
    public function index()
    {
        $articulos = Articulo::paginate(10);

        return view('articulos.index', ['articulos' => $articulos]);
    }

    public function create(Request $request)
    {
        $datos = ['exito' => ''];

        if ($request->isMethod('post')) {
            $validated = $request->validate([
                'titulo'      => 'required|string|max:255',
                'descripcion' => 'required|string|max:1255',
                'precio'      => 'required|numeric',
                'lugar'       => 'required|in:01,02,03,04,05,06,07,08,09',
            ]);

            Articulo::create([
                'titulo'       => $validated['titulo'],
                'descripcion'  => $validated['descripcion'],
                'precio'       => $validated['precio'],
                'lugar'        => $validated['lugar'],
                'fecha_compra' => Carbon::now()->toDateString(),
            ]);

            $datos['exito'] = 'Operación realizada correctamente';
        }

        return view('articulos.create', [
            'datos' => $datos,
            'articulo' => new Articulo(),
            'centrosTuristicosLanzarote' => Articulo::$centrosTuristicosLanzarote,
            'disabled' => '',
            'oper' => 'create',
        ]);
    }

    public function show(string $id)
    {
        $articulo = Articulo::findOrFail($id);

        return view('articulos.create', [
            'datos' => ['exito' => ''],
            'articulo' => $articulo,
            'centrosTuristicosLanzarote' => Articulo::$centrosTuristicosLanzarote,
            'disabled' => 'disabled',
            'oper' => 'show',
        ]);
    }

    public function edit(Request $request, string $id = '')
    {
        if ($request->isMethod('post')) {
            $validated = $request->validate([
                'id'          => 'required|integer|exists:articulos,id',
                'titulo'      => 'required|string|max:255',
                'descripcion' => 'required|string|max:1255',
                'precio'      => 'required|numeric',
                'lugar'       => 'required|in:01,02,03,04,05,06,07,08,09',
            ]);

            $articulo = Articulo::findOrFail($validated['id']);
            $articulo->titulo      = $validated['titulo'];
            $articulo->descripcion = $validated['descripcion'];
            $articulo->precio      = $validated['precio'];
            $articulo->lugar       = $validated['lugar'];
            $articulo->save();

            $datos = ['exito' => 'Operación realizada correctamente'];
            $disabled = '';
        } else {
            $articulo = Articulo::findOrFail($id);
            $datos = ['exito' => ''];
            $disabled = '';
        }

        return view('articulos.create', [
            'datos' => $datos,
            'articulo' => $articulo,
            'centrosTuristicosLanzarote' => Articulo::$centrosTuristicosLanzarote,
            'disabled' => $disabled,
            'oper' => 'edit',
        ]);
    }

    public function destroy(Request $request, string $id = '')
    {
        if ($request->isMethod('post')) {
            $request->validate([
                'id' => 'required|integer|exists:articulos,id',
            ]);

            $articulo = Articulo::findOrFail($request->input('id'));
            $articulo->delete();

            return Redirect::route('articulos.index');
        }

        $articulo = Articulo::findOrFail($id);

        return view('articulos.create', [
            'articulo' => $articulo,
            'datos' => ['exito' => ''],
            'centrosTuristicosLanzarote' => Articulo::$centrosTuristicosLanzarote,
            'disabled' => 'disabled',
            'oper' => 'destroy',
        ]);
    }
}
