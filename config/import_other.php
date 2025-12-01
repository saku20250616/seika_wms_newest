<?php
return [
    't_furiwake_rows' => [
        'columns' => [
            'center_id',
            'delivery_id',
            'product_cd',
            'staff_cd',
            'kakou_kbn',
            'syukka_cd',
            'syukka_date',
            'irisuu',
            'irisuu_unit',
            'stock_quantity',
            'order_quantity',
            'origin_id',
            'origin_name',
            'from_location_cd',
            'keppin_flg',
            'processed',
            'created',
            'modified',
            'deleted'
        ],
        'has_many' => 't_furiwake_allocations',
        'belongs' => [
            't_keppin_rows' => 'furiwake_row_id',
            't_syukka_shizi_rows' => 'furiwake_row_id',
        ]
    ],
    't_furiwake_allocations' => [
        'columns' => [
            'furiwake_row_id',
            'store_no',
            'quantity',
            'location_cd',
            'created',
            'modified'
        ],
    ],
    't_hacchu_rows' => [
        'columns' => [
            'hacchu_date',
            'seq_no',
            'row_no',
            'nyuka_yotei_date',
            'center_id',
            'vendor_cd',
            'product_cd',
            'origin_id',
            'irisuu',
            'genryo_flg',
            'binshitei_flg',
            'quantity',
            'note',
            'staff_id',
            'commit_flg',
            'created',
            'modified',
            'deleted'
        ],
        'belongs' => [
            't_syukka_shizi_rows' => 'hacchu_row_id'
        ]
    ],
    't_ichiba_kenpin_rows' => [
        'columns' => [
            'syukka_date',
            'center_id',
            'location_cd',
            'vendor_cd',
            'product_cd',
            'origin_id',
            'irisuu',
            'nyuka_date',
            'nyuka_yotei_flg',
            'total',
            'quantity',
            'checked_quantity',
            'dest_location_cd',
            'staff_id',
            'checked_flg',
            'syukka_shizi_row_id',
            'created',
            'modified'
        ]
    ],
    't_keppin_rows' => [
        'columns' => [
            'center_id',
            'vendor_cd',
            'delivery_id',
            'product_cd',
            'staff_cd',
            'syukka_date',
            'irisuu',
            'order_quantity',
            'shortage_quantity',
            'origin_id',
            'furiwake_row_id',
            'processed',
            'created',
            'modified',
            'deleted'
        ],
        'has_many' => 't_keppin_allocations',
        'belongs' => [
            't_syukka_shizi_rows' => 'keppin_row_id'
        ]
    ],
    't_keppin_allocations' => [
        'columns' => [
            'keppin_row_id',
            'store_no',
            'quantity',
            'location_cd',
            'created',
            'modified'
        ]
    ],
    't_mochikaeri_rows' => [
        'columns' => [
            'center_id',
            'hacchu_date',
            'hacchu_seq_no',
            'syukka_date',
            'product_cd',
            'irisuu',
            'origin_id',
            'vendor_cd',
            'from_location_cd',
            'nyuka_date',
            'delivery_id',
            'total',
            'quantity',
            'collect_flg',
            'syukka_shizi_row_id',
            'staff_id',
            'created',
            'modified',
        ]
    ],
    't_nouhin_rows' => [
        'columns' => []
    ],
    't_nyuka_rows' => [
        'columns' => [
            'hacchu_no',
            'nyuka_date',
            'vendor_cd',
            'hacchu_date',
            'seq_no',
            'row_no',
            'center_id',
            'product_cd',
            'origin_id',
            'org_origin_id',
            'irisuu',
            'org_irisuu',
            'genryo_flg',
            'binshitei_flg',
            'quantity',
            'note',
            'tanzaku_num',
            'nyuka_yotei_row_id',
            'checked_flg',
            'created',
            'modified',
            'deleted',
            'location_cd'
        ]
    ],
    't_nyuka_yotei_rows' => [
        'columns' => [
            'hacchu_no',
            'vendor_cd',
            'hacchu_date',
            'seq_no',
            'nyuka_yotei_date',
            'row_no',
            'center_id',
            'location_cd',
            'product_cd',
            'origin_id',
            'irisuu',
            'genryo_flg',
            'binshitei_flg',
            'quantity',
            'unit_cost',
            'note',
            'staff_id',
            'syukka_shizi_row_id',
            'arrived_flg',
            'created',
            'modified',
            'deleted'
        ],
        'has_many' => 't_nyuka_yotei_uchiwake_rows',
        'belongs' => [
            't_syukka_shizi_rows' => ['nyuka_yotei_row_id', 'mochikaeri_yotei_row_id']
        ]
    ],
    't_nyuka_yotei_uchiwake_rows' => [
        'columns' => [
            'nyuka_yotei_row_id',
            'grade',
            'size',
            'quantity',
            'unit_price',
            'created',
            'modified',
            'deleted'
        ]
    ],
    't_stock_rows' => [
        'columns' => [
            'date',
            'center_id',
            'location_cd',
            'nyuka_date',
            'vendor_cd',
            'product_cd',
            'origin_id',
            'irisuu',
            'theory_stock',
            'actualy_stock',
            'adjust_stock',
            'reason_id',
            'created',
            'modified',
            'deleted'
        ]
    ],
    't_syukka_rows' => [
        'columns' => [
            'center_id',
            'hacchu_no',
            'hacchu_date',
            'hacchu_seq_no',
            'syukka_date',
            'product_cd',
            'irisuu',
            'origin_id',
            'vendor_cd',
            'from_location_cd',
            'nyuka_date',
            'delivery_id',
            'total',
            'quantity',
            'pallet_num',
            'collect_flg',
            'syukka_shizi_row_id',
            'staff_id',
            'created',
            'modified'
        ]
    ],
    't_syukka_shizi_rows' => [
        'columns' => [
            'center_id',
            'hacchu_no',
            'hacchu_date',
            'hacchu_seq_no',
            'syukka_date',
            'staff_id',
            'product_cd',
            'irisuu',
            'origin_id',
            'vendor_cd',
            'from_location_cd',
            'nyuka_date',
            'delivery_id',
            'total',
            'stock',
            'print_flg',
            'collect_flg',
            'furiwake_row_id',
            'keppin_row_id',
            'tana_row_id',
            'nyuka_yotei_row_id',
            'mochikaeri_yotei_row_id',
            'hacchu_row_id',
            'orig_origin_id',
            'orig_irisuu',
            'modified_flg',
            'print_row_no',
            'created',
            'modified'
        ],
        'has_many' => 't_syukka_shizi_allocations',
        'belongs' => [
            't_ichiba_kenpin_rows' => 'syukka_shizi_row_id',
            't_syukka_rows' => 'syukka_shizi_row_id',
            't_nyuka_yotei_rows' => 'syukka_shizi_row_id',
            't_mochikaeri_rows' => 'syukka_shizi_row_id',
        ]
    ],
    't_syukka_shizi_allocations' => [
        'columns' => [
            'syukka_shizi_row_id',
            'location_cd',
            'quantity',
            'disable_flg'
        ]
    ],
    't_tana_rows' => [
        'columns' => [
            'center_id',
            'date',
            'location_cd',
            'product_cd',
            'irisuu',
            'origin_id',
            'nyuka_date',
            'vendor_cd',
            'stock',
            'quantity',
            'note',
            'generated_flg',
            'created',
            'modified',
            'deleted'
        ],
        'belongs' => [
            't_syukka_shizi_rows' => 'tana_row_id'
        ]
    ],
    't_work_logs' => [
        'columns' => [
            'work_date',
            'center_id',
            'process_type',
            'staff_id',
            'created',
            'modified'
        ]
    ],
    'm_staffs' => [
        'columns' => [
            'name',
            'store_id',
            'staff_kbn',
            'username',
            'password',
            'disable_flg',
            'created',
            'modified'
        ],
        'has_many' => 'm_profiles',
        'not_has_center_id' => true
    ],
    'm_profiles' => [
        'columns' => [
            'staff_id',
            'center_id',
            'vendor_cd',
            'location_cd',
            'created',
            'modified'
        ]
    ]
];