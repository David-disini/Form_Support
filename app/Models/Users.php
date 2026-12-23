<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Users extends Authenticatable
{
    use Notifiable;
    protected $connection = "mysql";
    protected $primaryKey = 'id';
    protected $table = "form_support";
    public $incrementing = true;
    public $timestamps = true;
}
