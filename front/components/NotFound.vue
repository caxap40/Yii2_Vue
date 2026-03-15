<script setup lang="ts">
const props = defineProps<{ path: String }>();
console.log(props.path)
</script>

<template>
  <div>Ресурс: <span>{{path}}</span> не найден!</div>
</template>

<style scoped lang="scss">
* {
  font-size: 1.5rem;
  color: black;
}
div {
  margin: 20px;
}
span {
  font-size: 1.3rem;
  color: #e50000;
}
</style>