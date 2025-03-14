<?php

use App\Modules\Personnel\Enums\TimeSheetType;
use App\Modules\Personnel\Models\TimeSheet;
use App\Modules\Personnel\Models\Vacation;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Ramsey\Uuid\Uuid;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('personnel_timesheet', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->timestamps();
            $table->uuid('user_id')->comment('Пользователь');
            $table->foreign('user_id')->references('id')->on('users');
            $table->date('date')->comment('Дата');
            $table->string('type')->comment('Тип');
            $table->integer('hours')->nullable()->comment('Количество рабочих часов');
        });
        $vacations = Vacation::all();
        /** @var Vacation $vacation */
        foreach ($vacations as $vacation) {
            DB::insert("INSERT into personnel_timesheet (id, date, user_id, type) VALUES (?, ?, ?, ?)", [
                Uuid::uuid7()->toString(),
                $vacation->date,
                $vacation->user_id,
                'VACATION'
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personnel_timesheet');
    }
};
