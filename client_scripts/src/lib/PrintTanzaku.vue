<template>
  <div v-if="show" id="print-tanzaku" ref="tanzaku">
    <table>
      <tr>
        <td colspan="2" style="text-align:center;width:37%" v-text="formatDate(data.nyuka_date)"></td>
        <td style="text-align:center"><img class="tanzaku-image" :src="barcode_url"></td>
      </tr>
      <tr>
        <td colspan="3" class="vendor" v-text="data.vendor.name"></td>
      </tr>
      <tr>
        <td class="td1">品&emsp;名</td>
        <td colspan="2" class="strong" v-text="data.product ? data.product.name : ''"></td>
      </tr>
      <tr>
        <td class="td1">産&emsp;地</td>
        <td colspan="2" class="strong" v-text="data.origin.name"></td>
      </tr>
      <tr>
        <td class="td1">入&emsp;数</td>
        <td colspan="2" class="strong" v-text="data.irisuu"></td>
      </tr>
      <tr>
        <td class="td1">数&emsp;量</td>
        <td colspan="2" class="strong" v-text="data.quantity"></td>
      </tr>
      <tr>
        <td class="td1">備&emsp;考</td>
        <td colspan="2" class="strong" v-text="data.note">
        </td>
      </tr>
    </table>
  </div>
</template>

<style>
#print-tanzaku {
  margin: 0;
  position: fixed;
  z-index: 99999;
  top: 0;
  left: 0;
  width: 100%;
  padding: 20px 0px;
  background-color: #ffffff;
  display: none;
}

#print-tanzaku table {
  font-size: 34pt;
  width: 100%;
  border-collapse: collapse;
  margin: 0;
}

#print-tanzaku table tr td,
#print-tanzaku table tr th {
  border: 1px solid #000;
  padding: 0.4em 0.6em;
  text-align: center;
  font-weight: bold;
}

.td1 {
  width: 28%;
}

#print-tanzaku td.vendor {
  text-align: center;
}

#print-tanzaku table tr td.strong {
  font-size: 125%;
  font-weight: bold
}

@media print {
  #print-tanzaku {
    display: block;
  }

  #closeBtn {
    display: none;
  }

  #header,
  .content-wrapper,
  #footer {
    display: none;
  }
}
</style>

<script>
// import moment from 'moment'
// import E from 'oui-dom-events'

export default {
  props: [
    'data',
    'show'
  ],
  computed: {
    barcode_url: function () {
      const code = this.data.product.cd +
          '-' + this.data.irisuu.toString() +
          '-' + ('000' + this.data.origin_cd).slice(-3) +
          '-' + moment(this.data.nyuka_date).format('YYYYMMDD') +
          '-' + this.data.vendor_cd
      return '/barcode/code128/' + code
    }
    //            nyukabi: function() {
    //                return moment(this.data.nyuka_date).format('MM月DD日');
    //            }

  },
  //        mounted() {
  //            E.delegate(document, '.tanzaku-image', 'load', () => {
  //                console.log('loaded!!');
  //                this.$emit('do-print');
  //            });
  //        },
  methods: {
    formatDate (value) {
      if (value !== '') {
        return moment(value).format('MM月DD日')
      }
      return ''
    }
  }
}
</script>
