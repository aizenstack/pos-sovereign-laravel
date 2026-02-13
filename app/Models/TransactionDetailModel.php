<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionDetailModel extends Model
{
    use HasFactory;

    protected $table = 'transaction_details';
    protected $guarded = ['id'];

    public function transaction()
    {
        return $this->belongsTo(TransactionModel::class, 'transaction_id');
    }

    public function product()
    {
        return $this->belongsTo(ProductModel::class, 'product_id');
    }
}
