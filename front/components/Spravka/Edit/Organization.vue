<script setup lang="ts">
import {inject, ref, useTemplateRef, nextTick} from 'vue'
import {AxiosInstance} from "axios";
import {Organization} from "@/components/Spravka/SpravkaTypes.ts";
import Dialog from "primevue/dialog";
import DataTable from "primevue/datatable";
import Column from "primevue/column";
import Checkbox from "primevue/checkbox";
import InputText from "primevue/inputtext";
import Button from "primevue/button";
import ConfirmDialog from "primevue/confirmdialog"
import { useConfirm } from 'primevue/useconfirm'
import Toast from "primevue/toast"
import { useToast } from 'primevue/usetoast'

const http = inject<AxiosInstance>('http')
const emits = defineEmits(['closeOrgs'])
const confirm = useConfirm()
const toast = useToast()

const orgs_data = ref<Organization[]>([])
const visible = ref<boolean>(true)
const selectedRow = ref<Organization|null>(null)
const data_table = useTemplateRef('datatable')

const loadOrgs = () => {
  // console.log('loadOrgs')
  http?.get('organization')
      .then(response => {
        console.log('orgs_data:', response.data, typeof response.data)
        if (response.data) orgs_data.value = response.data
        else orgs_data.value = <Organization[]>([])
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
        orgs_data.value = <Organization[]>([])
      });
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
        http?.delete('organization/' + selectedRow.value.org_id)
            .then(response => {
              console.log('deleted organization', response)
              switch (response.status) {
                  case 204: orgs_data.value.forEach((item:Organization, index:number, arr:Organization[]) => {
                    if (item.org_id === selectedRow.value?.org_id) {
                      arr.splice(index, 1)
                      selectedRow.value = null
                    }
                    // console.log(item, index)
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

const addOrg = async () => {
  console.log('addOrg')
  let new_org:Organization = {org_id: -1, org_name: '', org_name_short: '', show: true }
  let len = orgs_data.value.push(new_org)
  selectedRow.value = orgs_data.value[len - 1]

  await nextTick()

  if (data_table.value) {
    const tableBody = (<any>data_table.value).$el.querySelector('.p-datatable-table-container')
    tableBody.scrollTop = tableBody.scrollHeight
  }
}

const storeOrg = (e:any) => {
  console.log(e)
  if (e.value == e.newValue) return
  e.data[e.field] = e.newValue

  toast.removeGroup('db_error')
  http?.request({method: (e.data.org_id == -1 ? 'post' : 'patch'), url: 'organization'+(e.data.org_id == -1 ? '' : '/'+e.data.org_id), data: e.data})
      .then(response => {
        switch (response.status) {
          case 201:   // created
            console.log('organization added', response)
            orgs_data.value[e.index].org_id = response.data.org_id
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

const rowClass = (data:Organization) => {
  return {
    'p-highlight': selectedRow?.value?.org_id === data.org_id
  }
}

loadOrgs()
</script>

<template>
  <Toast group="db_error" position="top-center" />
  <Dialog v-model:visible="visible" modal @hide="emits('closeOrgs')" header="Справочник организаций" :style="{ width: '650px' }" :contentStyle="{ height: '90vh' }">
    <DataTable ref="datatable" :value="orgs_data" editMode="cell" removableSort scrollable scrollHeight="flex"
               v-model:selection="selectedRow" selectionMode="single" :rowClass="rowClass"
               resizableColumns tableStyle="min-width: 10rem" size="small"
               @cell-edit-complete="storeOrg">
      <Column field="org_name" header="Наименование" sortable>
        <template #editor="{data, field}">
          <InputText v-model="data[field]" focused fluid />
        </template>
      </Column>
      <Column field="org_name_short" header="Сокращенное" sortable>
        <template #editor="{data, field}">
          <InputText v-model="data[field]" focused fluid />
        </template>
      </Column>
      <Column field="show" header="Отображать" dataType="boolean" sortable bodyStyle="text-align:center">
        <template #body="{data}">
          <Checkbox v-model="data.show" binary disabled />
        </template>
        <template #editor="{data, field}">
          <Checkbox v-model="data[field]" binary />
        </template>
      </Column>
    </DataTable>
    <template #footer>
      <Button label="Удалить" icon="pi pi-trash" severity="danger" variant="outlined" @click="() => {if (selectedRow) confirmDelete()}" />
      <Button label="Добавить" icon="pi pi-plus" @click="addOrg" />
    </template>
  </Dialog>
  <ConfirmDialog />
</template>

<style scoped lang="scss">
/* Edit/Organization */
:deep(.p-datatable-tbody > tr > td[data-p-cell-editing="true"]) {
  padding: 0;
  input { padding: 0 2px }
}
</style>
