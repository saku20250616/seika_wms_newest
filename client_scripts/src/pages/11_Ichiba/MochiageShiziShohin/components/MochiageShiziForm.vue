<template>
    <div>
        <!-- START content-header -->
        <content-header>
            <h1>持上指示商品</h1>
        </content-header>
        <!-- END content-header -->

        <!-- START content-body -->
        <content-body>
            <content-box>
                <form slot="header" class="form form-inline" @submit.prevent>
                    <div class="form-group">
                        <input-date v-model="search.date" :allow-empty="false" />
                    </div>
                    <div class="form-group">
                        <select class="form-control" v-model="search.vendor_cd">
                            <option  value="">ベンダー</option>
                            <option v-for="vendor in mochiageVendors" :key="vendor.cd" :value="vendor.cd" v-once>{{vendor.name}}</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <select class="form-control" v-model="search.delivery_id">
                            <option value="">便</option>
                            <option v-for="delivery in deliveries" :key="delivery.id" :value="delivery.id">{{delivery.name}}</option>
                        </select>
                    </div>
                    <div class="pull-right buttons">
                        <button class="btn btn-default" :disabled="!rows.length" @click="downloadPdf">印刷</button>
                        <button class="btn btn-default" @click="download" :disabled="!rows.length"><i
                                class="fa fa-download"></i>ダウンロード
                        </button>
                    </div>
                </form>
                <div class="scrollable-table-wrapper">
                    <table id="table1" class="table table-condensed sticky">
                        <thead>
                        <tr class="info">
                            <th class="left">商品名</th>
                            <th class="left">産地</th>
                            <th class="left">入数</th>
                            <th class="left">出荷便</th>
                            <th class="left">合計</th>
                            <th class="" v-for="store in stores" :key="store.cd" v-text="store.no" v-once></th>
                            <th class="right">振分</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr v-for="(row, index) in rows" :key="index">
                            <td class="left">{{row.product ? row.product.name : undefined}}</td>
                            <td class="left">{{row.origin ? row.origin.name : undefined}}</td>
                            <td class="left text-center">{{row.irisuu}}</td>
                            <td class="left text-center">{{row.delivery ? row.delivery.name : undefined}}</td>
                            <td class="left text-center">{{row.total}}</td>
                            <td class="quantity" v-for="store in stores" :key="store.cd" v-text="row.allocationMap[store.cd] || ''"></td>
                            <td class="right">
                                <a href="#" class="btn" @click="allocationsEdit(row)"><i class="fa fa-edit"></i></a>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </content-box>
        </content-body>
        <!--END content-body -->

        <!-- START cotnent-footer -->
        <content-footer>

        </content-footer>
        <!-- END content-footer -->
        <modal name="allocations-edit" height="460" @before-close="target=null">
            <div v-if="target" class="box">
                <div class="box-header with-border">
                    <div class="col-sm-6">
                        <h2 class="box-title">振分設定</h2>
                    </div>
                    <div class="col-sm-6" style="font-size:14pt">
                        <div class="col col-sm-6">合計：<span v-text="target.total"></span>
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
                                    {{target.allocationMap[location.cd] || ''}}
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
#table1 thead th {
    width: 60px;
}
#table1 tbody td.quantity {
    text-align: center;
    height: 3.2em;
}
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
.box td.quantity {
    text-align: center;
    height: 3.5em;
}
table.maruhyou {
    table-layout: fixed;
}
.buttons button {
    min-width: 100px;
    margin-left: 12px;
}
</style>

<script>
import chunk from 'lodash/chunk'
import moment from 'moment'
import BASE_URL from 'BASE_URL'

export default {
  name: 'MochiageShiziForm',
  props: {
    centers: Array,
    locations: Array,
    deliveries: Array,
    origins: Array,
    vendors: Array,
    login_user: Object,
    defaultCenterId: Number
  },
  data () {
    return {
      search: {
        center_id: '',
        date: moment(new Date()).format('YYYY/MM/DD'),
        delivery_id: '',
        vendor_cd: ''
      },
      rows: [],
      target: null
    }
  },
  watch: {
    'search.date': function () {
      this.load()
    },
    'search.vendor_cd': function () {
      this.load()
    },
    'search.delivery_id': function () {
      this.load()
    }
  },
  created () {
    this.search.center_id = this.defaultCenterId
  },
  mounted () {
    this.load()
  },
  methods: {
    async load () {
      // const params = {
      //   center_id: this.search.center_id,
      //   date: this.search.date,
      //   delivery_id: this.search.delivery_id,
      //   vendor_cd: this.search.vendor_cd
      // }
      const params = { ...this.search }

      const rows = await fetch('mochiage-shizi/index', { data: params })
      this.rows = rows.map(row => {
        row.allocationMap = row.allocations.reduce((map, allocation) => {
          map[allocation.location_cd] = allocation.quantity
          return map
        }, {})
        return row
      })
    },
    allocationsEdit (row) {
      this.target = row
      this.$modal.show('allocations-edit')
    },
    closeModal () {
      this.$modal.hide('allocations-edit')
    },
    download () {
      fetch('mochiage-shizi/download', {
        method: 'POST',
        data: this.search,
        blob: true
      }).then(
        data => {
          const downloadData = new Blob([data], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' })
          const filename = '持上指示商品.xlsx'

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
    },
    downloadPdf () {
      // const data = await fetch('/mochiage-shizi/download-pdf', {
      //   method: 'POST',
      //   data: this.search,
      //   blob: true
      // })
      const params = new URLSearchParams(this.search)
      window.open(BASE_URL + '/mochiage-shizi/download-pdf?' + params.toString(), '_blank')
    }
  },
  computed: {
    stores () {
      return this.locations.filter(location => location.center_id === this.search.center_id && location.type === 2)
    },
    dividedLocations () {
      // return chunk(this.availableLocations, 10)
      return chunk(this.stores, 10)
    },
    mochiageVendors () {
      return this.vendors.filter(vendor => vendor.general_flg2)
    }
  }
}
</script>
