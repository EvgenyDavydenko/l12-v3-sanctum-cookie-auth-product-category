<script setup>
import { ref, onMounted, watch } from 'vue'
import useProducts from '@/composables/useProducts'
import useCategories from '@/composables/useCategories'
import AppPagination from '@/components/AppPagination.vue'
import ProductSidebar from '@/components/ProductSidebar.vue'
import ProductGrid from '@/components/ProductGrid.vue'
import CategoryFilter from '@/components/CategoryFilter.vue'
import SearchFilter from '@/components/SearchFilter.vue'
import PriceFilter from '@/components/PriceFilter.vue'
import RatingFilter from '@/components/RatingFilter.vue'
import StockFilter from '@/components/StockFilter.vue'
import SortFilter from '@/components/SortFilter.vue'
import useAuth from '@/composables/useAuth'

const { products, isLoading, error, meta, fetchProducts, deleteProduct } = useProducts()
const { categories, fetchCategories, error: catErr, isLoading: isCatLoading } = useCategories()
const { user } = useAuth()

const categoryId = ref('')
const searchQuery = ref('')
const currentPage = ref(1)
const priceFrom = ref('')
const priceTo = ref('')
const inStock = ref('')
const ratingFrom = ref('')
const sort = ref('')

const loadProducts = () => {
  fetchProducts({
    page: currentPage.value,
    categoryId: categoryId.value,
    searchQuery: searchQuery.value,
    priceFrom: priceFrom.value,
    priceTo: priceTo.value,
    inStock: inStock.value,
    ratingFrom: ratingFrom.value,
    sort: sort.value,
  })
}

const handlePageChange = (page) => {
  currentPage.value = page
  loadProducts()

  window.scrollTo({
    top: 0,
    behavior: 'smooth',
  })
}

const handleDelete = async (id) => {
  if (!confirm('Удалить товар?')) {
    return
  }
  try {
    await deleteProduct(id)
    loadProducts()
  } catch (err) {
    console.error(err)
  }
}

watch([categoryId, searchQuery, priceFrom, priceTo, inStock, ratingFrom, sort], () => {
  currentPage.value = 1
  loadProducts()
})

// Запрос данных при монтировании
onMounted(() => {
  fetchCategories()
  loadProducts()
})
</script>

<template>
  <div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h1 class="display-6 fw-bold m-0">Список товаров</h1>

      <router-link 
        v-if="user" 
        :to="{ name: 'ProductCreate' }" 
        class="btn btn-success"
      >
        + Добавить товар
      </router-link>
    </div>

    <div class="row g-4">
      <!-- ЛЕВАЯ КОЛОНКА: Сайдбар с фильтрами -->
      <aside class="col-lg-3 col-md-4">
        <ProductSidebar>
          <CategoryFilter
            v-model="categoryId"
            :categories="categories"
            :isDisabled="isCatLoading || catErr"
          />
          <SearchFilter v-model="searchQuery" />
          <PriceFilter
            v-model:price-from="priceFrom"
            v-model:price-to="priceTo"
          />
          <RatingFilter v-model="ratingFrom" />
          <StockFilter v-model="inStock" />
          <SortFilter v-model="sort" />
      </ProductSidebar>
      </aside>

      <!-- ПРАВАЯ КОЛОНКА: Список товаров -->
      <main class="col-lg-9 col-md-8">
        <!-- Индикатор загрузки -->
        <div v-if="isLoading" class="text-center py-5">
          <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Загрузка...</span>
          </div>
          <p class="mt-2 text-muted">Загружаем товары...</p>
        </div>
    
        <!-- Сообщение об ошибке -->
        <div v-else-if="error" class="alert alert-danger shadow" role="alert">
          <p>{{ error }}</p>
        </div>
    
        <!-- Сетка товаров -->
        <ProductGrid 
          v-else-if="products && products.length"
          :products="products"
          @delete="handleDelete"
        />
    
        <!-- Если товаров нет -->
        <div v-else class="text-center py-5">
          <div class="alert alert-info d-inline-block px-5 py-4 shadow">
            <h4 class="alert-heading">Товары не найдены</h4>
            <p class="mb-0">Попробуйте изменить параметры поиска.</p>
          </div>
        </div>
    
        <!-- Пагинация -->
        <AppPagination
          v-if="!isLoading && !error"
          :meta="meta"
          @page-change="handlePageChange"
        />
      </main>
    </div>
  </div>
</template>
