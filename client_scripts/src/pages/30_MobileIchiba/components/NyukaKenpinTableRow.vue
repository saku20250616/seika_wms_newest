<template>
  <tr>
    <td>
      <button class="btn btn-default"
              @click="$emit('clickHiroigai')">
        <i class="fa fa-plus"></i>
      </button>
    </td>
    <td>
      <format-hacchu-no :value="nyukaYoteiRow.hacchu_no"/>
      <br/>{{ nyukaYoteiRow.product.name }}
    </td>
    <td v-text="nyukaYoteiRow.vendor.name"></td>
    <td v-text="nyukaYoteiRow.origin ? nyukaYoteiRow.origin.name : ''"></td>
    <td class="text-right" v-text="nyukaYoteiRow.irisuu"></td>
    <td class="text-right" v-text="nyukaYoteiRow.quantity"></td>
    <td>
      <input-origin :value="form.origin_id"
                    @input="updateOriginId($event)"
                    :origin-areas="origins"
                    :my-class="'form-control'"
                    position="fixed"></input-origin>
    </td>
    <td>
      <input type="number" class="form-control text-right" v-model="form.irisuu" @change="update">
    </td>
    <td>
      <input type="number" class="form-control text-right" v-model="form.quantity" @change="update">
    </td>
    <td>
      <kenpin-button :value="form.checked_flg"
                     on-text="入荷済"
                     off-text="未入荷"
                     @click="toggle"></kenpin-button>
    </td>
  </tr>
</template>

<script>
import KenpinButton from './KenpinButton'
import FormatHacchuNo from './FormatHacchuNo'

export default {
  name: 'NyukaKenpinTableRow',
  components: {
    FormatHacchuNo,
    KenpinButton
  },
  props: {
    nyukaYoteiRow: Object,
    origins: Array
  },
  data () {
    return {
      form: {
        origin_id: 0,
        irisuu: 0,
        quantity: 0,
        checked_flg: false
      }
    }
  },
  watch: {
    nyukaYoteiRow: function () {
      this.initData()
    }
  },
  mounted () {
    this.initData()
  },
  methods: {
    initData () {
      this.form.origin_id = this.nyukaYoteiRow.nyuka_rows[0].origin_id
      this.form.irisuu = this.nyukaYoteiRow.nyuka_rows[0].irisuu
      this.form.quantity = this.nyukaYoteiRow.nyuka_rows[0].quantity
      this.form.checked_flg = this.nyukaYoteiRow.nyuka_rows[0].checked_flg
    },
    toggle () {
      this.form.checked_flg = !this.form.checked_flg
      this.update()
    },
    update () {
      // this.form.checked_flg = !this.form.checked_flg
      this.$emit('update', this.form)
    },
    updateOriginId (originId) {
      this.form.origin_id = originId
      if (this.nyukaYoteiRow.nyuka_rows[0].origin_id !== originId) {
        this.update()
      }
    }
  }
}
</script>

<style scoped>

</style>
