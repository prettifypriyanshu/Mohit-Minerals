<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class PageUserPermission extends Model
{
    protected $table = 'mst_pageuserpermission';
    protected $primaryKey = 'PageUserPermissionID'; // change if different
    public $timestamps = false;
    protected $fillable = [
        'PageID',
        'RoleID',
        'ReadOnly',
        'AddOnly',
        'ModifiedOnly',
        'DeleteOnly',
        'ActiveStatus'
    ];
    // 🔥 Relationship
    public function page()
    {
        return $this->belongsTo(AdminPagesModel::class, 'PageID', 'PageID');
    }
}