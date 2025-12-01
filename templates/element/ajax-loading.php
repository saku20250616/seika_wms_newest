<div v-if="loading.show" style="display:table;position:fixed;top:0;width:100%;height:100vh;z-index:9999999999">
  <div class="loading-indicator" style="display:table-cell;width:100%; height: 100vh; text-align:center;vertical-align:middle">
    <spinner :size="loading.size" :message="loading.message" line-bg-color="#cccccc"></spinner>
  </div>
</div>
