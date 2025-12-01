<?php
/** @var \Cake\View\Helper\HtmlHelper $Html */
/** @var array $centers */
/** @var string $date */
/** @var string $currentCenterId */
/** @var object $currentCenter */
/** @var \App\View\Helper\SyukkaResultsHelper $SyukkaResults */
/** @var array $syukkaShiziCounts */
/** @var array $syukkaShiziTotals */
/** @var array $nyukaYoteiCounts */
/** @var array $nyukaYoteiTotals */
/** @var array $bumonList */
/** @var \Cake\Collection\Collection $deliveries */

$this->extend('../layout/Extend/public');

$this->assign('title', '物流情報');

$this->Html->script([
    'bootstrap/datepicker/bootstrap-datepicker.min',
    'bootstrap/datepicker/locales/bootstrap-datepicker.ja.min',
    'common',
    'vendor.bundle',
    'Menu/menu.bundle',
], ['block' => 'script']);

$this->Html->css([
    'bootstrap/datepicker/bootstrap-datepicker3.standalone',
    'Top/top'
], ['block' => 'css'])
?>
<section class="content-header row">
    <div class="col col-sm-8">
        <span class="h2" style="margin-right:10px"><?php echo $this->Time->format($date, 'yyyy/MM/dd') ?> <?php echo $currentCenter ? $currentCenter->name : '' ?></span>
        <span class="h3" style="margin-right:15px">青果部門</span>
        <?php echo $this->Form->create(null, ['class' => 'form form-inline', 'id' => 'form1', 'type' => 'get', 'style' => 'display:inline-block']) ?>
        <div class="form-group">
            <label style="font-size: 22px">エリアを選択してください。</label>
            <?php echo $this->Form->select('center_id', ['all' => '全エリア'] + $centers, ['default' =>  $currentCenterId, 'class' => 'form-control input-lg', 'empty' => false, 'id' => 'center-id']) ?>
        </div>
        <?php echo $this->Form->end() ?>
    </div>
    <div class="col col-sm-4">
        <?php echo $this->Html->link('職場長チェックリスト', ['controller' => 'Checklists', 'action' => 'index'], ['class' => 'btn btn-link btn-lg' . ($currentCenterId === 'all' ? ' disabled' : '')]) ?>

    </div>
</section>
<section class="content body" style="padding-top:20px">

    <div class="box box-info">
        <div class="box-header with-border"></div>
        <div class="box-body">
            <div class="row">
                <div class="col-sm-6 large-text">
                    <table>
                        <tr>
                            <th colspan="2"></th>
                            <?php foreach($centers as $centerId => $centerName): ?>
                                <?php if ($currentCenterId === 'all' || (int)$currentCenterId === (int)$centerId): ?>
                                <th class="small text-right"><?php echo h($centerName); ?></th>
                                <?php endif ?>
                            <?php endforeach ?>
                            <?php if ($currentCenterId === 'all'): ?>
                                <th class="small font-weight-bold text-right">全エリア</th>
                            <?php endif ?>
                        </tr>
                        <tr>
                            <td class="col1 pb-1">■出荷情報</td>
                            <td class="col2 pb-1">出荷指示合計：</td>
                            <?php foreach($centers as $centerId => $centerName): ?>
                                <?php if ($currentCenterId === 'all' || (int)$currentCenterId === (int)$centerId): ?>
                                <td class="col3 pb-1 text-right">
                                    <?php echo number_format($this->SyukkaResults->sumSyukkaShiziCounts($syukkaShiziCounts, $centerId)) ?> <span class="unit">件</span>
                                </td>
                                <?php endif ?>
                            <?php endforeach; ?>
                            <?php if ($currentCenterId === 'all'): ?>
                                <td class="col3 pb-1 text-right">
                                    <?php echo number_format($this->SyukkaResults->sumSyukkaShiziCounts($syukkaShiziCounts)) ?> <span class="unit">件</span>
                                </td>
                            <?php endif ?>
                        </tr>
                        <?php foreach($deliveries as $delivery): ?>
                            <tr>
                                <td class="col1 pl-1">
                                    <?php echo $delivery->name ?>
                                </td>
                                <td class="col2">出荷指示件数：</td>
                                <?php foreach($centers as $centerId => $enterName): ?>
                                    <?php if ($currentCenterId === 'all' || (int)$currentCenterId === (int)$centerId): ?>
                                    <td class="col3 text-right">
                                        <?php echo number_format($this->SyukkaResults->syukkaShiziCount($syukkaShiziCounts, $centerId, $delivery->id)) ?> <span class="unit">件</span>
                                    </td>
                                    <?php endif ?>
                                <?php endforeach ?>
                                <?php if ($currentCenterId === 'all'): ?>
                                    <td class="col3 text-right">
                                        <?php echo number_format($this->SyukkaResults->sumSyukkaShiziCounts($syukkaShiziCounts, null, $delivery->id)) ?> <span class="unit">件</span>
                                    </td>
                                <?php endif ?>
                            </tr>
                        <?php endforeach ?>
                        <tr>
                            <td class="col1 py-1">■入荷情報</td>
                            <td class="col2 py-1">入荷予定件数：</td>
                            <?php foreach($centers as $centerId => $centerName): ?>
                                <?php if ($currentCenterId === 'all' || (int)$currentCenterId === (int)$centerId): ?>
                                <td class="col3 py-1 text-right">
                                    <?php echo number_format($this->SyukkaResults->syukkaShiziCount($nyukaYoteiCounts, $centerId)) ?> <span class="unit">件</span>
                                </td>
                                <?php endif ?>
                            <?php endforeach ?>
                            <?php if ($currentCenterId === 'all'): ?>
                                <td class="col3 py-1 text-right"><?php echo number_format($this->SyukkaResults->sumSyukkaShiziCounts($nyukaYoteiCounts)) ?> <span class="unit">件</span></td>
                            <?php endif ?>
                        </tr>
                        <tr>
                            <td colspan="3">■エリア間移動情報</td>
                        </tr>
                        <tr>
                            <td></td>
                            <td class="col2">移動件数：</td>
                            <?php foreach($centers as $centerId => $centerName): ?>
                                <?php if ($currentCenterId === 'all' || (int)$currentCenterId === (int)$centerId): ?>
                                <td class="col3 text-right">0 <span class="unit">件</span></td>
                                <?php endif ?>
                            <?php endforeach ?>
                            <?php if ($currentCenterId === 'all'): ?>
                                <td class="col3 text-right">0 <span class="unit">件</span></td>
                            <?php endif ?>
                        </tr>
                    </table>
                </div>
                <div class="col-sm-5 large-text">
                    <table>
                        <tr>
                            <th></th>
                            <?php foreach($centers as $centerId => $centerName): ?>
                                <?php if ($currentCenterId === 'all' || (int)$currentCenterId === (int)$centerId): ?>
                                <th class="small font-weight-bold text-right"><?php echo h($centerName); ?></th>
                                <?php endif ?>
                            <?php endforeach ?>
                            <?php if ($currentCenterId === 'all'): ?>
                                <th class="small font-weight-bold text-right">全エリア</th>
                            <?php endif ?>
                        </tr>
                        <tr>
                            <td class="col2 pb-1">出荷指示数合計：</td>
                            <?php foreach($centers as $centerId => $centerName): ?>
                                <?php if ($currentCenterId === 'all' || (int)$currentCenterId === (int)$centerId): ?>
                                <td class="col3 pb-1 text-right">
                                    <?php echo number_format($this->SyukkaResults->sumSyukkaShiziTotals($syukkaShiziTotals, $centerId)) ?> <span class="unit">C/S</span>
                                </td>
                                <?php endif ?>
                            <?php endforeach ?>
                            <?php if ($currentCenterId === 'all'): ?>
                                <td class="col3 pb-1 text-right">
                                    <?php echo number_format($this->SyukkaResults->sumSyukkaShiziTotals($syukkaShiziTotals)) ?> <span class="unit">C/S</span>
                                </td>
                            <?php endif ?>
                        </tr>
                        <?php foreach ($deliveries as $delivery): ?>
                            <tr>
                                <td class="col2">出荷指示数：</td>
                                <?php foreach ($centers as $centerId => $centerName): ?>
                                    <?php if ($currentCenterId === 'all' || (int)$currentCenterId === (int)$centerId): ?>
                                    <td class="col3 text-right">
                                        <?php echo number_format($this->SyukkaResults->syukkaShiziTotal($syukkaShiziTotals, $centerId, $delivery->id)) ?> <span class="unit">C/S</span>
                                    </td>
                                    <?php endif ?>
                                <?php endforeach ?>
                                <?php if ($currentCenterId === 'all'): ?>
                                    <td class="col3 text-right">
                                        <?php echo number_format($this->SyukkaResults->sumSyukkaShiziTotals($syukkaShiziTotals, null, $delivery->id)) ?> <span class="unit">C/S</span>
                                    </td>
                                <?php endif ?>
                            </tr>
                        <?php endforeach ?>
                        <tr>
                            <td class="col2 py-1">入荷予定数：</td>
                            <?php foreach($centers as $centerId => $centerName): ?>
                                <?php if ($currentCenterId === 'all' || (int)$currentCenterId === (int)$centerId): ?>
                                <td class="col3 py-1 text-right"><?php echo number_format($this->SyukkaResults->syukkaShiziTotal($nyukaYoteiTotals, $centerId)) ?> <span class="unit">C/S</span></td>
                                <?php endif ?>
                            <?php endforeach ?>
                            <?php if ($currentCenterId === 'all'): ?>
                                <td class="col3 py-1 text-right"><?php echo number_format($this->SyukkaResults->sumSyukkaShiziTotals($nyukaYoteiTotals)) ?> <span class="unit">C/S</span></td>
                            <?php endif ?>
                        </tr>
                        <tr>
                            <td>&nbsp;</td>
                        </tr>
                        <tr>
                            <td class="col2">移動数量：</td>
                            <?php foreach($centers as $centerId => $centerName): ?>
                                <?php if ($currentCenterId === 'all' || (int)$currentCenterId === (int)$centerId): ?>
                                <td class="col3 text-right">0 <span class="unit">C/S</span></td>
                                <?php endif ?>
                            <?php endforeach ?>
                            <?php if ($currentCenterId === 'all'): ?>
                                <td class="col3 text-right">0 <span class="unit">C/S</span></td>
                            <?php endif ?>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        <div class="box-footer">
            <h5>リリース情報</h5>
            <ul>
                <li>2022/2/8　　 バイヤー出荷指示画面、出荷担当振分入力画面の出庫元名称を変更しました。</li>
                <li>
                    2021/12/25　 新機能（出荷担当振分入力画面）リリースしております：的場様、新田様、立岩様ご確認ください
                </li>
                <li>
                    2021/11/11　 バイヤー出荷指示の商品絞込みで「全商品」「入荷予定」「入荷済み」に新たに出荷指示の商品「出荷指示」が追加されました。<br/>
                    <span style="margin-left:6.5em;color:red;">※行追加する場合は「全商品」にて全商品表示してから行追加して下さい。</span>
                </li>
                <li>2021/11/11　 バイヤー出荷指示で入荷予定商品の行追加は在庫商品と同じ仕様になりました。</li>
                <li>2021/11/11　 ReFax入力画面の商品検索で商品候補が出力されない現象を改善しました。</li>
                <li>
                    2021/10/7　　荷出表は印刷プレビューを表示し、プリンタを選択できるようになりました。
                </li>
                <li>
                    2021/9/29　　バイヤー出荷指示画面の振分ボックスで倉庫移動出荷指示で入荷予定がたつようになりました。<br/>
                    <span style="margin-left:6.5em"> HHT入荷検品（パソコン用）画面で倉庫単位に入荷検品ができるようになりました。</span><br/>
                    <span style="margin-left:6.5em"> 在庫調整入力画面で倉庫単位に在庫調整レコード生成（理論在庫計算）ができるようになりました。</span>
                </li>
                <li>
                    2021/9/25　　センター集品表/〇表印刷画面で出庫元倉庫を選択し「出荷印刷」ボタンで印刷できるようになりました。
                </li>
                <li>
                    2021/5/10　　バイヤー出荷指示画面で店舗振分入力がマウスで移動できるようになりました。<br/>
                    <span style="margin-left:6em">（※パソコンによっては動作しない場合がございます。その時はクロームの履歴を全て削除してみてください）</span>
                </li>
                <li>
                    2021/5/10　　店舗番号　99、100　は出荷実績対象外に修正いたしました。
                </li>
            </ul>
        </div>
    </div>

</section>
<v-dialog></v-dialog>

<?php
$script =<<<END_OF_SCRIPT
$(function() {
  $('#center-id').change(function() {
    $('#form1').submit();
  });
  $('a.disabled').click(function(event) {
    alert('OK')
    event.preventDefault();
    return false;
  })
});
END_OF_SCRIPT;

$this->Html->scriptBlock($script, ['block' => 'scriptBottom']);


