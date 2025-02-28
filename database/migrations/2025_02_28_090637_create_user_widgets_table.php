<?php

use App\Enums\WidgetEnum;
use Carbon\Carbon;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Ramsey\Uuid\Uuid;
use Spatie\Permission\Models\Role;

return new class extends Migration
{
    private const WIDGETS = [

    ];
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('user_widgets', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->timestamps();
            $table->uuid('user_id');
            $table->foreign('user_id')->references('id')->on('users');
            $table->string('widget');
            $table->integer('size')->default(50)->comment('Размер, %');
            $table->integer('priority')->comment('Приоритет');
        });

        $request = DB::select("SELECT id FROM roles WHERE name = ?", ['Администратор']);
        $role = $request[0] ?? null;
        if (!$role) {
            return;
        }
        $users = DB::select("SELECT model_id FROM model_has_roles WHERE role_id = ?", [$role->id]);
        foreach ($users as $user) {
            foreach (WidgetEnum::plain() as $i=> $widget) {
                DB::insert("INSERT INTO user_widgets VALUES (?, ?, ?, ?, ?, ?, ?)", [
                    Uuid::uuid7()->toString(),
                    Carbon::now(),
                    Carbon::now(),
                    $user->model_id,
                    $widget,
                    50,
                    $i
                ]);
            }
        }
        DB::update("UPDATE user_widgets SET size = 100 WHERE widget = 'dashboardStatuses'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_widgets');
    }
};
