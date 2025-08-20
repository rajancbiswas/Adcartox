<?php

namespace App\Imports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\ToModel;

class ProductsImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new Product([
            
            'name'=> $row[0] ?? null,
            'slug'=> $row[1] ?? null,
            'product_views'=> $row[2] ?? null,
            'code'=> $row[3] ?? null,
            'category_id'=> $row[4] ?? null,
            'subcategory_id'=> $row[5] ?? null,
            'childcategory_id'=> $row[6] ?? null,
            'brand_id'=> $row[7] ?? null,
            'warehouse'=> $row[8] ?? null,
            'pickup_point_id'=> $row[9] ?? null,
            'purchase_price'=> $row[10] ?? null,
            'selling_price'=> $row[11] ?? null,
            'discount_price'=> $row[12] ?? null,
            'discount_percentage'=> $row[13] ?? null,
            'size'=> $row[14] ?? null,
            'color'=> $row[15] ?? null,
            'tags'=> $row[16] ?? null,
            'point_score'=> $row[17] ?? null,
            'unit'=> $row[18] ?? null,
            'stock_quantity'=> $row[19] ?? null,
            'weight'=> $row[20] ?? null,
            'sku'=> $row[21] ?? null,
            'embed_video'=> $row[22] ?? null,
            'description'=> $row[23] ?? null,
            'meta_title' => $row[24] ?? null,
            'meta_description'=> $row[25] ?? null,
            'meta_image'=> $row[26] ?? null,
            'thumbnail' => $row[27] ?? null,
            'hover' => $row[28] ?? null,
            'images' => $row[29] ?? null,
            'cash_on_delivery' => $row[30] ?? null,
            'features_sale' => $row[31] ?? null,
            'flash_sale' => $row[32] ?? null,
            'shop_sale' => $row[33] ?? null,
            'today_sale' => $row[34] ?? null,
            'trendy_sale' => $row[35] ?? null,
            'slider_sale' => $row[36] ?? null,
            'campaign_one'=> $row[37] ?? null,
            'campaign_two'=> $row[38] ?? null,
            'campaign_three'=> $row[39] ?? null,
            'campaign_four'=> $row[40] ?? null,
            'status' => $row[41] ?? null,
            'shipping_day' => $row[42] ?? null,
            'shipping_charge' => $row[43] ?? null,
            'shipping_charge_two' => $row[44] ?? null,
            'tax' => $row[45] ?? null,
            'vat' => $row[46] ?? null,
            'admin_id'=> $row[47] ?? null,
            'created_at'=> $row[48] ?? null,
            'updated_at'=> $row[49] ?? null,
        ]);
    }
}
