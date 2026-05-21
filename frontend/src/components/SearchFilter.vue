<script setup>
defineProps({
  modelValue: {
    type: String,
    default: ''
  }
})

const emit = defineEmits(['update:modelValue'])
</script>

<template>
  <div class="mb-4">
    <label class="form-label text-muted small">
      Поиск
    </label>

    <input
      type="text"
      class="form-control"
      placeholder="Введите название..."
      :value="modelValue"
      @input="emit('update:modelValue', $event.target.value)"
    />
  </div>
</template>