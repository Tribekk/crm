<?php

declare(strict_types=1);

namespace App\Models\Traits;

use Throwable;

/**
 * Trait ChangeModelTrait
 *
 * @package App\Models\Traits
 */
trait ChangeModelTrait
{
    /**
     * @return array[]
     */
    public function getChangesLogs(): array
    {
        $old = $new = [];
        $dirty = $this->getDirty();
        foreach ($dirty as $key => $val) {
            if (isset($this->ignoreAcvity) && in_array($key, $this->ignoreAcvity, true)) {
                continue;
            }

            try {
                $old[$key] = $this->getOriginal($key);
            } catch (Throwable $e) {
                # Целенапраленно никак не обрабатываем исключение.
                # getOriginal может выстреливать, если для поля есть Enum cast класс, который не имеет в списке значений null
                $old[$key] = null;
            }
            $new[$key] = $val;
        }
        return [
            'old' => $old,
            'attributes' => $new,
        ];
    }
}
