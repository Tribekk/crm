<?php

namespace Modules\Monitoring\Service\Handlers;

/**
 * Class DiskMemoryCheck
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class DiskMemoryCheck
{
    public static function handle($minPercent = 90)
    {
        $percentage = self::getDiskUsagePercentage();
        $diskAvailable = self::getDiskAvailable();
        
        if ($percentage >= $minPercent) {
            return [
                'title' => 'Диск',
                'status' => ServiceStateEnum::STATUS_ERROR,
                'description' => 'Дисковое пространство заполнено на ' . $percentage . '% - доступно ' . $diskAvailable,
            ];
        }
        
        return [
            'title' => 'Диск',
            'status' => ServiceStateEnum::STATUS_OK,
            'description' => $percentage . '%, доступно' . $diskAvailable,
        ];
    }
    
    /**
     * @return int
     */
    protected static function getDiskUsagePercentage(): int
    {
        $result = exec('df -H .');
        preg_match('/(\d?\d?\d)%/', $result, $reg);
        return (int)$reg[1];
    }
    
    protected static function getDiskAvailable(): ?string
    {
        $result = exec('df -H .');
        $result = preg_split('/\s+/', $result);
        if (isset($result[3])) {
            return $result[3];
        }
        return null;
    }
}
