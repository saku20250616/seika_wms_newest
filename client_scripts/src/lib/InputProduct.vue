<template>
  <div class="input-product">
    <i class="fa fa-spinner fa-spin" style="position:absolute;top:10px;right:5px" v-if="loading"></i>
    <div class="fix">
      <input type="text"
             pattern="\d*"
             maxlength="6"
             ref="input"
             :value="value"
             :disabled="disabled"
             class="form-control product-cd"
             autocomplete="off"
             ime-mode="disabled"
             @input="update($event.target.value, 'cd')"
             @keydown.down="down"
             @keydown.up="up"
             @keydown.enter.prevent="hit($event)"
             @keydown.esc="resetItems"
             @blur="resetItems">
    </div>
    <div class="variable">
      <input type="text"
             class="form-control product-name"
             autocomplete="off"
             :disabled="disabled"
             ref="inputName"
             v-model="product.name"
             @input="update($event.target.value, 'name')"
             @keydown.down="down"
             @keydown.up="up"
             @keydown.enter.prevent="hit($event)"
             @keydown.esc="resetItems">
    </div>
    <ul v-show="hasItems" ref="dropdown">
      <li v-for="(item, index) in items"
          :key="item.id"
          :class="activeClass(index)"
          ref="suggest"
          @mousedown="hit($event)"
          @mouseover="setActive(index)">
        <span class="cd">{{ item.cd }}</span><span class="name">{{ item.name }}</span>
      </li>
    </ul>
  </div>
</template>

<style>
.input-product {
  margin: 0;
  padding: 0;
  position: relative;
  width: 100%;
}

.input-product:after {
  content: "";
  display: block;
  clear: left;
}

.input-product .form-control {
  margin: 0;
  width: 100%;
}

.input-product .fix {
  float: left;
  width: 62px;
}

.input-product .variable {
  width: auto;
  margin-left: 64px;
}

.input-product ul {
  position: absolute;
  list-style-type: none;
  z-index: 999999;
  /*        width:100%; */
  left: 0;
  right: 0;
  padding: 0;
  overflow-x: hidden;
  overflow-y: auto;
  max-height: 150px;
  width: 250px;
}

.input-product ul li .cd {
  margin-right: 1em;
}

.input-product ul li {
  text-align: left;
  display: block;
  margin: 0;
  padding: 0 8px;
  height: 30px;
  line-height: 30px;
  background-color: #ffffff;
  border: 1px solid #eeeeee;
  white-space: nowrap;
}

.input-product ul li.active {
  background-color: #3aa373;
  color: white;
}

</style>

<script>
import fetch from '@/lib/fetch'
import { debounce } from 'lodash'

export default {
  props: [
    'value',
    'product',
    'disabled'
  ],
  data () {
    return {
      product_cd: '',
      items: [],
      current: -1,
      loading: false,
      limit: 99
    }
  },
  computed: {
    hasItems () {
      return this.items.length > 0
    }
  },
  methods: {
    resetItems () {
      this.current = -1
      this.loading = false
      this.items = []
      this.$refs.dropdown.scrollTop = 0
    },
    update (value, type) {
      if (type === 'cd') {
        this.updateProductCd(value, this)
      } else if (type === 'name') {
        this.updateProductName(value, this)
      }
    },
    updateProductCd: debounce((value, vm) => {
      vm.$refs.input.value = value
      vm.$emit('input', value)
      // this.resetItems();

      if (value.length >= 4) {
        vm.loading = true

        const data = {
          qcd: value
        }

        fetch('products/lookup', { data, element: null })
          .then((res) => {
            vm.current = 0
            vm.loading = false
            vm.items = res.products.slice(0, vm.limit)
          })
          .catch(() => { vm.loading = false })
      } else {
        // this.resetItems();
        vm.items = []
      }
    }, 250),
    updateProductName: debounce((name, vm) => {
      if (name.length > 0) {
        vm.loading = false
        fetch('products/lookup', { data: { q: name }, element: null })
          .then(res => {
            vm.current = 0
            vm.loading = false
            vm.items = res.products.slice(0, vm.limit)
          })
          .catch(() => { vm.loading = false })
      } else {
        // this.resetItems();
        vm.items = []
      }
    }, 250),
    setProduct (product) {
      this.$emit('input', product.cd)
      this.$emit('select', product)
    },
    setActive (index) {
      this.current = index
    },
    activeClass (index) {
      return {
        active: this.current === index
      }
    },
    up () {
      if (this.current > 0) {
        this.current--
      }
      this.scrollItems()
    },
    down () {
      if (this.current < this.items.length - 1) {
        this.current++
      }
      this.scrollItems()
    },
    hit (event) {
      if (this.hasItems && this.current > -1) {
        this.setProduct(this.items[this.current])
        // this.$refs.irisuu.focus();
        this.resetItems()
      } else {
        //                    this.$emit('focus-next', e)
        this.$emit('keydown', event)
      }
      // this.resetItems();
    },
    scrollItems () {
      const height = this.$refs.dropdown.clientHeight
      const scrollTop = this.$refs.dropdown.scrollTop
      const scrollHeight = this.$refs.dropdown.scrollHeight
      const currentItem = this.$refs.suggest[this.current]
      const offset = 0
      const bottom = scrollTop + height - (currentItem.clientHeight + offset)

      // console.log('top='+ scrollTop + ',bottom=' + bottom + ', height=' + scrollHeight + ', current.clientHeight=' + currentItem.clientHeight);

      // カレント要素が表示領域下部より下の場合
      if (currentItem.offsetTop > bottom) {
        let top = this.$refs.dropdown.scrollTop + currentItem.clientHeight + 1
        top = top > scrollHeight ? scrollHeight : top
        this.$refs.dropdown.scrollTop = top
      } else if (currentItem.offsetTop < scrollTop) {
        let top = this.$refs.dropdown.scrollTop - (currentItem.clientHeight + 1)
        top = top < 0 ? 0 : top
        this.$refs.dropdown.scrollTop = top
      }
    }
  }
}

</script>
