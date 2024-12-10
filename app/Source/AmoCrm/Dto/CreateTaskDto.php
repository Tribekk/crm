<?php

declare(strict_types=1);


namespace App\Source\Amocrm\Dto;

/**
 * Class CreateTaskDto
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class CreateTaskDto
{
    public ?int $task_type_id = 1;
    public ?string $text = null;
    public int $responsible_user_id;
    public int $entity_id;
    public string $entity_type;
    public int $complete_till;
}
