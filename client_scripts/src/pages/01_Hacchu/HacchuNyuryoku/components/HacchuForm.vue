<template>
  <transition name="fade">
    <div v-if="show">
      <content-header>
        <h1>発注入力</h1>
      </content-header>

      <content-body style="position: relative">
        <content-box>
          <div slot="header">
            <div class="pull-right">
              <div v-if="isFukuoka" class="form-group" style="display:inline-block;margin-right:4px">
                <select class="form-control" v-model="location_cd">
                  <option
                      v-for="location in fukuokaLocations"
                      :value="location.cd"
                      :key="location.cd"
                      v-text="location.name"
                  ></option>
                </select>
              </div>
              <button class="btn btn-info wide" @click="commit">
                発注書発行
              </button>
            </div>
            <form class="form form-inline" @submit.prevent>
              <div class="form-group" style="margin-right: 1em">
                <input-date
                  v-model="hacchu_date"
                  :icon="true"
                  :allow-empty="false"
                  :my-style="{ width: '160px' }"
                ></input-date>
                <span style="font-weight: bold">発注分</span>
              </div>
              <!--
              <div class="form-group" :class="{ 'has-error': !center_id }">
                <select class="form-control" v-model="center_id">
                  <option value="">センター選択</option>
                  <option
                    v-for="center in centers"
                    :value="center.id"
                    :key="center.id"
                    v-text="center.name"
                  ></option>
                </select>
              </div>
              -->
              <div class="form-group">
                <select class="form-control" v-model="staff_id">
                  <option value="">担当者選択</option>
                  <option
                    v-for="staff in staffs"
                    :value="staff.id"
                    :key="staff.id"
                    v-text="staff.name"
                  ></option>
                </select>
              </div>

              <div class="form-group">
                <button
                  class="btn btn-warning"
                  @click="importFromYesterday"
                  :disabled="!isEmpty"
                >
                  前日発注の取込
                </button>
              </div>

              <div class="form-group">
                <a
                  class="btn btn-default"
                  role="button"
                  aria-expanded="false"
                  aria-controls="importForm"
                  @click="toggleCollapse()"
                >
                  <i class="glyphicon glyphicon-plus"></i> インポート
                </a>
              </div>

              <div
                ref="importForm"
                class="form well well-sm collapse"
                style="margin: 10px 0 0 0"
              >
                <label class="label-control">インポートファイル</label>
                <div class="form-group">
                  <input v-if="enableFile" type="file" @change="fileSelected" />
                </div>
                <div class="form-group">
                  <input
                    type="button"
                    class="btn btn-primary"
                    value="インポート実行"
                    @click="importData"
                  />
                </div>
              </div>
            </form>
          </div>

          <form ref="form" id="myForm" style="height: 100%" @submit.prevent>
            <scrollable-table-wrapper>
              <table id="hacchuTable" class="table" style="table-layout: fixed;margin-bottom:250px">
                <thead>
                  <tr class="info">
                    <th style="width: 120px">ベンダー</th>
                    <th style="width: 100px">入荷予定日</th>
                    <th>商品名</th>
                    <th style="width: 110px">産地</th>
                    <th class="text-center" style="width: 60px">入数</th>
                    <th class="text-center" style="width: 60px">発注数</th>
                    <th style="width: 55px" class="text-center">2便</th>
                    <th style="width: 55px" class="text-center">原料</th>
                    <th style="width: 55px" class="text-center">削除</th>
                  </tr>
                </thead>
                <tbody>
                  <table-row
                    v-for="(row, index) in filteredRows"
                    ref="tableRow"
                    :row="row"
                    :idx="index"
                    :is-last-row="filteredRows.length == index + 1"
                    :vendors="vendors"
                    :centers="centers"
                    :origins="origins"
                    :maxdate="max_date"
                    :mindate="hacchu_date"
                    :key="row._key"
                    @add-row="addRow"
                    @remove-row="removeRow"
                    @focus-next="focusNext($event)"
                  ></table-row>
                </tbody>
              </table>
            </scrollable-table-wrapper>
          </form>

          <div slot="footer" class="text-right">
            <button class="btn btn-primary wide" @click="save">
              更&emsp;新
            </button>
          </div>
        </content-box>
      </content-body>

      <content-footer>
        <!--
        -->
      </content-footer>
    </div>
  </transition>
</template>

<style>
.btn.wide {
  min-width: 150px;
}

.table-wrapper-body .table {
  margin-bottom: 2px;
}
</style>

<script>
import moment from 'moment'
import TableRow from './TableRow'
import HacchuRow from '@/models/HacchuRow'

const FUKUOKA_CENTER_ID = 401

export default {
  components: {
    TableRow
  },
  props: {
    vendors: Array,
    centers: Array,
    origins: Array,
    groups: Array,
    staffs: Array,
    locations: Array,
    isAdmin: Boolean,
    login_user: Object,
    defaultCenterId: Number
  },
  data () {
    return {
      vendor_cd: '',
      hacchu_date: moment(new Date()).format('YYYY/MM/DD'),
      rows: [],
      max_date: moment(new Date()).add(3, 'months').format('YYYY-MM-DD'),
      center_id: '',
      group_cd: '',
      staff_id: '',
      selectedFile: null,
      enableFile: true,
      show: false,
      location_cd: ''
    }
  },
  computed: {
    filteredRows () {
      // 条件で絞り込んだ入力レコード
      return this.rows.filter((row) => {
        return !(this.staff_id && row.staff_id !== this.staff_id)
      })
    },

    isEmpty () {
      return !this.rows.some((row) => !!row.product_cd)
    },
    isFukuoka () {
      return this.center_id === FUKUOKA_CENTER_ID
    },
    fukuokaLocations () {
      return this.locations.filter(location => location.center_id === FUKUOKA_CENTER_ID && location.type === 1)
    }
  },
  watch: {
    hacchu_date () {
      this.load()
    },
    center_id () {
      this.load()
      if (this.isFukuoka) {
        this.location_cd = this.fukuokaLocations[0].cd
      } else {
        this.location_cd = null
      }
    }
  },
  created () {
    // this.center_id = this.login_user.profile.center_id || this.centers[0].id
    this.center_id = this.defaultCenterId
    this.load()
  },
  methods: {
    createRow (obj = null) {
      obj = obj || {}

      Object.assign(obj, {
        id: null,
        hacchu_date: moment(this.hacchu_date).format('YYYY-MM-DD'),
        center_id: this.center_id,
        staff_id: this.login_user.id
      })

      return new HacchuRow(obj)
    },

    addRow () {
      const newRow = this.createRow()

      if (this.rows.length) {
        // 末尾行の1つ上のレコードを取得
        const prevRow = this.rows[this.rows.length - 1]
        // センターとベンダーを同じ値にする
        // newRow.center_id = prevRow.center_id;
        newRow.vendor_cd = prevRow.vendor_cd
        newRow.nyuka_yotei_date = prevRow.nyuka_yotei_date
      }

      this.rows.push(newRow)
    },

    removeRow (row) {
      if (!row.id) {
        const idx = this.rows.indexOf(row)
        this.rows.splice(idx, 1)
        if (this.rows.length === 0) {
          this.addRow()
        }
      } else {
        row.deleted = moment(new Date()).format('YYYY-MM-DD HH:mm:ss')
      }
    },

    focusNext (e) {
      let current = -1

      const a = document.forms.myForm

      for (let i = 0; i < a.elements.length; i++) {
        if (current < 0 && a.elements[i] === document.activeElement) {
          current = i
        }
        if (current > -1) {
          if (e.shiftKey) {
            if (i > 0) {
              a.elements[i - 1].focus()
            }
          } else {
            if (i < a.elements.length - 1) {
              a.elements[i + 1].focus()
            }
          }
          break
        }
      }
    },

    clear () {
      this.rows = []
    },

    save () {
      if (this.center_id === '') {
        this.$showError('センターを選択してください')
        return
      }

      // 未入力の行などを除外した配列取得
      const rows = this.rows.filter((row) => {
        return (
          row.product_cd && row.product.id && row.quantity && row.vendor_cd
        )
      })
      // 行番号をセット
      rows.forEach((r, i) => {
        r.row_no = i + 1
      })

      fetch('hacchu/save', {
        method: 'post',
        data: rows
      }).then(
        (res) => {
          if (res.result) {
            this.load()
            this.$showToast('更新しました')
          } else {
            this.$showToast('更新が失敗しました', 'error')
          }
        },
        (err) => {
          this.$showError(err.message)
        }
      )
    },

    commit () {
      const hacchuDate = moment(this.hacchu_date).format('YYYY-MM-DD')

      this.$showConfirm('発注書発行', '実行しますか？').then(() => {
        fetch('hacchu/commit', {
          method: 'post',
          data: {
            center_id: this.center_id,
            location_cd: this.location_cd,
            hacchu_date: hacchuDate
          }
        }).then(
          () => {
            this.$toast('発注書発行されました', {
              horizontalPosition: 'left',
              verticalPosiont: 'top'
            })
            this.load()
          },
          (err) => {
            this.$showError(err.message)
          }
        )
      })
    },

    load () {
      // this.clear();

      if (!this.center_id) {
        return
      }

      const options = {
        data: {
          hacchu_date: this.hacchu_date,
          center_id: this.center_id
        }
      }

      return fetch('hacchu/index', options).then(
        (res) => {
          // alert(res);
          const _rows = []
          res.rows.forEach((row) => {
            _rows.push(new HacchuRow(row))
          })
          this.rows = _rows
          this.addRow()
          // this.showLoading(false);
          this.show = true
        },
        (err) => {
          alert(err.message)
          // this.showLoading(false);
        }
      )
    },

    importFromYesterday () {
      if (this.rows.length > 1) {
        this.$showError('既にレコードが作成済みのためインポートできません')
      }

      this.$showConfirm('前日の発注内容を取り込みます。よろしいですか？').then(
        () => {
          const options = {
            data: {
              hacchu_date: moment(this.hacchu_date)
                .add(-1, 'day')
                .format('YYYY-MM-DD'),
              center_id: this.center_id,
              commit_flg: 1
            }
          }

          const today = moment(new Date()).format('YYYY/MM/DD')
          return fetch('hacchu/index2', options).then(
            (res) => {
              // alert(res);
              if (res.rows.length === 0) {
                this.$showError('前日の発注データが見つかりません。')
                return
              }

              const _rows = []
              res.rows.forEach((row) => {
                delete row.id
                row.hacchu_date = this.hacchu_date
                row.nyuka_yotei_date = today
                _rows.push(new HacchuRow(row))
              })

              this.rows = _rows
              this.addRow()

              this.$showMessage('取込が完了しました。')
            },
            (err) => {
              this.$showError(err.message)
              // this.showLoading(false);
            }
          )
        }
      )
    },
    fileSelected (e) {
      this.selectedFile = e.target.files[0]
    },
    importData () {
      this.toggleCollapse()

      if (this.selectedFile) {
        const formData = new FormData()
        formData.append('file', this.selectedFile)

        fetch('hacchu/load-excel-data', {
          method: 'post',
          data: formData
        }).then(
          (res) => {
            if (res.rows) {
              if (this.rows[this.rows.length - 1].isEmpty()) {
                this.rows.splice(this.rows.length - 1, 1)
              }
              res.rows.forEach((row) => {
                this.rows.push(this.createRow(row))
              })
              this.addRow()
            } else {
              this.$showError(res.message)
            }

            if (res.failRows && res.failRows.length > 0) {
              const count = Math.min(res.failRows.length, 5)
              let message =
                res.failRows.length +
                '行のレコードがインポートに失敗しました。<br/>'
              for (let i = 0; i < count; i++) {
                message +=
                  res.failRows[i].product_cd +
                  ' ' +
                  res.failRows[i].product_name +
                  '<br/>'
              }
              this.$showMessage('取込エラー情報', message)
            }
          },
          (err) => {
            this.$showError(err.message)
          }
        )
      }
      this.enableFile = false
      this.$nextTick(() => {
        this.enableFile = true
      })
    },

    toggleCollapse () {
      $(this.$refs.importForm).collapse('toggle')
      setTimeout(() => {
        $(window).trigger('resize')
      }, 1000)
    }
  }
}
</script>
