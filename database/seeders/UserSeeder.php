<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \App\Models\User::truncate();
        
        $this->command->info("信用金庫のデータを読み込みます");

        $splFileObject = new \SplFileObject(__DIR__ . '/../data/shinkin_data.csv');
        $splFileObject->setFlags(
            \SplFileObject::READ_CSV |//行末の改行を読み飛ばします。
            \SplFileObject::READ_AHEAD |//先読み/巻き戻しで読み出します。
            \SplFileObject::SKIP_EMPTY |//ファイルの空行を読み飛ばします。期待通りに動作させるには、READ_AHEAD フラグを有効にしないといけません。
            \SplFileObject::DROP_NEW_LINE//CSV 列として行を読み込みます。
        );

        $count = 0;
        foreach( $splFileObject as $row ) {
            //BOMを削除
            if ($count === 0 ){
                $row = preg_replace('/^\xEF\xBB\xBF/', '', $row );
            }
            
            $bank_code = trim($row[0]);
            $bank_name = trim($row[1]);
            $user_id = 'shinkin' . $bank_code;
            $password = 'kikin' . substr($bank_code, -3, 3);
            
            \App\Models\User::create([
                'user_id' => $user_id,
                'bank_code' => $bank_code,
                'bank_name' => $bank_name,
                'password' => $password,//ハッシュ化する場合はHash::make($password),
            ]);
            $count++;
        }

        $this->command->info("信用金庫を{$count}件、挿入しました");

    }
}
