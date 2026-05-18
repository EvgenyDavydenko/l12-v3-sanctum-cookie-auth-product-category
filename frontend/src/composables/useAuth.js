import { ref } from 'vue'
import axios from 'axios'

// Глобальное состояние (синглтон)
const user = ref(null)
const isLoading = ref(false)
const isInitialized = ref(false)
const errorMessage = ref(null)
const validationErrors = ref({})

export default function useAuth() {
  const fetchUser = async () => {
    if (isLoading.value || isInitialized.value) return

    isLoading.value = true
    try {
      const response = await axios.get('/api/user')
      user.value = response.data
    } catch (e) {
      user.value = null
      console.log('fetchUser error: ', e.message)
    } finally {
      isLoading.value = false
      isInitialized.value = true
    }
  }

  const login = async (email, password) => {
    isLoading.value = true
    errorMessage.value = null
    validationErrors.value = {}

    try {
      await axios.get('/sanctum/csrf-cookie')
      await axios.post('/api/login', { email, password })

      isInitialized.value = false
      await fetchUser()

      return true
    } catch (e) {
      if (e.response?.status === 422) {
        // Ошибки валидации
        validationErrors.value = e.response.data.errors || {}
        errorMessage.value = 'Исправьте ошибки в форме'
      } else if (e.response?.status === 401) {
        errorMessage.value = 'Неверный email или пароль'
      } else {
        // Сетевая ошибка или другие проблемы
        errorMessage.value = e.message || 'Ошибка входа'
      }
      return false
    } finally {
      isLoading.value = false
    }
  }

  const logout = async () => {
    try {
      await axios.post('/api/logout')
    } catch (e) {
      console.error('Logout error: ', e.message)
    } finally {
      user.value = null
      isInitialized.value = true
    }
  }

  return {
    user,
    isLoading,
    isInitialized,
    errorMessage,
    validationErrors,
    fetchUser,
    login,
    logout,
  }
}
