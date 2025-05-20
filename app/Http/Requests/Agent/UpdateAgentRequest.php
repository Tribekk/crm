<?php

namespace App\Http\Requests\Agent;

/**
 * Class UpdateAgentRequest
 *
 * @property-read   string|null $position
 * @property-read   string|null $name
 * @property-read   string|null $last_name
 * @property-read   string|null $first_name
 * @property-read   string|null $middle_name
 * @property-read   string|null $birth_date
 * @property-read   array       $entity
 *
 * @package App\Http\Requests\Agent
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class UpdateAgentRequest extends CreateAgentRequest
{
}
