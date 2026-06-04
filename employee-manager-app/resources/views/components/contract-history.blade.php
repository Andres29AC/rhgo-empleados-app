<style>
.contract-toggle-btn {
    background: transparent !important;
    color: #64748b !important;
    border: none !important;
    border-radius: 20px !important;
    font-weight: 600 !important;
    font-size: 0.8rem !important;
    padding: 6px 16px !important;
    transition: all 0.2s ease !important;
    cursor: pointer !important;
}
.contract-toggle-btn.active {
    background: #ffffff !important;
    color: #0f172a !important;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1), 0 1px 2px rgba(0,0,0,0.06) !important;
}
.contract-toggle-btn input {
    position: absolute;
    clip: rect(0,0,0,0);
    pointer-events: none;
}

/* Estilos de Línea de Tiempo Horizontal Premium */
.horizontal-timeline-container {
    display: flex;
    justify-content: center; /* Centrar la línea de tiempo si hay pocos elementos */
    overflow-x: auto;
    width: 100%;
    scrollbar-width: thin;
    padding: 15px 0;
}
.horizontal-timeline-container::-webkit-scrollbar {
    height: 6px;
}
.horizontal-timeline-container::-webkit-scrollbar-thumb {
    background-color: #cbd5e1;
    border-radius: 3px;
}
.horizontal-timeline-wrapper {
    display: flex;
    align-items: flex-start;
    padding: 30px 40px;
    min-width: max-content;
}
.timeline-node {
    position: relative;
    display: flex;
    flex-direction: column;
    align-items: center;
    width: 290px;
    padding: 0 15px;
    text-align: center;
}
.timeline-node-line {
    position: absolute;
    top: 27px;
    left: 50%;
    width: 100%;
    height: 6px;
    background: #cbd5e1;
    z-index: 1;
    border-radius: 3px;
    transition: all 0.3s ease;
}
.timeline-node:last-child .timeline-node-line {
    display: none;
}
.timeline-node.completed .timeline-node-line {
    background: linear-gradient(to right, #3b82f6, #10b981) !important;
}
.timeline-node.active .timeline-node-line {
    background: linear-gradient(to right, #10b981, #cbd5e1);
}
.timeline-node-marker {
    position: relative;
    width: 54px;
    height: 54px;
    border-radius: 50%;
    background: #ffffff;
    border: 4px solid #cbd5e1;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.15rem;
    color: #64748b;
    z-index: 2;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}
.timeline-node.completed .timeline-node-marker {
    border-color: #3b82f6 !important;
    background: #eff6ff !important;
    color: #3b82f6 !important;
    box-shadow: 0 4px 10px rgba(59, 130, 246, 0.15) !important;
}
.timeline-node.active .timeline-node-marker {
    border-color: #10b981 !important;
    background: #10b981 !important;
    color: #ffffff !important;
    animation: active-pulse 2s infinite ease-in-out !important;
}
@keyframes active-pulse {
    0% {
        box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.6), 0 4px 10px rgba(16, 185, 129, 0.2);
    }
    70% {
        box-shadow: 0 0 0 8px rgba(16, 185, 129, 0), 0 4px 10px rgba(16, 185, 129, 0.2);
    }
    100% {
        box-shadow: 0 0 0 0 rgba(16, 185, 129, 0), 0 4px 10px rgba(16, 185, 129, 0.2);
    }
}
.timeline-node:hover .timeline-node-marker {
    transform: scale(1.15);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1) !important;
}
.timeline-node-card {
    margin-top: 25px;
    background: #ffffff;
    border-radius: 16px;
    padding: 20px;
    width: 100%;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    border: 1px solid rgba(226, 232, 240, 0.8);
    border-top: 5px solid #cbd5e1;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
}
.timeline-node.completed .timeline-node-card {
    border-top-color: #3b82f6 !important;
}
.timeline-node.active .timeline-node-card {
    border-top-color: #10b981 !important;
    box-shadow: 0 10px 25px rgba(16, 185, 129, 0.08);
}
.timeline-node:hover .timeline-node-card {
    transform: translateY(-8px);
    box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08);
}

/* Clases para cápsulas de fechas premium */
.badge-light-blue {
    background-color: #e0f2fe !important;
    color: #0369a1 !important;
}
.badge-light-green {
    background-color: #dcfce7 !important;
    color: #15803d !important;
}
.badge-light-red {
    background-color: #fee2e2 !important;
    color: #b91c1c !important;
}

/* Estilos de Línea de Tiempo Vertical Premium */
.vertical-timeline {
    position: relative;
    padding-left: 30px;
    margin-top: 15px;
}
.vertical-timeline::before {
    content: '';
    position: absolute;
    left: 9px;
    top: 5px;
    bottom: 5px;
    width: 2px;
    background: #cbd5e1;
}
.vertical-timeline-node {
    position: relative;
    margin-bottom: 25px;
}
.vertical-timeline-node::before {
    content: '';
    position: absolute;
    left: -26px;
    top: 6px;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: #cbd5e1;
    border: 2.5px solid #fff;
    box-shadow: 0 0 0 2.5px #e2e8f0;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}
.vertical-timeline-node.active::before {
    background: #10b981;
    box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.25), 0 0 0 2.5px #a7f3d0;
}
.vertical-timeline-node:hover::before {
    transform: scale(1.3);
}
.vertical-timeline-card {
    background: #ffffff;
    border-radius: 12px;
    padding: 15px 20px;
    border: 1px solid #e2e8f0;
    border-left: 4px solid #cbd5e1;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}
.vertical-timeline-node.active .vertical-timeline-card {
    border-left-color: #10b981;
    box-shadow: 0 10px 15px -3px rgba(16, 185, 129, 0.05);
}
.vertical-timeline-node:hover .vertical-timeline-card {
    transform: translateX(5px);
    box-shadow: 0 10px 20px -5px rgba(0, 0, 0, 0.1);
}
</style>

<div class="card border-0 shadow-sm p-4" style="border-radius: 16px; border-left: 5px solid var(--success);">
    <!-- Cabecera del Componente -->
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center mb-4 pb-2 border-bottom" style="gap: 12px;">
        <div class="d-flex align-items-center">
            <h5 class="font-weight-bold text-dark mb-0 mr-3">
                <i class="fas fa-history text-success mr-2"></i>{{ __('Employee History') }}
            </h5>
        </div>
        
        <!-- Toggle Switch Premium para Dirección (Horizontal vs Vertical) -->
        <div class="d-flex align-items-center" style="gap: 8px;">
            <div class="btn-group btn-group-toggle shadow-sm mr-2" data-toggle="buttons" style="border-radius: 24px; overflow: hidden; padding: 2px; background: #e2e8f0;">
                <label class="btn btn-sm contract-toggle-btn active" id="btn-timeline-horizontal">
                    <input type="radio" name="timeline_direction_mode" checked>
                    <i class="fas fa-arrows-alt-h mr-1"></i> {{ __('Horizontal') }}
                </label>
                <label class="btn btn-sm contract-toggle-btn" id="btn-timeline-vertical">
                    <input type="radio" name="timeline_direction_mode">
                    <i class="fas fa-arrows-alt-v mr-1"></i> {{ __('Vertical') }}
                </label>
            </div>
            
            <button type="button" class="btn btn-success btn-sm shadow-sm" id="btnRenewContract" style="border-radius: 8px; padding: 6px 16px;">
                <i class="fas fa-sync mr-2"></i>{{ __('Renew Contract') }}
            </button>
        </div>
    </div>
    
    <!-- Cuerpo del Componente -->
    <div class="contract-component-body">
        @php
            $contractTypes = [
                'Indefinite' => __('Indefinite'),
                'Temporal' => __('Temporal'),
                'By Project' => __('By Project'),
                'Part Time' => __('Part Time')
            ];
        @endphp
        
        <!-- MODO 1: LÍNEA DE TIEMPO HORIZONTAL (ACTIVA POR DEFECTO) -->
        <div id="view-timeline-horizontal" class="animate__animated animate__fadeIn">
            <div class="horizontal-timeline-container">
                <div class="horizontal-timeline-wrapper">
                    @php
                        $horizontalContracts = $employee->contracts->sortBy('fecha_inicio');
                    @endphp
                    
                    @forelse($horizontalContracts as $c)
                        @php
                            $start = \Carbon\Carbon::parse($c->fecha_inicio);
                            $end = $c->fecha_fin ? \Carbon\Carbon::parse($c->fecha_fin) : \Carbon\Carbon::now();
                            $diff = $start->diff($end);
                            $durationParts = [];
                            if ($diff->y > 0) {
                                $durationParts[] = $diff->y . ' ' . ($diff->y == 1 ? __('year') : __('years'));
                            }
                            if ($diff->m > 0) {
                                $durationParts[] = $diff->m . ' ' . ($diff->m == 1 ? __('month') : __('months'));
                            }
                            if ($diff->d > 0 && empty($durationParts)) {
                                $durationParts[] = $diff->d . ' ' . ($diff->d == 1 ? __('day') : __('days'));
                            }
                            if (empty($durationParts)) {
                                $durationParts[] = __('1 day');
                            }
                            $durationStr = implode(', ', $durationParts);
                        @endphp
                        
                        <div class="timeline-node {{ $c->activo ? 'active' : 'completed' }}">
                            <!-- Línea de Conexión -->
                            <div class="timeline-node-line"></div>
                            
                            <!-- Marcador / Círculo -->
                            <div class="timeline-node-marker">
                                <i class="fas {{ $c->present()->iconClass }}"></i>
                            </div>
                            
                            <!-- Tarjeta Informativa del Nodo -->
                            <div class="timeline-node-card text-center">
                                <h6 class="font-weight-bold text-dark mb-2" style="font-size: 0.95rem; letter-spacing: 0.2px;">{{ $c->present()->contractTypeDisplayName }}</h6>
                                <div class="mb-2 d-flex align-items-center justify-content-center flex-wrap" style="gap: 6px;">
                                    <span class="badge {{ $c->present()->badgeClass }} px-2 py-1" style="font-size: 0.65rem; border-radius: 12px; font-weight: 600;">
                                        {{ $c->present()->statusText }}
                                    </span>
                                    
                                    <span class="badge px-2 py-1 text-muted" style="font-size: 0.65rem; border-radius: 12px; font-weight: 600; background-color: #f1f5f9;">
                                        <i class="far fa-clock mr-1"></i>{{ $durationStr }}
                                    </span>
                                </div>
                                <hr class="my-2" style="border-color: #ebebeb;">
                                
                                <!-- Cápsulas de Fecha Premium -->
                                <div class="d-flex align-items-center justify-content-center mt-2 flex-wrap" style="gap: 4px;">
                                    <span class="badge badge-light-blue px-2 py-1 font-weight-bold" style="font-size: 0.75rem; border-radius: 8px;">
                                        <i class="far fa-calendar-alt mr-1"></i>{{ $c->present()->formattedStartDate }}
                                    </span>
                                    <i class="fas fa-arrow-right text-muted mx-1" style="font-size: 0.7rem;"></i>
                                    {!! $c->present()->endDateBadgeHtml !!}
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="alert alert-info text-center py-4 w-100 mb-0">
                            <i class="fas fa-info-circle mr-2"></i>{{ __('No contracts registered for this employee.') }}
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
        
        <!-- MODO 2: LÍNEA DE TIEMPO VERTICAL (OCULTA POR DEFECTO) -->
        <div id="view-timeline-vertical" style="display: none;" class="animate__animated animate__fadeIn">
            <div class="vertical-timeline">
                @php
                    $verticalContracts = $employee->contracts->sortByDesc('fecha_inicio');
                @endphp
                
                @forelse($verticalContracts as $c)
                    <div class="vertical-timeline-node {{ $c->activo ? 'active' : '' }}">
                        <div class="vertical-timeline-card">
                            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                                <div>
                                    <h5 class="font-weight-bold text-dark mb-1" style="font-size: 1.05rem;">{{ $c->present()->contractTypeDisplayName }}</h5>
                                    <div class="text-muted" style="font-size: 0.85rem;">
                                        <span class="mr-3"><i class="far fa-calendar-alt text-primary mr-1"></i>{{ __('Start') }}: <strong>{{ $c->present()->formattedStartDate }}</strong></span>
                                        <span><i class="far fa-calendar-times text-danger mr-1"></i>{{ __('End') }}: <strong>{{ $c->present()->formattedEndDate }}</strong></span>
                                    </div>
                                </div>
                                <div class="mt-2 mt-md-0">
                                    <span class="badge {{ $c->present()->badgeClass }} px-3 py-1 font-weight-bold" style="border-radius: 20px; font-size: 0.75rem;">
                                        {{ $c->present()->statusText }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="alert alert-info text-center py-4 w-100 mb-0">
                        <i class="fas fa-info-circle mr-2"></i>{{ __('No contracts registered for this employee.') }}
                    </div>
                @endforelse
            </div>
        </div>
        
    </div>
</div>
