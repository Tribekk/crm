@component('mail::layout')
    @slot('header')
        @component('mail::header')
            @slot('url')
                {{ config('app.url') }}
            @endslot
        @endcomponent
    @endslot
    @slot('body')
        @include('mail::body')
    @endslot
    @slot('footer')
        @component('mail::footer')
        @endcomponent
    @endslot
@endcomponent
