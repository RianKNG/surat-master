<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Disposisi extends Model
{
     use HasFactory;
    // protected $dateFormat='m-d-Y';
    public $incrementing = false;
    protected $guarded = [];
    protected $table = 'disposisi_nota';
    protected $tableKey = ['id'];
    public $timestamps = false;
    protected $fillable = ['username','id','no_disposisi','id_nota_dinas','dari_user',
                           'kepada_user','instruksi','catatan','batas_waktu','prioritas',
                           'status','created_at','nomor_surat'];
}
