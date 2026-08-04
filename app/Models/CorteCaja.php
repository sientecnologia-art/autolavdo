<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CorteCaja extends Model
{
    protected $fillable = ['fecha','usuario_id','total_ingresos','total_servicios'];

    public function usuario()
    {
        return $this->belongsTo(User::class);
    }
}
