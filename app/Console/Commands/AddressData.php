<?php

namespace App\Console\Commands;

use App\Http\Dto\Address\AddressDto;
use App\Models\Entity\Entity;
use App\Repository\Address\AddressRepository;
use App\Service\CompanySearch\Mapper\AddressDtoMapper;
use App\Source\Dadata\DadataSource;
use Illuminate\Console\Command;

class AddressData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'address-data';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $entities = Entity::whereNotNull('address')->whereNull('address_id')->get();
        $count = count($entities);
        foreach ($entities as $i => $entity) {
            $this->line(($i + 1) . ' из ' . $count);
            $dto = $this->getAddress($entity->address);
            if (!$dto || $dto->isEmpty()) {
                continue;
            }
            $address = (new AddressRepository())->updateOrCreate($dto);
            $entity->address_id = $address->id;
            $entity->save();
        }
    }

    /**
     * @param string $str
     *
     * @return AddressDto|null
     */
    private function getAddress(string $str): AddressDto|null
    {
        $address = (new AddressRepository())->find($str);
        if ($address) {
            return AddressDtoMapper::byModel($address);
        }
        return (new DadataSource())->address($str);
    }
}
