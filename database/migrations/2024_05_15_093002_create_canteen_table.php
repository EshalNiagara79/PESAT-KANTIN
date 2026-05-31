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
        Schema::create('buyers', function (Blueprint $table) {
            $table->id();
            $table->integer('id_user');
            $table->string('rfid')->unique()->nullable();
            $table->enum('role',['0','1','2','3','4'])->default('0')->comment('0:student,1:teacher,2:leader,3:other,4:employee');
            $table->smallInteger('id_role_position')->nullable();
            $table->string('role_remark')->nullable();
            $table->string('hp');
            $table->enum('block',['Y','N'])->default('N');
            $table->string('user');
            $table->timestamps();
        });

        Schema::create('sellers', function (Blueprint $table) {
            $table->id();
            $table->integer('id_user');
            $table->enum('location',['1','3','penus','kbs']);
            $table->string('canteen');
            $table->string('hp');
            $table->enum('close',['Y','N'])->default('N');
            $table->string('user');
            $table->timestamps();
            $table->timestamp('deleted_at')->nullable();
        });

        Schema::create('balances', function (Blueprint $table) {
            $table->id();
            $table->integer('id_user');
            $table->integer('saldo');
            $table->string('user');
            $table->timestamps();
        });

        Schema::create('tr_vouchers', function (Blueprint $table) {
            $table->id();
            $table->integer('id_canteen');
            $table->integer('id_buyer');
            $table->string('rfid');
            $table->string('voucher');
            $table->text('dpay');
            $table->enum('status',['0','1'])->default('0')->comment('0:order,1:pay');
            $table->timestamps();
        });

        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->integer('id_canteen');
            $table->integer('id_buyer');
            $table->integer('amount_ori');
            $table->integer('amount');
            $table->integer('before_saldo');
            $table->integer('after_saldo');
            $table->enum('status_order',['0','1','2'])->default('0')->comment('0:not finish,1:finish,2:canceled');
            $table->timestamps();
        });

        Schema::create('transaction_cancels', function (Blueprint $table) {
            $table->id();
            $table->integer('id_transaction');
            $table->integer('id_canteen');
            $table->integer('id_buyer');
            $table->integer('amount');
            $table->integer('before_saldo_canteen');
            $table->integer('after_saldo_canteen');
            $table->integer('before_saldo_buyer');
            $table->integer('after_saldo_buyer');
            $table->timestamp('created_at');
        });

        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->integer('id_seller');
            $table->string('name');
            $table->smallInteger('id_menu_type');
            $table->integer('price_ori')->default(0);
            $table->decimal('price_profit',10,2)->nullable();
            $table->decimal('price_profit_coop',10,2)->nullable();
            $table->decimal('price_profit_it',10,2)->nullable();
            $table->integer('price');
            $table->string('image')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('tm_position_levels', function (Blueprint $table) {
            $table->id();
            $table->string('code',50);
            $table->timestamps();
        });

        Schema::create('tm_position_schools', function (Blueprint $table) {
            $table->id();
            $table->string('code',50);
            $table->timestamps();
        });

        Schema::create('tm_role_positions', function (Blueprint $table) {
            $table->id();
            $table->string('code');
            $table->string('name');
            $table->string('level',50);
            $table->string('school',50);
            $table->enum('active',['Y','N'])->default('N');
            $table->timestamps();
        });

        Schema::create('menu_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('tm_was', function (Blueprint $table) {
            $table->id();
            $table->text('order');
            $table->text('cost');
            $table->text('cost_oto');
            $table->text('canteen');
            $table->timestamps();
        });

        Schema::create('transaction_items', function (Blueprint $table) {
            $table->id();
            $table->integer('id_transaction');
            $table->integer('id_menu');
            $table->integer('price_ori');
            $table->integer('price');
            $table->integer('quantity');
            $table->integer('amount_ori');
            $table->integer('amount');
            $table->timestamps();
        });

        Schema::create('tm_topups', function (Blueprint $table) {
            $table->id();
            $table->integer('topup');
            $table->integer('price');
            $table->integer('profit');
            $table->integer('orderby')->default(0);
            $table->string('user');
            $table->timestamps();
        });

        Schema::create('balance_apps', function (Blueprint $table) {
            $table->id();
            $table->integer('saldo')->default(0);
            $table->decimal('dept_it',13,2)->default(0);
            $table->decimal('cooperative',13,2)->default(0);
            $table->string('user');
            $table->timestamps();
        });

        Schema::create('tr_was', function (Blueprint $table) {
            $table->id();
            $table->integer('id_buyer')->nullable();
            $table->integer('id_canteen')->nullable();
            $table->string('wa',20);
            $table->enum('type',['order','cost','cost_oto','canteen']);
            $table->text('msg');
            $table->string('response')->nullable();
            $table->timestamp('created_at');
            $table->timestamp('process_at')->nullable();
        });

        Schema::create('tr_topup', function (Blueprint $table) {
            $table->id();
            $table->integer('id_buyer');
            $table->enum('method',['cash','transfer','qris','savings']);
            $table->integer('topup');
            $table->integer('before_topup');
            $table->integer('after_topup');
            $table->integer('price');
            $table->integer('before_saldo_app');
            $table->integer('after_saldo_app');
            $table->integer('profit');
            $table->decimal('profit_dept_it',13,2);
            $table->decimal('profit_coop',13,2);
            $table->decimal('before_dept_it',13,2);
            $table->decimal('after_dept_it',13,2);
            $table->decimal('before_coop',13,2);
            $table->decimal('after_coop',13,2);
            $table->string('user');
            $table->timestamp('created_at');
        });

        Schema::create('tr_topup_cancels', function (Blueprint $table) {
            $table->id();
            $table->integer('id_tr_topup');
            $table->integer('id_buyer');
            $table->enum('method',['cash','transfer','qris','savings']);
            $table->integer('topup');
            $table->integer('before_topup');
            $table->integer('after_topup');
            $table->integer('price');
            $table->integer('before_saldo_app');
            $table->integer('after_saldo_app');
            $table->integer('profit');
            $table->decimal('profit_dept_it',13,2);
            $table->decimal('profit_coop',13,2);
            $table->decimal('before_dept_it',13,2);
            $table->decimal('after_dept_it',13,2);
            $table->decimal('before_coop',13,2);
            $table->decimal('after_coop',13,2);
            $table->string('user');
            $table->timestamp('created_at');
        });

        Schema::create('tm_app_costs', function (Blueprint $table) {
            $table->id();
            $table->integer('cost');
            $table->timestamps();
        });

        Schema::create('tr_app_costs', function (Blueprint $table) {
            $table->id();
            $table->integer('cost');
            $table->integer('before_cost');
            $table->integer('after_cost');
            $table->timestamp('created_at');
        });

        Schema::create('tr_canteen_costs', function (Blueprint $table) {
            $table->id();
            $table->integer('id_canteen');
            $table->date('month');
            $table->integer('cost');
            $table->enum('paid',['N','Y'])->default('N');
            $table->enum('method',['0','1','2'])->nullable()->comment('0:saldo,1:tunai,2:tahe');
            $table->integer('before_saldo_canteen')->nullable();
            $table->integer('after_saldo_canteen')->nullable();
            $table->string('user');
            $table->timestamps();
        });

        Schema::create('app_costs', function (Blueprint $table) {
            $table->id();
            $table->integer('cost');
            $table->enum('active',['Y','N'])->default('Y');
            $table->timestamps();
        });

        Schema::create('tr_withdraw', function (Blueprint $table) {
            $table->id();
            $table->enum('transaction',['coop','it','canteen','buyer']);
            $table->integer('id_user')->nullable();
            $table->integer('id_seller_id_position')->nullable();
            $table->enum('purpose',['tahe','fee'])->nullable();
            $table->enum('method',['cash','transfer']);
            $table->integer('withdraw');
            $table->integer('before_saldo')->nullable();
            $table->integer('after_saldo')->nullable();
            $table->integer('before_balance_app');
            $table->integer('after_balance_app');
            $table->string('user');
            $table->timestamp('created_at');
        });

        Schema::create('canteen_cost_nons', function (Blueprint $table) {
            $table->id();
            $table->date('month');
            $table->string('user');
            $table->timestamp('created_at');
            $table->timestamp('deleted_at')->nullable();
        });

        Schema::create('tm_canteen_costs', function (Blueprint $table) {
            $table->id();
            $table->integer('cost');
            $table->timestamps();
        });

        Schema::create('tm_percent_increase_prices', function (Blueprint $table) {
            $table->id();
            $table->enum('active',['Y','N'])->default('N');
            $table->integer('price');
            $table->integer('percent_more_than');
            $table->integer('percent_less_than');
            $table->timestamps();
        });

        Schema::create('tm_percent_distributions', function (Blueprint $table) {
            $table->id();
            $table->integer('percent_dept_it');
            $table->integer('percent_cooperative');
            $table->timestamps();
        });

        Schema::create('tm_percent_distribution_topups', function (Blueprint $table) {
            $table->id();
            $table->integer('percent_dept_it');
            $table->integer('percent_cooperative');
            $table->timestamps();
        });

        Schema::create('balance_distributions', function (Blueprint $table) {
            $table->id();
            $table->decimal('dept_it',13,2)->nullable();
            $table->decimal('cooperative',13,2)->nullable();
            $table->string('user');
            $table->timestamps();
        });

        Schema::create('tr_distributions', function (Blueprint $table) {
            $table->id();
            $table->integer('id_transaction');
            $table->enum('account',['it','coop']);
            $table->enum('type',['D','K']);
            $table->decimal('nominal',10,2);
            $table->decimal('saldo',13,2);
            $table->string('user');
            $table->timestamp('created_at');
        });

        Schema::create('tr_topup_saldos', function (Blueprint $table) {
            $table->id();
            $table->enum('transaction',['topup','topup_cancel','withdraw','canteen_cost']);
            $table->integer('id_reff');
            $table->enum('type',['D','K']);
            $table->decimal('nominal',11,2);
            $table->decimal('saldo',13,2);
            $table->string('user');
            $table->timestamp('created_at');
        });

        Schema::create('tr_coop_it_saldos', function (Blueprint $table) {
            $table->id();
            $table->enum('transaction',['topup','topup_cancel','withdraw']);
            $table->enum('section',['coop','it']);
            $table->integer('id_reff');
            $table->enum('type',['D','K']);
            $table->decimal('nominal',11,2);
            $table->decimal('saldo',13,2);
            $table->string('user');
            $table->timestamp('created_at');
        });

        Schema::create('generate_saldos', function (Blueprint $table) {
            $table->id();
            $table->string('school',50);
            $table->string('level',50);
            $table->string('position');
            $table->enum('method',['cash','transfer','qris','savings']);
            $table->integer('topup');
            $table->integer('profit');
            $table->enum('status',['done','fail'])->nullable();
            $table->string('remark')->nullable();
            $table->timestamp('process_done')->nullable();
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('generate_omsets', function (Blueprint $table) {
            $table->id();
            $table->integer('id_user');
            $table->date('date');
            $table->integer('omset');
            $table->string('user');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('buyers');
        Schema::dropIfExists('sellers');
        Schema::dropIfExists('balances');
        Schema::dropIfExists('transactions');
        Schema::dropIfExists('menus');
        Schema::dropIfExists('tm_role_positions');
        Schema::dropIfExists('menu_types');
        Schema::dropIfExists('tm_was');
        Schema::dropIfExists('transaction_items');
        Schema::dropIfExists('tm_topups');
        Schema::dropIfExists('balance_apps');
        Schema::dropIfExists('tr_was');
        Schema::dropIfExists('tr_topup');
        Schema::dropIfExists('tm_app_costs');
        Schema::dropIfExists('tr_app_costs');
        Schema::dropIfExists('tr_canteen_costs');
        Schema::dropIfExists('app_costs');
        Schema::dropIfExists('tr_canteen_withdraw');
        Schema::dropIfExists('canteen_cost_nons');
        Schema::dropIfExists('tm_canteen_costs');
    }
};
