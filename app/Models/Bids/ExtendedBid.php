<?php

namespace App\Models\Bids;

use App\Models\Casts\Bid\ExtendedBid\CastReleaseDocumentsRepresentationType;
use App\Models\Casts\CastJsonObject;
use App\Models\Casts\Common\CastAddress;
use App\Models\Casts\Entity\CastLegalRepresentativeType;
use App\Models\ModelNote;
use App\Models\Traits\ChangeModelTrait;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;
use Ramsey\Uuid\Uuid;

/**
 * Class ExtendedBid
 *
 * @property string                      $bid_id
 * @property float|int                   $exec_sum                        Требуемая сумма
 * @property float                       $start_price                     Начальная цена контракта
 * @property float|int                   $final_price                     Предложенная цена контракта
 * @property string                      $purchase                        Номер закупки
 * @property string|null                 $purchase_code                   Идентификационный код закупки (ИКЗ)
 * @property string|null                 $contract_location               Регион оказания услуг/выполнение работ в контракте
 * @property string|null                 $contract_region_code            Код Региона
 * @property string                      $object                          Объект закупки
 * @property bool                        $avans                           Наличие авансирования по гарантируемому контракту
 * @property float|null                  $avans_sum                       Сумма аванса
 * @property bool                        $is_closed                       Закрытый конкурс
 * @property bool|null                   $exists_in_external_source       Есть информация о закупке во внешнем источнике
 * @property bool|null                   $one_supplier                    Единственный поставщик (без размещения)
 * @property bool|null                   $without_placement               Без размещения
 * @property bool|null                   $is_oversupply                   Является переобеспечением
 * @property string|null                 $okpd_2                          ОКПД-2
 * @property bool|null                   $is_private_auction              Публиковать в закрытом реестре
 * @property Carbon|null                 $approved_winner_document_date   Дата документа утвердившего победителя
 * @property string|null                 $approved_winner_document_number № документа утвердившего победителя
 * @property Carbon|null                 $desired_issue_date              Желаемая дата выдачи
 * @property bool|null                   $p_505                           Признак 505 ПП
 * @property bool|null                   $warranty_extension              Продление гарантии
 * @property string                      $release_date                    Дата выдачи гарантии. Дата и время получения заявкой статуса 7(STATUS_RELEASED)
 * @property string                      $bidding_date                    Дата проведения торгов
 * @property bool                        $payment_received                Оплата поступила
 * @property bool                        $is_no_doubt_write_off           Бесспорное списание
 * @property bool                        $is_beneficiary_form             БГ по форме Бенефициара
 * @property bool                        $has_warranty_commitments        Наличие гарантийных обязательств
 * @property Carbon|null                 $auction_date                    Дата проведения аукциона в электронной форме
 * @property bool                        $submission_end_date             Дата окончания срока подачи заявок на участие в электронном аукционе
 * @property bool                        $alleged_date_issue              Предполагаемая дата выдачи
 * @property string|null                 $leasing_object                  Предмет лизинга
 * @property string|null                 $leasing_purpose                 Цель приобретения лизинга
 * @property float|null                  $proposed_price                  Сумма контракта
 * @property string|null                 $contract_reg_num                Номер контракта по закупке
 * @property Carbon|null                 $contract_date                   Дата заключения контракта по закупке
 * @property string|null                 $purchase_date_publish           Дата публикации закупки
 * @property string|null                 $provider_ident_type             Способ определения поставщика
 * @property object                      $contract_payments               Платежи по контракту (КИК)
 * @property boolean                     $is_big_deal                     Является ли сделка крупной
 * @property string                      $agent_comment                   Комментарий агента к заявке
 * @property string                      $bank_comment                    Комментарий банка к заявке (при отказе, возврате на доработку и тд)
 * @property string                      $previous_banks                  Банки, в которых ранее рассматривалась заявка
 * @property string                      $previous_reject_reasons         Причины отказов (Анкетное поле)
 * @property bool                        $is_ready_to_pay_second_bill     Готовы оплатить "второй счет"
 * @property bool                        $consent_received                Клиентом дано согласие на обработку ПДн
 * @property string|null                 $platform_name                   Название площадки, на которой проводилась закупка
 * @property string|null                 $deadline_date                   Дедлайн
 * @property-read Collection|ModelNote[] $notes                           Заметки
 *
 * @property-read Bid                    $bid
 *
 * @package App\Models
 */
class ExtendedBid extends Model
{
    use HasUuids, HasFactory, ChangeModelTrait;

    public $casts = [
        'final_price' => 'float',
        'start_price' => 'float',
        'proposed_price' => 'float',
        'exec_sum' => 'float',
        'avans' => 'boolean',
        'is_closed' => 'boolean',
        'auction_date' => 'date',
        'approved_winner_document_date' => 'date',
        'submission_end_date' => 'date',
        'alleged_date_issue' => 'date',
        'contract_payments' => CastJsonObject::class,
        'contract_date' => 'date',
        'purchase_date_publish' => 'date',
        'desired_issue_date' => 'date',
        'avans_sum' => 'float',
        'consent_received' => 'boolean',
        'bidding_date' => 'date',
        'release_documents_representation_type' => CastReleaseDocumentsRepresentationType::class,
        'legal_representative_type' => CastLegalRepresentativeType::class,
        'representative_employer_address' => CastAddress::class,
        'deadline_date' => 'date',
    ];
    public $timestamps = false;
    protected $guarded = ['id'];

    /**
     * Заявка
     *
     * @return BelongsTo|Bid
     */
    public function bid()
    {
        return $this->belongsTo(Bid::class);
    }

    /**
     * Generate a new UUID for the model.
     */
    public function newUniqueId(): string
    {
        return Uuid::uuid7()->toString();
    }

    /**
     * Get the columns that should receive a unique identifier.
     *
     * @return array<int, string>
     */
    public function uniqueIds(): array
    {
        return ['id'];
    }
}
