// import SpinnerMixin from '@/lib/mixin/SpinnerMixin'
import paginate from 'vuejs-paginate'
import VeeValidate from 'vee-validate'
import MyApp from '@/lib/plugins/MyApp'

// moment.locale('ja')

Vue.use(VeeValidate)
Vue.use(MyApp)

// eslint-disable-next-line no-new
new Vue({
  el: '#main',
  // mixins: [SpinnerMixin/*, ToastMixin */],
  components: {
    paginate
    // modal,
  },
  data: {
    paging: {
      count: 0,
      pageCount: 0
    },
    vendors: [],
    current: {
      id: null,
      cd: '',
      name: '',
      short_name: '',
      fax: '',
      shiharaisaki_cd: '',
      general_flg1: '',
      general_flg2: ''
    }
  },
  created () {
    this.load()
  },
  methods: {
    async load () {
      // try {
      //   const { vendors } = fetch('vendors/index')
      //   this.vendors = vendors
      // } catch (e) {
      //   this.$showError(e.message)
      // }
      fetch('vendors/index')
        .then(
          res => {
            this.vendors = res.vendors
          },
          err => {
            this.$showError(err.message)
          }
        )
    },

    edit (vendor) {
      Object.assign(this.current, vendor)
    },

    checked (vendor) {
      this.save(vendor)
    },

    ok (vendor) {
      if (this.$validator.validateAll()) {
        this.save(vendor)
      }
      //            this.resetCurrent()
    },

    cancel (vendor) {
      Object.assign(vendor, this.current)
      if (vendor.id === false) {
        this.vendors.some((element, index) => {
          if (element === vendor) this.vendors.splice(index, 1)
        })
      }
      this.resetCurrent()
    },

    resetCurrent () {
      this.current.id = null
      this.current.name = ''
      this.current.short_name = ''
      this.current.fax = ''
      this.current.shiharaisaki_cd = ''
      this.general_flg1 = ''
      this.general_flg2 = ''
    },

    save (vendor) {
      let uri

      if (vendor.id) {
        uri = 'vendors/edit/' + vendor.id
      } else {
        uri = 'vendors/add'
        vendor.id = null
      }

      fetch(uri, {
        method: 'POST',
        data: vendor
      }).then(
        res => {
          if (res.result) {
            Object.assign(vendor, res.vendor)
            this.resetCurrent()
          } else {
            this.$showToast('エラーが発生しました', 'error')
            this.load()
          }
        },
        err => {
          console.log(err)
          this.$showToast('エラーが発生しました', 'error')
        }
      )
    },

    createNew () {
      if (this.current.id === false) {
        this.$refs.vendor_cd[0].focus()
        return
      }
      const newRow = {
        id: false,
        cd: '',
        name: '',
        short_name: '',
        fax: '',
        shiharaisaki_cd: '',
        general_flg1: '', // 市場持帰フラグ
        general_flg2: '' // 持上フラグ
      }

      this.vendors.push(newRow)
      this.edit(newRow)
      this.$nextTick(() => {
        this.$refs.vendor_cd[0].focus()
      })
    },

    isEdit (vendor) {
      return this.current.id === vendor.id
    },

    deleteRow (vendor) {
      this.$showConfirm(`「${vendor.name}」を削除しますか？`)
        .then(() => {
          fetch('vendors/delete/' + vendor.id, {
            method: 'POST'
          })
            .then(
              res => {
                if (res.result) {
                  const index = this.vendors.indexOf(vendor)
                  if (index !== -1) {
                    this.vendors.splice(index, 1)
                    this.$showToast(`「${vendor.name}」を削除しました`)
                  }
                } else {
                  this.$showToast('エラーが発生しました', 'error')
                  this.load()
                }
              },
              err => {
                console.log(err)
                this.$showToast('エラーが発生しました', 'error')
              }
            )
        })
    }
  }
})
