<?php

declare(strict_types=1);

use App\Enums\AddressTypeEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * @return void
     */
    public function up(): void
    {
        Schema::create('address', static function (Blueprint $table) {
            $table->id();
            $table->string('inn')->index();
            $table->string('type')->default('UL')->comment('Тип клиента');
            $table->string('type_address')->default(AddressTypeEnum::LEGAL)
                ->comment(AddressTypeEnum::class)->comment('Тип адреса');
            $table->unsignedBigInteger('fias_id')->nullable()
                ->comment('Уникальный идентификатор адресного объекта в ГАР - fiasId');
            $table->uuid('fias_uuid')->nullable()->comment('Уникальный номер адреса объекта адресации в ГАР');
            $table->string('zip_code')->nullable()->comment('Индекс');
            $table->string('region_code')->nullable()->comment('Регион');
            $table->string('region_short')->nullable()->comment('Регион');
            $table->string('region_full')->nullable()->comment('Регион');
            $table->string('region_value')->nullable()->comment('Регион');
            $table->string('district_short')->nullable()->comment('Муниципальный район');
            $table->string('district_full')->nullable()->comment('Муниципальный район');
            $table->string('district_value')->nullable()->comment('Муниципальный район');
            $table->string('urban_short')->nullable()->comment('Городское или сельское поселение');
            $table->string('urban_full')->nullable()->comment('Городское или сельское поселение');
            $table->string('urban_value')->nullable()->comment('Городское или сельское поселение');
            $table->string('city_short')->nullable()->comment('Город');
            $table->string('city_full')->nullable()->comment('Город');
            $table->string('city_value')->nullable()->comment('Город');
            $table->string('settlement_short')->nullable()->comment('Населенный пункт');
            $table->string('settlement_full')->nullable()->comment('Населенный пункт');
            $table->string('settlement_value')->nullable()->comment('Населенный пункт');
            $table->string('planning_short')->nullable()->comment('Элемент планировочной структуры');
            $table->string('planning_full')->nullable()->comment('Элемент планировочной структуры');
            $table->string('planning_value')->nullable()->comment('Элемент планировочной структуры');
            $table->string('street_short')->nullable()->comment('Улица');
            $table->string('street_full')->nullable()->comment('Улица');
            $table->string('street_value')->nullable()->comment('Улица');
            $table->string('building_short')->nullable()->comment('Дом');
            $table->string('building_full')->nullable()->comment('Дом');
            $table->string('building_value')->nullable()->comment('Дом');
            $table->string('flat_short')->nullable()->comment('Квартира');
            $table->string('flat_full')->nullable()->comment('Квартира');
            $table->string('flat_value')->nullable()->comment('Квартира');
            $table->string('room_short')->nullable()->comment('Квартира');
            $table->string('room_full')->nullable()->comment('Квартира');
            $table->string('room_value')->nullable()->comment('Квартира');
        });
    }

    /**
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('address');
    }
};
