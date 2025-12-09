<template>
    <div class="min-h-screen bg-gray-50">
        <nav class="bg-white shadow-sm">
            <div
                class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center"
            >
                <h1 class="text-xl font-bold">Auth System</h1>
                <button
                    @click="logout"
                    class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600"
                >
                    Logout
                </button>
            </div>
        </nav>
        <div class="max-w-7xl mx-auto px-4 py-8">
            <slot></slot>
        </div>
    </div>
</template>

<script>
export default {
    name: "AppLayout",
    methods: {
        async logout() {
            try {
                await axios.get("/sanctum/csrf-cookie");

                await axios.post("/api/logout");

                this.$router.push("/login");
            } catch (error) {
                console.error("Logout failed:", error);
                this.$router.push("/login");
            }
        },
    },
};
</script>
