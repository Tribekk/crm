<?php

namespace App\Jobs\EntityFullData;

use App\Enums\PersonTypeEnum;
use App\Models\Entity\Entity;
use App\Models\Entity\EntityPerson;
use App\Models\Entity\Person;
use App\Source\Broker\BrokerSource;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Throwable;

class CrmCompanyFullData implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(private readonly Entity $entity)
    {
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            $source = new BrokerSource();

            $response = $this->entity->ogrn
                ? $source->findCompany($this->entity->inn, $this->entity->ogrn)
                : $source->findCompany($this->entity->inn);
            if (empty($response) || empty($response->data ?? null)) {
                Log::debug("Загрузка данных по компании ИНН {$this->entity->inn} ОГРН {$this->entity->ogrn}: не удалось получить данные");
                return;
            }
            $data = $response->data[0];

            $this->entity->broker_id = $data->id ?? null;
            $this->entity->status = $data->status ?? null;
            $this->entity->egrul_status_name = $data->egrul_status_name ?? null;
            $this->entity->date_end = $data->date_end ?? null;
            $this->entity->short_name = $data->short_name ?? $data->full_name ?? null;
            $this->entity->full_name = $this->entity->full_name ?? $data->full_name ?? $data->short_name ?? null;
            $this->entity->kpp = $data->kpp ?? null;
            $this->entity->address = $data->address->str ?? null;
            // $this->entity->legal_address = $data->address ?? null;
            // $this->entity->post_address = $data->address ?? null;
            $this->entity->legal_form = $data->okopf_name ?? null;
            $this->entity->registration_date = $data->date_reg ?? null;
            $this->entity->okpo = $data->okpo ?? null;
            $this->entity->okato = $data->okato ?? null;
            $this->entity->okopf = $data->okopf ?? null;
            $this->entity->oktmo = $data->oktmo ?? null;
            $this->entity->okved = $data->okved->code ?? null;
            $this->entity->okved_description = $data->okved->description ?? null;
            $this->entity->region_code = $data->region_code ?? null;
            $this->entity->save();
            Log::debug("Загрузка данных по компании ИНН {$this->entity->inn} ОГРН {$this->entity->ogrn}: данные получены");

            $response = $source->getCompanyDirectors($data->id);
            if (empty($response) || empty($response->data ?? null)) {
                Log::debug("Загрузка данных по компании ИНН {$this->entity->inn} ОГРН {$this->entity->ogrn}: не удалось получить данные о директоре");
                return;
            }

            $data = $response->data[0];
            if ($data->type === 'PERSON' && !empty($data->person ?? null)) {
                $this->directorPersonUpdate($this->entity, $data);
            }
        } catch (Throwable $e) {
            Log::error($e->getMessage() . PHP_EOL, [
                'e' => $e
            ]);
        }
    }

    /**
     * @param Entity $entity
     * @param mixed  $data
     *
     * @return void
     */
    private function directorPersonUpdate(Entity $entity, mixed $data): void
    {
        $director = $entity->director;
        if (!$director) {
            $director = new Person();
            $director->type = PersonTypeEnum::DIRECTOR();
        }
        $director->first_name = $data->person->first_name ?? null;
        $director->last_name = $data->person->last_name ?? null;
        $director->middle_name = $data->person->middle_name ?? null;
        $director->inn = $data->person->inn ?? null;
        $director->position = $data->position ?? null;
        $director->save();

        if ($director->wasRecentlyCreated) {
            $entityPerson = new EntityPerson();
            $entityPerson->entity_id = $entity->id;
            $entityPerson->person_id = $director->id;
            $entityPerson->save();
        }
    }

    public function failed(Exception $e = null)
    {
        Log::error($e->getMessage() . PHP_EOL, [
            'e' => $e
        ]);
    }
}
