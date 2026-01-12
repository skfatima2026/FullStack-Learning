<?php

namespace App\Models;

public UserModel extends Model()
{
    protected $table='users';
    protected $primary_key='id';
    protected $allowedFields=['name', 'email'];
}
?>