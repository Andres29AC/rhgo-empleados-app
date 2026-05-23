@extends('layouts.app')

@section('content')
<div class="container py-4">
    <x-employee-detail :employee="$employee" />
</div>
@endsection
