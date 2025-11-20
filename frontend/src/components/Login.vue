<script>
import axios from 'axios';

export default {
  data() {
    return {
      email: '',
      password: '',
      error: null,
      user: null,
      token: null
    };
  },
  methods: {
    async login() {
      this.error = null;

      try {
        const response = await axios.post("http://127.0.0.1:8000/api/login", {
          email: this.email,
          password: this.password
        });

        localStorage.setItem("token", response.data.access_token);

        // Обновляем данные для отображения
        this.user = response.data.user;
        this.token = response.data.access_token


        this.$emit('login-success', {
          user: response.data.user,
          token: response.data.token
        });
        alert('Вход успешен!');


        // this.$emit('login-success', response.data);

      } catch (err) {
        this.error = 'Неверный логин или пароль';
        console.error(err.response.data);
      }
    }
  }
};
</script>

<template>
  <div style="max-width: 400px; margin: 50px auto;">
    <h2>Вход</h2>
    <input v-model="email" placeholder="Email" />
    <input v-model="password" type="password" placeholder="Password" />
    <button @click="login">Вход</button>
    <p v-if="error" style="color: red;">{{ error }}</p>

    <div v-if="user">
      <h3>Пользователь:</h3>
      <pre>{{ user }}</pre>
      <p>Токен: {{ token }}</p>
    </div>
  </div>
</template>