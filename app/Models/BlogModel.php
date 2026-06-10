<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class BlogModel extends Model
{
    use HasFactory;
    // Define the table name
    protected $table = 'mst_blogdata'; 
    // Set your primary key here
    protected $primaryKey = 'BlogID'; 
    // If the table does not have timestamps, disable them
    public $timestamps = false;
    // Specify the columns that are fillable
    protected $fillable = ['BlogType', 'BlogName', 'BlogNameURL', 'BlogImage', 'BlogBannerImage', 'Description', 'ActiveStatus', 'MetaTitle', 'MetaKeywords', 'MetaDescriptions', 'MetaSchema', 'PostedDate', 'UpdatedBy', 'UpdatedOn'];
}
