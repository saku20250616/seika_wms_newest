<template>
  <div class="inventory">
    <select-printer-modal/>
    <div class="content-body" :style="{'padding-top': (fixedTop) + 'px'}">
      <div class="fixed" ref="fixed" :style="{top: fixedTop + 'px'}">
<!--        <div class="col-xs-12">-->
          <div class="float-right ml-4">
            <span class="text-bold mr-1">印刷先：{{currentPrinter}}</span>
            <button class="btn btn-secondary" @click="$modal.show('select-printer-modal')">変更</button>
          </div>
          <div class="float-right">
            <input ref="barcode" type="text" :value="barcode" @input="updateBarcode($event.target.value)"
                   class="form-control form-control-lg barcode" placeholder="バーコード読み取り"
                   @keypress.enter="scanBarcode">
          </div>
          <form class="form-inline mb-2">
            <label class="form-control-label">棚卸日</label>
            <input-date :value="date"
                        @input="updateDate"
                        :my-class="'form-control-lg date mr-2'"
                        :allow-empty="false"/>
            <my-location></my-location>
          </form>
<!--        </div>-->
<!--        <div class="col-sm-5 form-inline">-->
<!--          <input ref="barcode" type="text" :value="barcode" @input="updateBarcode($event.target.value)"-->
<!--                 class="form-control form-control-lg barcode" placeholder="バーコード読み取り"-->
<!--                 @keypress.enter="scanBarcode">-->
<!--          <span class="text-bold mr-1">印刷先：{{currentPrinter}}</span>-->
<!--          <button class="btn btn-secondary" @click="$modal.show('select-printer-modal')">変更</button>-->
<!--        </div>-->
      </div>
      <table ref="table" class="table table-valign-middle">
        <thead>
        <tr class="table-info">
          <th>商品名</th>
          <th>産地</th>
          <th>入数</th>
          <th>入荷日</th>
          <th>ベンダー</th>
          <th style="width:80px">在庫</th>
          <th style="width:90px">棚卸</th>
          <th style="width:80px">差異</th>
          <th style="width:150px"></th>
        </tr>
        </thead>
        <tbody>
        <tr v-for="(row, index) in availableRows" :class="{ deleted: !!row.deleted }" ref="tableRow"
            :data-barcode="makeBarcode(row)" :key="index">
          <td v-text="row.product.name"></td>
          <td v-text="row.origin ? row.origin.name : ''"></td>
          <td v-text="row.irisuu"></td>
          <td v-text="row.nyuka_date"></td>
          <td v-text="row.vendor.name"></td>
          <td v-text="row.stock"></td>
          <td>
            <input-number :value="row.quantity" @input="updateRow({row, data:{quantity: $event}})"
                          position="fixed"
                          @close-input-keyboard="focusToBarcode"
                          :my-class="{'form-control': true, 'text-center': true}" ref="quantity"/>
          </td>
          <td v-text="row.stock - row.quantity"></td>
          <td>
            <button type="button" class="btn btn-outline-danger mr-2" @click="remove(row)">削除</button>
            <button type="button" class="btn btn-outline-info" @click="print(row)">印刷</button>
          </td>
        </tr>
        </tbody>
      </table>

      <div class="row">
        <div class="col-sm-4 offset-sm-4">
          <button class="btn btn-lg btn-primary btn-block" :disabled="!rows.length" @click="save">保&emsp;存</button>
        </div>
      </div>

    </div>
  </div>
</template>

<style>
.form-control.barcode:focus {
  background-color: lightgreen;
}

.table tbody tr.deleted {
  background-color: #cccccc;
}

.content-body .fixed {
  position: fixed;
  left: 15px;
  right: 15px;
  background-color: white;
  padding: 10px 0;
}
</style>

<script>
import mState from '../mapState'
import { mapGetters, mapMutations, mapActions } from 'vuex'
// import moment from 'moment'
// import fetch from '../../../lib/fetch'
import { scanTanzaku } from '@/lib/utils'
import MyLocation from '@/pages/20_MobileHonbu/components/MyLocation'
import SelectPrinterModal from '@/pages/20_MobileHonbu/components/SelectPrinterModal.vue'

let resizeHandler

export default {
  components: { SelectPrinterModal, MyLocation },
  data () {
    return {
      fixedTop: 0,
      fixedHeight: 0
    }
  },
  created () {
    this.setDefault()
  },
  mounted () {
    this.setFixed()
    this.setDefault()
    this.load()

    resizeHandler = () => { this.setFixed() }

    $(window).on('resize', resizeHandler)
  },
  destroyed () {
    $(window).off('resize', resizeHandler)
  },
  watch: {
    date: function () {
      this.load()
    }
  },
  methods: {
    setFixed () {
      this.fixedTop = $('nav.navbar').outerHeight()
      this.fixedHeight = $(this.$refs.fixed).outerHeight()
      $(this.$refs.table).floatThead({
        top: this.fixedTop + this.fixedHeight,
        zIndex: 999
      })
    },
    setDefault () {
      this.updateDate(moment(new Date()).format('YYYY/MM/DD'))
    },
    load () {
      this.loadRows()
        .then(
          () => { $(this.$refs.table).trigger('reflow') },
          (err) => { this.$showError(err.message) }
        )
    },
    save () {
      this.saveRows()
        .then(
          () => {
            this.load()
            this.$showMessage('保存完了', '正常に保存されました')
          },
          err => { this.$showError(err.message) }
        )
    },
    remove (row) {
      this.$showConfirm('削除確認', '本当に削除しますか？')
        .then(
          () => { this.removeRow(row) }
        )
    },
    focusToBarcode () {
      this.$refs.barcode.focus()
    },
    scanBarcode () {
      let match

      setTimeout(() => {
        if ((match = scanTanzaku(this.barcode))) {
          const obj = {
            id: null,
            center_id: this.user.center_id,
            location_cd: this.user.location_cd,
            date: this.date,
            nyuka_date: match.nyuka_date,
            vendor_cd: match.vendor_cd,
            product_cd: match.product_cd,
            origin_id: match.origin_id,
            irisuu: match.irisuu,
            stock: 0,
            quantity: ''
          }

          // let index = -1;
          // if (this.$refs.tableRow) {
          //     let barcode = this.makeBarcode(obj);
          //     index = this.$refs.tableRow.findIndex(row => row.dataset.barcode === barcode);
          // }
          //
          // if (index > -1) {
          //     this.$refs.quantity[index].$refs.input.focus();
          // } else {
          //     this.addRow(obj)
          //     let barcode = this.makeBarcode(obj)
          //
          // }

          // if (!this.focusSame(obj)) {
          this.addRow(obj)
            .then(() => {
              this.$nextTick(() => {
                // 最終行にフォーカス
                this.$refs.quantity[this.$refs.quantity.length - 1].$refs.input.focus()
              })
            })
          // }
        } else {
          this.$showToast('無効なバーコードのため確認できません' + this.barcode, 'error')
        }
        this.updateBarcode('')
      }, 300)
    },
    focusSame (data) {
      if (this.$refs.tableRow) {
        const barcode = this.makeBarcode(data)
        const index = this.$refs.tableRow.findIndex(r => r.dataset.barcode === barcode)
        if (index > -1) {
          this.$refs.quantity[index].$refs.input.focus()
          return true
        }
      }
      return false
    },
    print (row) {
      const tanzakuData = [
        moment(new Date(row.nyuka_date)).format('YYYYMMDD'),
        this.makeBarcode(row),
        row.vendor.name,
        row.product.name,
        row.origin ? row.origin.name : '',
        row.irisuu,
        row.quantity,
        ''
      ]
      fetch('tanas/print_tanzaku',
        {
          method: 'post',
          data: {
            center_id: this.user.center_id,
            location_cd: this.user.location_cd,
            print_data: [tanzakuData],
            printer_id: this.$store.state.printer ? this.$store.state.printer.id : null
          }
        })
        .then(
          (res) => {
            if (res.result) {
              this.$showToast('短冊印刷が実行されました', 'info')
            } else {
              this.$showToast(res.message, 'error')
            }
          },
          (err) => { this.$showToast(err.message, 'error') }
        )
    },
    makeBarcode (row) {
      return moment(row.nyuka_date).format('YYYYMMDD') + row.vendor_cd + row.product_cd +
          ('000' + row.origin_id).slice(-3) + ('000' + row.irisuu).slice(-3)
    },
    ...mapMutations('inventory', [
      'updateDate',
      'updateBarcode',
      'updateRow'
    ]),
    ...mapActions('inventory', [
      'loadRows',
      'saveRows',
      'removeRow',
      'addRow'
    ])
  },
  computed: {
    center () {
      const center = this.centers.find(c => c.id === this.user.center_id)
      return center ? center.name : ''
    },
    location () {
      const location = this.locations.find(l => l.cd === this.user.location_cd)
      return location ? location.name : ''
    },
    ...mapGetters('inventory', [
      'date',
      'barcode',
      'rows',
      'availableRows'
    ]),
    ...mState,
    currentPrinter () {
      return this.$store.state.printer ? this.$store.state.printer.name : 'デフォルト'
    }
  }
}
</script>
