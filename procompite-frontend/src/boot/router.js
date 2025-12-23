import { boot } from 'quasar/app'

export default boot(({ router }) => {
  router.beforeEach(async (to, from, next) => {
    try {
      // Your guard logic here
      next()
    } catch (error) {
      console.error('Router guard error:', error)
      next('/login')
    }
  })
})
