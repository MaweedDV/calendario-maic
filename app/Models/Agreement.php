<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Agreement extends Model {protected $fillable=['activity_id','institution_id','created_by','description','responsible','due_at','completed'];protected function casts():array{return ['completed'=>'boolean','due_at'=>'date'];}public function institution(){return $this->belongsTo(Institution::class);}}
