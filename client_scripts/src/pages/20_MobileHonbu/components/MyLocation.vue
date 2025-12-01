<template>
  <span>[ {{center ? center.name : ''}} {{location ? location.name : ''}}]</span>
</template>

<script>
import { mapGetters } from 'vuex'

export default {
  name: 'MyLocation',
  computed: {
    ...mapGetters(['center', 'location'])
  }
}
</script>
