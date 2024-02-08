@php use App\Http\Resources\AuthUserResources; @endphp
@extends('layout.layout')
@vite(['resources/assets/scss/app.scss', 'resources/assets/js/app/app.js'])

@section('content')
    <div id="app"></div>
@endsection

@push('scripts')
    <script>
        window.user = @json(AuthUserResources::make(Auth::user()), JSON_THROW_ON_ERROR);
        window.projectConfig = @json(config('project'), JSON_THROW_ON_ERROR);
    </script>

    @if(config('project.metric.google.enabled'))
        <!-- Google tag (gtag.js) -->
        <script async src="https://www.googletagmanager.com/gtag/js?id={{config('project.metric.yandex.id')}}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];

            function gtag() {
                dataLayer.push(arguments);
            }

            gtag('js', new Date());

            gtag('config', {{config('project.metric.yandex.id')}});
        </script>
        <!-- /Google tag (gtag.js) -->
    @endif

    @if(config('project.metric.yandex.enabled'))
        <!-- Yandex.Metrika counter -->
        <script type="text/javascript">
            (function (m, e, t, r, i, k, a) {
                m[i] = m[i] || function () {
                    (m[i].a = m[i].a || []).push(arguments)
                };
                m[i].l = 1 * new Date();
                for (var j = 0; j < document.scripts.length; j++) {
                    if (document.scripts[j].src === r) {
                        return;
                    }
                }
                k = e.createElement(t), a = e.getElementsByTagName(t)[0], k.async = 1, k.src = r, a.parentNode.insertBefore(k, a)
            })
            (window, document, "script", "https://mc.yandex.ru/metrika/tag.js", "ym");

            ym({{config('project.metric.yandex.id')}}, "init", {
                clickmap: {{config('project.metric.yandex.clickmap')}},
                trackLinks: {{config('project.metric.yandex.trackLinks')}},
                accurateTrackBounce: {{config('project.metric.yandex.accurateTrackBounce')}},
                webvisor: {{config('project.metric.yandex.webvisor')}}
            });
        </script>
        <noscript>
            <div><img src="https://mc.yandex.ru/watch/{{config('project.metric.yandex.id')}}"
                      style="position:absolute; left:-9999px;" alt=""/></div>
        </noscript>
        <!-- /Yandex.Metrika counter -->
    @endif

@endpush



