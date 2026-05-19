<script setup>
import { ref, reactive, onMounted, computed } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import axios from 'axios';
import useCategories from '@/composables/useCategories';
import useProduct from '@/composables/useProduct';
import formValidation from '@/utils/formValidation';

const route = useRoute();
const router = useRouter();
const { validate } = formValidation();
const {
  categories,
  fetchCategories,
  error: catErr,
  isLoading: isCatLoading
} = useCategories();
const {
  product,
  error: productErr,
  fetchProduct
} = useProduct();

// Определяем режим: создание или редактирование
const isEditMode = computed(() => !!route.params.id);
const pageTitle = computed(() => isEditMode.value 
  ? 'Редактирование товара'
  : 'Добавление товара'
);

// Состояние формы
const form = reactive({
  name: '',
  price: null,
  category_id: '',
  description: ''
});

const isLoading = ref(false);
const errorMessage = ref(null)
const validationErrors = ref({});
const successMessage = ref('');

onMounted(async () => {
  await fetchCategories();

  if (catErr.value) {
    errorMessage.value = `Не удалось загрузить категории: ${catErr.value}`;
  }

  if (isEditMode.value) {
    const productId = route.params.id;
    await fetchProduct(productId);

    if (product.value) {
      form.name = product.value.name;
      form.price = Number(product.value.price);
      form.category_id = Number(product.value.category?.id);
      form.description = product.value.description;
    } else if (productErr.value) {
      errorMessage.value = `Не удалось загрузить товар: ${productErr.value}`;
    }
  }
});

// Отправка формы
const submitForm = async () => {
  errorMessage.value = null;
  validationErrors.value = {};
  successMessage.value = '';

  const clientErrors = validate(form);  
  if (clientErrors) {
    validationErrors.value = clientErrors;
    return;
  }
  
  isLoading.value = true;
  try {
    let response;
    if (isEditMode.value) {
      response = await axios.patch(`/api/products/${route.params.id}`, form);
      successMessage.value = 'Товар успешно обновлен!';
    } else {
      response = await axios.post('/api/products', form);
      successMessage.value = 'Товар успешно создан!';
    }

    setTimeout(() => {
      router.push({
        name: 'ProductShow',
        params: { id: response.data.data?.id }
      });
    }, 2000);

  } catch (error) {
    if (error.response?.status === 422) {
      validationErrors.value = error.response.data.errors;
    } else {
      errorMessage.value = error.response?.data?.message || 'Произошла ошибка при сохранении.';
      console.error(error);
    }
  } finally {
    isLoading.value = false;
  }
};

const cancel = () => {
  router.back();
};
</script>

<template>
  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-8 col-lg-6">
        <div class="card shadow-sm">
          <div class="card-header bg-primary text-white">
            <h5 class="mb-2">{{ pageTitle }}</h5>
          </div>
          
          <div class="card-body">

            <!-- Блок ошибок -->
            <div v-if="errorMessage" class="alert alert-danger">
              {{ errorMessage }}
            </div>

            <!-- Сообщение об успехе -->
            <div v-if="successMessage" class="alert alert-success">
              {{ successMessage }}
            </div>

            <form @submit.prevent="submitForm">
              
              <!-- Название -->
              <div class="mb-3">
                <label for="name" class="form-label">Название товара <span class="text-danger">*</span></label>
                <input 
                  type="text" 
                  class="form-control" 
                  id="name" 
                  v-model="form.name"
                  :class="{ 'is-invalid': validationErrors.name }"
                  placeholder="Введите название"
                >
                <div v-if="validationErrors.name" class="invalid-feedback">
                  {{ validationErrors.name[0] }}
                </div>
              </div>

              <!-- Категория -->
              <div class="mb-3">
                <label for="category_id" class="form-label">Категория <span class="text-danger">*</span></label>
                <select 
                  class="form-select" 
                  id="category_id" 
                  v-model="form.category_id"
                  :class="{ 'is-invalid': validationErrors.category_id }"
                  :disabled="isLoading || isCatLoading" 
                >
                  <option value="" disabled>Выберите категорию</option>
                  <option v-for="cat in categories" :key="cat.id" :value="cat.id">
                    {{ cat.name }}
                  </option>
                </select>
                <div v-if="validationErrors.category_id" class="invalid-feedback">
                  {{ validationErrors.category_id[0] }}
                </div>
              </div>

              <!-- Цена -->
              <div class="mb-3">
                <label for="price" class="form-label">Цена (₽) <span class="text-danger">*</span></label>
                <input 
                  type="number" 
                  step="0.01"
                  class="form-control" 
                  id="price" 
                  v-model="form.price"
                  :class="{ 'is-invalid': validationErrors.price }"
                  placeholder="0.00"
                >
                <div v-if="validationErrors.price" class="invalid-feedback">
                  {{ validationErrors.price[0] }}
                </div>
              </div>

              <!-- Описание -->
              <div class="mb-3">
                <label for="description" class="form-label">Описание</label>
                <textarea 
                  class="form-control" 
                  id="description" 
                  v-model="form.description"
                  rows="4"
                  :class="{ 'is-invalid': validationErrors.description }"
                  placeholder="Описание товара..."
                ></textarea>
                <div v-if="validationErrors.description" class="invalid-feedback">
                  {{ validationErrors.description[0] }}
                </div>
              </div>

              <!-- Кнопки -->
              <div class="d-flex justify-content-between">
                <button 
                  type="button" 
                  class="btn btn-secondary" 
                  @click="cancel"
                  :disabled="isLoading"
                >
                  Отмена
                </button>
                <button 
                  type="submit" 
                  class="btn btn-success" 
                  :disabled="isLoading"
                >
                  <span v-if="isLoading" class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                  {{ isLoading ? 'Сохранение...' : 'Сохранить' }}
                </button>
              </div>

            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
