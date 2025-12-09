<template>
    <AuthLayout>
        <h2 class="text-2xl font-bold mb-6 text-center">Reset Password</h2>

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
            <div class="mb-6">
                <label class="block text-sm font-medium mb-2"
                    >New Password</label
                >
                <input
                    v-model="password"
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
                {{ loading ? "Resetting..." : "Reset Password" }}
            </button>
        </form>

        <p class="mt-4 text-center text-sm">
            <router-link to="/login" class="text-blue-500 hover:underline"
                >Back to Login</router-link
            >
        </p>
    </AuthLayout>
</template>

<script>
import AuthLayout from "../layouts/AuthLayout.vue";

export default {
    name: "ResetPassword",
    components: {
        AuthLayout,
    },
    data() {
        return {
            password: "",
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
                const response = await axios.post("/api/reset-password", {
                    token: this.$route.params.token,
                    password: this.password,
                });
                this.msg = response.data.message;
                this.msgType = "success";

                setTimeout(() => {
                    this.$router.push("/login");
                }, 2000);
            } catch (error) {
                this.msg = error.response?.data?.message || "Reset failed";
                this.msgType = "error";
            } finally {
                this.loading = false;
            }
        },
    },
};
</script>
