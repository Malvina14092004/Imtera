<template>
  <div>
    <Login v-if="page === 'login'" @login-success="onLoginSuccess" />
    <Page v-if="page === 'page'" :user="user"  :token="token"
    />
  </div>
</template>

<script>
import Login from './components/Login.vue';
import Page from './components/Page.vue';

export default {
  data() {
    return {
      page: 'login',
      user: null,
      token: null

    }
  },
  methods: {
    onLoginSuccess(data) {
      this.user = data.user;
      this.token = data.token;

      this.page = 'page';   // переключаем компонент
    }
  },
    components: { Login, Page }
};
</script>
