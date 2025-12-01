<template>
  <tr class="my-row" :class="{dirty: row.isDirty(), minus: row.quantity < 0 }">
    <td class="text-center">
      <span v-if="isKenpinRow" v-text="row.nyuka_date"></span>
      <div v-else class="form-group">
        <input-date v-model="row.nyuka_date" my-class="text-center"></input-date>
      </div>
    </td>

    <td>
      <span v-if="isKenpinRow" v-text="row.product.name"></span>
      <div v-else class="form-group">
        <input-list v-model="row.product.name" @select="setProduct($event)"
                    :callback="getSuggestsByName"></input-list>
      </div>
    </td>
    <td>
      <span v-if="isKenpinRow" v-text="row.origin ? row.origin.name : ''"></span>
      <div v-else class="form-group">
        <input-origin v-model="row.origin_id" :origin-areas="origins" position="fixed"></input-origin>
      </div>
    </td>
    <td class="text-center">
      <span v-if="isKenpinRow" v-text="row.irisuu"></span>
      <div v-else class="form-group">
        <input type="number" v-model="row.irisuu" class="form-control text-center" min="0" @keydown.enter.prevent>
      </div>
    </td>
    <td class="text-center">
      <span v-if="isKenpinRow" v-text="row.quantity"></span>
      <div v-else class="form-group">
        <input type="number"
               v-model="row.quantity"
               class="form-control text-center" @keydown.enter.prevent>
      </div>
    </td>
    <td>
      <div class="form-group">
        <input type="number" step="0.01" class="text-center form-control" v-model="row.unit_price" min="0"
               @keydown.enter.prevent>
      </div>
    </td>
    <td>
      <span v-if="isKenpinRow" v-text="row.note"></span>
      <div v-else class="form-group"><input type="text" class="form-control" v-model="row.note" @keydown.enter.prevent>
      </div>
    </td>
    <!--
            <td class="text-center">
                <dropdown append-to-body menu-right>
                    <btn type="default" class="dropdown-toggle">追加<span class="caret"></span></btn>
                    <template slot="dropdown">
                        <li><a role="button" @click="addNewRow">追加</a></li>
                        <li><a role="button" @click="addCopyRow">コピー</a></li>
                    </template>
                </dropdown>
            </td>
    -->
  </tr>
</template>

<script>
// import fetch from '@/lib/fetch'

export default {
  name: 'TableRow',
  props: ['row', 'origins'],
  computed: {
    isKenpinRow () {
      // return this.row._origin.total
      return true
    }
  },
  methods: {
    getSuggestsByName (value) {
      return new Promise(function (resolve, reject) {
        if (value.length >= 2) {
          const data = { q: value }

          fetch('products/lookup', { data, element: null })
            .then(
              (res) => {
                resolve(res.products.slice(0, 99))
              },
              (err) => {
                reject(err)
              }
            )
        } else {
          resolve([])
        }
      })
    },

    setProduct (product) {
      this.row.product = product
      this.row.product_cd = product.cd
    },

    addNewRow () {
      this.$emit('add-new-row', this.row)
    },

    addCopyRow () {
      this.$emit('add-copy-row', this.row)
    }
  }
}
</script>

<style scoped>
tr.dirty td .form-control {
  color: green;
}

tr.minus td, tr.minus td .form-control {
  color: red !important;
}
</style>
