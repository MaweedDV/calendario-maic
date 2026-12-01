<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Activity extends Model {
 protected $fillable=['institution_id','created_by','title','starts_at','ends_at','venue','sector','activity_type','theme','audience','description','collaboration_needs','contact_name','contact_position','contact_email','contact_phone','origin','status','maic_agreement','outcomes','status_updated_at'];
 protected function casts():array{return ['starts_at'=>'datetime','ends_at'=>'datetime','status_updated_at'=>'datetime'];}
 public function institution(){return $this->belongsTo(Institution::class);}
 public function collaborators(){return $this->belongsToMany(Institution::class,'activity_institution')->withPivot('contribution','details')->withTimestamps();}
 public function agreements(){return $this->hasMany(Agreement::class);}
 public function logs(){return $this->hasMany(ActivityLog::class)->latest();}
 public function creator(){return $this->belongsTo(User::class,'created_by');}
}
