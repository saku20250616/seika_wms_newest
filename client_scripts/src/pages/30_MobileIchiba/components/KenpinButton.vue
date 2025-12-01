<template>
  <button :class="{btn: true, 'btn-secondary': !value, 'btn-success': value}"
          v-html="value ? onText : offText"
          @click="$emit('click')"></button>
</template>

<script>
export default {
  name: 'KenpinButton',
  props: ['value', 'onText', 'offText']
}
</script>

<style scoped>

</style>
