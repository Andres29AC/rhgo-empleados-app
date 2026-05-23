        <!-- FILTROS DE BÚSQUEDA -->
        <div class="col-12 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header border-0 bg-white pt-3 pb-3" style="cursor: pointer;" data-toggle="collapse" data-target="#filterCollapse" aria-expanded="true" aria-controls="filterCollapse">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="font-weight-bold text-secondary mb-0">
                            <i class="fas fa-filter mr-2"></i>{{ __('Filters') }}
                        </h5>
                        <i class="fas fa-chevron-down text-secondary" id="filterCollapseIcon" style="transition: transform 0.3s ease; transform: rotate(180deg);"></i>
                    </div>
                </div>
                <div id="filterCollapse" class="collapse show">
                    <div class="card-body pt-0">
                        <form id="filterForm">
                        <div class="row align-items-end">
                            <div class="col-12 col-md-6 col-lg-4 form-group">
                                <label for="filterSearch">{{ __('Search...') }}</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-white border-right-0 text-muted" style="border-radius: 10px 0 0 10px;">
                                            <i class="fas fa-search"></i>
                                        </span>
                                    </div>
                                    <input type="text" class="form-control border-left-0" id="filterSearch" name="search" placeholder="DNI, nombres, email..." style="border-radius: 0 10px 10px 0;">
                                </div>
                            </div>
                            <div class="col-12 col-md-6 col-lg-4 form-group">
                                <label for="filterArea">{{ __('Area') }}</label>
                                <select class="form-control custom-select" id="filterArea" name="area">
                                    <option value="">{{ __('All Areas') }}</option>
                                    @foreach($areas as $area)
                                        <option value="{{ $area }}">{{ $area }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-md-6 col-lg-4 form-group">
                                <label for="filterCargo">{{ __('Position') }}</label>
                                <select class="form-control custom-select" id="filterCargo" name="cargo">
                                    <option value="">{{ __('All Positions') }}</option>
                                    @foreach($cargos as $cargo)
                                        <option value="{{ $cargo }}">{{ $cargo }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-md-6 col-lg-4 form-group">
                                <label for="filterLocal">{{ __('Location') }}</label>
                                <select class="form-control custom-select" id="filterLocal" name="local">
                                    <option value="">{{ __('All Locations') }}</option>
                                    @foreach($locales as $local)
                                        <option value="{{ $local }}">{{ $local }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-md-8 col-lg-6 form-group">
                                <label>{{ __('Filter by Date Range') }}</label>
                                <div class="d-flex align-items-center">
                                    <input type="date" class="form-control mr-1" id="filterStartDate" name="start_date">
                                    <span class="mx-2 text-muted">{{ __('to') }}</span>
                                    <input type="date" class="form-control ml-1" id="filterEndDate" name="end_date">
                                </div>
                            </div>
                            <div class="col-12 col-md-4 col-lg-2 form-group">
                                <button type="button" class="btn btn-outline-danger w-100" id="btnClearFilters" title="{{ __('Clear Filters') }}" style="border-radius: 10px; height: 38px;">
                                    <i class="fas fa-eraser mr-2"></i>{{ __('Clear') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
                </div> <!-- End collapse -->
            </div>
        </div>

