import TanaRow from '@/models/TanaRow'
import TableRow from './components/TableRow'
// import modal from '@/lib/modal'
// import SpinnerMixin from '@/lib/mixin/SpinnerMixin'
// import InputDate from '@/components/InputDate'
import PrintTanzaku from '@/lib/PrintTanzaku'
import { find } from 'lodash'
import VeeValidate from 'vee-validate'
import { scanTanzaku } from '@/lib/utils'
import MyApp from '@/lib/plugins/MyApp'

Vue.use(VeeValidate)
Vue.use(MyApp)

// moment.locale('ja')

// eslint-disable-next-line no-new
new Vue({
  el: '#main',
  // mixins: [SpinnerMixin],
  data: {
    tana: {
      tana_rows: []
    },
    date: moment(new Date()).format('YYYY/MM/DD'),
    center_id: '',
    location_cd: '',
    vendors: [],
    centers: [],
    origins: [],
    locations: [],
    rows: [],
    flash: {
      type: 'info',
      message: '',
      show: false
    },
    barcode: '',
    tanzaku: {
      show: false
    },
    selectedFile: null,
    selectedIchibaFile: null,
    view: true
  },
  components: {
    TableRow,
    PrintTanzaku
  },
  computed: {
    filteredLocations () {
      return this.locations.filter(obj => obj.type === 1 && obj.center_id === this.center_id)
    },
    isLocationIchiba () {
      return /002$/.test(this.location_cd)
    }
  },
  watch: {
    center_id: function () {
      if (this.filteredLocations.length) {
        this.location_cd = this.filteredLocations[0].cd
      } else {
        this.location_cd = ''
      }
    },
    location_cd: function () {
      this.$nextTick(() => {
        this.load()
      })
    },
    date: function () {
      this.$nextTick(() => {
        this.load()
      })
    }
  },

  mounted () {
    this.vendors = JSON.parse(this.$refs.data.dataset.vendors)
    this.centers = JSON.parse(this.$refs.data.dataset.centers)
    this.origins = JSON.parse(this.$refs.data.dataset.origins)
    this.locations = JSON.parse(this.$refs.data.dataset.locations)
    this.center_id = parseInt(this.$refs.data.dataset.centerId)
    this.$nextTick(() => {
      this.location_cd = this.$refs.data.dataset.locationCd
    })

    // this.center_id = this.centers.length ? this.centers[0].id : 1
    // this.location_cd = this.filteredLocations.length ? this.filteredLocations[0].id: null;

    $(this.$refs.date).datepicker({
      language: 'ja',
      autoclose: true
    }).on('changeDate', () => {
      this.date = this.$refs.date.value
    })
  },

  methods: {
    createRow (row = {}) {
      if (!row.id) {
        row.center_id = this.center_id
        row.location_cd = this.location_cd
        row.date = this.date
      }
      return new TanaRow(row)
    },

    addRow (row) {
      const idx = this.rows.indexOf(row)

      if (idx !== -1) {
        this.rows.splice(idx + 1, 0, this.createRow())
      }
    },

    async removeRow (row) {
      // this.$showConfirm('削除確認', '削除してよろしいですか？')
      //   .then(
      //     () => {
      //       const idx = this.rows.indexOf(row)
      //
      //       if (row.isNew()) {
      //         this.rows.splice(idx, 1)
      //       } else {
      //         fetch('tanas/delete/' + row.id, { method: 'POST' })
      //           .then(
      //             res => {
      //               if (res.result) this.rows.splice(idx, 1)
      //             },
      //             err => {
      //               // this.showModal('alert', 'エラー', err.message)
      //               this.$showError(err.message)
      //             }
      //           )
      //       }
      //     }
      //   )
      await this.$showConfirm('削除確認', '削除してよろしいですか？')
      const idx = this.rows.indexOf(row)
      if (row.isNew()) {
        this.rows.splice(idx, 1)
      } else {
        try {
          const { result } = await fetch('tanas/delete/' + row.id, { method: 'POST' })
          if (result) this.rows.splice(idx, 1)
        } catch (error) {
          this.$showError(error.message)
        }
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

    async load () {
      if (!this.center_id || !this.location_cd || !this.date) {
        return false
      }

      const params = {
        center_id: this.center_id,
        location_cd: this.location_cd,
        date: this.date
      }
      // fetch('tanas/input-index', { data: params })
      //   .then(
      //     res => {
      //       if (res.rows.length) {
      //         this.rows = res.rows.map(r => new TanaRow(r))
      //       } else {
      //         this.rows = [this.createRow()]
      //       }
      //     },
      //     err => {
      //       // this.showModal('alert', '読込エラー', err.message)
      //       this.$showError(err.message)
      //     }
      //   )
      try {
        const { rows } = await fetch('tanas/input-index', { data: params })
        if (rows.length) {
          this.rows = rows.map(r => new TanaRow(r))
        } else {
          this.rows = [this.createRow()]
        }
      } catch (error) {
        this.$showError(error.message)
      }
    },

    async save () {
      // HTML5 Form Validationをチェック
      const form = document.getElementById('myForm')
      if (form && !form.checkValidity()) {
        return false
      }

      if (!this.tana.id) {
        this.tana.date = this.date
        this.tana.center_id = this.center_id
        this.tana.location_cd = this.location_cd
      }

      // 未入力の行などを除外した配列取得
      this.rows = this.rows.filter(row => row.isValid())

      // fetch('tanas/save',
      //   {
      //     method: 'post',
      //     data: this.rows
      //   })
      //   .then(
      //     (res) => {
      //       if (res.result) {
      //         // 再読み込み
      //         this.load()
      //         this.$showToast('保存されました')
      //       } else {
      //         this.$showToast('保存できませんでした', 'error')
      //       }
      //     },
      //     (err) => {
      //       this.$showError(err.message)
      //     }
      //   )

      try {
        const { result } = await fetch('tanas/save', { method: 'POST', data: this.rows })
        if (result) {
          // 再読み込み
          await this.load()
          this.$showToast('保存されました')
        } else {
          this.$showToast('保存できませんでした', 'error')
        }
      } catch (error) {
        this.$showError(error.message)
      }
    },

    scanBarcode: function () {
      const match = scanTanzaku(this.barcode)

      if (match) {
        const obj = {
          center_id: this.center_id,
          location_cd: this.location_cd,
          date: this.date,
          nyuka_date: match.nyuka_date,
          vendor_cd: match.vendor_cd,
          product_cd: match.product_cd,
          origin_id: match.origin_id,
          irisuu: match.irisuu
        }

        // 同一商品がすでに存在しないか
        let index = this.findIndex(obj)

        let row
        if (index < 0) {
          if (this.rows.length === 1 && !this.rows[0].product_cd) {
            row = this.rows[0]
            Object.assign(row, obj)
          } else {
            row = new TanaRow(obj)
            this.rows.push(row)
          }

          row.origin = this.findOrigin(row.origin_id)
          this.setProduct(row)
        }

        this.$nextTick(() => {
          if (index < 0) {
            index = this.findIndex(row)
          }
          this.$refs.tableRow[index].$refs.quantity.focus()
          this.$refs.tableRow[index].$refs.quantity.scrollIntoView()
        })
      } else {
        this.$showToast('無効なバーコードのため確認できません', 'error')
      }

      this.barcode = ''
    },
    async print (row) {
      const tanzakuData = [
        moment(row.nyuka_date).format('YYYYMMDD'),
        this.makeBarcode(row),
        row.vendor ? row.vendor.name : '',
        row.product ? row.product.name : '',
        this.getOriginName(row.origin_id),
        row.irisuu,
        row.quantity,
        ''
      ]
      // fetch('tanas/print_tanzaku',
      //   {
      //     method: 'post',
      //     data: {
      //       print_data: [tanzakuData]
      //     }
      //   })
      //   .then(
      //     (res) => {
      //       if (res.result) {
      //         this.$showToast('短冊印刷が実行されました', 'info')
      //       } else {
      //         this.$showToast(res.message, 'error')
      //       }
      //     },
      //     (err) => {
      //       this.$showToast(err.message, 'error')
      //     }
      //   )

      try {
        const response = await fetch('tanas/print_tanzaku',
          {
            method: 'post',
            data: {
              center_id: this.center_id,
              print_data: [tanzakuData]
            }
          })
        if (response.result) {
          this.$showToast('短冊印刷が実行されました', 'info')
        } else {
          this.$showToast(response.message, 'error')
        }
      } catch (error) {
        this.$showToast(error.message, 'error')
      }
    },
    getOriginName (originId) {
      let origin
      this.origins.forEach((area) => {
        console.log(area)
        const _origin = area.origins.find(o => o.id === originId)
        if (_origin) {
          origin = _origin
          return false
        }
      })
      if (origin) {
        return origin.name
      }
      return ''
    },
    makeBarcode (row) {
      return moment(row.nyuka_date).format('YYYYMMDD') + row.vendor_cd + row.product_cd +
        ('000' + row.origin_id).slice(-3) + ('000' + row.irisuu).slice(-3)
    },
    findOrigin (originId) {
      let ret

      this.origins.some(obj => {
        const origin = find(obj.origins, o => o.id === originId)

        if (origin) {
          ret = origin
          return true
        }

        return false
      })

      return ret
    },

    findIndex (obj) {
      return this.$refs.tableRow.findIndex(r => {
        const row = r.row
        return row.nyuka_date === obj.nyuka_date &&
          row.vendor_cd === obj.vendor_cd &&
          row.product_cd === obj.product_cd &&
          row.origin_id === obj.origin_id &&
          row.irisuu === obj.irisuu
      })
    },

    async setProduct (row) {
      // fetch('products/lookup', {
      //   data: { cd: row.product_cd }
      // }).then(data => {
      //   if (data.products.length === 1) {
      //     row.product = data.products[0]
      //   }
      // })
      try {
        const { products } = await fetch('products/lookup', {
          data: { cd: row.product_cd }
        })
        if (products.length === 1) {
          row.product = products[0]
        }
      } catch (error) {
        this.$showError(error.message)
      }
    },

    // setTanaData (tana) {
    //   this.tana = {
    //     id: tana.id,
    //     date: moment(tana.date).format('YYYY/MM/DD'),
    //     center_id: tana.center_id,
    //     // warehouse_id: tana.warehouse_id,
    //     location_cd: tana.loaction_cd,
    //     tana_rows: tana.tana_rows.map(obj => new TanaRow(obj))
    //   }
    // },

    fileSelected (e) {
      this.selectedFile = e.target.files[0]
    },
    async importData () {
      if (!this.selectedFile) {
        // this.showModal('alert', 'エラー', 'CSVファイルを選択してください');
        this.$showError('ファイルを選択してください')
        return
      }

      if (this.selectedFile) {
        const formData = new FormData()
        formData.append('csvfile', this.selectedFile)
        formData.append('center_id', this.center_id)
        formData.append('location_cd', this.location_cd)
        formData.append('date', this.date)

        // fetch('tanas/import', {
        //   method: 'post',
        //   data: formData
        // }).then(
        //   res => {
        //     if (res.result) {
        //       $('#importForm').collapse('hide')
        //       this.load()
        //       // this.showModal('alert',  '完了', res.num_rows + '件のレコードが保存されました');
        //       this.$showMessage('完了', res.num_rows + '件のレコードが保存されました')
        //     } else {
        //       // this.showModal('alert', 'エラー', res.message);
        //       this.$showError(res.message)
        //     }
        //     this.resetInputFileElement()
        //   },
        //   err => {
        //     // this.showModal('alert', err.message);
        //     this.$showError(err.message)
        //     this.resetInputFileElement()
        //   }
        // )

        try {
          const response = await fetch('tanas/import', {
            method: 'post',
            data: formData
          })
          if (response.result) {
            $('#importForm').collapse('hide')
            await this.load()
            this.$showMessage('完了', response.num_rows + '件のレコードが保存されました')
          } else {
            this.$showError(response.message)
          }
          this.resetInputFileElement()
        } catch (error) {
          this.$showError(error.message)
          this.resetInputFileElement()
        }
      }
    },
    async download () {
      const params = {
        center_id: this.center_id,
        location_cd: this.location_cd,
        date: this.date
      }
      try {
        const data = await fetch('tanas/export', {
          method: 'get',
          data: params,
          blob: true
        })

        const downloadData = new Blob([data], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' })
        const filename = '棚卸データ.xlsx'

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
      } catch (error) {
        this.$showError(error.message)
      }
    },
    // ichibaFileSelected (e) {
    //   this.selectedIchibaFile = e.target.files[0]
    // },
    async importIchibaData () {
      if (!this.selectedIchibaFile) {
        this.$showError('ファイルを選択してください')
        return
      }

      if (this.selectedIchibaFile) {
        const formData = new FormData()
        formData.append('file', this.selectedIchibaFile)
        formData.append('center_id', this.center_id)
        formData.append('location_cd', this.location_cd)
        formData.append('date', this.date)

        try {
          const response = await fetch('tanas/import_ichiba', {
            method: 'post',
            data: formData
          })

          if (response.result) {
            $('#importIchibaForm').collapse('hide')
            await this.load()
            this.$showMessage('完了', response.num_rows + '件のレコードが保存されました')
          } else {
            this.$showError(response.message)
          }
          this.resetInputFileElement()
        } catch (error) {
          this.$showError(error.message)
          this.resetInputFileElement()
        }
      }
    },
    resetInputFileElement () {
      this.view = false
      this.$nextTick(() => {
        this.view = true
      })
    }
  }
})
