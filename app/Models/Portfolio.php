<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Portfolio extends Model
{
     use HasFactory;

    protected $fillable =[
        'img',
        'description',
        'category_id',
    ];
    public function category() {
        return $this->belongsTo(PortfolioCategory::class, 'category_id');
    }
}
