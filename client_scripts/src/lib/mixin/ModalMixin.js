export default {

  data () {
    return {
      modal: {
        mode: 'alert',
        title: '',
        message: '',
        callback: null,
        show: false
      }
    }
  },

  // data: {
  //     modal: {
  //         mode: 'alert',
  //         title: '',
  //         message: '',
  //         callback: null,
  //         show: false
  //     }
  // },

  methods: {
    showModal (mode, title, body, callback = null) {
      this.modal.title = title
      this.modal.body = body
      this.modal.mode = mode
      this.modal.show = true
      this.modal.callback = callback
    }
  }

}
