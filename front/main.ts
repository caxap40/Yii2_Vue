import '@/base.css'
import { createApp } from 'vue'
import App from '@/App.vue'
import VueCookies from 'vue-cookies'
import { router } from '@/router'
import PrimeVue from 'primevue/config'
import { ru } from 'primelocale/js/ru.js'
import ConfirmationService from 'primevue/confirmationservice'
import ToastService from 'primevue/toastservice'
// import Aura from '@primeuix/themes/aura'
import 'primeicons/primeicons.css'

createApp(App)
    .use(router)
    .use(VueCookies)
    .use(PrimeVue, {
        /*theme: {
            preset: Aura,
          },*/
        locale: ru
    })
    .use(ConfirmationService)
    .use(ToastService)
    .provide('title_const', 'ООО "Ресурс"')
    .mount('#app')
