export type SpravkaGetParams = {
    search?: string
    page?: string
    size?: string
    sort?: string
    desc?: string
    fav?: string
    orgs?: string
    t?: string
}

export type SpravkaState = {
    search: string
    page: number
    size: number
    sort_name: string
    desc: boolean
    favorite: boolean
    orgs: number[]
}

export type SpravkaData = {
    persons: Person[]
    pages: Page[]
    orgs: Organization[]
    user_name: string
    user_roles: number[]
}

export type Person = {
    person_id: number
    f: string
    i: string
    o: string
    favorite: boolean
    editable: boolean
    show?: boolean
    orgs: PersonOrg[]
    phones: PersonPhone[]
    emails: PersonEmail[]
}

export type PersonOrg = {
    person_org_id: number
    org_id: number
    org: Organization
    otd_id: number
    otd: Otdel
    post: string
    person_id: number
}

export type Organization = {
    org_id: number
    org_name: string
    org_name_short?: string
    show?: boolean
}

export type Otdel = {
    otd_id: number
    otd_name: string
    otd_name_short: string
    show?: boolean
    org_id: number
}

export type PersonPhone = {
    phone_id: number
    phone_type: number
    number: string
    location_id: number
    location: PhoneLocation
    location_plus: string
    person_id: number
    masked?: boolean
}

export type PhoneLocation = {
    location_id: number
    location_name: string
}

export type PersonEmail = {
    email_id: number
    email: string
    person_id: number
}

export type Page = {
    id: number
    link: string
    label: string
    active?: boolean
}

export type Message = {
    head: string
    body: string
}

// export let sort_list = [{val:'fam',text:'Фамилия'}, {val:'nam',text:'Имя'}, {val:'org',text:'Предприятие'},]
export let sort_list = [{val:'fam',text:'Фамилия'}, {val:'nam',text:'Имя'},]
export let size_list = [{val:6,text:'6'}, {val:12,text:'12'}, {val:25,text:'25'}, {val:50,text:'50'}, {val:100,text:'100'},]
