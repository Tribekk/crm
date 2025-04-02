<?php

namespace App\Jobs\EntityFullData;

use App\Http\Dto\Entity\EntityDirectorDto;
use App\Http\Dto\Entity\EntityFounderDto;
use App\Models\Entity\Entity;
use App\Models\Entity\EntityDirector;
use App\Models\Entity\EntityFounder;
use App\Repository\Entity\EntityDirectorRepository;
use App\Repository\Entity\EntityFounderRepository;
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
        Log::debug("Насыщение ИНН {$this->entity->inn} ОГРН {$this->entity->ogrn}");
        try {
            $source = new BrokerSource();
            if (!$this->entity->broker_id) {
                $response = $this->entity->ogrn
                    ? $source->findCompany($this->entity->inn, $this->entity->ogrn)
                    : $source->findCompany($this->entity->inn);
                if (empty($response) || empty($response->data ?? null)) {
                    Log::debug("Загрузка данных по компании ИНН {$this->entity->inn} ОГРН {$this->entity->ogrn}: не удалось получить данные");
                    return;
                }
                $data = $response->data[0];
                $this->entity->broker_id = $data->id ?? null;
                Log::debug("Поиск компании ИНН {$this->entity->inn} ОГРН {$this->entity->ogrn}: компания найдена");
            }
            $this->update();
            $this->director();
            $this->founders();
        } catch (Throwable $e) {
            Log::error($e->getMessage() . PHP_EOL, [
                'e' => $e
            ]);
        }
    }

    /**
     * @return void
     * @throws Exception
     */
    private function update(): void
    {
        $source = new BrokerSource();

        $response = $source->getCompany($this->entity->broker_id);
        if (empty($response) || empty($response->data ?? null)) {
            Log::debug("Загрузка данных по компании ID {$this->entity->broker_id}: не удалось получить данные");
            return;
        }

        $data = $response->data;
        $this->entity->status = $data->status ?? null;
        $this->entity->egrul_status_name = $data->egrul_status_name ?? null;
        $this->entity->date_end = $data->date_end ?? null;
        $this->entity->short_name = $data->short_name ?? $data->full_name ?? null;
        $this->entity->full_name = $this->entity->full_name ?? $data->full_name ?? $data->short_name ?? null;
        $this->entity->kpp = $data->kpp ?? null;
        if (empty($this->entity->address)) {
            $this->entity->address = $data->address->str ?? null;
        }
        if (empty($this->entity->registration_date)) {
            $this->entity->registration_date = $data->date_reg ?? null;
        }
        $this->entity->legal_form = $data->okopf_name ?? null;
        $this->entity->okpo = $data->okpo ?? null;
        $this->entity->okato = $data->okato ?? null;
        $this->entity->okopf = $data->okopf ?? null;
        $this->entity->oktmo = $data->oktmo ?? null;
        $this->entity->okved = $data->okved->code ?? null;
        $this->entity->okved_description = $data->okved->description ?? null;
        $this->entity->region_code = $data->region_code ?? null;
        $this->entity->save();

        Log::debug("Загрузка данных по компании ИНН {$this->entity->inn} ОГРН {$this->entity->ogrn}: данные получены");
    }

    /**
     * @return void
     * @throws Exception
     */
    private function director(): void
    {
        $source = new BrokerSource();

        $response = $source->getCompanyDirectors($this->entity->broker_id);
        if (empty($response) || empty($response->data ?? null)) {
            Log::debug("Загрузка данных по компании ИНН {$this->entity->inn} ОГРН {$this->entity->ogrn}: не удалось получить данные о директоре");
            return;
        }

        $data = $response->data[0];
        if ($data->type !== 'PERSON' || empty($data->person ?? null)) {
            return;
        }

        $director = $this->entity->director ?? new EntityDirector();

        $dto = new EntityDirectorDto();
        $dto->firstName = $director->person->first_name ?? $data->person->first_name ?? null;
        $dto->lastName = $director->person->last_name ?? $data->person->last_name ?? null;
        $dto->middleName = $director->person->middle_name ?? $data->person->middle_name ?? null;
        $dto->inn = $director->person->inn ?? $data->person->inn ?? null;
        $dto->position = $director->position ?? $data->position ?? null;
        $dto->powerDocument = $director->power_document ?? null;
        (new EntityDirectorRepository())->updateOrCreate($this->entity, $dto);
    }

    /**
     * @return void
     */
    private function founders(): void
    {
        $source = new BrokerSource();

        try {
            $response = $source->getCompanyFounders($this->entity->broker_id);
        } catch (Exception $exception) {
            Log::debug("Загрузка данных по компании ИНН {$this->entity->inn} ОГРН {$this->entity->ogrn}: не удалось получить данные об учредителях");
            return;
        }
        if (empty($response) || empty($response->data ?? null)) {
            Log::debug("Загрузка данных по компании ИНН {$this->entity->inn} ОГРН {$this->entity->ogrn}: не удалось получить данные об учредителях");
            return;
        }
        foreach ($response->data as $data) {
            if ($data->type !== 'PERSON' || !($data->person ?? null) || !($data->person->inn ?? null)) {
                continue;
            }
            if ($data->status !== 'ACTUAL') {
                continue;
            }

            /** @var EntityFounder $founder */
            $founder = $this->entity->founders->first(function (EntityFounder $entityFounder) use ($data) {
                return $entityFounder->person->inn === $data->person->inn;
            });

            /** Учредитель был удален */
            if ($founder->is_deleted ?? false) {
                continue;
            }

            $dto = new EntityFounderDto();
            $dto->country = $founder->person->citizenship ?? $data->person->country ?? null;
            $dto->firstName = $founder->person->first_name ?? $data->person->first_name ?? null;
            $dto->lastName = $founder->person->last_name ?? $data->person->last_name ?? null;
            $dto->middleName = $founder->person->middle_name ?? $data->person->middle_name ?? null;
            $dto->inn = $founder->person->inn ?? $data->person->inn;
            $dto->share = $founder->share ?? $data->share_percent ?? null;
            $dto->documentSeries = $founder->person->document_series ?? null;
            $dto->documentCode = $founder->person->document_code ?? null;
            $dto->documentNumber = $founder->person->document_number ?? null;
            $dto->documentIssued = $founder->person->document_issued ?? null;
            $dto->documentDate = $founder->person->document_date ?? null;

            (new EntityFounderRepository())->updateOrCreate($this->entity, $dto);
        }
    }

    public function failed(Exception $e = null)
    {
        Log::error($e->getMessage() . PHP_EOL, [
            'e' => $e
        ]);
    }
}
