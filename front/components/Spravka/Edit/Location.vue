<script setup lang="ts">
import {inject, ref, useTemplateRef, nextTick} from 'vue'
import {AxiosInstance} from "axios"
import {PhoneLocation} from "@/components/Spravka/SpravkaTypes.ts"
import Dialog from "primevue/dialog"
import DataTable from "primevue/datatable"
import Column from "primevue/column"
import InputText from "primevue/inputtext"
import Button from "primevue/button"
import ConfirmDialog from "primevue/confirmdialog"
import { useConfirm } from 'primevue/useconfirm'
import Toast from "primevue/toast"
import { useToast } from 'primevue/usetoast'

const http = inject<AxiosInstance>('http')
const emits = defineEmits(['closeLocations'])
const confirm = useConfirm()
const toast = useToast()

const locat_data = ref<PhoneLocation[]>([])
const visible = ref<boolean>(true)
const selectedRow = ref<PhoneLocation|null>(null)
const data_table = useTemplateRef('datatable')

const loadLocations = () => {
  // console.log('loadOrgs')
  http?.get('location')
      .then(response => {
        console.log('locat_data:', response.data, typeof response.data)
        if (response.data) locat_data.value = response.data
        else locat_data.value = <PhoneLocation[]>([])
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
        locat_data.value = <PhoneLocation[]>([])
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
        toast.removeGroup('db_error')
        http?.delete('location/' + selectedRow.value.location_id)
            .then(response => {
              console.log('deleted location', response)
              switch (response.status) {
                  case 204: locat_data.value.forEach((item:PhoneLocation, index:number, arr:PhoneLocation[]) => {
                    if (item.location_id === selectedRow.value?.location_id) {
                      arr.splice(index, 1)
                      selectedRow.value = null
                    }
                  })
                  break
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
    },
  })
}

const addLoc = async () => {
  console.log('addOrg')
  let new_loc:PhoneLocation = {location_id: -1, location_name: '' }
  let len = locat_data.value.push(new_loc)
  selectedRow.value = locat_data.value[len - 1]

  await nextTick()

  if (data_table.value) {
    const tableBody = (<any>data_table.value).$el.querySelector('.p-datatable-table-container')
    tableBody.scrollTop = tableBody.scrollHeight
  }
}

const storeLoc = (e:any) => {
  console.log(e)
  if (e.value == e.newValue) return
  e.data[e.field] = e.newValue

  toast.removeGroup('db_error')
  http?.request({method: (e.data.location_id == -1 ? 'post' : 'patch'), url: 'location'+(e.data.location_id == -1 ? '' : '/'+e.data.location_id), data: e.data})
      .then(response => {
        switch (response.status) {
          case 201:   // created
            console.log('location added', response)
            locat_data.value[e.index].location_id = response.data.location_id
            break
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

const rowClass = (data:PhoneLocation) => {
  return {
    'p-highlight': selectedRow?.value?.location_id === data.location_id
  }
}

loadLocations()
</script>

<template>
  <Toast group="db_error" position="top-center" />
  <Dialog v-model:visible="visible" modal @hide="emits('closeLocations')" header="Справочник локаций для телефонов" :style="{ width: '300px' }" :contentStyle="{ height: '90vh' }">
    <DataTable ref="datatable" :value="locat_data" editMode="cell" removableSort scrollable scrollHeight="flex"
               v-model:selection="selectedRow" selectionMode="single" :rowClass="rowClass"
               resizableColumns tableStyle="min-width: 10rem" size="small"
               @cell-edit-complete="storeLoc">
      <Column field="location_name" header="Наименование" sortable>
        <template #editor="{data, field}">
          <InputText v-model="data[field]" focused fluid />
        </template>
      </Column>
    </DataTable>
    <template #footer>
      <Button label="Удалить" icon="pi pi-trash" severity="danger" variant="outlined" @click="() => {if (selectedRow) confirmDelete()}" />
      <Button label="Добавить" icon="pi pi-plus" @click="addLoc" />
    </template>
  </Dialog>
  <ConfirmDialog />
</template>

<style scoped lang="scss">
/* Edit/Organization */
:deep(.p-datatable-tbody > tr > td[data-p-cell-editing="true"]) {
  padding: 0;
  input { padding: 0 2px; }
}
</style>
