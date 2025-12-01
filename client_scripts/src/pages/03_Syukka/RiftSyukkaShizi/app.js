/* eslint-disable no-new */
// import Vue from 'vue/dist/vue.esm'
import ModalMixin from '@/lib/mixin/ModalMixin'
// import SpinnerMixin from '@/lib/mixin/SpinnerMixin'
import RiftSyukkaShizi from './Components/RiftSyukkaShizi'
import dateFormat from '@/lib/filters/dateFormat'
import MyApp from '@/lib/plugins/MyApp'

// moment.locale('ja')

Vue.use(MyApp)

Vue.filter('dateFormat', dateFormat)

new Vue({
  el: '#main',
  mixins: [
    ModalMixin
  ],
  components: {
    // 'syukka-collect': SyukkaCollect
    RiftSyukkaShizi
  }
})
