// import Vue from 'vue'
import MyApp from '@/lib/plugins/MyApp'
import IchibaKenpin from './components/IchibaKenpin'
import SyuhinListPrintDialog from './components/SyuhinListPrintDialog'
// import ModalMixin from '@/lib/mixin/ModalMixin'
// import SpinnerMixin from '../lib/mixin/SpinnerMixin'

Vue.use(MyApp)

// eslint-disable-next-line no-new
new Vue({
  el: '#main',
  // mixins: [
  //   SpinnerMixin,
  //   ModalMixin
  // ],
  components: {
    IchibaKenpin,
    SyuhinListPrintDialog
  }
})
