<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

Schema::create('partners', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('logo_url')->nullable();
    $table->timestamps();
});

protected $fillable = [
    'name',
    'logo_url'
];

$query->where('name', 'LIKE', "%{$search}%");