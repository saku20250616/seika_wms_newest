// import Vue from 'vue/dist/vue.esm'
// import SpinnerMixin from '@/lib/mixin/SpinnerMixin'
import MyApp from '@/lib/plugins/MyApp'
import HacchuForm from './components/HacchuForm'
import VeeValidate from 'vee-validate'
import { Bus } from '@/lib/Bus'
// import $ from 'jquery'

Vue.use(MyApp)
Vue.use(VeeValidate)

// moment.locale('ja')

// eslint-disable-next-line no-new
new Vue({
  el: '#main',
  // mixins: [SpinnerMixin],
  components: {
    'hacchu-form': HacchuForm
  },
  mounted () {
    const $contentHeader = $('.content-header')
    const $window = $(window)

    const resizeHandler = () => {
      const height = $window.height() -
        $contentHeader.outerHeight() -
        50 - 30 - 10 // ヘッダ部分パディング 、.contentのパディング（15 + 15 px) 、謎高さ15px

      Bus.$emit('resize-box', { contentHeight: height })
    }

    $window.bind('resize', resizeHandler).trigger('resize')
  }
})
