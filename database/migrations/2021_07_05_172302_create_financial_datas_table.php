<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFinancialDatasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('financial_datas', function (Blueprint $table) {
            $table->increments('id');
            $table->uuid('entity_id');

            $table->integer('quarter');
            $table->integer('year');

            //ВНЕОБОРОТНЫЕ АКТИВЫ
            $table->double("code_1110", 9, 2)->default(0);
            $table->double("code_1120", 9, 2)->default(0);
            $table->double("code_1130", 9, 2)->default(0);
            $table->double("code_1140", 9, 2)->default(0);
            $table->double("code_1150", 9, 2)->default(0);
            $table->double("code_1160", 9, 2)->default(0);
            $table->double("code_1170", 9, 2)->default(0);
            $table->double("code_1180", 9, 2)->default(0);
            $table->double("code_1190", 9, 2)->default(0);
            $table->double("code_1100", 9, 2)->default(0);

            // ОБОРОТНЫЕ АКТИВЫ
            $table->double("code_1210", 9, 2)->default(0);
            $table->double("code_1220", 9, 2)->default(0);
            $table->double("code_1230", 9, 2)->default(0);
            $table->double("code_1240", 9, 2)->default(0);
            $table->double("code_1250", 9, 2)->default(0);
            $table->double("code_1260", 9, 2)->default(0);
            $table->double("code_1200", 9, 2)->default(0);
            $table->double("code_1600", 9, 2)->default(0);

            // КАПИТАЛ И РЕЗЕРВЫ
            $table->double("code_1310", 9, 2)->default(0);
            $table->double("code_1320", 9, 2)->default(0);
            $table->double("code_1340", 9, 2)->default(0);
            $table->double("code_1350", 9, 2)->default(0);
            $table->double("code_1360", 9, 2)->default(0);
            $table->double("code_1370", 9, 2)->default(0);
            $table->double("code_1300", 9, 2)->default(0);

            // ДОЛГОСРОЧНЫЕ ОБЯЗАТЕЛЬСТВА
            $table->double("code_1410", 9, 2)->default(0);
            $table->double("code_1420", 9, 2)->default(0);
            $table->double("code_1430", 9, 2)->default(0);
            $table->double("code_1450", 9, 2)->default(0);
            $table->double("code_1400", 9, 2)->default(0);

            // КРАТКОСРОЧНЫЕ ОБЯЗАТЕЛЬСТВА
            $table->double("code_1510", 9, 2)->default(0);
            $table->double("code_1520", 9, 2)->default(0);
            $table->double("code_1530", 9, 2)->default(0);
            $table->double("code_1540", 9, 2)->default(0);
            $table->double("code_1550", 9, 2)->default(0);
            $table->double("code_1500", 9, 2)->default(0);
            $table->double("code_1700", 9, 2)->default(0);

            // ОТЧЕТ О ФИНАНСОВЫХ РЕЗУЛЬТАТАХ
            $table->double("code_2110", 9, 2)->default(0);
            $table->double("code_2120", 9, 2)->default(0);
            $table->double("code_2100", 9, 2)->default(0);
            $table->double("code_2210", 9, 2)->default(0);
            $table->double("code_2220", 9, 2)->default(0);
            $table->double("code_2200", 9, 2)->default(0);
            $table->double("code_2310", 9, 2)->default(0);
            $table->double("code_2320", 9, 2)->default(0);
            $table->double("code_2330", 9, 2)->default(0);
            $table->double("code_2340", 9, 2)->default(0);
            $table->double("code_2350", 9, 2)->default(0);
            $table->double("code_2300", 9, 2)->default(0);
            $table->double("code_2410", 9, 2)->default(0);
            $table->double("code_2430", 9, 2)->default(0);
            $table->double("code_2450", 9, 2)->default(0);
            $table->double("code_2460", 9, 2)->default(0);
            $table->double("code_2400", 9, 2)->default(0);
            $table->double("code_2411", 9, 2)->default(0);
            $table->double("code_2412", 9, 2)->default(0);
            $table->double("code_2421", 9, 2)->default(0);

            $table->string('source')->nullable()->comment('Ресурс с которого получены данные');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('financial_datas');
    }
}
