<?php

declare(strict_types=1);

namespace App\Http\Resources\LogActivityUser;

use App\Enums\BankSlugEnum;
use App\Enums\BidStatusTitleEnum;
use App\Models\Bids\Bid;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class LogActivityUserResources
 *
 * Лог подачи
 *
 * @mixin \App\Models\Bid
 *
 * @package App\Http\Resources
 * @author  yzen.dev
 */
class LogActivityUserResources extends JsonResource
{
    /**
     * @param Request $request
     *
     * @return array
     */
    public function toArray($request): array
    {
        $subjectTypeTitle = $this['subject_type'];
        if ($this['subject_type'] === 'App\Models\AgentUser') {
            $subjectTypeTitle = 'Агент';
        }
        if ($this['subject_type'] === 'App\Models\AgentRate') {
            $subjectTypeTitle = 'Сетка вознаграждений';
        }
        if ($this['subject_type'] === 'App\Models\User') {
            $subjectTypeTitle = 'Пользователь';
        }
        if ($this['subject_type'] === 'App\Models\Bid') {
            $subjectTypeTitle = 'Заявка';
        }
        $properties = [];
        if (isset($this['properties']['attributes'])) {
            foreach ($this['properties']['attributes'] as $key => $attribute) {
                $tranKey = 'activity.' . $this['subject_type'] . '.' . $key;
                $oldValue = null;
                if (isset($this['properties']['old'])) {
                    $oldValue = $this->getValue($key, $this['properties']['old'][$key], $this['subject_type']) ?? null;
                }
                $properties [] = [
                    'title' => trans($tranKey) !== $tranKey ? trans($tranKey) : $key,
                    'field' => $key,
                    'oldValue' => $oldValue,
                    'newValue' => $this->getValue($key, $attribute, $this['subject_type']),
                ];
            }
        }
        //trans()
        return [
            'batchUuid' => $this['batch_uuid'],
            'causer' => $this['causer'],
            'causerId' => $this['causer_id'],
            'causerType' => $this['causer_type'],
            'createdAt' => $this['created_at'],
            'description' => $this['description'],
            'event' => $this['event'],
            'id' => $this['id'],
            'ip' => $this['ip'],
            'properties' => $properties,
            'subjectId' => $this['subject_id'],
            'subjectType' => $this['subject_type'],
            'subjectTypeTitle' => $subjectTypeTitle,
        ];
    }

    /**
     * Получить нормализованное значение
     *
     * @param string       $key   Ключ атрибута
     * @param mixed        $value Значение
     * @param class-string $class Класс
     *
     * @return string
     */
    public function getValue($key, mixed $value, ?string $class): string
    {
        if ($class === Bid::class) {
            if ($key === 'status') {
                return BidStatusTitleEnum::STATUS_MAP[$value] ?? '-';
            }
            if ($key === 'bank_slug') {
                return BankSlugEnum::from($value)->getTitle() ?? '-';
            }
        }

        if (is_bool($value)) {
            return $value ? 'Да' : 'Нет';
        }
        if (is_null($value)) {
            return '-';
        }
        if (is_array($value)) {
            return json_encode($value);
        }
        return (string)$value;
    }

}
