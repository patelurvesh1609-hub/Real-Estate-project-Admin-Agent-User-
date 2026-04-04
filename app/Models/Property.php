<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Category;
use App\Models\PropertyRating;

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

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    // ✅ IMPORTANT (this was missing / wrong)
    public function ratings()
    {
        return $this->hasMany(PropertyRating::class, 'property_id');
    }
}