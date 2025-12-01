<template>
  <span :class="{'red': value < 0, 'blue': value > 0}" v-text="plusMinusValue"></span>
</template>

<script>
export default {
  name: 'PlusMinus',
  props: {
    value: Number
  },
  computed: {
    plusMinusValue () {
      if (this.value > 0) {
        return '+' + this.value
      } else if (this.value < 0) {
        return this.value
      } else {
        return ''
      }
    }
  }
}
</script>

<style>

</style>
