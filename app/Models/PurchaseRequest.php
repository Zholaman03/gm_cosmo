<?php
namespace App\Models;use Illuminate\Database\Eloquent\Model;use Illuminate\Database\Eloquent\Relations\BelongsTo;
class PurchaseRequest extends Model{public const STATUSES=['new'=>'Новая','processing'=>'В обработке','confirmed'=>'Подтверждена','cancelled'=>'Отменена'];protected $fillable=['product_id','product_name','product_sku','customer_name','customer_phone','quantity','comment','status'];protected $casts=['quantity'=>'integer'];public function product():BelongsTo{return $this->belongsTo(Product::class);} }
