<template>
  <div ref="box" class="box">
    <div ref="header" v-if="hasHeaderSlot" class="box-header with-border">
      <slot name="header"></slot>
    </div>
    <div ref="body" class="box-body" :style="{height: height + 'px'}">
      <slot></slot>
    </div>
    <div ref="footer" v-if="hasFooterSlot" class="box-footer">
      <slot name="footer"></slot>
    </div>
  </div>
</template>

<script>
import { Bus } from '@/lib/Bus'

// let handler;

export default {
  name: 'ContentBox',
  data () {
    return {
      height: 100
    }
  },
  mounted () {
    Bus.$on('resize-height', this.setHeight)
  },
  destroy () {
    Bus.$off('resize-height', this.setHeight)
  },
  methods: {
    setHeight (height) {
      this.height = height -// this.$refs.box.clientHeight
          (this.hasHeaderSlot ? this.$refs.header.clientHeight : 0) -
          (this.hasFooterSlot ? this.$refs.footer.clientHeight : 0)
    }
  },
  computed: {
    hasHeaderSlot () {
      return !!this.$slots.header
    },
    hasFooterSlot () {
      return !!this.$slots.footer
    }
  }
}
</script>

<style scoped>
.box {
  height: 100%;
  position: relative;
}

@media print {
  .box-body {
    height: auto!important;
  }
}
</style>
