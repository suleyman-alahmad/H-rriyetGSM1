<?php

public function up()
{
    Schema::create('users', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('email')->unique();
        $table->timestamp('email_verified_at')->nullable();
        $table->string('password');
        $table->foreignId('role_id')->default(3)->constrained('roles');
        $table->string('phone')->nullable();
        $table->boolean('status')->default(true);
        $table->rememberToken();
        $table->timestamps();
    });
}