<script setup lang="ts">
import {inject, onMounted} from "vue";
import {AxiosInstance} from "axios";

defineProps<{logging:boolean}>();

const http = inject<AxiosInstance>('http')
const emits = defineEmits(['loginClose', 'setUserName', 'controlLoader', 'reloadPersons'])

let activeQueryCount:number = 0
let user:string = '', pass:string = ''

const Login = (mode_in:boolean) => {
  // console.log('Login', mode_in)

  emits('controlLoader', ++activeQueryCount > 0)

  const option:object = mode_in ? {method: 'post', url: 'person/login/'+(user??'X')+'/'+(pass??'X')} : {method: 'delete', url: 'person/login'}
  http?.request(option)
    .then(response => {
      emits('controlLoader', --activeQueryCount > 0)
      if (mode_in) {
        switch (response.status) {
          case 201:
            emits('setUserName', user)
            emits('loginClose')
            emits('reloadPersons')
            break
          default: alert('Ошибка авторизации!')
        }
      }
      else {
        switch (response.status) {
          case 204:
            emits('setUserName', null)
            emits('loginClose')
            emits('reloadPersons')
            break
          default: alert('Ошибка выхода!')
        }
      }
    })
    .catch(error => {
      emits('controlLoader', --activeQueryCount > 0)
      console.log('error.message:', error.message)
        if (error.response) {
          console.log('error.response:', error.response)
          if (error.response.status == 401) alert('Ошибка авторизации!')
        }
        if (error.request) console.log('error.request:', error.request)
        console.log('error.config:', error.config)
      }
    )
}
onMounted(() => document.getElementById('name')?.focus())
</script>

<template>
  <div id="auth-back">
    <form @submit.prevent>
      <template v-if="logging">
        <label for="name">Имя пользователя </label>
        <input v-model.trim="user" id="name" autocomplete="off" placeholder="Пупкин"/>
        <label for="pass">Пароль </label>
        <input v-model.trim="pass" id="pass" type="password"/>
        <div>
          <button type="submit" @click="Login(true)">Войти</button>
          <button @click="emits('loginClose')">Отмена</button>
        </div>
      </template>
      <template v-else>
        <div>
          <button @click="Login(false)">Выйти</button>
          <button @click="emits('loginClose')">Отмена</button>
        </div>
      </template>
    </form>
  </div>
</template>

<style scoped lang="scss">
/* Login */
#auth-back{
  position: fixed;
  top: 0;
  bottom: 0;
  left: 0;
  right: 0;
  background-color: rgba(0, 0, 0, 0.4);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 100;
  input {
    font-size: 1.2rem;
    border-radius: 4px;
  }
  input:last-of-type { margin-bottom: 10px; }
  > form {
    display: grid;
    grid-auto-flow: row;
    padding: 10px 50px;
    background-color: white;
    border-radius: 5px;
    box-shadow: 0 0 10px 10px white;
  }
  label {
    font-size: 1.5rem;
    color: rgb(128,128,128);
    margin: 10px 0 3px 0;
  }
  button {
    font-size: 1.5rem;
    margin: 1.2rem;
    padding: 5px 10px;
    width: 120px;
  }
}
</style>
