<script setup>
import { onMounted } from 'vue'
import useProducts from '@/composables/useProducts'
import useCategories from '@/composables/useCategories'
import AppPagination from '@/components/AppPagination.vue'
import CategoryFilter from '@/components/CategoryFilter.vue'
import useAuth from '@/composables/useAuth'

const { products, categoryId, isLoading, error, meta, fetchProducts, changePage, deleteProduct } = useProducts()
const { categories, fetchCategories, error: catErr, isLoading: isCatLoading } = useCategories()
const { user } = useAuth()

// Запрос данных при монтировании
onMounted(() => {
  fetchCategories()
  fetchProducts()
})
</script>

<template>
  <div class="container mt-4">
    <h1 class="mb-4 display-6 fw-bold">Список товаров</h1>

    <!-- Верхняя панель: Фильтр и Кнопка создания -->
    <div class="d-flex justify-content-between align-items-center mb-4">
      <!-- Фильтр категорий -->
      <div style="min-width: 400px; max-width: 600px; width: 100%;">
        <CategoryFilter
          v-model="categoryId"
          :categories="categories"
          :disabled="isCatLoading || catErr"
        />
      </div>

      <router-link 
        v-if="user" 
        :to="{ name: 'ProductCreate' }" 
        class="btn btn-success"
      >
        + Добавить товар
      </router-link>
    </div>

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

    <!-- Список товаров -->
    <div v-else-if="products && products.length" class="row g-4">
      <div v-for="product in products" :key="product.id" class="col-xl-3 col-lg-4 col-sm-6">
        <div class="card h-100 shadow border-1">
          <div class="badge bg-secondary position-absolute top-0 end-0 m-2">
            {{ product.category?.name }}
          </div>

          <div class="card-body d-flex flex-column">
            <h5 class="card-title fw-bold">
              {{ product.name }}
            </h5>

            <p class="card-text text-muted small flex-grow-1">
              {{ product.description }}
            </p>

            <!-- Верхняя часть -->
            <div class="mt-3 pt-3 border-top d-flex justify-content-between align-items-center">
              <span class="fs-5 fw-bold text-primary">{{ product.price }} ₽</span>
              <router-link 
                :to="{ name: 'ProductShow', params: { id: product.id } }" 
                class="btn btn-outline-primary btn-sm"
              >
                Подробнее
              </router-link>
            </div>

            <!-- Нижняя часть -->
            <div v-if="user" class="d-flex gap-2 mt-2">
              <router-link 
                :to="{ name: 'ProductEdit', params: { id: product.id } }"
                class="btn btn-outline-warning btn-sm flex-fill"
              >
                Редакт.
              </router-link>                
              <button 
                @click="deleteProduct(product.id)" 
                class="btn btn-outline-danger btn-sm flex-fill"
              >
                Удалить
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Если товаров нет -->
    <div v-else class="text-center py-5">
      <div class="alert alert-info d-inline-block px-5 py-4 shadow">
        <h4 class="alert-heading">Товары не найдены</h4>
        <p class="mb-0">Попробуйте изменить параметры поиска.</p>
      </div>
    </div>

    <!-- Пагинация -->
    <!-- prettier-ignore -->
    <AppPagination
      v-if="!isLoading && !error"
      :meta="meta"
      @page-change="changePage"
    />
  </div>
</template>
