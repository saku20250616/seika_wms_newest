<template>
  <div>
    <section class="content-header content-header-fixed">
      <h1>センター間移動検収入力</h1>

      <div class="my-box" style="margin-top:10px">

        <form @submit.prevent class="form-inline" style="margin-bottom:1em">
          <div class="form-group date">
            <input-date v-model="date" :icon="true" :allow-empty="false"></input-date>
          </div>
        </form>

        <table class="table table-bordered table-condensed" style="table-layout:fixed;margin:0;min-width:1220px">
          <thead>
          <tr class="info">
            <th class="text-center" style="width:100px">入荷先</th>
            <th class="text-center" style="width:80px">倉庫</th>
            <th class="text-center" style="width:65px">商品ｺｰﾄﾞ</th>
            <th class="text-center">商品名</th>
            <th class="text-center" style="width:90px">産地</th>
            <th class="text-center" style="width:55px">入数</th>
            <th class="text-center" style="width:90px">入荷日</th>
            <th class="text-center" style="width:120px">ベンダー</th>
            <th class="text-center" style="width:60px">在庫</th>
            <th class="text-center" style="width:100px">出庫先</th>
            <th class="text-center" style="width:100px">倉庫</th>
            <th class="text-center" style="width:100px">出荷日</th>
            <th class="text-center" style="width:70px">出荷数</th>
            <th class="text-center" style="width:100px">受入日</th>
            <th class="text-center" style="width:60px">確認</th>
          </tr>
          </thead>
        </table>
      </div>
    </section>

    <div class="content body">
      <div class="my-box">
        <form id="myForm" @submit.prevent>

          <table class="table table-bordered table-condensed" style="table-layout:fixed;min-width:1220px">
            <colgroup>
              <col style="width:100px">
              <col style="width:80px">
              <col style="width:65px">
              <col style="width:auto">
              <col style="width:90px">
              <col style="width:55px">
              <col style="width:90px">
              <col style="width:120px">
              <col style="width:60px">
              <col style="width:100px">
              <col style="width:100px">
              <col style="width:100px">
              <col style="width:70px">
              <col style="width:100px">
              <col style="width:60px">
            </colgroup>
            <tbody>
            <tr class="my-row" v-for="row in rows" :key="row.id">
              <td v-text="row.to_center.name"></td>
              <td v-text="row.to_location.name"></td>
              <td v-text="row.product_cd"></td>
              <td v-text="row.product ? row.product.name : ''" :title="row.product ? row.product.name : ''"></td>
              <td v-text="row.origin ? row.origin.name : ''"></td>
              <td class="text-center" v-text="row.irisuu"></td>
              <td class="text-center">{{ row.nyuka_date|dateFormat }}</td>
              <td v-text="row.vendor.name"></td>
              <td class="text-center" v-text="row.stock"></td>
              <td v-text="row.from_center.name"></td>
              <td v-text="row.from_location.name"></td>
              <td>
                <div class="form-group">
                  <input-date v-model="row.syukka_date" :min-date="date"></input-date>
                </div>
              </td>
              <td>
                <div class="form-group">
                  <input type="number" class="form-control text-center" v-model="row.quantity">
                </div>
              </td>
              <td>
                <div class="form-group">
                  <input-date v-model="row.ukeire_date" :min-date="date"></input-date>
                </div>
              </td>
              <td class="text-center">
                <button class="btn" :class="[row.accept_flg ? 'btn-info' : 'btn-default']"
                        @click="row.accept_flg = !row.accept_flg">確認
                </button>
              </td>
            </tr>
            </tbody>
          </table>
        </form>

        <div class="text-center" style="margin-top:15px">
          <a class="btn btn-lg btn-primary" @click="save" style="width:180px">移動検収更新</a>
        </div>

      </div>
    </div>

    <modal v-if="modal.show" @close="modal.show = false" :mode="modal.mode" :callback="modal.callback">
      <h3 slot="header">{{ modal.title }}</h3>
      <p slot="body">{{ modal.body }}</p>
    </modal>
  </div>
</template>

<style>
.table-left {
  float: left;
}

.table-right {
  float: right;
}

.table-wrapper {
}

.table-wrapper:after {
  content: "";
  display: block;
  clear: both;
}

.table-wrapper .table {
  table-layout: fixed;
}

.table {
  margin-bottom: 0;
}

.table-wrapper .table-div {
  height: 100%;
}

.table-wrapper .table-right {
}

.table-div th {
  text-align: center
}

.table-div td.w60 {
  width: 60px;
}

.table-div input[type=number] {
  text-align: center;
}

.table-div input[type=number]::-webkit-inner-spin-button,
.table-div input[type=number]::-webkit-outer-spin-button {
  -webkit-appearance: none;
  margin: 0;
}

.buttons {
  text-align: center;
  margin-top: 15px;
}

.buttons .btn {
  margin: 0 10px;
}

.table-wrapper-body .table-div {
  overflow-x: scroll;
  overflow-y: auto;
  -ms-overflow-style: none;
}

.custom-scrollbar::-webkit-scrollbar {
  width: 0;
  background: transparent;
}

.custom-scrollbar::-webkit-scrollbar:horizontal {
  width: 100%;
  background: transparent;
}

.custom-scrollbar::-webkit-scrollbar-thumb {
  background: #CCCCCC;
}

.table-wrapper-body .table-div.table-right {
  overflow-y: scroll;
  overflow-x: scroll;
}

.table-right::-webkit-scrollbar {
  width: 0;
  backgrond: transparent;
}

.table-right::-webkit-scrollbar:vertical {
  width: 12px;
}

.table-right::-webkit-scrollbar:horizontal {
  width: 100%;
  background: transparent;
}

.table-right::-webkit-scrollbar-thumb {
  background: #CCCCCC;
}

.table td.text-danger {
  background-color: #f2dede;
}
</style>

<script>
// import moment from 'moment'
// import fetch from '@/lib/fetch'
// import InputDate from '@/components/InputDate'
// import { Bus } from '@/lib/Bus'
import ModalMixin from '@/lib/mixin/ModalMixin'
import modal from '@/lib/modal'
import ToastMixin from '@/lib/mixin/ToastMixin'
// import $ from 'jquery'

export default {
  mixins: [ModalMixin, ToastMixin],
  components: {
    // 'input-date': InputDate,
    modal
  },
  data () {
    return {
      date: moment(new Date()).format('YYYY/MM/DD'),
      centers: [],
      locations: [],
      rows: []
    }
  },
  created () {
    fetch('idou/accept').then((res) => {
      this.centers = res.centers
      this.locations = res.locations
    })

    //            Bus.$on('add-products', (products) => {
    //
    //                products.forEach( p => {
    //
    //                    let r = {
    //                        date: this.date,
    //                        from_center_id: p.center_id,
    //                        from_center: this.centers.find(c => c.id === p.center_id),
    //                        from_location_cd : p.location_cd,
    //                        from_location: p.location,
    //                        product_cd: p.product_cd,
    //                        product: p.product,
    //                        origin_id: p.origin_id,
    //                        origin: p.origin,
    //                        irisuu: p.irisuu,
    //                        nyuka_date: p.nyuka_date,
    //                        vendor_cd: p.vendor_cd,
    //                        vendor: p.vendor,
    //                        stock: p.stock,
    //                        to_center_id: '',
    //                        to_location_cd: '',
    //                        syukka_date: '',
    //                        quantity: '',
    //                        ukeire_date: '',
    //                    };
    //
    //                    this.rows.push(r);
    //                });
    //
    //            });
  },
  mounted () {
    const $fixed = $('.content-header-fixed')
    $('div.content.body').css('margin-top', $fixed.height() + 'px')

    this.load()
  },

  watch: {
    date: function () { this.load() }
  },

  methods: {
    load () {
      fetch('idou/index', {
        data: {
          date: this.date,
          accept_flg: false
        }
      })
        .then(
          (res) => {
            this.rows = res.rows
          },
          (err) => {
            this.$showError(err.message)
          }
        )
      //                }
    },

    //            addRow(obj) {
    //                this.rows.push(obj)
    //            },

    //            createRow(obj = {}) {
    //                return {
    //                    id: obj.id || null,
    //                    date: obj.date || '',
    //                    from_center_id: obj.from_center_id || '',
    //                    from_center: obj.from_center || { name: '' },
    //                    from_location_cd : obj.from_location_cd || '',
    //                    from_location : obj.from_location || '',
    //                    product_cd: obj.product_cd || '',
    //                    product: obj.product || { name: '' },
    //                    origin_id: obj.origin_id || '',
    //                    origin: obj.origin || '',
    //                    irisuu : obj.irisuu || '',
    //                    nyuka_date: obj.nyuka_date || '',
    //                    vendor_cd: obj.vendor_cd || '',
    //                    vendor: obj.vendor || '',
    //                    stock: obj.stock || '',
    //                    to_center_id: obj.to_center_id || '',
    //                    to_location_cd: obj.to_location_cd || '',
    //                    quantity: obj.quantity || '',
    //                    syukka_date: obj.syukka_date || '',
    //                    ukeire_date: obj.ukeire_date || '',
    //                    accept_flg: obj.accept_flg || false,
    //                }
    //            },

    save () {
      fetch('idou/save', { method: 'POST', data: this.rows })
        .then(
          res => {
            if (res.result) {
              this.$showToast('更新しました')
              this.load()
            } else {
              this.$showToast('更新できませんでした', 'error')
            }
          },
          err => {
            this.$showError(err.message)
          }
        )
    }

    //            toCenters(from_center_id) {
    //                return this.centers.filter(c => c.id !== from_center_id);
    //            },
    //
    //            toLocations(center_id) {
    //                console.log(center_id);
    //                return this.locations.filter(r => r.center_id === center_id);
    //            },
    //
    //            showZaikoSearchModal() {
    //                Bus.$emit('show-zaiko-search');
    //            },
    //
    //            removeRow(row) {
    //                this.showModal('confirm', '削除確認', 'この行を削除しますか？', () => {
    //                    if (row.id) {
    //                        fetch('idou/delete/' + row.id, { method: 'post' })
    //                            .then(
    //                                res => { if (res.result) this._removeRow(row) },
    //                                err => { this.showModal('alert', 'エラー', err.message )}
    //                            );
    //                    } else {
    //                        this._removeRow(row);
    //                    }
    //                });
    //            },
    //            _removeRow(row) {
    //                this.rows.some((v, i) => {
    //                    if (v === row) this.rows.splice(i, 1);
    //                });
    //            },
  }
}
</script>
