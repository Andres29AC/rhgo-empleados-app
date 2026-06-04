@extends('layouts.app')

@section('content')
<div class="container-fluid px-md-5">
    <div class="row">
        <!-- Encabezado -->
        <div class="col-12 mb-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center bg-white p-4 shadow-sm" style="border-radius: 16px;">
                <div>
                    <h2 class="font-weight-bold text-dark mb-1"><i class="fas fa-folder-open text-primary mr-2"></i>{{ __('Catalogs Management') }}</h2>
                    <p class="text-muted mb-0">{{ __('Maintenance of areas, positions and locations for the system.') }}</p>
                </div>
                <div class="mt-3 mt-md-0">
                    <a href="{{ route('employees.index') }}" class="btn btn-outline-primary shadow-sm">
                        <i class="fas fa-arrow-left mr-2"></i>{{ __('Back to Employees') }}
                    </a>
                </div>
            </div>
        </div>

        <!-- Cuerpo con Tabs -->
        <div class="col-12">
            <div class="card border-0 shadow-sm p-4">
                <!-- Selector de Pestañas (Tabs) -->
                <ul class="nav nav-pills mb-4 bg-light p-2" id="catalogTab" role="tablist" style="border-radius: 12px; width: fit-content;">
                    <li class="nav-item">
                        <a class="nav-link active font-weight-bold" id="areas-tab" data-toggle="pill" href="#areas" role="tab" aria-controls="areas" aria-selected="true" style="border-radius: 8px; transition: all 0.2s ease;">
                            <i class="fas fa-building mr-1"></i> {{ __('Areas') }}
                        </a>
                    </li>
                    <li class="nav-item mx-1">
                        <a class="nav-link font-weight-bold" id="cargos-tab" data-toggle="pill" href="#cargos" role="tab" aria-controls="cargos" aria-selected="false" style="border-radius: 8px; transition: all 0.2s ease;">
                            <i class="fas fa-briefcase mr-1"></i> {{ __('Positions') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link font-weight-bold" id="locales-tab" data-toggle="pill" href="#locales" role="tab" aria-controls="locales" aria-selected="false" style="border-radius: 8px; transition: all 0.2s ease;">
                            <i class="fas fa-map-marker-alt mr-1"></i> {{ __('Locations') }}
                        </a>
                    </li>
                </ul>

                <div class="tab-content" id="catalogTabContent">
                    <!-- TABS 1: ÁREAS -->
                    <div class="tab-pane fade show active" id="areas" role="tabpanel" aria-labelledby="areas-tab">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="p-4 bg-light shadow-sm mb-4" style="border-radius: 12px; border-left: 4px solid var(--primary);">
                                    <h6 class="font-weight-bold mb-3"><i class="fas fa-plus mr-1"></i>{{ __('Register Area') }}</h6>
                                    <form action="{{ route('catalogs.areas.store') }}" method="POST" id="formArea">
                                        @csrf
                                        <div class="form-group mb-3">
                                            <label for="area_nombre">{{ __('Area Name') }}</label>
                                            <input type="text" class="form-control" id="area_nombre" name="nombre" placeholder="{{ __('e.g., IT, Finance') }}" required maxlength="100">
                                        </div>
                                        <button type="submit" class="btn btn-primary w-100"><i class="fas fa-save mr-1"></i>{{ __('Save') }}</button>
                                    </form>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <h6 class="font-weight-bold text-secondary mb-3">{{ __('Areas List') }}</h6>
                                <div class="table-responsive">
                                    <table class="table table-hover bg-white shadow-sm mb-0 align-middle">
                                        <thead class="bg-light">
                                            <tr>
                                                <th class="py-2 px-3">{{ __('ID') }}</th>
                                                <th class="py-2 px-3">{{ __('Name') }}</th>
                                                <th class="py-2 px-3 text-center">{{ __('Status') }}</th>
                                                <th class="py-2 px-3 text-center">{{ __('Registered At') }}</th>
                                                <th class="py-2 px-3 text-center">{{ __('Actions') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($areas as $a)
                                            <tr>
                                                <td class="py-2 px-3 text-muted align-middle">{{ $a->id }}</td>
                                                <td class="py-2 px-3 font-weight-bold align-middle">{{ $a->nombre }}</td>
                                                <td class="py-2 px-3 text-center align-middle">
                                                    <form action="{{ route('catalogs.areas.status', $a->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="btn btn-sm {{ $a->activo ? 'btn-success' : 'btn-secondary' }}" style="border-radius: 20px; font-size: 0.75rem; padding: 2px 10px;">
                                                            {{ $a->activo ? __('Active') : __('Inactive') }}
                                                        </button>
                                                    </form>
                                                </td>
                                                <td class="py-2 px-3 text-center text-muted align-middle">{{ $a->created_at->format('d/m/Y H:i') }}</td>
                                                <td class="py-2 px-3 text-center align-middle">
                                                    <form action="{{ route('catalogs.areas.destroy', $a->id) }}" method="POST" class="d-inline form-delete">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger" style="border-radius: 8px; padding: 2px 8px;" title="{{ __('Delete') }}">
                                                            <i class="fas fa-trash-alt"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="5" class="text-center py-4 text-muted">{{ __('No areas registered.') }}</td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- TABS 2: CARGOS -->
                    <div class="tab-pane fade" id="cargos" role="tabpanel" aria-labelledby="cargos-tab">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="p-4 bg-light shadow-sm mb-4" style="border-radius: 12px; border-left: 4px solid var(--primary);">
                                    <h6 class="font-weight-bold mb-3"><i class="fas fa-plus mr-1"></i>{{ __('Register Position') }}</h6>
                                    <form action="{{ route('catalogs.cargos.store') }}" method="POST" id="formCargo">
                                        @csrf
                                        <div class="form-group mb-3">
                                            <label for="cargo_nombre">{{ __('Position Name') }}</label>
                                            <input type="text" class="form-control" id="cargo_nombre" name="nombre" placeholder="{{ __('e.g., Senior Developer') }}" required maxlength="100">
                                        </div>
                                        <button type="submit" class="btn btn-primary w-100"><i class="fas fa-save mr-1"></i>{{ __('Save') }}</button>
                                    </form>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <h6 class="font-weight-bold text-secondary mb-3">{{ __('Positions List') }}</h6>
                                <div class="table-responsive">
                                    <table class="table table-hover bg-white shadow-sm mb-0 align-middle">
                                        <thead class="bg-light">
                                            <tr>
                                                <th class="py-2 px-3">{{ __('ID') }}</th>
                                                <th class="py-2 px-3">{{ __('Name') }}</th>
                                                <th class="py-2 px-3 text-center">{{ __('Status') }}</th>
                                                <th class="py-2 px-3 text-center">{{ __('Registered At') }}</th>
                                                <th class="py-2 px-3 text-center">{{ __('Actions') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($cargos as $c)
                                            <tr>
                                                <td class="py-2 px-3 text-muted align-middle">{{ $c->id }}</td>
                                                <td class="py-2 px-3 font-weight-bold align-middle">{{ $c->nombre }}</td>
                                                <td class="py-2 px-3 text-center align-middle">
                                                    <form action="{{ route('catalogs.cargos.status', $c->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="btn btn-sm {{ $c->activo ? 'btn-success' : 'btn-secondary' }}" style="border-radius: 20px; font-size: 0.75rem; padding: 2px 10px;">
                                                            {{ $c->activo ? __('Active') : __('Inactive') }}
                                                        </button>
                                                    </form>
                                                </td>
                                                <td class="py-2 px-3 text-center text-muted align-middle">{{ $c->created_at->format('d/m/Y H:i') }}</td>
                                                <td class="py-2 px-3 text-center align-middle">
                                                    <form action="{{ route('catalogs.cargos.destroy', $c->id) }}" method="POST" class="d-inline form-delete">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger" style="border-radius: 8px; padding: 2px 8px;" title="{{ __('Delete') }}">
                                                            <i class="fas fa-trash-alt"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="5" class="text-center py-4 text-muted">{{ __('No positions registered.') }}</td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- TABS 3: LOCALES -->
                    <div class="tab-pane fade" id="locales" role="tabpanel" aria-labelledby="locales-tab">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="p-4 bg-light shadow-sm mb-4" style="border-radius: 12px; border-left: 4px solid var(--primary);">
                                    <h6 class="font-weight-bold mb-3"><i class="fas fa-plus mr-1"></i>{{ __('Register Location') }}</h6>
                                    <form action="{{ route('catalogs.locales.store') }}" method="POST" id="formLocal">
                                        @csrf
                                        <div class="form-group mb-3">
                                            <label for="local_nombre">{{ __('Location Name') }}</label>
                                            <input type="text" class="form-control" id="local_nombre" name="nombre" placeholder="{{ __('e.g., San Isidro Office') }}" required maxlength="100">
                                        </div>
                                        <button type="submit" class="btn btn-primary w-100"><i class="fas fa-save mr-1"></i>{{ __('Save') }}</button>
                                    </form>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <h6 class="font-weight-bold text-secondary mb-3">{{ __('Locations List') }}</h6>
                                <div class="table-responsive">
                                    <table class="table table-hover bg-white shadow-sm mb-0 align-middle">
                                        <thead class="bg-light">
                                            <tr>
                                                <th class="py-2 px-3">{{ __('ID') }}</th>
                                                <th class="py-2 px-3">{{ __('Name') }}</th>
                                                <th class="py-2 px-3 text-center">{{ __('Status') }}</th>
                                                <th class="py-2 px-3 text-center">{{ __('Registered At') }}</th>
                                                <th class="py-2 px-3 text-center">{{ __('Actions') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($locales as $l)
                                            <tr>
                                                <td class="py-2 px-3 text-muted align-middle">{{ $l->id }}</td>
                                                <td class="py-2 px-3 font-weight-bold align-middle">{{ $l->nombre }}</td>
                                                <td class="py-2 px-3 text-center align-middle">
                                                    <form action="{{ route('catalogs.locales.status', $l->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="btn btn-sm {{ $l->activo ? 'btn-success' : 'btn-secondary' }}" style="border-radius: 20px; font-size: 0.75rem; padding: 2px 10px;">
                                                            {{ $l->activo ? __('Active') : __('Inactive') }}
                                                        </button>
                                                    </form>
                                                </td>
                                                <td class="py-2 px-3 text-center text-muted align-middle">{{ $l->created_at->format('d/m/Y H:i') }}</td>
                                                <td class="py-2 px-3 text-center align-middle">
                                                    <form action="{{ route('catalogs.locales.destroy', $l->id) }}" method="POST" class="d-inline form-delete">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger" style="border-radius: 8px; padding: 2px 8px;" title="{{ __('Delete') }}">
                                                            <i class="fas fa-trash-alt"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="5" class="text-center py-4 text-muted">{{ __('No locations registered.') }}</td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        // Validación frontend con jQuery Validate para cada uno de los formularios
        $('#formArea').validate({
            rules: { nombre: { required: true, maxlength: 100 } }
        });
        $('#formCargo').validate({
            rules: { nombre: { required: true, maxlength: 100 } }
        });
        $('#formLocal').validate({
            rules: { nombre: { required: true, maxlength: 100 } }
        });

        // Mostrar SweetAlert al registrar éxito o cambio de estado
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: "{{ __('Operation Successful') }}",
                text: "{{ session('success') }}",
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });
        @endif

        // Mostrar SweetAlert al ocurrir error del backend (e.g. campo duplicado, FK restrict)
        @if($errors->any())
            Swal.fire({
                icon: 'error',
                title: "{{ __('Operation Error') }}",
                text: "{{ $errors->first() }}"
            });
        @endif

        // Confirmación para eliminar elementos del catálogo
        $('.form-delete').on('submit', function(e) {
            e.preventDefault();
            const form = this;
            Swal.fire({
                title: "{{ __('Are you sure?') }}",
                text: "{{ __('This action will permanently delete the item from the catalog.') }}",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: "{{ __('Yes, delete it!') }}",
                cancelButtonText: "{{ __('Cancel') }}"
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>
@endsection
