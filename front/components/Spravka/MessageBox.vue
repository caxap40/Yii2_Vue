<script setup lang="ts">
import { Message } from "@/components/Spravka/SpravkaTypes.ts"

const props = defineProps<{ message:Message, type:string }>()
</script>

<template>
  <div v-if="props.message.head" id="message-box" :class="type">
    <div class="main-message" v-html="props.message.head"></div>
    <div class="append-message" v-html="props.message.body"></div>
  </div>
</template>

<style scoped lang="scss">
#message-box {
  position: relative;
  padding: 1rem 2rem 1rem calc(2rem + 20px);
  border-radius: 10px;
  border: 2px solid;
  color: dimgray;
  &::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    height: 100%;
    width: 20px;
  }
  &.warning {
    border-color: #ffca2c /*#f5b700*/;
    &::before { background-color: #ffca2c /*#f5b700*/; }
  }
  &.error {
    border-color: #FD3333;
    &::before { background-color: #FD3333; }
  }
  .main-message {
    text-align: center;
    font-size: 1.9rem;
  }
  .append-message {
    text-align: left;
    font-size: 1.4rem;
    padding-top: 10px;
    font-style: italic;
  }
}
</style>
