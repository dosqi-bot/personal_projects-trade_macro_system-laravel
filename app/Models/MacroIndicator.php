<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MacroIndicator extends Model
{
    // Mengizinkan kolom ini diisi secara massal (dari API nanti)
    protected $fillable = ['name', 'actual', 'forecast', 'previous', 'release_date', 'impact'];
}
