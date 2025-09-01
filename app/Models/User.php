<?php

namespace App\Models;

use App\Models\Scopes\UserDetail;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Builder;
#[ScopedBy([UserDetail::class])]

class User extends Model
{
    public function posts(){
        return $this->hasMany(Post::class);
    }

    // Global Scopes Second Method via scope file

    // protected static function booted(): void{
    //     static::addGlobalScope(new UserDetail);
        
    // }

    // Global Scopes First Method
    
    // protected static function booted(): void{
    //     static::addGlobalScope('userdetail', function(Builder $builder){
    //         $builder->where('status', 1);
    //     });
    // }

    
   
    // Local Scopes

    // public function scopeActive($query){
    //     return $query->where('status', 1);
    // }

    public function scopeCity($query, $cityName){
        return $query->where('city', $cityName);
    }

    // public function scopeCity($query, $cityName){
    //     return $query->whereIn('city', $cityName);
    // }

    public function scopeSort($query){
        return $query->orderBy('name','asc');
    }
}
