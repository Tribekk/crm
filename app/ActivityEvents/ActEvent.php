<?php

declare(strict_types=1);

namespace App\ActivityEvents;

use App\Models\Act;
use Illuminate\Support\Facades\Auth;
use Illuminate\Contracts\Auth\Authenticatable;

/**
 * Class AgentActEvent
 *
 * @package App\ActivityEvents
 */
class ActEvent
{
    /**
     * @param mixed $data
     */
    public static function generateAllEvent(mixed $data): void
    {
        activity()
            ->causedBy(Auth::user())
            ->withProperties($data)
            ->event('generate-acts')
            ->log('Генерация актов');
    }

    /**
     * @param mixed $data
     */
    public static function hideMonthEvent(mixed $data): void
    {
        activity()
            ->causedBy(Auth::user())
            ->withProperties($data)
            ->event('hide-month-acts')
            ->log('Скрытие актов');
    }

    /**
     * @param Act $act
     * @param Authenticatable $user
     *
     * @return void
     */
    public static function generatePaymentInvoiceEvent(Act $act, Authenticatable $user): void
    {
        activity()
            ->causedBy($user)
            ->performedOn($act)
            ->withProperties(['attributes' => ['sum' => $act->sum, 'count' => $act->count, 'commission' => $act->commission]])
            ->event('refresh-payment-invoice')
            ->log('Генерация счета');
    }

    /**
     * @param \App\Models\Act                       $act
     * @param \Illuminate\Contracts\Auth\Authenticatable $user
     *
     * @return void
     */
    public static function generateInvoiceEvent(Act $act, Authenticatable $user): void
    {
        activity()
            ->causedBy($user)
            ->performedOn($act)
            ->withProperties(['attributes' => ['sum' => $act->sum, 'count' => $act->count, 'commission' => $act->commission]])
            ->event('refresh-payment-invoice')
            ->log('Генерация счета-фактуры');
    }

    /**
     * @param \App\Models\Act                       $act
     * @param \Illuminate\Contracts\Auth\Authenticatable $user
     *
     * @return void
     */
    public static function uploadInvoiceEvent(Act $act, Authenticatable $user): void
    {
        activity()
            ->causedBy($user)
            ->performedOn($act)
            ->event('upload-invoice')
            ->log('Загрузка счета-фактуры');
    }

    /**
     * @param \App\Models\Act                       $act
     * @param \Illuminate\Contracts\Auth\Authenticatable $user
     *
     * @return void
     */
    public static function uploadPaymentInvoiceEvent(Act $act, Authenticatable $user): void
    {
        activity()
            ->causedBy($user)
            ->performedOn($act)
            ->event('upload-payment-invoice')
            ->log('Загрузка счета');
    }

}
