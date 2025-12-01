<template>
  <small>{{ formattedValue }}</small>
</template>

<script>
export default {
  name: 'FormatHacchuNo',
  props: {
    value: String
  },
  computed: {
    formattedValue () {
      return this.value.replace(/^(\d{4})(\d{8})(\d{2})$/, '$1-$2-$3')
    }
  }
}
</script>

<style scoped>

</style>
