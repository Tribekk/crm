@component('mail::layout')
    @slot('header')
        @component('mail::header')
            @slot('url'){{ config('app.front_url') }}@endslot
            YoFin
        @endcomponent
    @endslot
    @slot('body')
        @include('mail::body')
    @endslot
    @slot('footer')
        @component('mail::footer')
            © {{ date('Y') }} YoFin
        @endcomponent
    @endslot
@endcomponent
