<?php

use App\Models\Contact;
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
        Schema::table('contacts', function (Blueprint $table) {
            $table->string('phone')->nullable()->comment('Телефон');
            $table->string('email')->nullable()->comment('Email');
        });
        $contacts = Contact::get();
        /** @var Contact $contact */
        foreach ($contacts as $contact) {
            if (empty($contact->emails['value'] ?? null) && empty($contact->phones['value'] ?? null)) {
                $contact->delete();
                continue;
            }
            if (!empty($contact->phones['value'] ?? null)) {
                $contact->phone = $contact->phones['value'];
            }
            if (!empty($contact->emails['value'] ?? null)) {
                $contact->email = $contact->emails['value'];
            }
            $contact->save();
        }
        Schema::table('contacts', function (Blueprint $table) {
            $table->dropColumn('phones');
            $table->dropColumn('emails');
            $table->dropColumn('position');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('contacts', function (Blueprint $table) {
            $table->json('phones')->default('[]')->comment('Набор контактных телефонов');
            $table->json('emails')->default('[]')->comment('Набор контактных почтовых адресов');
            $table->string('position')->nullable()->comment('Должность');
        });
        $contacts = Contact::get();
        /** @var Contact $contact */
        foreach ($contacts as $contact) {
            if ($contact->phone) {
                $contact->phones = ['value' => $contact->phone];
            }
            if ($contact->email) {
                $contact->emails = ['value' => $contact->email];
            }
            $contact->save();
        }
        Schema::table('contacts', function (Blueprint $table) {
            $table->dropColumn('phone');
            $table->dropColumn('email');
        });
    }
};
