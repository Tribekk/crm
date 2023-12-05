<table cellpadding="0" cellspacing="0" class="es-content" align="center">
    <tr class="bcc">
        <td class="p-0 m-0" align="center">
            <table bgcolor="#ffffff" class="es-content-body" align="center" cellpadding="0"
                   cellspacing="0">
                <tr class="bcc">
                    <td class="p-20 m-0" align="left">
                        <table cellpadding="0" cellspacing="0" class="es-inner-wrapper" width="100%">
                            @include('mail::greeting')

                            @foreach ($introLines as $line)
                                @component('mail::line')
                                    {{$line}}
                                @endcomponent
                            @endforeach

                            {{$slot ?? ''}}

                        </table>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
<table cellpadding="0" cellspacing="0" class="es-content" align="center">
    <tr class="bcc">
        <td class="p-0 m-0" align="center">
            <table bgcolor="#ffffff" class="es-content-body" align="center" cellpadding="0" cellspacing="0">
                <tr class="bcc">
                    <td class="m-0 pl-20 pr-20" align="left">
                        <table cellpadding="0" cellspacing="0" class="es-inner-wrapper" width="100%">
                            <tr class="bcc">
                                <td class="p-0 m-0 w-560" align="center" valign="top">
                                    <table cellpadding="0" cellspacing="0" class="es-inner-wrapper" width="100%"
                                           role="presentation">

                                        @foreach ($outroLines as $line)
                                            @component('mail::line')
                                                {{$line}}
                                            @endcomponent
                                        @endforeach

                                       {{-- @isset($actionText)
                                            <tr class="bcc">
                                                <td class="p-0 m-0" align="center">
                                                    <p class="action-url-wrapper">
                                                        {{$actionUrl}}
                                                    </p>
                                                </td>
                                            </tr>
                                        @endisset--}}
                                    </table>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>

<table cellpadding="0" cellspacing="0" class="es-footer" align="center">
    <tr class="bcc">
        <td class="p-0 m-0" align="center">
            <table bgcolor="#ffffff" class="es-footer-body" align="center" cellpadding="0"
                   cellspacing="0">
                @isset($actionText)
                    <tr class="bcc">
                        <td class="pt-5 m-0 pl-20 pr-20" align="left">
                            <table cellpadding="0" cellspacing="0" class="es-inner-wrapper" width="100%">
                                <tr class="bcc">
                                    <td class="p-0 m-0 w-560" align="center" valign="top">
                                        <table cellpadding="0" cellspacing="0" class="es-inner-wrapper" width="100%"
                                               role="presentation">
                                            <tr class="bcc">
                                                <td class="p-0 m-0" align="center">
                                                    @component('mail::button')
                                                        @slot('url')
                                                            {{$actionUrl}}
                                                        @endslot
                                                        @slot('text')
                                                            {{$actionText}}
                                                        @endslot
                                                    @endcomponent
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                @endisset
            </table>
        </td>
    </tr>
</table>
