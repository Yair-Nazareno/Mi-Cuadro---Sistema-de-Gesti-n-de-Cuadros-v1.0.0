<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreCuadroRequest;
use App\Http\Requests\UpdateCuadroRequest;
use Illuminate\Http\Request;
use App\Http\Resources\CuadroResource;
use App\Services\CuadroService;
use Illuminate\Http\JsonResponse;

class CuadroController extends Controller
{
    public function __construct(protected CuadroService $cuadroService)
    {  }



    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $cuadros = $this->cuadroService->index(Auth::id());
        return response()->json(['data' => CuadroResource::collection($cuadros)]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCuadroRequest  $request): JsonResponse
    {
        $cuadro = $this->cuadroService->store($request->validated(), Auth::id());

        return response()->json(['data'=> new CuadroResource($cuadro)], 201);



    }

    /**
     * Display the specified resource.
     */
    public function show(int $id): JsonResponse
    {
        $cuadro = $this->cuadroService->show($id, Auth::id());

        if (!$cuadro) {
            return response()->json([
                'message' => 'Cuadro no encontrado.',
            ], 404);
        }

        return response()->json([
            'data' => new CuadroResource($cuadro),
        ]);
    }

    public function update(UpdateCuadroRequest $request, int $id): JsonResponse
    {
        $cuadro = $this->cuadroService->update($id, $request->validated(), Auth::id());

        if (!$cuadro) {
            return response()->json([
                'message' => 'Cuadro no encontrado.',
            ], 404);
        }

        return response()->json([
            'data' => new CuadroResource($cuadro),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $deleted = $this->cuadroService->destroy($id, Auth::id());

        if (!$deleted) {
            return response()->json([
                'message' => 'Cuadro no encontrado.',
            ], 404);
        }

        return response()->json([
            'message' => 'Cuadro eliminado correctamente.',
        ]);
    }
}
