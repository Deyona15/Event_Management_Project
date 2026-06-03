<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vendor extends Model
{
    use HasFactory;

    // This tells Laravel which table to use
    protected $table = 'vendors';

    // Allow these fields to be filled
    protected $fillable = ['name', 'category', 'specialty', 'contact', 'rating'];

    public function menus()
{
    return $this->hasMany(CateringMenu::class);
}
}