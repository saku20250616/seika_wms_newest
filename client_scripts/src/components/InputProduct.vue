<template>
    <div class="input-suggest">
        <div class="form-group" :class="{'has-error': value.name !== productName }">
            <input type="text"
                   ref="input"
                   v-model="productName"
                   :disabled="disabled"
                   :class="className"
                   :maxlength="maxlength"
                   :tabIndex="tabindex"
                   autocomplete="off"
                   ime-mode="disabled"
                   @input="update"
                   @keydown.down="down"
                   @keydown.up="up"
                   @keypress.enter.prevent="hit"
                   @keydown.esc="clear"
                   @blur="blur">
            <i class="fa fa-spinner fa-spin" style="position:absolute;top:10px;right:5px" v-if="loading"></i>
        </div>
        <ul v-show="hasSuggests" ref="ul">
            <li v-for="(item, index) in suggests"
                :key="item.id"
                :class="activeClass(index)"
                ref="li"
                @mousedown="hit"
                @mouseover="setActive(index)">
                <span class="cd">{{item.cd}}</span><span class="name">{{item.name}}</span>
            </li>
        </ul>
    </div>
</template>

<style scoped>
    .input-suggest {
        margin: 0;
        padding: 0;
        width: 100%;
        height:34px;
        position: relative;
        overflow: visible;
    }

    .input-suggest .form-control {
        margin: 0;
        width: 100%;
    }

    .input-suggest > .form-group {
        position: relative;
        margin:0;
        padding:0;
    }

    .input-suggest .variable {
        width: auto;
        margin-left: 64px;
    }

    .input-suggest ul {
        position: absolute;
        /*position: fixed;*/
        list-style-type: none;
        z-index: 20;
        padding: 0;
        overflow-x: hidden;
        overflow-y: auto;
        max-height: 240px;
        min-width: 250px;
    }

    .input-suggest > ul > li > .cd {
        margin-right: 1em;
    }

    .input-suggest > ul > li {
        text-align: left;
        display: block;
        margin: 0;
        padding: 3px 8px;
        height: auto;
        /*height: 30px;*/
        /*line-height: 30px;*/
        background-color: #ffffff;
        border-left: 1px solid #eeeeee;
        border-right: 1px solid #eeeeee;
        border-bottom: 1px solid #eeeeee;
        white-space: nowrap;
    }

    .input-suggest ul li:first-child {
        border-top: 1px solid #eeeeee;
    }

    .input-suggest ul li.active {
        background-color: #3aa373;
        color: white;
    }

</style>

<script>
import { debounce } from 'lodash'
import fetch from '@/lib/fetch'

export default {
  props: {
    maxlength: {
      type: Number,
      default: 100
    },
    value: Object,
    disabled: {
      type: Boolean,
      default: false
    },
    className: {
      type: [Object, String],
      default: 'form-control'
    },
    tabindex: {
      type: Number,
      default: 0
    }
  },
  data () {
    return {
      productName: '',
      suggests: [],
      current: -1,
      loading: false,
      limit: 99
    }
  },
  created () {
    this.productName = this.value.name
  },
  watch: {
    value: function (newValue) {
      this.productName = newValue.name
    }
  },
  computed: {
    hasSuggests: function () {
      return this.suggests.length > 0
    }
    // style: function () {
    //   if (this.hasSuggests) {
    //     const top = this.$refs.input.getBoundingClientRect().top
    //       + this.$refs.input.scrollHeight;
    //     return {
    //       top: top + 'px'
    //     }
    //   }
    //   return {}
    // }
  },
  methods: {
    clear () {
      this.current = -1
      this.suggests = []
      this.loading = false
      this.$refs.ul.scrollTop = 0
    },
    update (event) {
      this.updateList(event.target.value, this)
    },
    updateList: debounce((value, vm) => {
      if (value.length >= 2) {
        vm.loading = true

        fetch('products/lookup', { data: { q: value }, element: null })
          .then(
            res => {
              if (vm.$refs.input === document.activeElement) {
                vm.suggests = res.products.slice(0, 200)
              }
              vm.loading = false
            },
            err => {
              vm.clear()
              console.log(err)
            }
          )
      } else {
        vm.clear()
      }
    }, 250),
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
      if (this.current < this.suggests.length - 1) {
        this.current++
      }
      this.scrollItems()
    },
    hit (event) {
      if (this.current > -1) {
        const product = this.suggests[this.current]
        //                    this.productName = product.name;
        this.$emit('input', product)
        this.clear()
      } else {
        if (this.$refs.input === document.activeElement) {
          this.$emit('keydown', event)
        }
      }
    },
    blur (event) {
      if (this.value.name !== this.productName) {
        this.productName = this.value.name
      }
      this.$emit('blur', event)
      this.clear()
    },
    scrollItems () {
      const height = this.$refs.ul.clientHeight
      const scrollTop = this.$refs.ul.scrollTop
      const scrollHeight = this.$refs.ul.scrollHeight
      const currentItem = this.$refs.li[this.current]
      const offset = 0
      const bottom = scrollTop + height - (currentItem.clientHeight + offset)

      // カレント要素が表示領域下部より下の場合
      if (currentItem.offsetTop > bottom) {
        let top = this.$refs.ul.scrollTop + currentItem.clientHeight + 1
        top = top > scrollHeight ? scrollHeight : top
        this.$refs.ul.scrollTop = top
      } else if (currentItem.offsetTop < scrollTop) {
        let top = this.$refs.ul.scrollTop - (currentItem.clientHeight + 1)
        top = top < 0 ? 0 : top
        this.$refs.ul.scrollTop = top
      }
    }
  }
}

</script>
