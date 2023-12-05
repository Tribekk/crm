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
        
        Schema::create('mail_sends', function (Blueprint $table) {
            $table->uuid()->index();
            $table->string('message_id')->nullable();
            $table->string('mail_class')->nullable()->index();

            $table->string('subject_type')->nullable();
            $table->string('subject_id')->nullable();
            $table->string('title')->nullable();
            $table->text('content')->nullable();
            $table->json('from')->nullable();
            $table->json('reply_to')->nullable();
            $table->json('to')->nullable();
            $table->json('cc')->nullable();
            $table->json('bcc')->nullable();
            $table->boolean('is_sent')->default(false);
            $table->timestamp('sent_at')->nullable();
            
            $table->boolean('is_delivered')->default(false);
            $table->timestamp('delivered_at')->nullable();
            
            $table->boolean('is_opened')->default(false);
            $table->timestamp('opened_at')->nullable();
            $table->bigInteger('count_opened')->default(0)->nullable();
            $table->timestamp('last_opened_at')->nullable();
            
            $table->boolean('is_clicked')->default(false)->nullable();
            $table->bigInteger('count_clicked')->default(0)->nullable();
            $table->timestamp('clicked_at')->nullable();
            $table->timestamp('last_clicked_at')->nullable();
            
            $table->timestamp('complained_at')->nullable();
            $table->timestamp('bounced_at')->nullable();
            $table->timestamp('permanent_bounced_at')->nullable();
            $table->timestamp('rejected_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mail_sends');
    }
};
