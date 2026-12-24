import api from '../../api.js'

export async function loginUser(identifier, password) {
  const response = await api.post('/login_check', {
    username: identifier,
    password,
  })

  return response.data
}
