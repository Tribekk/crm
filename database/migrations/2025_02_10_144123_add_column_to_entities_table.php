<?php

use App\Models\Entity\Entity;
use App\Source\Broker\BrokerSource;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('entities', function (Blueprint $table) {
            $table->string('broker_id')->nullable()->comment('ИД компании в брокере');
        });

        //
        $source = new BrokerSource();
        $entities = Entity::get();
        foreach ($entities as $entity) {
            $response = $entity->ogrn
                ? $source->findCompany($entity->inn, $entity->ogrn)
                : $source->findCompany($entity->inn);
            if (empty($response) || empty($response->data ?? null)) {
                continue;
            }
            $data = $response->data[0];
            $entity->broker_id = $data->id ?? null;
            $entity->ogrn = $data->ogrn ?? null;
            $entity->save();
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('entities', function (Blueprint $table) {
            $table->dropColumn('broker_id');
        });
    }
};
