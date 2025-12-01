<template>
  <modal :name="name" width="540" height="300" @before-open="beforeOpen">
    <div class="box box-info" style="margin:0">
      <div class="box-header with-border">
        <h3 class="box-title">中卸集品リスト発行</h3>
      </div>
      <form class="form" @submit.prevent>
        <div class="box-body" style="padding:10px;height:174px">
          <div class="form-group">
            <label>出荷日</label>
            <div class="form-inline">
              <input-date v-model="date_from" :icon="true"></input-date>
              ～
              <input-date v-model="date_to" :icon="true"></input-date>
            </div>
          </div>

          <div class="form-group">
            <label>ベンダー</label>
            <select v-model="vendor_cd" class="form-control" style="width:auto">
              <option value="">すべて</option>
              <option v-for="vendor in vendors" :value="vendor.cd" v-text="vendor.name" :key="vendor.cd"></option>
            </select>
          </div>
        </div>
        <div class="box-footer text-right">
          <div class="col-sm-3 col-sm-offset-6">
            <button class="btn btn-default btn-block" @click="close">キャンセル</button>
          </div>
          <div class="col-sm-3">
            <button class="btn btn-primary btn-block" @click="print">印&emsp;刷</button>
          </div>
        </div>
      </form>
    </div>
  </modal>
</template>

<script>
// import fetch from '../../lib/fetch'

export default {
  props: {
    name: String
    // vendors: Array
  },
  data () {
    return {
      date_from: '',
      date_to: '',
      vendor_cd: '',
      vendors: []
    }
  },
  methods: {
    beforeOpen (event) {
      this.center_id = event.params.center_id
      this.date_from = event.params.syukka_date
      this.date_to = event.params.syukka_date
      this.vendors = event.params.vendors
    },
    close () {
      this.$modal.hide('print-dialog')
    },
    print () {
      this.close()

      fetch('nyuka-yotei/print09', {
        method: 'post',
        data: {
          center_id: this.center_id,
          nyuka_yotei_date_from: this.date_from,
          nyuka_yotei_date_to: this.date_to,
          vendor_cd: this.vendor_cd
        }
      })
        .then(
          res => {
            if (res.result) {
              if (res.row_count) {
                this.$showToast('印刷されました', 'info')
              } else {
                this.$showToast('印刷対象がありませんでした', 'error')
              }
            }
          },
          err => { this.$showToast(err.message, 'error') }
        )
    }
  }
}
</script>

<style scoped>

</style>
