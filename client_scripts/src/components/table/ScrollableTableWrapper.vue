<template>
  <div class="scrollable-table-wrapper" ref="wrapper">
    <slot></slot>
  </div>
</template>

<script>
export default {
  name: 'ScrollableTableWrapper'
}
</script>

<style lang="scss">
.scrollable-table-wrapper {
  overflow: auto;
  border: 1px solid #cccccc;
  height: 100%;
  background-color: #eeeeee;

  .table {
    table-layout: fixed;
    border-collapse: separate;

    thead > tr > th {
      text-align: center;
      position: -webkit-sticky;
      position: sticky;
      top: 0;
      border-right: 1px solid #cccccc;
      border-bottom: 1px solid #cccccc;
      z-index: 3;

      &:last-child {
        border-right: 0;
      }

      &.left {
        z-index: 4;
      }

      &.right {
        right: 0;
        z-index: 4;
        border-left: 1px solid #cccccc;
      }
    }

    tbody > tr > td {
      z-index: 2;
      border-right: 1px solid #cccccc;
      border-bottom: 1px solid #cccccc;
      background-color: #ffffff;

      &:last-child {
        border-right: 0;
      }

      &.left {
        position: sticky;
        z-index: 3;
      }

      &.right {
        position: sticky;
        right: 0;
        border-left: 1px solid #cccccc;
        z-index: 3;
      }
    }
  }
}
@media print {
  .scrollable-table-wrapper {
    height: auto!important;
    background-color: transparent!important;
    border:none!important;
    .table {
      border-collapse: collapse!important;
      th, td {
        border:1px solid gray!important;
      }
    }
  }
}
</style>
