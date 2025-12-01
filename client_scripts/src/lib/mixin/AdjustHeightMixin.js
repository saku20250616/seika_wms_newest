import { Bus } from '@/lib/Bus'

export default {
  data () {
    return {
      resizeHandler: null
    }
  },

  mounted () {
    const $boxHeader = $('.box-header', this.$refs.box)
    const $boxFooter = $('.box-footer', this.$refs.box)
    const $boxBody = $('.box-body', this.$refs.box)
    const $tableHeader = $boxBody.find('.table-wrapper-header')
    const $tableBody = $boxBody.find('.table-wrapper-body')

    this.resizeHandler = function (e) {
      $boxBody.height(e.contentHeight - $boxHeader.outerHeight() - $boxFooter.outerHeight() - 15)
      $tableBody.css({ 'max-height': ($boxBody.height() - $tableHeader.height() - 25) + 'px' })
    }

    Bus.$on('resize-box', this.resizeHandler)
  },

  destroyed () {
    Bus.$off('resize-box', this.resizeHandler)
  }
}
