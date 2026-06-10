<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceModel extends Model
{
    use HasFactory;

    // Define the table name
    protected $table = 'mst_servicedata';

    // Set your primary key here
    protected $primaryKey = 'ServiceID';

    // If the table does not have timestamps, disable them
    public $timestamps = false;

    // Specify the columns that are fillable
    protected $fillable = [
        'ServiceName',
        'ServiceNameURL',
        'ServiceImage',
        'ServiceIconImage',
        'DisplayOnHome',
        'ServiceStorage',
        'ServiceOverviewImage',
        'ServiceBannerImage',
        'ServiceBannerImage2',
        'ServiceBannerImage3',
        'ServiceBannerImage4',
        'ServiceTagline',
        'ServiceHeaderTagline',
        'ServiceSpecification',
        'ServiceHeading',
        'ServiceSmallDescription',
        'ServiceOverview',
        'DisplayOrder',
        'ActiveStatus',
        'MetaTitle',
        'MetaKeywords',
        'MetaDescriptions',
        'MetaSchema',
        'PostedDate',
        'CreatedBy',
        'CreatedOn',
        'UpdatedBy',
        'UpdatedOn',
    ];

    public function programs()
    {
        return $this->hasMany('App\Models\ProgramModel', 'ServiceID', 'ServiceID');
    }
}