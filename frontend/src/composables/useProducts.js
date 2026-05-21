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

  const fetchProducts = async ({
      page = 1,
      categoryId = '',
      searchQuery = '',
      priceFrom = '',
      priceTo = '',
      inStock = '',
      ratingFrom = '',
      sort = '',
    } = {}) => {
    isLoading.value = true
    error.value = null

    try {
      const params = { page }
      if (categoryId !== '') {
        params.category_id = categoryId
      }
      if (searchQuery.trim()) {
        params.q = searchQuery
      }
      if (priceFrom !== '') {
        params.price_from = priceFrom
      }
      if (priceTo !== '') {
        params.price_to = priceTo
      }
      if (inStock !== '') {
        params.in_stock = inStock
      }
      if (ratingFrom !== '') {
        params.rating_from = ratingFrom
      }
      if (sort !== '') {
        params.sort = sort
      }

      const response = await axios.get('/api/products', { params })

      products.value = response.data.data
      meta.value = response.data.meta
    } catch (err) {
      error.value = err.response?.data?.message || err.message
      console.error(err.message)
    } finally {
      isLoading.value = false
    }
  }

  const deleteProduct = async (id) => {
    await axios.delete(`/api/products/${id}`);      
  };

  return {
    products,
    isLoading,
    error,
    meta,
    fetchProducts,
    deleteProduct,
  }
}
