<script setup>
defineProps({
  modelValue: {
    type: String,
    default: '',
  },
  categories: {
    type: Array,
    required: true,
  },
  isDisabled: {
    type: Boolean,
    default: false,
  },
})

const emit = defineEmits(['update:modelValue'])
</script>

<template>
  <div class="mb-3">
    <label class="form-label text-muted small">
      Категория
    </label>

    <select
      :value="modelValue"
      :disabled="isDisabled"
      @change="emit('update:modelValue', $event.target.value)"
      class="form-select"
    >
      <option value="">Все категории</option>
      <option v-for="category in categories" :key="category.id" :value="category.id">
        {{ category.name }}
      </option>
    </select>
  </div>
</template>
