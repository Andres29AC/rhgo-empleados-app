<div class="card border-0 shadow-sm mb-4" style="border-radius: 16px;">
    <div class="card-header bg-primary text-white" style="border-radius: 16px 16px 0 0;">
        <h5 class="mb-0"><i class="fas fa-user mr-2"></i>{{ __('Employee Details') }}</h5>
    </div>
    <div class="card-body bg-light" style="border-radius: 0 0 16px 16px;">
        <div class="row">
            <!-- Avatar -->
            <div class="col-md-3 d-flex justify-content-center align-items-start mb-3 mb-md-0">
                @if($employee->present()->avatarUrl())
                    <img src="{{ $employee->present()->avatarUrl() }}" alt="{{ $employee->full_name }}"
                         class="rounded-circle" style="width: 120px; height: 120px; object-fit: cover; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                @else
                    <div class="avatar-circle" style="width: 120px; height: 120px; background-color: #60a5fa; font-size: 48px;">
                        {{ strtoupper(substr($employee->present()->fullName,0,2)) }}
                    </div>
                @endif
            </div>
            <!-- Details -->
            <div class="col-md-9">
                <h4 class="font-weight-bold">{{ $employee->present()->fullName }}</h4>
                <p class="text-muted mb-1"><i class="fas fa-id-card mr-2"></i>{{ __('DNI') }}: <strong>{{ $employee->dni }}</strong></p>
                <p class="text-muted mb-1"><i class="fas fa-envelope mr-2"></i>{{ __('Email') }}: <a href="mailto:{{ $employee->email }}">{{ $employee->email }}</a></p>
                <p class="text-muted mb-1"><i class="fas fa-building mr-2"></i>{{ __('Area') }} / {{ __('Position') }}: <strong>{{ $employee->area }}</strong> / <strong>{{ $employee->cargo }}</strong></p>
                <p class="text-muted mb-1"><i class="fas fa-map-marker-alt mr-2"></i>{{ __('Location') }}: <strong>{{ $employee->local }}</strong></p>
                <p class="text-muted mb-1"><i class="fas fa-calendar-alt mr-2"></i>{{ __('Start Date') }}: <strong>{{ $employee->present()->formattedStartDate }}</strong></p>
                <p class="text-muted mb-1"><i class="fas fa-calendar-check mr-2"></i>{{ __('Contract Type') }}: <strong>{{ $employee->present()->contractType }}</strong></p>
                <p class="text-muted mb-1">
                    <i class="fas {{ $employee->activo ? 'fa-toggle-on text-success' : 'fa-toggle-off text-secondary' }} mr-2"></i>
                    {{ $employee->activo ? __('Active') : __('Inactive') }}
                </p>
                <div class="mt-3">
                    {!! $employee->present()->statusBadge !!}
                </div>
            </div>
        </div>
    </div>
</div>
