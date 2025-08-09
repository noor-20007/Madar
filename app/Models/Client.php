<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = [
        'name',
        'contact_person',
        'phone',
        'email',
        'address'
    ];

    public function projects()
    {
        return $this->hasMany(Project::class);
    }
}
