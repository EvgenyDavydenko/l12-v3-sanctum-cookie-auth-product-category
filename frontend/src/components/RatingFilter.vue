<script setup>
defineProps({
  modelValue: {
    type: [String, Number],
    default: '',
  },
})

const emit = defineEmits(['update:modelValue'])
</script>

<template>
  <div class="mb-3">
    <label class="form-label text-muted small">
      Минимальный рейтинг
    </label>

    <select
      class="form-select"
      :value="modelValue"
      @change="emit('update:modelValue', $event.target.value)"
    >
      <option value="">Любой рейтинг</option>
      <option value="1">⭐ 1+</option>
      <option value="2">⭐ 2+</option>
      <option value="3">⭐ 3+</option>
      <option value="4">⭐ 4+</option>
      <option value="4.5">⭐ 4.5+</option>
    </select>
  </div>
</template>