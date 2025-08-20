<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;


class Restaurants extends Model
{
    use Notifiable, HasRoles;

    protected $fillable = [
        'name', 'phone', 'email', 'password', 'address', 'rating', 'open_time', 'close_time', 'expire_date', 'status'
    ];
}
