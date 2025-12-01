<template>
  <div class="input-suggest">
    <div class="form-group">
      <input type="text" ref="input"
             :value="value"
             :disabled="disabled"
             :class="className"
             :maxlength="maxlength"
             :tabIndex="tabindex"
             autocomplete="off"
             ime-mode="disabled"
             @input="update"
             @keydown.down="down"
             @keydown.up="up"
             @keydown.enter.prevent="hit"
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
        <span class="cd">{{ item.cd }}</span><span class="name">{{ item.name }}</span>
      </li>
    </ul>
  </div>
</template>

<style scoped>
.input-suggest {
  margin: 0;
  padding: 0;
  width: 100%;
  height: 34px;
  overflow: visible;
  position: relative;
}

.input-suggest>.form-group {
  position: relative;
}
.input-suggest .form-control {
  margin: 0;
  width: 100%;
}

.input-suggest .variable {
  width: auto;
  margin-left: 64px;
}

.input-suggest ul {
  position: absolute;
  list-style-type: none;
  z-index: 20;
  /*        width:100%; */
  /*left:0;*/
  /*right:0;*/
  padding: 0;
  overflow-x: hidden;
  overflow-y: auto;
  max-height: 240px;
  min-width: 250px;
}

.input-suggest ul li .cd {
  margin-right: 1em;
}

.input-suggest ul li {
  text-align: left;
  display: block;
  margin: 0;
  padding: 0 8px;
  height: 30px;
  line-height: 30px;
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

export default {
  props: {
    maxlength: {
      type: Number,
      default: 100
    },
    value: [Number, String],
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
    },
    callback: Function
  },
  data () {
    return {
      suggests: [],
      current: -1,
      loading: false,
      limit: 99
    }
  },
  computed: {
    hasSuggests: function () {
      return this.suggests.length > 0
    }
  },
  methods: {
    clear () {
      this.current = -1
      this.suggests = []
      this.loading = false
      this.$refs.ul.scrollTop = 0
    },
    update (event) {
      this.$emit('input', event.target.value)
      this.updateList(event.target.value, this)
    },
    updateList: debounce((value, vm) => {
      vm.loading = true
      vm.callback(value).then(list => {
        vm.loading = false
        if (vm.$refs.input === document.activeElement) {
          vm.suggests = list
        }
        // if (vm.suggests.length) vm.current = 0;
      }).catch(() => { vm.loading = false })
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
      //                if (this.hasSuggests && this.current > -1) {
      if (this.current > -1) {
        this.$emit('select', this.suggests[this.current])
        this.clear()
      } else {
        //                    this.$emit('focus-next', e)
        if (this.$refs.input === document.activeElement) {
          this.$emit('keydown', event)
        }
      }
      // this.clear();
    },
    blur (event) {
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

      // console.log('top='+ scrollTop + ',bottom=' + bottom + ', height=' + scrollHeight + ', current.clientHeight=' + currentItem.clientHeight);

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
