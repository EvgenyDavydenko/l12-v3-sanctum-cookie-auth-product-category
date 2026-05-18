import { ref } from 'vue'
import axios from 'axios'

export default function useProducts() {
  const products = ref([])
  const isLoading = ref(false)
  const error = ref(null)

  // Пагинация
  const meta = ref({
    current_page: 1,
    last_page: 1,
    total: 0,
    per_page: 8,
    links: [],
  })

  const fetchProducts = async (page = 1) => {
    isLoading.value = true
    error.value = null

    try {
      const response = await axios.get('/api/products', {
        params: { page: page },
      })
      products.value = response.data.data
      meta.value = response.data.meta
    } catch (err) {
      error.value = err.response?.data?.message || err.message
      console.error(err.message)
    } finally {
      isLoading.value = false
    }
  }

  const changePage = (page) => {
    if (page >= 1 && page <= meta.value.last_page && page !== meta.value.current_page) {
      fetchProducts(page)
      window.scrollTo({
        top: 0,
        behavior: 'smooth',
      })
    }
  }

  return {
    products,
    isLoading,
    error,
    meta,
    fetchProducts,
    changePage,
  }
}
