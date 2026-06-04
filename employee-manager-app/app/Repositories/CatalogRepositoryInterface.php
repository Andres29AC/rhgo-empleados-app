<?php

namespace App\Repositories;

interface CatalogRepositoryInterface
{
    // Areas
    public function getAllAreas();
    public function getActiveAreas();
    public function createArea(array $data);
    public function deleteArea($id);
    public function toggleAreaStatus($id);

    // Cargos
    public function getAllCargos();
    public function getActiveCargos();
    public function createCargo(array $data);
    public function deleteCargo($id);
    public function toggleCargoStatus($id);

    // Locales
    public function getAllLocales();
    public function getActiveLocales();
    public function createLocal(array $data);
    public function deleteLocal($id);
    public function toggleLocalStatus($id);
}
