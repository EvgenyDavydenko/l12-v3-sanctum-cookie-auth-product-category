<script setup>
import { useRouter } from 'vue-router'
import useAuth from '@/composables/useAuth'

const router = useRouter()
const { user, logout } = useAuth()

const handleLogout = async () => {
  await logout()
  router.push({ name: 'Login' })
}
</script>

<template>
  <div class="mt-4 px-4">
    <nav class="navbar bg-dark rounded">
      <div class="container">
        <!-- Левая часть навигации -->
        <div class="d-flex">
          <router-link :to="{ name: 'Home' }" class="nav-link text-light me-4 link-warning">
            Домой
          </router-link>
          <router-link v-if="!user" :to="{ name: 'Login' }" class="nav-link text-light link-warning">
            Вход
          </router-link>
        </div>

        <!-- Правая часть навигации -->
        <div v-if="user" class="d-flex align-items-center">
          <router-link :to="{ name: 'Profile' }" class="nav-link text-light me-4 link-warning">
            {{ user.name }}
          </router-link>
          <button @click="handleLogout" class="btn btn-outline-light btn-sm">Выйти</button>
        </div>
      </div>
    </nav>
  </div>
</template>
