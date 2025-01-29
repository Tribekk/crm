<?php

namespace App\Models\Entity;

use Eloquent;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class FinancialData
 *
 * @mixin Eloquent
 *
 * @property int    $entity_id ID Принципала
 * @property int    $quarter   Квартал
 * @property int    $year      Год
 * @property string $source    Источник фин. данных
 *
 * @property float  $code_1100
 * @property float  $code_1110
 * @property float  $code_1120
 * @property float  $code_1130
 * @property float  $code_1140
 * @property float  $code_1150
 * @property float  $code_1160
 * @property float  $code_1170
 * @property float  $code_1180
 * @property float  $code_1190
 * @property float  $code_1200
 * @property float  $code_1210
 * @property float  $code_1220
 * @property float  $code_1230
 * @property float  $code_1240
 * @property float  $code_1250
 * @property float  $code_1260
 * @property float  $code_1300
 * @property float  $code_1310
 * @property float  $code_1320
 * @property float  $code_1340
 * @property float  $code_1350
 * @property float  $code_1360
 * @property float  $code_1370
 * @property float  $code_1400
 * @property float  $code_1410
 * @property float  $code_1420
 * @property float  $code_1430
 * @property float  $code_1450
 * @property float  $code_1500
 * @property float  $code_1510
 * @property float  $code_1520
 * @property float  $code_1530
 * @property float  $code_1540
 * @property float  $code_1550
 * @property float  $code_1600
 * @property float  $code_1700
 * @property float  $code_2100
 * @property float  $code_2110
 * @property float  $code_2120
 * @property float  $code_2200
 * @property float  $code_2210
 * @property float  $code_2220
 * @property float  $code_2300
 * @property float  $code_2310
 * @property float  $code_2320
 * @property float  $code_2330
 * @property float  $code_2340
 * @property float  $code_2350
 * @property float  $code_2400
 * @property float  $code_2410
 * @property float  $code_2411
 * @property float  $code_2412
 * @property float  $code_2430
 * @property float  $code_2450
 * @property float  $code_2460
 *
 * @property-read Entity $entity
 *
 * @package App\Models
 */
class FinancialData extends Model
{
    use HasFactory;

    protected $table = 'financial_datas';

    protected $fillable = [
        'entity_id',
        'quarter',
        'year',
        'source',

        //ВНЕОБОРОТНЫЕ АКТИВЫ
        'code_1110',
        'code_1120',
        'code_1130',
        'code_1140',
        'code_1150',
        'code_1160',
        'code_1170',
        'code_1180',
        'code_1190',
        'code_1100',

        // ОБОРОТНЫЕ АКТИВЫ
        'code_1210',
        'code_1220',
        'code_1230',
        'code_1240',
        'code_1250',
        'code_1260',
        'code_1200',
        'code_1600',

        // КАПИТАЛ И РЕЗЕРВЫ
        'code_1310',
        'code_1320',
        'code_1340',
        'code_1350',
        'code_1360',
        'code_1370',
        'code_1300',

        // ДОЛГОСРОЧНЫЕ ОБЯЗАТЕЛЬСТВА
        'code_1410',
        'code_1420',
        'code_1430',
        'code_1450',
        'code_1400',

        // КРАТКОСРОЧНЫЕ ОБЯЗАТЕЛЬСТВА
        'code_1510',
        'code_1520',
        'code_1530',
        'code_1540',
        'code_1550',
        'code_1500',
        'code_1700',

        // ОТЧЕТ О ФИНАНСОВЫХ РЕЗУЛЬТАТАХ
        'code_2110',
        'code_2120',
        'code_2100',
        'code_2210',
        'code_2220',
        'code_2200',
        'code_2310',
        'code_2320',
        'code_2330',
        'code_2340',
        'code_2350',
        'code_2300',
        'code_2410',
        'code_2411',
        'code_2421',
        'code_2412',
        'code_2430',
        'code_2450',
        'code_2460',
        'code_2400',
    ];

    protected $attributes = [
        //ВНЕОБОРОТНЫЕ АКТИВЫ
        'code_1110' => 0,
        'code_1120' => 0,
        'code_1130' => 0,
        'code_1140' => 0,
        'code_1150' => 0,
        'code_1160' => 0,
        'code_1170' => 0,
        'code_1180' => 0,
        'code_1190' => 0,
        'code_1100' => 0,

        // ОБОРОТНЫЕ АКТИВЫ
        'code_1210' => 0,
        'code_1220' => 0,
        'code_1230' => 0,
        'code_1240' => 0,
        'code_1250' => 0,
        'code_1260' => 0,
        'code_1200' => 0,
        'code_1600' => 0,

        // КАПИТАЛ И РЕЗЕРВЫ
        'code_1310' => 0,
        'code_1320' => 0,
        'code_1340' => 0,
        'code_1350' => 0,
        'code_1360' => 0,
        'code_1370' => 0,
        'code_1300' => 0,

        // ДОЛГОСРОЧНЫЕ ОБЯЗАТЕЛЬСТВА
        'code_1410' => 0,
        'code_1420' => 0,
        'code_1430' => 0,
        'code_1450' => 0,
        'code_1400' => 0,

        // КРАТКОСРОЧНЫЕ ОБЯЗАТЕЛЬСТВА
        'code_1510' => 0,
        'code_1520' => 0,
        'code_1530' => 0,
        'code_1540' => 0,
        'code_1550' => 0,
        'code_1500' => 0,
        'code_1700' => 0,

        // ОТЧЕТ О ФИНАНСОВЫХ РЕЗУЛЬТАТАХ
        'code_2110' => 0,
        'code_2120' => 0,
        'code_2100' => 0,
        'code_2210' => 0,
        'code_2220' => 0,
        'code_2200' => 0,
        'code_2310' => 0,
        'code_2320' => 0,
        'code_2330' => 0,
        'code_2340' => 0,
        'code_2350' => 0,
        'code_2300' => 0,
        'code_2410' => 0,
        'code_2411' => 0,
        'code_2412' => 0,
        'code_2421' => 0,
        'code_2430' => 0,
        'code_2450' => 0,
        'code_2460' => 0,
        'code_2400' => 0,
    ];

    protected $casts = [
        //ВНЕОБОРОТНЫЕ АКТИВЫ
        'code_1110' => 'float',
        'code_1120' => 'float',
        'code_1130' => 'float',
        'code_1140' => 'float',
        'code_1150' => 'float',
        'code_1160' => 'float',
        'code_1170' => 'float',
        'code_1180' => 'float',
        'code_1190' => 'float',
        'code_1100' => 'float',

        // ОБОРОТНЫЕ АКТИВЫ
        'code_1210' => 'float',
        'code_1220' => 'float',
        'code_1230' => 'float',
        'code_1240' => 'float',
        'code_1250' => 'float',
        'code_1260' => 'float',
        'code_1200' => 'float',
        'code_1600' => 'float',

        // КАПИТАЛ И РЕЗЕРВЫ
        'code_1310' => 'float',
        'code_1320' => 'float',
        'code_1340' => 'float',
        'code_1350' => 'float',
        'code_1360' => 'float',
        'code_1370' => 'float',
        'code_1300' => 'float',

        // ДОЛГОСРОЧНЫЕ ОБЯЗАТЕЛЬСТВА
        'code_1410' => 'float',
        'code_1420' => 'float',
        'code_1430' => 'float',
        'code_1450' => 'float',
        'code_1400' => 'float',

        // КРАТКОСРОЧНЫЕ ОБЯЗАТЕЛЬСТВА
        'code_1510' => 'float',
        'code_1520' => 'float',
        'code_1530' => 'float',
        'code_1540' => 'float',
        'code_1550' => 'float',
        'code_1500' => 'float',
        'code_1700' => 'float',

        // ОТЧЕТ О ФИНАНСОВЫХ РЕЗУЛЬТАТАХ
        'code_2110' => 'float',
        'code_2120' => 'float',
        'code_2100' => 'float',
        'code_2210' => 'float',
        'code_2220' => 'float',
        'code_2200' => 'float',
        'code_2310' => 'float',
        'code_2320' => 'float',
        'code_2330' => 'float',
        'code_2340' => 'float',
        'code_2350' => 'float',
        'code_2300' => 'float',
        'code_2410' => 'float',
        'code_2411' => 'float',
        'code_2412' => 'float',
        'code_2421' => 'float',
        'code_2430' => 'float',
        'code_2450' => 'float',
        'code_2460' => 'float',
        'code_2400' => 'float',
    ];

    /**
     * Получить значения для редактирования. (Некоторые поля отрицательные)
     *
     * @param string           $code
     * @param float|int|string $value
     *
     * @return float
     */
    public static function getCorrectValue(string $code, float|int|string $value): float
    {
        $negative = ['code_2120', 'code_2210', 'code_2220', 'code_2330', 'code_2350', 'code_2410'];

        $value = str_replace([' ', ',', '(', ')'], ['', '.', '', ''], $value);

        if (in_array($code, $negative) && (int)$value > 0) {
            $value = ('-' . abs($value));
        } elseif (in_array($code, $negative) and (int)$value < 0) {
            $value = (abs($value));
        }

        return (float)$value;
    }

    /**
     * @return BelongsTo
     */
    public function entity(): BelongsTo
    {
        return $this->belongsTo(Entity::class, 'entity_id');
    }
}
