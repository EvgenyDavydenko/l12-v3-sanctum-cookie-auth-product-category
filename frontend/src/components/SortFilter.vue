<script setup>
defineProps({
  modelValue: {
    type: String,
    default: '',
  },
})

const emit = defineEmits(['update:modelValue'])
</script>

<template>
  <div class="mb-3">
    <label class="form-label text-muted small">
      Сортировка
    </label>

    <select
      class="form-select"
      :value="modelValue"
      @change="emit('update:modelValue', $event.target.value)"
    >
      <option value="">
        По умолчанию
      </option>

      <option value="price_asc">
        Цена ↑
      </option>

      <option value="price_desc">
        Цена ↓
      </option>

      <option value="rating_desc">
        Рейтинг ↓
      </option>

      <option value="newest">
        Сначала новые
      </option>
    </select>
  </div>
</template>