<?php

namespace App\Console\Commands;

use App\Helper\Address\AddressHelper;
use App\Models\Entity\Entity;
use App\Models\User;
use App\Repository\Address\AddressRepository;
use App\Service\User\UserProductionRateService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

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
        $entities = Entity::whereNull('address_id')->whereNotNull('address')->get();
        $count = count($entities);
        foreach ($entities as $i => $entity) {
            $this->line(($i + 1) . ' из ' . $count);
            $dto = AddressHelper::parse($entity->address);
            if ($dto->isEmpty()) {
                continue;
            }
            $address = (new AddressRepository())->updateOrCreate($dto);
            $entity->address_id = $address->id;
            $entity->save();
        }
    }
}
