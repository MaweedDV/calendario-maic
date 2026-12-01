<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
class User extends Authenticatable {
 use Notifiable;
 protected $fillable=['institution_id','name','email','password','role','active'];
 protected $hidden=['password','remember_token'];
 protected function casts(): array {return ['password'=>'hashed','active'=>'boolean'];}
 public function institution(){return $this->belongsTo(Institution::class);}
 public function canManageAll():bool{return in_array($this->role,['admin','coordinator'],true);}
 public function canManage(Activity $activity):bool{return $this->canManageAll()||($this->institution_id && $this->institution_id===$activity->institution_id);}
}
