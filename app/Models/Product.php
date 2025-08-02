<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Maker;

class Product extends Model
{
    use HasFactory;

    /**
     * 一括代入を許可する属性
     */
    protected $fillable = [
        'product_name',
        'company_id',   // ← 外部キー名
        'price',
        'stock',
        'comment',
        'image_path',
    ];

    /**
     * メーカーとのリレーション（1対1）
     */
    public function maker()
    {
        return $this->belongsTo(Maker::class, 'company_id');
    }
}

