import { createRouter, createWebHistory } from "vue-router";
import axios from "axios";

const routes = [
    {
        path: "/signup",
        name: "Signup",
        component: () => import("./pages/Signup.vue"),
        meta: { guest: true },
    },
    {
        path: "/login",
        name: "Login",
        component: () => import("./pages/Login.vue"),
        meta: { guest: true },
    },
    {
        path: "/forgot-password",
        name: "ForgotPassword",
        component: () => import("./pages/ForgotPassword.vue"),
        meta: { guest: true },
    },
    {
        path: "/reset-password/:token",
        name: "ResetPassword",
        component: () => import("./pages/ResetPassword.vue"),
        meta: { guest: true },
    },
    {
        path: "/verify-email/:token",
        name: "VerifyEmail",
        component: () => import("./pages/VerifyEmail.vue"),
    },
    {
        path: "/dashboard",
        name: "Dashboard",
        component: () => import("./pages/Dashboard.vue"),
        meta: { auth: true },
    },
    {
        path: "/",
        redirect: "/login",
    },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

router.beforeEach(async (to, from, next) => {
    let isAuth = false;

    try {
        const response = await axios.get("/api/user");
        isAuth = !!response.data.user;
    } catch (error) {
        isAuth = false;
    }

    if (to.meta.auth && !isAuth) {
        next("/login"); 
    } else if (to.meta.guest && isAuth) {
        next("/dashboard");
    } else {
        next();
    }
});

export default router;
