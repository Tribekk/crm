<?php

namespace App\Console\Commands\Test;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Modules\Imap\Source\Dto\ImapConfigDto;
use Modules\Imap\Source\Dto\ImapFilterDto;
use Modules\Imap\Source\ImapSource;
use Throwable;
use Webklex\PHPIMAP\Exceptions\AuthFailedException;
use Webklex\PHPIMAP\Exceptions\ConnectionFailedException;
use Webklex\PHPIMAP\Exceptions\FolderFetchingException;
use Webklex\PHPIMAP\Exceptions\GetMessagesFailedException;
use Webklex\PHPIMAP\Exceptions\ImapBadRequestException;
use Webklex\PHPIMAP\Exceptions\ImapServerErrorException;
use Webklex\PHPIMAP\Exceptions\ResponseException;
use Webklex\PHPIMAP\Exceptions\RuntimeException;

class ImapTest extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'imap-test';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $manager = User::where('email', 'leliaoff@ya.ru')->first();
        if (!$manager) {
            $this->line('Не найден пользователь');
            return;
        }
        if (empty($manager->mailSetting ?? null) || $manager->mailSetting->isEmpty()) {
            $this->line('Пользователь не настроен');
            return;
        }
        $source = new ImapSource(
            $manager->mailSetting->host,
            $manager->mailSetting->port,
            $manager->email,
            $manager->mailSetting->password
        );
        $this->line('Поехали');
        try {
            $this->import($source);
        } catch (Throwable $e) {
            $this->line('Ошибка экспорта email: ' . $e->getMessage());
        }
    }

    /**
     * @throws RuntimeException
     * @throws GetMessagesFailedException
     * @throws ResponseException
     * @throws FolderFetchingException
     * @throws ImapBadRequestException
     * @throws ConnectionFailedException
     * @throws AuthFailedException
     * @throws ImapServerErrorException
     */
    public function import(ImapSource $source): void
    {
        $email = 'lelia-90@inbox.ru';
        $filter = new ImapFilterDto(
            $email,
            Carbon::parse('2025-04-09 00:00:00'),
            null
        );
        $config = new ImapConfigDto("deals/test/email");
        $items = $source->importByFilter($filter, $config);
        $this->line('Нашли письма: ' . $items->count());
    }
}
