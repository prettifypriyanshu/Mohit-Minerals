<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class AdminLoginModel extends Model
{
    use HasFactory;
    // Define the table name
    protected $table = 'mst_userdata'; 
    protected $primaryKey = 'loginID';
    // If the table does not have timestamps like `created_at` and `updated_at`, set this property to false
    public $timestamps = false;
    // Specify the columns that are fillable
    protected $fillable = [
        'FullName',
        'EmailID',
        'PhoneNumber',
        'ProfileImage',
        'UserName',
        'Passwords',
        'ActiveStatus',
        'RegisterDate',
        'UpdatedBy',
        'UpdatedOn'
    ];
}
