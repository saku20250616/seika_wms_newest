<template>
  <tr>
    <td>{{zaiko_kubun}}</td>
    <td>{{SyukkaShiziRow.vendor.name}}</td>
    <td>{{SyukkaShiziRow.product.name}}</td>
    <td>{{SyukkaShiziRow.origin.name}}</td>
    <td class="text-right">{{SyukkaShiziRow.irisuu}}</td>
    <td class="text-right">{{SyukkaShiziRow.total}}</td>
    <td class="text-center">{{SyukkaShiziRow.delivery.name}}</td>
    <td>
      <input type="number"
             style="width:100%"
             v-model="form.checked_quantity"
             class="form-control"
             @change="inputHandler"
             maxlength="5"/>
    </td>
    <td>
      <kenpin-button :value="form.checked_flg"
                     on-text="確認済"
                     off-text="確&emsp;認"
                     @click="form.checked_flg = !form.checked_flg"/>
    </td>
  </tr>
</template>

<script>
import KenpinButton from './KenpinButton'

export default {
  name: 'SyukkaKenpinTableRow',
  components: { KenpinButton },
  props: {
    SyukkaShiziRow: Object
  },
  data () {
    return {
      form: {
        checked_quantity: this.SyukkaShiziRow.ichiba_kenpin_row.checked_quantity,
        checked_flg: this.SyukkaShiziRow.ichiba_kenpin_row.checked_flg
      }
    }
  },
  watch: {
    'form.checked_flg': function () {
      this.inputHandler()
    }
  },
  methods: {
    inputHandler () {
      this.$emit('input', this.form)
    }
  },
  computed: {
    zaiko_kubun () {
      if (this.SyukkaShiziRow.tana_row_id) {
        return '前日在庫'
      } else if (this.SyukkaShiziRow.nyuka_yotei_row_id) {
        return '入荷予定'
      } else {
        return ''
      }
    }
  }
}
</script>

<style scoped>

</style>
