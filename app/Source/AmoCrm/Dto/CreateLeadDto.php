<?php

declare(strict_types=1);


namespace App\Source\Amocrm\Dto;

/**
 * Class CreateLeadDto
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class CreateLeadDto
{
    /** @var null|string Название сделки. */
    public ?string $name = null;

    /** @var null|int Бюджет сделки */
    public ?int $price = null;

    /** @var null|int ID статуса, в который добавляется сделка. Поле не является обязательным, по-умолчанию – первый этап главной воронки */
    public int $status_id;

    /** @var int|null ID воронки, в которую добавляется сделка */
    public ?int $pipeline_id = null;

    /** @var int|null ID пользователя, создающий сделку. При передаче значения 0, сделка будет считаться созданной роботом. */
    public ?int $created_by = null;

    /** @var int|null ID пользователя, изменяющий сделку. При передаче значения 0, сделка будет считаться измененной роботом. */
    public ?int $updated_by = null;

    /** @var int|null Дата закрытия сделки, передается в Unix Timestamp. */
    public ?int $closed_at = null;

    /** @var int|null Дата создания сделки, передается в Unix Timestamp. */
    public ?int $created_at = null;

    /** @var int|null Дата изменения сделки, передается в Unix Timestamp. */
    public ?int $updated_at = null;

    /** @var int|null ID причины отказа. */
    public ?int $loss_reason_id = null;

    /** @var int|null ID пользователя, ответственного за сделку. */
    public ?int $responsible_user_id = null;

    /** @var array<CustomFieldDto> Массив, содержащий информацию по дополнительным полям, заданным для данной сделки. */
    public ?array $custom_fields_values = null;
    public ?array $embedded = null;
}
