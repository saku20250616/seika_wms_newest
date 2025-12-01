<script>
export default {
  name: 'SelectPrinterModal',
  // props: {
  //   printers: Array,
  //   value: Object
  // },
  mounted () {
    this.$store.subscribe((mutation, state) => {
      if (mutation.type === 'setPrinter') {
        this.$modal.hide('select-printer-modal')
      }
    })
  },
  computed: {
    printer: {
      get: function () { return this.$store.state.printer },
      set: function (printer) { return this.$store.commit('setPrinter', printer) }
    }
  }
}
</script>

<template>
  <modal name="select-printer-modal" width="600" height="300">
    <div class="modal-header">
      <h5 class="modal-title">
        印刷先選択
      </h5>
      <button type="button" class="close" data-dismiss="modal" aria-label="Close"
              @click="$modal.hide('select-printer-modal')">
        <span aria-hidden="true">&times;</span>
      </button>
    </div>
    <div class="modal-body">
      <form class="form">
        <div class="form-group">
          <label class="control-label">印刷先プリンター</label>
          <select class="form-control form-control-lg" v-model="printer">
            <option :value="null">デフォルト</option>
            <option v-for="printer in $store.getters.myPrinters" :key="printer.id" :value="printer">{{ printer.name }}</option>
          </select>
        </div>
      </form>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-secondary" data-dismiss="modal" @click="$modal.hide('select-printer-modal')">
        閉じる
      </button>
    </div>
  </modal>
</template>

<style scoped>

</style>
