<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CampaignThree extends Model
{
    use HasFactory;
    protected $fillable = 
    ['title',
    'start_date',
    'end_date',
    'image',
    'discount',
    'status',
    'month',
    'year'];
}
