<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceIndustryModel extends Model
{
    use HasFactory;

    protected $table = 'mst_serviceindustrydata';

    protected $primaryKey = 'ServiceIndustryID';

    public $timestamps = false;

    protected $fillable = ['ServiceIndustryID', 'ServiceID', 'IndustryID'];

    public function industry()
    {
        return $this->belongsTo('App\Models\IndustryModel', 'IndustryID', 'IndustryID')
            ->select('IndustryID', 'IndustryName', 'IndustryNameURL', 'IndustryImage', 'ActiveStatus');
    }
}