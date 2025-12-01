<template>
    <div class="input-origin">
        <input type="text"
               class="form-control"
               :class="myClass"
               readonly="readonly"
               :value="selected.name"
               :tabIndex="tabindex"
               @focus="open"
               @click="open"
               @blur="close"
               ref="inputOrigin"
               @keydown.enter="onKeydown($event)">
        <portal to="origin-modal">
          <div v-if="opened" class="select-panel" ref="panel" @mouseover="onMouseover" @mouseout="onMouseout" :style="style">
            <div class="tab clearfix">
              <a class="close-btn" href="javascript:void(0)" @click="opened=false"><i class="fa fa-close"></i></a>
              <span :class="{current: ja_flg}"><a @click="changeMode(true)">国&emsp;内</a></span>
              <span :class="{current: !ja_flg}"><a @click="changeMode(false)">海&emsp;外</a></span>
            </div>
            <dl v-for="area in originAreas" v-show="area.ja_flg===ja_flg" :key="area.id">
              <dt>{{area.name}}</dt>
              <dd>
                <a v-for="origin in area.origins" :key="origin.id"
                   class="anchor"
                   :class="{item: true, selected: origin.id===value}"
                   @click.prevent="select(origin.id)">{{origin.name | short}}</a>
              </dd>
            </dl>
            <div class="text-center"><a class="anchor" @click.prevent="select(null)">未選択</a></div>
          </div>
        </portal>
    </div>
</template>

<style>
.input-origin .select-panel {
    /*position: absolute;*/
    padding:10px;
    border:1px solid #cccccc;
    background-color: #f3f3f3;
    box-shadow:5px 5px 10px rgba(0, 0, 0, 0.4);
    box-sizing: border-box;
    z-index: 1040;
    width:560px;
}
.input-origin dl {
    display:table;
    /*border:1px solid #666666;*/
    margin: 5px 0;
}
.input-origin dt {
    display: table-cell;
    width: 6em;
    background-color: #cccccc;
    font-weight:bold;
    padding:2px;
    vertical-align:middle;
}
.input-origin dd {
    display:table-cell;
    padding: 2px;
    white-space: normal;
    word-break: normal;
}
.input-origin dd a {
    margin-right: 0.5em;
    display: inline-block;
}
.input-origin .form-control[readonly] {
  background-color: white;
}
a.anchor {
    color: blue;
    text-decoration:underline;
    cursor: pointer;
}
.input-origin .tab a:hover,
.input-origin dd a:hover {
    cursor: pointer;
}

.tab span { margin:0; padding:0; }
.tab span:first-child { border-right:1px solid #999; }
.tab span.current { font-weight:bold; background-color: #eee }
.tab span a {
    padding: 0.3em;
}

a.item.selected {
    font-weight:bold;
    background-color:yellow;
}
.select-panel .close-btn {
    float:right;
}
</style>

<script>
export default {
  name: 'InputOriginPortal',
  props: {
    value: {
      //                type: Number,
      defaut: ''
    },
    originAreas: {
      type: Array,
      default: () => []
    },
    disabled: {
      type: Boolean,
      default: false
    },
    tabindex: {
      type: Number,
      default: 0
    },
    myClass: {
      type: String,
      default: ''
    },
    position: {
      default: 'absolute'
    }
  },
  data () {
    return {
      //                show: false,
      opened: false,
      ja_flg: true,
      hover: false
    }
  },
  methods: {
    open () {
      if (!this.opened) {
        this.ja_flg = this.selected.ja_flg
        this.opened = true

        if (this.position === 'absolute') {
          this.$nextTick(() => {
            this.setPosition()
          })
        }
      }
    },
    close () {
      //                this.show = false;
      if (!this.hover) {
        setTimeout(() => {
          //                        this.show = false;
          this.opened = false
        }, 200)
      }
    },
    select (originId) {
      this.$emit('input', originId)
      this.$refs.inputOrigin.focus()
      this.hover = false
      this.close()
      //                this.$refs.inputOrigin.focus();
    },
    setPosition () {
      const sW = document.body.clientWidth
      const sH = window.innerHeight || document.documentElement.clientHeight || document.body.clientHeight
      const input = this.$refs.inputOrigin
      const rect = input.getBoundingClientRect()
      const x = rect.left
      const y = rect.top
      const panel = this.$refs.panel
      // let pW = parseInt(panel.style.width);

      // 位置が半分より右でパネルが画面幅を超える場合左に表示
      if (x > (sW / 2) && (x + panel.clientWidth) > sW) {
        // panel.style.left = ((x + input.clientWidth) - pW) + "px";
        panel.style.right = '5px'
        panel.style.left = 'auto'
      } else {
        panel.style.left = 'auto'
        panel.style.right = 'auto'
      }

      if (/* y > (sH / 2) && */ (y + panel.clientHeight) > sH) {
        //                    panel.style.bottom = input.clientHeight + 1 + "px";
        panel.style.bottom = '5px'
        panel.style.top = 'auto'
      } else {
        panel.style.top = 'auto'
        panel.style.bottom = 'auto'
      }
    },
    changeMode (flag) {
      this.ja_flg = flag
      this.$refs.inputOrigin.focus()
    },
    onKeydown (event) {
      this.close()
      this.$emit('keydown', event)
    },
    onMouseover () {
      this.hover = true
    },
    onMouseout () {
      this.hover = false
      this.$refs.inputOrigin.focus()
    },
    back () {
      this.$showConfirm('保存せずに移動します。よろしいですか？')
        .then(
          () => { this.$route.goto() }
        )
    }
  },
  computed: {
    selected () {
      const selected = { ja_flg: true, name: '' }
      for (let i = 0; i < this.originAreas.length; i++) {
        for (let j = 0; j < this.originAreas[i].origins.length; j++) {
          if (this.originAreas[i].origins[j].id === this.value) {
            selected.ja_flg = this.originAreas[i].ja_flg
            selected.name = this.originAreas[i].origins[j].name
            selected.id = this.originAreas[i].origins[j].id
            break
          }
        }
      }
      return selected
    },
    style () {
      if (this.position === 'absolute') {
        return {
          position: 'absolute'
        }
      } else {
        return {
          position: 'fixed',
          top: '50%',
          left: '50%',
          'margin-left': '-280px',
          'margin-top': '-198px',
          'z-index': 1030
          // 'z-index': 10
        }
      }
    }
  },
  filters: {
    short (name) {
      return name.replace(/産$/, '')
    }
  }
}
</script>
