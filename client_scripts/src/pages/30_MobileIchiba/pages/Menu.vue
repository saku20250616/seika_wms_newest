<template>
  <div class="menu">
    <div class="row">
      <div class="col-sm-8 offset-sm-2 col-md-6 offset-md-3">
        <button class="btn btn-outline-primary btn-lg btn-block" @click="goto('nyuka-kenpin')">入荷検品</button>
      </div>
    </div>
    <div class="row">
      <div class="col-sm-8 offset-sm-2 col-md-6 offset-md-3">
        <button class="btn btn-outline-primary btn-lg btn-block" @click="goto('syukka-kenpin')">持帰検品</button>
      </div>
    </div>
    <div class="row">
      <div class="col-sm-8 offset-sm-2 col-md-6 offset-md-3">
        <button class="btn btn-outline-primary btn-lg btn-block" @click="goto('inventory')">棚&emsp;&emsp;卸</button>
      </div>
    </div>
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
import BASE_URL from 'BASE_URL'

export default {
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
