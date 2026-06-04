<div class="modal fade" id="employeeModal" tabindex="-1" role="dialog" aria-labelledby="employeeModalLabel" aria-hidden="true" style="border-radius: 16px;">
    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 650px;">
        <div class="modal-content border-0 shadow" style="border-radius: 16px; overflow: hidden;">
            <div class="modal-header bg-dark text-white border-0 py-3">
                <h5 class="modal-title font-weight-bold" id="employeeModalLabel">
                    <i class="fas fa-user-plus mr-2 text-primary"></i><span id="modalActionText">{{ __('Register Employee') }}</span>
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="employeeForm" novalidate>
                <div class="modal-body pt-4 px-4 pb-2 bg-light">
                    <!-- ID oculto para edición y clonación -->
                    <input type="hidden" id="employeeId" name="id">

                    <!-- Selector de Pestañas (Tabs) -->
                    <ul class="nav nav-pills nav-justified mb-4" id="employeeTab" role="tablist" style="border-radius: 12px; background-color: #e9ecef; padding: 5px;">
                        <li class="nav-item">
                            <a class="nav-link active font-weight-bold" id="personal-tab" data-toggle="pill" href="#personal" role="tab" aria-controls="personal" aria-selected="true" style="border-radius: 8px; transition: all 0.2s ease; font-size: 0.88rem; padding: 8px 10px;">
                                <i class="fas fa-user mr-1"></i> {{ __('Personal Data') }}
                            </a>
                        </li>
                        <li class="nav-item mx-1">
                            <a class="nav-link font-weight-bold" id="corporate-tab" data-toggle="pill" href="#corporate" role="tab" aria-controls="corporate" aria-selected="false" style="border-radius: 8px; transition: all 0.2s ease; font-size: 0.88rem; padding: 8px 10px;">
                                <i class="fas fa-briefcase mr-1"></i> {{ __('Corporate Data') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link font-weight-bold" id="contract-tab" data-toggle="pill" href="#contract" role="tab" aria-controls="contract" aria-selected="false" style="border-radius: 8px; transition: all 0.2s ease; font-size: 0.88rem; padding: 8px 10px;">
                                <i class="fas fa-file-signature mr-1"></i> {{ __('Contract Data') }}
                            </a>
                        </li>
                    </ul>

                    <div class="tab-content" id="employeeTabContent">
                        <!-- PESTAÑA 1: DATOS PERSONALES -->
                        <div class="tab-pane fade show active" id="personal" role="tabpanel" aria-labelledby="personal-tab">
                            <div class="row p-3 bg-white shadow-sm" style="border-radius: 12px; border-left: 4px solid var(--primary); margin: 0;">
                                <div class="col-md-6 form-group">
                                    <label for="nombres">{{ __('First Name') }} <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="nombres" name="nombres" required maxlength="100">
                                    <div class="invalid-feedback" id="error-nombres"></div>
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="apellidos">{{ __('Last Name') }} <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="apellidos" name="apellidos" required maxlength="100">
                                    <div class="invalid-feedback" id="error-apellidos"></div>
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="dni">{{ __('DNI') }} <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="dni" name="dni" required maxlength="8">
                                    <div class="invalid-feedback" id="error-dni"></div>
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="fecha_nacimiento">{{ __('Birth Date') }} <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento" required>
                                    <div class="invalid-feedback" id="error-fecha_nacimiento"></div>
                                </div>
                                <div class="col-12 form-group mb-0">
                                    <label for="email">{{ __('Email') }} <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control" id="email" name="email" required maxlength="100">
                                    <div class="invalid-feedback" id="error-email"></div>
                                </div>
                            </div>
                        </div>

                        <!-- PESTAÑA 2: DATOS EMPRESARIALES -->
                        <div class="tab-pane fade" id="corporate" role="tabpanel" aria-labelledby="corporate-tab">
                            <div class="row p-3 bg-white shadow-sm" style="border-radius: 12px; border-left: 4px solid var(--primary); margin: 0;">
                                <div class="col-md-6 form-group">
                                    <label for="area_id">{{ __('Area') }} <span class="text-danger">*</span></label>
                                    <select class="form-control custom-select" id="area_id" name="area_id" required>
                                        <option value="" disabled selected>{{ __('Select Area') }}</option>
                                        @foreach($activeAreas as $area)
                                            <option value="{{ $area->id }}">{{ $area->nombre }}</option>
                                        @endforeach
                                    </select>
                                    <div class="invalid-feedback" id="error-area_id"></div>
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="cargo_id">{{ __('Position') }} <span class="text-danger">*</span></label>
                                    <select class="form-control custom-select" id="cargo_id" name="cargo_id" required>
                                        <option value="" disabled selected>{{ __('Select Position') }}</option>
                                        @foreach($activeCargos as $cargo)
                                            <option value="{{ $cargo->id }}">{{ $cargo->nombre }}</option>
                                        @endforeach
                                    </select>
                                    <div class="invalid-feedback" id="error-cargo_id"></div>
                                </div>
                                <div class="col-12 form-group mb-0">
                                    <label for="local_id">{{ __('Location') }} <span class="text-danger">*</span></label>
                                    <select class="form-control custom-select" id="local_id" name="local_id" required>
                                        <option value="" disabled selected>{{ __('Select Location') }}</option>
                                        @foreach($activeLocales as $local)
                                            <option value="{{ $local->id }}">{{ $local->nombre }}</option>
                                        @endforeach
                                    </select>
                                    <div class="invalid-feedback" id="error-local_id"></div>
                                </div>
                            </div>
                        </div>

                        <!-- PESTAÑA 3: CONTRATO -->
                        <div class="tab-pane fade" id="contract" role="tabpanel" aria-labelledby="contract-tab">
                            <div class="row p-3 bg-white shadow-sm" style="border-radius: 12px; border-left: 4px solid var(--primary); margin: 0;">
                                <div class="col-md-6 form-group">
                                    <label for="fecha_inicio">{{ __('Start Date') }} <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="fecha_inicio" name="fecha_inicio" required>
                                    <div class="invalid-feedback" id="error-fecha_inicio"></div>
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="fecha_fin">{{ __('End Date') }}</label>
                                    <input type="date" class="form-control" id="fecha_fin" name="fecha_fin">
                                    <div class="invalid-feedback" id="error-fecha_fin"></div>
                                </div>
                                <div class="col-md-8 form-group mb-0">
                                    <label for="tipo_contrato">{{ __('Contract Type') }} <span class="text-danger">*</span></label>
                                    <select class="form-control custom-select" id="tipo_contrato" name="tipo_contrato" required style="height: auto; padding: 0.75rem 1rem;">
                                        <option value="" disabled selected>{{ __('Select Contract Type') }}</option>
                                        <option value="Indefinite">{{ __('Indefinite') }}</option>
                                        <option value="Temporal">{{ __('Temporal') }}</option>
                                        <option value="By Project">{{ __('By Project') }}</option>
                                        <option value="Part Time">{{ __('Part Time') }}</option>
                                    </select>
                                    <div class="invalid-feedback" id="error-tipo_contrato"></div>
                                </div>
                                <div class="col-md-4 d-flex align-items-center mb-0 mt-3 mt-md-0" style="padding-top: 1.8rem;">
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" class="custom-control-input" id="activo" name="activo" value="1" checked>
                                        <label class="custom-control-label font-weight-bold text-secondary" for="activo">{{ __('Active') }}</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-white border-0 pt-2 pb-3 px-4 justify-content-center">
                    <button type="button" class="btn btn-secondary mr-2" data-dismiss="modal">
                        <i class="fas fa-times mr-1"></i>{{ __('Cancel') }}
                    </button>
                    <button type="submit" class="btn btn-primary" id="btnSaveEmployee">
                        <i class="fas fa-save mr-1"></i>{{ __('Save') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
