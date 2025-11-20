<template>
  <div class="page-container">
    <div class="layout">
      <aside class="sidebar">
        <header class="page-header">
          <img src="@/assets/img/лого.png" class="logo" />
          <h2 class="account">Название аккаунта</h2>
          <p class="account-name">{{ user.name }}</p>
        </header>

        <div class="sidebar-card">
          <img src="@/assets/img/Vector.png" class="vector" />
          <h3 class="sidebar-title">Отзывы</h3>
        </div>

        <div class="sub-nav">
          <button
              :class="{ active: activeSection === 'reviews' }"
              @click="activeSection = 'reviews'"
          >Отзывы</button>

          <button
              :class="{ active: activeSection === 'settings' }"
              @click="activeSection = 'settings'"
          >Настройка</button>
        </div>

        <div v-if="activeSection === ''" class="empty">
          Выберите подраздел слева.
        </div>
      </aside>

      <div class="content">
        <div v-if="activeSection === 'settings'" class="subsection">
          <h4>Подключить Яндекс</h4>

          <p class="hint">
            Укажите ссылку на Яндекс, пример:<br>
            <a target="_blank"
               href="https://yandex.ru/maps/org/samoye_populyarnoye_kafe_tsentr/1010501395/reviews/?ll=49.680680%2C58.602888&z=16"
            >
              https://yandex.ru/maps/org/.../reviews/
            </a>
          </p>

          <input type="text" v-model="yandexLink"
                 placeholder="https://yandex.ru/maps/org/samoye_populyarnoye_kafe_tsentr/1010501395/reviews/?ll=49.680680%2C58.602888&z=16"
                 class="input" />

          <button class="save-btn" @click="saveYandexLink">
            Сохранить
          </button>
        </div>

        <div v-if="activeSection === 'reviews'" class="subsection">
          <div class = 'karta'>
            <img src="@/assets/img/Vector1.png" class="vector1" />
            <h4>Яндекс карты</h4>
          </div>

          <div v-for="(review, index) in reviews" :key="index" class="review-item">
            <div class="review-header">
              <span class="review-date">{{ review.date }}</span>
              <div class="review-stars">
                <img
                    v-for="n in review.returnNum"
                    :key="n"
                    src="@/assets/img/image%2078.png"
                    class="star"
                    alt="star"
                />
              </div>
            </div>

            <p class="review-author">{{ review.author }}</p>
            <p class="review-text">{{ review.text}}</p>
          </div>

              <div v-if="reviews.length === 0" class="no-reviews">
                Отзывов пока нет.
              </div>
        </div>
        <div v-if="activeSection === 'reviews'" class="subsection">
            <div  class="rating-card">
              <div class="rating-header">
                <p class="rating-value">{{ companyRating.rating }}</p>
                <div class="rating-stars">
                  <img
                      v-for="n in this.roundedRating"
                      :key="n"
                      src="@/assets/img/image%2078.png"
                      class="starComp"
                      alt="starComp"
                  />
                </div>
              </div>

              <div class="linea"></div>

              <p class="rating-value"> Всего {{ companyRating.rating_count }}</p>

            </div>
        </div>

      </div>

    </div>
  </div>
</template>

<script>
import axios from 'axios';
export default {
  props: {
    user: Object
  },
  name: 'Page',

  data() {
    return {
      activeSection: "",
      reviews: [],
      companyRating: [],
      yandexLink: "",
      roundedRating: null
    };
  },
  methods: {
    async saveYandexLink() {
      if (!this.yandexLink) {
        alert('Вставьте ссылку на отзывы!');
        return;
      }
      try {
        const response = await axios.post('http://127.0.0.1:8000/api/yandex', {
          url: this.yandexLink
        });

        this.reviews = response.data.reviews || [];
        this.companyRating = response.data.company_rating || [];

        if ( this.companyRating.rating){
          const match = this.companyRating.rating.match(/(\d+,\d+|\d+)/);
          const ratingNumber = parseFloat(match[0].replace(',', '.'));
          this.roundedRating = Math.round(ratingNumber);
        } else  {
          this.roundedRating = null
        }

        this.reviews.forEach(review => {
          const match = review.rating.match(/\d+/);
          const number = match ? Number(match[0]) : 0;
          review.returnNum = number;
        });

        this.activeSection = 'reviews';
      } catch (error) {
        console.error(error);
        alert('Ошибка. Проверьте ссылку или сервер.');
      }
    }
  }
}
</script>
