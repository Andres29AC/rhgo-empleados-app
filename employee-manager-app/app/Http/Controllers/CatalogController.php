<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Repositories\CatalogRepositoryInterface;

class CatalogController extends Controller
{
    protected $catalogRepository;

    public function __construct(CatalogRepositoryInterface $catalogRepository)
    {
        $this->middleware('auth');
        $this->catalogRepository = $catalogRepository;
    }

    public function index()
    {
        $areas = $this->catalogRepository->getAllAreas();
        $cargos = $this->catalogRepository->getAllCargos();
        $locales = $this->catalogRepository->getAllLocales();

        return view('catalogs.index', compact('areas', 'cargos', 'locales'));
    }

    public function storeArea(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:100|unique:areas,nombre'
        ], [
            'nombre.unique' => 'Esta área ya está registrada.'
        ]);

        $this->catalogRepository->createArea($validated);

        return redirect()->back()->with('success', __('Area registered successfully.'));
    }

    public function storeCargo(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:100|unique:cargos,nombre'
        ], [
            'nombre.unique' => 'Este cargo ya está registrado.'
        ]);

        $this->catalogRepository->createCargo($validated);

        return redirect()->back()->with('success', __('Position registered successfully.'));
    }

    public function storeLocal(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:100|unique:locales,nombre'
        ], [
            'nombre.unique' => 'Este local ya está registrado.'
        ]);

        $this->catalogRepository->createLocal($validated);

        return redirect()->back()->with('success', __('Location registered successfully.'));
    }

    public function destroyArea($id)
    {
        try {
            $this->catalogRepository->deleteArea($id);
            return redirect()->back()->with('success', __('Area deleted successfully.'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => __('Cannot delete this area because it is assigned to one or more employees.')]);
        }
    }

    public function toggleAreaStatus($id)
    {
        $this->catalogRepository->toggleAreaStatus($id);
        return redirect()->back()->with('success', __('Area status updated successfully.'));
    }

    public function destroyCargo($id)
    {
        try {
            $this->catalogRepository->deleteCargo($id);
            return redirect()->back()->with('success', __('Position deleted successfully.'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => __('Cannot delete this position because it is assigned to one or more employees.')]);
        }
    }

    public function toggleCargoStatus($id)
    {
        $this->catalogRepository->toggleCargoStatus($id);
        return redirect()->back()->with('success', __('Position status updated successfully.'));
    }

    public function destroyLocal($id)
    {
        try {
            $this->catalogRepository->deleteLocal($id);
            return redirect()->back()->with('success', __('Location deleted successfully.'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => __('Cannot delete this location because it is assigned to one or more employees.')]);
        }
    }

    public function toggleLocalStatus($id)
    {
        $this->catalogRepository->toggleLocalStatus($id);
        return redirect()->back()->with('success', __('Location status updated successfully.'));
    }
}
