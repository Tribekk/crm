<?php

namespace App\Models\Bids;

use App\Models\Casts\CastJsonArray;
use App\Models\Casts\PostScoringResult\CastScoringErrors;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use stdClass;

/**
 * @property int    $id
 * @property int    $bid_id            Номер заявки
 * @property string $bank_slug         Банк, в котором проводили постскоринг
 * @property array  $validation_errors Ошибки валидации, возникшие в процессе постскоринга. С указанием конкретных полей, для подсветки в анкете
 *                                    e.g. ['bid.principal.beneficiaries.159.document_date' => ['Недопустимая дата'], 'bid.principal.director.document_date' => ['Поле обязательно для заполнения']]
 * @property array  $scoring_errors    Ошибки постсткоринга. Одномерный массив
 *                                 e.g. ['Отрицательная величина чистых активов за последний завершенный год (строка 1300 балансов)']
 *
 */
class PostScoringResult extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'validation_errors' => CastJsonArray::class,
        'scoring_errors' => CastScoringErrors::class,
    ];

    /**
     * @return $this
     */
    public function reset(): self
    {
        $this->validation_errors = new stdClass();
        $this->scoring_errors = [];

        return $this;
    }
}
