<template>
    <AppLayout>
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-2xl font-bold mb-4">Dashboard</h2>

            <div v-if="user">
                <p class="text-gray-700 mb-2">
                    <span class="font-medium">Name:</span> {{ user.name }}
                </p>
                <p class="text-gray-700">
                    <span class="font-medium">Email:</span> {{ user.email }}
                </p>
            </div>

            <div v-else class="text-gray-600">Loading...</div>
        </div>
    </AppLayout>
</template>

<script>
import AppLayout from "../layouts/AppLayout.vue";

export default {
    name: "Dashboard",
    components: {
        AppLayout,
    },
    data() {
        return {
            user: null, 
        };
    },
    async mounted() {
        try {
            const response = await axios.get("/api/user");
            this.user = response.data.user;
        } catch (error) {
            console.error("Failed to load user:", error);
            this.$router.push("/login");
        }
    },
};
</script>
