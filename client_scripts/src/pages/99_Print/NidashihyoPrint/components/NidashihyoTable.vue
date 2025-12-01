<template>
  <table class="table table-bordered table-condensed">
    <thead>
    <tr>
      <th>No.</th>
      <th>区分</th>
      <th>ベンダー名</th>
      <th>商品名</th>
      <th>産地</th>
      <th>入数</th>
      <th>出荷数</th>
      <th>備考</th>
    </tr>
    </thead>
    <tbody>
    <tr v-for="(row,index) in rows" :key="index">
      <td class="text-center">{{row.no}}</td>
      <td>{{row.zaiko_kubun}}</td>
      <td>{{row.vendor}}</td>
      <td>{{row.product}}</td>
      <td>{{row.origin}}</td>
      <td class="text-center">{{row.irisu}}</td>
      <td class="text-right">{{row.qty}}</td>
      <td class="text-center">{{dateFormat(row.bikou)}}</td>
    </tr>
    </tbody>
  </table>
</template>

<script>
export default {
  name: 'NidashihyoTable',
  props: {
    rows: {
      type: Array
    }
  },
  methods: {
    dateFormat (str) {
      return str.replace(/^(\d{4})(\d{2})(\d{2})$/, '$1/$2/$3')
    }
  }
}
</script>

<style scoped>

</style>
