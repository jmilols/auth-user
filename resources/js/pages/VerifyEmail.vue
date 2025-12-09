<template>
    <AuthLayout>
        <div class="text-center">
            <h2 class="text-2xl font-bold mb-6">Email Verification</h2>

            <div v-if="loading" class="text-gray-600">
                Verifying your email...
            </div>

            <div v-else>
                <div
                    v-if="success"
                    class="mb-4 p-3 rounded bg-green-100 text-green-700"
                >
                    {{ msg }}
                </div>
                <div v-else class="mb-4 p-3 rounded bg-red-100 text-red-700">
                    {{ msg }}
                </div>

                <router-link
                    :to="expired ? '/signup' : '/login'"
                    class="text-blue-500 hover:underline"
                >
                    {{ expired ? "Go to Sign Up" : "Go to Login" }}
                </router-link>
            </div>
        </div>
    </AuthLayout>
</template>

<script>
import AuthLayout from "../layouts/AuthLayout.vue";

export default {
    name: "VerifyEmail",
    components: {
        AuthLayout,
    },
    data() {
        return {
            msg: "", 
            success: false, 
            loading: true, 
            expired: false, 
        };
    },
    async mounted() {
        try {
            const response = await axios.get(
                `/api/verify-email/${this.$route.params.token}`
            );
            this.msg = response.data.message;
            this.success = true;
        } catch (error) {
            this.msg = error.response?.data?.message || "Verification failed";
            this.success = false;

            if (error.response?.status === 410) {
                this.expired = true;
            }
        } finally {
            this.loading = false;
        }
    },
};
</script>
