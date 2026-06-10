<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JourneyModel extends Model
{
    use HasFactory;
    protected $table = 'mst_journeydata';
    // Set your primary key here
    protected $primaryKey = 'JourneyID';
    // If the table does not have timestamps, disable them
    public $timestamps = false;
    // Specify the columns that are fillable
    protected $fillable = [
        'JourneyName',
        'JourneyNameURL',
        'JourneyImage',
        'JourneyYear',
        'SmallDescription',
        'Description',
        'DisplayOrder',
        'ActiveStatus',
        'PostedDate',
        'UpdatedBy',
        'UpdatedOn'
    ];
}