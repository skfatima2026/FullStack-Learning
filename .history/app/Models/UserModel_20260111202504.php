<?php

namespace App\Models;

class UserModel extends Models
{
    protected $table='users';
    protected $primary_key='id';
    protected $allowedFields=['name', 'email'];
}
?>