@php use App\Http\Resources\AuthUserResources; @endphp
@extends('layout.layout')
@vite(['resources/assets/scss/app.scss', 'resources/assets/js/analytics/app.js'])

@push('scripts')
    <script>
        window.user = @json(AuthUserResources::make(Auth::user()), JSON_THROW_ON_ERROR);
    </script>
@endpush

@section('content')
    <div id="app"></div>
@endsection
