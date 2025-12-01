<?php
use Migrations\AbstractSeed;

/**
 * Vendors seed.
 */
class SortFilesSeed extends AbstractSeed
{
    /**
     * Run Method.
     *
     * Write your database seeder using this method.
     *
     * More information on writing seeds is available here:
     * http://docs.phinx.org/en/latest/seeding.html
     *
     * @return void
     */
    public function run()
    {
        $data = [
            [
                'id' => 1,
                'bin_id' => '1',
                'cd' => '200141',
                'tantou_cd' => '6',
                'kakou_kubun' => '0',
                'shukka_cd' => '0',
                'hanbai_date' => '920127',
                'irisuu' => '35',
                'irisuu_tanni' => '',
                'zaiko_kei' => '',
                'hacchu_kei' => '6',
                'hacchu_number' => '1,1,1,,,1,1,,,,1,,,,2,,1,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,',
                'store_number' => '12,13,14,17,19,22,23,26,27,33,36,37,51,52,53,54,55,56,57,59,62,63,64,65,66,68,69,70,71,72,73,82,83,84,85,86,90,0,0,0,0,0,0,0,0,0,0,0,0,0',
                'origin_cd' => '42',
                'origin_name' => '長崎県産'
            ],
            [
                'id' => 2,
                'bin_id' => '1',
                'cd' => '210098',
                'tantou_cd' => '1',
                'kakou_kubun' => '0',
                'shukka_cd' => '0',
                'hanbai_date' => '920127',
                'irisuu' => '20',
                'irisuu_tanni' => '',
                'zaiko_kei' => '',
                'hacchu_kei' => '25',
                'hacchu_number' => ',,,,,,,,,,,,,,,,,1,,2,2,1,3,3,1,,1,2,1,1,,3,1,1,,2,,,,,,,,,,,,,,',
                'store_number' => '12,13,14,17,19,22,23,26,27,33,36,37,51,52,53,54,55,56,57,59,62,63,64,65,66,68,69,70,71,72,73,82,83,84,85,86,90,0,0,0,0,0,0,0,0,0,0,0,0,0',
                'origin_cd' => '0',
                'origin_name' => ''
            ],
            [
                'id' => 3,
                'bin_id' => '1',
                'cd' => '212117',
                'tantou_cd' => '12',
                'kakou_kubun' => '1',
                'shukka_cd' => '1',
                'hanbai_date' => '920127',
                'irisuu' => '6',
                'irisuu_tanni' => '',
                'zaiko_kei' => '',
                'hacchu_kei' => '97',
                'hacchu_number' => '4,6,3,7,3,4,3,,3,2,8,,8,16,7,4,7,,6,,,6,,,,,,,,,,,,,,,,,,,,,,,,,,,,',
                'store_number' => '12,13,14,17,19,22,23,26,27,33,36,37,51,52,53,54,55,56,57,59,62,63,64,65,66,68,69,70,71,72,73,82,83,84,85,86,90,0,0,0,0,0,0,0,0,0,0,0,0,0',
                'origin_cd' => '42',
                'origin_name' => '長崎県産'
            ]
        ];


        $table = $this->table('t_sort_files');
        $table->insert($data)->save();
    }
}
