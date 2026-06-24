<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Imovel extends Model
{
    protected $table = 'pe_area_imovel';
    protected $primaryKey = 'gid';
    public $timestamps = false;
}

