<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ActivityLog extends Model {public $timestamps=false;protected $fillable=['activity_id','user_id','action','changes','created_at'];protected function casts():array{return ['changes'=>'array','created_at'=>'datetime'];}public function user(){return $this->belongsTo(User::class);}}
