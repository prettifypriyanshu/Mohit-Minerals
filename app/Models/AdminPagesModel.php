<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class AdminPagesModel extends Model
{
    use HasFactory;
    // Define the table name
    protected $table = 'mst_pagedata'; 
    // Set your primary key here
    protected $primaryKey = 'PageID'; 
    // If the table does not have timestamps, disable them
    public $timestamps = false;
    // Specify the columns that are fillable
    protected $fillable = ['MenuHeader', 'PageName', 'PageUrl', 'Icone', 'ActiveStatus', 'ShowOnMenu', 'DisplayOrder', 'PostedDate', 'UpdatedBy', 'UpdatedOn'];

    public function permissions()
    {
        return $this->hasMany(PageUserPermission::class, 'PageID', 'PageID');
    }
}
