<script setup>
defineProps({
  priceFrom: {
    type: [String, Number],
    default: '',
  },
  priceTo: {
    type: [String, Number],
    default: '',
  },
})

const emit = defineEmits([
  'update:priceFrom',
  'update:priceTo',
])
</script>

<template>
  <div class="mb-4">
    <label class="form-label text-muted small">
      Цена
    </label>

    <div class="row g-2">
      <div class="col">
        <input
          type="number"
          min="0"
          class="form-control"
          placeholder="От"
          :value="priceFrom"
          @input="emit('update:priceFrom', $event.target.value)"
        >
      </div>

      <div class="col">
        <input
          type="number"
          min="0"
          class="form-control"
          placeholder="До"
          :value="priceTo"
          @input="emit('update:priceTo', $event.target.value)"
        >
      </div>
    </div>
  </div>
</template>