<template>
  <div v-if="loading.show" class="spinner-wrapper">
    <div class="loading-indicator">
      <vue-spinner :size="loading.size" :message="loading.message" line-bg-color="#cccccc"></vue-spinner>
    </div>
  </div>
</template>

<script>
import VueSpinner from 'vue-simple-spinner'

export default {
  name: 'LoadingSpinner',
  components: {
    VueSpinner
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
    window.document.addEventListener('ajax-start', this.show, false)
    window.document.addEventListener('ajax-end', this.hide, false)
  },
  destroyed () {
    window.document.removeEventListener('ajax-start', this.show)
    window.document.removeEventListener('ajax-end', this.hide)
  },
  methods: {
    show (e) {
      this.loading.show = true
      if (e.detail.message) {
        this.loading.message = e.detail.message
      } else if (e.detail.type === 'POST') {
        this.loading.message = '保存中…'
      } else {
        this.loading.message = '読込中…'
      }
    },
    hide () {
      this.loading.show = false
      this.loading.message = ''
    }
  }
}
</script>

<style scoped>
  .spinner-wrapper {
    display:table;
    position:fixed;
    top:0;
    width:100%;
    height:100vh;
    z-index:9999999999
  }
  .loading-indicator {
    display:table-cell;
    width:100%;
    height: 100%;
    text-align:center;
    vertical-align:middle
  }
</style>
