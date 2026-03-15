<script setup lang="ts">
import {ref, provide, inject} from 'vue'
import {VueCookies} from "vue-cookies"
import axios, {AxiosInstance} from 'axios'
import Loader from "@/components/Loader.vue"

const isLoading = ref<boolean>(false)
// const logging = ref<boolean>(false)

const $cookies = inject<VueCookies>('$cookies')
let client_token = null
if ($cookies?.isKey('client_token'))  client_token = $cookies.get('client_token')
else {
  const rand = ()=>Math.random().toString(16).substring(2);
  client_token = (rand()+rand()+rand()).substring(0,32);
}
if (client_token) $cookies?.set('client_token', client_token, '40d')

const http:AxiosInstance = axios.create(
  { //baseURL: '/rest',
    baseURL: 'http://192.168.6.172/rest',
    //baseURL: 'http://resurs-front/rest',
    // baseURL: 'http://resurs-rest',
    params: {
      t: client_token,
    }
  })
/*http.interceptors.request.use(req => {
  console.log('reguest', req);
  return req;
});
http.interceptors.response.use(res => {
  console.log('response', res);
  return res;
});*/

provide<AxiosInstance>('http', http)
</script>

<template>
  <transition name="loader">
    <Loader v-if="isLoading"/>
  </transition>

  <div id="spravka">
    <header id="header">
<!--      <a href="/">Справочник персонала</a>-->
    </header>
    <router-view v-slot="{ Component }">
      <transition name="fade">
<!--        <keep-alive>-->
          <component :is="Component" @controlLoader="(show:boolean) => isLoading = show"/>
<!--        </keep-alive>-->
      </transition>
    </router-view>
    <footer id="footer">© ООО «Ресурс» {{new Date().getFullYear()}}</footer>
  </div>
</template>

<style scoped lang="scss">
/* Spravka/Layout */
#spravka {
  display: grid;
  grid-row-gap: 10px;
  grid-template-rows: auto 1fr auto;
  min-height: 100vh;
  max-width: 900px;
}
#footer {
  background-image: linear-gradient(#e2e2e2, transparent, #e2e2e2), linear-gradient(90deg, #e2e2e2, transparent, #e2e2e2);
  padding: 5px 0;
}

.fade-enter-active, .fade-leave-active { transition: opacity 0.5s; }
.fade-enter-from, .fade-leave-to { opacity: 0; }

.loader-enter-from, .loader-leave-to { opacity: 0; }
.loader-enter-active { transition: opacity .1s; }
.loader-leave-active {
  transition: .3s ease-in;
  transform: scale(1.5);
  //-webkit-transform: scale(2);
}
</style>
