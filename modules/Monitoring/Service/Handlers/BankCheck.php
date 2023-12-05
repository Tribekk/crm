<?php

namespace Modules\Monitoring\Service\Handlers;

use App\Models\BankConfig;
use Illuminate\Support\Facades\Http;
use function \count;

/**
 * Class CheckDbState
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class BankCheck
{
    public static function handle()
    {
        $warnings = [];
        $banks = BankConfig::enabled()->get();
        
        $items = [];
        /** @var BankConfig $bank */
        $error = false;
        foreach ($banks as $bank) {
            $item = [
                'title' => $bank->bank_slug,
                'status' => ServiceStateEnum::STATUS_OK,
            ];
            try {
                $request = Http::timeout(2)
                    ->retry(2, 100, null, false)
                    ->get($bank->host, ['exceptions' => false, 'http_errors' => false]);
                
                if (!$request->successful()) {
                    $error = true;
                    $item['status'] = ServiceStateEnum::STATUS_ERROR;
                    $item['description'] = 'Банк ' . $bank->bank_slug . ' не ответил';
                }
            } catch (\Exception $exception) {
                $error = true;
                $item['status'] = ServiceStateEnum::STATUS_ERROR;
                $item['description'] = 'Банк ' . $bank->bank_slug . ' не ответил';
            }
            $items[] = $item;
        }
        
        return [
            'title' => 'Банки партнеры',
            'status' => $error ? ServiceStateEnum::STATUS_ERROR : ServiceStateEnum::STATUS_OK,
            'items' => $items,
        ];
    }
    
}
