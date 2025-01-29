{{-- Здесь намеренно отсутсвует табуляция, чтобы не ломался текст в письме --}}
{{$greeting ?? 'Здравствуйте'}}

@foreach ($introLines as $line)
    {{$line}}
@endforeach

{{$slot ?? ''}}

@foreach ($outroLines as $line)
    {{$line}}
@endforeach

@isset($actionText)
    @component('mail::button')
        @slot('url')
            {{$actionUrl}}
        @endslot
        @slot('text')
            {{$actionText}}
        @endslot
    @endcomponent
@endisset
