<?php



namespace App\Models;



use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;



class CareerModel extends Model

{

    use HasFactory;

    // Define the table name if it's not the plural form of the model name

    protected $table = 'mst_careerdata'; // Ensure this matches your actual table name in MySQL



    // Define which attributes are mass assignable

    protected $fillable = ['JobCategoryID', 'FullName', 'EmailID', 'PhoneNo', 'Message', 'Resume',  'PostedDate', 'IsRead'];



    // Optionally, define the primary key if it's not 'id'

    protected $primaryKey = 'CareerID'; // Adjust if your primary key is named differently



    // Indicate that the primary key is an integer

    protected $keyType = 'int';



    // Disable timestamps if you're not using them

    public $timestamps = false;

}