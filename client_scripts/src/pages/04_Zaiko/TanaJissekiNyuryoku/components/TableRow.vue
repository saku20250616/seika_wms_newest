<template>
  <tr class="my-row">
    <td>
      <div class="form-group" style="overflow:visible">
        <input-list v-model="row.product.name" @select="setProduct" :callback="getSuggestsByName()"
                    @keydown.enter.prevent="onEnter($event)" ref="product_cd"></input-list>
      </div>
    </td>
    <td>
      <div class="form-group">
        <input-origin v-model="row.origin_id" :origin-areas="origins" @keydown.enter.prevent="onEnter($event)"
                      :disabled="row.isDeleted()" position="fixed"></input-origin>
      </div>
    </td>
    <td>
      <div class="form-group">
        <input name="irisuu" type="text"
               class="form-control text-center"
               maxlength="3"
               ref="irisuu"
               v-model.number="row.irisuu"
               :disabled="row.isDeleted()"
               @keydown.enter.prevent="onEnter($event)"
               @change="onChange"
               autocomplete="off">
      </div>
    </td>
    <td>
      <div class="form-group">
        <input-date v-model="row.nyuka_date" :allow-empty="false" @keydown.enter="onEnter($event)"></input-date>
      </div>
    </td>
    <td>
      <div class="form-group">
        <select name="vendor_cd" class="form-control" v-model="row.vendor_cd" ref="vendor"
                @keydown.enter.prevent="onEnter($event)" @change="onChange" :disabled="row.isDeleted()">
          <option v-for="vendor in vendors" :value="vendor.cd" :key="vendor.cd">{{ vendor.name }}</option>
        </select>
      </div>
    </td>
    <td class="text-center" v-text="row.stock" style="position:relative">
      <i class="fa fa-spinner fa-spin" style="position:absolute;top:10px;right:5px" v-if="stockLoading"></i>
    </td>
    <td>
      <div class="form-group" :class="{ 'has-error' : errors.has('quantity')}">
        <input name="quantity" type="text" class="form-control text-center" v-model.number="row.quantity"
               ref="quantity" :disabled="row.isDeleted()" @keydown.enter.prevent="onEnter($event)"
               @change="onChange" autocomplete="off" v-validate="'required'">
      </div>
    </td>
    <td class="text-center" v-text="diff"></td>
    <td>
      <div class="form-group">
        <input name="note"
               type="text"
               class="form-control text-centetr"
               v-model="row.note" :disabled="row.isDeleted()" @keydown.enter.prevent="onEnter($event)"
               autocomplete="off">
      </div>
    </td>
    <td class="text-center">
      <div class="form-group">
        <a class="btn btn-default" @click="createRow" v-cloak ref="addBtn" tabindex="0"><i
            class="fa fa-plus"></i></a>
      </div>
    </td>
    <td class="text-center">
      <div class="form-group">
        <!--
                        <a class="btn btn-default" v-if="row.isDeleted()" @click="removeRow" v-cloak><i class="fa fa-undo"></i></a>
        -->
        <a class="btn text-danger" @click="removeRow"><i class="fa fa-trash-o"></i></a>
      </div>
    </td>
    <td class="text-center">
      <div class="form-group">
        <button class="btn btn-info" @click="print" :disabled="!row.id">印刷</button>
      </div>
    </td>
  </tr>
</template>

<style>

</style>

<script>
// import fetch from '@/lib/fetch'
import debounce from 'lodash/debounce'

export default {
  props: [
    'no',
    'vendors',
    'origins',
    'centers',
    'date',
    'center_id',
    'location_cd',
    'row',
    'isNew',
    'maxdate',
    'mindate'
  ],
  data () {
    return {
      stockLoading: false
    }
  },
  mounted () {
    if (!this.row.id) {
      this.setStock()
    }
  },
  filters: {
    zeropad (value, length = 3) {
      value = String(value)
      return value.length < length ? ('0000000000' + value).slice(length * -1) : value
    }
  },
  watch: {
    'row.product_cd': function () {
      this.checkProduct()
      // 2023-05-01 コメントアウト
      // this.setStock()
    }//,
    // 2023-05-01 コメントアウトここから
    // 'row.origin_id': function () { this.setStock() },
    // 'row.nyuka_date': function () { this.setStock() },
    // 'row.irisuu': function () { this.setStock() },
    // 'row.vendor_cd': function () { this.setStock() }
    // 2023-05-01 コメントアウトここまで
  },
  methods: {
    createRow () {
      this.$emit('add-row', this.row)
    },
    removeRow () {
      this.$emit('remove-row', this.row)
    },
    setProduct (product) {
      this.row.product_cd = product.cd
      this.row.product = product
    },
    focus (next) {
      setTimeout(() => {
        this.$refs[next].focus()
      }, 70)
    },
    onEnter (e) {
      this.$emit('focus-next', e)
    },

    onChange () {
      this.row.isDirty = true
    },
    setFoucus () {
      this.$refs.input_product.$refs.input.focus()
    },

    print () {
      this.$emit('print', this.row)
    },

    getSuggestsByCd () {
      return this._curryFetchSuggests({ min: 4, key: 'qcd' })
    },

    getSuggestsByName () {
      return this._curryFetchSuggests({ min: 2, key: 'q' })
    },

    _curryFetchSuggests ({ min, key }) {
      return function (value) {
        return new Promise(function (resolve, reject) {
          if (value.length >= min) {
            const data = {}
            data[key] = value

            fetch('products/lookup', { data, element: null })
              .then(
                (res) => {
                  resolve(res.products.slice(0, 99))
                },
                (err) => {
                  reject(err)
                }
              )
          } else {
            resolve([])
          }
        })
      }
    },

    checkProduct: debounce(function () {
      if (this.row.product_cd.length === 6 && this.row.product_cd !== this.row.product.cd) {
        this.stockLoading = true
        fetch('products/lookup', { data: { qcd: this.row.product_cd }, element: null })
          .then(
            (res) => {
              if (res.products.length === 1) {
                this.row.product = res.products[0]
              }
            }
          )
          .catch(() => { this.stockLoading = false })
      }
    }, 250),
    setStock: debounce(function () {
      if (this.row.nyuka_date &&
          this.row.vendor_cd.length === 4 &&
          this.row.product_cd.length === 6 &&
          // && this.row.origin_id
          this.row.irisuu) {
        const params = {
          center_id: this.center_id,
          location_cd: this.location_cd,
          stock_date: this.date,
          nyuka_date: this.row.nyuka_date,
          vendor_cd: this.row.vendor_cd,
          product_cd: this.row.product_cd,
          origin_id: this.row.origin_id ? this.row.origin_id : 0,
          irisuu: this.row.irisuu
        }

        fetch('stocks/product', { data: params })
          .then(
            res => {
              if (res.stock) {
                this.row.stock = res.stock.theory_stock
              } else {
                this.row.stock = 0
              }
            },
            err => {
              console.log(err)
            }
          )
      }
    }, 250)
  },
  computed: {
    diff () {
      const d = (this.row.quantity || 0) - (this.row.stock || 0)
      if (d > 0) {
        return '+' + d
      } else {
        return d
      }
    }
  }
}
</script>
