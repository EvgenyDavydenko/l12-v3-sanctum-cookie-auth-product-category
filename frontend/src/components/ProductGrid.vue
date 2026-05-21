<!-- src/components/ProductGrid.vue -->
<script setup>
import { defineProps } from 'vue'
import useAuth from '@/composables/useAuth'

const props = defineProps({
  products: {
    type: Array,
    required: true
  }
})

const emit = defineEmits(['delete'])

const { user } = useAuth()
</script>

<template>
  <div class="row g-4">
    <div v-for="product in products" :key="product.id" class="col-xl-3 col-lg-4 col-sm-6">
      <div class="card h-100 shadow border-1 position-relative">


        <div class="card-body d-flex flex-column">
          <h5 class="card-title fw-bold text-truncate">
            {{ product.name }}
          </h5>

          <p class="card-text text-muted small flex-grow-1">
            {{ product.description }}
          </p>



            <div class="d-flex justify-content-end mb-2">
              <span class="badge bg-secondary">
                {{ product.category?.name || 'Без категории' }}
              </span>
            </div>

            <!-- Рейтинг и наличие -->
            <div class="d-flex justify-content-end gap-2">
              <span
                class="badge"
                :class="{
                  'bg-success': product.rating >= 4,
                  'bg-warning text-dark': product.rating >= 2 && product.rating < 4,
                  'bg-danger': product.rating < 2
                }"
              >
                ⭐ {{ Number(product.rating).toFixed(1) }}
              </span>

              <span
                class="badge"
                :class="product.in_stock ? 'bg-success' : 'bg-danger'"
              >
                {{ product.in_stock ? 'В наличии' : 'Нет в наличии' }}
              </span>
            </div>



          <!-- Цена и кнопка просмотра -->
          <div class="mt-3 pt-3 border-top d-flex justify-content-between align-items-center">
            <span class="fs-5 fw-bold text-primary">{{ product.price }} ₽</span>
            <router-link 
              :to="{ name: 'ProductShow', params: { id: product.id } }" 
              class="btn btn-outline-primary btn-sm"
            >
              Подробнее
            </router-link>
          </div>

          <!-- Кнопки администратора -->
          <div v-if="user" class="d-flex gap-2 mt-2">
            <router-link 
              :to="{ name: 'ProductEdit', params: { id: product.id } }"
              class="btn btn-outline-warning btn-sm flex-fill"
            >
              Редакт.
            </router-link>                
            <button 
              @click="emit('delete', product.id)" 
              class="btn btn-outline-danger btn-sm flex-fill"
            >
              Удалить
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>