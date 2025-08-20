<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    protected $fillable = [
    
            'name',
            'slug',
            'product_views', 
            'code',
            'category_id',
            'subcategory_id',
            'childcategory_id', 
            'brand_id',
            'warehouse',
            'pickup_point_id',
            'purchase_price',
            'selling_price',
            'discount_price',
            'discount_percentage',
            'size',
            'color',
            'tags',
            'point_score',
            'unit',
            'stock_quantity',
            'weight',
            'sku',
            'embed_video',
            'description',
            'meta_title',
            'meta_description',
            'meta_image',
            'thumbnail',
            'hover',
            'images',
            'cash_on_delivery',
            'features_sale',
            'flash_sale',
            'shop_sale',
            'today_sale', 
            'trendy_sale',
            'slider_sale',
            'campaign_one',
            'campaign_two',
            'campaign_three',
            'campaign_four',
            'status',
            'shipping_day',
            'shipping_charge',
            'shipping_charge_two', 
            'tax',
            'vat',
            'admin_id',
            'seller_id',
            'created_at',
            

];

//update migration when then filter working shop product

    public function category(){
        return $this->belongsTo(Category::class,'category_id');
    }
    

    public function subcategory(){
        return $this->belongsTo(Subcategory::class,'subcategory_id');
    }

    public function childcategory(){
        return $this->belongsTo(Childcategory::class,'childcategory_id');
    }

    public function brand(){
        return $this->belongsTo(Brand::class,'brand_id');
    }

    public function pickuppoint(){
        return $this->belongsTo(PickupPoint::class,'pickup_point_id');
    }
    public function wishlist()
    {
        return $this->belongsToMany(Wishlist::class);
    }
    public function seller()
    {
        return $this->belongsTo(Seller::class,'seller_id');
    }

    public function campaignOneProduct()
    {
        return $this->hasOne(CampaignOneProduct::class, 'product_id', 'id');
    }


}


