<?php


use Carbon\Carbon;
use App\Models\User;
use App\Helpers\LocationByIp\LocationByIp;
use Modules\Telegram\Logger\TelegramLogger;
use App\Service\HttpUserAgent\Facades\HttpUserAgent;
use const PHP_EOL;

/**
 * Class NewAgentTgTemplate
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class NewAgentTgTemplate
{
    public static function handle(User $user)
    {
        if (!app()->environment('production') || !$user->isAgent()) {
            return;
        }

        $message = '🔔 *Новый агент*';
        $message .= PHP_EOL;
        $message .= PHP_EOL . '🆔 ID: *' . $user->id . '*';
        $message .= PHP_EOL . '👤 ФИО: *' . $user->fio . '*';
        $message .= PHP_EOL . '📃 ИНН: *' . $user->agent->entity->inn . '*';
        $message .= PHP_EOL . '🏢 Компания: *' . $user->agent->entity->short_name . '*';
        $message .= PHP_EOL . '📧 Email: *' . $user->email . '*';
        $message .= PHP_EOL . '☎️ Телефон: *' . $user->phone . '*';
        $message .= PHP_EOL . '🕑 Дата регистрации: *' . Carbon::parse($user->created_at)->format('d.m.y H:i') . '*';

        if (isset($user->utm)) {
            parse_str(parse_url($user->utm, PHP_URL_QUERY), $query);
            if (isset($query['utm_source'])) {
                $sourceMap = ['yandex' => 'Яндекс', 'vkontakte' => 'Вконтакте', 'vk' => 'Вконтакте', 'google' => 'Google'];
                $message .= PHP_EOL . '🚪Пришел из: *' . ($sourceMap[$query['utm_source']] ?? $query['utm_source']) . '*';
            }
        }
        if (isset($user->referrer)) {
            $referrer = match ($user->referrer) {
                'https://away.vk.com/' => 'Вконтакте',
                'https://yandex.ru/' => 'Яндекс',
                'https://www.google.ru/' => 'Google',
                default => $user->referrer
            };
            $message .= PHP_EOL . '🚪Перешел из: *' . $referrer . '*';
        }

        $message .= PHP_EOL;
        $message .= PHP_EOL . '[Ссылка на профиль](https://lk.yofin.ru/agents/' . $user->agent->id . '/profile/basic)';

        TelegramLogger::send(config('telegram.saleChat.chatId'), $message, config('telegram.saleChat.threadNewAgent'));

        $message .= PHP_EOL . PHP_EOL . '@robeemberto';
        TelegramLogger::send(config('telegram.sales.chatId'), $message);
    }
}
