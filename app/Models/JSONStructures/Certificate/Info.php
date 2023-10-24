<?php

namespace App\Models\JSONStructures\Certificate;

use App\Models\JSONStructures\AbstractStructure;

/**
 * Example:
 * {
 * "expiration": "07.05.2021",
 * "from": "07.02.2021",
 * "issuer": "CN=CRYPTO-PRO Test Center 2, O=CRYPTO-PRO LLC, L=Moscow, C=RU, E=support@cryptopro.ru",
 * "selectValue": "home",
 * "serial": "12004FA332F0DB3833D53344C90001004FA332",
 * "subject": "C=RU, L=moscow, O=home, CN=serj, E=serj@ya.ru",
 * "thumbprint": "6698582F6905B658C7945B3EB80BDD3EC1CF9A7C"
 * }
 *
 * @property ?string $from          Дата действия сертификата, с
 * @property ?string $expiration    Дата действия сертификата, по
 * @property ?string $issuer        УЦ
 * @property ?string $selectValue   Владелец сертификата
 * @property ?string $serial        Серийный номер сертификата
 * @property ?string $subject       Содержимое сертификата
 * @property ?string $thumbprint    Отпечаток сертификата
 */
class Info extends AbstractStructure
{
}
