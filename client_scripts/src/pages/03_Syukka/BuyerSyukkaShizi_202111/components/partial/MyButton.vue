<template>
  <a :class="buttonClassName" @click="$emit('click')">
    <i v-if="icon" :class="iconClassName"></i> <slot></slot>
  </a>
</template>

<script>
export default {
  name: 'MyButton',
  props: {
    type: {
      type: String,
      default: 'default',
      required: false
    },
    icon: {
      type: String,
      required: false
    }
  },
  computed: {
    buttonClassName () {
      return `btn btn-${this.type}`
    },
    iconClassName () {
      return this.icon ? `fa fa-${this.icon}` : ''
    }
  }
}
</script>

<style scoped>

</style>
