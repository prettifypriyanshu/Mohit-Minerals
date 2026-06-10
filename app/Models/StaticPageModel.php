<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class StaticPageModel extends Model
{
    use HasFactory;
    // Define the table name
    protected $table = 'mst_staticdata';
    // Set your primary key here
    protected $primaryKey = 'StaticPageID';
    // If the table does not have timestamps, disable them
    public $timestamps = false;
    // Specify the columns that are fillable
    protected $fillable = ['StaticPageName', 'StaticPageNameURL', 'StaticPageImage', 'SmallDescription', 'Description', 'ActiveStatus', 'MetaTitle', 'MetaKeywords', 'MetaDescriptions', 'MetaSchema', 'PostedDate', 'UpdatedBy', 'UpdatedOn'];
}