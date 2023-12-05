<?php

namespace Modules\Monitoring\Service\Handlers;


use Illuminate\Support\Collection;
use Illuminate\Database\Migrations\Migrator;
use function \count;

/**
 * Class MigrationCheck
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class MigrationCheck
{
    public static function handle()
    {
        /** @var Migrator $migrator */
        $migrator = app('migrator');
        
        if (!$migrator->repositoryExists()) {
            return [
                'title' => 'Миграции',
                'status' => ServiceStateEnum::STATUS_ERROR,
                'description' => 'Таблица с миграциями не обнаружена',
            ];
        }
        
        
        $ran = $migrator->getRepository()->getRan();
        
        $migrations = $migrator->getMigrationFiles(
            array_merge(
                $migrator->paths(),
                [app()->databasePath() . DIRECTORY_SEPARATOR . 'migrations']
            )
        );
        $items = [];
        $error = false;
        Collection::make($migrations)
            ->map(function ($migration) use ($ran, $migrator, &$items, &$error) {
                $migrationName = $migrator->getMigrationName($migration);
                if (!in_array($migrationName, $ran)) {
                    $error = true;
                    $items[] = [
                        'title' => $migrationName,
                        'status' => ServiceStateEnum::STATUS_ERROR,
                        'description' => 'Миграция не выполнена',
                    ];
                }
            });
        
        return [
            'title' => 'Миграции',
            'status' => $error ? ServiceStateEnum::STATUS_ERROR : ServiceStateEnum::STATUS_OK,
            'items' => $items,
        ];
    }
    
}
