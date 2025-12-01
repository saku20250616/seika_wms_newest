<template>
  <div v-if="target" class="box" style="margin-bottom:0">
    <div class="box-header with-border">
      <div class="col-sm-6">
        <h2 class="box-title">振分ボックス</h2>
      </div>
      <div class="col-sm-6" style="font-size:14pt">
        <div class="col col-sm-6">
          在庫：
          <span v-text="stockNum"></span>
        </div>
        <div class="col col-sm-6">
          合計：
          <span
              v-text="total"
              :class="{ 'text-danger': stockNum < total }"
          ></span>
        </div>
      </div>
    </div>
    <div class="box-body">
      <table class="maruhyou table table-bordered table-condensed">
        <tbody v-for="(cols, rowIndex) in dividedLocations" :key="rowIndex">
          <tr class="info">
            <th class="no text-center" v-for="store in cols" :key="store.cd">
              <span>{{ store.yokomochi_location_cd ? store.short_name : store.no }}</span>
            </th>
          </tr>
          <tr class="my-row">
            <td
                v-for="(store, colIndex) in cols"
                :class="{disabled: target.from_location_cd === store.yokomochi_location_cd}"
                :key="store.cd"
            >
              <div class="form-group">
                  <input type="number" min="0" max="9999" :value="quantity(rowIndex*10+colIndex)" class="form-control text-right" @input="updateAllocation(rowIndex*10+colIndex, $event.target.value)">
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
    <div class="box-footer">
      <div class="row">
        <div class="col col-sm-2">
          <button class="btn btn-danger" @click="clear">クリア</button>
        </div>
        <div class="col col-sm-4 col-sm-offset-6 text-right">
          <button class="btn btn-default" @click="$emit('close')">閉じる</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import chunk from 'lodash/chunk'

export default {
  name: 'FuriwakeBox',
  props: {
    stores: Array,
    target: Object,
    stockNum: Number
  },
  methods: {
    quantity (index) {
      return this.target.allocations[index].quantity || ''
    },
    updateAllocation (index, value) {
      this.target.allocations[index].quantity = value ? parseInt(value) : 0
    },
    clear () {
      for (let i = 0; i < this.target.allocations.length; i++) {
        this.target.allocations[i].quantity = 0
      }
    }
  },
  computed: {
    total () {
      return this.target.allocations.reduce((carry, item) => carry + item.quantity, 0)
    },
    dividedLocations () {
      return chunk(this.stores, 10)
    }
  }
}
</script>

<style scoped>

</style>
