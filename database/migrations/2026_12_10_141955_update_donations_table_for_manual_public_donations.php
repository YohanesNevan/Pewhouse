<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['adoption_application_id']);
        });

        Schema::table('donations', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->change();
            $table->string('donor_name')->default('Donatur')->after('adoption_application_id');
            $table->string('donor_email')->nullable()->after('donor_name');
            $table->enum('payment_status', ['pending', 'verified', 'rejected'])
                ->default('pending')
                ->after('amount');
            $table->string('proof_of_payment')->nullable()->after('payment_method');
        });

        if (Schema::hasColumn('donations', 'status')) {
            DB::table('donations')->where('status', 'completed')->update(['payment_status' => 'verified']);
            DB::table('donations')->where('status', 'failed')->update(['payment_status' => 'rejected']);

            Schema::table('donations', function (Blueprint $table) {
                $table->dropColumn('status');
            });
        }

        Schema::table('donations', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
            $table->foreign('adoption_application_id')->references('id')->on('adoption_applications')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['adoption_application_id']);
        });

        Schema::table('donations', function (Blueprint $table) {
            $table->enum('status', ['pending', 'completed', 'failed'])
                ->default('pending')
                ->after('amount');
        });

        if (Schema::hasColumn('donations', 'payment_status')) {
            DB::table('donations')->where('payment_status', 'verified')->update(['status' => 'completed']);
            DB::table('donations')->where('payment_status', 'rejected')->update(['status' => 'failed']);

            Schema::table('donations', function (Blueprint $table) {
                $table->dropColumn(['donor_name', 'donor_email', 'payment_status', 'proof_of_payment']);
            });
        }

        Schema::table('donations', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('adoption_application_id')->references('id')->on('adoption_applications')->cascadeOnDelete();
        });
    }
};
