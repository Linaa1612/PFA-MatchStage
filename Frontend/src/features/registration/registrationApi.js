import api from '../../api.js'

export async function registerUser(payload) {
  const response = await api.post('/auth/register', payload)
  return response.data
}

export async function verifyRegistrationCode(payload) {
  const response = await api.post('/auth/verify-code', payload)
  return response.data
}
