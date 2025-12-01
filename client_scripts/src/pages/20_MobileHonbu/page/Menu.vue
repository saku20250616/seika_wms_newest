<template>
  <div class="menu">
    <select-printer-modal v-model="printer" :printers="myPrinters"/>
    <div class="row">
      <div class="col-sm-8 offset-sm-2 col-md-6 offset-md-3">
        <button class="btn btn-outline-primary btn-lg btn-block" @click="goto('stock-inspection2')">{{location ? location.short_name : ''}}入荷検品</button>
      </div>
    </div>
    <div class="row">
      <div class="col-sm-8 offset-sm-2 col-md-6 offset-md-3">
        <button class="btn btn-outline-primary btn-lg btn-block" @click="goto('shipment-inspection')">リフト出荷指示</button>
      </div>
    </div>
    <div class="row">
      <div class="col-sm-8 offset-sm-2 col-md-6 offset-md-3">
        <button class="btn btn-outline-primary btn-lg btn-block" @click="goto('inventory')">{{location ? location.short_name : ''}}棚卸</button>
      </div>
    </div>

<!--    <div class="row">-->
<!--      <div class="col-sm-8 offset-sm-2 col-md-6 offset-md-3">-->
<!--        <button class="btn btn-outline-primary btn-lg btn-block" @click="$modal.show('select-printer-modal')">印刷先選択</button>-->
<!--      </div>-->
<!--    </div>-->

    <div class="row">
      <div class="col-sm-8 offset-sm-2 col-md-6 offset-md-3">
        <button class="btn btn-outline-primary btn-lg btn-block" @click="logout">ログアウト</button>
      </div>
    </div>
  </div>
</template>

<style>
.menu {
  padding-top: 30px;
}

.menu > div {
  margin: 30px 0;
}

.menu .btn-lg {
  padding-top: 20px;
  padding-bottom: 20px;
}

</style>

<script>
import { mapGetters } from 'vuex'
import BASE_URL from 'BASE_URL'
import SelectPrinterModal from '@/pages/20_MobileHonbu/components/SelectPrinterModal.vue'

export default {
  components: { SelectPrinterModal },
  computed: {
    ...mapGetters(['location', 'myPrinters']),
    printer: {
      get () { return this.$store.state.printer },
      set (printer) { this.$store.commit('setPrinter', printer) }
    }
  },
  methods: {
    goto (target) {
      this.$router.push({ name: target })
    },
    logout () {
      window.location.href = BASE_URL + '/staffs/logout'
    }
  }
}
</script>
