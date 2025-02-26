<?php

namespace App\Console\Commands\AmoCrm;

use App\Models\Import;
use App\Source\AmoCrm\AmoCrmSource;
use App\Source\AmoCrm\Dto\CreateContactDto;
use App\Source\AmoCrm\Dto\CreateLeadDto;
use App\Source\AmoCrm\Dto\CreateNoteDto;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

/**
 * Class LeadSync
 *
 * @package App\Console\Commands\AmoCrm
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class BpGrRuImport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bp-gr-ru-import';
    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Импорт клиентов с https://bp-gr.ru/';

    private const IDS = [
        '1mrUa1Fs_QDIizuO3ndqtJKLwVQpXb_awxaKrytcUDy8',
        '1DH0VDuTI0FBLRCUKvivdFD9RxrJU1VnEWa-O6XmY2Ok',
    ];
    private const SOURCE = 'bp-gr.ru';

    // Статус: неразобранные клиенты
    private const STATUS_ID = 61223742;

    // База: лиды
    private const PIPELINE_ID = 7350194;

    // Пользователь: Площадка ДС
    private const USER_ID = 1447486;

    // Тэг: ВЭД
    private const TAG_ID = 229161;

    // Дополнительное поле: примечание
    private const FIELD_ID = 976663;

    // Дополнительное поле: примечание
    private const CONTACT_FIELD_ID = 213265;

    private AmoCrmSource $source;

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        foreach (self::IDS as $id) {
            $url = "https://docs.google.com/spreadsheets/d/$id/export?format=csv&gid=0";
            Log::channel('bp-gr-ru-import')->info(PHP_EOL . "Проверяем таблицу: $url");
            $csv = file_get_contents($url);
            $items = array_map('str_getcsv', explode("\r\n", $csv));
            $this->source = new AmoCrmSource();
            foreach ($items as $item) {
                $this->createLead($item);
            }
        }
    }

    /**
     * @param $item
     *
     * @return void
     */
    private function createLead($item): void
    {
        $id = $item[1] ?? null;
        $phone = $item[2] ?? null;

        if (empty($id) || empty($phone)) {
            return;
        }

        if (Import::where('source', self::SOURCE)->where('value', $id)->first()) {
            return;
        }

        $contact = new CreateContactDto();
        $contact->name = $phone;
        $contact->responsible_user_id = self::USER_ID;
        $contact->custom_fields_values[] = [
            "field_id" => self::CONTACT_FIELD_ID,
            "values" => [["value" => $phone]]
        ];
        $contactId = $this->source->addContact($contact);
        if (!$contactId) {
            Log::channel('bp-gr-ru-import')->error('Ошибка в ходе экспорта данных в AMO CRM [addContact]: не удалось создать контакт' . PHP_EOL, [
                'contact' => $contact,
            ]);
            return;
        }

        $lead = new CreateLeadDto();
        $lead->name = 'Запрос на ВЭД №' . $id;
        $lead->price = 0;
        $lead->status_id = self::STATUS_ID;
        $lead->pipeline_id = self::PIPELINE_ID;
        $lead->responsible_user_id = self::USER_ID;
        $lead->embedded['tags'] = [['id' => self::TAG_ID]];
        $lead->embedded['contacts'] = [['id' => $contactId]];
        $lead->custom_fields_values[] = ["field_id" => self::FIELD_ID, "values" => [["value" => $phone]]];
        $result = $this->source->addLead($lead);
        $leadId = $result ? ($result->_embedded->leads[0]->id ?? null) : null;
        if (!$leadId) {
            Log::channel('bp-gr-ru-import')->error('Ошибка в ходе экспорта данных в AMO CRM [addLead]: не удалось создать лид' . PHP_EOL, [
                'lead' => $lead,
                'result' => $result,
            ]);
        }

        $note = new CreateNoteDto();
        $note->entity_id = $leadId;
        $note->responsible_user_id = self::USER_ID;
        $note->params = [
            'text' => "Запрос ВЭД №{$id}:" . PHP_EOL
                . 'Номер телефона: ' . $phone
                . (!empty($item[0] ?? null) ? (PHP_EOL . 'Время и дата: ' . Carbon::parse($item[0])->format('d.m.Y H:i')) : '')
                . (!empty($item[5] ?? null) ? (PHP_EOL . 'Источник: ' . $item[5]) : '')
        ];
        $this->source->addNote($note);

        Log::channel('bp-gr-ru-import')->error('Экспорта данных в AMO CRM [addLead]' . PHP_EOL, [
            'lead' => $lead,
            'result' => $result,
        ]);
        Import::create([
            'source' => self::SOURCE,
            'value' => $id,
        ]);
    }
}
