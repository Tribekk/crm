<?php

namespace App\Http\Requests\Contact;

/**
 * Class CreateContactRequest
 *
 * @property-read   string|null $position
 * @property-read   string|null $last_name
 * @property-read   string|null $first_name
 * @property-read   string|null $middle_name
 * @property-read   string|null $birth_date
 * @property-read   array       $entity
 *
 * @package App\Http\Requests\Contact
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class UpdateContactRequest extends CreateContactRequest
{
}
