/**
 * Created by soda on 2017/05/04.
 */
import VueSpinner from 'vue-simple-spinner'

export default {
  components: {
    spinner: VueSpinner
  },
  data () {
    return {
      loading: {
        show: false,
        size: 'large',
        message: ''
      }
    }
  },
  created () {
    document.addEventListener('ajax-start', (e) => {
      this.loading.show = true
      if (e.detail.message) {
        this.loading.message = e.detail.message
      } else if (e.detail.type === 'POST') {
        this.loading.message = '保存中…'
      } else {
        this.loading.message = '読込中…'
      }
    }, false)
    document.addEventListener('ajax-end', () => {
      this.loading.show = false
      this.loading.message = ''
    }, false)
  }
  // methods: {
  //   showLoading(flag = true) {
  //     this.loading.show = flag;
  //   },
  // }
}
