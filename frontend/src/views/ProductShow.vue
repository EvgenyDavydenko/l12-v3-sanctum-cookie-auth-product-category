<script setup>
import { onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import useProduct from '@/composables/useProduct';

const route = useRoute();
const router = useRouter();

const { product, loading, error, fetchProduct } = useProduct();

onMounted(() => {
  fetchProduct(route.params.id);
});
</script>

<template>
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-lg-10">

        <!-- Кнопка "Назад" -->
        <button @click="router.push({ name: 'ProductList' })" class="btn btn-outline-secondary mb-4">
          &larr; К списку товаров
        </button>

        <!-- Загрузка -->
        <div v-if="loading" class="d-flex justify-content-center my-5">
          <div class="spinner-border text-primary" role="status">
            <span>Загрузка...</span>
          </div>
        </div>    

        <!-- Ошибка -->
        <div v-else-if="error" class="alert alert-danger" role="alert">
          {{ error }}
        </div>    

        <!-- Детали товара -->
        <div v-else-if="product" class="card mb-3">
          <div class="row g-0">
            <!-- Блок изображения -->
            <div class="col-md-5 d-flex align-items-center justify-content-center bg-light rounded-start" style="min-height: 300px;">
                <span class="text-muted">Изображение товара</span>
            </div>

            <div class="col-md-7">
              <div class="card-body p-4">

                <div class="d-flex justify-content-between align-items-start mb-2">
                  <h5 class="card-title fw-bold mb-0">{{ product.name }}</h5>
                  <!-- Бейдж категории, если есть -->
                  <span v-if="product.category?.name" class="badge bg-secondary ms-2">
                    {{ product.category.name }}
                  </span>
                </div>

                <p class="card-text text-muted mt-3 mb-4">
                  {{ product.description || 'Описание отсутствует.' }}
                </p>
                
                <hr class="text-muted opacity-25">
                
                <div class="row g-3">
                  <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center">
                      <span class="text-muted">Цена:</span>
                      <span class="fs-3 fw-bold text-primary">{{ product.price }} ₽</span>
                    </div>
                  </div>

                  <div class="col-6">
                    <small class="text-muted d-block">Дата создания</small>
                    <span class="fw-medium">{{ product.created_at }}</span>
                  </div>
                  
                  <div class="col-6">
                    <small class="text-muted d-block">Обновлено</small>
                    <span class="fw-medium">{{ product.updated_at }}</span>
                  </div>
                </div>

                <!-- Пример кнопки действия (Купить) -->
                <div class="mt-4 pt-2">
                   <button class="btn btn-primary w-100">Добавить в корзину</button>
                </div>
              </div>

            </div>
            
          </div>
        </div>
        
        <!-- Если товар не найден (пустой ответ) -->
        <div v-else class="alert alert-warning">
          Товар не найден.
        </div>
      </div>
    </div>
  </div>
</template>