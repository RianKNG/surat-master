<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DisposisiNota extends Model
{
    use HasFactory;
    protected $fillable = ['nomor_disposisi','id_nota_dinas','dari_user','kepada_user', 'instruksi', 'catatan','batas_waktu','prioritas','status','created_at','updated_at'];
}
