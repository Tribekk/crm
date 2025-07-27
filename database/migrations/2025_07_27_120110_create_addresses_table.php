<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::dropIfExists('addresses');
        Schema::create('addresses', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->timestamps();
            $table->string('postal_code', 10)->nullable()->comment('Индекс');
            $table->string('country', 150)->nullable()->comment('Страна');
            $table->string('country_iso_code', 10)->nullable()->comment('ISO-код страны');
            $table->string('federal_district', 20)->nullable()->comment('Федеральный округ');
            $table->string('region', 150)->nullable()->comment('Регион');
            $table->string('region_type', 10)->nullable()->comment('Тип региона (сокращенный)');
            $table->string('region_type_full', 50)->nullable()->comment('Тип региона');
            $table->string('region_with_type', 150)->nullable()->comment('Регион с типом');
            $table->string('area', 150)->nullable()->comment('Район в регионе');
            $table->string('area_type', 10)->nullable()->comment('Тип района в регионе (сокращенный)');
            $table->string('area_type_full', 50)->nullable()->comment('Тип района в регионе');
            $table->string('area_with_type', 150)->nullable()->comment('Район в регионе с типом');
            $table->string('city', 150)->nullable()->comment('Город');
            $table->string('city_type', 10)->nullable()->comment('Тип города (сокращенный)');
            $table->string('city_type_full', 50)->nullable()->comment('Тип города');
            $table->string('city_with_type', 150)->nullable()->comment('Город с типом');
            $table->string('city_area', 150)->nullable()->comment('Административный округ (только для Москвы)');
            $table->string('city_district', 150)->nullable()->comment('Район города');
            $table->string('city_district_type', 10)->nullable()->comment('Тип района города (сокращенный)');
            $table->string('city_district_type_full', 50)->nullable()->comment('Тип района города');
            $table->string('city_district_with_type', 150)->nullable()->comment('Район города с типом');
            $table->string('settlement', 150)->nullable()->comment('Населенный пункт');
            $table->string('settlement_type', 10)->nullable()->comment('Тип населенного пункта (сокращенный)');
            $table->string('settlement_type_full', 50)->nullable()->comment('Тип населенного пункта');
            $table->string('settlement_with_type', 150)->nullable()->comment('Населенный пункт с типом');
            $table->string('street', 150)->nullable()->comment('Улица');
            $table->string('street_type', 10)->nullable()->comment('Тип улицы (сокращенный)');
            $table->string('street_type_full', 50)->nullable()->comment('Тип улицы');
            $table->string('street_with_type', 150)->nullable()->comment('Улица с типом');
            $table->string('stead', 50)->nullable()->comment('Номер земельного участка');
            $table->string('stead_type', 10)->nullable()->comment('Тип земельного участка (сокращенный)');
            $table->string('stead_type_full', 50)->nullable()->comment('Тип земельного участка');
            $table->string('house', 50)->nullable()->comment('Дом');
            $table->string('house_type', 10)->nullable()->comment('Тип дома (сокращенный)');
            $table->string('house_type_full', 50)->nullable()->comment('Тип дома');
            $table->string('block', 50)->nullable()->comment('Корпус/строение');
            $table->string('block_type', 10)->nullable()->comment('Тип корпуса/строения (сокращенный)');
            $table->string('block_type_full', 50)->nullable()->comment('Тип корпуса/строения');
            $table->string('entrance', 10)->nullable()->comment('Подъезд');
            $table->string('floor', 10)->nullable()->comment('Этаж');
            $table->string('flat', 50)->nullable()->comment('Квартира');
            $table->string('flat_type', 10)->nullable()->comment('Тип квартиры (сокращенный)');
            $table->string('flat_type_full', 50)->nullable()->comment('Тип квартиры');
            $table->string('room', 50)->nullable()->comment('Комната');
            $table->string('room_type', 10)->nullable()->comment('Тип комнаты (сокращенный)');
            $table->string('room_type_full', 50)->nullable()->comment('Тип комнаты');
            $table->string('fias_id', 50)->nullable()->comment('ФИАС-код адреса');
            $table->string('kladr_id', 20)->nullable()->comment('КЛАДР-код адреса');
            $table->string('okato', 20)->nullable()->comment('Код ОКАТО');
            $table->string('oktmo', 20)->nullable()->comment('Код ОКТМО');
            $table->string('unparsed_parts', 250)->nullable()->comment('Нераспознанная часть адреса');
            $table->index(['id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('addresses');
        Schema::create('addresses', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('region')->nullable()->comment('Регион');
            $table->string('postcode')->nullable()->comment('Индекс');
            $table->string('street')->nullable()->comment('Улица');
            $table->string('building')->nullable()->comment('Дом');
            $table->string('frame')->nullable()->comment('Корпус');
            $table->string('room')->nullable()->comment('Помещение');
            $table->string('district')->nullable()->comment('Округ');
            $table->string('city')->nullable()->comment('Округ');
            $table->timestamps();
            $table->index(['id']);
        });
    }
};
