

function PostToGet(data) {
    let result = '?';
    Object.keys(data).forEach((key) => {
        result += key + '=' + data[key] + '&'
    })
    return result.slice(0, -1);
}
// let body = {
//     'name'         : 'Максим',
//     'surname'      : 'Сеавстьянов',
//     'patronymic'   : 'Александрович',
//     'phone_number' : '7 (912) 345-67-89',
//     'praepostor'   : '1',
//     'group_id'     : '1'
// }
// body = {
//     'name'         : 'ДОз'
// }
// let url = '?action=GetAll&entity=Groups&' + PostToGet(body).slice(1);
// let url = '?action=Create&entity=Students&' + PostToGet(body).slice(1);

export async function request(url, method = 'GET', body = false, formData = false) {
    let content = {}
    if (method !== 'GET') {
        if (!formData) {
            content = {
                method,
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(body)
            }
        }
        if (formData) {
            content = {
                method,
                headers: {},
                body: body
            }
        }
    }
    let result = await fetch('http://localhost:8000/api/' + url, content)
    let json = await result.json()
    return { json, response: result }
}

request(url)

