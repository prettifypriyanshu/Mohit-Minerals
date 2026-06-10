<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IndustryModel extends Model
{
    use HasFactory;
    protected $table = 'mst_industrydata';
    // Set your primary key here
    protected $primaryKey = 'IndustryID';
    // If the table does not have timestamps, disable them
    public $timestamps = false;
    // Specify the columns that are fillable
    protected $fillable = [
        'IndustryName',
        'IndustryNameURL',
        'IndustryImage',
        'DisplayOrder',
        'ActiveStatus',
        'PostedDate',
        'UpdatedBy',
        'UpdatedOn'
    ];
}
