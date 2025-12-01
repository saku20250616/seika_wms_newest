<?php
use Migrations\AbstractMigration;

class Initial extends AbstractMigration
{
    public function up()
    {

        $this->table('m_categories')
            ->addColumn('name', 'string', [
                'comment' => '部門名',
                'default' => null,
                'limit' => 30,
                'null' => false,
            ])
            ->addColumn('order_no', 'integer', [
                'comment' => '表示順',
                'default' => null,
                'limit' => 11,
                'null' => false,
            ])
            ->addColumn('disable_flg', 'boolean', [
                'comment' => '有効／無効',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'comment' => '作成日時',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('modified', 'datetime', [
                'comment' => '更新日時',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('deleted', 'datetime', [
                'comment' => '削除日時',
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->create();

        $this->table('m_centers')
            ->addColumn('name', 'string', [
                'comment' => 'センタ名',
                'default' => null,
                'limit' => 20,
                'null' => false,
            ])
            ->addColumn('zip', 'string', [
                'comment' => '郵便番号',
                'default' => null,
                'limit' => 10,
                'null' => false,
            ])
            ->addColumn('address1', 'string', [
                'comment' => '住所1',
                'default' => null,
                'limit' => 60,
                'null' => false,
            ])
            ->addColumn('address2', 'string', [
                'comment' => '住所2',
                'default' => null,
                'limit' => 60,
                'null' => false,
            ])
            ->addColumn('tel', 'string', [
                'comment' => '電話番号',
                'default' => null,
                'limit' => 15,
                'null' => false,
            ])
            ->addColumn('fax', 'string', [
                'comment' => 'FAX番号',
                'default' => null,
                'limit' => 15,
                'null' => false,
            ])
            ->addColumn('order_no', 'integer', [
                'comment' => '表示順',
                'default' => null,
                'limit' => 11,
                'null' => false,
            ])
            ->addColumn('disable_flg', 'boolean', [
                'comment' => '有効／無効',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'comment' => '作成日時',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('modified', 'datetime', [
                'comment' => '更新日時',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('deleted', 'datetime', [
                'comment' => '削除日時',
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->create();

        $this->table('m_deliveries')
            ->addColumn('name', 'string', [
                'comment' => '便名',
                'default' => null,
                'limit' => 20,
                'null' => false,
            ])
            ->addColumn('disable_flg', 'boolean', [
                'comment' => '有効／無効',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'comment' => '作成日時',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('modified', 'datetime', [
                'comment' => '更新日時',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('deleted', 'datetime', [
                'comment' => '削除日時',
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->create();

        $this->table('m_groups')
            ->addColumn('name', 'string', [
                'comment' => 'グループ名',
                'default' => null,
                'limit' => 40,
                'null' => false,
            ])
            ->addColumn('category_id', 'integer', [
                'comment' => '部門ID',
                'default' => null,
                'limit' => 11,
                'null' => false,
            ])
            ->addColumn('order_no', 'integer', [
                'comment' => '表示順',
                'default' => null,
                'limit' => 11,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'comment' => '作成日時',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('modified', 'datetime', [
                'comment' => '更新日時',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('deleted', 'datetime', [
                'comment' => '削除日時',
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                [
                    'category_id',
                ]
            )
            ->create();

        $this->table('m_origins')
            ->addColumn('name', 'string', [
                'comment' => '産地名',
                'default' => null,
                'limit' => 60,
                'null' => false,
            ])
            ->addColumn('order_no', 'integer', [
                'comment' => '表示順',
                'default' => null,
                'limit' => 11,
                'null' => false,
            ])
            ->addColumn('disable_flg', 'boolean', [
                'comment' => '有効／無効',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'comment' => '作成日時',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('modified', 'datetime', [
                'comment' => '更新日時',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('deleted', 'datetime', [
                'comment' => '削除日時',
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->create();

        $this->table('m_products')
            ->addColumn('cd', 'string', [
                'comment' => '商品コード',
                'default' => null,
                'limit' => 6,
                'null' => false,
            ])
            ->addColumn('name', 'string', [
                'comment' => '商品名（漢字）',
                'default' => null,
                'limit' => 60,
                'null' => false,
            ])
            ->addColumn('kana', 'string', [
                'comment' => '商品名（カナ）',
                'default' => null,
                'limit' => 80,
                'null' => false,
            ])
            ->addColumn('category_id', 'integer', [
                'comment' => '部門ID',
                'default' => null,
                'limit' => 11,
                'null' => false,
            ])
            ->addColumn('group_id', 'integer', [
                'comment' => 'グループID',
                'default' => null,
                'limit' => 11,
                'null' => false,
            ])
            ->addColumn('irisuu', 'decimal', [
                'comment' => '入数',
                'default' => '0.00',
                'null' => false,
                'precision' => 4,
                'scale' => 2,
            ])
            ->addColumn('disable_flg', 'boolean', [
                'comment' => '有効／無効',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'comment' => '作成日時',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('modified', 'datetime', [
                'comment' => '更新日時',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('deleted', 'datetime', [
                'comment' => '削除日時',
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                [
                    'cd',
                ],
                ['unique' => true]
            )
            ->addIndex(
                [
                    'category_id',
                ]
            )
            ->addIndex(
                [
                    'group_id',
                ]
            )
            ->create();

        $this->table('m_staffs')
            ->addColumn('name', 'string', [
                'comment' => '担当者名',
                'default' => null,
                'limit' => 20,
                'null' => false,
            ])
            ->addColumn('store_id', 'integer', [
                'comment' => '店舗ID',
                'default' => null,
                'limit' => 11,
                'null' => false,
            ])
            ->addColumn('staff_kbn', 'integer', [
                'comment' => '担当区分',
                'default' => null,
                'limit' => 11,
                'null' => false,
            ])
            ->addColumn('username', 'string', [
                'comment' => 'ログインID',
                'default' => null,
                'limit' => 15,
                'null' => true,
            ])
            ->addColumn('password', 'string', [
                'comment' => 'パスワード',
                'default' => null,
                'limit' => 100,
                'null' => true,
            ])
            ->addColumn('disable_flg', 'boolean', [
                'comment' => '有効／無効',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'comment' => '作成日時',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('modified', 'datetime', [
                'comment' => '更新日時',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('deleted', 'datetime', [
                'comment' => '削除日時',
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->create();

        $this->table('m_stores')
            ->addColumn('name', 'string', [
                'comment' => '店舗名',
                'default' => null,
                'limit' => 20,
                'null' => false,
            ])
            ->addColumn('zip', 'string', [
                'comment' => '郵便番号',
                'default' => null,
                'limit' => 10,
                'null' => false,
            ])
            ->addColumn('address1', 'string', [
                'comment' => '住所1',
                'default' => null,
                'limit' => 60,
                'null' => false,
            ])
            ->addColumn('address2', 'string', [
                'comment' => '住所2',
                'default' => null,
                'limit' => 60,
                'null' => false,
            ])
            ->addColumn('tel', 'string', [
                'comment' => '電話番号',
                'default' => null,
                'limit' => 15,
                'null' => false,
            ])
            ->addColumn('fax', 'string', [
                'comment' => 'FAX番号',
                'default' => null,
                'limit' => 15,
                'null' => false,
            ])
            ->addColumn('disable_flg', 'boolean', [
                'comment' => '有効／無効',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'comment' => '作成日時',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('modified', 'datetime', [
                'comment' => '更新日時',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('deleted', 'datetime', [
                'comment' => '削除日時',
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->create();

        $this->table('m_vendors')
            ->addColumn('name', 'string', [
                'comment' => '仕入先名',
                'default' => null,
                'limit' => 20,
                'null' => false,
            ])
            ->addColumn('zip', 'string', [
                'comment' => '郵便番号',
                'default' => null,
                'limit' => 10,
                'null' => false,
            ])
            ->addColumn('address1', 'string', [
                'comment' => '住所1',
                'default' => null,
                'limit' => 60,
                'null' => false,
            ])
            ->addColumn('address2', 'string', [
                'comment' => '住所2',
                'default' => null,
                'limit' => 60,
                'null' => false,
            ])
            ->addColumn('tel', 'string', [
                'comment' => '電話番号',
                'default' => null,
                'limit' => 15,
                'null' => false,
            ])
            ->addColumn('fax', 'string', [
                'comment' => 'FAX番号',
                'default' => null,
                'limit' => 15,
                'null' => false,
            ])
            ->addColumn('email', 'string', [
                'comment' => 'メールアドレス',
                'default' => null,
                'limit' => 100,
                'null' => true,
            ])
            ->addColumn('disable_flg', 'boolean', [
                'comment' => '有効／無効',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'comment' => '作成日時',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('modified', 'datetime', [
                'comment' => '更新日時',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('deleted', 'datetime', [
                'comment' => '削除日時',
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->create();

        $this->table('m_warehouses')
            ->addColumn('name', 'string', [
                'comment' => '倉庫名',
                'default' => null,
                'limit' => 20,
                'null' => false,
            ])
            ->addColumn('center_id', 'integer', [
                'comment' => 'センタID',
                'default' => null,
                'limit' => 11,
                'null' => false,
            ])
            ->addColumn('order_no', 'integer', [
                'comment' => '表示順',
                'default' => null,
                'limit' => 11,
                'null' => false,
            ])
            ->addColumn('disable_flg', 'boolean', [
                'comment' => '有効／無効',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'comment' => '作成日時',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('modified', 'datetime', [
                'comment' => '更新日時',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('deleted', 'datetime', [
                'comment' => '削除日時',
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->create();

        $this->table('t_hacchu')
            ->addColumn('hacchu_date', 'date', [
                'comment' => '発注日',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('hacchu_no', 'integer', [
                'comment' => '発注No',
                'default' => null,
                'limit' => 11,
                'null' => false,
            ])
            ->addColumn('vendor_id', 'integer', [
                'comment' => '仕入先ID',
                'default' => '0',
                'limit' => 11,
                'null' => false,
            ])
            ->addColumn('nyuka_date', 'date', [
                'comment' => '入荷日',
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('staff_id', 'integer', [
                'comment' => '担当者ID',
                'default' => '0',
                'limit' => 11,
                'null' => false,
            ])
            ->addColumn('status', 'integer', [
                'comment' => 'ステータス',
                'default' => '0',
                'limit' => 11,
                'null' => false,
            ])
            ->addColumn('bikou', 'string', [
                'comment' => '備考',
                'default' => null,
                'limit' => 50,
                'null' => true,
            ])
            ->addColumn('created', 'datetime', [
                'comment' => '作成日時',
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('modified', 'datetime', [
                'comment' => '更新日時',
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('deleted', 'datetime', [
                'comment' => '削除日時',
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                [
                    'hacchu_date',
                    'hacchu_no',
                ],
                ['unique' => true]
            )
            ->create();

        $this->table('t_hacchu_rows')
            ->addColumn('hacchu_id', 'integer', [
                'comment' => '発注ID',
                'default' => null,
                'limit' => 11,
                'null' => false,
            ])
            ->addColumn('hacchu_date', 'date', [
                'comment' => '発注日',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('hacchu_no', 'integer', [
                'comment' => '発注No',
                'default' => null,
                'limit' => 11,
                'null' => false,
            ])
            ->addColumn('row_no', 'integer', [
                'comment' => '明細No',
                'default' => null,
                'limit' => 11,
                'null' => false,
            ])
            ->addColumn('center_id', 'integer', [
                'comment' => 'センタID',
                'default' => '0',
                'limit' => 11,
                'null' => false,
            ])
            ->addColumn('product_cd', 'integer', [
                'comment' => '商品CD',
                'default' => '0',
                'limit' => 11,
                'null' => false,
            ])
            ->addColumn('origin_id', 'integer', [
                'comment' => '産地ID',
                'default' => '0',
                'limit' => 11,
                'null' => true,
            ])
            ->addColumn('irisuu', 'decimal', [
                'comment' => '入数',
                'default' => '0.00',
                'null' => true,
                'precision' => 4,
                'scale' => 2,
            ])
            ->addColumn('genryo_flg', 'boolean', [
                'comment' => '原料分',
                'default' => false,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('binshitei_flg', 'boolean', [
                'comment' => '便指定',
                'default' => false,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('quantity', 'decimal', [
                'comment' => '発注数量',
                'default' => '0.00',
                'null' => false,
                'precision' => 6,
                'scale' => 2,
            ])
            ->addColumn('created', 'datetime', [
                'comment' => '作成日時',
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('modified', 'datetime', [
                'comment' => '更新日時',
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('deleted', 'datetime', [
                'comment' => '削除日時',
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                [
                    'hacchu_date',
                    'hacchu_no',
                    'row_no',
                ],
                ['unique' => true]
            )
            ->addIndex(
                [
                    'hacchu_id',
                ]
            )
            ->create();
    }

    public function down()
    {
        $this->dropTable('m_categories');
        $this->dropTable('m_centers');
        $this->dropTable('m_deliveries');
        $this->dropTable('m_groups');
        $this->dropTable('m_origins');
        $this->dropTable('m_products');
        $this->dropTable('m_staffs');
        $this->dropTable('m_stores');
        $this->dropTable('m_vendors');
        $this->dropTable('m_warehouses');
        $this->dropTable('t_hacchu');
        $this->dropTable('t_hacchu_rows');
    }
}
