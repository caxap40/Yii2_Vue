<script setup lang="ts">
import {AxiosInstance} from 'axios'
import {Person} from '@/components/Spravka/SpravkaTypes.ts'
import {inject} from "vue";

defineProps<{ persons:Array<Person>, user_roles:number[] }>();
const emits = defineEmits(['controlLoader'])

const http = inject<AxiosInstance>('http')
let current_person:Person = {
  person_id: -1,
  f: '',
  i: '',
  o: '',
  orgs: [],
  phones: [],
  emails: [],
  favorite: false,
  editable: false,
}
let activeQueryCount:number = 0

const setFavorite = (id:number, method:string) => {
  console.log('setFavorite', id, method)

  emits('controlLoader', ++activeQueryCount > 0)

  http?.request({method: method, url: 'person/favorite/'+id})
    .then(response => {
      switch (response.status) {
        case 201: current_person.favorite = true
          break
        case 204: current_person.favorite = false
          break
      }
    })
    .catch(error => {
      console.log('error.message:', error.message)
      if (error.response) {
        console.log('error.response:', error.response)
      }
      if (error.request) console.log('error.request:', error.request)
      console.log('error.config:', error.config)
      }
    )
    .finally(() => {
      emits('controlLoader', --activeQueryCount > 0)
    })
}
</script>

<template>
  <ul v-if="persons">
    <li v-for="person in persons" :key="person.person_id">
      <div class="heart" :class="person.favorite ? 'on' : null"
           @click="current_person=person; setFavorite(person.person_id, person.favorite ? 'delete' : 'post')"
           :title="person.favorite ? 'Убрать из избранного' : 'Добавить в избранное'">❤</div>
      <router-link v-if="person.editable" class="edit" :to="{path: 'person/'+person.person_id}" @click.capture title="Редактировать карточку сотрудника">✎</router-link>
      <div class="fio">{{person.f}} {{person.i}} {{person.o}}</div>
      <div class="person_info">
        <div class="orgs_wrap">
          <div v-if="person.orgs" v-for="org in person.orgs" :key="org.person_org_id">
            <div>{{org.org.org_name}} <i :title="org.otd?.otd_name">{{org.otd?.otd_name_short}}</i></div>
            <div class="post">{{org.post}}</div>
          </div>
        </div>
        <div class="tel_wrap">
          <div v-if="person.phones" v-for="tel in person.phones" :key="tel.phone_id" :title="tel.location_plus">
            <template v-if="tel.phone_type === 1">
              <template v-if="tel.masked">
                <span class="glyphicon glyphicon-phone"/>+7
                ({{tel.number.slice(0,3)}}) {{tel.number.slice(3,6)}} {{tel.number.slice(6,8)}}-{{tel.number.slice(8)}}
              </template>
              <a v-else :href="'tel:+7'+tel.number"><span class="glyphicon glyphicon-phone"/>+7
                ({{tel.number.slice(0,3)}}) {{tel.number.slice(3,6)}} {{tel.number.slice(6,8)}}-{{tel.number.slice(8)}}</a>
            </template>

            <template v-else-if="tel.phone_type === 2">
              <a :href="'tel:+7'+tel.number"><span class="glyphicon glyphicon-phone"/>+7
                ({{tel.number.slice(0,3)}}) {{tel.number.slice(3,6)}} {{tel.number.slice(6,8)}}-{{tel.number.slice(8)}}</a>
            </template>

            <template v-else-if="tel.phone_type === 3">
              <template v-if="tel.number.length == 10">
                <a :href="'tel:'+tel.number"><span class="glyphicon glyphicon-phone-alt"/>({{tel.number.slice(0,3)}}-{{tel.number.slice(3,5)}}) {{tel.number.slice(5,6)}}-{{tel.number.slice(6,8)}}-{{tel.number.slice(8)}}</a>
              </template>
              <template v-else>
                <a :href="'tel:'+tel.number"><span class="glyphicon glyphicon-phone-alt"/>{{tel.number.slice(0,2)}}-{{tel.number.slice(2,4)}}-{{tel.number.slice(4)}}</a>
              </template>
              <span v-if="tel.location"> ({{tel.location.location_name}})</span>
            </template>

            <template v-else-if="tel.phone_type === 4">
              <span class="glyphicon glyphicon-home"/>{{tel.number}}
              <span v-if="tel.location"> ({{tel.location.location_name}})</span>
            </template>
          </div>
          <div v-if="person.emails" v-for="mail in person.emails" :key="mail.email_id">
            <a :href="'mailto:'+mail.email"><span class="glyphicon glyphicon-envelope"></span>{{mail.email}}</a>
          </div>
        </div>
      </div>
    </li>
  </ul>
</template>

<style scoped lang="scss">
/* Spravka/Persons */
li {
  position: relative;
  border-radius: 10px;
  margin: 10px 0;
  background-color: #ddd;
  box-shadow: 2px 4px 6px rgba(0, 0, 0, 0.40);
  border: 1px solid #bbb;
  &:hover {
    border: 1px solid #ffca2c;
    box-shadow: none;
    .heart, .edit { opacity: 1; }
  }

  a { color: inherit; }

  .heart, .edit {
    color: var(--base-back-color);
    position: absolute;
    top: 3px;
    cursor: pointer;
    transition: opacity 0.5s;
    opacity: 0;
  }
  .heart {
    left: 8px;
    &.on {
      color: #ffca2c;
      opacity: 1;
    }
  }
  .edit {
    right: 8px;
    font-size: 1.1em;
    transform: scaleX(-1);
  }
  .fio {
    color: #333333;
    font-family: 'Times New Roman', serif;
    font-style: italic;
    font-weight: bold;
    font-size: 1.6rem;
    text-shadow: 0 2px #ececec, 1px 1px 15px #ffffc6bd;
  }
  .person_info {
    color: var(--text-color-dark);
    display: flex;
    justify-content: space-between;
    margin: 0 5px;
    i { font-size: 14px; }
    > div {
      padding: 10px;
      text-align: left;
    }
  }
  .orgs_wrap > :not(:last-child) { margin-bottom: 10px; }
  .tel_wrap > :not(:last-child) { margin-bottom: 3px; }
  .post {
    font-size: 0.9rem;
    color: #250000;
  }
  span {
    font-size: 0.8rem;
    color: #250000;
  }
}

.glyphicon {
  font-family: 'Glyphicons Halflings';
  margin-right: 5px;
  color: rgb(70, 70, 70);
  &.glyphicon-home:before { content: '\e021'; }
  &.glyphicon-phone:before { content: '\e145'; }
  &.glyphicon-phone-alt:before { content: '\e183'; }
  &.glyphicon-envelope:before { content: '\2709'; }
}
</style>
