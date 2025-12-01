<template>
  <tr class="my-row" :class="{ deleted: row.deleted }">
    <td>
      <div class="form-group">
        <select
          ref="vendor"
          v-model="row.vendor_cd"
          name="vendor_cd"
          class="form-control"
          @keydown.enter.prevent="onEnter($event)"
          @change="onChange"
          @blur="onBlur"
        >
          <option
            v-for="(vendor, index) in vendors"
            :key="index"
            :value="vendor.cd"
          >
            {{ vendor.name }}
          </option>
        </select>
      </div>
    </td>
    <td>
      <div class="form-group">
        <input-date
          v-model="row.nyuka_yotei_date"
          @keydown.enter.prevent="onEnter($event)"
          :minDate="mindate"
          @blur="onBlur"
        ></input-date>
      </div>
    </td>
    <td>
      <div class="form-group">
        <input-product
          v-model="row.product"
          @keydown="onEnter($event)"
          @blur="onBlur"
        ></input-product>
      </div>
    </td>
    <td>
      <div class="form-group">
        <input-origin
          v-model="row.origin_id"
          :origin-areas="origins"
          @keydown.enter.prevent="onEnter"
          @blur="onBlur"
          position="fixed"
        ></input-origin>
      </div>
    </td>
    <td>
      <div class="form-group">
        <input
          type="number"
          name="irisuu"
          ref="irisuu"
          maxlength="3"
          class="form-control text-center"
          v-model.number="row.irisuu"
          @keydown.enter.prevent="onEnter($event)"
          @change="onChange"
          min="1"
          @blur="onBlur"
          autocomplete="off"
        />
      </div>
    </td>
    <td>
      <div
        class="form-group"
        :class="{ 'has-error': errors.first('quantity') }"
      >
        <input
          type="number"
          name="quantity"
          class="form-control text-center"
          ref="quantity"
          v-model.number="row.quantity"
          @keydown.enter.prevent="onEnter($event)"
          @change="onChange"
          min="1"
          max="999"
          maxlength="3"
          v-validate="'required|numeric'"
          @blur="onBlur"
        />
      </div>
    </td>
    <td class="text-center">
      <div class="form-group">
        <input
          type="checkbox"
          class="large"
          v-model="row.binshitei_flg"
          ref="binshitei_flg"
          @keydown.enter.prevent="onEnter($event)"
          tabindex="0"
          @change="onChange"
          @blur="onBlur"
        />
      </div>
    </td>
    <td class="text-center">
      <div class="form-group">
        <input
          type="checkbox"
          class="large"
          v-model="row.genryo_flg"
          ref="genryo_flg"
          @keydown.enter.prevent="onEnter($event)"
          @change="onChange"
          @blur="onBlur"
        />
      </div>
    </td>
    <td class="text-center">
      <a href="javascript:void(0)" @click="removeRow"
        ><i class="fa fa-trash-o text-red"></i
      ></a>
    </td>
  </tr>
</template>

<style>
tr.my-row {
  background-color: #ffffff;
}

tr.my-row.deleted {
  background-color: #eeeeee;
}
</style>

<script>
// import fetch from '@/lib/fetch'
import InputProduct from '@/components/InputProduct'

export default {
  name: 'TableRow',
  components: {
    'input-product': InputProduct
  },
  props: [
    'vendors',
    'origins',
    'centers',
    'row',
    'isLastRow',
    'maxdate',
    'mindate'
  ],
  data () {
    return {
      minChars: 2,
      loading: false,
      limit: 10,
      items: [],
      current: 0
    }
  },
  watch: {
    'row.product': function () {
      this.row.product_cd = this.row.product.cd
    }
  },
  computed: {
    hasItems () {
      return this.items.length > 0
    },
    isValid () {
      return (
        this.row.product_cd &&
        this.row.product &&
        this.row.product_cd === this.row.product.cd &&
        this.row.quantity &&
        this.row.vendor_cd
      )
    },
    isDeleted () {
      return !this.row.deleted
    }
  },
  methods: {
    createRow () {
      this.$emit('add-row')
    },
    removeRow () {
      this.$emit('remove-row', this.row)
    },
    resetItems () {
      this.items = []
      this.current = 0
      this.loading = false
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

    checkProduct () {
      if (
        this.row.product_cd.length === 6 &&
        this.row.product_cd !== this.row.product.cd
      ) {
        fetch('products/lookup', {
          data: { qcd: this.row.product_cd },
          element: null
        }).then((res) => {
          if (res.products.length === 1) {
            this.row.product = res.products[0]
          }
        })
      }
    },

    onBlur () {
      if (this.isLastRow && this.isValid) {
        this.$emit('add-row')
      }
    }
  }
}
</script>
