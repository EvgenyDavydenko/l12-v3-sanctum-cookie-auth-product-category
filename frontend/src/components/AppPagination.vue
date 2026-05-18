<script setup>
defineProps({
  meta: {
    type: Object,
    required: true,
  },
})

const emit = defineEmits(['page-change'])

const handlePageClick = (link) => {
  if (!link.url || link.active) {
    return
  }
  emit('page-change', link.page)
}
</script>

<template>
  <div v-if="meta.last_page > 1">
    <nav aria-label="Навигация по страницам" class="mt-4">
      <ul class="pagination justify-content-center">
        <!-- Проходимся по готовым ссылкам от Laravel -->
        <li
          v-for="(link, index) in meta.links"
          :key="index"
          class="page-item"
          :class="{
            active: link.active,
            disabled: !link.url,
          }"
        >
          <button
            class="page-link"
            @click="handlePageClick(link)"
            :disabled="!link.url"
            v-html="link.label"
          ></button>
        </li>
      </ul>
    </nav>

    <div class="text-center text-muted small mt-2">
      Страница
      {{ meta.current_page }} из {{ meta.last_page }} (Всего товаров: {{ meta.total }})
    </div>
  </div>
</template>
