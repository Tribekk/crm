<tr class="bcc">
    <td class="p-0 m-0" align="center">
        <table bgcolor="#ffffff" class="es-inner-wrapper" align="center" cellpadding="0" cellspacing="0">
            <tr class="bcc">
                <td class="pt-20 m-0" align="left">
                    <!--[if mso]>
                    <table class="w-560" cellpadding="0" cellspacing="0">
                        <tr>
                            <td class="w-270" valign="top">
                    <![endif]-->
                    <table cellpadding="0" cellspacing="0" class="es-left" align="left">
                        <tr class="bcc">
                            <td class="p-0 m-0 w-270" align="left">
                                <table cellpadding="0" cellspacing="0"
                                       class="es-inner-wrapper bid-info-table" width="100%"
                                       role="presentation">
                                    <tr class="bcc">
                                        <td class="p-0 m-0" align="center">
                                            <p>
                                                ИНН&nbsp;{{$inn}}
                                            </p>
                                            <p>
                                                Сумма {{number_format($execSum, 2, ',', ' ')}} ₽
                                            </p>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    </table>
                    <!--[if mso]>
                    </td>
                    <td class="w-20"></td>
                    <td class="w-270" valign="top">
                    <![endif]-->
                    <table cellpadding="0" cellspacing="0" class="es-right" align="right">
                        <tr class="bcc">
                            <td class="p-0 m-0 w-270" align="left">
                                <table cellpadding="0" cellspacing="0" class="es-inner-wrapper bid-info-table"
                                       width="100%" role="presentation">
                                    <tr class="bcc">
                                        <td align="center" class="p-0 m-0">
                                            <p>
                                                {{$shortName}}
                                            </p>
                                            <p>
                                                Срок {{$bgDays}} д.
                                            </p>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    </table>
                    <!--[if mso]>
                    </td></tr></table>
                    <![endif]-->
                </td>
            </tr>
        </table>
    </td>
</tr>
