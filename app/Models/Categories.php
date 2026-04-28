<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Categories extends Model
{  use HasFactory, Notifiable ,SoftDeletes;
    protected $table = 'categories';

    protected $fillable = [
        'name',
        'description',
        'slug',
        'parent_id',
        'logo_image',
        'status'



    ];

    public static function rules($id = 0)
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'parent_id' => 'nullable|exists:categories,id',
            'status' => 'required|in:active,inactive',

        ];
    }




}
