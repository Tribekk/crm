@isset($contactFio)
    <table cellpadding="0" cellspacing="0" class="es-footer" align="center">
        <tr class="bcc">
            <td class="p-0 m-0" align="center">
                <table bgcolor="#ffffff" class="es-footer-body" align="center" cellpadding="0" cellspacing="0">
                    @component('mail::contacts')
                        @slot('contactPhone')
                            {{$contactPhone}}
                        @endslot
                        @slot('contactEmail')
                            {{$contactEmail}}
                        @endslot
                        @slot('contactPosition')
                            {{$contactPosition}}
                        @endslot
                        @slot('contactFio')
                            {{$contactFio}}
                        @endslot
                    @endcomponent
                </table>
            </td>
        </tr>
    </table>
@endisset
