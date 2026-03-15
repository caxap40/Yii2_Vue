import {Person, Organization, Otdel, PhoneLocation} from '@/components/Spravka/SpravkaTypes.ts'

export type EditPersonData = {
    person: Person
    org_list: Organization[]
    otd_list: Otdel[]
    loc_list: PhoneLocation[]
    user_roles: number[]
}
