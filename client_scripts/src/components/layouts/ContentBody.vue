<template>
  <section class="content" :style="{'height': height + 'px'}">
    <slot></slot>
  </section>
</template>

<script>
// import $ from 'jquery'
import { Bus } from '@/lib/Bus'

let resizeHandler

export default {
  name: 'ContentBody',
  data () {
    return {
      height: 100
    }
  },
  mounted () {
    resizeHandler = () => {
      this.setHeight()
      Bus.$emit('resize-height', this.height - 30)
    }
    $(window).bind('resize', resizeHandler).trigger('resize')
  },
  destroyed () {
    $(window).unbind('resize', resizeHandler)
  },
  methods: {
    setHeight () {
      this.height = ($(window).height() -
          $('.content-header').outerHeight() -
          $('.content-footer').outerHeight() - 55)
    }
  }
}
</script>

<style scoped>
@media print {
  .content {
    height: auto!important;
  }
}
</style>
