<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class DatabaseSeeder extends Seeder {
 public function run(): void {
  $data=json_decode(file_get_contents(database_path('catalog.json')),true,512,JSON_THROW_ON_ERROR);
  DB::transaction(function() use($data){foreach($data['TOPIK'] as $i=>$topic){$id=$topic['id'];DB::table('topics')->updateOrInsert(['id'=>$id],['position'=>$i,'metadata'=>json_encode($topic,JSON_UNESCAPED_UNICODE)]);foreach($data['BANK'][$id] as $j=>$q){DB::table('questions')->updateOrInsert(['topic_id'=>$id,'position'=>$j],['difficulty'=>$q[0],'question'=>$q[1],'options'=>json_encode($q[2],JSON_UNESCAPED_UNICODE),'correct_index'=>$q[3],'explanation'=>$q[4],'hint'=>$q[5]]);}}});
 }
}
