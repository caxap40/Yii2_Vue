<script setup lang="ts">
import {inject, ref} from "vue"
import {useRouter} from "vue-router";
import {AxiosError, AxiosInstance} from 'axios'
import {Person, PersonEmail, PersonOrg, PersonPhone, Message} from "@/components/Spravka/SpravkaTypes.ts";
import {EditPersonData} from "@/components/Spravka/Edit/EditTypes.ts"
import MessageBox from "@/components/Spravka/MessageBox.vue";
import Organization from "@/components/Spravka/Edit/Organization.vue";
import Otdel from "@/components/Spravka/Edit/Otdel.vue";
import Toast from "primevue/toast"
import {useToast} from "primevue/usetoast"
import Location from "@/components/Spravka/Edit/Location.vue";

const props = defineProps<{ id:string }>()
const emits = defineEmits(['controlLoader'])
const toast = useToast()

const http = inject<AxiosInstance>('http')
const error = ref<Message>({head:'', body:''})
//const axios_error = ref<AxiosError>()

let activeQueryCount:number = 0
let dialogOrgsVisible = ref<boolean>(false)
let dialogDepartmentVisible = ref<boolean>(false)
let dialogLocationsVisible = ref<boolean>(false)

const initPersonData = ():Person => {
  return {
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
}
const person_data = ref<EditPersonData>()
const person_data_new = ref<Person>(initPersonData())

const initOrgData = ():PersonOrg => {
  return {
    person_org_id: -1,
    org_id: -1,
    org: {org_id: -1, org_name: '', org_name_short: ''},
    otd_id: -1,
    otd: {otd_id: -1, otd_name: '', otd_name_short: '', org_id: -1},
    post: '',
    person_id: -1
  }
}
const org_data_new = ref<PersonOrg>(initOrgData())

const initPhoneData = ():PersonPhone => {
  return {
    phone_id: -1,
    phone_type: -1,
    number: '',
    location_id: -1,
    location: {location_id: -1, location_name: ''},
    location_plus: '',
    person_id: -1
  }
}
const phone_data_new = ref<PersonPhone>(initPhoneData())

const initEmailData = ():PersonEmail => {
  return {
    email_id: -1,
    email: '',
    person_id: -1
  }
}
const email_data_new = ref<PersonEmail>(initEmailData())

const router = useRouter()

const errorHandler = (E:AxiosError) =>
{
  console.log('error.toJSON:', E.toJSON())
  console.log('error.message:', E.message)
  error.value.head = E.message

  if (E.response) {
    console.log('error.response:', E.response)
    if (E.response.data) {
      const data:any = E.response.data
      error.value.body = data.message ?? JSON.stringify(data);
    }
    else error.value.body = E.response.statusText
    console.log('error result:', error)
  }
  if (E.request) console.log('error.request:', E.request)
  console.log('error.config:', E.config)
}


const getPerson = (id:number = -1) =>
{
  console.log('getPerson')
  error.value = { head: '', body: '' }
  emits('controlLoader', ++activeQueryCount > 0)

  http?.get('person/'+(id === -1 ? props.id :id.toString()))
    .then(response => {
      console.log('person_data:', response.data, typeof response.data)
      if (response.data)  person_data.value = response.data
    })
    .catch(error => errorHandler(error))
    .finally(() => {
      emits('controlLoader', --activeQueryCount > 0)
    })
}


const savePerson = (p:Person, method:string) =>
{
  console.log('savePerson: ', p, method)
  if (!p) return

  error.value = { head: '', body: '' }
  emits('controlLoader', ++activeQueryCount > 0)

  http?.request({method: method, url: 'person'+(p.person_id>0 ? '/'+p.person_id.toString() : ''), data: p})
    .then(response => {
      console.log('save_person_result:', response.data, typeof response.data)
      switch (response.status) {
        case 201: router.replace({params: {id: response.data.person_id}})
                  if (person_data.value)  person_data.value.person = response.data
                  person_data_new.value = initPersonData()
                  break;
        case 204: router.back();
                  break;
        default: if (response.data) {
          error.value.head = response.data.head;
          error.value.body = response.data.body;
        }
      }
    })
    .catch(error => errorHandler(error))
    .finally(() => {
      emits('controlLoader', --activeQueryCount > 0)
    })
}


const saveOrg = (o:PersonOrg, method:string, index:number=-1) =>
{
  console.log('saveOrg: ', o, method)
  if (!o) return

  error.value = { head: '', body: '' }
  emits('controlLoader', ++activeQueryCount > 0)

  http?.request({method: method, url: 'person-org'+(o.person_org_id>0 ? '/'+o.person_org_id.toString() : ''), data: o})
    .then(response => {
      console.log('save_person_org_result:', response.data, typeof response.data)
      switch (response.status) {
        case 201: if (person_data.value)  person_data.value.person.orgs.push(response.data)
                  org_data_new.value = initOrgData()
                  break;
        case 204: person_data.value?.person.orgs.splice(index, 1)
                  break;
      }
    })
    .catch(error => errorHandler(error))
    .finally(() => {
      emits('controlLoader', --activeQueryCount > 0)
    })
}

const savePhone = (p:PersonPhone, method:string, index:number=-1) =>
{
  error.value = { head: '', body: '' }
  console.log('savePhone', p, method)
  if (!p) return

  emits('controlLoader', ++activeQueryCount > 0)

  http?.request({method: method, url: 'person-phone'+(p.phone_id>0 ? '/'+p.phone_id.toString() : ''), data: p})
    .then(response => {
      console.log('save_person_phone_result:', response.data, typeof response.data)
      switch (response.status) {
        case 201: if (person_data.value)  person_data.value.person.phones.push(response.data)
          phone_data_new.value = initPhoneData()
          break;
        case 204: person_data.value?.person.phones.splice(index, 1)
          break;
      }
    })
    .catch(error => errorHandler(error))
    .finally(() => {
      emits('controlLoader', --activeQueryCount > 0)
    })
}

const saveEmail = (e:PersonEmail, method:string, index:number=-1) => {
  console.log('saveEmail', e, method)
  if (!e) return

  error.value = { head: '', body: '' }
  emits('controlLoader', ++activeQueryCount > 0)

  http?.request({method: method, url: 'person-email'+(e.email_id>0 ? '/'+e.email_id.toString() : ''), data: e})
    .then(response => {
      console.log('save_person_email_result:', response.data, typeof response.data)
      switch (response.status) {
        case 201: if (person_data.value)  person_data.value.person.emails.push(response.data)
          email_data_new.value = initEmailData()
          break;
        case 204: person_data.value?.person.emails.splice(index, 1)
          break;
      }
    })
    .catch(error => errorHandler(error))
    .finally(() => {
      emits('controlLoader', --activeQueryCount > 0)
    })
}

const showError = (head:string, message:string, life:number = 3000) => {
  toast.add({
    severity: 'error',
    summary: head,
    detail: message,
    life: life,
    group: 'db_error',
  })
}

getPerson()
</script>

<template>
  <Toast group="db_error" position="top-center" />
  <div id="content">
    <message-box v-if="error.head" :message="error" :type="'error'"/>
    <div v-if="person_data">
      <section id="person">
        <form>
          <input v-model.trim="person_data.person.f" class="control" placeholder="Фамилия" title="Фамилия сотрудника" type="text" required autofocus>
          <input v-model.trim="person_data.person.i" class="control" placeholder="Имя" title="Имя сотрудника" type="text">
          <input v-model.trim="person_data.person.o" class="control" placeholder="Отчество" title="Отчество сотрудника" type="text">
          <button @click="savePerson(person_data.person,'patch')" class="control ok" title="Сохранить изменения" type="button"/>
          <button @click="savePerson(person_data.person,'delete')" class="control trash" title="Удалить сотрудника" type="button"/>
        </form>
        <form>
          <input v-model.trim="person_data_new.f" class="control" placeholder="Фамилия" title="Фамилия нового сотрудника" type="text" required>
          <input v-model.trim="person_data_new.i" class="control" placeholder="Имя" title="Имя нового сотрудника" type="text" required>
          <input v-model.trim="person_data_new.o" class="control" placeholder="Отчество" title="Отчество нового сотрудника" type="text">
          <button @click="savePerson(person_data_new, 'post')" class="control add" title="Добавить нового сотрудника" type="button"/>
        </form>
      </section>
<!--      <hr>-->
      <section id="details">
        <p>Организации, подразделения</p>
        <form v-for="(pers_org, idx) in person_data.person.orgs" :key="pers_org.person_org_id ?? undefined">
          <div class="left">
            <div>
              <select v-model.number="pers_org.org_id" name="org" class="control" title="Организация сотрудника">
                <option v-for="org in person_data.org_list" :key="org.org_id" :value="org.org_id">{{ org.org_name }}</option>
              </select>
            </div>
            <div>
              <select v-model.number="pers_org.otd_id" name="otdel" class="control" title="Подразделение организации">
                <option v-for="otd in person_data.otd_list.filter((o) => { return (o.org_id==pers_org.org_id || o.org_id==null) })" :key="otd.otd_id" :value="otd.otd_id">{{ otd.otd_name }}</option>
              </select>
            </div>
            <div><input v-model.trim="pers_org.post" name="post" class="control" placeholder="Должность" title="Должность сотрудника в организации" type="text"></div>
          </div>
          <div class="buttons">
            <button @click="pers_org.person_id = person_data.person.person_id; saveOrg(pers_org, 'patch', idx)"
                    class="control ok" title="Сохранить организацию сотрудника" type="button"/>
            <button @click="pers_org.person_id = person_data.person.person_id; saveOrg(pers_org, 'delete', idx)"
                    class="control trash" title="Удалить организацию сотрудника" type="button"/>
          </div>
        </form>
        <Organization v-if="dialogOrgsVisible" @close-orgs="dialogOrgsVisible = false"/>
        <Otdel v-if="dialogDepartmentVisible"
               :org_id="org_data_new.org_id"
               :org_name="person_data?.org_list.find(org => org.org_id === org_data_new.org_id)?.org_name_short ?? ''"
               @close-otdels="dialogDepartmentVisible = false"/>
        <form class="new">
          <div class="left">
            <div>
              <select v-model.number="org_data_new.org_id" name="org" class="control" title="Организация сотрудника" required>
                <option v-for="org in person_data.org_list" :key="org.org_id" :value="org.org_id">{{ org.org_name }}</option>
              </select>
              <button class="control edit" title="Редактировать справочник организаций" type="button" @click="dialogOrgsVisible = true" />
            </div>
            <div>
              <select v-model.number="org_data_new.otd_id" name="otdel" class="control" title="Подразделение организации">
                <option v-for="otd in person_data.otd_list" :key="otd.otd_id" :value="otd.otd_id">{{ otd.otd_name }}</option>
              </select>
              <button class="control edit" title="Редактировать справочник подразделений" type="button"
                      @click="() => { if (org_data_new.org_id == -1) showError('Не выбрано предприятие', 'Для редактирования справочника нужно сначала выбрать предприятие', 5000)
                                      else dialogDepartmentVisible = true}" />
            </div>
            <div><input v-model.trim="org_data_new.post" name="post" class="control" placeholder="Должность" title="Должность сотрудника в организации" type="text"></div>
          </div>
          <div class="buttons">
            <button @click="org_data_new.person_id = person_data.person.person_id; saveOrg(org_data_new, 'post')"
                    class="control add" title="Добавить организацию сотрудника" type="button"/>
          </div>
        </form>
<!--        <hr>-->
        <p>Телефоны</p>
        <form v-for="(pers_phone, idx) in person_data.person.phones" :key="pers_phone.phone_id ?? undefined">
          <div class="left">
            <div class="phone_box">
              <label class="mobile" title="Личный мобильный"><input type="radio" value=1 v-model="pers_phone.phone_type"></label>
              <label class="mobile" title="Служебный мобильный"><input type="radio" value=2 v-model="pers_phone.phone_type"></label>
              <label class="city" title="Городской"><input type="radio" value=3 v-model="pers_phone.phone_type"></label>
              <label class="local" title="Внутренний"><input type="radio" value=4 v-model="pers_phone.phone_type"></label>
              <input v-model.trim="pers_phone.number" class="control" placeholder="Номер телефона" type="tel" title="Номер телефона (без кода страны и только цифры)">
            </div>
            <div>
              <select v-model.number="pers_phone.location_id" class="control" title="Местонахождение">
                <option v-for="loc in person_data.loc_list" :key="loc.location_id" :value="loc.location_id">{{ loc.location_name }}</option>
              </select>
            </div>
            <div><input v-model.trim="pers_phone.location_plus" class="control"
                   placeholder="кабинет, пост, путь, и т.п." title="Уточнение или нестандартное местонахождение" type="text"></div>
          </div>
          <div class="buttons">
            <button @click="pers_phone.person_id = person_data.person.person_id; savePhone(pers_phone, 'patch', idx)"
                    class="control ok" title="Сохранить телефон сотрудника" type="button"/>
            <button @click="pers_phone.person_id = person_data.person.person_id; savePhone(pers_phone, 'delete', idx)"
                    class="control trash" title="Удалить телефон сотрудника" type="button"/>
          </div>
        </form>
        <Location v-if="dialogLocationsVisible" @close-locations="dialogLocationsVisible = false"/>
        <form class="new">
          <div class="left">
            <div class="phone_box">
              <label class="mobile" title="Личный мобильный"><input type="radio" value=1 v-model="phone_data_new.phone_type"></label>
              <label class="mobile" title="Служебный мобильный"><input type="radio" value=2 v-model="phone_data_new.phone_type"></label>
              <label class="city" title="Городской"><input type="radio" value=3 v-model="phone_data_new.phone_type"></label>
              <label class="local" title="Внутренний"><input type="radio" value=4 v-model="phone_data_new.phone_type"></label>
              <input v-model.trim="phone_data_new.number" class="control" placeholder="Номер телефона" type="tel" title="Номер телефона (без кода страны и только цифры)" name="phone">
            </div>
            <div>
              <select v-model.number="phone_data_new.location_id" class="control" title="Местонахождение">
                <option v-for="loc in person_data.loc_list" :key="loc.location_id" :value="loc.location_id">{{ loc.location_name }}</option>
              </select>
              <button class="control edit" title="Редактировать справочник локаций" type="button" @click="dialogLocationsVisible = true" />
            </div>
            <div><input v-model.trim="phone_data_new.location_plus" class="control"
                   placeholder="кабинет, пост, путь, и т.п." title="Уточнение или нестандартное местонахождение" type="text" name="place"></div>
          </div>
          <div class="buttons">
            <button @click="phone_data_new.person_id = person_data.person.person_id; savePhone(phone_data_new, 'post')"
                    class="control add" title="Добавить телефон сотрудника" type="button"/>
          </div>
        </form>
<!--        <hr>-->
        <p>Адреса электронной почты</p>
        <form v-for="(pers_email, idx) in person_data.person.emails" :key="pers_email.email_id ?? undefined">
          <div class="left">
            <div><input v-model.trim="pers_email.email" class="control" placeholder="sotrudnik_io@resursllc.ru" title="Электронная почта" type="text" name="mail"></div>
          </div>
          <div class="buttons">
            <button @click="pers_email.person_id = person_data.person.person_id; saveEmail(pers_email, 'patch', idx)"
                    class="control ok" title="Сохранить адрес электронной почты сотрудника" type="button"/>
            <button @click="pers_email.person_id = person_data.person.person_id; saveEmail(pers_email, 'delete', idx)"
                    class="control trash" title="Удалить адрес электронной почты сотрудника" type="button"/>
          </div>
        </form>
        <form class="new">
          <div class="left">
            <div><input v-model.trim="email_data_new.email" class="control" placeholder="sotrudnik_io@resursllc.ru" title="Электронная почта" type="text" name="mail"></div>
          </div>
          <div class="buttons">
            <button @click="email_data_new.person_id = person_data.person.person_id; saveEmail(email_data_new, 'post')"
                    class="control add" title="Добавить адрес электронной почты сотрудника" type="button"/>
          </div>
        </form>
      </section>
    </div>
  </div>
</template>

<style scoped lang="scss">
/* Edit/Person */
* { font-size: 1rem; }

#content { max-width: 600px; }

hr {
  margin: 15px 0;
  border: 2px solid #ff00002b;
}

.control {
  position: relative;
  margin: 2px;
  vertical-align: middle;
  border: 1px solid var(--base-back-color);
  border-radius: 4px;

  &:hover { box-shadow: 0 0 3px 1px #0048ffa0; }
}

*::before, *::after {
  font-family: 'Glyphicons Halflings', serif;
  font-size: 1.1rem;
  padding: 5px 2px;
}

button.control {
  &.add::before { content: "\2b"; }
  &.ok::before { content: "\e013"; }
  &.trash::before { content: "\e020"; }
  &.edit::before { content: "\270f"; }
}

input::-webkit-input-placeholder { color: #aaa; }
input::-moz-placeholder { color: #bbb; }

#person {
  text-align: left;
  margin-top: 20px;
  padding: 0 20px;

  form {
    margin: 5px 0;
    white-space: nowrap;
  }

  .control { height: 33px; }

  input { width: 27.8%; }

  hr { border: 2px solid #e2e2e2; }
}

#details {
  margin-top: 10px;

  p {
    text-align: left;
    //font-style: italic;
    font-size: 1.2rem;
    //font-weight: bold;
    margin:0 0 5px 0;
    color: #ffa600e0;
  }

  option { background-color: wheat; }

  form {
    display: flex;
    padding: 5px 5px;
    background-color: #e2e2e2;
    margin: 0 20px 10px;
    border: 1px solid #d7d7d7;
    &.new { background-color: antiquewhite; }

    .left {
      width: 100%;

      div {
        display: flex;
        justify-content: space-between;
      }

      .control { height: 27px; width: 100%; }

      .phone_box {
        column-gap: 10px;

        label {
          display: inline-flex;
          &.mobile::after { content: "\e145"; }
          &.city::after { content: "\e183"; }
          &.local::after { content: "\e021"; }
          &::after { color: grey; }
        }
      }
    }

    &.new .left button {
        width: 36px;
        padding-top: 2px;
    }

    .buttons { display: flex; }
  }

  hr {
    margin: 15px 0;
    border: 2px solid #ffa60040;
  }
  .p-inputtext {
    padding-block: 3px;
    padding-inline: 0;
  }
}
</style>
