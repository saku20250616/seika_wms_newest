<template>
  <form class="form-inline" @submit.prevent>
<!--    <div class="form-group">-->
<!--      <select class="form-control" v-model="value.center_id" title="センター">-->
<!--        <option-->
<!--            v-for="center in masters.centers"-->
<!--            :value="center.id"-->
<!--            :key="center.id"-->
<!--        >{{ center.name }}-->
<!--        </option>-->
<!--      </select>-->
<!--    </div>-->
    <div class="form-group">
      <input-date
          v-model="value.syukka_date"
          :icon="true"
          :allow-empty="false"
          :my-style="{width:'160px'}"
      />
    </div>
    <div class="form-group">
      <select class="form-control" v-model="value.location_cd" title="倉庫">
        <option value="">倉庫</option>
        <option
            v-for="location in soukos"
            :value="location.cd"
            :key="location.cd"
        >{{ location.name }}
        </option>
      </select>
    </div>
    <div class="form-group">
      <select class="form-control" v-model="value.vendor_cd" title="ベンダー">
        <option value="">ベンダー</option>
        <option
            v-for="vendor in masters.vendors"
            :value="vendor.cd"
            :key="vendor.cd"
        >{{ vendor.name }}
        </option>
      </select>
    </div>
<!--
    <div class="form-group">
      <select class="form-control" v-model="value.delivery_id" title="便">
        <option value>便</option>
        <option
            v-for="delivery in masters.deliveries"
            :value="delivery.id"
            :key="delivery.id"
        >{{ delivery.name }}
        </option>
      </select>
    </div>
    <div class="form-group">
      <select class="form-control" v-model="value.shohin_jokyo">
        <option :value="null">全商品</option>
        <option :value="1">入荷予定</option>
        <option :value="2">入荷済</option>
        <option :value="3">出荷指示</option>
      </select>
    </div>
    <div class="form-group">
      <select class="form-control" v-model="value.staff_id" title="担当者">
        <option value>担当者</option>
        <option v-for="staff in staffs" :value="staff.id" :key="staff.id">{{ staff.name }}</option>
      </select>
    </div>
    -->
    <div class="form-group">
      <input
          type="text"
          class="form-control"
          :value="value.keyword"
          @input="inputKeyword"
          placeholder="商品名で絞込み"
      />
    </div>
  </form>
</template>

<script>
import APP_CONFIG from '@/lib/AppConfig'
import { debounce } from 'lodash'
// import masters from '../masters'

export default {
  name: 'BuyerSyukkaShiziSearchForm',
  props: {
    value: Object,
    staffs: Array
  },
  inject: ['masters'],
  watch: {
    'value.center_id': function () {
      this.value.location_cd = this.soukos[0].cd
    }
  },
  methods: {
    inputKeyword: debounce(function (e) {
      this.value.keyword = e.target.value
    }, 500)
  },
  computed: {
    soukos () {
      return this.masters.locations.filter(location =>
        location.center_id === this.value.center_id &&
          location.type === APP_CONFIG.LOCATION_TYPE.SOUKO
      )
    }
  }
}
</script>

<style scoped>

</style>
