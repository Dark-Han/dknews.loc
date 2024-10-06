require("./bootstrap");
window.Vue = require("vue");

import Vuetify from "vuetify";
import "vuetify/dist/vuetify.min.css";
import "@mdi/font/css/materialdesignicons.css";
import VueRouter from "vue-router";
import VueCookies from 'vue-cookies'

import {handleTokenFromLocalStorage,unAuthorizedApiResponseGlobalHandler} from './services/Auth'

Vue.use(VueCookies);
Vue.use(Vuetify);
Vue.use(VueRouter);

const router = new VueRouter({
  mode: "history",
  routes: [
      {
          path:"/login",
          component:require("./components/admin/LoginComponent.vue").default
      },
      {
          path:"/register",
          component:require("./components/admin/RegisterComponent.vue").default
      },
      {
          path:"/admin",
          component:require("./components/admin/LayoutComponent.vue").default,
          children:[
              {
                  path: "categories",
                  component: require("./components/admin/CategoryComponent.vue").default,
              },
              {
                  path: "news",
                  component: require("./components/admin/NewsComponent.vue").default,
              },
              {
                  path: "links",
                  component: require("./components/admin/LinkComponent.vue").default,
              },
              {
                  path: "newspapers",
                  component: require("./components/admin/NewspaperComponent.vue").default,
              },
              {
                  path: "journals",
                  component: require("./components/admin/JournalComponent.vue").default,
              },
              {
                  path: "banners_web",
                  component: require("./components/admin/BannerWebComponent.vue").default,
              },
              {
                  path: "medias",
                  component: require("./components/admin/MediaComponent.vue").default,
              },
              {
                  path:"site-info",
                  component:require("./components/admin/SiteInfoComponent.vue").default,
              },
              {
                  path:"authors",
                  component:require("./components/admin/AuthorComponent.vue").default,
              }
          ]
      }
  ]
});

Vue.component(
  "layout-component",
  require("./components/admin/LayoutComponent.vue").default
);

Vue.component(
    "login-component",
    require("./components/admin/LoginComponent.vue").default
);

Vue.component(
    "register-component",
    require("./components/admin/RegisterComponent.vue").default
);


handleTokenFromLocalStorage(router);
unAuthorizedApiResponseGlobalHandler(router);


const app = new Vue({
  el: "#adminPanel",
  vuetify: new Vuetify(),
  router,
});
