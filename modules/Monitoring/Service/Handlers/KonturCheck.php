<?php

namespace Modules\Monitoring\Service\Handlers;

use App\Source\Kontur\KonturSource;
use function \count;

/**
 * Class CheckKonturState
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class KonturCheck
{
    public static function handle()
    {
        $data = KonturSource::getStat();
        if (empty($data->stat)) {
            return [
                'title' => 'Контур',
                'status' => ServiceStateEnum::STATUS_ERROR,
            ];
        }
        $checkMethods = [
            'api3/sites',
            'api3/licences',
            'api3/companyAffiliates/analytics',
            'api3/companyAffiliates/egrDetails',
            'api3/companyAffiliates/req',
        ];
        
        
        $items = [];
        $error = false;
        foreach ($data->stat as $method) {
            if (!in_array($method->methodName, $checkMethods)) {
                continue;
            }
            $percent = 100 - (1 - $method->spent / $method->limit) * 100;
            
            $item = [
                'title' => $method->methodName,
                'status' => ServiceStateEnum::STATUS_OK,
                'description' => 'использовано ' . round($percent) . ' % ; Доступно' . $method->spent . ' из ' . $method->limit,
            ];
            
            if ($percent > 90) {
                $error = true;
                $item['status'] = ServiceStateEnum::STATUS_ERROR;
            }
            $items[] = $item;
        }
        
        return [
            'title' => 'Контур',
            'status' => $error ? ServiceStateEnum::STATUS_ERROR : ServiceStateEnum::STATUS_OK,
            'items' => $items,
        ];
    }
}
