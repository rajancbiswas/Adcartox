<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Customer;
use App\Models\Product;
use App\Models\SellerProduct;

class Review extends Model
{
    use HasFactory;
    protected $fillable = [
        'customer_id',
        'product_id',
        'rating',
        'review',
    ];

    public function customer(){
       return $this->belongsTo(Customer::class);
    }
    public function product(){
       return $this->belongsTo(Product::class);
    }
    public function sellerproduct(){
       return $this->belongsTo(SellerProduct::class);
    }
}
