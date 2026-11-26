<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscribers', function (Blueprint $table) {
            $table->string('subscriber_id', 26)->primary();
            $table->string('account_no', 6)->nullable();
            $table->string('serial_no', 50)->nullable();
            $table->string('nap_id', 26)->nullable()->index();
            $table->integer('nap_port')->nullable();
            $table->integer('original_port')->nullable();
            $table->timestamp('port_freed_at')->nullable();
            $table->string('subscriber_name', 100);
            $table->string('subscriber_phone', 20)->nullable();
            $table->string('subscriber_email', 100)->nullable();
            $table->string('password')->nullable();
            $table->timestamp('email_verified_at')->nullable()->index();
            $table->string('remember_token', 100)->nullable();
            $table->timestamp('last_login_at')->nullable()->index();
            $table->string('last_login_ip')->nullable();
            $table->string('subscriber_address')->nullable();
            $table->string('package_id', 26)->nullable()->index();
            $table->date('activation_date')->nullable();
            $table->enum('status', ['ACTIVE', 'INACTIVE', 'SUSPENDED', 'DISCONNECTED'])->default('ACTIVE');
            $table->string('coordinates')->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->string('user_id', 26)->nullable();
            $table->integer('green_tag')->nullable();
            $table->string('modem_id', 26)->nullable()->index();
            $table->timestamps();
            $table->softDeletes();
            $table->date('subscription_start_date')->nullable()->index();
            $table->enum('billing_frequency', ['monthly', 'quarterly', 'semi_annual', 'annual'])->default('monthly');
            $table->date('next_billing_date')->nullable();
            $table->date('last_invoice_date')->nullable();
            $table->boolean('auto_invoice')->default(true);
            $table->decimal('outstanding_balance', 12, 2)->default(0);
            $table->decimal('credit_limit', 12, 2)->default(0);
            $table->enum('payment_terms', ['prepaid', 'postpaid'])->default('postpaid');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscribers');
    }
};
