<template>
    <AuthLayout>
        <h2 class="text-2xl font-bold mb-6 text-center">Sign Up</h2>

        <div
            v-if="msg"
            class="mb-4 p-3 rounded"
            :class="
                msgType === 'success'
                    ? 'bg-green-100 text-green-700'
                    : 'bg-red-100 text-red-700'
            "
        >
            {{ msg }}
        </div>

        <form @submit.prevent="submitForm">
            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Name</label>
                <input
                    v-model="form.name"
                    type="text"
                    class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                    required
                />
            </div>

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
                {{ loading ? "Signing up..." : "Sign Up" }}
            </button>
        </form>

        <p class="mt-4 text-center text-sm">
            Already have an account?
            <router-link to="/login" class="text-blue-500 hover:underline"
                >Login</router-link
            >
        </p>
    </AuthLayout>
</template>

<script>
import AuthLayout from "../layouts/AuthLayout.vue";

export default {
    name: "Signup",
    components: {
        AuthLayout,
    },
    data() {
        return {
            form: {
                name: "",
                email: "",
                password: "",
            },
            msg: "", 
            msgType: "", 
            loading: false, 
        };
    },
    methods: {
        async submitForm() {
            this.loading = true;
            this.msg = "";

            try {
                await axios.get("/sanctum/csrf-cookie");


                const response = await axios.post("/api/signup", this.form);
                this.msg = response.data.message;
                this.msgType = "success";
                this.form = { name: "", email: "", password: "" };
            } catch (error) {
                this.msg = error.response?.data?.message || "Signup failed";
                this.msgType = "error";
            } finally {
                this.loading = false;
            }
        },
    },
};
</script>
