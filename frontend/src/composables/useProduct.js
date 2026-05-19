import { ref } from 'vue';
import axios from 'axios';

export default function useProduct() {
  const product = ref(null);
  const isLoading = ref(false);
  const error = ref(null);

  const fetchProduct = async (id) => {
    if (!id) return;

    isLoading.value = true;
    error.value = null;
    product.value = null;

    try {
      const response = await axios.get(`/api/products/${id}`);
      product.value = response.data.data || response.data;    
    } catch (err) {
      console.error(err);
      error.value = err.response?.data?.message || 'Ошибка загрузки';
    } finally {
      isLoading.value = false;
    }
  };

  return {
    product,
    isLoading,
    error,
    fetchProduct
  };
}