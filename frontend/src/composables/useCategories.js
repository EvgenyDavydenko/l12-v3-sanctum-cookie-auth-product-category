import { ref } from 'vue'
import axios from 'axios'

export default function useCategories() {
  const categories = ref([])
  const isLoading = ref(false)
  const error = ref(null)

  const fetchCategories = async () => {
    isLoading.value = true
    error.value = null

    try {
      const response = await axios.get('/api/categories')
      categories.value = response.data
    } catch (err) {
      error.value = err.response?.data?.message || 'Ошибка сети при загрузке категорий'
      console.error('Ошибка загрузки категорий', err)
    } finally {
      isLoading.value = false
    }
  }

  return {
    categories,
    isLoading,
    error,
    fetchCategories,
  }
}
