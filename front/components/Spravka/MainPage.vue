<script setup lang="ts">
import {ref, provide, inject, watch} from 'vue'
import {useRouter, onBeforeRouteUpdate} from 'vue-router'
import {AxiosError, AxiosInstance} from 'axios'
import {SpravkaGetParams, SpravkaState, SpravkaData} from '@/components/Spravka/SpravkaTypes.ts'
import Filter from '@/components/Spravka/Filter.vue'
import Pager from '@/components/Spravka/Pager.vue'
import Persons from '@/components/Spravka/Persons.vue'
import Organization from '@/components/Spravka/Organization.vue'
import Login from "@/components/Spravka/Login.vue";
import MessageBox from "@/components/Spravka/MessageBox.vue";

const props = defineProps<{ get_params:SpravkaGetParams }>()
const emits = defineEmits(['controlLoader'])

const http = inject<AxiosInstance>('http')

console.log('Main SETUP get_params:', props.get_params)

const full_data = ref<SpravkaData>(<SpravkaData>{})
const axios_error = ref<AxiosError>()
let activeQueryCount = ref<number>(0)
let show_auth_form = ref(false)

const state = ref<SpravkaState>(<SpravkaState>{})
const stateFromQuery = (params:SpravkaGetParams) => {
  console.log('stateFromQuery params', params)
  state.value.page = params.page ? parseInt(params.page) : 1
  state.value.search = params.search ?? ''
  state.value.size = params.size ? parseInt(params.size) : 6
  state.value.sort_name = params.sort ?? 'fam'
  state.value.desc = params.desc ? params.desc==='1' : false
  state.value.favorite = params.fav ? params.fav==='1' : false
  state.value.orgs = params.orgs ? params.orgs.split(',').map((str) => parseInt(str)) : []
}
stateFromQuery(props.get_params);
provide<SpravkaState>('state', state.value)


const getPersons = () => {
  console.log('getPersons')
  emits('controlLoader', ++activeQueryCount.value > 0)

  http?.get('person', { params: {
      search: state.value.search,
      page: state.value.page.toString(),
      size: state.value.size.toString(),
      sort: state.value.sort_name,
      desc: (state.value.desc ? '1' : '0'),
      fav: (state.value.favorite ? '1' : '0'),
      orgs: state.value.orgs.join(','),
    }})
    .then(response => {
      console.log('full_data:', response.data, typeof response.data)
      if (response.data) {
        axios_error.value = undefined
        full_data.value = response.data
      }
      else {
        axios_error.value = ({ message: response.data[0], response: response.data[1] } as AxiosError)
        full_data.value = <SpravkaData>{}
      }
    })
    .catch(error => {
      console.log('error.message:', error.message)
      if (error.response) {
        console.log('error.response:', error.response)
      }
      if (error.request) console.log('error.request:', error.request)
      console.log('error.config:', error.config)
      axios_error.value = error
      full_data.value = <SpravkaData>{}
    })
    .finally(() => {
      emits('controlLoader', --activeQueryCount.value > 0)
    });
}

const buildLink = (page:number = -1) => {
  return {
    query: {
      page: (page === -1 ? state.value.page : page).toString(),
      search: state.value.search,
      sort: state.value.sort_name,
      desc: state.value.desc ? '1' : '0',
      fav: state.value.favorite ? '1' : '0',
      size: state.value.size.toString(),
      orgs: state.value.orgs.join(','),
    },
  }
}
provide<Function>('buildLink', buildLink);

onBeforeRouteUpdate((to, from) => {
  console.log('onBeforeRouteUpdate', from, to)
  if (enableSecondWatch) stateFromQuery(to.query)
  enableSecondWatch = !enableSecondWatch
})

const router = useRouter()
let enableSecondWatch:boolean = true

watch(
  state.value,
  (new_state) => {
    console.log('watch: ', new_state)
    if (enableSecondWatch) router.push(buildLink())
    enableSecondWatch = !enableSecondWatch
    getPersons()
  },
)

getPersons()
</script>

<template>
  <div id="content">
    <Login v-if="show_auth_form" :logging="full_data.user_name === ''"
           @controlLoader="(show:boolean) => emits('controlLoader', show)"
           @setUserName="(user:string) => full_data.user_name=user"
           @loginClose="show_auth_form=false"
           @reloadPersons="getPersons"/>
    <main>
      <Filter />
      <div id="main_data">
        <div>
          <img :src="full_data?.user_name?.length ? '/head-yellow2.png' : '/head-gray.png'" @click="show_auth_form=true" :title="full_data.user_name">
          <Pager :pages="full_data.pages ?? []"/>
        </div>
        <Persons :persons="full_data.persons ?? []" :user_roles="full_data.user_roles"
                 @controlLoader="(show:boolean) => emits('controlLoader', show)"
                 @reloadPersons="getPersons"/>
      </div>
      <message-box v-if="(!full_data.persons || !full_data.persons.length) && activeQueryCount===0"
                   :message="axios_error ?
                    (axios_error.response?.data?.toString().toLowerCase().includes('!doctype html') ?
                      {head: axios_error.message, body: axios_error.response.data.toString() } :
                      {head: axios_error.message, body: JSON.stringify(axios_error.response?.data, ['name','message'], '<br>   *   ').replace('\\n','<br>')}) :
                      // {head: axios_error.message, body: JSON.stringify(axios_error.response?.data, ['name'])}) :
                      /*{head: axios_error.message, body: JSON.stringify(axios_error.response?.data)+'<br>'+
                            JSON.stringify(axios_error.response?.config)}) :*/
                    {head: 'Никого не нашли &#128577;', body: 'Откорректируйте фильтр'}"
                   :type="axios_error ? 'error' : 'warning'"/>
    </main>
    <Organization v-if="full_data.orgs" :org_list="full_data.orgs ?? []"/>
  </div>
</template>

<style scoped lang="scss">
/* Spravka/MainPage */
#content {
  display: grid;
  grid-column-gap: 10px;
  grid-auto-flow: column;
}

main {
  display: grid;
  align-content: start;
  grid-row-gap: 10px;
}

#main_data {
  font-size: 1.1rem;
  background-color: transparent;
  padding: 0;
  > div { position: relative; }
  img {
    position: absolute;
    left: 10px;
    cursor: pointer;
    filter: drop-shadow(2px 2px 3px rgba(0, 0, 0, 0.3));//, -1px -2px 3px rgba(255,255,255,0.2));
  }
}
</style>
