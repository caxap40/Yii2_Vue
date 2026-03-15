<script setup lang="ts">
import {inject, onMounted} from 'vue'
import {sort_list, size_list, SpravkaState} from '@/components/Spravka/SpravkaTypes.ts'

const state:any = inject<SpravkaState>('state');

let to: NodeJS.Timeout
const delaySearch = (event:any) => {
  const val = event.target.value
  // console.log(val)

  if (val.length > 0 && val.length < 3) return
  if (to) clearTimeout(to)
  to = setTimeout(() => {
    state.search = val
  }, 800)
}

onMounted(() => {
  const el = document.getElementById('search') as HTMLInputElement
  if (el) el.value = state.search
})
</script>

<template>
  <form id="filter" @submit.prevent>
    <div title="Поиск по Имени, Фамилии или Отчеству (от 3 символов)">
      <label>Ищем</label>
      <input @input="delaySearch" type="search" id="search" size="15" autofocus placeholder="Пупкин" autocomplete="off">
    </div>
    <div>
      <label>Сортируем</label>
      <div>
        <select v-model="state.sort_name" id="sort">
          <option v-for="option in sort_list" :value="option.val">
            {{ option.text }}
          </option>
        </select>
        <div id="direct" :class="'glyphicon ' + (state.desc ? 'glyphicon-arrow-up' : 'glyphicon-arrow-down')"
             @click="state.desc = !state.desc"></div>
      </div>
    </div>
    <div>
      <label title="Количество сотрудников на странице">Выводить по</label>
      <select v-model="state.size" id="size">
        <option v-for="item in size_list" :value="item.val">
          {{ item.text }}
        </option>
      </select>
    </div>
    <div title="Показать только избранное">
      <label>Избранное</label>
      <div class="heart" :class="state.favorite ? 'on' : null" @click="state.favorite = !state.favorite">❤</div>
    </div>
  </form>
</template>

<style scoped lang="scss">
/* Spravka/Filter */
#filter {
  display: inline-flex;
  justify-content: space-around;
  min-width: 600px;
  background-color: var(--base-back-color);
  border-radius: 10px;
  padding: 8px 10px 10px;
  label {
    color: var(--text-color-light);
    display: block;
    margin-bottom: 2px;
  }
  .heart {
    cursor: pointer;
    position: relative;
    top: -5px;
    font-size: 1.7rem;
    height: 1rem;
    color: var(--base-back-color);
    //color: rgb(70, 70, 70);
    text-shadow: 1px 2px 3px rgba(0, 0, 0, 0.7), -1px -2px 3px rgba(255,255,255,0.2);
    &.on { color: #ffca2c; }
  }
}
#search, #sort, #size {
  font-size: 1rem;
  height: 1.7em;
  border-radius: 4px;
  border: none;
}

#sort { border-radius: 4px 0 0 4px; }

#direct {
  display: inline-block;
  border-radius:  0 4px 4px 0;
  background-color: white;
  top: 0;
  width: 25px;
  height: 1.7rem;
  vertical-align: top;
  cursor: pointer;
}

.glyphicon {
  font-family: 'Glyphicons Halflings';
  &:before {
    vertical-align: middle;
    color: rgb(100, 100, 100);
    font-size: 0.8em;
  }
  &.glyphicon-arrow-down:before { content: '\e094'; }
  &.glyphicon-arrow-up:before { content: '\e093'; }
}
</style>
