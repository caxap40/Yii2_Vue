<script setup lang="ts">
import {inject} from 'vue'
import {Organization, SpravkaState} from '@/components/Spravka/SpravkaTypes.ts'

defineProps<{ org_list:Array<Organization> }>()

const state:any = inject<SpravkaState>('state');
const toggleOrg = (id:number) => {
  if (state.orgs.includes(id))
    state.orgs = state.orgs.filter((item:number) => { return item !== id })
  else state.orgs = state.orgs.concat([id]);
}
</script>

<template>
  <aside id="orgs">
    <ul v-if="org_list">
      <li v-for="org in org_list" :key="org.org_id" :class="{active: state.orgs.includes(org.org_id)}" @click="toggleOrg(org.org_id)">{{org.org_name}}</li>
    </ul>
  </aside>
</template>

<style scoped lang="scss">
/* Spravka/Organization */
#orgs {
  text-align: left;
  min-width: 230px;
  background-color: var(--base-back-color);
  border-radius: 10px;
  li {
    padding: 6px 10px;
    border-radius: 5px;
    box-shadow: 2px 4px 6px rgba(0,0,0,0.3), -2px -3px 5px rgba(255,255,255,0.4);
    cursor: pointer;
    margin: 10px;
    color: var(--text-color-light);
    &.active {
      box-shadow: -2px -4px 6px rgba(0,0,0,0.3), 2px 3px 5px rgba(255,255,255,0.4);
      color: #ffca2c;
      &:hover {
        box-shadow: -3px -5px 6px rgba(0,0,0,0.4), 3px 4px 5px rgba(255,255,255,0.5);
      }
    }
    &:hover {
      box-shadow: 3px 5px 6px rgba(0,0,0,0.4), -3px -4px 5px rgba(255,255,255,0.5);
    }
    a { color: var(--text-color-light); }
  }
}
</style>
