<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class NewsLetterModel extends Model
{
    use HasFactory;
    protected $table = 'mst_newsletterdata';
    // Set your primary key here
    protected $primaryKey = 'NewsLetterID';
    // If the table does not have timestamps, disable them
    public $timestamps = false;
    // Specify the columns that are fillable
    protected $fillable = [
        'NewsLetterName', 'NewsLetterNameURL', 'NewsLetterImage', 'NewsLetterBrochure', 'NewsLetterThirdParty', 'DisplayOrder', 'ActiveStatus', 'PostedDate', 'UpdatedBy', 'UpdatedOn'
    ];
}
