<?php

namespace App\Model\Models;

class UserModel extends Model
{
    protected $table='users';
    protected $primary_key='id';
    protected $allowedFields=['name', 'email'];
}
?>