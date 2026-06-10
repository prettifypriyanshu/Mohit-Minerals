<?php



namespace App\Models;



use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;



class JobCategoryModel extends Model

{

    use HasFactory;

    protected $table = 'mst_jobcategorydata'; 



    // Set your primary key here

    protected $primaryKey = 'JobCategoryID'; 

    

    // If the table does not have timestamps, disable them

    public $timestamps = false;

    

    // Specify the columns that are fillable

    protected $fillable = ['JobCategoryName', 'JobCategoryLocation','JobCategoryDescription', 'DisplayOrder', 'ActiveStatus', 'PostedDate', 'UpdatedBy', 'UpdatedOn'];

}