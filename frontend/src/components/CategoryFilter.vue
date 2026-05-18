<script setup>
defineProps({
  modelValue: {
    type: [String, Number],
    default: '',
  },
  categories: {
    type: Array,
    required: true,
  },
  disabled: {
    type: Boolean,
    default: false,
  },
})

defineEmits(['update:modelValue'])
</script>

<template>
  <div class="row mb-4">
    <div class="col-md-4">
      <label for="categoryFilter" class="form-label">Фильтр по категории:</label>
      <select
        id="categoryFilter"
        :value="modelValue"
        @change="$emit('update:modelValue', $event.target.value)"
        class="form-select"
        :disabled="disabled"
      >
        <option value="">Все категории</option>
        <option v-for="category in categories" :key="category.id" :value="category.id">
          {{ category.name }}
        </option>
      </select>
    </div>
  </div>
</template>
