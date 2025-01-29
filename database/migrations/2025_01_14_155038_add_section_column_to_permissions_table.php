<?php

use App\Models\Permission;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    private const RU = [
        'bids' => 'Заявки',
        'agents' => 'Агенты',
        'admin' => 'Администрирование',
        'users' => 'Сотрудники',
        'access-role' => 'Роли',
        'access-permission' => 'Права',
        'logs' => 'Логи',
        'log-filing' => 'Логи подачи',
        'log-users' => 'Логи активности',
        'banks' => 'Банк',
        'project-setting' => 'Настройки портала',
        'agent-acts' => 'Акты агентов',
        'partners-acts' => 'Акты партнеров',
        'abandoned-bids' => 'Отказные заявки',
        'statistic' => 'Статистика',
        'curator' => 'Куратор',
        'manager' => 'Менеджер',
        'digital' => 'Маркетинг',
        'commission' => 'Комиссия',
        'wallet' => 'Кошелек',
        'tasks' => 'Задачи',
        'bid-control-panel' => 'Панель управления заявкой',
        'manager-bids' => 'Рассмотрение заявок',
        'log-activity' => 'Активность пользователей',
    ];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('permissions', function (Blueprint $table) {
            $table->string('section')->nullable()->comment('Раздел привилегии');
        });
        $permissions = Permission::all();
        foreach ($permissions as $permission) {
            $name = explode('.', $permission->name);
            $section = $name[0] ?? null;
            $permission->section = self::RU[$section];
            $permission->save();
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('permissions', function (Blueprint $table) {
            $table->dropColumn('section');
        });
    }
};
