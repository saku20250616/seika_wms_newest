<template>
  <transition name="fade">
    <div v-if="show">
      <content-header>
        <h1>発注データ照会</h1>
      </content-header>

      <content-body style="position:relative">
        <content-box>
          <div slot="header">
            <form class="form form-inline" @submit.prevent>
              <div class="form-group" style="margin-right:1em">
                <label class="control-label">発注日</label>
                <input-date v-model="hacchu_date_from" :icon="true" :allow-empty="false"
                            :my-style="{width: '160px'}"></input-date>
                <span>～</span>
                <input-date v-model="hacchu_date_to" :icon="true" :allow-empty="false" :my-style="{width: '160px'}"
                            :max-date="maxdate"></input-date>
              </div>
<!--              <div class="form-group">-->
<!--                <select class="form-control" v-model="center_id">-->
<!--                  <option v-for="center in centers" :value="center.id" v-text="center.name" :key="center.id"></option>-->
<!--                </select>-->
<!--              </div>-->
              <div class="form-group">
                <select v-model="location_cd" class="form-control">
                  <option value="">倉庫選択</option>
                  <option v-for="location in filteredLocations" :value="location.cd" :key="location.cd">{{location.name}}</option>
                </select>
              </div>
              <div class="form-group">
                <select class="form-control" v-model="vendor_cd">
                  <option value="">ベンダー選択</option>
                  <option v-for="vendor in vendors" :value="vendor.cd" :key="vendor.cd">{{ vendor.name }}</option>
                </select>
              </div>
              <div class="form-group">
                <select class="form-control" v-model="staff_id">
                  <option value="">担当者選択</option>
                  <option v-for="staff in staffs" :value="staff.id" v-text="staff.name" :key="staff.id"></option>
                </select>
              </div>
              <button class="btn btn-default" @click="load">検索</button>

              <div class="pull-right">
                <button class="btn btn-default" @click="download" :disabled="!rows.length"><i
                    class="fa fa-download"></i>ダウンロード
                </button>
              </div>
            </form>
          </div>

          <form ref="form" id="myForm" style="height:calc(100% - 30px)" @submit.prevent>
            <p>{{ rows.length }}レコード</p>

            <scrollable-table-wrapper>
              <table class="table" style="table-layout:fixed">
                <colgroup>
                  <col style="width:140px">
                  <col style="width:120px">
                  <col style="width:100px">
                  <col style="width:auto">
                  <col style="width:110px">
                  <col style="width:60px">
                  <col style="width:60px">
                </colgroup>
                <thead>
                <tr class="info">
                  <th>発注NO.</th>
                  <th>ベンダー</th>
                  <th>入荷予定日</th>
                  <th>商品名</th>
                  <th>産地</th>
                  <th class="text-center">入数</th>
                  <th class="text-center">発注数</th>
                </tr>
                </thead>
                <tbody>
                <tr v-for="(row, index) in rows" :key="index">
                  <td v-text="hacchuNo(row)"></td>
                  <td v-text="row.vendor.name"></td>
                  <td v-text="row.nyuka_yotei_date"></td>
                  <td v-text="row.product ? row.product.name : ''"></td>
                  <td v-text="row.origin ? row.origin.name : ''"></td>
                  <td v-text="row.irisuu" class="text-center"></td>
                  <td v-text="row.quantity" class="text-center"></td>
                </tr>
                </tbody>
              </table>
            </scrollable-table-wrapper>
          </form>

        </content-box>
      </content-body>
      <content-footer>
      </content-footer>
    </div>
  </transition>
</template>

<style scoped>
/*.btn.wide {*/
/*  min-width: 150px;*/
/*}*/

/*.table-wrapper-header,*/
/*.table-wrapper-body {*/
/*  overflow-y: scroll;*/
/*}*/

.table-wrapper-body .table {
  margin-bottom: 2px;
}

/*.w140 {*/
/*  width: 140px;*/
/*}*/
</style>

<script>
export default {
  name: 'HacchuForm',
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
      hacchu_date_from: moment(new Date()).format('YYYY/MM/DD'),
      hacchu_date_to: moment(new Date()).format('YYYY/MM/DD'),
      maxdate: moment(new Date()).format('YYYY-MM-DD'),
      rows: [],
      center_id: '',
      staff_id: '',
      location_cd: '',
      show: false
    }
  },
  watch: {
    center_id: function () { this.location_cd = '' }
  },
  computed: {

    filteredRows () {
      // 条件で絞り込んだ入力レコード
      return this.rows.filter(row => {
        if (this.staff_id && row.staff_id !== this.staff_id) {
          return false
        }
        return true
      })
    },

    filteredLocations () {
      if (this.center_id) {
        return this.locations.filter(
          location => location.type === 1 && location.center_id === this.center_id
        )
      } else {
        return []
      }
    }
  },

  created () {
    // this.center_id = this.login_user.profile.center_id || this.centers[0].id
    this.center_id = this.defaultCenterId
    this.load()
  },
  methods: {

    load () {
      if (!this.center_id) {
        return
      }

      const options = {
        data: {
          hacchu_date_from: this.hacchu_date_from,
          hacchu_date_to: this.hacchu_date_to,
          center_id: this.center_id,
          vendor_cd: this.vendor_cd,
          staff_id: this.staff_id,
          location_cd: this.location_cd,
          commit_flg: 1
        }
      }

      return fetch('hacchu/index2', options)
        .then(
          (res) => {
            this.rows = res.rows
            this.show = true
          },
          (err) => {
            this.$showError(err.message)
          }
        )
    },

    hacchuNo (row, sep = '-') {
      return row.vendor_cd + sep + moment(row.hacchu_date).format('YYYYMMDD') + sep + ('0' + row.seq_no).slice(-2)
    },

    download () {
      if (!this.center_id) {
        return
      }

      const options = {
        data: {
          hacchu_date_from: this.hacchu_date_from,
          hacchu_date_to: this.hacchu_date_to,
          center_id: this.center_id,
          vendor_cd: this.vendor_cd,
          staff_id: this.staff_id,
          commit_flg: 1
        },
        blob: true
      }

      return fetch('hacchu/export', options)
        .then(
          data => {
            const downloadData = new Blob([data], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' })
            const filename = '発注データ_' + moment(new Date()).format('YYYYMMDD') + '.xlsx'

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
    }
  }
}

</script>
