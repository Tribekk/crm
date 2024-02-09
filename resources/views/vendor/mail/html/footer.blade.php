<table cellpadding="0" cellspacing="0" class="es-footer" align="center">
    <tr class="bcc">
        <td class="p-0 m-0" align="center">
            <table bgcolor="#ffffff" class="es-footer-body" align="center" cellpadding="0" cellspacing="0">
                @component('mail::contacts')
                    @slot('contactPhone'){{$contactPhone}}@endslot
                    @slot('contactEmail'){{$contactEmail}}@endslot
                    @slot('contactPosition'){{$contactPosition}}@endslot
                    @slot('contactFio'){{$contactFio}}@endslot
                @endcomponent
            </table>
        </td>
    </tr>
</table>
<table cellpadding="0" cellspacing="0" class="es-content" align="center">
    <tr class="bcc">
        <td class="p-0 m-0" align="center">
            <table class="es-content-bottom" cellspacing="0" cellpadding="0" align="center">
                <tr class="bcc">
                    <td class="m-0 pl-20 pr-20 pt-30 pb-30" align="left">
                        <table width="100%" cellspacing="0" class="es-inner-wrapper" cellpadding="0">
                            <tr class="bcc">
                                <td class="p-0 m-0 w-560" valign="top" align="center">
                                    <table width="100%" cellspacing="0" cellpadding="0"
                                           class="es-inner-wrapper" role="presentation">
                                        <tr class="bcc">
                                            <td class="p-0 m-0 fs-0" align="center">
                                                <img class="adapt-img" src="{{asset('images/yofin-circle.png')}}" alt
                                                     width="35" height="35">
                                            </td>
                                        </tr>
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
