// import Vue from "vue/dist/vue.esm";
// import SpinnerMixin from '@/lib/mixin/SpinnerMixin'
import MyApp from '@/lib/plugins/MyApp'
import HacchuForm from './components/HacchuForm'
import VeeValidate from 'vee-validate'

Vue.use(MyApp)
Vue.use(VeeValidate)

// eslint-disable-next-line no-new
new Vue({
  el: '#main',
  components: {
    HacchuForm
  }
  // mixins: [SpinnerMixin]
  // mounted() {
  //     const $contentHeader = $('.content-header');
  //     const $window = $(window);
  //
  //     const resizeHandler = () => {
  //         let height = $window.height()
  //             - $contentHeader.outerHeight()
  //             - 50 -30 -10;   // ヘッダ部分パディング 、.contentのパディング（15 + 15 px) 、謎高さ15px
  //
  //         Bus.$emit('resize-box', { contentHeight: height });
  //     };
  //
  //     $window.bind('resize', resizeHandler).trigger('resize');
  // },
})
