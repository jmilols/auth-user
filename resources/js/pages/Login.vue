<template>
    <AuthLayout>
        <h2 class="text-2xl font-bold mb-6 text-center">Login</h2>

        <div v-if="msg" class="mb-4 p-3 rounded bg-red-100 text-red-700">
            {{ msg }}
        </div>

        <form @submit.prevent="submitForm">
            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Email</label>
                <input
                    v-model="form.email"
                    type="email"
                    class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                    required
                />
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium mb-2">Password</label>
                <input
                    v-model="form.password"
                    type="password"
                    class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                    required
                />
            </div>

            <button
                type="submit"
                class="w-full bg-blue-500 text-white py-2 rounded hover:bg-blue-600"
                :disabled="loading"
            >
                {{ loading ? "Logging in..." : "Login" }}
            </button>
        </form>

        <div class="mt-4 text-center text-sm">
            <router-link
                to="/forgot-password"
                class="text-blue-500 hover:underline"
            >
                Forgot password?
            </router-link>
        </div>

        <p class="mt-4 text-center text-sm">
            Don't have an account?
            <router-link to="/signup" class="text-blue-500 hover:underline"
                >Sign up</router-link
            >
        </p>
    </AuthLayout>
</template>

<script>
import AuthLayout from "../layouts/AuthLayout.vue";

export default {
    name: "Login",
    components: {
        AuthLayout,
    },
    data() {
        return {
            form: {
                email: "",
                password: "",
            },
            msg: "", 
            loading: false, 
        };
    },
    methods: {
        async submitForm() {
            this.loading = true;
            this.msg = "";

            try {
                await axios.get("/sanctum/csrf-cookie");

                await axios.post("/api/login", this.form);

                this.$router.push("/dashboard");
            } catch (error) {
                this.msg = error.response?.data?.message || "Login failed";
            } finally {
                this.loading = false;
            }
        },
    },
};
</script>
