import { createApp } from "vue";
import App from "./App.vue";
import router from "./router";
import "./style.css";
import PrimeVue from "primevue/config";
import ToastService from "primevue/toastservice";

import "primeicons/primeicons.css";
import Aura from "@primevue/themes/aura";
const app = createApp(App);

app.use(router);
app.use(PrimeVue, {
  theme: {
    preset: Aura,
  },
});
app.use(ToastService);

app.mount("#app");
