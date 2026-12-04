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