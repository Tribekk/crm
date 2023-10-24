# API-сервис Государственного информационного ресурса бухгалтерской отчетности (ГИР БО)

## Получить баланс за указанный год

```php
$year = 2020;
$entity = \App\Models\MyRequest::find(1)->entity;
$balance= \App\Source\GIRBO\GIRBOFacade::init($entity->entity_inn)->getBalance($year);
```

## Получить баланс за последний доступный год

```php
$entity = \App\Models\MyRequest::find(1)->entity;
$balance= \App\Source\GIRBO\GIRBOFacade::init($entity->entity_inn)->getLastBalance();
```
