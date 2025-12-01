<template>
  <div class="nidashihyo">
    <div class="buttons hidden-print">
      <button type="button" @click="closeWindow">閉じる</button>
      <button type="button" @click="print">印 刷</button>
    </div>
    <section class="page" v-for="(rows, bin) in pages" :key="bin">
      <div class="title">
        <h3 class="text-center">{{bin}}集品伝票</h3>
        <p class="syukka-date">{{dateFormat(rows[0].syukka_date)}}</p>
      </div>
      <nidashihyo-table :rows="rows"></nidashihyo-table>
    </section>
  </div>
</template>

<script>
import NidashihyoTable from '@/pages/99_Print/NidashihyoPrint/components/NidashihyoTable'

export default {
  name: 'NidashihyoPage',
  components: { NidashihyoTable },
  props: [
    'center_id',
    'delivery_id',
    'location_cd',
    'staff_id',
    'syukka_date',
    'type'
  ],
  data () {
    return {
      pages: {}
    }
  },
  async mounted () {
    const { data } = await fetch('print/get-nidashihyo-data', {
      method: 'POST',
      data: {
        center_id: this.center_id,
        delivery_id: this.delivery_id,
        location_cd: this.location_cd,
        staff_id: this.staff_id,
        syukka_date: this.syukka_date,
        type: this.type
      }
    })
    this.pages = data
    this.$nextTick(() => {
      window.print()
    })
  },
  methods: {
    dateFormat (date) {
      return date.replace(/^(\d{4})(\d{2})(\d{2})$/, '$1年$2月$3日')
    },
    print () {
      window.print()
    },
    closeWindow () {
      window.close()
    }
  }
}
</script>

<style scoped>
.title {
  position: relative;
}
.title p {
  position: absolute;
  right: 0;
  top: 5px;
  font-size: 100%;
}
.nidashihyo {
  position:relative;
}
.nidashihyo .buttons {
  position: absolute;
  top: 0;
  right: 130px;
  z-index:3;
}
.nidashihyo .buttons button {
  width: 8.5em;
  margin: 0 10px;
  padding: 0.3em;
}
@media print {
  .page {
    page-break-after: always;
  }
  .page:last-child {
    page-break-after: auto;
  }
}
</style>
