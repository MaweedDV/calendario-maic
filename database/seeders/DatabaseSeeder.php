<?php
namespace Database\Seeders;
use App\Models\{Institution,User,Activity};
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
class DatabaseSeeder extends Seeder {
 public function run():void {
  $oln=Institution::firstOrCreate(['name'=>'Oficina Local de la Niñez de Puerto Montt'],['acronym'=>'OLN']);
  $municipal=Institution::firstOrCreate(['name'=>'Municipalidad de Puerto Montt'],['acronym'=>'MPM']);
  $adminEmail=env('MAIC_ADMIN_EMAIL','admin@maic.local');
  $adminPassword=env('MAIC_ADMIN_PASSWORD');
  if (!$adminPassword) { $adminPassword=Str::password(20); $this->command->warn('Contraseña inicial (guardar y cambiar): '.$adminPassword); }
  User::firstOrCreate(['email'=>$adminEmail],['name'=>'Administrador MAIC','password'=>$adminPassword,'role'=>'admin','institution_id'=>$oln->id,'active'=>true]);
  $this->command->info('Administrador: '.$adminEmail);
 }
}
