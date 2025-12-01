<?php
if (! defined('PRINT_CSV_DIR')) {
    if (PHP_OS == 'WIN32' || PHP_OS == 'WINNT') {
        define('PRINT_CSV_DIR', 'C:\print');
    } else {
        define('PRINT_CSV_DIR', '/home/print_user');
    }
}

return [
//    'PRINT_BASE_DIR' => '/home/print',
    'SeikaSystem' => [
        'StoragePath' => [
            '341' => '/home/hiroshima',
            '401' => '/home/fukuoka',
            '402' => '/home/fukuoka2'
        ],
        'Upload' => [
            'Path' => [
                'SyukkaJisseki' => 'upcsv' . DS . 'SEIKASJ.csv',
                'TanaJisseki' => 'upcsv' . DS . 'SEIKATANA.csv',
                'SHIHARAI' => 'upcsv' . DS . 'SEIKASR.csv',
            ]
        ],
        'Import' => [
            'Path' => [
                'TANAOROSHI' => 'getcsv' . DS . 'SEIKATANA.TXT',
                'FURIWAKE'   => 'getcsv' . DS . 'SEIKASY.csv',
                'KEPPIN'     => 'getcsv' . DS . 'SEIKASK.csv',
//                'PRODUCTS'   => 'getcsv' . DS . 'SEIKAMR1.CSV',
                'PRODUCTS'   => 'getcsv' . DS . 'seikawms.csv',
                'STORE_ORDERS' => 'getcsv' . DS . 'hachu.csv', // 店舗発注CSV
            ]
        ],
        /** 2021-09-04コメントアウト旧バージョン設定ここから
        'print' => [
            'path' => [
                'out01'  => PRINT_CSV_DIR . DS . 'out01' . DS,
                'out02'  => PRINT_CSV_DIR . DS . 'out02' . DS,
                'out03'  => PRINT_CSV_DIR . DS . 'out03' . DS,
                'out04'  => PRINT_CSV_DIR . DS . 'out04' . DS,
                'out05'  => PRINT_CSV_DIR . DS . 'out05' . DS,
                'out06'  => PRINT_CSV_DIR . DS . 'out06' . DS,
                'out07'  => PRINT_CSV_DIR . DS . 'out07' . DS,
                'out08'  => PRINT_CSV_DIR . DS . 'out08' . DS,
                'out09'  => PRINT_CSV_DIR . DS . 'out09' . DS,
                'out10'  => PRINT_CSV_DIR . DS . 'out10' . DS,
                'out11'  => PRINT_CSV_DIR . DS . 'out11' . DS,
                'out12'  => PRINT_CSV_DIR . DS . 'out12' . DS,
            ]
        ],
        'upload' => [
            'path' => [
                'SYUKKA'     => PRINT_CSV_DIR . DS . 'upcsv' . DS . 'SEIKASJ.csv',
                'TANAOROSHI' => PRINT_CSV_DIR . DS . 'upcsv' . DS . 'SEIKATANA.csv',
                'SHIHARAI'   => PRINT_CSV_DIR . DS . 'upcsv' . DS . 'SEIKASR.csv',
            ],
        ],
        'import' => [
            'path' => [
                'TANAOROSHI' => PRINT_CSV_DIR . DS . 'getcsv' . DS . 'SEIKATANA.TXT',
//              'FURIWAKE'   => PRINT_CSV_DIR . DS . 'getcsv' . DS . 'PVSJM.CSV',
//              'KEPPIN'     => PRINT_CSV_DIR . DS . 'getcsv' . DS . 'seikahat.CSV',
                'FURIWAKE'   => PRINT_CSV_DIR . DS . 'getcsv' . DS . 'SEIKASY.csv',
                'KEPPIN'     => PRINT_CSV_DIR . DS . 'getcsv' . DS . 'SEIKASK.csv',
                'PRODUCTS'   => PRINT_CSV_DIR . DS . 'getcsv' . DS . 'SEIKAMR1.CSV',
            ]
        ],
        *　旧バージョン設定ここまで */

        'vendor' => [
            'zaiko_cd' => [
                '001' => '9999',   // 倉庫在庫のベンダーCD
                '002' => '5963',   // 市場在庫のベンダーCD
                '003' => '8888',   // 加工場在庫のベンダーCD,
                '004' => '8889',   // 中間加工場のベンダーCD
            ]
        ]
    ]
];