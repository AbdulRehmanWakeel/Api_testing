<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GroupMaster extends Model
{
    protected $table = 'group_master'; 
    protected $fillable = [
        'GroupID',
        'Description',
        'Selected',
        'CreatedBy',
        'CreatedOn',
        'LastChangedBy',
        'LastChangedOn',
        'user_id',
        'third_party_id',
        'store_id',
    ];
}

