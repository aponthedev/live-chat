<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('general_settings')) {
            return;
        }

        Schema::table('general_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('general_settings', 'ai_provider')) {
                $table->string('ai_provider', 20)->nullable()->after('gemini_api_key');
            }
            if (!Schema::hasColumn('general_settings', 'openai_api_key')) {
                $table->string('openai_api_key', 255)->nullable()->after('ai_provider');
            }
            if (!Schema::hasColumn('general_settings', 'openai_model')) {
                $table->string('openai_model', 100)->nullable()->after('openai_api_key');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('general_settings')) {
            return;
        }

        Schema::table('general_settings', function (Blueprint $table) {
            if (Schema::hasColumn('general_settings', 'openai_model')) {
                $table->dropColumn('openai_model');
            }
            if (Schema::hasColumn('general_settings', 'openai_api_key')) {
                $table->dropColumn('openai_api_key');
            }
            if (Schema::hasColumn('general_settings', 'ai_provider')) {
                $table->dropColumn('ai_provider');
            }
        });
    }
};

