import Vue from "vue";
import Router from "vue-router";

Vue.use(Router);

let LoginIndex = () => import ('@auth/pages/Login/LoginPage.vue');
let RegistrationIndex = () => import ('@auth/pages/Registration/RegistrationPage.vue');
let ResetPasswordIndex = () => import ('@auth/pages/ResetPassword/Index.vue');
let ResetPasswordRecovery = () => import ('@auth/pages/ResetPassword/Recovery.vue');


const router = new Router({
    mode: "history",
    routes: [
        {
            name: "login-page",
            path: "/auth/login",
            component: LoginIndex,
        },
        {
            name: "registration-page",
            path: "/auth/new",
            component: RegistrationIndex,
        },
        {
            name: "registration-page",
            path: "/auth/registration",
            component: LoginIndex,
        },
        {
            name: "password-forgot",
            path: "/auth/password/forgot",
            component: ResetPasswordIndex,
        },
        {
            name: "password-reset",
            path: "/auth/password/reset",
            component: ResetPasswordRecovery
        },
    ]
});

const DEFAULT_TITLE = import.meta.env.VUE_APP_TITLE || "";

router.afterEach(to => {
    Vue.nextTick(() => {
        let TITLE_PREFIX = '';
        if (DEFAULT_TITLE) {
            TITLE_PREFIX = ' - ';
        }
        if (to.meta.title) {
            document.title = to.meta.title + TITLE_PREFIX + DEFAULT_TITLE;
        } else {
            document.title = DEFAULT_TITLE;
        }
    });
});

export default router;
