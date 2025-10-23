<?php
public function up()
{
    Schema::create('roles', function (Blueprint $table) {
        $table->id();
        $table->string('name'); // admin, employee, viewer
        $table->string('name_tr'); // مسؤول, موظف, زائر
        $table->timestamps();
    });
}