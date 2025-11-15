<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Partner extends Model
{
 protected $fillable =[
    'organization_name',
    'contact_or_email',
    'short_description',
    'image',
 ];
}
