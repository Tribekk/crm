## Обращение к сервису Контур - KonturSource

Класс **KonturSource** реализует основные методы обращения к `focus-api.kontur.ru` для получения информации об
юридическом лице.
Результатом запроса возвращается объект **KonturData**
> Все запросы кэшируются в **Redis** на 20 минут.

> Все запросы которые в ответе содержат разбиение по типам **(IP|UL)** заменяются на ключ **data**,
> чтобы при использование не приходилось проверять тип пользователя.
> А тип клиента переносится в корень с ключом **type**

#### Список методов

* getReq - [req - Актуализация реквизитов](https://focus-api.kontur.ru/api3/req/userform)
*

getEGRDetails - [egrDetails - Расширенные сведения на основе ЕГРЮЛ/ЕГРИП](https://focus-api.kontur.ru/api3/egrDetails/userform)
* getAnalytics - [analytics - Расширенная аналитика](https://focus-api.kontur.ru/api3/analytics/userform)
* getLicences - [licences - Информация о лицензиях](https://focus-api.kontur.ru/api3/analytics/userform)
* getBuh - [buh - Показатели бухгалтерской отчетности](https://focus-api.kontur.ru/api3/buh/userform)
* getContacts - [contacts - Контакты из Контур.Справочника](https://focus-api.kontur.ru/api3/contacts/userform)
*

getExperience - [govPurchasesOfParticipant - Госзакупки участника](https://focus-api.kontur.ru/api3/govPurchasesOfParticipant/userform)

*

getRelatedCompanies - [companyAffiliates - Реквизиты организаций, связанных с компанией](https://focus-api.kontur.ru/api3/companyAffiliates/req/userform)
* getSites - [sites - Сайты компаний](https://focus-api.kontur.ru/api3/sites/userform)
* getExcerpt - [excerpt (Выписка из ЕГРЮЛ/ЕГРИП)](https://focus-api.kontur.ru/api3/excerpt/userform)
*

getFnsBlockedBankAccounts - [fnsBlockedBankAccounts - Решения налоговых органов о приостановлении операций по счетам](https://focus-api.kontur.ru/api3/fnsBlockedBankAccounts/userform)

Также реализовам метод **get** через который можно вызвать сразу ряда методов Контура, передав массив констант из *
*KonturMethods**

Например результат Контура

```json
{
  "inn": "143517179936",
  "ogrn": "314144611500028",
  "focusHref": "https://focus.kontur.ru/entity?query=314144611500028",
  "IP": {
    "fio": "Турантаева Зельма Евгеньевна",
    "okpo": "0192511939",
    "okato": "98229555000",
    "okfs": "16",
    "okogu": "4210015",
    "okopf": "50102",
    "opf": "Индивидуальные предприниматели",
    "oktmo": "98629155051",
    "registrationDate": "2014-04-25",
    "status": {
      "statusString": "Действующее"
    }
  },
  "briefReport": {
    "summary": {
      "greenStatements": true
    }
  },
  "contactPhones": {}
}
```

Тогда на выходе вы получите

```json
{
  "inn": "143517179936",
  "ogrn": "314144611500028",
#>"type": "IP",
  "focusHref": "https://focus.kontur.ru/entity?query=314144611500028",
#>"data": {
    "fio": "Турантаева Зельма Евгеньевна",
    "okpo": "0192511939",
    "okato": "98229555000",
    "okfs": "16",
    "okogu": "4210015",
    "okopf": "50102",
    "opf": "Индивидуальные предприниматели",
    "oktmo": "98629155051",
    "registrationDate": "2014-04-25",
    "status": {
      "statusString": "Действующее"
    }
  },
  "briefReport": {
    "summary": {
      "greenStatements": true
    }
  },
  "contactPhones": {}
}
```
