<template>
  <section class="content-footer">
    <slot></slot>
  </section>
</template>

<script>
export default {
  name: 'ContentFooter'
}
</script>

<style scoped>
.content-footer {
  position: relative;
  padding: 0 15px;
}
</style>
