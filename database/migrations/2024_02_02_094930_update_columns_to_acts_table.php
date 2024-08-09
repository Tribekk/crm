<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('acts', function (Blueprint $table) {
            $table->dropColumn('path');
            $table->dropColumn('sig_path');
            $table->dropColumn('certificates');
            $table->dropColumn('sig_flag');
            $table->dropColumn('confirmed');
            $table->dropColumn('is_paid');
            $table->float('commission_tax')->comment('НДС');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('acts', function (Blueprint $table) {
            $table->string('path')->nullable()->comment('Путь к акту');
            $table->string('sig_path')->nullable()->comment('Путь к подписанному акту');
            $table->json('certificates')->nullable()->comment('Сертификаты');
            $table->smallInteger('sig_flag')->default(0)->comment('Статус подписания акта');
            $table->json('confirmed')->default('{}')->comment('Валидность подписей актов');
            $table->boolean('is_paid')->comment('Было оплачено')->nullable();
            $table->dropColumn('commission_tax');
        });
    }
};
