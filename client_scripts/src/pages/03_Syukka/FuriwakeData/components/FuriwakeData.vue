<template>
  <transition name="fade">
    <div>
      <content-header>
        <h1>振分データ</h1>
      </content-header>

      <content-body style="position:relative">

        <content-box>
          <div slot="header">
            <form class="form form-inline" @submit.prevent>
<!--              <div class="form-group">-->
<!--                <select class="form-control" v-model="search.center_id">-->
<!--                  <option v-for="center in centers" :value="center.id" v-text="center.name" :key="center.id"></option>-->
<!--                </select>-->
<!--              </div>-->

              <div class="form-group">
                <input-date v-model="search.syukka_date" :icon="true" :allow-empty="false" _maxDate="maxDate"
                            :my-style="{width: '140px'}"></input-date>
              </div>

              <div class="form-group">
                <select class="form-control" v-model="search.delivery_id">
                  <option value="">出荷便</option>
                  <option v-for="delivery in deliveries" v-text="delivery.name" :value="delivery.id"
                          :key="delivery.id"></option>
                </select>
              </div>

              <div class="form-group">
                <button class="btn btn-default" @click="expandImportForm('furiwake')"><i class="fa fa-download"></i>
                  振分データ取込
                </button>
                <!--<button class="btn btn-warning" @click="expandImportForm('keppin')"><i class="fa fa-download"></i>-->
                <!--欠品データCSV-->
                <!--</button>-->
              </div>

              <div id="importForm" class="form well well-sm collapse" style="margin-top:10px">
                <label class="label-control">{{ importTypeName }}ファイル</label>
                <div class="form-group">
                  <input v-if="enableFile" type="file" ref="importFile" @change="fileSelected">
                </div>
                <div class="form-group">
                  <input type="button" class="btn btn-primary" value="インポート実行" @click="uploadFile"
                         :disabled="!isSelectedFile">
                </div>
              </div>
            </form>
          </div>

          <form id="myForm" style="height:100%" @submit.prevent>
            <scrollable-table-wrapper>
              <table class="table">
                <thead>
                <tr class="info">
                  <th class="left col1">種別</th>
                  <th class="left col2">便</th>
                  <th class="left col3">商品</th>
                  <th class="left col4">産地</th>
                  <th class="left col5">入数</th>
                  <th class="left col6">在庫計</th>
                  <th class="left col7">発注計</th>
                  <th style="width:60px" v-for="store in stores" v-text="store.no" :key="store.no"></th>
                  <th class="right" style="width:120px">指示</th>
                </tr>
                </thead>
                <tbody>
                <tr class="my-row" v-for="(row, index1) in rows" :key="index1">
                  <td class="col1 left" v-text="row.keppin_flg ? '欠品' : '振分'"></td>
                  <td class="col2 left text-center" v-text="row.delivery.name"></td>
                  <td class="col3 left" v-text="row.product ? row.product.name : ''"
                      :title="row.product ? row.product.name : ''"></td>
                  <td class="col4 left" v-text="row.origin ? row.origin.name : ''"></td>
                  <td class="col5 left text-center" v-text="row.irisuu"></td>
                  <td class="col6 left text-center" v-text="row.stock_quantity"></td>
                  <td class="col7 left text-center" v-text="row.order_quantity"></td>
                  <td v-for="(store, index2) in stores" class="text-center" style="width:60px" :key="index2">
                    {{ row.allocationsHash[store.cd].quantity }}
                  </td>
                  <td class="right text-center" style="width:120px">
                    <span v-if="row.processed" class="text-blue text-bold">生成済</span>
                    <span v-else>未</span>
                  </td>
                </tr>
                </tbody>
              </table>
            </scrollable-table-wrapper>
          </form>
          <div slot="footer">
            <div class="text-right">
              <button class="btn btn-danger" @click="clear" :disabled="!hasUnprocessedRow"><i class="fa fa-trash"></i>未処理振分データ削除
              </button>
              <button class="btn btn-primary" @click="commit" :disabled="!hasUnprocessedRow">バイヤー出荷指示データ生成</button>
            </div>
          </div>
        </content-box>
      </content-body>
      <content-footer></content-footer>
    </div>
  </transition>
</template>

<style scoped>
.col1 {
  width: 60px;
  left: 0;
}

.col2 {
  width: 60px;
  left: 60px;
}

.col3 {
  width: 240px;
  left: 120px;
}

.col4 {
  width: 90px;
  left: 360px;
}

.col5 {
  width: 50px;
  left: 450px;
}

.col6 {
  width: 60px;
  left: 500px;
}

.col7 {
  width: 60px;
  left: 560px;
}
</style>

<script>
// import moment from 'moment'
// import fetch from '@/lib/fetch'
import APP_CONFIG from '@/lib/AppConfig'
// import ScrollableTableWrapper from '@/components/table/ScrollableTableWrapper'

// import ContentBody from '@/components/layouts/ContentBody'
// import ContentHeader from '@/components/layouts/ContentHeader'
// import ContentBox from '@/components/layouts/ContentBox'
// import ContentFooter from '@/components/layouts/ContentFooter'

// import $ from 'jquery'

// let resizeHandler
// let tableBodyElements = []
let selectedFile = null

export default {
  name: 'FuriwakeData',
  // components: {
  //   ScrollableTableWrapper,
  //   ContentHeader,
  //   ContentBody,
  //   ContentFooter,
  //   ContentBox,
  // },
  props: {
    centers: Array,
    locations: Array,
    deliveries: Array,
    fixedColWidth: {
      type: Number,
      default: 600
    },
    login_user: Object,
    defaultCenterId: Number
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
      enableFile: true,
      enableFile2: true,
      isUploadKeppin: false,
      importType: 'furiwake',
      isSelectedFile: false
    }
  },
  created () {
    // this.search.center_id = this.login_user.profile.center_id
    this.search.center_id = this.defaultCenterId
  },
  // mounted () {
  //
  //   let $contentHeader = $('.content-header')
  //   let $window = $(window)
  //   let $content = $('.content')
  //
  //   let $boxHeader = $('.box-header')
  //   let $boxBody = $('.box-body')
  //   let $boxFooter = $('.box-footer')
  //
  //   let $tableWrapperHeader = $('.table-wrapper-header')
  //   let $tableWrapperBody = $('.table-wrapper-body')
  //
  //   tableBodyElements = [
  //     this.$refs.scrollBody1,
  //     this.$refs.scrollBody2,
  //     this.$refs.scrollBody3
  //   ]
  //
  //   resizeHandler = () => {
  //     let height = $window.height()
  //       - $contentHeader.outerHeight()
  //       - 95
  //
  //     $content.height(height)
  //
  //     let boxHeight = height - $boxHeader.outerHeight() - $boxFooter.outerHeight() - 15
  //     $boxBody.height(boxHeight)
  //
  //     let h = (boxHeight - $tableWrapperHeader.height()) + 'px'
  //     $tableWrapperBody.height(h)
  //   }
  //
  //   $(window).bind('resize', resizeHandler).trigger('resize')
  //
  // },
  watch: {
    'search.center_id': function () {
      this.load()
    },
    'search.syukka_date': function () {
      this.load()
    },
    // 'search.staff_id': function () {
    //     this.load()
    // },
    'search.delivery_id': function () {
      this.load()
    }
  },
  // destroyed () {
  //
  //   $(window).unbind('resize', resizeHandler)
  //
  // },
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
        delivery_id: this.search.delivery_id
        //                    keppin_flg: 0,
        // unprocessed: 1,
      }

      this.rows = []

      return fetch('furiwake/index', { data: params })
        .then(
          (res) => {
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

    // scroll (target) {
    //   //  横スクロール同期
    //   if (target === this.$refs.scrollBody2) {
    //     this.$refs.scrollHeader.scrollLeft = target.scrollLeft
    //   }
    //   // 縦スクロール同期
    //   for (let i = 0; i < tableBodyElements.length; i++) {
    //     if (tableBodyElements[i] !== target) {
    //       tableBodyElements[i].scrollTop = target.scrollTop
    //     }
    //   }
    // },
    createNewRow (row) {
      row.product = row.product || { name: '' }
      row.allocationsHash = this._createAllocationsHash(row.furiwake_allocations)

      return row
    },

    _createAllocationsHash (allocations) {
      const ret = {}

      // this.availableLocations.forEach(s => {
      this.stores.forEach(s => {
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
                fetch('syukka/delete/' + row.id, { method: 'post' })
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
          { title: 'キャンセル' }
        ]
      })
    },
    _removeRow (row) {
      this.rows.some((v, i) => {
        if (v === row) this.rows.splice(i, 1)
      })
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
      // return find(allocations, obj => obj.location_cd === location_cd);
      return allocations.find(obj => obj.location_cd === locationCd)
    },

    save () {
      this.rows.forEach(row => {
        row.total = this.total(row)
      })

      fetch('syukka/save', { method: 'POST', data: this.rows })
        .then(
          (res) => {
            this.$showToast('保存されました')
            this.rows = res.rows
          },
          (err) => {
            this.$showToast(err.message, 'error')
          }
        )
    },
    fileSelected (e) {
      // e.preventDefault();
      selectedFile = e.target.files[0]
      this.isSelectedFile = !!selectedFile
    },
    uploadFile () {
      // e.preventDefault();
      // let selectedFile = this.$refs.uploadFile.files[0];

      if (selectedFile) {
        const formData = new FormData()
        formData.append('csvfile', selectedFile)
        formData.append('center_id', this.search.center_id)
        // formData.append('keppin_flg', this.isUploadKeppin ? 1 : 0)
        formData.append('keppin_flg', '1')
        formData.append('syukka_date', this.search.syukka_date)

        fetch('furiwake/import', {
          method: 'post',
          data: formData
        }).then(
          res => {
            if (res.result) {
              this.load()
              this.$showMessage('インポート', res.num_rows + '件のレコードが保存されました')
            } else {
              this.$showError(res.message)
            }
          },
          err => {
            this.$showError(err.message)
          }
        )

        this.clearFile()
      }
    },
    commit () {
      const rows = this.rows.map(row => {
        const obj = Object.assign({}, row)
        delete obj.allocationsHash
        delete obj.delivery
        delete obj.origin
        delete obj.product
        return obj
      })

      // 出荷指示生成
      fetch('furiwake/commit', {
        method: 'POST',
        data: { rows }
      }).then(
        res => {
          if (res.result) {
            this.load()

            //                            this.$showConfirm('完了しました', '出荷指示確認に移動しますか？')
            //                                .then(() => {
            //                                    window.location.href='/syukka/form1';
            //                                });
          } else {
            this.$showError(res.message)
          }
        },
        err => {
          this.$showError(err.message)
        }
      )
    },

    clearFile () {
      this.isSelectedFile = false
      this.enableFile = false
      this.$nextTick(() => {
        this.enableFile = true
      })
    },

    expandImportForm (type) {
      const $importForm = $('#importForm')
      if (type !== this.importType) {
        this.clearFile()
        $importForm.collapse('show')
      } else {
        $importForm.collapse('toggle')
      }
      this.importType = type
      this.isUploadKeppin = type === 'keppin'
    },

    clear () {
      this.$showConfirm('確認', '未処理の振分データを削除しますか？')
        .then(() => {
          const data = {
            center_id: this.search.center_id,
            syukka_date: this.search.syukka_date,
            unprocessed: 1
          }

          fetch('furiwake/clear', {
            method: 'post',
            data: data
          }).then(() => {
            this.$showMessage('完了', '未処理の振分データが削除されました')
            this.load()
          })
        })
    }
  },
  computed: {
    stores () {
      return this.locations.filter(element => {
        return element.center_id === this.search.center_id &&
            element.type === APP_CONFIG.LOCATION_TYPE.STORE
      })
    },
    soukos () {
      return this.locations.filter(element => {
        return element.center_id === this.search.center_id &&
            element.type === APP_CONFIG.LOCATION_TYPE.SOUKO
      })
    },
    honbu_and_kakoujo () {
      return this.locations.filter((element) => {
        return element.center_id === this.search.center_id &&
            element.type === APP_CONFIG.LOCATION_TYPE.SOUKO &&
            element.no === 1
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
    importTypeName () {
      if (this.importType === 'keppin') {
        return '欠品'
      } else {
        return '振分'
      }
    },
    hasUnprocessedRow () {
      // return this.rows.filter(row => !row.processed).length > 0
      return this.rows.some(row => !row.processed)
    }
  }
}
</script>
