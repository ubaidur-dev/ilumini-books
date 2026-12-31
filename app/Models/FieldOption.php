<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FieldOption extends Model
{
    use SoftDeletes;
    
    protected $fillable = ['page_section_field_id', 'option_label', 'option_value', 'order'];
}
