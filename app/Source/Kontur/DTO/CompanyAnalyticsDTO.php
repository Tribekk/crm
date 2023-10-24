<?php

declare(strict_types=1);

namespace App\Source\Kontur\DTO;

use App\Enums\MSPEnum;
use App\Helpers\Helper;
use Illuminate\Support\Collection;

class CompanyAnalyticsDTO
{
    /** @var string ИНН */
    public string $inn;
    
    /** @var string ОГРН */
    public string $ogrn;
    
    /** @var \App\Enums\MSPEnum Категория МСП */
    public MSPEnum $category;
    
    /** @var \Illuminate\Support\Collection Аналтика */
    public Collection $analytics;
    
    /**
     * Привести к классу CompanyAnalyticsDTO
     *
     * @param $args
     *
     * @return void
     */
    public function transform($args): void
    {
        $this->inn = $args->inn;
        $this->ogrn = $args->ogrn;
        $this->analytics = isset($args->analytics) ? collect($args->analytics) : new Collection();
        $this->category = self::getCategory($this);
    }
    
    /**
     * Является ли организация ИП?
     *
     * @return bool
     */
    public function isIP(): bool
    {
        return Helper::isIP($this->inn);
    }
    
    /**
     * Исп. пр-ва. Количество найденных исполнительных производств в отношении организаций со схожими реквизитами (за 12 последних месяцев)
     *
     * @return int
     */
    public function q1001(): int
    {
        if (!$this->analytics->has('q1001')) {
            return 0;
        }
        return ($this->analytics['q1001'] ?? 0);
    }
    
    /**
     * Исп. пр-ва. Количество найденных исполнительных производств в отношении организаций со схожими реквизитами (всего)
     *
     * @return int
     */
    public function q1002(): int
    {
        if (!$this->analytics->has('q1002')) {
            return 0;
        }
        return ($this->analytics['q1002'] ?? 0);
    }
    
    /**
     * Арбитраж. Дела в качестве ответчика. Оценка количества дел за 3 года
     *
     * @return int
     */
    public function q2002(): int
    {
        if (!$this->analytics->has('q2002')) {
            return 0;
        }
        return ($this->analytics['q2002'] ?? 0);
    }
    
    /**
     * Арбитраж. Дела в качестве ответчика. Оценка количества дел в процессе рассмотрения (за 12 месяцев)
     *
     * @return int
     */
    public function q2019(): int
    {
        if (!$this->analytics->has('q2019')) {
            return 0;
        }
        return ($this->analytics['q2019'] ?? 0);
    }
    
    /**
     * Арбитраж. Дела в качестве истца. Оценка количества дел в процессе рассмотрения (за 3 года)
     *
     * @return int
     */
    public function q2024(): int
    {
        if (!$this->analytics->has('q2024')) {
            return 0;
        }
        return ($this->analytics['q2024'] ?? 0);
    }
    
    /**
     * Арбитраж. Дела в качестве ответчика, которые связаны с проведением процедуры банкротства. Оценка количества дел в процессе рассмотрения
     *
     * @return int
     */
    public function q2041(): int
    {
        if (!$this->analytics->has('q2041')) {
            return 0;
        }
        return ($this->analytics['q2041'] ?? 0);
    }
    
    /**
     * Адреса массовой регистрации
     *
     * @return bool
     */
    public function q7007(): bool
    {
        if (!$this->analytics->has('q7007')) {
            return false;
        }
        return ($this->analytics['q7007'] ?? 0) > 1;
    }
    
    /**
     * Юр. признаки. Количество не ликвидированных юридических лиц, в которых в качестве
     * действующего руководителя упомянут действующий руководитель текущей организации
     * (с учетом ИННФЛ, если известен)
     *
     * @return int
     */
    public function q7018(): int
    {
        if (!$this->analytics->has('q7018')) {
            return 0;
        }
        return ($this->analytics['q7018'] ?? 0);
    }
    
    /**
     * Юр. признаки. Количество не ликвидированных юридических лиц, в которых в качестве
     * действующего руководителя упомянут действующий руководитель текущей организации
     * (с учетом только ФИО)
     *
     * @return int
     */
    public function q7019(): int
    {
        if (!$this->analytics->has('q7019')) {
            return 0;
        }
        return ($this->analytics['q7019'] ?? 0);
    }
    
    /**
     * Среднесписочная численность работников
     *
     * @return null|int
     */
    public function q7022(): ?int
    {
        return $this->analytics['q7022'] ?? null;
    }
    
    /**
     * Юр. признаки. Число арбитражных дел о банкротстве в качестве ответчика
     * (наличие дела о банкротстве может не свидетельствовать о начале процедуры банкротства)
     *
     * @return null|int
     */
    public function q7026(): ?int
    {
        if (!$this->analytics->has('q7026')) {
            return 0;
        }
        return ($this->analytics['q7026'] ?? 0);
    }
    
    /**
     *  У организации со схожими реквизитами были найдены исполнительные производства, предметом которых является заработная плата
     *
     * @return bool
     */
    public function m1003(): bool
    {
        if (!$this->analytics->has('m1003')) {
            return false;
        }
        return ($this->analytics['m1003'] ?? false) === true;
    }
    
    /**
     *  Исп. пр-ва. У организации со схожими реквизитами были найдены исполнительные производства, предметом которых является наложение ареста
     *
     * @return bool
     */
    public function m1004(): bool
    {
        if (!$this->analytics->has('m1004')) {
            return false;
        }
        return ($this->analytics['m1004'] ?? false) === true;
    }
    
    /**
     * Клиент в списке юридических лиц, в состав исполнительных органов которых входят дисквалифицированные лица, отсутствует
     *
     * @return bool
     */
    public function m5001(): bool
    {
        if (!$this->analytics->has('m5001')) {
            return false;
        }
        return ($this->analytics['m5001'] ?? false) === true;
    }
    
    /**
     * В ЕГРЮЛ указан признак недостоверности сведений в отношении адреса
     *
     * @return bool
     */
    public function m5006(): bool
    {
        if (!$this->analytics->has('m5006')) {
            return false;
        }
        return ($this->analytics['m5006'] ?? false) === true;
    }
    
    /**
     * В ЕГРЮЛ указан признак недостоверности сведений в отношении руководителя или учредителей
     *
     * @return bool
     */
    public function m5007(): bool
    {
        if (!$this->analytics->has('m5007')) {
            return false;
        }
        return ($this->analytics['m5007'] ?? false) === true;
    }
    
    /**
     * Госконтракты. Организация была найдена в реестре недобросовестных поставщиков (ФАС, Федеральное Казначейство)
     *
     * @return bool
     */
    public function m4001(): bool
    {
        if (!$this->analytics->has('m4001')) {
            return false;
        }
        return ($this->analytics['m4001'] ?? false) === true;
    }
    
    /**
     * Организация была найдена в списке юридических лиц,
     * имеющих задолженность по уплате налогов более 1000 руб,
     * которая направлялась на взыскание судебному приставу-исполнителю (ФНС)
     *
     * @return bool
     */
    public function m5004(): bool
    {
        if (!$this->analytics->has('m5004')) {
            return false;
        }
        return ($this->analytics['m5004'] ?? false) === true;
    }
    
    /**
     * Особые реестры ФНС. Адрес организации был найден в списке "адресов массовой регистрации" (ФНС)
     *
     * @return bool
     */
    public function m5003(): bool
    {
        if (!$this->analytics->has('m5003')) {
            return false;
        }
        return $this->analytics['m5003'] ?? false;
    }
    
    /**
     * Организация не была найдена в списке юридических лиц, не представляющих налоговую отчетность более года (ФНС)
     *
     * @return bool
     */
    public function m5005(): bool
    {
        if (!$this->analytics->has('m5005')) {
            return false;
        }
        return ($this->analytics['m5005'] ?? false) === true;
    }
    
    /**
     * Клиент в реестре дисквалифицированных лиц, отсутствует
     *
     * @return bool
     */
    public function m5008(): bool
    {
        if (!$this->analytics->has('m5008')) {
            return false;
        }
        return ($this->analytics['m5008'] ?? false) === true;
    }
    
    /**
     * Юр. признаки. Наличие ограничений на операции по банковским счетам организации, установленных ФНС, по состоянию на дату,
     * когда в последний раз осуществлялась проверка на наличие ограничений на операции по банковским счетам организации, установленных ФНС
     *
     * @return bool
     */
    public function m7010(): bool
    {
        if (!$this->analytics->has('m7010')) {
            return false;
        }
        return ($this->analytics['m7010'] ?? false) === true;
    }
    
    /**
     * Юр. признаки. Обнаружены арбитражные дела о банкротстве за последние 3 месяца
     *
     * @return bool
     */
    public function m7013(): bool
    {
        if (!$this->analytics->has('m7013')) {
            return false;
        }
        return ($this->analytics['m7013'] ?? false) === true;
    }
    
    /**
     * Сообщения о банкротстве за последние 12 месяцев
     *
     * @return bool
     */
    public function m7014(): bool
    {
        if (!$this->analytics->has('m7014')) {
            return false;
        }
        return ($this->analytics['m7014'] ?? false) === true;
    }
    
    /**
     * Отсутствие задолженности
     *
     * @return bool
     */
    public function m7015(): bool
    {
        if (!$this->analytics->has('m7015')) {
            return false;
        }
        return ($this->analytics['m7015'] ?? false) === true;
    }
    
    /**
     * Наличие за последние 12 месяцев сообщений о банкротстве физлица, являющегося руководителем
     * (лицом с правом подписи без доверенности), учредителем, либо индивидуальным предпринимателем
     *
     * @return bool
     */
    public function m7022(): bool
    {
        if (!$this->analytics->has('m7022')) {
            return false;
        }
        return ($this->analytics['m7022'] ?? false) === true;
    }
    
    /**
     * Наличие за последние 12 месяцев сообщений о банкротстве физлица, являющегося руководителем
     * (лицом с правом подписи без доверенности), учредителем, либо индивидуальным предпринимателем
     *
     * @return bool
     */
    public function m7026(): bool
    {
        if (!$this->analytics->has('m7026')) {
            return false;
        }
        return ($this->analytics['m7026'] ?? false) === true;
    }
    
    /**
     * За последний месяц организация подавала заявления в ЕГРЮЛ, связанные с планируемой ликвидацией организации
     *
     * @return bool
     */
    public function m7037(): bool
    {
        if (!$this->analytics->has('m7037')) {
            return false;
        }
        return ($this->analytics['m7037'] ?? false) === true;
    }
    
    /**
     * Исп. пр-ва. Сумма (в рублях) найденных исполнительных производств
     * в отношении организаций со схожими реквизитами (всего)
     *
     * @return float
     */
    public function s1002(): float
    {
        if (!$this->analytics->has('s1002')) {
            return 0;
        }
        return ($this->analytics['s1002'] ?? 0);
    }
    
    /**
     * Исп. пр-ва. Сумма (в рублях) найденных исполнительных производств, предметом которых являются налоги и сборы,
     * в отношении организаций со схожими реквизитами (всего)
     *
     * @return float
     */
    public function s1007(): float
    {
        if (!$this->analytics->has('s1007')) {
            return 0;
        }
        return ($this->analytics['s1007'] ?? 0);
    }
    
    /**
     * Арбитраж. Дела в качестве ответчика. Оценка количества дел за 12 последних месяцев
     *
     * @return int
     */
    public function q2001(): int
    {
        if (!$this->analytics->has('q2001')) {
            return 0;
        }
        return ($this->analytics['q2001'] ?? 0);
    }
    
    /**
     * Арбитраж. Дела в качестве ответчика. Оценка исковой суммы за 3 последних года (в рублях)
     *
     * @return float
     */
    public function s2002(): float
    {
        if (!$this->analytics->has('s2002')) {
            return 0;
        }
        return ($this->analytics['s2002'] ?? 0);
    }
    
    /**
     * Наличие судебных разбирательств с кредитными организациями, в который организация выступает Ответчиком
     *
     * @return bool
     */
    public function q2032(): bool
    {
        if (!$this->analytics->has('q2032')) {
            return false;
        }
        return ($this->analytics['q2032'] ?? 0) > 0;
    }
    
    /**
     * Наличие судебных разбирательств, которые связаны с проведением процедуры банкротства
     *
     * @return bool
     */
    public function q2031(): bool
    {
        if (!$this->analytics->has('q2031')) {
            return false;
        }
        return ($this->analytics['q2031'] ?? 0) > 0;
    }
    
    /**
     * Банкротство
     *
     * @return bool
     */
    public function e7014(): bool
    {
        return $this->analytics->has('e7014')
            && $this->analytics['e7014'] !== 'Отказано в признании должника банкротом'
            && $this->analytics['e7014'] !== 'Производство по делу прекращено'
            && $this->analytics['e7014'] !== 'Не удалось определить стадию';
    }
    
    /**
     * Ключ аналитики есть и он не пустой
     *
     * @param string $key
     *
     * @return bool
     */
    public function hasKey(string $key): bool
    {
        return $this->analytics->has($key);
    }
    
    /**
     * Относится к субъекту МСП
     *
     * @return bool
     */
    public function isMsp(): bool
    {
        return !$this->category->equals(MSPEnum::TYPE_NONE());
    }
    
    /**
     * Категория бизнеса: микро, малый, или средний
     *
     * @param CompanyAnalyticsDTO $companyAnalytics
     *
     * @return MSPEnum
     */
    private static function getCategory(CompanyAnalyticsDTO $companyAnalytics): MSPEnum
    {
        if ($companyAnalytics->analytics->has('m7023')) {
            return MSPEnum::TYPE_MICRO();
        } elseif ($companyAnalytics->analytics->has('m7024')) {
            return MSPEnum::TYPE_MINI();
        } elseif ($companyAnalytics->analytics->has('m7025')) {
            return MSPEnum::TYPE_MIDDLE();
        }
        return MSPEnum::TYPE_NONE();
    }
    
    /**
     * @return array
     */
    public function toArray(): array
    {
        return (array)$this;
    }
    
}
