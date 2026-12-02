<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReconcileLine extends Model
{
    protected $table = 'reconcile_lines';

    protected $fillable = ['bank_line', 'book_line', 'amount', 'cleared'];

    protected $casts = ['amount' => 'decimal:2', 'cleared' => 'boolean'];
}
