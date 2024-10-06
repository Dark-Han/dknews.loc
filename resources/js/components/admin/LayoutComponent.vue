<template>
    <v-app id="inspire">
      <v-overlay
              :value="overlay"
              z-index="1000"
      >
        <v-progress-circular
                indeterminate
                :width="7"
                size="100"
        ></v-progress-circular>
      </v-overlay>

      <v-navigation-drawer v-model="drawer" app clipped class>
        <v-list dense>
          <v-list-item to="/admin/categories">
            <v-list-item-content>Категории</v-list-item-content>
          </v-list-item>
          <v-list-item to="/admin/news">
            <v-list-item-content>Новости</v-list-item-content>
          </v-list-item>
            <v-list-item to="/admin/links">
                <v-list-item-content>Ссылки</v-list-item-content>
            </v-list-item>
            <v-list-item to="/admin/newspapers">
                <v-list-item-content>Газеты</v-list-item-content>
            </v-list-item>
            <v-list-item to="/admin/journals">
                <v-list-item-content>Журналы</v-list-item-content>
            </v-list-item>
            <v-list-item to="/admin/banners_web">
                <v-list-item-content>Баннеры (веб)</v-list-item-content>
            </v-list-item>
            <v-list-item to="/admin/medias">
                <v-list-item-content>Медиа</v-list-item-content>
            </v-list-item>
          <v-list-item to="/admin/site-info">
            <v-list-item-content>О сайте</v-list-item-content>
          </v-list-item>
            <v-list-item to="/admin/authors">
                <v-list-item-content>Авторы</v-list-item-content>
            </v-list-item>
        </v-list>
      </v-navigation-drawer>

      <v-app-bar app clipped-left>
        <v-app-bar-nav-icon @click.stop="drawer = !drawer"></v-app-bar-nav-icon>
        <v-toolbar-title>Админ панель</v-toolbar-title>
        <v-spacer></v-spacer>
        <v-btn
                depressed
                color="error"
                @click="logout"
        >
          выход
        </v-btn>
      </v-app-bar>

      <v-main>
        <router-view></router-view>
      </v-main>
    </v-app>
</template>

<script>
export default {
  mounted() {},
  data: () => ({
    drawer: null,
    overlay:false
  }),

  created() {},

  methods:{
    logout(){
      this.overlay=true;
      axios.post('/api/v1/logout').then(res=>{
        localStorage.removeItem('authToken');

        this.overlay=false;
        this.$router.push('/login');
      }).catch(err=>{
        this.overlay=false;
        console.log(err);
      });
    }
  }
};
</script>
