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
      Наличие
    </label>

    <select
      class="form-select"
      :value="modelValue"
      @change="emit('update:modelValue', $event.target.value)"
    >
      <option value="">
        Все товары
      </option>

      <option value="1">
        Только в наличии
      </option>

      <option value="0">
        Нет на складе
      </option>
    </select>
  </div>
</template>