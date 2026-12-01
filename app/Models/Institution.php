<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Institution extends Model {protected $fillable=['name','acronym','active'];protected function casts():array{return ['active'=>'boolean'];}public function users(){return $this->hasMany(User::class);}public function activities(){return $this->hasMany(Activity::class);}}
