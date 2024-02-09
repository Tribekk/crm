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
<tr class="bcc">
    <td class="p-0 m-0" align="left">
        <table cellpadding="0" cellspacing="0" class="es-inner-wrapper" width="100%">
            <tr class="bcc">
                <td class="p-0 m-0 w-600" align="center" valign="top">
                    <table cellpadding="0" cellspacing="0" class="es-inner-wrapper"
                           width="100%" role="presentation">
                        <tr class="bcc">
                            <td class="p-0 m-0 pt-5 pb-5 fs0" align="center">
                                <table border="0" width="95%" height="100%"
                                       cellpadding="0" class="es-inner-wrapper"
                                       cellspacing="0" role="presentation">
                                    <tr class="bcc">
                                        <td class="solid-separator"></td>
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
<tr class="bcc">
    <td class="p-0 m-0 pb-15 pl-20 pr-20" align="left">
        <table cellpadding="0" cellspacing="0" class="es-inner-wrapper" width="100%">
            <tr class="bcc">
                <td class="p-0 m-0 w-560" align="center" valign="top">
                    <table cellpadding="0" cellspacing="0" class="es-inner-wrapper" width="100%" role="presentation">
                        <tr class="bcc">
                            <td class="p-0 m-0 pt-15 fs-0" align="center">
                                <table cellpadding="0" cellspacing="0"
                                       class="es-table-not-adapt es-social"
                                       role="presentation">
                                    <tr class="bcc">
                                        <td class="p-0 m-0 pr-10" align="center" valign="top">
                                            <a class="contact-link" target="_blank" href="https://vk.com/yofin_ru">
                                                <img
                                                        src="{{asset('images/vk.png')}}"
                                                        class="adapt-img" alt title="ВК"
                                                        height="32" width="32">
                                            </a>
                                        </td>
                                        <td class="p-0 m-0" align="center" valign="top">
                                            <a class="contact-link" target="_blank" href="https://t.me/yofinru">
                                                <img
                                                        src="{{asset('images/telegram.png')}}"
                                                        class="adapt-img" alt="Telegram"
                                                        title="Telegram" height="32"
                                                        width="32">
                                            </a>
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
