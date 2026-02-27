<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Category;

class Property extends Model
{
    use HasFactory;

    protected $fillable = [
        'agent_id',
        'category_id',
        'title',
        'slug',
        'description',
        'price',
        'location',
        'address',
        'image',
        'is_featured',
        'status'
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    // Property belongs to Category
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    // Property belongs to Agent (User)
    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }
}