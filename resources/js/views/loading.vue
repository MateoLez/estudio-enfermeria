<template>
    <div class="dots-loading">
        <div class="dots-container">
            <img src="/img/logo_negativo.png" class="dots-img">
            <div class="dots"></div>
            <div class="dots"></div>
            <div class="dots"></div>
            <div class="dots"></div>
            <div class="dots"></div>
        </div>
    </div>
</template>

<script>
import { useUserStore } from "@stores/user"
import { useRouter } from "vue-router"

export default {
    setup() {
        const userStore = useUserStore()
        const router = useRouter()
        setTimeout(() => {
            if (userStore.loggedIn) router.push("/inicio")
            else router.push("/login")
        }, 1500)
        return { userStore }
    }
}
</script>
