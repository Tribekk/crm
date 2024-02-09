<tr class="bcc">
    <td class="td-p0-m0-pt20-pl20-pr20" align="left">
        <!--[if mso]>
        <table class="w-560" cellpadding="0" cellspacing="0">
            <tr>
                <td class="w-194" valign="top">
        <![endif]-->
        <table cellpadding="0" cellspacing="0" class="es-left" align="left">
            <tr class="bcc">
                <td class="p-0 m-0 w-174" align="center">
                    <table cellpadding="0" cellspacing="0" class="es-inner-wrapper"
                           width="100%" role="presentation">
                        <tr class="bcc">
                            <td class="contact-info-wrapper p-0 m-0">
                                @isset($contactPosition)
                                    <p>
                                        {{$contactPosition}}:
                                    </p>
                                @endisset
                                @isset($contactFio)
                                    <p>
                                        {{$contactFio}}
                                    </p>
                                @endisset
                            </td>
                        </tr>
                    </table>
                </td>
                <td class="es-hidden"></td>
            </tr>
        </table>
        <!--[if mso]>
        </td>
        <td class="w-173" valign="top">
        <![endif]-->
        <table cellpadding="0" cellspacing="0" class="es-left" align="left">
            <tr class="bcc">
                <td class="p-0 m-0 w-173" align="center">
                    <table cellpadding="0" cellspacing="0" class="es-inner-wrapper" width="100%" role="presentation">
                        <tr class="bcc">
                            <td align="center" class="contact-info-wrapper p-0 m-0">
                                <p>
                                    Email:
                                </p>
                                @isset($contactEmail)
                                    <p>
                                        <a href="mailto:{{$contactEmail}}">{{$contactEmail}}</a>
                                    </p>
                                @endisset
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
        <!--[if mso]>
        </td>
        <td class="w-20"></td>
        <td class="w-173" valign="top">
        <![endif]-->
        <table cellpadding="0" cellspacing="0" class="es-right" align="right">
            <tr class="bcc">
                <td class="p-0 m-0 w-173" align="center">
                    <table cellpadding="0" cellspacing="0" class="es-inner-wrapper" width="100%" role="presentation">
                        <tr class="bcc">
                            <td align="center" class="contact-info-wrapper p-0 m-0">
                                <p>
                                    Телефон:
                                </p>
                                @isset($contactPhone)
                                    <p>
                                        <a href="tel:{{$contactPhone}}">{{$contactPhone}}</a>
                                    </p>
                                @endisset
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
        <!--[if mso]></td></tr></table><![endif]--></td>
</tr>
