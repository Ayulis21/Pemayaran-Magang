<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tagihan extends Model
{
    protected $table = 'tagihan';
    
    protected $fillable = [
        'langganan_id',
        'status',
        'payment_reference',
        'payment_url',
        'snap_token',
        'nominal'
    ];
    public function langganan(){
        return $this->belongsTo(Langganan::class);
    }
}