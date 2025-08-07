<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
     protected $fillable = [

     "first_name",
     "last_name",
     "date_of_birth",
     "phoneNumber",
     "email",
      "national_id",
     "address"
    
   
  ];
}
