<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Restaurant extends Model {
    protected $fillable = ['name','email','phone','address','description','opening_hours'];

    public function menuItems() {
        return $this->hasMany(MenuItem::class);
    }

    public function orders() {
        return $this->hasMany(Order::class);
    }
}
