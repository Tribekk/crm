<?php

namespace App\Repository\Person;

use App\Http\Dto\Person\PersonDto;
use App\Models\Person;
use App\Repository\BaseAbstract;

class PersonRepository extends BaseAbstract
{
    public function __construct(Person $person)
    {
        parent::__construct($person);
    }

    public function create(PersonDto $dto): Person
    {
        $person = new Person();
        return $this->update($person, $dto);
    }

    public function update(Person $person, PersonDto $dto): Person
    {
        $person->last_name = $dto->lastName ?? $person->last_name;
        $person->first_name = $dto->firstName ?? $person->first_name;
        $person->middle_name = $dto->middleName ?? $person->middle_name;
        $person->birth_date = $dto->birthDate ?? $person->birth_date;
        $person->address = $dto->address ?? $person->address;
        $person->save();

        return $person;
    }
}
