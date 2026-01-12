<?php

namespace App\Models;

class UserModel extends s
{
    protected $table='users';
    protected $primary_key='id';
    protected $allowedFields=['name', 'email'];
}
?>