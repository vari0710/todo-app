<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        "conpleted",
    ];
     /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $dates = ["created_at" , "update_at"];
}
