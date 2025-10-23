<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRolesTable extends Migration
{
    public function up()
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // admin, employee, viewer
            $table->string('name_tr'); // yönetici, personel, ziyaretçi
            $table->json('permissions')->nullable();
            $table->timestamps();
        });

        // إدخال البيانات الأساسية
        DB::table('roles')->insert([
            [
                'name' => 'admin',
                'name_tr' => 'Yönetici',
                'permissions' => json_encode(['all']),
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'employee', 
                'name_tr' => 'Personel',
                'permissions' => json_encode(['sales', 'repairs', 'products']),
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'viewer',
                'name_tr' => 'Ziyaretçi',
                'permissions' => json_encode(['view']),
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('roles');
    }
}