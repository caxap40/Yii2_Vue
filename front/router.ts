import {createRouter, createWebHistory, Router, RouteRecordRaw} from 'vue-router'
import SpravkaLayout from '@/components/Spravka/Layout.vue'
import MainPersons from '@/components/Spravka/MainPage.vue'
import EditPerson from '@/components/Spravka/Edit/Person.vue'
// import UnderConstruct from '@/components/UnderConstruction.vue'
import NotFound from '@/components/NotFound.vue'

const routes: RouteRecordRaw[] = [
    {
        path: '/',
        redirect: '/spravka/persons',
    },
    {
        path: '/spravka',
        component: SpravkaLayout,
        children: [
            {
                path: '',
                redirect: '/spravka/persons',
            },
            {
                path: 'person/:id',
                component: EditPerson,
                props: route => ({id: route.params.id}),
                meta: {
                    title: 'Редактирование карточки сотрудника',
                },
            },
            {
                path: 'persons',
                component: MainPersons,
                props: route => ({get_params: route.query}),
                meta: {
                    title: 'Справочная информация по персоналу группы предприятий',
                },
            },
            /*{
                path: 'departments',
                component: UnderConstruct,
                props: route => ({get_params: route.query}),
                meta: {
                    title: 'Ресурс находится в разработке',
                },
            },*/
        ]
    },
    {
        path: '/:pathMatch(.*)*',
        component: NotFound,
        props: route => ({path: route.fullPath}),
        meta: {
            title: 'Страница не найдена!',
            description: 'Обращение к несуществующему ресурсу',
        },
    },
]

export const router:Router = createRouter({
    history: createWebHistory(),
    routes: routes,
})
