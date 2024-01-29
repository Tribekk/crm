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
        DB::delete("DELETE FROM bid_documents WHERE document_package_id IN ('9b28de92-3234-4502-b9be-4394585a4836',
          '9b28de92-3276-4840-9f33-bd1115f559b7',
          '9b28de92-32af-41cf-b401-ae5c303d9f20',
          '9b28de92-32ea-4674-85ff-3b4bd2822816',
          '9b28de92-3320-47b4-8744-d6173952e6c2',
          '9b28de92-335b-4e44-8628-b54a4f18d629',
          '9b28de92-3393-461e-89b0-cd24df06a877')");
        DB::delete("DELETE FROM document_packages WHERE id IN ('9b28de92-3234-4502-b9be-4394585a4836',
          '9b28de92-3276-4840-9f33-bd1115f559b7',
          '9b28de92-32af-41cf-b401-ae5c303d9f20',
          '9b28de92-32ea-4674-85ff-3b4bd2822816',
          '9b28de92-3320-47b4-8744-d6173952e6c2',
          '9b28de92-335b-4e44-8628-b54a4f18d629',
          '9b28de92-3393-461e-89b0-cd24df06a877')");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
