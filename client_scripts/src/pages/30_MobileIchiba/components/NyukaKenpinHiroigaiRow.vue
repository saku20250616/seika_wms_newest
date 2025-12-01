<template>
  <tr>
    <td>
      <button class="btn btn-default text-danger" @click="$emit('clickRemoveHiroigaiRow')"><i class="fa fa-minus"></i>
      </button>
    </td>
    <td>
      <input-product v-model="form.product"
                     :className="{
                        'form-control': true,
                        'is-invalid': !!form.product['cd']
                        }"/>
    </td>
    <td v-text="nyukaYoteiRow.vendor.name"></td>
    <td></td>
    <td></td>
    <td></td>
    <td>
      <input-origin v-model="form.origin_id"
                    :origin-areas="origins"
                    :my-class="'form-control'"
                    position="fixed"></input-origin>
    </td>
    <td>
      <input class="form-control text-right"
             :class="{'is-invalid': errors.has('form[irisuu]')}"
             type="number"
             v-model="form.irisuu"
             name="form[irisuu]"
             data-vv-as="入数"
             v-validate="'required'"
             min="1"
             max="9999"
      >
    </td>
    <td>
      <input class="form-control text-right"
             :class="{'is-invalid': errors.has('form[quantity]')}"
             type="number"
             v-model="form.quantity"
             min="0"
             max="9999"
             name="form[quantity]"
             data-vv-as="入荷数"
             v-validate="'required'">
    </td>
    <td>
      <button class="btn btn-primary" @click="clickSaveHiroigai">登&emsp;録</button>
    </td>
  </tr>
</template>

<script>
// import KenpinButton from './KenpinButton'

export default {
  name: 'NyukaKenpinHiroigaiRow',
  // components: { KenpinButton },
  props: ['nyukaYoteiRow', 'origins'],
  data () {
    return {
      form: {
        product: {
          cd: '',
          name: ''
        },
        origin_id: '',
        irisuu: '',
        quantity: ''
      }
    }
  },
  methods: {
    updateProduct (product) {
      this.form.product = product
      this.form.product_cd = product.cd
    },
    clickSaveHiroigai () {
      this.$validator.validateAll().then((result) => {
        if (result) {
          const input = {
            product_cd: this.form.product.cd,
            irisuu: this.form.irisuu,
            origin_id: this.form.origin_id,
            quantity: this.form.quantity
          }
          this.$emit('clickSaveHiroigaiRow', input)
        }
      })
    }
  }
}
</script>
