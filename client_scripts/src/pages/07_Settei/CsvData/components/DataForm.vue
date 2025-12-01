<template>
  <div class="box">
    <div class="box-header">
      <div class="pull-right">
        <button class="btn btn-primary" @click="download" style="width:120px">作&emsp;成</button>
      </div>
      <form class="form form-inline" style="margin-bottom:20px">
        <div class="form-group">
<!--          <label>センター</label>-->
<!--          <select class="form-control" v-model="center_id">-->
<!--            <option v-for="center in centers" :value="center.id" :key="center.id">{{ center.name }}</option>-->
<!--          </select>-->
          <label>日付</label>
          <input-date v-model="date_from" :my-class="'form-control'" :icon="true"></input-date>
          ～
          <input-date v-model="date_to" :my-class="'form-control'" :icon="true"></input-date>
        </div>
      </form>
    </div>
    <div class="box-body">
      <div class="row">
        <div class="col col-sm-8 col-sm-offset-1">
          <table class="table data-type" style="max-width: 600px">
            <tr class="text-center">
              <td></td>
              <td><h4>業務</h4></td>
              <td></td>
              <td></td>
            </tr>
            <tr v-for="(form, index) in forms" :key="index">
              <td style="width:30px">
                <input type="radio" v-model="data_type" :value="form.id">
              </td>
              <td>
                <a href="#" class="btn btn-block"
                   :class="{'btn-default': data_type !== form.id, 'btn-info': data_type === form.id}"
                   @click="data_type=form.id">{{ form.title }}</a>
              </td>
              <td class="text-right" v-if="form.vendor_cd !== undefined">
                <select class="form-control" style="display:inline;width:auto" v-model="form.vendor_cd"
                        :disabled="data_type!==form.id">
                  <option value="">ベンダー</option>
                  <option v-for="vendor in vendors" :value="vendor.cd" :key="vendor.cd">{{ vendor.name }}</option>
                </select>
              </td>
              <td v-else></td>
              <td class="text-right" v-if="form.staff_id !== undefined">
                <select class="form-control" style="display:inline;width:auto" v-model="form.staff_id"
                        :disabled="data_type!==form.id">
                  <option value="">担当者</option>
                  <option v-for="staff in filterdStaffs" :key="staff.id" :value="staff.id">{{ staff.name }}</option>
                </select>
              </td>
              <td class="text-center" v-if="form.type !== undefined">
                <input id="type1" type="radio" v-model="form.type" :value="1">
                <label for="type1"
                       style="font-weight:normal"
                       :disabled="data_type!==form.id">内訳あり</label>
                <input id="type2" type="radio" v-model="form.type" :value="2">
                <label for="type2"
                       style="font-weight:normal"
                       :disabled="data_type!==form.id">内訳なし</label>
              </td>
            </tr>
          </table>
        </div>
      </div>
    </div>
  </div>
</template>

<style>
.btn.btn-block {
  display: block;
}

.data-type td {
  padding: 10px 0;
}
</style>

<script>
// import moment from 'moment'
// import fetch from '../../lib/fetch'

export default {
  props: ['vendors', 'centers', 'staffs', 'dataTypes', 'login_user', 'defaultCenterId'],
  data () {
    return {
      center_id: 1,
      data_type: 1,
      date_from: moment(new Date()).add(-2, 'weeks').format('YYYY/MM/DD'),
      date_to: moment(new Date()).format('YYYY/MM/DD'),
      forms: [
        { id: 1, title: '発　注', vendor_cd: '', staff_id: '' },
        { id: 2, title: '入　荷', vendor_cd: '', type: 1 },
        { id: 3, title: '出　荷', vendor_cd: '' },
        { id: 4, title: '在　庫' },
        { id: 5, title: 'センター間移動' },
        { id: 6, title: '支　払', vendor_cd: '', staff_id: '' }
      ]
    }
  },
  created () {
    // if (this.centers.length > 0) {
    //   this.center_id = this.centers[0].id
    // }
    // this.center_id = this.login_user.profile.center_id
    this.center_id = this.defaultCenterId
  },
  methods: {
    download () {
      fetch('data/download', {
        method: 'POST',
        data: this.params,
        blob: true
      }).then(
        data => {
          const downloadData = new Blob([data], { type: 'text/csv' })
          const filename = this.filename + '.csv'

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
    }
    // ajaxDownload() {
    //     $.ajax({
    //         url: BASE_URL + 'data/download',
    //         type: 'GET',
    //         data: this.params,
    //     }).done((data, status, jqXHR) => {
    //         let downloadData = new Blob([data], {type: 'text/csv'});
    //         let filename = 'users.csv'
    //
    //         if (window.navigator.msSaveBlob) {
    //             window.navigator.msSaveBlob(downloadData, filename); // IE用
    //         } else {
    //             let downloadUrl  = (window.URL || window.webkitURL).createObjectURL(downloadData);
    //             let link = document.createElement('a');
    //             link.href = downloadUrl;
    //             link.download = filename;
    //             link.click();
    //             (window.URL || window.webkitURL).revokeObjectURL(downloadUrl);
    //         }
    //     }).fail((data, status, jqXHR) => {
    //         alert('OMG!');
    //     });
    // }
  },
  computed: {
    params () {
      const form = this.forms.find(f => f.id === this.data_type)
      return {
        data_type: form.id,
        type: form.type || 0,
        center_id: this.center_id,
        date_from: this.date_from,
        date_to: this.date_to,
        vendor_cd: form.vendor_cd ? form.vendor_cd : '',
        staff_id: form.staff_id ? form.staff_id : ''
      }
    },
    filename () {
      const form = this.forms.find(f => f.id === this.data_type)
      return form.title.replace(/\u{3000}/ug, '')
    },
    filterdStaffs () {
      return this.staffs.filter(staff => staff.profile && staff.profile.center_id === this.center_id)
    }
  }
}
</script>
