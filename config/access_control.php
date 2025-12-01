<?php
if (!defined('STAFF_KBN_ADMIN')) {
    define('STAFF_KBN_ADMIN', 1);
}
if (!defined('STAFF_KBN_ICHIBA')) {
    define('STAFF_KBN_ICHIBA', 100);
}
if (!defined('STAFF_KBN_KAKOUJYOU')) {
    define('STAFF_KBN_KAKOUJYOU', 60);
}
if (!defined('STAFF_KBN_KAKOUJYOU_PC')) {
    define('STAFF_KBN_KAKOUJYOU_PC', 65);
}
if (!defined('STAFF_KBN_VENDOR')) {
    define('STAFF_KBN_VENDOR', 300);
}
if (!defined('STAFF_KBN_TANA_SAKUSEI_SP')) {
    define('STAFF_KBN_TANA_SAKUSEI_SP', 150);
}

return [
    'AccessControl' => [
        'Roles' => [
            1 => ['name' => 'システム管理者(PC)', 'type' => 'PC'],
            10 => ['name' => '本部(PC)', 'type' => 'PC'],
            50 => ['name' => '本部検品1(タブレット)', 'type' => 'mobile', 'route' => '/honbu'],
            STAFF_KBN_KAKOUJYOU => ['name' => '加工場担当(タブレット)', 'type' => 'mobile', 'route' => '/honbu'],
            STAFF_KBN_KAKOUJYOU_PC => ['name' => '加工場担当（PC）', 'type' => 'pc', 'route' => '/tanas/input'],
            70 => ['name' => '本部検品2(タブレット)', 'type' => 'mobile', 'route' => '/honbu'],
            20 => ['name' => '市場バイヤー(PC)', 'type' => 'PC'],
            STAFF_KBN_ICHIBA => ['name' => '市場集品担当(タブレット)', 'type' => 'mobile', 'route' => '/ichiba'],
            30 => ['name' => '本部情報システム(PC)', 'type' => 'PC'],
            STAFF_KBN_VENDOR => ['name' => 'ベンダー担当者', 'type' => 'PC', 'route' => '/nyuka-yotei/form'],
            STAFF_KBN_TANA_SAKUSEI_SP => ['name' => '棚卸データ作成(スマホ)', 'type' => 'sp', 'route' => '/mobile/tana/form'],
        ]
    ]
];