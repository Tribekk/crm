<?php

namespace App\Jobs\EntityFullData;

use App\Models\Entity\Entity;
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
            if (!$this->entity->broker_id) {
                $response = $this->entity->ogrn
                    ? $source->findCompany($this->entity->inn, $this->entity->ogrn)
                    : $source->findCompany($this->entity->inn);
                if (empty($response) || empty($response->data ?? null)) {
                    return;
                }
                $data = $response->data[0];
                $this->entity->broker_id = $data->id ?? null;
                Log::debug("Поиск компании ИНН {$this->entity->inn} ОГРН {$this->entity->ogrn}: компания найдена");
            }
            $this->update();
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
    }

    public function failed(Exception $e = null)
    {
        Log::error($e->getMessage() . PHP_EOL, [
            'e' => $e
        ]);
    }
}
