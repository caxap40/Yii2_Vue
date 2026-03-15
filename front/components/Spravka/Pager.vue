<script setup lang="ts">
import {inject} from 'vue'
import {Page, SpravkaState} from '@/components/Spravka/SpravkaTypes.ts'

defineProps<{pages:Array<Page>}>()

const state:any = inject<SpravkaState>('state');
const buildLink:any = inject<Function>('buildLink')
</script>

<template>
  <ul>
    <li v-for="page in pages" :key="page.id" :class="{active: page.active}">
      <router-link :to="buildLink(page.link)" @click.capture="state.page = page.link">{{page.label}}</router-link>
    </li>
  </ul>
</template>

<style scoped lang="scss">
/* Spravka/Pager */
ul { min-height: 32px; }
li {
  display: inline-block;
  cursor: pointer;
  vertical-align: middle;
  width: 36px;
  border: 1px solid #ffca2c;
  background: linear-gradient(to bottom, white, var(--text-color-light));
  a {
    padding: 0.15em 0;
    color: black;
    display: block;
  }
  &.active a {
    color: #fd3333;
    font-size: 1.3rem;
  }
  :hover {
    background: linear-gradient(to top, white, var(--text-color-light));
  }
  &:first-child, &:last-child  { letter-spacing: -0.1em; }
  &:nth-child(2) { margin: 0 10px 0 5px; }
  &:nth-last-child(2) { margin: 0 5px 0 10px; }
}
</style>
