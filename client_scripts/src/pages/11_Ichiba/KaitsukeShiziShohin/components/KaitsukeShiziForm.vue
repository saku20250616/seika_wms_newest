<template>
    <div>
        <content-header>
            <h1>
                買付指示商品
            </h1>
        </content-header>
        <content-body style="position:relative">
            <content-box>
                <form slot="header" class="form form-inline" @submit.prevent>
                    <div class="form-group">
                        <input-date v-model="search.syukka_date" :icon="true" :allow-empty="false"
                                    :maxDate="maxDate"
                                    :my-style="{width: '140px'}"></input-date>
                    </div>
                    <div class="form-group">
                        <select class="form-control" v-model="search.delivery_id">
                            <option value="">出荷便</option>
                            <option v-for="delivery in deliveries" v-text="delivery.name"
                                    :value="delivery.id" :key="delivery.id" v-once></option>
                        </select>
                    </div>

                    <div class="pull-right">
                        <button class="btn btn-default" @click="download" :disabled="!rows.length"><i
                                class="fa fa-download"></i>ダウンロード
                        </button>
                    </div>
                </form>
                <form id="myForm" style="height:100%" @submit.prevent>
                    <scrollable-table-wrapper>
                        <table id="table1" class="table table-condensed sticky">
                            <thead>
                            <tr class="info">
                                <th class="left" style="width:200px">商品名</th>
                                <th class="left" style="width:90px">産地</th>
                                <th class="left" style="width:50px">入数</th>
                                <th class="left" style="width:60px">出荷便</th>
                                <th class="left" style="width:60px">合計</th>
                                <th class="sticky" style="width:60px" v-for="store in stores"
                                    v-text="store.no"
                                    :key="store.cd"
                                    v-once
                                />
                                <th class="right" style="width:50px;right:0">振分</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr class="my-row" v-for="row in filteredRows"
                                :class="{active: target===row, processed: !!row.processed}"
                                :key="row._key">
                                <td v-text="row.product ? row.product.name : ''"
                                    :title="row.product ? row.product.name : ''"
                                    class="left"></td>
                                <td class="left">
                                    {{row.origin ? row.origin.name : null}}
                                </td>
                                <td class="text-center left" v-text="row.irisuu"></td>
                                <td class="text-center left" v-text="row.delivery.name"></td>
                                <td class="text-center left" v-text="total(row)"></td>
                                <td v-for="store in stores" style="width:60px" class="text-center"
                                    :key="store.location_cd">
                                    <div class="form-group">
                                        {{ row.allocationsHash[store.cd].quantity }}
                                    </div>
                                </td>
                                <td class="text-center right" style="right:0">
                                    <a href="#" class="btn" @click="allocationsEdit(row)"><i class="fa fa-edit"></i></a>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </scrollable-table-wrapper>
                </form>
            </content-box>
        </content-body>
        <content-footer>
        </content-footer>

        <modal name="allocations-edit" height="460" @before-close="target=null">
            <div v-if="target" class="box">
                <div class="box-header with-border">
                    <div class="col-sm-6">
                        <h2 class="box-title">振分設定</h2>
                    </div>
                    <div class="col-sm-6" style="font-size:14pt">
                        <div class="col col-sm-6">合計：<span v-text="total(target)"></span>
                        </div>
                    </div>
                </div>
                <div class="box-body">
                    <table v-if="target" class="maruhyou table table-bordered table-condensed">
                        <tbody v-for="(cols, index) in dividedLocations" :key="index">
                            <tr class="info">
                                <th class="no text-center" v-for="location in cols" :key="location.cd">
                                    <span>{{ location.type === 1 ? location.name : location.no }}</span>
                                </th>
                            </tr>
                            <tr class="my-row">
                                <td v-for="location in cols" :key="location.cd" class="quantity">
                                    {{target.allocationsHash[location.cd].quantity}}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="box-footer text-right">
                    <button class="btn btn-default" @click="closeModal">閉じる</button>
                </div>
            </div>
        </modal>

    </div>
</template>

<style scoped>
#table1 > tbody > tr.processed td {
    background-color: #eeeeee;
}

#table1 > tbody > tr.danger > td {
    background-color: #f2dede;
}

#table1 tr > th:first-child,
#table1 tr > td:first-child {
    width: 200px;
    left: 0;
}

#table1 tr > th:nth-child(2),
#table1 tr > td:nth-child(2) {
    width: 90px;
    left: 200px;
}

#table1 tr > th:nth-child(3),
#table1 tr > td:nth-child(3) {
    width: 50px;
    left: 290px;
}

#table1 tr > th:nth-child(4),
#table1 tr > td:nth-child(4) {
    width: 60px;
    left: 340px;
}

#table1 tr > th:nth-child(5),
#table1 tr > td:nth-child(5) {
    width: 60px;
    left: 400px;
}

/*
#table1 tr > th:nth-child(6),
#table1 tr > td:nth-child(6) {
    left: 460px;
}

#table1 tr > th:nth-child(7),
#table1 tr > td:nth-child(7) {
    left: 550px;
}
*/
table.maruhyou {
    table-layout: fixed;
}
td.quantity {
    text-align: center;
    height: 3.5em;
}
</style>

<script>
import chunk from 'lodash/chunk'
import { uniqueStr } from '@/lib/utils'

export default {
  name: 'KaitsukeShiziForm',
  props: {
    centers: Array,
    locations: Array,
    deliveries: Array,
    origins: Array,
    vendors: Array,
    // login_user: Object,
    defaultCenterId: Number,
    fixedColWidth: {
      type: Number,
      default: 600
    }
  },
  data () {
    return {
      search: {
        center_id: '',
        syukka_date: moment(new Date()).format('YYYY/MM/DD'),
        staff_id: '',
        delivery_id: ''
      },
      rows: [],
      boxStyle: { height: 'auto' },
      maxDate: new Date(),
      selectedFile: null,
      enableFile: true,
      target: null
    }
  },
  created () {
    // this.search.center_id = this.centers[0].id
    this.search.center_id = this.defaultCenterId
  },
  watch: {
    'search.center_id': function () {
      this.load()
    },
    'search.syukka_date': function () {
      this.load()
    }
  },
  filters: {
    date_format: function (value) {
      return moment(value).format('YYYY/MM/DD')
    }
  },
  methods: {
    load () {
      const params = {
        center_id: this.search.center_id,
        syukka_date: this.search.syukka_date,
        keppin_flg: 1
      }

      // this.rows = [];

      return fetch('furiwake/index2', { data: params })
        .then(
          (res) => {
            // let rows = this.makeSyukkaShiziRows(res.rows);
            // this.rows = rows.map(row => this.createNewRow(row));
            this.rows = res.rows.map(row => this.createNewRow(row))
            this.$nextTick(() => {
              $(window).trigger('resize')
            })
          },
          (err) => {
            this.$showToast(err.message, 'error')
          }
        )
    },

    createNewRow (row) {
      row._key = row.id || uniqueStr()
      row.product = row.product || { name: '' }
      row.allocationsHash = this._createAllocationsHash(row.keppin_allocations)

      return row
    },

    _createAllocationsHash (allocations) {
      const ret = {}

      this.availableLocations.forEach(s => {
        const obj = allocations.find(a => a.location_cd === s.cd)

        if (obj) {
          ret[s.cd] = obj
        } else {
          ret[s.cd] = {
            store_no: s.no,
            location_cd: s.cd,
            quantity: ''
          }
          allocations.push(ret[s.cd])
        }
      })

      return ret
    },

    addNewRow (obj = {}) {
      this.rows.push(this.createNewRow(obj))
    },

    removeRow (row) {
      this.$modal.show('dialog', {
        title: '行削除確認',
        text: 'この行を削除しますか？',
        buttons: [
          {
            title: 'OK',
            handler: () => {
              if (row.id) {
                fetch('syukka/delete/' + row.id, {
                  method: 'post'
                })
                  .then(
                    res => {
                      if (res.result) this._removeRow(row)
                    },
                    err => {
                      this.showModal('alert', 'エラー', err.message)
                    }
                  )
              } else {
                this._removeRow(row)
              }
            }
          },
          {
            title: 'キャンセル'
          }
        ]
      })
    },
    _removeRow (row) {
      this.rows.some((v, i) => {
        if (v === row) this.rows.splice(i, 1)
      })
    },

    insertNewRow (row) {
      const index = this.rows.indexOf(row)
      const newRow = JSON.parse(JSON.stringify(row))
      delete newRow.id
      newRow._key = uniqueStr()
      this.rows.splice(index, 0, this.createNewRow(newRow))
    },

    focusNext (e) {
      const curIndex = document.activeElement.tabIndex

      if (curIndex) {
        const a = document.forms.myForm

        for (let i = 0; i < a.elements.length; i++) {
          if ((e.shiftKey && a.elements[i].tabIndex === curIndex - 1) ||
            (!e.shiftKey && a.elements[i].tabIndex === curIndex + 1)) {
            a.elements[i].focus()
          }
        }
      }
    },
    allocation (allocations, locationCd) {
      return allocations.find(obj => obj.location_cd === locationCd)
    },
    save () {
      // オブジェクトをディープコピー
      const rows = JSON.parse(JSON.stringify(this.rows))
      rows.forEach(row => {
        row.syukka_date = row.syukka_date.replace(/\//g, '-')
        // レコードが未保存で数量未入力のレコードは除外
        row.keppin_allocations = row.keppin_allocations.filter(a => a.id || a.quantity)
      })

      fetch('furiwake/save-keppin', {
        method: 'POST',
        data: rows
      })
        .then(
          res => {
            if (res.result) {
              this.$showToast('保存されました')
              this.load()
            } else {
              this.$showError(res.message)
            }
          },
          err => {
            this.$showError(err.message)
          }
        )
    },
    commit () {
      const saveRows = []

      // ベンダー、数量が入っていて未コミットの分のみ
      this.rows.forEach(r => {
        r.total = this.total(r)
        if (r.vendor_cd && r.total && !r.processed) {
          saveRows.push(r)
        }
      })

      if (saveRows.length === 0) {
        this.$showError('ベンダーが1件も設定されていません')
        return false
      }

      fetch('furiwake/commit-keppin', {
        method: 'POST',
        data: saveRows
      })
        .then(
          res => {
            if (res.result) {
              this.$showMessage('完了', '保存されました')
              this.load()
            } else {
              this.$showError(res.message)
            }
          },
          err => { this.$showError(err.message) }
        )
    },
    total (row) {
      return row.keppin_allocations.reduce((carry, item) => carry + (item.quantity || 0), 0)
    },
    allocationsEdit (row) {
      this.target = row
      this.$modal.show('allocations-edit')
    },
    closeModal () {
      this.$modal.hide('allocations-edit')
    },
    fileSelected (e) {
      this.selectedFile = e.target.files[0]
    },
    importData () {
      if (this.selectedFile) {
        const formData = new FormData()
        formData.append('center_id', this.search.center_id)
        formData.append('syukka_date', this.search.syukka_date)
        formData.append('file', this.selectedFile)

        fetch('/furiwake/load-excel-data', {
          method: 'post',
          data: formData
        }).then(
          res => {
            if (res.rows) {
              res.rows.forEach(row => {
                this.rows.push(this.createNewRow(row))
              })
            } else {
              this.$showError(res.message)
            }
          },
          err => {
            this.$showError(err.message)
          }
        )
      }
      this.enableFile = false
      this.$nextTick(() => {
        this.enableFile = true
      })
      this.toggleImportForm()
    },
    toggleImportForm () {
      $(this.$refs.importForm).collapse('toggle')
      setTimeout(() => {
        $(window).trigger('resize')
      }, 800)
    },
    // closeImportForm () {
    //   $(this.$refs.importForm).collapse('hide')
    // },
    download () {
      fetch('furiwake/download-keppin', {
        method: 'POST',
        data: this.search,
        blob: true
      }).then(
        data => {
          const downloadData = new Blob([data], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' })
          const filename = '欠品データ.xlsx'

          if (window.navigator.msSaveBlob) {
            window.navigator.msSaveBlob(downloadData, filename) // IE用
          } else {
            const downloadUrl = (window.URL || window.webkitURL).createObjectURL(downloadData)
            const link = document.createElement('a')
            link.href = downloadUrl
            link.download = filename
            link.click();
            (window.URL || window.webkitURL).revokeObjectURL(downloadUrl)
          }
        }
      )
      // this.ajaxDownload('hacchu.csv');
    },
    positionRight (index) {
      return ((this.honbu_and_kakoujo.length - index - 1) * 60 + 50) + 'px'
    }
  },
  computed: {
    stores () {
      return this.locations.filter((element, index) => {
        return element.center_id === this.search.center_id &&
          element.type === 2 // 店舗
      })
    },
    soukos () {
      return this.locations.filter((element, index) => {
        return element.center_id === this.search.center_id &&
          element.type === 1 // 倉庫
      })
    },
    honbu_and_kakoujo () {
      return this.locations.filter((element) => {
        return element.center_id === this.search.center_id &&
          element.type === 1 &&
          element.no !== 2
      })
    },
    readonly () {
      return this.search.syukka_date < moment(new Date()).format('YYYY/MM/DD')
    },
    isPrintable () {
      return !this.hasNewRow && this.hasPrintRow
    },
    hasNewRow () {
      return this.rows.filter(row => !row.id).length > 0
    },
    hasPrintRow () {
      return this.rows.filter(row => row.print_flg).length > 0
    },
    availableLocations () {
      return this.stores.concat(this.honbu_and_kakoujo)
    },
    dividedLocations () {
      // return chunk(this.availableLocations, 10)
      return chunk(this.stores, 10)
    },
    width () {
      return (this.honbu_and_kakoujo.length * 60 + 50) + 'px'
    },
    isSelectedFile () {
      return this.selectedFile !== null
    },
    filteredRows () {
      if (this.search.delivery_id) {
        return this.rows.filter(row => row.delivery_id === this.search.delivery_id)
      }

      return this.rows
    }
  }
}
</script>
