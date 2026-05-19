import { createRouter, createWebHistory } from 'vue-router'
import NotFoundPage from '@/views/NotFoundPage.vue'
import ProductList from '@/views/ProductList.vue'
import ProductShow from '@/views/ProductShow.vue'
import ProductCreateEdit from '@/views/ProductCreateEdit.vue'
import LoginPage from '@/views/LoginPage.vue'
import ProfilePage from '@/views/ProfilePage.vue'
import useAuth from '@/composables/useAuth'

const { isInitialized, user, fetchUser } = useAuth()

const routes = [
  {
    path: '/',
    redirect: { name: 'ProductList' },
    name: 'Home',
  },
  {
    path: '/products',
    component: ProductList,
    name: 'ProductList',
  },
  { 
    path: '/products/:id', 
    component: ProductShow, 
    name: 'ProductShow',
    props: true
  },
  {
    path: '/products/create',
    component: ProductCreateEdit,
    name: 'ProductCreate',
    meta: { requiresAuth: true }
  },
  {
    path: '/products/:id/edit',
    component: ProductCreateEdit,
    name: 'ProductEdit',
    meta: { requiresAuth: true },
    props: true
  },
  {
    path: '/login',
    component: LoginPage,
    name: 'Login',
    meta: { requiresGuest: true }
  },
  {
    path: '/profile',
    component: ProfilePage,
    name: 'Profile',
    meta: { requiresAuth: true }
  },
  {
    path: '/:pathMatch(.*)*',
    name: 'NotFound',
    component: NotFoundPage
  }
]

const router = createRouter({
  history: createWebHistory(),
  routes,
})

// Перед каждым переходом выполняем проверку доступа к маршруту
// и при несоответствии условий выполняем перенаправление
router.beforeEach(async (to) => {
  if (!isInitialized.value) {
    await fetchUser()
  }
  console.log('В роутере user:', user.value)

  // Если маршрут требует авторизации,
  // а пользователь не вошел - отправляем на логин
  if (to.meta.requiresAuth && !user.value) {
    return { name: 'Login' }
  }

  // Если страница только для гостей,
  // а пользователь уже вошел в систему - отправляем в профиль
  if (to.meta.requiresGuest && user.value) {
    return { name: 'Profile' }
  }

  return true
})

export default router
