<?php

namespace App\Repositories;

use App\Models\Area;
use App\Models\Cargo;
use App\Models\Local;

class EloquentCatalogRepository implements CatalogRepositoryInterface
{
    // Areas
    public function getAllAreas()
    {
        return Area::orderBy('nombre')->get();
    }

    public function getActiveAreas()
    {
        return Area::where('activo', true)->orderBy('nombre')->get();
    }

    public function createArea(array $data)
    {
        return Area::create($data);
    }

    public function deleteArea($id)
    {
        $area = Area::findOrFail($id);
        return $area->delete();
    }

    public function toggleAreaStatus($id)
    {
        $area = Area::findOrFail($id);
        $area->activo = !$area->activo;
        return $area->save();
    }

    // Cargos
    public function getAllCargos()
    {
        return Cargo::orderBy('nombre')->get();
    }

    public function getActiveCargos()
    {
        return Cargo::where('activo', true)->orderBy('nombre')->get();
    }

    public function createCargo(array $data)
    {
        return Cargo::create($data);
    }

    public function deleteCargo($id)
    {
        $cargo = Cargo::findOrFail($id);
        return $cargo->delete();
    }

    public function toggleCargoStatus($id)
    {
        $cargo = Cargo::findOrFail($id);
        $cargo->activo = !$cargo->activo;
        return $cargo->save();
    }

    // Locales
    public function getAllLocales()
    {
        return Local::orderBy('nombre')->get();
    }

    public function getActiveLocales()
    {
        return Local::where('activo', true)->orderBy('nombre')->get();
    }

    public function createLocal(array $data)
    {
        return Local::create($data);
    }

    public function deleteLocal($id)
    {
        $local = Local::findOrFail($id);
        return $local->delete();
    }

    public function toggleLocalStatus($id)
    {
        $local = Local::findOrFail($id);
        $local->activo = !$local->activo;
        return $local->save();
    }
}
