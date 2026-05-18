<template>
  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-6 text-center">
        <h1>404</h1>
        <p>Страница не найдена</p>
        <router-link :to="{ name: 'Home' }" class="btn btn-secondary">
          Вернуться на главную
        </router-link>
      </div>
    </div>
  </div>
</template>
