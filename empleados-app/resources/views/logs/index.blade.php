@extends('layouts.app')

@section('content')
<div class="container-fluid px-md-5">
    <div class="row">
        <div class="col-12 mb-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center bg-white p-4 shadow-sm" style="border-radius: 16px;">
                <div>
                    <h2 class="font-weight-bold text-dark mb-1"><i class="fas fa-clipboard-list text-primary mr-2"></i>{{ __('Activity Logs') }}</h2>
                    <p class="text-muted mb-0">{{ __('System audit logs for employee management.') }}</p>
                </div>
                <div class="mt-3 mt-md-0">
                    <form action="{{ route('logs.clear') }}" method="POST" class="d-inline" id="formClearLogs">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn btn-outline-danger shadow-sm" id="btnClearLogs">
                            <i class="fas fa-trash-alt mr-2"></i>{{ __('Clear Logs') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card border-0 shadow-sm p-4">
                @if(count($logs) > 0)
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th>{{ __('Date & Time') }}</th>
                                    <th>{{ __('User') }}</th>
                                    <th>{{ __('Action') }}</th>
                                    <th>{{ __('Target') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($logs as $log)
                                <tr>
                                    <td class="text-nowrap text-muted"><i class="far fa-clock mr-1"></i>{{ $log['timestamp'] }}</td>
                                    <td><strong>{{ $log['user'] }}</strong></td>
                                    <td>
                                        <span class="badge badge-{{ $log['badge'] }} px-2 py-1" style="font-size: 0.85rem;">
                                            {{ $log['action'] }}
                                        </span>
                                    </td>
                                    <td>{{ $log['target'] }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="mt-4 d-flex justify-content-center">
                        {{ $logs->links() }}
                    </div>
                @else
                    <div class="alert alert-info text-center py-5 mb-0" style="border-radius: 12px;">
                        <i class="fas fa-info-circle fa-3x text-info mb-3"></i>
                        <h5 class="font-weight-bold">{{ __('No logs found') }}</h5>
                        <p class="text-muted mb-0">{{ __('There is no registered activity yet.') }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('#btnClearLogs').on('click', function() {
            Swal.fire({
                title: '{{ __('Are you sure?') }}',
                text: "{{ __('This will permanently delete all activity logs. This action cannot be undone.') }}",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '{{ __('Yes, clear logs') }}',
                cancelButtonText: '{{ __('Cancel') }}',
                customClass: {
                    confirmButton: 'btn btn-danger mx-2',
                    cancelButton: 'btn btn-secondary mx-2'
                },
                buttonsStyling: false
            }).then((result) => {
                if (result.isConfirmed) {
                    $('#formClearLogs').submit();
                }
            });
        });

        // Mostrar notificación si se limpiaron los logs
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: '{{ __('Success') }}',
                text: '{{ session('success') }}',
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
            });
        @endif
    });
</script>
@endsection
