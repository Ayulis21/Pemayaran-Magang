<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Langganan extends Model
{
    protected $table = 'langganan';
    
    protected $fillable = [
        'user_id',
        'layanan_id',
        'status',
        'start_date',
        'end_date',
        'duration',
        'total_tagihan',
        'nama_lengkap',
        'ttl',
        'jenis_kelamin',
        'alamat',
        'no_wa',
        'email',
        'pendidikan_terakhir',
        'instansi_pendidikan',
        'program_studi',
        'scan_identitas',
        'cv',
        'surat_pengantar_magang',
        'pas_foto'
    ];

    public function tagihan(){
        return $this->hasMany(Tagihan::class);
    }
    public function layanan(){
        return $this->belongsTo(Layanan::class);
    }
    public function user(){
        return $this->belongsTo(User::class);
    }
}