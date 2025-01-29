@component('mail::layout')
    @slot('header')
        @component('mail::header')
            @slot('url')
                {{ config('app.url') }}
            @endslot
        @endcomponent
    @endslot
    @slot('body')
        @component('mail::body', ['introLines' => $introLines, 'outroLines' => $outroLines, 'actionText' => $actionText ?? null, 'actionUrl' => $actionUrl, 'greeting' => $greeting ?? null])
            @include('mail::bid-table')
        @endcomponent
    @endslot
    @slot('footer')
        @component('mail::footer')
            @slot('contactPhone')
                {{ $contactPhone }}
            @endslot
            @slot('contactEmail')
                {{ $contactEmail }}
            @endslot
            @slot('contactPosition')
                {{ $contactPosition }}
            @endslot
            @slot('contactFio')
                {{ $contactFio }}
            @endslot
        @endcomponent
    @endslot
@endcomponent
