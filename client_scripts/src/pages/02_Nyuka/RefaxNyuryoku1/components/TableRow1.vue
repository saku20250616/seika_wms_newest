<template>
    <tr class="my-row">
        <td class="text-center">{{row.hacchu_no | formatHacchuNo}}</td>
        <td v-text="row.vendor.name"></td>
        <td>
            <div class="form-group">
                <input-date v-model="row.nyuka_yotei_date" @keydown.enter.prevent="onEnter($event)"
                            @blur="onBlur"></input-date>
            </div>
        </td>
        <td>
            <div class="form-group">
                <input-list v-model="row.product.name" @select="setProduct" :callback="getSuggestsByName()"
                            @keydown="onEnter($event)" @blur="onBlur"></input-list>
            </div>
        </td>
        <td>
            <div class="form-group">
                <input-origin v-model="row.origin_id" :origin-areas="origins" @keydown.enter.prevent="onEnter($event)"
                              :disabled="!!row.deleted" @blur="onBlur" position="fixed"></input-origin>
            </div>
        </td>
        <td>
            <div class="form-group">
                <input name="irisuu" type="number"
                       class="form-control text-center"
                       maxlength="3"
                       ref="irisuu"
                       v-model.number="row.irisuu"
                       :disabled="!!row.deleted"
                       @keydown.enter.prevent="onEnter($event)"
                       @change="onChange"
                       autocomplete="off"
                       @blur="onBlur">
            </div>
        </td>
        <td>
            <div class="form-group">
                <input name="quantity" type="number" class="form-control text-center" v-model.number="row.quantity"
                       ref="quantity" :disabled="!!row.deleted" @keydown.enter.prevent="onEnter($event)"
                       @change="onChange" autocomplete="off" @blur="onBlur">
            </div>
        </td>
        <td class="text-center">
            <div class="form-group">
                <input name="binshitei_flg" type="checkbox" class="large" v-model="row.binshitei_flg"
                       :disabled="!!row.deleted" ref="binshitei_flg" @keydown.enter.prevent="onEnter($event)"
                       tabindex="0" @change="onChange" @blur="onBlur">
            </div>
        </td>
        <td class="text-center">
            <div class="form-group">
                <input name="genryo_flg" type="checkbox" class="large" v-model="row.genryo_flg" ref="genryo_flg"
                       :disabled="!!row.deleted" @keydown.enter.prevent="onEnter($event)" @change="onChange"
                       @blur="onBlur">
            </div>
        </td>
        <td>
            <div class="form-group">
                <input name="note" type="text" class="form-control" v-model="row.note" ref="note"
                       :disabled="!!row.deleted" @keydown.enter.prevent="onEnter($event)" @change="onChange"
                       @blur="onBlur">
            </div>
        </td>
        <td class="text-center">
            <div class="form-group">
                <a class="btn" @click="createRow" v-cloak ref="addBtn" tabindex="0"><i
                        class="fa fa-plus"></i></a>
            </div>
        </td>
        <td class="text-center">
            <div class="form-group">
                <button class="btn btn-default" @click="editUchiwake">
                    <i class="fa fa-edit"
                       :class="{'text-green': validUchiwake, 'text-red': row.nyuka_yotei_uchiwake_rows.length && !validUchiwake }"></i>
                </button>
            </div>
        </td>
        <td class="text-center">
            <div class="form-group" v-text="row.staff.name"></div>
        </td>
        <td class="text-center">
            <a class="btn text-danger" @click="removeRow" href="#"><i
                    class="fa fa-trash-o"></i></a>
        </td>
    </tr>
</template>

<style scoped>
</style>

<script>
// import fetch from '@/lib/fetch'
// import InputOrigin from '@/components/InputOrigin'
// import InputDate from '@/components/InputDate'
// import InputList from '@/components/InputList'

export default {
  name: 'TableRow',
  // components: {
  //   InputOrigin,
  //   InputDate,
  //   InputList
  // },
  props: [
    'vendors',
    'origins',
    'centers',
    'staffs',
    'row',
    'maxdate',
    'mindate'
  ],
  data () {
    return {}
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

    checkProduct () {
      if (this.row.product_cd.length === 6 && this.row.product_cd !== this.row.product.cd) {
        fetch('products/lookup', { data: { qcd: this.row.product_cd }, element: null })
          .then(
            (res) => {
              if (res.products.length === 1) {
                this.row.product = res.products[0]
              }
            }
          )
      }
    },

    onBlur () {
      //                if (this.isLastRow && this.isValid) {
      //                    this.$emit('add-row');
      //                }
    },

    editUchiwake () {
      this.$emit('edit-uchiwake', this.row)
    },
    uchiwakeEditable (row) {
      return row.vendor.general_flg1 && !row.hacchu_no.match(/^9999/)
    }
  },
  computed: {
    validUchiwake () {
      if (this.row.nyuka_yotei_uchiwake_rows.length > 0) {
        return this.row.quantity === this.uchiwakeTotal
      }
      return false
    },
    uchiwakeTotal () {
      return this.row.nyuka_yotei_uchiwake_rows.reduce((carry, item) => carry + item.quantity, 0)
    }

  },
  filters: {
    formatHacchuNo (value) {
      const m = value.match(/^(\d{4})(\d{8})(\d{2})$/)
      return m ? m[1] + '-' + m[2] + '-' + m[3] : ''
    }
  }
}
</script>
