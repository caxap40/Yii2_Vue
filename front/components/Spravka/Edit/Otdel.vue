<script setup lang="ts">
import {inject, nextTick, ref, useTemplateRef} from 'vue'
import {AxiosInstance} from "axios"
import {Otdel} from "@/components/Spravka/SpravkaTypes.ts"
import Dialog from "primevue/dialog"
import DataTable from "primevue/datatable"
import Column from "primevue/column"
import InputText from "primevue/inputtext"
import Button from "primevue/button"
import ConfirmDialog from "primevue/confirmdialog"
import {useConfirm} from "primevue/useconfirm"
import Checkbox from "primevue/checkbox";
import Toast from "primevue/toast"
import { useToast } from 'primevue/usetoast'

const props = defineProps<{ org_id:number, org_name:string }>()
const http = inject<AxiosInstance>('http')
const emits = defineEmits(['closeOtdels'])
const confirm = useConfirm()
const toast = useToast()

const otdels_data = ref<Otdel[]>([])
const visible = ref<boolean>(true)
const selectedRow = ref<Otdel|null>(null)
const data_table = useTemplateRef('datatable')

const loadDepartments = (org_id:number) => {
  // console.log('loadDepartments')
  http?.get('otdel?org_id='+org_id)
      .then(response => {
        console.log('otdels_data:', response.data, typeof response.data)
        if (response.data) otdels_data.value = response.data
        else otdels_data.value = <Otdel[]>([])
      })
      .catch(error => {
        console.log('error.message:', error.message)
        console.log('error.config:', error.config)
        if (error.request) {
          console.log('error.request:', error.request)
          if (error.request.status == 0) showError('ОШИБКА', error.message, 20000)
          else showError(error.request.status+'  '+error.request.statusText, error.request.responseText, 20000)
        }
        if (error.response) console.log('error.response:', error.response)
        otdels_data.value = <Otdel[]>([])
      })
}

const confirmDelete = () => {
  confirm.require({
    message: 'Вы уверены, что хотите удалить эту запись?',
    header: 'Подтверждение',
    icon: 'pi pi-exclamation-triangle',
    acceptProps: {
      icon: 'pi pi-check',
      severity: 'danger',
      variant: 'text',
    },
    rejectProps: {
      icon: 'pi pi-times',
      severity: 'secondary',
      variant: 'text',
    },
    accept: () => {
      console.log('selectedRow', selectedRow.value)
      if (selectedRow.value) {
        http?.delete('otdel/' + selectedRow.value.otd_id)
            .then(response => {
              console.log('otdel deleted', response)
              if (response.status == 204) {
                otdels_data.value.forEach((item:Otdel, index:number, arr:Otdel[]) => {
                  if (item.otd_id === selectedRow.value?.otd_id) {
                    arr.splice(index, 1)
                    selectedRow.value = null
                  }
                })
              }
              console.log('Неверный ответ на операцию удаления, status=', response.status, response.statusText)
            })
            .catch(error => {
              console.log('error.message:', error.message)
              console.log('error.config:', error.config)
              if (error.request) {
                console.log('error.request:', error.request)
                if (error.request.status == 0) showError('ОШИБКА', error.message, 20000)
                else showError(error.request.status+'  '+error.request.statusText, error.request.responseText, 20000)
              }
              if (error.response) console.log('error.response:', error.response)
            })
      }
    },
  })
}

const addOtd = async (org_id:number = -1) => {
  console.log('addOtd')
  let new_otd:Otdel = {otd_id: -1, otd_name: '', otd_name_short: '', show: true, org_id: org_id}
  let len = otdels_data.value.push(new_otd)
  selectedRow.value = otdels_data.value[len - 1]

  await nextTick()

  if (data_table.value) {
    const tableBody = (<any>data_table.value).$el.querySelector('.p-datatable-table-container')
    tableBody.scrollTop = tableBody.scrollHeight
  }
}

const storeOtd = (e:any) => {
  // console.log(e)
  if (e.value == e.newValue) return
  e.data[e.field] = e.newValue
  if (e.data.org_id === -1) e.data.org_id = null

  http?.request({method: (e.data.otd_id == -1 ? 'post' : 'patch'), url: 'otdel'+(e.data.otd_id == -1 ? '' : '/'+e.data.otd_id), data: e.data})
      .then(response => {
        switch (response.status) {
          case 200: break   // stored
          case 201:         // created
            // console.log('otdel added', response)
            otdels_data.value[e.index].otd_id = response.data.otd_id
            break
          default: console.log('Неверный ответ на операцию сохранения, status=', response.status, response.statusText)
        }
      })
      .catch(error => {
        console.log('error.message:', error.message)
        console.log('error.config:', error.config)
        if (error.request) {
          console.log('error.request:', error.request)
          if (error.request.status == 0) showError('ОШИБКА', error.message, 20000)
          else showError(error.request.status+'  '+error.request.statusText, error.request.responseText, 20000)
        }
        if (error.response) console.log('error.response:', error.response)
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

const rowClass = (data:Otdel) => {
  return {
    'p-highlight': selectedRow?.value?.otd_id === data.otd_id
  }
}

loadDepartments(props.org_id)
</script>

<template>
  <Toast group="db_error" position="top-center" />
  <Dialog v-model:visible="visible" modal @hide="emits('closeOtdels')" header="Справочник подразделений" :style="{ width: '850px' }" :contentStyle="{ height: '90vh' }">
    <DataTable ref="datatable" :value="otdels_data" editMode="cell" removableSort scrollable scrollHeight="flex"
               v-model:selection="selectedRow" selectionMode="single" :rowClass="rowClass"
               resizableColumns tableStyle="min-width: 10rem" size="small"
               @cell-edit-complete="storeOtd">
      <Column field="otd_name" header="Наименование" sortable>
        <template #editor="{data, field}">
          <InputText v-model="data[field]" autofocus fluid />
        </template>
      </Column>
      <Column field="otd_name_short" header="Сокращенное" sortable>
        <template #editor="{data, field}">
          <InputText v-model="data[field]" autofocus fluid />
        </template>
      </Column>
      <Column field="org_id" header="Организация" bodyStyle="text-align:center">
        <template #body="{data}">
          <template v-if="data.org_id > 0">{{org_name}}</template>
          <template v-else />
        </template>
        <template #editor="{data, field}">
          <Checkbox v-model="data[field]" binary :true-value="props.org_id" :false-value="-1"/>
        </template>
      </Column>
    </DataTable>
    <template #footer>
      <Button label="Удалить" icon="pi pi-trash" severity="danger" variant="outlined" @click="() => {if (selectedRow) confirmDelete()}" />
      <Button label="Добавить" icon="pi pi-plus" @click="addOtd(props.org_id)" />
    </template>
  </Dialog>
  <ConfirmDialog />
</template>

<style scoped lang="scss">
/* Edit/Otdel */
:deep(.p-datatable-tbody > tr > td[data-p-cell-editing="true"]) {
  padding: 0;
  input { padding: 0 2px }
}
</style>
