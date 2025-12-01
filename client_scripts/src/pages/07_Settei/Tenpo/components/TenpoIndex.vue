<template>
  <transition name="fade">
    <div>
      <content-header>
        <div class="pull-right">
          <select v-model="center_id" class="form-control">
            <option v-for="center in centers" class="form-control" :value="center.id"
                    v-text="center.name" :key="center.id"></option>
          </select>
        </div>
        <h1>店舗設定</h1>
      </content-header>
      <content-body>
        <content-box>
          <!--                    <div slot="header">-->
          <!--                        <h3 class="box-title">一覧</h3>-->
          <!--                    </div>-->

          <div ref="tableWrapper" style="height:100%;overflow:auto">
            <table class="table table-hover sticky-table">
              <colgroup>
                <col style="width:120px">
                <col>
                <col style="width:120px">
                <col style="width:160px">
              </colgroup>
              <thead>
              <tr>
                <th>店舗NO</th>
                <th>店舗名</th>
                <th>略称</th>
                <th>横持・移動先</th>
                <th>横持・移動時ベンダーCD</th>
                <th>表示順</th>
                <th class="buttons">
                  <button class="btn btn-sm btn-info" style="margin:0" @click="insertNewRow">新規作成
                  </button>
                </th>
              </tr>
              </thead>
              <tbody>
              <template v-for="(tenpo, index) in tenpoList">
                <tenpo-row
                    ref="row"
                    :row="tenpo"
                    :is-edit="tenpo.is_edit"
                    :key="index"
                    :vendors="vendors"
                    :locations="locations"
                    :centers="centers"
                    @changeMode="changeMode(tenpo, $event)"
                    @submit="submit(tenpo, $event)"
                    @remove="remove(tenpo)"></tenpo-row>
              </template>
              </tbody>
            </table>
          </div>

        </content-box>
      </content-body>
      <content-footer></content-footer>
    </div>
  </transition>
</template>

<script>
import loadMasters from '@/lib/loadMasters'
import TenpoRow from './TenpoRow'
import { mapState, mapGetters } from 'vuex'
import LocationsRepository from '../LocationsRepository'

export default {
  name: 'TenpoIndex',
  components: {
    // ContentHeader,
    // ContentBody,
    // ContentFooter,
    // ContentBox,
    TenpoRow
  },
  data () {
    return {
      vendors: [],
      locations: []
    }
  },
  async created () {
    await this.$store.dispatch('loadRecords')
    await this.loadMasters()
  },
  methods: {
    async submit (orgData, newData) {
      try {
        let results
        if (!orgData.id) {
          results = await LocationsRepository.create(newData)
        } else {
          results = await LocationsRepository.update(newData)
        }

        if (results.result) {
          const location = results.location
          location.is_edit = false
          this.$store.commit('updateLocation', { old: orgData, value: location })
        } else {
          console.log(results.errors)
          this.$showError('保存に失敗しました')
        }
      } catch (e) {
        console.log(e)
      }
    },
    insertNewRow () {
      const newLocation = {
        id: null,
        cd: '',
        type: 2,
        center_id: this.center_id,
        no: '',
        name: '',
        short_name: '',
        order_no: '',
        disable_flg: 0,
        is_edit: true
      }
      this.$store.commit('addLocation', newLocation)
      this.$nextTick(() => {
        this.$refs.row[this.tenpoList.length - 1].$refs.input_no.focus()
      })
      // this.$refs.tableWrapper.scrollTop = this.$refs.tableWrapper.scrollHeight
    },
    changeMode (location, mode) {
      if (!location.id && mode === false) {
        this.$store.commit('removeLocation', location)
      } else {
        location.is_edit = mode
      }
    },
    async remove (location) {
      try {
        await this.$showConfirm('確認', `「${location.name}」を削除します。よろしいですか？`)
        const { result } = await LocationsRepository.remove(location)
        if (result) {
          this.$store.commit('removeLocation', location)
        } else {
          this.$showError('削除に失敗しました。')
        }
      } catch (e) {
      }
    },
    async loadMasters () {
      loadMasters().then(data => {
        this.vendors = data.vendors
        this.locations = data.locations
      })
    }
  },
  computed: {
    ...mapState(['centers']),
    ...mapGetters(['tenpoList']),
    center_id: {
      get () {
        return this.$store.state.center_id
      },
      set (value) {
        this.$store.commit('updateCenterId', value)
      }
    }
  }
}
</script>

<style scoped>
.buttons {
  width: 160px;
  text-align: center;
}

.sticky-table thead th {
  position: sticky;
  top: 0;
  z-index: 1;
  background-color: white;
}
</style>
