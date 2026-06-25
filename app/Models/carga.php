<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class carga extends Model
{
    protected $table = "carga";
    protected $primaryKey = "id";
    protected $keyType = "integer";
    public $incrementing = false;
    public $timestamps = false;
    protected $fillable = ["id","nombre","documento","estado"];

}