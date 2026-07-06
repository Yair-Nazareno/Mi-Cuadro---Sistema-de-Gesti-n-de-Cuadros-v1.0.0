<?php

namespace App\Services;

use App\Models\Cuadro;

class CuadroService
{

    public function store(array $data , int $adminId ): Cuadro
    {
        $cuadro = Cuadro::create(array_merge($data , ['admin_id' => $adminId]));

        $cuadro->load('admin');

        return $cuadro;
    }

    public function index(int $adminId)
    {
        return Cuadro::where('admin_id', $adminId)
                     ->with('admin')
                     ->latest()
                     ->get();
    }


    public function show(int $id, int $adminId): ?Cuadro
    {
        return Cuadro::where('id', $id)
                     ->where('admin_id', $adminId)
                     ->with('admin')
                     ->first();
    }

    public function update(int $id, array $data , int $adminId ): ?Cuadro
    {
        $cuadro = Cuadro::where('id', $id)
                        ->where('admin_id', $adminId)
                        ->first();

        if (!$cuadro) {
            return null;
        }

        $cuadro->update($data);

        return $cuadro;
    }

    public function destroy(int $id, int $adminId): bool
    {
        $cuadro = Cuadro::where('id', $id)
                        ->where('admin_id', $adminId)
                        ->first();

        if (!$cuadro) {
            return false;
        }

         $cuadro->delete();
         return true;
    }





}
