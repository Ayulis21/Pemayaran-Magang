<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    protected $table = 'layanan';
    
    protected $fillable = [
        'name',
        'description',
        'price',
        'type',
        'rek_tujuan',
        'duration',
        'date_start',
        'status_registration'
    ];
    public function langganan(){
        return $this->hasMany(Langganan::class);
    }
}