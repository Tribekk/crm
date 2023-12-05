@component('mail::layout')
    @slot('header')
        @component('mail::header')
            @slot('url'){{ config('app.front_url') }}@endslot
            YoFin
        @endcomponent
    @endslot
    @slot('body')
        @component('mail::body', ['introLines' => $introLines, 'outroLines' => $outroLines, 'actionText' => $actionText ?? null, 'actionUrl' => $actionUrl, 'greeting' => $greeting ?? null])
            @include('mail::bid-table')
        @endcomponent
    @endslot
    @slot('footer')
        @component('mail::footer')
            © {{ date('Y') }} YoFin
        @endcomponent
    @endslot
@endcomponent
